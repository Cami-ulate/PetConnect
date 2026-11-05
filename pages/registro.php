<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';


$errores = [];
$mensajeExito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmarPassword = $_POST["confirmar_password"] ?? "";

    if ($nombre === "") {
        $errores[] = "El nombre completo es obligatorio.";
    } elseif (strlen($nombre) > 100) {
        $errores[] = "El nombre es demasiado largo.";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresa un correo electrónico válido.";
    }

    if (!preg_match('/^[0-9]{8}$/', $telefono)) {
        $errores[] = "Ingresa un número de teléfono válido de 8 dígitos.";
    }

    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener al menos 8 caracteres.";
    }

    if ($password !== $confirmarPassword) {
        $errores[] = "Las contraseñas no coinciden.";
    }

    if (empty($errores)) {

        $consulta = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE correo = ?"
        );

        $consulta->bind_param("s", $correo);
        $consulta->execute();
        $consulta->store_result();

        if ($consulta->num_rows > 0) {

            $errores[] = "Este correo electrónico ya está registrado.";
        } else {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insertar = $conexion->prepare(
                "INSERT INTO usuarios (nombre, correo, telefono, password_hash)
             VALUES (?, ?, ?, ?)"
            );

            $insertar->bind_param(
                "ssss",
                $nombre,
                $correo,
                $telefono,
                $passwordHash
            );

            if ($insertar->execute()) {

                $mensajeExito = "¡Tu cuenta se ha creado correctamente!";
            } else {

                $errores[] = "Error al guardar: " . $insertar->error;
            }

            $insertar->close();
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

    <title>Crear cuenta | PetConnect</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="registro-section">

        <div class="registro-container">

            <div class="registro-header">
                <h1>¡Únete a PetConnect!</h1>

                <p>
                    Crea tu cuenta y ayúdanos a facilitar el reencuentro
                    de las mascotas con sus familias.
                </p>
            </div>

            <form class="registro-form" id="registroForm" method="POST" action="">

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
                    <label for="nombre">Nombre completo</label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Ingresa tu nombre completo"
                        autocomplete="name"
                        required>
                </div>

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
                    <label for="telefono">Número de teléfono</label>

                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        placeholder="Ejemplo: 8888-8888"
                        inputmode="numeric"
                        pattern="[0-9]{8}"
                        maxlength="8"
                        minlength="8"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Crea una contraseña"
                        minlength="8"
                        autocomplete="new-password"
                        required>

                    <small>Debe contener al menos 8 caracteres.</small>
                </div>

                <div class="form-group">
                    <label for="confirmar_password">
                        Confirmar contraseña
                    </label>

                    <input
                        type="password"
                        id="confirmar_password"
                        name="confirmar_password"
                        placeholder="Escribe nuevamente tu contraseña"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <p id="mensajeRegistro"
                    class="mensaje-formulario"
                    aria-live="polite"></p>

                <button type="submit" class="btn-registro">
                    Crear mi cuenta
                </button>

            </form>

            <div class="registro-login">
                <p>
                    ¿Ya tienes una cuenta?
                    <a href="<?php echo BASE_URL; ?>/pages/login.php">
                        Inicia sesión
                    </a>
                </p>
            </div>

        </div>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>