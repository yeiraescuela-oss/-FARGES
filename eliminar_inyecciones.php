<?php
include("conexion.php");

if (!isset($_POST['codigo_barras'], $_POST['caducidad'])) {
  echo "Datos incompletos";
  exit;
}

$codigo    = $_POST['codigo_barras'];
$caducidad = $_POST['caducidad'];

$sql = "DELETE FROM inyecciones WHERE codigo_barras=? AND caducidad=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $codigo, $caducidad);

echo $stmt->execute() ? "OK" : "Error al eliminar";
