<?php
$host = 'localhost';
$usuario = 'root';
$contrasenia = '';
$baseDeDatos = 'sitio-web';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$baseDeDatos", $usuario, $contrasenia);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit;
}