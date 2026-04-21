<?php
include("conexion.php");

if(isset($_GET['codigo'])){
    $stmt = $conn->prepare("DELETE FROM mascotas WHERE codigo = ?");
    $stmt->bind_param("i", $codigo);

    $codigo = $_GET['codigo'];

    if($stmt->execute()){
        header("Location: index.php");
    } else {
        echo "Error al eliminar";
    }

    $stmt->close();
}
?>
