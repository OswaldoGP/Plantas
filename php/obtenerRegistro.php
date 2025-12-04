<?php
require_once "conexion.php";
$c = conexion();

$id = $_POST['idPlanta'];

$sql = "CALL sp_obtener_planta('$id')";
$r = mysqli_query($c, $sql);
echo json_encode(mysqli_fetch_assoc($r));
?>
