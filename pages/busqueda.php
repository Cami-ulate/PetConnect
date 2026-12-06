<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/busqueda-funciones.php';



$tiposAnimal = obtenerTiposAnimal($conexion);
$provincias = obtenerProvincias($conexion);



$leerTexto = function ($nombre, $maximo = 100) {

    $valor = $_GET[$nombre] ?? '';

    if (!is_string($valor)) {
        return '';
    }

    return mb_substr(trim($valor), 0, $maximo);
};



$filtros = [

    'reporte' => leerFiltro(
        'reporte',
        ['perdida', 'encontrada']
    ),

    'tipo' => leerFiltro(
        'tipo',
        $tiposAnimal
    ),

    'color' => $leerTexto('color', 50),

    'sexo' => leerFiltro(
        'sexo',
        $sexos
    ),

    'tamano' => leerFiltro(
        'tamano',
        $tamanos
    ),

    'provincia' => leerFiltro(
        'provincia',
        $provincias
    ),

    'raza' => $leerTexto('raza', 80),

    'canton' => $leerTexto('canton', 80)

];



$hayFiltros = count(array_filter(
    $filtros,
    function ($valor) {
        return $valor !== '';
    }
)) > 0;



if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$resultados = buscarReportes(
    $conexion,
    $filtros,
    false
);



$opciones = function ($lista, $seleccionado) {

    foreach ($lista as $opcion) {

        $marcado = $opcion === $seleccionado
            ? ' selected'
            : '';

        echo '<option value="' . e($opcion) . '"' .
            $marcado . '>' . e($opcion) . '</option>';
    }
};

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buscar mascotas | PetConnect</title>

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/styles.css">

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/busqueda.css">

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/mensajes.css">

