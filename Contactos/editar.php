<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $correo = $_POST["correo"];

    $con->query("UPDATE contacto SET nombre='$nombre', telefono='$telefono', correo='$correo' WHERE id_contacto=$id");
    header("Location: index.php");
    exit;
}

$id = $_GET["id_contacto"];
$resultado = $con->query("SELECT * FROM contacto WHERE id_contacto=$id");
$fila = $resultado->fetch_assoc();
?>

<link rel="icon" type="image/png" href="img/contacto.png">

<link rel="stylesheet" href="styles_editar.css?v=2">

<title>Contactos</title>

<form method="POST" class="formulario_editar">
    <input type="hidden" name="id" value="<?= $fila['id_contacto'] ?>">

    <input class="input" type="text" name="nombre" placeholder="Nombre" value="<?= $fila['nombre'] ?>" required>

    <input class="input" type="text" name="telefono" placeholder="Teléfono" value="<?= $fila['telefono'] ?>" required>

    <input class="input" type="email" name="correo" placeholder="Correo" value="<?= $fila['correo'] ?>" required>

    <div class="acciones">
        <a href="index.php" class="btn btn-cancelar">Cancelar</a>
        <button type="submit" class="btn btn-actualizar">Actualizar</button>
    </div>
</form>