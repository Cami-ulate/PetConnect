<?php
require_once __DIR__ . '/config/app.php';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetConnect | Cada encuentro cuenta</title>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/styles.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/inicio.css">
</head>

<body class="pagina-inicio">

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <section class="hero">

            <div class="container hero-content">

                <div class="hero-text">

                    <span class="tagline">
                        UNA COMUNIDAD UNIDA POR ELLOS
                    </span>

                    <h1>
                        Cada encuentro
                        puede cambiar
                        <span>una vida.</span>
                    </h1>

                    <p>
                        En PetConnect conectamos a personas que buscan
                        a sus mascotas con quienes las han encontrado.
                        Porque cada mascota merece la oportunidad
                        de volver a casa.
                    </p>

                    <div class="hero-buttons">

                        <?php if (isset($_SESSION["id_usuario"])): ?>

                            <a href="<?php echo BASE_URL; ?>/pages/formularioM.php"
                                class="btn-primary">
                                Reportar mascota perdida
                                <span class="btn-arrow">→</span>
                            </a>

                            <a href="<?php echo BASE_URL; ?>/formularioE.php"
                                class="btn-secondary">
                                Reportar mascota encontrada
                            </a>

                        <?php else: ?>

                            <a href="<?php echo BASE_URL; ?>/pages/registro.php"
                                class="btn-primary">
                                Crear una cuenta
                                <span class="btn-arrow">→</span>
                            </a>

                            <a href="<?php echo BASE_URL; ?>/pages/login.php"
                                class="btn-secondary">
                                Iniciar sesión
                            </a>

                        <?php endif; ?>

                    </div>

                    <div class="hero-note">
                        <span class="note-line"></span>
                        <p>Una conexión puede ser el comienzo de un reencuentro.</p>
                    </div>

                </div>

                <div class="hero-image">

                    <div class="hero-image-frame">

                        <img
                            src="<?php echo BASE_URL; ?>/assets/img/perro-principal.jpg"
                            alt="Mascota esperando encontrar su hogar">

                    </div>

                    <div class="hero-image-label">
                        <span class="label-dot"></span>
                        <div>
                            <strong>Unidos por ellos</strong>
                            <small>Una comunidad que ayuda</small>
                        </div>
                    </div>

                    <div class="hero-decoration"></div>

                </div>

            </div>

        </section>


        <section class="how-it-works">

            <div class="container">

                <div class="section-title">

                    <span class="section-eyebrow">ASÍ DE SENCILLO</span>

                    <h2>
                        Un pequeño paso puede
                        <span>hacer la diferencia.</span>
                    </h2>

                    <p>
                        Queremos facilitar el proceso de búsqueda y
                        recuperación de mascotas mediante una comunidad
                        que comparte información y se mantiene conectada.
                    </p>

                </div>


                <div class="steps">

                    <article class="step-card">

                        <div class="step-icon">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">

                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                <path d="m15 5 3 3" />

                            </svg>

                        </div>

                        <span class="step-number">01</span>

                        <h3>Publica un reporte</h3>

                        <p>
                            Registra los datos y las características
                            de la mascota perdida o encontrada.
                        </p>

                    </article>


                    <article class="step-card">

                        <div class="step-icon">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">

                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />

                            </svg>

                        </div>

                        <span class="step-number">02</span>

                        <h3>Explora los reportes</h3>

                        <p>
                            Consulta las publicaciones y utiliza
                            los filtros para encontrar posibles coincidencias.
                        </p>

                    </article>


                    <article class="step-card">

                        <div class="step-icon">

                            <svg viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">

                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />

                            </svg>

                        </div>

                        <span class="step-number">03</span>

                        <h3>Facilita el reencuentro</h3>

                        <p>
                            Contacta a la persona responsable
                            y ayuda a que cada mascota pueda volver a casa.
                        </p>

                    </article>

                </div>

            </div>

        </section>


        <section class="cta-section">

            <div class="container">

                <div class="cta-content">

                    <div>
                        <span class="section-eyebrow">CADA ACCIÓN CUENTA</span>

                        <h2>
                            Ellos no pueden buscarse solos.
                        </h2>

                        <p>
                            Forma parte de PetConnect y ayúdanos
                            a conectar mascotas con las personas que las esperan.
                        </p>
                    </div>

                    <a href="<?php echo BASE_URL; ?>/pages/busqueda.php"
                        class="cta-button">
                        Explorar mascotas
                        <span>→</span>
                    </a>

                </div>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>

</html>