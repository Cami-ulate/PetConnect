
<?php

// Funciones de la página de búsqueda

// Opciones fijas de los filtros
$colores = [
    'Negro',
    'Blanco',
    'Café',
    'Gris',
    'Amarillo',
    'Verde',
    'Atigrado',
    'Manchado',
    'Tricolor'
];

$sexos = ['Macho', 'Hembra', 'Desconocido'];
$tamanos = ['Pequeño', 'Mediano', 'Grande'];

// Limpia el texto antes de mostrarlo
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Lee un filtro de la URL
function leerFiltro($nombre, $opciones)
{
    $valor = trim($_GET[$nombre] ?? '');

    return in_array($valor, $opciones, true) ? $valor : '';
}

// Tipos de animal guardados en la base de datos
function obtenerTiposAnimal($conexion)
{
    $resultado = $conexion->query(
        "SELECT nombre FROM tipos_animal ORDER BY id_tipo"
    );

    $tipos = [];

    while ($fila = $resultado->fetch_assoc()) {
        $tipos[] = $fila['nombre'];
    }

    return $tipos;
}

// Provincias guardadas en la base de datos
function obtenerProvincias($conexion)
{
    $resultado = $conexion->query(
        "SELECT DISTINCT provincia FROM ubicaciones ORDER BY provincia"
    );

    $provincias = [];

    while ($fila = $resultado->fetch_assoc()) {
        $provincias[] = $fila['provincia'];
    }

    return $provincias;
}

// Busca los reportes activos según los filtros
function buscarReportes($conexion, $filtros)
{
    $sql = "SELECT r.id_reporte, r.tipo_reporte, r.fecha_evento, r.ruta_foto,
                   m.nombre, m.raza, m.color, m.sexo, m.tamano, m.caracteristicas,
                   t.nombre AS tipo_animal, u.provincia, u.canton,
                   us.nombre AS contacto, us.telefono
            FROM reportes r
            JOIN mascotas m ON m.id_mascota = r.id_mascota
            JOIN tipos_animal t ON t.id_tipo = m.id_tipo
            JOIN ubicaciones u ON u.id_ubicacion = r.id_ubicacion
            JOIN usuarios us ON us.id_usuario = r.id_usuario
            WHERE r.estado = 'activo'";

    $parametros = [];

    // Cada filtro se agrega solo si se eligió
    if ($filtros['reporte'] !== '') {
        $sql .= " AND r.tipo_reporte = ?";
        $parametros[] = $filtros['reporte'];
    }

    if ($filtros['tipo'] !== '') {
        $sql .= " AND t.nombre = ?";
        $parametros[] = $filtros['tipo'];
    }

    if ($filtros['color'] !== '') {
        $sql .= " AND m.color = ?";
        $parametros[] = $filtros['color'];
    }

    if ($filtros['sexo'] !== '') {
        $sql .= " AND m.sexo = ?";
        $parametros[] = $filtros['sexo'];
    }

    if ($filtros['tamano'] !== '') {
        $sql .= " AND m.tamano = ?";
        $parametros[] = $filtros['tamano'];
    }

    if ($filtros['provincia'] !== '') {
        $sql .= " AND u.provincia = ?";
        $parametros[] = $filtros['provincia'];
    }

    $sql .= " ORDER BY r.fecha_evento DESC";

    // Preparar consulta con MySQLi
    $consulta = $conexion->prepare($sql);

    // Asociar los parámetros seleccionados
    if (!empty($parametros)) {
        $tipos = str_repeat('s', count($parametros));
        $referencias = [];

        foreach ($parametros as $indice => $valor) {
            $referencias[$indice] = &$parametros[$indice];
        }

        $consulta->bind_param($tipos, ...$referencias);
    }

    $consulta->execute();

    $resultado = $consulta->get_result();
    $reportes = $resultado->fetch_all(MYSQLI_ASSOC);

    $consulta->close();

    return $reportes;
}

// Ícono de cada animal (si el reporte no tiene foto)
function iconoAnimal($tipo)
{
    $iconos = [
        'Perro' => '🐶',
        'Gato' => '🐱',
        'Ave' => '🦜',
    ];

    return $iconos[$tipo] ?? '🐾';
}

// Fecha en formato dd/mm/aaaa
function formatearFecha($fecha)
{
    return date('d/m/Y', strtotime($fecha));
}

?>
