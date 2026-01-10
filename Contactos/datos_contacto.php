<?php
include('conexion.php');

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];

$sql2 = "INSERT INTO contacto (nombre, telefono, correo) VALUES ('$nombre', '$telefono', '$correo');";

if ($con->query($sql2) === true) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contactos</title>
        <link rel="icon" type="image/png" href="img/contacto.png">
    </head>
    <body>
        <script>
            alert("Tu contacto se ha guardado con éxito");
        </script>
    </body>
    </html>';
    header('Location: index.php');
    exit();
} else {
    echo "Error: " . $con->error;
}

$con->close();