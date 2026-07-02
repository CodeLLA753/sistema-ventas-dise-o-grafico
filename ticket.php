<?php
include 'conexion.php';
if (!isset($_GET['folio'])) die("Folio no válido");

$folio = (int)$_GET['folio'];
$venta = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM ventas WHERE id = $folio"));
$detalle = mysqli_query($conexion, "SELECT * FROM detalle_venta WHERE venta_id = $folio");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= $folio ?></title>
    <style>
        body {
            font-family: "Courier New", Courier, monospace;
            font-size: 14px;
            width: 290px;
            margin: 0 auto;
            padding: 5px;
            line-height: 1.2;
        }
        .centro { text-align: center; }
        .linea { border-bottom: 1px dashed #000; margin: 6px 0; }
        .der { text-align: right; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        td { padding: 2px 0; }
        @media print {
            button { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<div class="centro">
    <strong>TALLER DE DISEÑO GRÁFICO</strong><br>
    RFC: XXXX000000XXX<br>
    Tel: 222-XXX-XXXX<br>
    <div class="linea"></div>
    Folio: #<?= $folio ?><br>
    Fecha: <?= date('d/m/Y H:i', strtotime($venta['fecha_hora'])) ?><br>
    <div class="linea"></div>
</div>

<table>
    <?php while ($r = mysqli_fetch_assoc($detalle)): ?>
    <tr>
        <td colspan="2"><?= $r['descripcion'] ?></td>
    </tr>
    <tr>
        <td>x<?= $r['cantidad'] ?> $<?= number_format($r['precio_unitario'],2) ?></td>
        <td class="der">$<?= number_format($r['subtotal'],2) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<div class="linea"></div>
<p>Subtotal: <span class="der" style="float:right">$<?= number_format($venta['subtotal'],2) ?></span></p>
<!-- <p>IVA 16%: <span class="der" style="float:right">$<?= number_format($venta['iva'],2) ?></span></p> -->
<p><strong>TOTAL: <span class="der" style="float:right">$<?= number_format($venta['total'],2) ?></span></strong></p>

<div class="linea"></div>
<div class="centro">
    ¡Gracias por su preferencia!<br>
    <br>
    <button onclick="window.print()">🖨️ Imprimir Ticket</button>
</div>

</body>
</html>