<?php
include("conexion.php");

// Asegurar cabecera JSON
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT nombre, cantidad, codigo_barras, caducidad FROM tabletas";
$res = $conn->query($sql);

$datos = [];

if ($res) {
  while ($row = $res->fetch_assoc()) {
    $datos[] = [
      "nombre"        => $row['nombre'],
      "cantidad"      => (int)$row['cantidad'],
      "codigo_barras" => $row['codigo_barras'],
      // ENVIAR SOLO AÑO-MES
      "caducidad"     => date("Y-m", strtotime($row['caducidad']))
    ];
  }
}

echo json_encode($datos, JSON_UNESCAPED_UNICODE);

$conn->close();

