<?php
session_start();
if (isset($_GET['pos']) && isset($_SESSION['venta'])) {
    $pos = (int)$_GET['pos'];
    unset($_SESSION['venta'][$pos]);
    $_SESSION['venta'] = array_values($_SESSION['venta']);
}
header("Location: index.php");
?>