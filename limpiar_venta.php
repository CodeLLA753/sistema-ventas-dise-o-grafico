<?php
session_start();
unset($_SESSION['venta']);
header("Location: index.php");
?>