
<?php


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



function e($texto)
{
    return htmlspecialchars(
        (string) $texto,
        ENT_QUOTES,
        'UTF-8'
    );
}


function leerFiltro($nombre, $opciones)
{
    $valor = $_GET[$nombre] ?? '';

    if (!is_string($valor)) {
        return '';
    }

    $valor = trim($valor);

    return in_array($valor, $opciones, true)
        ? $valor
        : '';
}



function obtenerTiposAnimal($conexion)
{
    $tipos = [];

    try {

        $resultado = $conexion->query(
            "SELECT nombre
             FROM tipos_animal
             ORDER BY id_tipo"
        );

        while ($fila = $resultado->fetch_assoc()) {
            $tipos[] = $fila['nombre'];
        }

        $resultado->free();
    } catch (mysqli_sql_exception $error) {

        error_log(
            "Error al obtener tipos de animal: " .
                $error->getMessage()
        );
    }

    return $tipos;
}



function obtenerProvincias($conexion)
{
    $provincias = [];

    try {

        $resultado = $conexion->query(
            "SELECT DISTINCT provincia
             FROM ubicaciones
             ORDER BY provincia"
        );

        while ($fila = $resultado->fetch_assoc()) {
            $provincias[] = $fila['provincia'];
        }

        $resultado->free();
    } catch (mysqli_sql_exception $error) {

        error_log(
            "Error al obtener provincias: " .
                $error->getMessage()
        );
    }

    return $provincias;
}



function buscarReportes($conexion, $filtros, $mostrarContacto = false)
{


    $mostrarContacto = (
        $mostrarContacto === true &&
        isset($_SESSION['id_usuario']) &&
        isset($_SESSION['rol']) &&
        $_SESSION['rol'] === 'administrador'
    );



    $sql = "SELECT

                r.id_reporte,
                r.id_usuario,
                r.tipo_reporte,
                r.fecha_evento,
                r.ruta_foto,

                m.nombre,
                m.raza,
                m.color,
                m.sexo,
                m.tamano,
                m.caracteristicas,

                t.nombre AS tipo_animal,

                u.provincia,
                u.canton";



    if ($mostrarContacto) {

        $sql .= ",
                us.nombre AS contacto,
                us.telefono,
                us.correo AS correo_contacto";
    }



    $sql .= "
            FROM reportes r

            INNER JOIN mascotas m
                ON m.id_mascota = r.id_mascota

            INNER JOIN tipos_animal t
                ON t.id_tipo = m.id_tipo

            INNER JOIN ubicaciones u
                ON u.id_ubicacion = r.id_ubicacion";



    if ($mostrarContacto) {

        $sql .= "
            INNER JOIN usuarios us
                ON us.id_usuario = r.id_usuario";
    }



    $sql .= "
            WHERE r.estado = 'activo'";


    $parametros = [];


    if (!empty($filtros['reporte'])) {

        $sql .= " AND r.tipo_reporte = ?";

        $parametros[] = $filtros['reporte'];
    }


    if (!empty($filtros['tipo'])) {

        $sql .= " AND t.nombre = ?";

        $parametros[] = $filtros['tipo'];
    }


    if (!empty($filtros['color'])) {

        $sql .= " AND m.color LIKE ?";

        $parametros[] = '%' . $filtros['color'] . '%';
    }


    if (!empty($filtros['sexo'])) {

        $sql .= " AND m.sexo = ?";

        $parametros[] = $filtros['sexo'];
    }


    if (!empty($filtros['tamano'])) {

        $sql .= " AND m.tamano = ?";

        $parametros[] = $filtros['tamano'];
    }


    if (!empty($filtros['provincia'])) {

        $sql .= " AND u.provincia = ?";

        $parametros[] = $filtros['provincia'];
    }


    if (!empty($filtros['raza'])) {

        $sql .= " AND m.raza LIKE ?";

        $parametros[] = '%' . $filtros['raza'] . '%';
    }


    if (!empty($filtros['canton'])) {

        $sql .= " AND u.canton LIKE ?";

        $parametros[] = '%' . $filtros['canton'] . '%';
    }


    $sql .= " ORDER BY r.fecha_evento DESC";



    try {

        $consulta = $conexion->prepare($sql);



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

        $resultado->free();

        $consulta->close();

        return $reportes;
    } catch (mysqli_sql_exception $error) {

        error_log(
            "Error al ejecutar búsqueda de reportes: " .
                $error->getMessage()
        );

        return [];
    }
}



function iconoAnimal($tipo)
{

    $iconos = [
        'Perro' => '🐶',
        'Gato' => '🐱',
        'Ave' => '🦜',
    ];

    return $iconos[$tipo] ?? '🐾';
}



function formatearFecha($fecha)
{

    if (empty($fecha)) {
        return 'Sin fecha';
    }

    $marcaTiempo = strtotime($fecha);

    if ($marcaTiempo === false) {
        return 'Sin fecha';
    }

    return date('d/m/Y', $marcaTiempo);
}

?>
