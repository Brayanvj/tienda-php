<?php
$host = "localhost";
$user = "admin";
$pass = "Bvj-61020";
$db = "tienda";
$port = 3308; 

$conexion = new mysqli($host, $user, $pass, $db, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
