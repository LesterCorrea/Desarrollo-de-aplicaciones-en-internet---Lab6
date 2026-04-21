<?php include("conexion.php"); ?>

<h2>Lista de Mascotas</h2>
<a href="agregar.php">Agregar nueva mascota</a>

<table border="1">
<tr>
    <th>Código</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Sexo</th>
    <th>Fecha Nac</th>
    <th>Acciones</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM mascotas");

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?= $row['codigo'] ?></td>
    <td><?= $row['nombre'] ?></td>
    <td><?= $row['tipo'] ?></td>
    <td><?= $row['sexo'] ?></td>
    <td><?= $row['fecha_nac'] ?></td>
    <td>
        <a href="editar.php?codigo=<?= $row['codigo'] ?>">Editar</a>
        <a href="eliminar.php?codigo=<?= $row['codigo'] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
