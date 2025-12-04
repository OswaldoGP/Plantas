<?php
require_once "conexion.php";
$c = conexion();

$id = $_POST['idPlanta'];

$sql = "CALL sp_eliminar_planta('$id')";
echo mysqli_query($c, $sql);
?>
