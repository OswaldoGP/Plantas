<?php
$servidor = "localhost";
$usuario = "admin";
$password = "roldanroot";
$basedatos = "a231190101";

function conexion() {
    global $servidor, $usuario, $password, $basedatos;

    $conexion = @mysqli_connect($servidor, $usuario, $password, $basedatos);

    if (!$conexion) {
        die("Error conexión: " . mysqli_connect_error());
    }

    mysqli_set_charset($conexion, "utf8mb4");
    return $conexion;
}
?>
