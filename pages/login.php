<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$errores = [];
$mensajeExito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresa un correo electrónico válido.";
    }

    if ($password === "") {
        $errores[] = "La contraseña es obligatoria.";
    }

    if (empty($errores)) {

        $consulta = $conexion->prepare(
            "SELECT id_usuario, nombre, correo, password_hash
             FROM usuarios
             WHERE correo = ?"
        );

        $consulta->bind_param("s", $correo);
        $consulta->execute();
        $consulta->store_result();

        if ($consulta->num_rows === 1) {

            $passwordHash = '';
            $consulta->bind_result(
                $idUsuario,
                $nombreUsuario,
                $correoUsuario,
                $passwordHash
            );

            if (
                $consulta->fetch() && !empty($passwordHash) &&
                password_verify($password, $passwordHash)
            ) {
                session_regenerate_id(true);
                
                $_SESSION["id_usuario"] = $idUsuario;
                $_SESSION["nombre"] = $nombreUsuario;
                $_SESSION["correo"] = $correoUsuario;

                $consulta->close();

                header("Location: " . BASE_URL . "/index.php");
                exit;
            } else {
                $errores[] = "Correo electrónico o contraseña incorrectos.";
            }
        } else {
            $errores[] = "Correo electrónico o contraseña incorrectos.";
        }

        $consulta->close();
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | PetConnect</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="registro-section">

        <div class="registro-container">

            <div class="registro-header">

                <span class="registro-icon">🐾</span>

                <h1>¡Bienvenido de nuevo!</h1>

                <p>
                    Inicia sesión en PetConnect y continúa ayudando
                    a reunir mascotas con sus familias.
                </p>

            </div>

            <form class="registro-form" method="POST" action="">

                <?php if (!empty($errores)): ?>
                    <div class="mensaje-formulario mensaje-error">
                        <?php foreach ($errores as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($mensajeExito !== ""): ?>
                    <div class="mensaje-formulario mensaje-exito">
                        <?php echo htmlspecialchars($mensajeExito); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">

                    <label for="correo">Correo electrónico</label>

                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        placeholder="ejemplo@correo.com"
                        autocomplete="email"
                        required>

                </div>

                <div class="form-group">

                    <label for="password">Contraseña</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required>

                </div>

                <button type="submit" class="btn-registro">
                    Iniciar sesión
                </button>

            </form>

            <div class="registro-login">

                <p>
                    ¿Todavía no tienes una cuenta?

                    <a href="<?php echo BASE_URL; ?>/pages/registro.php">
                        Regístrate aquí
                    </a>
                </p>

            </div>

        </div>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>