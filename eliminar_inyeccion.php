<?php
include("conexion.php");

$id = $_POST["id"];

$sql = "DELETE FROM inyecciones WHERE id = $id";

if($conn->query($sql)){
    echo "OK";
} else {
    echo "Error: " . $conn->error;
}
?>
