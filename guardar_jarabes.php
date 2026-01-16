<?php
include("conexion.php");

if (!isset($_POST['nombre'], $_POST['cantidad'], $_POST['codigo_barras'], $_POST['caducidad'])) {
  echo "Datos incompletos";
  exit;
}

$nombre    = $_POST['nombre'];
$cantidad  = intval($_POST['cantidad']);
$codigo    = $_POST['codigo_barras'];
$caducidad = $_POST['caducidad'];

// Verificar si ya existe ese jarabe con mismo código y caducidad
$sql = "SELECT cantidad FROM jarabes WHERE codigo_barras=? AND caducidad=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $codigo, $caducidad);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
  // Ya existe → actualizar cantidad y nombre
  $row = $res->fetch_assoc();
  $nuevaCantidad = $row['cantidad'] + $cantidad;

  $update = $conn->prepare("UPDATE jarabes SET cantidad=?, nombre=? WHERE codigo_barras=? AND caducidad=?");
  $update->bind_param("isss", $nuevaCantidad, $nombre, $codigo, $caducidad);

  if ($update->execute()) {
    echo "OK";
  } else {
    echo "Error al actualizar";
  }
} else {
  // No existe → insertar nuevo
  $insert = $conn->prepare("INSERT INTO jarabes (nombre, cantidad, codigo_barras, caducidad) VALUES (?,?,?,?)");
  $insert->bind_param("siss", $nombre, $cantidad, $codigo, $caducidad);

  if ($insert->execute()) {
    echo "OK";
  } else {
    echo "Error al insertar";
  }
}
