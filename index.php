<?php
require_once 'conexion.php';
require_once 'clases/Electronico.php';
require_once 'clases/Alimento.php';
require_once 'clases/Ropa.php';


// Guardar o actualizar producto
if (isset($_POST['guardar'])) {
    $id = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $tipo_id = $_POST['tipo_id'];
    $atributo1 = $_POST['atributo1'];
    $atributo2 = $_POST['atributo2'];

    if ($id === '') {
        // INSERTAR nuevo producto
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, tipo_id, atributo1, atributo2) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiis", $nombre, $precio, $tipo_id, $atributo1, $atributo2);
        $stmt->execute();
    } else {
        // ACTUALIZAR producto existente
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, tipo_id=?, atributo1=?, atributo2=? WHERE id=?");
        $stmt->bind_param("sdiisi", $nombre, $precio, $tipo_id, $atributo1, $atributo2, $id);
        $stmt->execute();
    }

    // Redireccionar para evitar reenvío al recargar
    header("Location: index.php");
    exit();
}

if (isset($_POST['guardar'])) {
    $id = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $tipo_id = $_POST['tipo_id'];
    $atributo1 = $_POST['atributo1'];
    $atributo2 = $_POST['atributo2'];

    if ($id === '') {
        // INSERTAR
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, tipo_id, atributo1, atributo2) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiis", $nombre, $precio, $tipo_id, $atributo1, $atributo2);
        $stmt->execute();
    } else {
        // ACTUALIZAR
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, tipo_id=?, atributo1=?, atributo2=? WHERE id=?");
        $stmt->bind_param("sdiisi", $nombre, $precio, $tipo_id, $atributo1, $atributo2, $id);
        $stmt->execute();
    }

// Obtener datos para edición
$productoEditar = null;
if (isset($_POST['editar_id'])) {
    $idEditar = $_POST['editar_id'];
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param("i", $idEditar);
    $stmt->execute();
    $result = $stmt->get_result();
    $productoEditar = $result->fetch_assoc();
}


// Eliminar producto
if (isset($_POST['eliminar_id'])) {
    $idEliminar = $_POST['eliminar_id'];
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $idEliminar);
    $stmt->execute();

    // Redirigir para evitar reenvío
    header("Location: index.php");
    exit();
}


    // Redirigir para evitar reenvío al recargar
    header("Location: index.php");
    exit();
}

$productoEditar = null;
if (isset($_POST['editar_id'])) {
    $id = $_POST['editar_id'];
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $productoEditar = $result->fetch_assoc();
}




// Cargar tipos desde la base de datos
function obtenerTipos($conexion) {
    $result = $conexion->query("SELECT * FROM tipo");
    return $result->fetch_all(MYSQLI_ASSOC);
}

$tipos = obtenerTipos($conexion);

// Aquí podríamos manejar inserción/edición/eliminación si se envía un formulario
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>index Inventario</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        h1 { text-align: center; }
        form, table { margin: 20px auto; width: 80%; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        .acciones button { margin-right: 5px; }
    </style>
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

    <h1>Gestión de Inventario</h1>

    <!-- Aquí irá el formulario de alta/edición -->
    <h2>Agregar o Editar Producto</h2>
    <form method="POST" action="index.php">
     <input type="hidden" name="id" value="<?= $productoEditar['id'] ?? '' ?>">
<label>Nombre: <input type="text" name="nombre" value="<?= $productoEditar['nombre'] ?? '' ?>" required></label><br><br>
<label>Precio: <input type="number" step="0.01" name="precio" value="<?= $productoEditar['precio'] ?? '' ?>" required></label><br><br>

<label>Tipo:
    <select name="tipo_id" required>
        <option value="">Seleccionar tipo</option>
        <?php foreach ($tipos as $tipo): ?>
            <option value="<?= $tipo['id'] ?>" <?= (isset($productoEditar['tipo_id']) && $productoEditar['tipo_id'] == $tipo['id']) ? 'selected' : '' ?>>
                <?= $tipo['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</label><br><br>

<label>Atributo 1: <input type="text" name="atributo1" value="<?= $productoEditar['atributo1'] ?? '' ?>"></label><br><br>
<label>Atributo 2: <input type="text" name="atributo2" value="<?= $productoEditar['atributo2'] ?? '' ?>"></label><br><br>

        <button type="submit" name="guardar">Guardar</button>
    </form>

    <!-- Aquí irá la tabla con los productos -->
    <h2>Lista de Productos</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Tipo</th>
                <th>Atributo 1</th>
                <th>Atributo 2</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, t.nombre as tipo FROM productos p JOIN tipo t ON p.tipo_id = t.id";
            $result = $conexion->query($query);
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['nombre'] ?></td>
                <td>$<?= $row['precio'] ?></td>
                <td><?= $row['tipo'] ?></td>
                <td><?= $row['atributo1'] ?></td>
                <td><?= $row['atributo2'] ?></td>
                <td class="acciones">
                    <form method="POST" action="index.php" style="display:inline;">
                        <input type="hidden" name="editar_id" value="<?= $row['id'] ?>">
                        <button type="submit">Editar</button>
                    </form>
                    <form method="POST" action="index.php" style="display:inline;">
                        <input type="hidden" name="eliminar_id" value="<?= $row['id'] ?>">
                        <button type="submit" onclick="return confirm('¿Eliminar producto?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
