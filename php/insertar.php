<?php
require_once "conexion.php";
$c = conexion();

$nombre = $_POST['nombre'];
$tipo = $_POST['tipo'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];

$sql = "CALL sp_insertar_planta('$nombre', '$tipo', '$precio', '$stock')";
echo mysqli_query($c, $sql);
?>
