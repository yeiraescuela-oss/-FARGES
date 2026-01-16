<?php
include("conexion.php");

if (!isset($_POST['codigo_barras'], $_POST['caducidad'])) {
  echo "Datos incompletos";
  exit;
}

$codigo    = $_POST['codigo_barras'];
$caducidad = $_POST['caducidad']; // YYYY-MM-DD

$sql = "DELETE FROM tabletas WHERE codigo_barras = ? AND caducidad = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $codigo, $caducidad);

if ($stmt->execute()) {
  echo "OK";
} else {
  echo "Error al eliminar";
}
