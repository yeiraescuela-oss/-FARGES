<?php
include("conexion.php");

if (!isset($_POST['codigo_barras'], $_POST['caducidad'], $_POST['nombre'], $_POST['cantidad'])) {
  echo "Datos incompletos";
  exit;
}

$codigo    = $_POST['codigo_barras'];
$caducidad = $_POST['caducidad'];
$nombre    = $_POST['nombre'];
$cantidad  = intval($_POST['cantidad']);

$sql = "UPDATE jarabes SET nombre=?, cantidad=? WHERE codigo_barras=? AND caducidad=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("siss", $nombre, $cantidad, $codigo, $caducidad);

if ($stmt->execute()) {
  echo "OK";
} else {
  echo "Error al editar";
}
