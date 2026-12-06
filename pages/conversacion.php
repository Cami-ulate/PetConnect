<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/funciones.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ' . BASE_URL . '/pages/login.php');
    exit;
}

$idUsuario = (int) $_SESSION['id_usuario'];
$idConversacion = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idConversacion || $idConversacion < 1) {
    header('Location: ' . BASE_URL . '/pages/mensajes.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    $consulta = $conexion->prepare(
        "SELECT c.id_conversacion, c.id_reporte,
                r.tipo_reporte, r.ruta_foto,
                m.nombre AS nombre_mascota,
                CASE WHEN c.id_usuario_iniciador = ? THEN receptor.nombre
                     ELSE iniciador.nombre END AS nombre_contacto
         FROM conversaciones c
         INNER JOIN usuarios iniciador ON iniciador.id_usuario = c.id_usuario_iniciador
         INNER JOIN usuarios receptor ON receptor.id_usuario = c.id_usuario_receptor
         INNER JOIN reportes r ON r.id_reporte = c.id_reporte
         INNER JOIN mascotas m ON m.id_mascota = r.id_mascota
         WHERE c.id_conversacion = ?
           AND (c.id_usuario_iniciador = ? OR c.id_usuario_receptor = ?)
         LIMIT 1"
    );
    $consulta->bind_param('iiii', $idUsuario, $idConversacion, $idUsuario, $idUsuario);
    $consulta->execute();
    $conversacion = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (!$conversacion) {
        http_response_code(404);
        exit('No encontramos esta conversación o no tienes permiso para verla.');
    }

    $marcar = $conexion->prepare(
        "UPDATE mensajes SET leido_en = CURRENT_TIMESTAMP
         WHERE id_conversacion = ? AND id_usuario_emisor <> ? AND leido_en IS NULL"
    );
    $marcar->bind_param('ii', $idConversacion, $idUsuario);
    $marcar->execute();
    $marcar->close();

    $consultaMensajes = $conexion->prepare(
        "SELECT id_mensaje, id_usuario_emisor, contenido, fecha_envio
         FROM mensajes
         WHERE id_conversacion = ?
         ORDER BY id_mensaje ASC"
    );
    $consultaMensajes->bind_param('i', $idConversacion);
    $consultaMensajes->execute();
    $mensajes = $consultaMensajes->get_result()->fetch_all(MYSQLI_ASSOC);
    $consultaMensajes->close();
} catch (mysqli_sql_exception $error) {
    error_log('Error al cargar conversación PetConnect: ' . $error->getMessage());
    http_response_code(500);
    exit('No fue posible cargar la conversación.');
}

$ultimoIdMensaje = empty($mensajes) ? 0 : (int) end($mensajes)['id_mensaje'];
$fotoReporte = trim((string) ($conversacion['ruta_foto'] ?? ''));
$fotoUrl = '';
if ($fotoReporte !== '') {
    // Las rutas guardadas por PetConnect son relativas a la raíz del proyecto.
    $fotoUrl = BASE_URL . '/' . ltrim($fotoReporte, '/');
}
$nombreMascota = $conversacion['nombre_mascota'] ?: 'Mascota sin nombre';
$tipoReporteTexto = $conversacion['tipo_reporte'] === 'perdida'
    ? 'Mascota perdida'
    : 'Mascota encontrada';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversación | PetConnect</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/mensajes.css">
</head>

<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="mensajes-page">
        <div class="mensajes-container">
            <a class="volver-mensajes" href="<?php echo BASE_URL; ?>/pages/mensajes.php">← Volver a mis mensajes</a>

            <header class="mensajes-heading">
                <span class="mensajes-eyebrow">CONVERSACIÓN SOBRE UN REPORTE</span>
                <h1><?php echo escapar($conversacion['nombre_contacto']); ?></h1>
                <p><?php echo escapar($tipoReporteTexto); ?> · <?php echo escapar($nombreMascota); ?></p>
            </header>

            <section class="chat-panel">
                <div class="chat-reporte">
                    <?php if ($fotoUrl !== ''): ?>
                        <img src="<?php echo escapar($fotoUrl); ?>" alt="Fotografía de <?php echo escapar($nombreMascota); ?>" class="chat-reporte-foto">
                    <?php else: ?>
                        <div class="chat-reporte-foto chat-reporte-sin-foto" aria-hidden="true">🐾</div>
                    <?php endif; ?>
                    <div class="chat-reporte-info">
                        <span class="chat-reporte-etiqueta">REPORTE RELACIONADO</span>
                        <strong><?php echo escapar($nombreMascota); ?></strong>
                        <span><?php echo escapar($tipoReporteTexto); ?></span>
                    </div>
                    <a class="chat-ver-reportes" href="<?php echo BASE_URL; ?>/pages/busqueda.php">Ver reportes</a>
                </div>

                <div
                    class="chat-mensajes"
                    id="chatMensajes"
                    aria-live="polite"
                    data-conversation-id="<?php echo (int) $idConversacion; ?>"
                    data-current-user="<?php echo $idUsuario; ?>"
                    data-last-message-id="<?php echo $ultimoIdMensaje; ?>"
                    data-api-url="<?php echo BASE_URL; ?>/pages/api-conversacion.php"
                    data-csrf="<?php echo escapar($_SESSION['csrf_token']); ?>">
                    <?php if (empty($mensajes)): ?>
                        <div class="chat-vacio" id="chatVacio">
                            <span>Esta conversación está lista.</span>
                            <p>Envía el primer mensaje para comenzar a hablar sobre el reporte.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($mensajes as $mensaje): ?>
                            <?php $esMio = (int) $mensaje['id_usuario_emisor'] === $idUsuario; ?>
                            <div class="chat-fila <?php echo $esMio ? 'chat-fila-mio' : 'chat-fila-otro'; ?>" data-message-id="<?php echo (int) $mensaje['id_mensaje']; ?>">
                                <div class="chat-burbuja <?php echo $esMio ? 'chat-burbuja-mia' : 'chat-burbuja-otra'; ?>">
                                    <p><?php echo nl2br(escapar($mensaje['contenido'])); ?></p>
                                    <time><?php echo escapar(date('d/m/Y H:i', strtotime($mensaje['fecha_envio']))); ?></time>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <p class="chat-error" id="chatError" role="alert" hidden></p>

                <form class="chat-formulario" id="chatFormulario">
                    <input type="hidden" name="csrf_token" value="<?php echo escapar($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="id_conversacion" value="<?php echo (int) $idConversacion; ?>">
                    <label class="visually-hidden" for="contenido">Escribe un mensaje</label>
                    <textarea id="contenido" name="contenido" rows="2" maxlength="2000" placeholder="Escribe tu mensaje..." required></textarea>
                    <button type="submit" class="mensajes-cta" id="chatEnviar">Enviar</button>
                </form>
                <p class="chat-aviso">Los mensajes se actualizan automáticamente. Mantén la conversación respetuosa y relacionada con el reporte.</p>
            </section>
        </div>
    </main>

    <script src="<?php echo BASE_URL; ?>/assets/js/chat.js" defer></script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>

</html>