<?php

require_once __DIR__ . '/funciones.php';

$usuarioAutenticado = isset($_SESSION["id_usuario"]);

$esAdministrador = (
    $usuarioAutenticado &&
    ($_SESSION["rol"] ?? '') === "administrador"
);

// Contador global de mensajes pendientes para el icono de la barra.
$mensajesNoLeidos = 0;

if ($usuarioAutenticado) {
    require_once __DIR__ . '/../config/database.php';

    try {
        $consultaNoLeidos = $conexion->prepare(
            "SELECT COUNT(*) AS total
             FROM mensajes m
             INNER JOIN conversaciones c
                ON c.id_conversacion = m.id_conversacion
             WHERE (c.id_usuario_iniciador = ? OR c.id_usuario_receptor = ?)
               AND m.id_usuario_emisor <> ?
               AND m.leido_en IS NULL"
        );

        $idUsuarioNav = (int) $_SESSION['id_usuario'];
        $consultaNoLeidos->bind_param('iii', $idUsuarioNav, $idUsuarioNav, $idUsuarioNav);
        $consultaNoLeidos->execute();
        $filaNoLeidos = $consultaNoLeidos->get_result()->fetch_assoc();
        $mensajesNoLeidos = (int) ($filaNoLeidos['total'] ?? 0);
        $consultaNoLeidos->close();
    } catch (mysqli_sql_exception $error) {
        error_log('Error al consultar mensajes no leídos del encabezado: ' . $error->getMessage());
        $mensajesNoLeidos = 0;
    }
}

?>

<header class="site-header">

    <div class="container site-navbar">

        <!-- LOGO -->
        <a href="<?php echo BASE_URL; ?>/index.php" class="brand">

            <img
                src="<?php echo BASE_URL; ?>/assets/img/logo-petconnect.png"
                alt="PetConnect"
                class="brand-logo">

        </a>


        <!-- NAVEGACIÓN -->
        <nav class="site-nav">

            <a href="<?php echo BASE_URL; ?>/index.php"
                class="nav-link">
                Inicio
            </a>

            <a href="<?php echo BASE_URL; ?>/pages/busqueda.php"
                class="nav-link">
                Buscar mascotas
            </a>


            <?php if ($usuarioAutenticado): ?>

                <a href="<?php echo BASE_URL; ?>/includes/administrar.php"
                    class="nav-link">
                    Mis reportes
                </a>

                <?php if ($esAdministrador): ?>

                    <a href="<?php echo BASE_URL; ?>/pages/admin.php"
                        class="nav-link nav-admin">
                        Administración
                    </a>

                <?php endif; ?>

                <div class="nav-user">

                    <span class="user-indicator"></span>

                    <span class="nav-saludo">
                        <?php echo escapar($_SESSION["nombre"]); ?>
                    </span>

                </div>

                <a href="<?php echo BASE_URL; ?>/pages/logout.php"
                    class="nav-button nav-button-outline">
                    Cerrar sesión
                </a>

                <a href="<?php echo BASE_URL; ?>/pages/mensajes.php"
                    class="nav-messages-icon"
                    aria-label="<?php echo $mensajesNoLeidos > 0 ? 'Mensajes, ' . $mensajesNoLeidos . ' sin leer' : 'Mensajes'; ?>"
                    title="Mensajes">
                    <svg viewBox="0 0 24 24" aria-hidden="true" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" />
                    </svg>
                    <?php if ($mensajesNoLeidos > 0): ?>
                        <span class="nav-messages-badge">
                            <?php echo $mensajesNoLeidos > 99 ? '99+' : $mensajesNoLeidos; ?>
                        </span>
                    <?php endif; ?>
                </a>

            <?php else: ?>

                <a href="<?php echo BASE_URL; ?>/pages/registro.php"
                    class="nav-link">
                    Registrarse
                </a>

                <a href="<?php echo BASE_URL; ?>/pages/login.php"
                    class="nav-button">
                    Iniciar sesión
                    <span aria-hidden="true">→</span>
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>