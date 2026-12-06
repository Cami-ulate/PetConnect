<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

function responderJson($datos, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    responderJson(['ok' => false, 'error' => 'Tu sesión terminó. Inicia sesión nuevamente.'], 401);
}

$idUsuario = (int) $_SESSION['id_usuario'];
$idConversacion = filter_input(INPUT_GET, 'id_conversacion', FILTER_VALIDATE_INT);

if (!$idConversacion || $idConversacion < 1) {
    responderJson(['ok' => false, 'error' => 'Conversación no válida.'], 400);
}

try {
    $acceso = $conexion->prepare(
        "SELECT id_conversacion
         FROM conversaciones
         WHERE id_conversacion = ?
           AND (id_usuario_iniciador = ? OR id_usuario_receptor = ?)
         LIMIT 1"
    );
    $acceso->bind_param('iii', $idConversacion, $idUsuario, $idUsuario);
    $acceso->execute();
    $permitida = $acceso->get_result()->fetch_assoc();
    $acceso->close();

    if (!$permitida) {
        responderJson(['ok' => false, 'error' => 'No tienes permiso para acceder a esta conversación.'], 403);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        $contenido = trim((string) ($_POST['contenido'] ?? ''));

        if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            responderJson(['ok' => false, 'error' => 'La sesión del formulario expiró. Recarga la página.'], 403);
        }
        if ($contenido === '') {
            responderJson(['ok' => false, 'error' => 'Escribe un mensaje antes de enviarlo.'], 422);
        }
        if (mb_strlen($contenido) > 2000) {
            responderJson(['ok' => false, 'error' => 'El mensaje no puede superar los 2000 caracteres.'], 422);
        }

        $insertar = $conexion->prepare(
            "INSERT INTO mensajes (id_conversacion, id_usuario_emisor, contenido)
             VALUES (?, ?, ?)"
        );
        $insertar->bind_param('iis', $idConversacion, $idUsuario, $contenido);
        $insertar->execute();
        $nuevoId = (int) $conexion->insert_id;
        $insertar->close();

        $actualizar = $conexion->prepare(
            "UPDATE conversaciones
             SET ultimo_mensaje = CURRENT_TIMESTAMP
             WHERE id_conversacion = ?"
        );
        $actualizar->bind_param('i', $idConversacion);
        $actualizar->execute();
        $actualizar->close();

        $obtener = $conexion->prepare(
            "SELECT id_mensaje, id_usuario_emisor, contenido, fecha_envio
             FROM mensajes
             WHERE id_mensaje = ? LIMIT 1"
        );
        $obtener->bind_param('i', $nuevoId);
        $obtener->execute();
        $mensaje = $obtener->get_result()->fetch_assoc();
        $obtener->close();

        responderJson(['ok' => true, 'messages' => [$mensaje]]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        responderJson(['ok' => false, 'error' => 'Método no permitido.'], 405);
    }

    $desde = filter_input(INPUT_GET, 'desde', FILTER_VALIDATE_INT);
    $desde = ($desde && $desde > 0) ? $desde : 0;

    $consulta = $conexion->prepare(
        "SELECT id_mensaje, id_usuario_emisor, contenido, fecha_envio
         FROM mensajes
         WHERE id_conversacion = ? AND id_mensaje > ?
         ORDER BY id_mensaje ASC"
    );
    $consulta->bind_param('ii', $idConversacion, $desde);
    $consulta->execute();
    $mensajes = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();

    $marcar = $conexion->prepare(
        "UPDATE mensajes
         SET leido_en = CURRENT_TIMESTAMP
         WHERE id_conversacion = ?
           AND id_usuario_emisor <> ?
           AND leido_en IS NULL"
    );
    $marcar->bind_param('ii', $idConversacion, $idUsuario);
    $marcar->execute();
    $marcar->close();

    responderJson(['ok' => true, 'messages' => $mensajes]);
} catch (mysqli_sql_exception $error) {
    error_log('Error API conversación PetConnect: ' . $error->getMessage());
    responderJson(['ok' => false, 'error' => 'No fue posible actualizar la conversación.'], 500);
}
