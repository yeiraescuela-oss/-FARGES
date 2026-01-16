<?php
include("conexion.php");

if (!isset($_POST['codigo_barras'])) {
  echo "Datos incompletos";
  exit;
}

$codigo = $_POST['codigo_barras'];

$sql = "DELETE FROM insumos WHERE codigo_barras=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $codigo);

echo $stmt->execute() ? "OK" : "Error al eliminar";
