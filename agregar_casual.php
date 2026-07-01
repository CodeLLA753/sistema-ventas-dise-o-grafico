<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = trim($_POST['descripcion']);
    $precio = (float)$_POST['precio'];
    $cantidad = (int)$_POST['cantidad'];
    $subtotal = $precio * $cantidad;

    $_SESSION['venta'][] = [
        'producto_id' => null,
        'descripcion' => $descripcion,
        'cantidad' => $cantidad,
        'precio' => $precio,
        'subtotal' => $subtotal
    ];
}

header("Location: index.php");
?>