<?php
include("conexion.php");

if (!isset($_POST['codigo_barras'], $_POST['nombre'], $_POST['cantidad'])) {
  echo "Datos incompletos";
  exit;
}

$codigo   = $_POST['codigo_barras'];
$nombre   = $_POST['nombre'];
$cantidad = intval($_POST['cantidad']);

$sql = "UPDATE insumos SET nombre=?, cantidad=? WHERE codigo_barras=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sis", $nombre, $cantidad, $codigo);

echo $stmt->execute() ? "OK" : "Error al editar";
