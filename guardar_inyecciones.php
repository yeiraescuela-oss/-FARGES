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

// Verificar si ya existe ese registro (misma clave compuesta)
$sql = "SELECT cantidad FROM inyecciones WHERE codigo_barras=? AND caducidad=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $codigo, $caducidad);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
  // Existe: sumar cantidad y actualizar nombre
  $row = $res->fetch_assoc();
  $nuevaCantidad = $row['cantidad'] + $cantidad;

  $update = $conn->prepare("UPDATE inyecciones SET cantidad=?, nombre=? WHERE codigo_barras=? AND caducidad=?");
  $update->bind_param("isss", $nuevaCantidad, $nombre, $codigo, $caducidad);

  echo $update->execute() ? "OK" : "Error al actualizar";
} else {
  // No existe: insertar nuevo
  $insert = $conn->prepare("INSERT INTO inyecciones (nombre, cantidad, codigo_barras, caducidad) VALUES (?,?,?,?)");
  $insert->bind_param("siss", $nombre, $cantidad, $codigo, $caducidad);

  echo $insert->execute() ? "OK" : "Error al insertar";
}
