<?php
include("conexion.php");

$sql = "SELECT nombre, cantidad, codigo_barras FROM insumos";
$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
