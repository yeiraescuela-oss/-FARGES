<?php
include("conexion.php");

if (!isset($_POST['nombre'], $_POST['cantidad'], $_POST['codigo_barras'])) {
  echo "Datos incompletos";
  exit;
}

$nombre   = $_POST['nombre'];
$cantidad = intval($_POST['cantidad']);
$codigo   = $_POST['codigo_barras'];

$sql = "SELECT cantidad FROM insumos WHERE codigo_barras=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
  $row = $res->fetch_assoc();
  $nuevaCantidad = $row['cantidad'] + $cantidad;

  $update = $conn->prepare("UPDATE insumos SET cantidad=?, nombre=? WHERE codigo_barras=?");
  $update->bind_param("iss", $nuevaCantidad, $nombre, $codigo);

  echo $update->execute() ? "OK" : "Error al actualizar";
} else {
  $insert = $conn->prepare("INSERT INTO insumos (nombre, cantidad, codigo_barras) VALUES (?,?,?)");
  $insert->bind_param("sis", $nombre, $cantidad, $codigo);

  echo $insert->execute() ? "OK" : "Error al insertar";
}
