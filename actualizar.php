<?php
include("conexion.php");

$stmt = $conn->prepare("UPDATE mascotas SET nombre=?, tipo=?, sexo=?, fecha_nac=? WHERE codigo=?");
$stmt->bind_param("ssssi", $nombre, $tipo, $sexo, $fecha_nac, $codigo);

$nombre = $_POST['nombre'];
$tipo = $_POST['tipo'];
$sexo = $_POST['sexo'];
$fecha_nac = $_POST['fecha_nac'];
$codigo = $_POST['codigo'];

if($stmt->execute()){
    header("Location: index.php");
} else {
    echo "Error al actualizar";
}

$stmt->close();
?>
