<?php
require_once "conexion.php";
$c = conexion();

$id = $_POST['id_planta'];
$nombre = $_POST['nombreU'];
$tipo = $_POST['tipoU'];
$precio = $_POST['precioU'];
$stock = $_POST['stockU'];

$sql = "CALL sp_actualizar_planta('$nombre', '$tipo', '$precio', '$stock', '$id')";
echo mysqli_query($c, $sql);
?>
