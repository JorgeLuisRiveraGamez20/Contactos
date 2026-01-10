<?php
include('conexion.php');

$sql3 = "SELECT * FROM contacto";
$resultado = $con->query($sql3);

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo '<link rel="stylesheet" href="styles_leer_contacto.css?v=2">';
        echo "<link rel='icon' type='image/png' href='img/contacto.png'>";
        echo "<div class='contacto'>";
        echo    '<div class="contenedor-contacto">';
        echo        "<p class='nombres'> Nombre: " . $fila["nombre"] . "</p>";
        echo        "<p class='telefono'>Teléfono: " . $fila["telefono"] . "</p><spam>-</spam>";
        echo        "<p class='correo'>Correo: " . $fila["correo"] . "</p>";
        echo    "</div>";
        echo    '<div class="contenedor-acciones">';
        echo        "<a class='btn-editar' href='editar.php?id_contacto=" . $fila["id_contacto"] . "'><button class='btn-editar2'>Editar</button></a> ";
        echo        "<a class='btn-eliminar' href='eliminar.php?id_contacto=" . $fila["id_contacto"] . "' onclick=\"return confirm('¿Estás seguro de que deseas eliminar este contacto?');\"><button class='btn-eliminar2'>Eliminar</button></a>";
        echo    "</div>";
        echo "</div>";
        echo "<script src='script.js'></script>";
    }
} else {
    echo '<link rel="stylesheet" href="styles_leer_contacto.css?v=2">';
    echo "<p class='sin-contactos'>No se encontraron contactos.</p>";
}

$con->close();
?>
