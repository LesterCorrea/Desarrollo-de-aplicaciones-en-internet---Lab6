<?php
include("conexion.php");

$codigo = $_GET['codigo'];

$stmt = $conn->prepare("SELECT * FROM mascotas WHERE codigo = ?");
$stmt->bind_param("i", $codigo);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<h2>Editar Mascota</h2>

<form action="actualizar.php" method="POST">
    <input type="hidden" name="codigo" value="<?= $row['codigo'] ?>">

    Nombre: <input type="text" name="nombre" value="<?= $row['nombre'] ?>"><br>
    Tipo: <input type="text" name="tipo" value="<?= $row['tipo'] ?>"><br>
    Sexo: <input type="text" name="sexo" value="<?= $row['sexo'] ?>"><br>
    Fecha Nac: <input type="date" name="fecha_nac" value="<?= $row['fecha_nac'] ?>"><br>

    <input type="submit" value="Actualizar">
</form>

<?php $stmt->close(); ?>
