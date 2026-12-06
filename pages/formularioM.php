<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$resultadoUbicaciones = $conexion->query(
    "SELECT provincia, canton FROM ubicaciones ORDER BY provincia, canton"
);

$ubicaciones = [];

while ($fila = $resultadoUbicaciones->fetch_assoc()) {
    $ubicaciones[] = $fila;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar mascota perdida | PetConnect</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="contenedor formulario-reporte">
        <div class="formulario-container">

            <div class="formulario-header">
                <span class="formulario-icono">🐾</span>
                <p class="tagline">Ayúdanos a reunir familias</p>
                <h1>Registrar mascota perdida</h1>
                <p>Completa la información para ayudar a encontrar a tu mascota.</p>
            </div>

            <form class="formulario-reporte-form"
                action="<?php echo BASE_URL; ?>/pages/guardar.php"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <input type="hidden" name="tipo_reporte" value="perdida">


                <div class="campo-formulario">
                    <label for="nombre">Nombre de la mascota</label>
                    <input type="text" id="nombre" name="nombre" maxlength="60">
                </div>

                <div class="campo-formulario">
                    <label for="animal">Tipo de animal</label>
                    <select id="animal" name="animal" required>
                        <option value="">Selecciona una opción</option>
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Ave">Ave</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="raza">Raza</label>
                    <input type="text" id="raza" name="raza" maxlength="80">
                </div>

                <div class="campo-formulario">
                    <label for="color">Color</label>
                    <input type="text" id="color" name="color" maxlength="40" required>
                </div>

                <div class="campo-formulario">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo" required>
                        <option value="Desconocido">Desconocido</option>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>

                <div class="campo-formulario">
                    <label for="tamano">Tamaño</label>
                    <select id="tamano" name="tamano">
                        <option value="">No especificado</option>
                        <option value="Pequeño">Pequeño</option>
                        <option value="Mediano">Mediano</option>
                        <option value="Grande">Grande</option>
                    </select>
                </div>

                <div class="campo-formulario campo-completo">
                    <label for="caracteristicas">Características particulares</label>
                    <textarea id="caracteristicas" name="caracteristicas"
                        placeholder="Describe las señas particulares de tu mascota..."></textarea>
                </div>

                <div class="campo-formulario campo-completo">
                    <label for="fotografia">Fotografía de la mascota</label>
                    <input type="file" id="fotografia" name="fotografia"
                        accept="image/jpeg,image/png,image/webp" required>
                    <small>Formatos permitidos: JPG, PNG o WEBP. Máximo 5 MB.</small>
                </div>

                <div class="campo-formulario">
                    <label for="fecha">Fecha en que se perdió</label>
                    <input type="date" id="fecha" name="fecha" required>
                </div>

                <div class="campo-formulario">
                    <label for="ubicacion">Provincia y cantón</label>
                    <select id="ubicacion" name="ubicacion" required>
                        <option value="">Selecciona una ubicación</option>

                        <?php foreach ($ubicaciones as $ubicacion): ?>
                            <option value="<?php echo htmlspecialchars(
                                                $ubicacion['provincia'] . '|' . $ubicacion['canton'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>">
                                <?php echo htmlspecialchars(
                                    $ubicacion['provincia'] . ' - ' . $ubicacion['canton'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="campo-formulario campo-completo">
                    <label for="direccion_detalle">Dirección o señas adicionales</label>
                    <input type="text" id="direccion_detalle"
                        name="direccion_detalle" maxlength="255"
                        placeholder="Ejemplo: cerca del parque central">
                </div>

                <div class="campo-completo">
                    <button type="submit" class="btn-formulario">
                        Registrar mascota perdida
                    </button>
                </div>

            </form>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>

</html>