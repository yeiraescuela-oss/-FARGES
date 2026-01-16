<?php
include("conexion.php");

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT nombre, cantidad, codigo_barras, caducidad FROM jarabes";
$res = $conn->query($sql);

$datos = [];

if ($res && $res->num_rows > 0) {
  while ($row = $res->fetch_assoc()) {
    $datos[] = [
      "nombre"        => $row['nombre'],
      "cantidad"      => (int)$row['cantidad'],
      "codigo_barras" => $row['codigo_barras'],
      "caducidad"     => date("Y-m", strtotime($row['caducidad']))
    ];
  }
}

echo json_encode($datos, JSON_UNESCAPED_UNICODE);

$conn->close();

