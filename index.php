<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['venta'])) {
    $_SESSION['venta'] = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas - Diseño Gráfico</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>💼 Sistema de Ventas</h1>

<!-- Opción 1: Servicios guardados -->
<div class="tarjeta">
    <h3>Agregar servicio de la lista</h3>
    <form action="agregar_item.php" method="post">
        <label>Seleccionar servicio:</label>
        <select name="producto_id" required>
            <option value="">-- Elige una opción --</option>
            <?php
            $query = "SELECT id, nombre, precio FROM productos WHERE activo = 1 ORDER BY nombre";
            $resultado = mysqli_query($conexion, $query);
            while ($prod = mysqli_fetch_assoc($resultado)) {
                echo "<option value='{$prod['id']}'>{$prod['nombre']} - \$" . number_format($prod['precio'], 2) . "</option>";
            }
            ?>
        </select>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" value="1" required>

        <button type="submit">Agregar</button>
    </form>
</div>

<!-- Opción 2: Servicio casual / libre -->
<div class="tarjeta">
    <h3>Agregar servicio casual</h3>
    <form action="agregar_casual.php" method="post">
        <label>Descripción:</label>
        <input type="text" name="descripcion" placeholder="Ej: Impresión especial, diseño urgente..." required>

        <label>Precio unitario ($):</label>
        <input type="number" step="0.01" min="0.01" name="precio" placeholder="0.00" required>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" value="1" required>

        <button type="submit" class="boton">Agregar casual</button>
    </form>
</div>

<!-- Detalle de la venta -->
<div class="tarjeta">
    <h3>Detalle de la venta</h3>
    <?php if (empty($_SESSION['venta'])): ?>
        <p>Aún no hay artículos agregados.</p>
    <?php else:
        $subtotal = 0;
    ?>
        <table>
            <tr>
                <th>Descripción</th>
                <th>Cant</th>
                <th>P. Unit</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($_SESSION['venta'] as $indice => $item):
                $subtotal += $item['subtotal'];
            ?>
            <tr>
                <td><?= $item['descripcion'] ?></td>
                <td><?= $item['cantidad'] ?></td>
                <td>$<?= number_format($item['precio'], 2) ?></td>
                <td>$<?= number_format($item['subtotal'], 2) ?></td>
                <td><a href="quitar_item.php?pos=<?= $indice ?>" class="boton rojo" style="padding:4px 8px;">X</a></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php
        $iva = $subtotal * 0.16;
        $total = $subtotal + $iva;
        ?>

        <div style="text-align: right; margin-top:15px;">
            <p><strong>Subtotal:</strong> $<?= number_format($subtotal, 2) ?></p>
            <p><strong>IVA (16%):</strong> $<?= number_format($iva, 2) ?></p>
            <h3>Total a pagar: $<?= number_format($total, 2) ?></h3>
        </div>

        <a href="guardar_venta.php" class="boton">✅ Cobrar y generar ticket</a>
        <a href="limpiar_venta.php" class="boton rojo">❌ Cancelar venta</a>
    <?php endif; ?>
</div>

<!-- Botón para administrar servicios -->
<p style="text-align:center; margin-top:20px;">
    <a href="productos.php" class="boton">⚙️ Administrar Servicios</a>
</p>

</body>
</html>