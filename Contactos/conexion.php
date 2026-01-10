<?php
$host = "localhost";
$usuario = "root";
$contraseña = "admin123";
$bd = "contactos";

$con = new mysqli($host, $usuario, $contraseña, $bd);

if ($con->connect_error) {
    die("Ocurrió un error : " . $con->connect_error);
}
