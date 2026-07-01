<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $precio = (float)$_POST['precio'];

    if (!empty($nombre) && $precio > 0) {
        $sql = "INSERT INTO productos (nombre, precio, activo) VALUES (?, ?, 1)";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "sd", $nombre, $precio);
        mysqli_stmt_execute($stmt);
    }
    header("Location: productos.php");
    exit;
}

$lista = mysqli_query($conexion, "SELECT * FROM productos ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Servicios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>⚙️ Administrar Servicios</h1>

<div class="tarjeta">
    <h3>Agregar nuevo servicio</h3>
    <form method="post">
        <input type="text" name="nombre" placeholder="Ej: Diseño de volantes" required>
        <input type="number" step="0.01" min="0.01" name="precio" placeholder="Precio $" required>
        <button type="submit">Guardar</button>
    </form>
</div>

<div class="tarjeta">
    <h3>Lista de servicios</h3>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php while ($p = mysqli_fetch_assoc($lista)): ?>
        <tr>
            <td><?= $p['nombre'] ?></td>
            <td>$<?= number_format($p['precio'], 2) ?></td>
            <td><?= $p['activo'] ? '✅ Activo' : '❌ Inactivo' ?></td>
            <td>
                <a href="editar_producto.php?id=<?= $p['id'] ?>" class="boton" style="padding:4px 8px;">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="index.php" class="boton rojo">Volver a ventas</a>
</div>

</body>
</html>