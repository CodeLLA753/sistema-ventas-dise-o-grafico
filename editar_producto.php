<?php
session_start();
include 'conexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php");
    exit;
}
$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $precio = (float)$_POST['precio'];
    $activo = (int)$_POST['activo'];

    $sql = "UPDATE productos SET nombre = ?, precio = ?, activo = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "sdii", $nombre, $precio, $activo, $id);
    mysqli_stmt_execute($stmt);

    header("Location: productos.php");
    exit;
}

$servicio = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM productos WHERE id = $id"));
if (!$servicio) {
    die("Servicio no encontrado");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>✏️ Editar Servicio</h1>
<div class="tarjeta">
    <form method="post">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $servicio['nombre'] ?>" required>

        <label>Precio ($):</label>
        <input type="number" step="0.01" min="0.01" name="precio" value="<?= $servicio['precio'] ?>" required>

        <label>Estado:</label>
        <select name="activo">
            <option value="1" <?= $servicio['activo'] == 1 ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= $servicio['activo'] == 0 ? 'selected' : '' ?>>Inactivo</option>
        </select>

        <br><br>
        <button type="submit">Guardar cambios</button>
        <a href="productos.php" class="boton rojo">Cancelar</a>
    </form>
</div>

</body>
</html>