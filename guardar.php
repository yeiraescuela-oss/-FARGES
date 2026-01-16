<?php
include("conexion.php");

// Validaciones básicas
if (!isset($_POST['nombre'], $_POST['cantidad'], $_POST['codigo_barras'], $_POST['caducidad'])) {
  echo "Datos incompletos";
  exit;
}

$nombre    = trim($_POST['nombre']);
$cantidad  = intval($_POST['cantidad']);
$codigo    = trim($_POST['codigo_barras']);
$caducidad = trim($_POST['caducidad']); // Formato esperado: YYYY-MM-DD

// Verificar si ya existe un registro con el mismo código y misma fecha
$sql = "SELECT cantidad FROM tabletas WHERE codigo_barras = ? AND caducidad = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $codigo, $caducidad);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  // Ya existe → actualizar cantidad
  $row = $result->fetch_assoc();
  $nuevaCantidad = $row['cantidad'] + $cantidad;

  $update = "UPDATE tabletas SET cantidad = ? WHERE codigo_barras = ? AND caducidad = ?";
  $stmt2 = $conn->prepare($update);
  $stmt2->bind_param("iss", $nuevaCantidad, $codigo, $caducidad);
  if ($stmt2->execute()) {
    echo "OK";
  } else {
    echo "Error al actualizar";
  }
} else {
  // No existe → insertar nuevo registro
  $insert = "INSERT INTO tabletas (nombre, cantidad, codigo_barras, caducidad) VALUES (?, ?, ?, ?)";
  $stmt3 = $conn->prepare($insert);
  $stmt3->bind_param("siss", $nombre, $cantidad, $codigo, $caducidad);
  if ($stmt3->execute()) {
    echo "OK";
  } else {
    echo "Error al insertar";
  }
}
