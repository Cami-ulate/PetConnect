<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario encontrados</title>
</head>
<body>
    <header>
     <h1> Reporte de mascotas</h1>
        <nav>
         <a href="perdidas.php">Mascotas perdidas</a>
         <a href="encontradas.php">Mascotas encontradas</a>
         <a href="administrar.php">Mis reportes</a>
        </nav>
    </header>

    <main class="contenedor">
      <h2>Registrar mascota encontrada</h2>
      <p>Ayúdanos a encontrar a la familia de esta mascota.</p>

         <form action="guardar.php" method="POST" enctype="multipart/form-data">

          <input type="hidden" name="tipo_reporte" value="Encontrada">

           <label>Nombre de la mascota:</label>
           <input type="text" name="nombre" placeholder="Desconocido si no lo sabes">

          <label>Tipo de animal:</label>
            <select name="animal" required>
              <option value="">Selecciona una opción</option>
              <option value="Perro">Perro</option>
              <option value="Gato">Gato</option>
              <option value="Ave">Ave</option>
              <option value="Otro">Otro</option>
            </select>

          <label>Características físicas:</label>
          <textarea name="caracteristicas" placeholder="Color, tamaño, raza, señas particulares..." required></textarea>

           <label>Fotografía de la mascota:</label>
           <input type="file" name="fotografia" accept="image/*" required onchange="mostrarImagen(event)">

           <img id="vistaPrevia" class="vista-previa" alt="Vista previa de la mascota">

           <label>Fecha en que se encontró:</label>
           <input type="date" name="fecha" required>

           <label>Ubicación donde se encontró:</label>
            <input type="text" name="ubicacion" required>

            <label>Teléfono de contacto:</label>
           <input type="tel" name="contacto" required>

           <button type="submit">Registrar mascota encontrada</button>

        </form>
  </main>
</body>
</html>
