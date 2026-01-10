<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos</title>
    <link rel="stylesheet" href="styles.css?v=2">
    <link rel="icon" type="image/png" href="img/contacto.png">
</head>
<body>
    <h1 class="titulo">Agregar Contacto</h1>

    <form class="formulario" action="datos_contacto.php" method="POST">
        <div class="grupo">
            <input class="input nombre" type="text" name="nombre" placeholder="Nombre" required>
        </div>

        <div class="grupo">
            <input class="input telefono" type="text" name="telefono" placeholder="Teléfono" required>
        </div>

        <div class="grupo">
            <input class="input correo" type="email" name="correo" placeholder="Correo electrónico" required>
        </div>

        <div class="contenedor-btn-guardar">
            <button type="submit" class="btn-guardar">Guardar</button>
        </div>
    </form>

    <div class="contenedor-contactos">
        <?php include("leer_contactos.php"); ?>
    </div>

    <script src="script.js?v=2"></script>
</body>
</html>