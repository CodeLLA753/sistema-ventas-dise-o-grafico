<?php
session_start();
include 'conexion.php';

// Fechas por defecto: hoy
$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : date('Y-m-d');
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : date('Y-m-d');

// Consultar ventas en el rango
$sql = "SELECT * FROM ventas 
        WHERE DATE(fecha_hora) BETWEEN ? AND ? 
        ORDER BY fecha_hora DESC";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ss", $fecha_inicio, $fecha_fin);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// Calcular totales
$total_ventas = 0;
$total_general = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>📊 Historial de Ventas</h1>

<!-- Formulario para elegir fechas -->
<div class="tarjeta">
    <h3>Filtrar por fechas</h3>
    <form method="post">
        <label>Desde:</label>
        <input type="date" name="fecha_inicio" value="<?= $fecha_inicio ?>" required>

        <label>Hasta:</label>
        <input type="date" name="fecha_fin" value="<?= $fecha_fin ?>" required>

        <button type="submit">Buscar</button>
    </form>
</div>

<!-- Lista de ventas -->
<div class="tarjeta">
    <h3>Ventas realizadas</h3>
    <?php if (mysqli_num_rows($resultado) == 0): ?>
        <p>No hay ventas en este periodo.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Folio</th>
                <th>Fecha y Hora</th>
                <th>Subtotal</th>
                <th>Total</th>
                <th>Ver Ticket</th>
            </tr>
            <?php while ($venta = mysqli_fetch_assoc($resultado)):
                $total_ventas++;
                $total_general += $venta['total'];
            ?>
            <tr>
                <td>#<?= $venta['id'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($venta['fecha_hora'])) ?></td>
                <td>$<?= number_format($venta['subtotal'], 2) ?></td>
                <td><strong>$<?= number_format($venta['total'], 2) ?></strong></td>
                <td><a href="ticket.php?folio=<?= $venta['id'] ?>" target="_blank" class="boton" style="padding:4px 8px;">Ver</a></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <!-- Totales del periodo -->
        <div style="text-align:right; margin-top:20px; font-size:18px;">
            <p><strong>Total de ventas: <?= $total_ventas ?></strong></p>
            <h3>Total generado: $<?= number_format($total_general, 2) ?></h3>
        </div>
    <?php endif; ?>

    <br>
    <a href="index.php" class="boton rojo">Volver a Ventas</a>
</div>

</body>
</html>