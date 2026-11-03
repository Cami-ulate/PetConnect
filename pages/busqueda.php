<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/busqueda-funciones.php';
require_once __DIR__ . '/../includes/datos-ejemplo.php';

// Filtros elegidos
$filtros = [
    'reporte' => leerFiltro('reporte', ['perdida', 'encontrada']),
    'tipo' => leerFiltro('tipo', $tiposAnimal),
    'color' => leerFiltro('color', $colores),
    'sexo' => leerFiltro('sexo', $sexos),
    'provincia' => leerFiltro('provincia', $provincias),
    'texto' => mb_substr(trim($_GET['texto'] ?? ''), 0, 60),
];

$hayFiltros = implode('', $filtros) !== '';

// Resultados
$resultados = filtrarReportes($reportes, $filtros);

// Opciones de cada select
function opciones($lista, $seleccionado)
{
    foreach ($lista as $opcion) {
        $marcado = $opcion === $seleccionado ? ' selected' : '';
        echo '<option value="' . e($opcion) . '"' . $marcado . '>' . e($opcion) . '</option>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buscar mascotas | PetConnect</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/busqueda.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="busqueda-section">

        <div class="container">

            <div class="section-title">
                <span>Buscar mascotas</span>
                <h2>Encuentra a quien estás buscando</h2>
                <p>
                    Filtra los reportes por tipo de animal, color, sexo y
                    ubicación. Te mostramos también las posibles coincidencias
                    entre mascotas perdidas y encontradas.
                </p>
            </div>

            <!-- Filtros -->
            <form class="filtros" method="GET" action="">

                <div class="filtro-grupo filtro-texto">
                    <label for="texto">Palabra clave</label>
                    <input
                        type="text"
                        id="texto"
                        name="texto"
                        maxlength="60"
                        placeholder="Nombre, raza, collar, cantón..."
                        value="<?php echo e($filtros['texto']); ?>">
                </div>

                <div class="filtro-grupo">
                    <label for="reporte">Reporte</label>
                    <select id="reporte" name="reporte">
                        <option value="">Todos</option>
                        <option value="perdida" <?php echo $filtros['reporte'] === 'perdida' ? 'selected' : ''; ?>>
                            Perdidas
                        </option>
                        <option value="encontrada" <?php echo $filtros['reporte'] === 'encontrada' ? 'selected' : ''; ?>>
                            Encontradas
                        </option>
                    </select>
                </div>

                <div class="filtro-grupo">
                    <label for="tipo">Tipo de animal</label>
                    <select id="tipo" name="tipo">
                        <option value="">Todos</option>
                        <?php opciones($tiposAnimal, $filtros['tipo']); ?>
                    </select>
                </div>

                <div class="filtro-grupo">
                    <label for="color">Color</label>
                    <select id="color" name="color">
                        <option value="">Todos</option>
                        <?php opciones($colores, $filtros['color']); ?>
                    </select>
                </div>

                <div class="filtro-grupo">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo">
                        <option value="">Todos</option>
                        <?php opciones($sexos, $filtros['sexo']); ?>
                    </select>
                </div>

                <div class="filtro-grupo">
                    <label for="provincia">Ubicación</label>
                    <select id="provincia" name="provincia">
                        <option value="">Todas</option>
                        <?php opciones($provincias, $filtros['provincia']); ?>
                    </select>
                </div>

                <div class="filtro-acciones">
                    <button type="submit" class="btn-buscar">Buscar</button>

                    <?php if ($hayFiltros): ?>
                        <a href="<?php echo BASE_URL; ?>/pages/busqueda.php" class="btn-limpiar">
                            Limpiar filtros
                        </a>
                    <?php endif; ?>
                </div>

            </form>

            <!-- Resultados -->
            <div class="resultados-encabezado">
                <h3>
                    <?php echo count($resultados); ?>
                    <?php echo count($resultados) === 1 ? 'resultado' : 'resultados'; ?>
                </h3>
            </div>

            <?php if (empty($resultados)): ?>

                <!-- Sin resultados -->
                <div class="sin-resultados">
                    <div class="sin-resultados-icono">🔍</div>
                    <h3>No encontramos mascotas con esos filtros</h3>
                    <p>Prueba quitando alguno de los filtros o buscando en otra ubicación.</p>
                </div>

            <?php else: ?>

                <div class="resultados">

                    <!-- Tarjeta de cada mascota -->
                    <?php foreach ($resultados as $reporte): ?>
                        <?php $coincidencias = buscarCoincidencias($reporte, $reportes); ?>

                        <article class="mascota-card">

                            <div class="mascota-foto">
                                <span><?php echo iconoAnimal($reporte['tipo_animal']); ?></span>

                                <span class="etiqueta etiqueta-<?php echo e($reporte['tipo_reporte']); ?>">
                                    <?php echo $reporte['tipo_reporte'] === 'perdida' ? 'Perdida' : 'Encontrada'; ?>
                                </span>
                            </div>

                            <div class="mascota-info">

                                <h3>
                                    <?php
                                    echo $reporte['nombre'] !== ''
                                        ? e($reporte['nombre'])
                                        : e($reporte['tipo_animal']) . ' sin identificar';
                                    ?>
                                </h3>

                                <ul class="mascota-datos">
                                    <li><strong>Tipo:</strong> <?php echo e($reporte['tipo_animal']); ?> · <?php echo e($reporte['raza']); ?></li>
                                    <li><strong>Color:</strong> <?php echo e($reporte['color']); ?></li>
                                    <li><strong>Sexo:</strong> <?php echo e($reporte['sexo']); ?></li>
                                    <li><strong>Ubicación:</strong> <?php echo e($reporte['canton']); ?>, <?php echo e($reporte['provincia']); ?></li>
                                    <li><strong>Fecha:</strong> <?php echo formatearFecha($reporte['fecha_evento']); ?></li>
                                </ul>

                                <p class="mascota-descripcion">
                                    <?php echo e($reporte['caracteristicas']); ?>
                                </p>

                                <p class="mascota-contacto">
                                    Reportado por <?php echo e($reporte['contacto']); ?>
                                </p>

                                <!-- Posibles coincidencias -->
                                <?php if (!empty($coincidencias)): ?>

                                    <details class="coincidencias">
                                        <summary>
                                            💚 <?php echo count($coincidencias); ?>
                                            <?php echo count($coincidencias) === 1 ? 'posible coincidencia' : 'posibles coincidencias'; ?>
                                        </summary>

                                        <?php foreach ($coincidencias as $c): ?>
                                            <div class="coincidencia-item">
                                                <span class="coincidencia-icono"><?php echo iconoAnimal($c['tipo_animal']); ?></span>

                                                <div class="coincidencia-texto">
                                                    <strong>
                                                        <?php echo $c['tipo_reporte'] === 'perdida' ? 'Perdida' : 'Encontrada'; ?>:
                                                        <?php echo $c['nombre'] !== '' ? e($c['nombre']) : e($c['tipo_animal']) . ' sin identificar'; ?>
                                                    </strong>
                                                    <span>
                                                        <?php echo e($c['color']); ?> · <?php echo e($c['sexo']); ?> ·
                                                        <?php echo e($c['canton']); ?>, <?php echo e($c['provincia']); ?> ·
                                                        <?php echo formatearFecha($c['fecha_evento']); ?>
                                                    </span>
                                                </div>

                                                <span class="coincidencia-puntaje"><?php echo $c['puntaje']; ?>%</span>
                                            </div>
                                        <?php endforeach; ?>
                                    </details>

                                <?php else: ?>

                                    <p class="sin-coincidencias">Sin coincidencias por ahora.</p>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
