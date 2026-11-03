<?php
require_once __DIR__ . '/config/app.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetConnect | Inicio</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <!-- Sección principal -->
        <section class="hero">

            <div class="container hero-content">

                <div class="hero-text">

                    <span class="tagline">
                        Unidos por nuestras mascotas
                    </span>

                    <h1>
                        Cada mascota merece
                        <span>volver a casa.</span>
                    </h1>

                    <p>
                        En PetConnect conectamos a personas que han perdido
                        una mascota con quienes han encontrado un animal,
                        facilitando la búsqueda y recuperación.
                    </p>

                    <div class="hero-buttons">

                        <a href="pages/registro.php" class="btn-primary">
                            Crear una cuenta
                        </a>

                        <a href="pages/login.php" class="btn-secondary">
                            Iniciar sesión
                        </a>

                    </div>

                </div>

                <div class="hero-image">
                    <img
                        src="assets/img/perro-principal.jpg"
                        alt="Perro mirando a la cámara">
                </div>

            </div>

        </section>

        <!-- Sección informativa -->
        <section class="how-it-works">

            <div class="container">

                <div class="section-title">
                    <span>¿Cómo funciona?</span>
                    <h2>Ayudar a reunirlos es más fácil</h2>
                    <p>
                        PetConnect facilita la comunicación entre personas
                        que buscan mascotas y quienes las han encontrado.
                    </p>
                </div>

                <div class="steps">

                    <article class="step-card">
                        <div class="step-icon">📝</div>
                        <h3>Registra tu reporte</h3>
                        <p>
                            Comparte la información de la mascota perdida
                            o encontrada.
                        </p>
                    </article>

                    <article class="step-card">
                        <div class="step-icon">🔎</div>
                        <h3>Busca mascotas</h3>
                        <p>
                            Consulta los reportes y utiliza filtros para
                            encontrar posibles coincidencias.
                        </p>
                    </article>

                    <article class="step-card">
                        <div class="step-icon">💚</div>
                        <h3>Facilita el reencuentro</h3>
                        <p>
                            Compara la información y contacta a la persona
                            responsable del reporte.
                        </p>
                    </article>

                </div>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>