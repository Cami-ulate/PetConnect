<?php
session_start();

$reportes = $_SESSION["reportes"] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar reportes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1> Administración de reportes</h1>
    <nav>
        <a href="perdidas.php">Mascotas perdidas</a>
        <a href="encontradas.php">Mascotas encontradas</a>
        <a href="administrar.php">Mis reportes</a>
    </nav>
</header>

<main class="contenedor">
    <h2>Mis reportes</h2>

    <?php if (empty($reportes)): ?>

        <p>No hay reportes registrados todavía.</p>

    <?php else: ?>

        <div class="reportes">

            <?php foreach ($reportes as $reporte): ?>

                <article class="tarjeta">

                    <img src="<?= htmlspecialchars($reporte["foto"]) ?>"
                         alt="Fotografía de mascota">

                    <h3>
                        <?= htmlspecialchars($reporte["nombre"] ?: "Sin nombre") ?>
                    </h3>

                    <p>
                        <strong>Reporte:</strong>
                        <?= htmlspecialchars($reporte["tipo"]) ?>
                    </p>

                    <p>
                        <strong>Animal:</strong>
                        <?= htmlspecialchars($reporte["animal"]) ?>
                    </p>

                    <p>
                        <strong>Características:</strong>
                        <?= htmlspecialchars($reporte["caracteristicas"]) ?>
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        <?= htmlspecialchars($reporte["fecha"]) ?>
                    </p>

                    <p>
                        <strong>Ubicación:</strong>
                        <?= htmlspecialchars($reporte["ubicacion"]) ?>
                    </p>

                    <p>
                        <strong>Contacto:</strong>
                        <?= htmlspecialchars($reporte["contacto"]) ?>
                    </p>

                    <a class="boton"
                       href="editar.php?id=<?= urlencode($reporte["id"]) ?>">
                        Editar
                    </a>

                    <form action="eliminar.php" method="POST"
                          onsubmit="return confirm('¿Deseas eliminar este reporte?');">

                        <input type="hidden" name="id"
                               value="<?= htmlspecialchars($reporte["id"]) ?>">

                        <button type="submit" class="eliminar">
                            Eliminar
                        </button>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

</body>
</html>
