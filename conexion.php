<?php
// Datos de conexión para XAMPP
$servidor = "localhost";
$usuario  = "root";
$clave    = ""; // Por defecto en XAMPP no tiene contraseña
$base     = "basededatos";

// Crear conexión
$conexion = mysqli_connect($servidor, $usuario, $clave, $base);

// Verificar si hubo error
if (!$conexion) {
    die("❌ Error al conectar: " . mysqli_connect_error());
}

// Asegurar que use caracteres especiales (acentos, ñ)
mysqli_set_charset($conexion, "utf8mb4");
?>