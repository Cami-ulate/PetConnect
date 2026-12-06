
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';


function mostrarError($mensaje)
{
    http_response_code(400);

    $mensajeSeguro = htmlspecialchars(
        $mensaje,
        ENT_QUOTES,
        'UTF-8'
    );

    $inicio = htmlspecialchars(
        BASE_URL,
        ENT_QUOTES,
        'UTF-8'
    );

    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PetConnect | Aviso</title>
    </head>
    <body>
        <main>
            <h2>' . $mensajeSeguro . '</h2>
            <a href="' . $inicio . '/index.php">Volver al inicio</a>
        </main>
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



$tokenRecibido = $_POST['csrf_token'] ?? '';

if (
    !is_string($tokenRecibido) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $tokenRecibido)
) {
    mostrarError('La sesión del formulario expiró. Regresa e intenta nuevamente.');
}



function obtenerTexto($nombre)
{
    $valor = $_POST[$nombre] ?? '';

    if (!is_string($valor)) {
        mostrarError('Se recibió información no válida.');
    }

    return trim($valor);
}

$idUsuario = (int) $_SESSION['id_usuario'];

$tipoReporte = obtenerTexto('tipo_reporte');
$nombre = obtenerTexto('nombre');
$animal = obtenerTexto('animal');
$raza = obtenerTexto('raza');
$color = obtenerTexto('color');
$sexo = obtenerTexto('sexo');
$tamano = obtenerTexto('tamano');
$caracteristicas = obtenerTexto('caracteristicas');
$fecha = obtenerTexto('fecha');
$ubicacion = obtenerTexto('ubicacion');
$direccionDetalle = obtenerTexto('direccion_detalle');


if (!in_array($tipoReporte, ['perdida', 'encontrada'], true)) {
    mostrarError('El tipo de reporte no es válido.');
}


if (
    $animal === '' ||
    $color === '' ||
    $fecha === '' ||
    $ubicacion === ''
) {
    mostrarError('Completa todos los campos obligatorios.');
}


if (
    mb_strlen($nombre) > 60 ||
    mb_strlen($raza) > 80 ||
    mb_strlen($color) > 40 ||
    mb_strlen($caracteristicas) > 65535 ||
    mb_strlen($direccionDetalle) > 255
) {
    mostrarError('Uno de los campos supera la longitud permitida.');
}


if (!in_array($sexo, ['Macho', 'Hembra', 'Desconocido'], true)) {
    mostrarError('El sexo seleccionado no es válido.');
}


if (
    $tamano !== '' &&
    !in_array($tamano, ['Pequeño', 'Mediano', 'Grande'], true)
) {
    mostrarError('El tamaño seleccionado no es válido.');
}



$fechaObjeto = DateTime::createFromFormat('!Y-m-d', $fecha);

if (
    !$fechaObjeto ||
    $fechaObjeto->format('Y-m-d') !== $fecha
) {
    mostrarError('La fecha ingresada no es válida.');
}

if ($fechaObjeto > new DateTime('today')) {
    mostrarError('La fecha del reporte no puede ser futura.');
}



$partesUbicacion = explode('|', $ubicacion, 2);

if (count($partesUbicacion) !== 2) {
    mostrarError('La ubicación seleccionada no es válida.');
}

$provincia = trim($partesUbicacion[0]);
$canton = trim($partesUbicacion[1]);

if ($provincia === '' || $canton === '') {
    mostrarError('Selecciona una ubicación válida.');
}



$consultaTipo = $conexion->prepare(
    "SELECT id_tipo
     FROM tipos_animal
     WHERE nombre = ?"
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
    "SELECT id_ubicacion
     FROM ubicaciones
     WHERE provincia = ? AND canton = ?"
);

$consultaUbicacion->bind_param(
    "ss",
    $provincia,
    $canton
);

$consultaUbicacion->execute();

$ubicacionEncontrada = $consultaUbicacion
    ->get_result()
    ->fetch_assoc();

$consultaUbicacion->close();

if (!$ubicacionEncontrada) {
    mostrarError('La ubicación seleccionada no existe.');
}

$idUbicacion = (int) $ubicacionEncontrada['id_ubicacion'];



if (
    !isset($_FILES['fotografia']) ||
    !is_array($_FILES['fotografia'])
) {
    mostrarError('Debes seleccionar una fotografía.');
}

$archivo = $_FILES['fotografia'];

if ($archivo['error'] !== UPLOAD_ERR_OK) {

    mostrarError('No se pudo recibir la fotografía. Intenta nuevamente.');
}

if (
    !is_uploaded_file($archivo['tmp_name']) ||
    $archivo['size'] <= 0
) {
    mostrarError('El archivo seleccionado no es válido.');
}


if ($archivo['size'] > 5 * 1024 * 1024) {
    mostrarError('La fotografía no puede superar los 5 MB.');
}


$informacionImagen = @getimagesize($archivo['tmp_name']);

if ($informacionImagen === false) {
    mostrarError('El archivo seleccionado no es una imagen válida.');
}


$informacionArchivo = new finfo(FILEINFO_MIME_TYPE);

$tipoArchivo = $informacionArchivo->file(
    $archivo['tmp_name']
);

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

    if (!mkdir($carpeta, 0755, true) && !is_dir($carpeta)) {
        mostrarError('No se pudo preparar la carpeta de fotografías.');
    }
}


$nombreArchivo = bin2hex(random_bytes(16)) .
    '.' . $extensionesPermitidas[$tipoArchivo];

$rutaDestino = $carpeta . '/' . $nombreArchivo;

$rutaBaseDatos = 'assets/img/reportes/' . $nombreArchivo;



$archivoMovido = false;
$transaccionIniciada = false;

try {

    $conexion->begin_transaction();

    $transaccionIniciada = true;


    if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        throw new RuntimeException('No se pudo guardar la fotografía.');
    }

    $archivoMovido = true;


    $nombre = $nombre !== '' ? $nombre : null;
    $raza = $raza !== '' ? $raza : null;
    $tamano = $tamano !== '' ? $tamano : null;
    $caracteristicas = $caracteristicas !== '' ? $caracteristicas : null;
    $direccionDetalle = $direccionDetalle !== '' ? $direccionDetalle : null;


    $consultaMascota = $conexion->prepare(
        "INSERT INTO mascotas
        (
            id_tipo,
            nombre,
            raza,
            color,
            sexo,
            tamano,
            caracteristicas
        )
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
        (
            id_usuario,
            id_mascota,
            id_ubicacion,
            tipo_reporte,
            fecha_evento,
            direccion_detalle,
            ruta_foto
        )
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

    $transaccionIniciada = false;

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));


    header("Location: " . BASE_URL . "/includes/administrar.php");
    exit;
} catch (Throwable $error) {

    error_log(
        "Error al registrar publicación en PetConnect: " .
            $error->getMessage()
    );


    if ($transaccionIniciada) {

        try {
            $conexion->rollback();
        } catch (Throwable $errorRollback) {
            error_log("Error en rollback: " . $errorRollback->getMessage());
        }
    }


    if ($archivoMovido && file_exists($rutaDestino)) {
        unlink($rutaDestino);
    }


    mostrarError(
        'No se pudo registrar la mascota. Revisa los datos e intenta nuevamente.'
    );
}

?>
