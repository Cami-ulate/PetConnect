
<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function mostrarError($mensaje)
{
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>PetConnect | Aviso</title>
    </head>
    <body>
        <h2>' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '</h2>
        <a href="' . BASE_URL . '/index.php">Volver al inicio</a>
    </body>
    </html>';
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$idUsuario = (int) $_SESSION['id_usuario'];

$tipoReporte = $_POST['tipo_reporte'] ?? '';
$nombre = trim($_POST['nombre'] ?? '');
$animal = $_POST['animal'] ?? '';
$raza = trim($_POST['raza'] ?? '');
$color = trim($_POST['color'] ?? '');
$sexo = $_POST['sexo'] ?? '';
$tamano = $_POST['tamano'] ?? '';
$caracteristicas = trim($_POST['caracteristicas'] ?? '');
$fecha = $_POST['fecha'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$direccionDetalle = trim($_POST['direccion_detalle'] ?? '');

if (!in_array($tipoReporte, ['perdida', 'encontrada'], true)) {
    mostrarError('El tipo de reporte no es válido.');
}

if ($animal === '' || $color === '' || $fecha === '' || $ubicacion === '') {
    mostrarError('Completá todos los campos obligatorios.');
}

if (
    mb_strlen($nombre) > 60 ||
    mb_strlen($raza) > 80 ||
    mb_strlen($color) > 40 ||
    mb_strlen($caracteristicas) > 65535 ||
    mb_strlen($direccionDetalle) > 255
) {
    mostrarError('Uno de los campos supera la cantidad de caracteres permitida.');
}

if (!in_array($sexo, ['Macho', 'Hembra', 'Desconocido'], true)) {
    mostrarError('El sexo seleccionado no es válido.');
}

if ($tamano !== '' && !in_array($tamano, ['Pequeño', 'Mediano', 'Grande'], true)) {
    mostrarError('El tamaño seleccionado no es válido.');
}

$fechaObjeto = DateTime::createFromFormat('!Y-m-d', $fecha);

if (!$fechaObjeto || $fechaObjeto->format('Y-m-d') !== $fecha) {
    mostrarError('La fecha ingresada no es válida.');
}

if ($fechaObjeto > new DateTime('today')) {
    mostrarError('La fecha del reporte no puede ser futura.');
}

$partesUbicacion = explode('|', $ubicacion, 2);

if (count($partesUbicacion) !== 2) {
    mostrarError('La ubicación seleccionada no es válida.');
}

$provincia = $partesUbicacion[0];
$canton = $partesUbicacion[1];

$consultaTipo = $conexion->prepare(
    "SELECT id_tipo FROM tipos_animal WHERE nombre = ?"
);
$consultaTipo->bind_param("s", $animal);
$consultaTipo->execute();

$tipoEncontrado = $consultaTipo->get_result()->fetch_assoc();
$consultaTipo->close();

if (!$tipoEncontrado) {
    mostrarError('El tipo de animal seleccionado no existe.');
}

$idTipo = (int) $tipoEncontrado['id_tipo'];

$consultaUbicacion = $conexion->prepare(
    "SELECT id_ubicacion FROM ubicaciones
     WHERE provincia = ? AND canton = ?"
);
$consultaUbicacion->bind_param("ss", $provincia, $canton);
$consultaUbicacion->execute();

$ubicacionEncontrada = $consultaUbicacion->get_result()->fetch_assoc();
$consultaUbicacion->close();

if (!$ubicacionEncontrada) {
    mostrarError('La ubicación seleccionada no existe.');
}

$idUbicacion = (int) $ubicacionEncontrada['id_ubicacion'];

if (
    !isset($_FILES['fotografia']) ||
    $_FILES['fotografia']['error'] !== UPLOAD_ERR_OK
) {
    mostrarError('Debés seleccionar una fotografía válida.');
}

$archivo = $_FILES['fotografia'];

if ($archivo['size'] > 5 * 1024 * 1024) {
    mostrarError('La fotografía no puede superar los 5 MB.');
}

$informacionArchivo = new finfo(FILEINFO_MIME_TYPE);
$tipoArchivo = $informacionArchivo->file($archivo['tmp_name']);

$extensionesPermitidas = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

if (!isset($extensionesPermitidas[$tipoArchivo])) {
    mostrarError('Solo se permiten fotografías JPG, PNG o WEBP.');
}

$carpeta = __DIR__ . '/../assets/img/reportes';

if (!is_dir($carpeta)) {
    if (!mkdir($carpeta, 0755, true)) {
        mostrarError('No se pudo preparar la carpeta de fotografías.');
    }
}

$nombreArchivo = bin2hex(random_bytes(16)) . '.' .
    $extensionesPermitidas[$tipoArchivo];

$rutaDestino = $carpeta . '/' . $nombreArchivo;
$rutaBaseDatos = 'assets/img/reportes/' . $nombreArchivo;

if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
    mostrarError('No se pudo guardar la fotografía.');
}

$nombre = $nombre !== '' ? $nombre : null;
$raza = $raza !== '' ? $raza : null;
$tamano = $tamano !== '' ? $tamano : null;
$caracteristicas = $caracteristicas !== '' ? $caracteristicas : null;
$direccionDetalle = $direccionDetalle !== '' ? $direccionDetalle : null;

try {
    $conexion->begin_transaction();

    $consultaMascota = $conexion->prepare(
        "INSERT INTO mascotas
        (id_tipo, nombre, raza, color, sexo, tamano, caracteristicas)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $consultaMascota->bind_param(
        "issssss",
        $idTipo,
        $nombre,
        $raza,
        $color,
        $sexo,
        $tamano,
        $caracteristicas
    );

    $consultaMascota->execute();
    $idMascota = $conexion->insert_id;
    $consultaMascota->close();

    $consultaReporte = $conexion->prepare(
        "INSERT INTO reportes
        (id_usuario, id_mascota, id_ubicacion, tipo_reporte,
         fecha_evento, direccion_detalle, ruta_foto)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $consultaReporte->bind_param(
        "iiissss",
        $idUsuario,
        $idMascota,
        $idUbicacion,
        $tipoReporte,
        $fecha,
        $direccionDetalle,
        $rutaBaseDatos
    );

    $consultaReporte->execute();
    $consultaReporte->close();

    $conexion->commit();

    header("Location: " . BASE_URL . "/pages/busqueda.php");
    exit;
} catch (mysqli_sql_exception $error) {

    // Deshacer los cambios si ocurre un error
    $conexion->rollback();

    if (file_exists($rutaDestino)) {
        unlink($rutaDestino);
    }

    mostrarError('No se pudo registrar la mascota. Revisá los datos e intentá nuevamente.');
}
?>
