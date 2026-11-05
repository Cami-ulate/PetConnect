<?php
require_once __DIR__ . '/funciones.php';
?>

<header class="header">
    <div class="container navbar">

        <a href="<?php echo BASE_URL; ?>/index.php" class="logo">
            PetConnect
        </a>

        <nav class="nav-menu">

            <a href="<?php echo BASE_URL; ?>/index.php">Inicio</a>

            <a href="<?php echo BASE_URL; ?>/pages/busqueda.php">
                Buscar mascotas
            </a>

            <?php if (isset($_SESSION["id_usuario"])): ?>

                <span>
                    Hola, <?php echo escapar($_SESSION["nombre"]); ?>
                </span>

                <a href="<?php echo BASE_URL; ?>/includes/administrar.php">
                    Mis reportes
                </a>

                <a href="<?php echo BASE_URL; ?>/pages/logout.php"
                    class="btn-login">
                    Cerrar sesión
                </a>

            <?php else: ?>

                <a href="<?php echo BASE_URL; ?>/pages/registro.php">
                    Registrarse
                </a>

                <a href="<?php echo BASE_URL; ?>/pages/login.php"
                    class="btn-login">
                    Iniciar sesión
                </a>

            <?php endif; ?>

        </nav>

    </div>
</header>