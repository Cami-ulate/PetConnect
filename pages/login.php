<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$errores = [];
$mensajeExito = "";
$correo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validar correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingresa un correo electrónico válido.";
    }

    // Validar contraseña
    if (!is_string($password) || $password === "") {
        $errores[] = "La contraseña es obligatoria.";
    }

    if (empty($errores)) {

        try {

            $consulta = $conexion->prepare(
                "SELECT id_usuario, nombre, correo, password_hash, rol
                 FROM usuarios
                 WHERE correo = ?
                 LIMIT 1"
            );

            $consulta->bind_param("s", $correo);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $usuario = $resultado->fetch_assoc();

            $consulta->close();

            if (
                $usuario &&
                !empty($usuario['password_hash']) &&
                password_verify($password, $usuario['password_hash'])
            ) {

                // Validar rol
                if (!in_array(
                    $usuario['rol'],
                    ['usuario', 'administrador'],
                    true
                )) {
                    throw new RuntimeException("Rol de usuario no válido.");
                }

                // Renovar identificador de sesión
                session_regenerate_id(true);

                // Guardar información del usuario
                $_SESSION["id_usuario"] = (int) $usuario['id_usuario'];
                $_SESSION["nombre"] = $usuario['nombre'];
                $_SESSION["correo"] = $usuario['correo'];
                $_SESSION["rol"] = $usuario['rol'];

                // Redirigir al inicio
                header("Location: " . BASE_URL . "/index.php");
                exit;
            } else {

                $errores[] = "Correo electrónico o contraseña incorrectos.";
            }
        } catch (mysqli_sql_exception $error) {

            error_log("Error en login PetConnect: " . $error->getMessage());

            $errores[] = "No fue posible procesar el inicio de sesión.";
        } catch (RuntimeException $error) {

            error_log("Error de rol PetConnect: " . $error->getMessage());

            $errores[] = "No fue posible validar tu cuenta. Contacta al administrador.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | PetConnect</title>

    <link rel="stylesheet"
        href="<?php echo BASE_URL; ?>/assets/css/styles.css">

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

                            <p>
                                <?php echo htmlspecialchars(
                                    $error,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </p>

                        <?php endforeach; ?>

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
                        value="<?php echo htmlspecialchars(
                                    $correo,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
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

</body>

</html>