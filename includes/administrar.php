<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/funciones.php';

// ==========================================
// VERIFICAR SESIÓN
// ==========================================

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

$idUsuario = (int) $_SESSION['id_usuario'];

$reportes = [];
$errorConsulta = false;


// ==========================================
// CONSULTAR REPORTES DEL USUARIO
// ==========================================

$sql = "SELECT
            r.id_reporte,
            r.tipo_reporte,
            r.fecha_evento,
            r.ruta_foto,
            r.estado,
            m.nombre,
            m.raza,
            m.color,
            m.sexo,
            m.tamano,
            m.caracteristicas,
            t.nombre AS tipo_animal,
            u.provincia,
            u.canton
        FROM reportes r
        INNER JOIN mascotas m
            ON m.id_mascota = r.id_mascota
        INNER JOIN tipos_animal t
            ON t.id_tipo = m.id_tipo
        INNER JOIN ubicaciones u
            ON u.id_ubicacion = r.id_ubicacion
        WHERE r.id_usuario = ?
        ORDER BY r.fecha_publicacion DESC";

try {

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $idUsuario);

    $consulta->execute();

    $resultado = $consulta->get_result();

    $reportes = $resultado->fetch_all(MYSQLI_ASSOC);

    $consulta->close();
} catch (mysqli_sql_exception $error) {

    error_log(
        "Error al consultar reportes de usuario: " .
            $error->getMessage()
    );

    $errorConsulta = true;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis reportes | PetConnect</title>

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/styles.css">

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/mis-reportes.css">

</head>

<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">

        <div class="encabezado-reportes">

            <h2>Mis reportes</h2>

            <p>
                Desde aquí puedes consultar los reportes
                que has publicado en PetConnect.
            </p>

            <div class="acciones-reportes">

                <a href="<?php echo BASE_URL; ?>/pages/formularioM.php">
                    + Registrar mascota perdida
                </a>

                <a href="<?php echo BASE_URL; ?>/pages/formularioE.php">
                    + Registrar mascota encontrada
                </a>

            </div>

        </div>


        <?php if ($errorConsulta): ?>

            <div class="mensaje-formulario mensaje-error">

                <p>
                    No fue posible cargar tus reportes.
                    Inténtalo nuevamente.
                </p>

            </div>


        <?php elseif (empty($reportes)): ?>

            <div class="mensaje-vacio">

                <h3>¡Todavía no tienes reportes!</h3>

                <p>
                    Cuando publiques una mascota perdida o encontrada,
                    aparecerá aquí.
                </p>

            </div>


        <?php else: ?>

            <section class="mis-reportes-grid" aria-label="Tus reportes publicados">

                <?php foreach ($reportes as $reporte): ?>

                    <?php
                    $tipoReporte = strtolower(trim($reporte['tipo_reporte'] ?? ''));
                    $claseTipo = (strpos($tipoReporte, 'perdid') !== false)
                        ? 'etiqueta-perdida'
                        : 'etiqueta-encontrada';

                    $estadoReporte = strtolower(trim($reporte['estado'] ?? ''));
                    $claseEstado = (strpos($estadoReporte, 'resuelt') !== false)
                        ? 'estado-resuelto'
                        : ((strpos($estadoReporte, 'cerrad') !== false)
                            ? 'estado-cerrado'
                            : 'estado-activo');

                    $nombreMascota = !empty($reporte['nombre'])
                        ? $reporte['nombre']
                        : 'Sin nombre';

                    $fechaReporte = !empty($reporte['fecha_evento'])
                        ? date('d/m/Y', strtotime($reporte['fecha_evento']))
                        : 'Sin fecha';

                    $ubicacionReporte = trim(
                        ($reporte['canton'] ?? '') . ', ' .
                            ($reporte['provincia'] ?? ''),
                        ' ,'
                    );
                    ?>

                    <article class="reporte-card">

                        <div class="reporte-card-foto">
                            <?php if (!empty($reporte['ruta_foto'])): ?>
                                <img
                                    src="<?php echo BASE_URL . '/' . escapar($reporte['ruta_foto']); ?>"
                                    alt="Fotografía de <?php echo escapar($nombreMascota); ?>"
                                    loading="lazy">
                            <?php else: ?>
                                <div class="reporte-sin-foto">
                                    <span aria-hidden="true">🐾</span>
                                    <span>Fotografía no disponible</span>
                                </div>
                            <?php endif; ?>

                            <span class="reporte-tipo <?php echo $claseTipo; ?>">
                                <?php echo escapar($reporte['tipo_reporte']); ?>
                            </span>
                        </div>

                        <div class="reporte-card-contenido">

                            <div class="reporte-card-cabecera">
                                <div>
                                    <span class="reporte-card-sobretitulo">Mascota reportada</span>
                                    <h3><?php echo escapar($nombreMascota); ?></h3>
                                </div>
                                <span class="reporte-estado <?php echo $claseEstado; ?>">
                                    <?php echo escapar($reporte['estado']); ?>
                                </span>
                            </div>

                            <div class="reporte-datos-grid">
                                <div class="reporte-dato">
                                    <span>Animal</span>
                                    <strong><?php echo escapar($reporte['tipo_animal']); ?></strong>
                                </div>
                                <div class="reporte-dato">
                                    <span>Raza</span>
                                    <strong><?php echo escapar($reporte['raza'] ?: 'No especificada'); ?></strong>
                                </div>
                                <div class="reporte-dato">
                                    <span>Color</span>
                                    <strong><?php echo escapar($reporte['color'] ?: 'No especificado'); ?></strong>
                                </div>
                                <div class="reporte-dato">
                                    <span>Sexo</span>
                                    <strong><?php echo escapar($reporte['sexo'] ?: 'No especificado'); ?></strong>
                                </div>
                                <div class="reporte-dato">
                                    <span>Tamaño</span>
                                    <strong><?php echo escapar($reporte['tamano'] ?: 'No especificado'); ?></strong>
                                </div>
                                <div class="reporte-dato">
                                    <span>Fecha del reporte</span>
                                    <strong><?php echo escapar($fechaReporte); ?></strong>
                                </div>
                            </div>

                            <div class="reporte-card-ubicacion">
                                <span aria-hidden="true">⌖</span>
                                <div>
                                    <span>Ubicación</span>
                                    <strong><?php echo escapar($ubicacionReporte ?: 'No especificada'); ?></strong>
                                </div>
                            </div>

                            <div class="reporte-card-caracteristicas">
                                <span>Características</span>
                                <p><?php echo escapar($reporte['caracteristicas'] ?: 'Sin características adicionales.'); ?></p>
                            </div>

                        </div>
                    </article>

                <?php endforeach; ?>

            </section>

        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/footer.php'; ?>

</body>

</html>