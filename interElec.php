<?php
require_once 'conexion.php';
require_once 'clases/Electronico.php';

$productos = [];

$sql = "SELECT p.* FROM productos p
        JOIN tipo t ON p.tipo_id = t.id
        WHERE t.nombre = 'Electronico'";

$result = $conexion->query($sql);

while ($row = $result->fetch_assoc()) {
    $producto = new Electronico($row['id'], $row['nombre'], $row['precio'], $row['atributo1'], $row['atributo2']);
    $productos[] = $producto;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Electrónicos</title>
</head>
<body>
     <nav>
    <a href="index.php"> CRUD General</a>
    <a href="interElec.php"> Electrónicos</a>
    <a href="interalim.php"> Alimentos</a>
    <a href="interRopa.php"> Ropa</a>
</nav>

<style>
    nav {
        background-color: #333;
        padding: 10px;
        text-align: center;
        margin-bottom: 20px;
    }
    nav a {
        color: #fff;
        margin: 0 15px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
    }
    nav a:hover {
        text-decoration: underline;
    }
</style>

    <h1>Lista de Productos Electrónicos</h1>
    <ul>
        <?php foreach ($productos as $producto): ?>
            <li><?= $producto->mostrarDetalles() ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
