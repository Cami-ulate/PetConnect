<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

// Verificar permisos de administrador
if (($_SESSION['rol'] ?? '') !== 'administrador') {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$reportes = [];
$errorConsulta = false;

// Consultar todos los reportes y sus responsables
$sql = "SELECT
            r.id_reporte,
            r.tipo_reporte,
            r.fecha_evento,
            r.fecha_publicacion,
            r.ruta_foto,
            r.direccion_detalle,
            r.estado,

            m.nombre AS mascota,
            m.raza,
            m.color,
            m.sexo,
            m.tamano,
            m.caracteristicas,

            t.nombre AS tipo_animal,

            u.provincia,
            u.canton,

            us.nombre AS responsable,
            us.correo,
            us.telefono

        FROM reportes r

        INNER JOIN mascotas m
            ON m.id_mascota = r.id_mascota

        INNER JOIN tipos_animal t
            ON t.id_tipo = m.id_tipo

        INNER JOIN ubicaciones u
            ON u.id_ubicacion = r.id_ubicacion

        INNER JOIN usuarios us
            ON us.id_usuario = r.id_usuario

        ORDER BY r.fecha_publicacion DESC";

$resultado = $conexion->query($sql);

if ($resultado) {
    $reportes = $resultado->fetch_all(MYSQLI_ASSOC);
    $resultado->free();
} else {
    error_log("Error en administración: " . $conexion->error);
    $errorConsulta = true;
}

// Calcular estadísticas
$totalReportes = count($reportes);
$perdidas = 0;
$encontradas = 0;
$activos = 0;
$resueltos = 0;

foreach ($reportes as $reporte) {

    if ($reporte['tipo_reporte'] === 'perdida') {
        $perdidas++;
    }

    if ($reporte['tipo_reporte'] === 'encontrada') {
        $encontradas++;
    }

    if ($reporte['estado'] === 'activo') {
        $activos++;
    }

    if ($reporte['estado'] === 'resuelto') {
        $resueltos++;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración | PetConnect</title>

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/styles.css">

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/admin.css">

</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="admin-section">

        <div class="container">

            <!-- ENCABEZADO -->

            <section class="admin-encabezado">

                <div>
                    <span class="admin-etiqueta">PANEL DE CONTROL</span>

                    <h1>Panel de administración</h1>

                    <p>
                        Bienvenida,
                        <?php echo escapar($_SESSION['nombre']); ?>.
                        Desde aquí puedes supervisar los reportes
                        de mascotas registrados en PetConnect.
                    </p>
                </div>

                <div class="admin-icono">
                    🐾
                </div>

            </section>

            <?php if ($errorConsulta): ?>

                <div class="mensaje-formulario mensaje-error">
                    No fue posible cargar los reportes.
                    Inténtalo nuevamente.
                </div>

            <?php else: ?>

                <!-- ESTADÍSTICAS -->

                <section class="resumen-admin">

                    <article class="estadistica-admin estadistica-total">

                        <div class="estadistica-icono" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="4" width="14" height="17" rx="2"></rect>
                                <path d="M9 4.5h6M9 9h6M9 13h6M9 17h3"></path>
                                <path d="M9 2.8h6v3H9z"></path>
                            </svg>
                        </div>

                        <div>
                            <p>Total de reportes</p>
                            <h2><?php echo $totalReportes; ?></h2>
                        </div>

                    </article>

                    <article class="estadistica-admin estadistica-perdidas">

                        <div class="estadistica-icono" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="10.8" cy="10.8" r="6.8"></circle>
                                <path d="m16 16 4.2 4.2"></path>
                            </svg>
                        </div>

                        <div>
                            <p>Mascotas perdidas</p>
                            <h2><?php echo $perdidas; ?></h2>
                        </div>

                    </article>

                    <article class="estadistica-admin estadistica-encontradas">

                        <div class="estadistica-icono" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 10 9-7 9 7"></path>
                                <path d="M5.5 9v11h13V9M9.5 20v-6h5v6"></path>
                            </svg>
                        </div>

                        <div>
                            <p>Mascotas encontradas</p>
                            <h2><?php echo $encontradas; ?></h2>
                        </div>

                    </article>

                    <article class="estadistica-admin estadistica-activos">

                        <div class="estadistica-icono" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="8.5"></circle>
                                <path d="m8.5 12.2 2.3 2.3 4.8-5"></path>
                            </svg>
                        </div>

                        <div>
                            <p>Reportes activos</p>
                            <h2><?php echo $activos; ?></h2>
                        </div>

                    </article>

                    <article class="estadistica-admin estadistica-resueltos">

                        <div class="estadistica-icono" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.8 8.8c0 5.2-8.8 10.2-8.8 10.2S3.2 14 3.2 8.8A4.5 4.5 0 0 1 12 6.4a4.5 4.5 0 0 1 8.8 2.4Z"></path>
                            </svg>
                        </div>

                        <div>
                            <p>Reportes resueltos</p>
                            <h2><?php echo $resueltos; ?></h2>
                        </div>

                    </article>

                </section>

                <!-- LISTADO DE REPORTES -->

                <section class="administracion-reportes">

                    <div class="admin-titulo-seccion">

                        <div>
                            <span class="admin-etiqueta">
                                GESTIÓN DE MASCOTAS
                            </span>

                            <h2>Reportes registrados</h2>

                            <p>
                                Consulta la información de las mascotas
                                y los datos de contacto de sus responsables.
                            </p>
                        </div>

                        <span class="contador-reportes">
                            <?php echo $totalReportes; ?>
                            <?php echo $totalReportes === 1 ? 'reporte' : 'reportes'; ?>
                        </span>

                    </div>

                    <?php if (empty($reportes)): ?>

                        <div class="admin-vacio">

                            <span>🐾</span>

                            <h3>No hay reportes registrados</h3>

                            <p>
                                Cuando se publiquen nuevos reportes,
                                aparecerán aquí.
                            </p>

                        </div>

                    <?php else: ?>

                        <div class="admin-reportes-grid">

                            <?php foreach ($reportes as $reporte): ?>

                                <article class="admin-reporte-card">

                                    <!-- FOTOGRAFÍA -->

                                    <div class="admin-foto">

                                        <?php if (!empty($reporte['ruta_foto'])): ?>

                                            <img
                                                src="<?php echo BASE_URL . '/' . escapar($reporte['ruta_foto']); ?>"
                                                alt="Fotografía de <?php echo escapar($reporte['mascota'] ?: 'la mascota'); ?>">

                                        <?php else: ?>

                                            <span>🐾</span>

                                        <?php endif; ?>

                                        <span class="admin-etiqueta-reporte etiqueta-<?php echo escapar($reporte['tipo_reporte']); ?>">

                                            <?php echo $reporte['tipo_reporte'] === 'perdida'
                                                ? 'Perdida'
                                                : 'Encontrada'; ?>

                                        </span>

                                    </div>

                                    <!-- INFORMACIÓN DE LA MASCOTA -->

                                    <div class="admin-reporte-info">

                                        <div class="admin-reporte-titulo">

                                            <h3>
                                                <?php echo escapar(
                                                    $reporte['mascota'] ?: 'Sin nombre'
                                                ); ?>
                                            </h3>

                                            <span class="admin-numero">
                                                #<?php echo (int) $reporte['id_reporte']; ?>
                                            </span>

                                        </div>

                                        <div class="admin-datos">

                                            <p>
                                                <strong>Animal:</strong>
                                                <?php echo escapar($reporte['tipo_animal']); ?>
                                            </p>

                                            <p>
                                                <strong>Raza:</strong>
                                                <?php echo escapar($reporte['raza'] ?: 'No especificada'); ?>
                                            </p>

                                            <p>
                                                <strong>Color:</strong>
                                                <?php echo escapar($reporte['color']); ?>
                                            </p>

                                            <p>
                                                <strong>Sexo:</strong>
                                                <?php echo escapar($reporte['sexo']); ?>
                                            </p>

                                            <p>
                                                <strong>Tamaño:</strong>
                                                <?php echo escapar($reporte['tamano'] ?: 'Sin especificar'); ?>
                                            </p>

                                            <p>
                                                <strong>Características:</strong>
                                                <?php echo escapar(
                                                    $reporte['caracteristicas'] ?: 'Sin características adicionales.'
                                                ); ?>
                                            </p>

                                            <p>
                                                <strong>Provincia:</strong>
                                                <?php echo escapar($reporte['provincia']); ?>
                                            </p>

                                            <p>
                                                <strong>Cantón:</strong>
                                                <?php echo escapar($reporte['canton']); ?>
                                            </p>

                                            <p>
                                                <strong>Dirección adicional:</strong>
                                                <?php echo escapar(
                                                    $reporte['direccion_detalle'] ?: 'Sin referencias adicionales.'
                                                ); ?>
                                            </p>

                                            <p>
                                                <strong>Fecha del evento:</strong>
                                                <?php echo escapar(
                                                    date('d/m/Y', strtotime($reporte['fecha_evento']))
                                                ); ?>
                                            </p>

                                        </div>

                                        <!-- ESTADO -->

                                        <div class="admin-estado">

                                            <strong>Estado del reporte</strong>

                                            <span class="estado-<?php echo escapar($reporte['estado']); ?>">
                                                <?php echo ucfirst(escapar($reporte['estado'])); ?>
                                            </span>

                                        </div>

                                    </div>

                                    <!-- INFORMACIÓN DEL RESPONSABLE -->

                                    <div class="admin-contacto">

                                        <h4>
                                            <span>👤</span>
                                            Información del responsable
                                        </h4>

                                        <p>
                                            <strong>Nombre:</strong>
                                            <?php echo escapar($reporte['responsable']); ?>
                                        </p>

                                        <p>
                                            <strong>Correo:</strong>
                                            <?php echo escapar($reporte['correo']); ?>
                                        </p>

                                        <p>
                                            <strong>Teléfono:</strong>
                                            <?php echo escapar($reporte['telefono']); ?>
                                        </p>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                </section>

            <?php endif; ?>

        </div>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>