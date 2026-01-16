<?php
include("conexion.php");

$sql = "SELECT nombre, cantidad, codigo_barras, caducidad FROM inyecciones";
$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
