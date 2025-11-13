<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Script para crear la base de datos y tablas del sistema IoT/ML simulado
$host = 'localhost';
$user = 'appuser';     // usuario de MySQL
$pass = 'AsseRe11.';  // contraseña
$dbname = 'iot_ml';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Base de datos creada o ya existe.<br>";
} else {
    die("Error creando base de datos: " . $conn->error);
}
$conn->select_db($dbname);
$tablas = [
    // Tabla usuarios
    "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        usuario VARCHAR(50) UNIQUE,
        password VARCHAR(255)
    )",
    // Tabla sensores
    "CREATE TABLE IF NOT EXISTS sensores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tipo VARCHAR(50),
        valor VARCHAR(20),
        fecha DATE
    )",
    // Tabla prediccion
    "CREATE TABLE IF NOT EXISTS prediccion (
        id INT AUTO_INCREMENT PRIMARY KEY,
        equipo VARCHAR(100),
        probabilidad_falla VARCHAR(10),
        fecha DATE
    )",
    // Tabla alertas
    "CREATE TABLE IF NOT EXISTS alertas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tipo VARCHAR(50),
        severidad VARCHAR(20),
        fecha DATE
    )",
    // Tabla notificaciones
    "CREATE TABLE IF NOT EXISTS notificaciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        mensaje VARCHAR(255),
        fecha DATE
    )"
];
foreach ($tablas as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Tabla creada o ya existe.<br>";
    } else {
        echo "Error creando tabla: " . $conn->error . "<br>";
    }
}
$conn->close();
echo "<b>¡Instalación finalizada!</b>";
?>
