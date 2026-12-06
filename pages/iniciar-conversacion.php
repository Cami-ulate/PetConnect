<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['id_usuario'])) {
    header('Location: ' . BASE_URL . '/pages/login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/pages/busqueda.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit('La solicitud expiró. Regresa a la búsqueda e inténtalo nuevamente.');
}

$idUsuario = (int) $_SESSION['id_usuario'];
$idReporte = filter_input(INPUT_POST, 'id_reporte', FILTER_VALIDATE_INT);
if (!$idReporte || $idReporte < 1) {
    header('Location: ' . BASE_URL . '/pages/busqueda.php');
    exit;
}

try {
    $consultaReporte = $conexion->prepare(
        "SELECT id_usuario FROM reportes
         WHERE id_reporte = ? AND estado = 'activo' LIMIT 1"
    );
    $consultaReporte->bind_param('i', $idReporte);
    $consultaReporte->execute();
    $reporte = $consultaReporte->get_result()->fetch_assoc();
    $consultaReporte->close();

    if (!$reporte) {
        http_response_code(404);
        exit('Este reporte ya no está disponible.');
    }

    $idResponsable = (int) $reporte['id_usuario'];
    if ($idResponsable === $idUsuario) {
        http_response_code(403);
        exit('No puedes iniciar una conversación desde tu propio reporte.');
    }

    $buscar = $conexion->prepare(
        "SELECT id_conversacion
         FROM conversaciones
         WHERE id_reporte = ?
           AND (
                (id_usuario_iniciador = ? AND id_usuario_receptor = ?)
                OR
                (id_usuario_iniciador = ? AND id_usuario_receptor = ?)
           )
         LIMIT 1"
    );
    $buscar->bind_param('iiiii', $idReporte, $idUsuario, $idResponsable, $idResponsable, $idUsuario);
    $buscar->execute();
    $existente = $buscar->get_result()->fetch_assoc();
    $buscar->close();

    if ($existente) {
        $idConversacion = (int) $existente['id_conversacion'];
    } else {
        $insertar = $conexion->prepare(
            "INSERT INTO conversaciones
                (id_reporte, id_usuario_iniciador, id_usuario_receptor)
             VALUES (?, ?, ?)"
        );
        $insertar->bind_param('iii', $idReporte, $idUsuario, $idResponsable);
        $insertar->execute();
        $idConversacion = (int) $conexion->insert_id;
        $insertar->close();
    }

    header('Location: ' . BASE_URL . '/pages/conversacion.php?id=' . $idConversacion);
    exit;
} catch (mysqli_sql_exception $error) {
    error_log('Error al iniciar conversación PetConnect: ' . $error->getMessage());
    http_response_code(500);
    exit('No fue posible iniciar la conversación. Inténtalo nuevamente.');
}
