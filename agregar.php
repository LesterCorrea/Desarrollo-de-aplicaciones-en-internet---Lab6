<?php include("conexion.php"); ?>

<h2>Agregar Mascota</h2>

<form method="POST">
    Código: <input type="number" name="codigo" required><br>
    Nombre: <input type="text" name="nombre" required><br>
    Tipo: <input type="text" name="tipo" required><br>
    Sexo: <input type="text" name="sexo" required><br>
    Fecha Nac: <input type="date" name="fecha_nac" required><br>
    <input type="submit" name="guardar" value="Guardar">
</form>

<?php
if(isset($_POST['guardar'])){
    $stmt = $conn->prepare("INSERT INTO mascotas (codigo, nombre, tipo, sexo, fecha_nac) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $codigo, $nombre, $tipo, $sexo, $fecha_nac);

    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $sexo = $_POST['sexo'];
    $fecha_nac = $_POST['fecha_nac'];

    if($stmt->execute()){
        echo "Registro agregado correctamente";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
