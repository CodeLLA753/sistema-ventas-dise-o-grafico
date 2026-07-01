<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    $sql = "SELECT nombre, precio FROM productos WHERE id = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $prod = mysqli_fetch_assoc($res);

    if ($prod) {
        $_SESSION['venta'][] = [
            'producto_id' => $id,
            'descripcion' => $prod['nombre'],
            'cantidad' => $cantidad,
            'precio' => $prod['precio'],
            'subtotal' => $prod['precio'] * $cantidad
        ];
    }
}

header("Location: index.php");
?>