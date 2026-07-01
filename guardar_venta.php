<?php
session_start();
include 'conexion.php';

if (empty($_SESSION['venta'])) {
    header("Location: index.php");
    exit;
}

$subtotal = array_sum(array_column($_SESSION['venta'], 'subtotal'));
$iva = $subtotal * 0.16;
$total = $subtotal + $iva;

mysqli_begin_transaction($conexion);
try {
    $sqlVenta = "INSERT INTO ventas (subtotal, iva, total) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sqlVenta);
    mysqli_stmt_bind_param($stmt, "ddd", $subtotal, $iva, $total);
    mysqli_stmt_execute($stmt);
    $venta_id = mysqli_insert_id($conexion);

    $sqlDet = "INSERT INTO detalle_venta (venta_id, producto_id, descripcion, cantidad, precio_unitario, subtotal)
               VALUES (?, ?, ?, ?, ?, ?)";
    $stmtDet = mysqli_prepare($conexion, $sqlDet);
    foreach ($_SESSION['venta'] as $item) {
        mysqli_stmt_bind_param($stmtDet, "iisidd",
            $venta_id,
            $item['producto_id'],
            $item['descripcion'],
            $item['cantidad'],
            $item['precio'],
            $item['subtotal']
        );
        mysqli_stmt_execute($stmtDet);
    }

    mysqli_commit($conexion);
    unset($_SESSION['venta']);
    header("Location: ticket.php?folio=$venta_id");
} catch (Exception $e) {
    mysqli_rollback($conexion);
    echo "Error al guardar: " . $e->getMessage();
}
?>