</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>


    <main class="busqueda-section">

        <div class="container">



            <div class="section-title">

                <span>Buscar mascotas</span>

                <h2>Encuentra a quien estás buscando</h2>

                <p>
                    Filtra los reportes por tipo de animal, raza,
                    color, sexo, tamaño y ubicación para encontrar
                    coincidencias.
                </p>

            </div>



            <form class="filtros" method="GET" action="">


                <div class="filtro-grupo">

                    <label for="reporte">Reporte</label>

                    <select id="reporte" name="reporte">

                        <option value="">Todos</option>

                        <option value="perdida"
                            <?php echo $filtros['reporte'] === 'perdida' ? 'selected' : ''; ?>>

                            Perdidas

                        </option>

                        <option value="encontrada"
                            <?php echo $filtros['reporte'] === 'encontrada' ? 'selected' : ''; ?>>

                            Encontradas

                        </option>

                    </select>

                </div>


                <div class="filtro-grupo">

                    <label for="tipo">Tipo de animal</label>

                    <select id="tipo" name="tipo">

                        <option value="">Todos</option>

                        <?php $opciones($tiposAnimal, $filtros['tipo']); ?>

                    </select>

                </div>


                <div class="filtro-grupo">

                    <label for="raza">Raza</label>

                    <input
                        type="text"
                        id="raza"
                        name="raza"
                        value="<?php echo e($filtros['raza']); ?>"
                        placeholder="Ejemplo: Labrador"
                        maxlength="80">

                </div>


                <div class="filtro-grupo">

                    <label for="canton">Cantón</label>

                    <input
                        type="text"
                        id="canton"
                        name="canton"
                        value="<?php echo e($filtros['canton']); ?>"
                        placeholder="Ejemplo: Santa Ana"
                        maxlength="80">

                </div>


                <div class="filtro-grupo">

                    <label for="color">Color</label>

                    <input
                        type="text"
                        id="color"
                        name="color"
                        value="<?php echo e($filtros['color']); ?>"
                        placeholder="Ejemplo: Negro, blanco, café"
                        maxlength="50">

                </div>


                <div class="filtro-grupo">

                    <label for="sexo">Sexo</label>

                    <select id="sexo" name="sexo">

                        <option value="">Todos</option>

                        <?php $opciones($sexos, $filtros['sexo']); ?>

                    </select>

                </div>


                <div class="filtro-grupo">

                    <label for="tamano">Tamaño</label>

                    <select id="tamano" name="tamano">

                        <option value="">Todos</option>

                        <?php $opciones($tamanos, $filtros['tamano']); ?>

                    </select>

                </div>


                <div class="filtro-grupo">

                    <label for="provincia">Provincia</label>

                    <select id="provincia" name="provincia">

                        <option value="">Todas</option>

                        <?php $opciones($provincias, $filtros['provincia']); ?>

                    </select>

                </div>



                <div class="filtro-acciones">

                    <button type="submit" class="btn-buscar">

                        Buscar

                    </button>


                    <?php if ($hayFiltros): ?>

                        <a
                            href="<?php echo BASE_URL; ?>/pages/busqueda.php"
                            class="btn-limpiar">

                            Limpiar filtros

                        </a>

                    <?php endif; ?>

                </div>


            </form>



            <div class="resultados-encabezado">

                <h3>

                    <?php echo count($resultados); ?>

                    <?php echo count($resultados) === 1
                        ? 'resultado'
                        : 'resultados'; ?>

                </h3>

            </div>


            <?php if (empty($resultados)): ?>



                <div class="sin-resultados">

                    <div class="sin-resultados-icono">

                        🔍

                    </div>

                    <h3>

                        No encontramos mascotas con esos filtros

                    </h3>

                    <p>

                        Prueba quitando alguno de los filtros
                        o buscando en otra ubicación.

                    </p>

                </div>


            <?php else: ?>



                <div class="resultados">


                    <?php foreach ($resultados as $reporte): ?>


                        <article class="mascota-card">



                            <div class="mascota-foto">


                                <?php if (!empty($reporte['ruta_foto'])): ?>


                                    <img
                                        src="<?php echo BASE_URL . '/' . e($reporte['ruta_foto']); ?>"
                                        alt="Fotografía de la mascota">


                                <?php else: ?>


                                    <span>

                                        <?php echo iconoAnimal(
                                            $reporte['tipo_animal']
                                        ); ?>

                                    </span>


                                <?php endif; ?>



                                <span class="etiqueta etiqueta-<?php echo e($reporte['tipo_reporte']); ?>">

                                    <?php echo $reporte['tipo_reporte'] === 'perdida'
                                        ? 'Perdida'
                                        : 'Encontrada'; ?>

                                </span>


                            </div>



                            <div class="mascota-info">


                                <h3>

                                    <?php

                                    echo !empty($reporte['nombre'])
                                        ? e($reporte['nombre'])
                                        : e($reporte['tipo_animal']) . ' sin identificar';

                                    ?>

                                </h3>


                                <ul class="mascota-datos">


                                    <li>

                                        <strong>Tipo:</strong>

                                        <?php echo e($reporte['tipo_animal']); ?>


                                        <?php if (!empty($reporte['raza'])): ?>

                                            · <?php echo e($reporte['raza']); ?>

                                        <?php endif; ?>

                                    </li>


                                    <li>

                                        <strong>Color:</strong>

                                        <?php echo e($reporte['color']); ?>

                                    </li>


                                    <li>

                                        <strong>Sexo:</strong>

                                        <?php echo e($reporte['sexo']); ?>

                                    </li>


                                    <li>

                                        <strong>Tamaño:</strong>

                                        <?php echo e(
                                            $reporte['tamano'] ?: 'Sin especificar'
                                        ); ?>

                                    </li>


                                    <li>

                                        <strong>Ubicación:</strong>

                                        <?php echo e($reporte['canton']); ?>,

                                        <?php echo e($reporte['provincia']); ?>

                                    </li>


                                    <li>

                                        <strong>Fecha:</strong>

                                        <?php echo formatearFecha(
                                            $reporte['fecha_evento']
                                        ); ?>

                                    </li>


                                </ul>



                                <p class="mascota-descripcion">

                                    <?php

                                    echo !empty($reporte['caracteristicas'])
                                        ? e($reporte['caracteristicas'])
                                        : 'Sin características adicionales.';

                                    ?>

                                </p>



                                <div class="mascota-contacto">
                                    <?php if (isset($_SESSION['id_usuario'])): ?>
                                        <?php if ((int) $_SESSION['id_usuario'] !== (int) $reporte['id_usuario']): ?>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/pages/iniciar-conversacion.php">
                                                <input type="hidden" name="id_reporte" value="<?php echo (int) $reporte['id_reporte']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                                <button type="submit" class="btn-contactar-reporte">
                                                    <span aria-hidden="true">✉</span>
                                                    Enviar mensaje
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="reporte-propio">Este es tu reporte</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a class="btn-contactar-reporte" href="<?php echo BASE_URL; ?>/pages/login.php">
                                            Inicia sesión para contactar
                                        </a>
                                    <?php endif; ?>
                                </div>


                            </div>


                        </article>


                    <?php endforeach; ?>


                </div>


            <?php endif; ?>


        </div>

    </main>


    <?php include __DIR__ . '/../includes/footer.php'; ?>


</body>

</html>