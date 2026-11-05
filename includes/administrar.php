<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/funciones.php';

// Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

// Obtener los reportes del usuario actual
$idUsuario = (int) $_SESSION['id_usuario'];

$sql = "SELECT r.id_reporte, r.tipo_reporte, r.fecha_evento,
               r.ruta_foto, r.estado,
               m.nombre, m.raza, m.color, m.sexo, m.tamano, m.caracteristicas,
               t.nombre AS tipo_animal,
               u.provincia, u.canton
        FROM reportes r
        JOIN mascotas m ON m.id_mascota = r.id_mascota
        JOIN tipos_animal t ON t.id_tipo = m.id_tipo
        JOIN ubicaciones u ON u.id_ubicacion = r.id_ubicacion
        WHERE r.id_usuario = ?
        ORDER BY r.fecha_publicacion DESC";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $idUsuario);
$consulta->execute();

$resultado = $consulta->get_result();
$reportes = $resultado->fetch_all(MYSQLI_ASSOC);

$consulta->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis reportes | PetConnect</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>

<body>

    <?php include __DIR__ . '/header.php'; ?>

    <main class="container">

        <div class="encabezado-reportes">

            <h2>Mis reportes</h2>

            <p>Desde aquí puedes consultar los reportes que has publicado.</p>

            <div class="acciones-reportes">

                <a href="<?php echo BASE_URL; ?>/pages/formularioM.php">
                    + Registrar mascota perdida
                </a>

                <a href="<?php echo BASE_URL; ?>/formularioE.php">
                    + Registrar mascota encontrada
                </a>

            </div>

        </div>

        <?php if (empty($reportes)): ?>

            <p>No tienes reportes registrados todavía.</p>

        <?php else: ?>

            <div class="reportes">

                <?php foreach ($reportes as $reporte): ?>

                    <article class="tarjeta">

                        <?php if (!empty($reporte['ruta_foto'])): ?>
                            <img
                                src="<?php echo BASE_URL . '/' . escapar($reporte['ruta_foto']); ?>"
                                alt="Fotografía de la mascota">
                        <?php else: ?>
                            <p>Sin fotografía disponible.</p>
                        <?php endif; ?>

                        <h3>
                            <?php
                            echo !empty($reporte['nombre'])
                                ? escapar($reporte['nombre'])
                                : 'Sin nombre';
                            ?>
                        </h3>

                        <p>
                            <strong>Reporte:</strong>
                            <?php echo escapar($reporte['tipo_reporte']); ?>
                        </p>

                        <p>
                            <strong>Animal:</strong>
                            <?php echo escapar($reporte['tipo_animal']); ?>
                        </p>

                        <p>
                            <strong>Raza:</strong>
                            <?php echo escapar($reporte['raza'] ?? 'No especificada'); ?>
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
                            <?php echo escapar($reporte['tamano'] ?? 'Sin dato'); ?>
                        </p>

                        <p>
                            <strong>Fecha:</strong>
                            <?php echo escapar(date('d/m/Y', strtotime($reporte['fecha_evento']))); ?>
                        </p>

                        <p>
                            <strong>Ubicación:</strong>
                            <?php echo escapar($reporte['canton'] . ', ' . $reporte['provincia']); ?>
                        </p>

                        <p>
                            <strong>Estado:</strong>
                            <?php echo escapar($reporte['estado']); ?>
                        </p>

                        <p>
                            <strong>Características:</strong>
                            <?php echo escapar($reporte['caracteristicas'] ?? 'Sin características adicionales.'); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php include __DIR__ . '/footer.php'; ?>