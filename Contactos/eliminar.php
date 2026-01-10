<?php
include 'conexion.php';

if (isset($_GET['id_contacto'])) {
    $id = $_GET['id_contacto'];

    $sql4 = "DELETE FROM contacto WHERE id_contacto = ?";
    $stmt = $con->prepare($sql4);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Registro eliminado correctamente.');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al eliminar contacto.');
                window.location.href = 'index.php';
              </script>";
    }

    $stmt->close();
    $con->close();
    
    header("Location: index.php");
    exit();
} else {
    echo "ID no especificado.";
}
?>