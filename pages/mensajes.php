<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/funciones.php';

// Solo los usuarios autenticados pueden consultar su bandeja.
if (!isset($_SESSION['id_usuario'])) {
    header('Location: ' . BASE_URL . '/pages/login.php');
    exit;
}

$idUsuario = (int) $_SESSION['id_usuario'];
$conversaciones = [];
$errorConsulta = false;

$sql = "SELECT
            c.id_conversacion,
            c.id_reporte,
            c.fecha_creacion,
            c.ultimo_mensaje,
            CASE
                WHEN c.id_usuario_iniciador = ? THEN receptor.nombre
                ELSE iniciador.nombre
            END AS nombre_contacto,
            r.tipo_reporte,
            r.ruta_foto,
            m.nombre AS nombre_mascota,
            (
                SELECT msg.contenido
                FROM mensajes msg
                WHERE msg.id_conversacion = c.id_conversacion
                ORDER BY msg.id_mensaje DESC
                LIMIT 1
            ) AS ultimo_texto,
            (
                SELECT COUNT(*)
                FROM mensajes pendientes
                WHERE pendientes.id_conversacion = c.id_conversacion
                  AND pendientes.id_usuario_emisor <> ?
                  AND pendientes.leido_en IS NULL
            ) AS mensajes_no_leidos
        FROM conversaciones c
        INNER JOIN usuarios iniciador
            ON iniciador.id_usuario = c.id_usuario_iniciador
        INNER JOIN usuarios receptor
            ON receptor.id_usuario = c.id_usuario_receptor
        INNER JOIN reportes r
            ON r.id_reporte = c.id_reporte
        INNER JOIN mascotas m
            ON m.id_mascota = r.id_mascota
        WHERE c.id_usuario_iniciador = ?
           OR c.id_usuario_receptor = ?
        ORDER BY COALESCE(c.ultimo_mensaje, c.fecha_creacion) DESC";

try {
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param('iiii', $idUsuario, $idUsuario, $idUsuario, $idUsuario);
    $consulta->execute();
    $resultado = $consulta->get_result();
    $conversaciones = $resultado->fetch_all(MYSQLI_ASSOC);
    $consulta->close();
} catch (mysqli_sql_exception $error) {
    error_log('Error al cargar bandeja de mensajes: ' . $error->getMessage());
    $errorConsulta = true;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis mensajes | PetConnect</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/mensajes.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="mensajes-page">
        <div class="mensajes-container">
            <header class="mensajes-heading">
                <span class="mensajes-eyebrow">CONECTAMOS PERSONAS</span>
                <h1>Mis mensajes</h1>
                <p>Aquí encontrarás las conversaciones relacionadas con los reportes de mascotas.</p>
            </header>

            <?php if ($errorConsulta): ?>
                <section class="mensajes-estado mensajes-error">
                    <h2>No pudimos cargar tus conversaciones</h2>
                    <p>Inténtalo nuevamente. Si el problema continúa, revisaremos la conexión.</p>
                </section>
            <?php elseif (empty($conversaciones)): ?>
                <section class="mensajes-estado">
                    <div class="mensajes-estado-icono" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H6l-3 2v-9.5A7.5 7.5 0 0 1 10.5 4H12" />
                            <path d="M16 3h5v5M21 3l-7 7" />
                        </svg>
                    </div>
                    <h2>Todavía no tienes mensajes</h2>
                    <p>Cuando contactes a una persona desde uno de sus reportes, tu conversación aparecerá aquí.</p>
                    <a class="mensajes-cta" href="<?php echo BASE_URL; ?>/pages/busqueda.php">Explorar reportes</a>
                </section>
            <?php else: ?>
                <section class="mensajes-lista" aria-label="Lista de conversaciones">
                    <?php foreach ($conversaciones as $conversacion): ?>
                        <?php
                        $nombreMascota = $conversacion['nombre_mascota'] ?: 'Mascota sin nombre';
                        $ultimoTexto = $conversacion['ultimo_texto'] ?: 'Conversación iniciada. ¡Envía el primer mensaje!';
                        $fecha = $conversacion['ultimo_mensaje'] ?: $conversacion['fecha_creacion'];
                        $cantidadNoLeidos = (int) $conversacion['mensajes_no_leidos'];
                        $esNoLeida = $cantidadNoLeidos > 0;
                        $marcaTiempo = strtotime($fecha);
                        $hoy = date('Y-m-d');
                        $ayer = date('Y-m-d', strtotime('-1 day'));
                        if (date('Y-m-d', $marcaTiempo) === $hoy) {
                            $fechaVisible = 'Hoy · ' . date('H:i', $marcaTiempo);
                        } elseif (date('Y-m-d', $marcaTiempo) === $ayer) {
                            $fechaVisible = 'Ayer · ' . date('H:i', $marcaTiempo);
                        } else {
                            $fechaVisible = date('d/m/Y', $marcaTiempo);
                        }
                        $fotoReporte = trim((string) ($conversacion['ruta_foto'] ?? ''));
                        $fotoUrl = $fotoReporte !== ''
                            ? BASE_URL . '/' . ltrim($fotoReporte, '/')
                            : '';
                        ?>
                        <a class="mensaje-item <?php echo $esNoLeida ? 'mensaje-item-no-leido' : ''; ?>"
                            href="<?php echo BASE_URL; ?>/pages/conversacion.php?id=<?php echo (int) $conversacion['id_conversacion']; ?>">
                            <?php if ($fotoUrl !== ''): ?>
                                <img class="mensaje-avatar mensaje-avatar-foto"
                                    src="<?php echo escapar($fotoUrl); ?>"
                                    alt="Foto de <?php echo escapar($nombreMascota); ?>"
                                    loading="lazy">
                            <?php else: ?>
                                <span class="mensaje-avatar" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 16.5c0-2.2 1.8-4 4-4h8c2.2 0 4 1.8 4 4V20H4v-3.5Z" />
                                        <circle cx="9" cy="8" r="2.5" />
                                        <circle cx="16" cy="8" r="2.5" />
                                    </svg>
                                </span>
                            <?php endif; ?>
                            <span class="mensaje-resumen">
                                <span class="mensaje-linea-superior">
                                    <span class="mensaje-nombre"><?php echo escapar($conversacion['nombre_contacto']); ?></span>
                                    <time class="mensaje-fecha-movil"><?php echo escapar($fechaVisible); ?></time>
                                </span>
                                <span class="mensaje-reporte">
                                    <?php echo $conversacion['tipo_reporte'] === 'perdida' ? 'Mascota perdida' : 'Mascota encontrada'; ?>
                                    · <?php echo escapar($nombreMascota); ?>
                                </span>
                                <span class="mensaje-ultimo"><?php echo escapar($ultimoTexto); ?></span>
                            </span>
                            <span class="mensaje-meta">
                                <time><?php echo escapar($fechaVisible); ?></time>
                                <?php if ($esNoLeida): ?>
                                    <span class="mensaje-no-leidos" aria-label="<?php echo $cantidadNoLeidos; ?> mensajes sin leer">
                                        <?php echo $cantidadNoLeidos > 99 ? '99+' : $cantidadNoLeidos; ?>
                                    </span>
                                <?php endif; ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>