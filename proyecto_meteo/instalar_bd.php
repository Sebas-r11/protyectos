<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Script para crear la base de datos y tablas del sistema meteorológico
$host = 'localhost';
$user = 'appuser';     // usuario de MySQL
$pass = 'AsseRe11.';  // contraseña
$dbname = 'meteo_agricola';

// Conexión sin seleccionar base de datos (para crearla)
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// Crear base de datos
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Base de datos creada o ya existe.<br>";
} else {
    die("Error creando base de datos: " . $conn->error);
}
// Seleccionar base de datos
$conn->select_db($dbname);
// Crear tablas
$tablas = [
    // Tabla usuarios
    "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        usuario VARCHAR(50) UNIQUE,
        password VARCHAR(255)
    )",
    // Tabla datos_climaticos
    "CREATE TABLE IF NOT EXISTS datos_climaticos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ciudad VARCHAR(100),
        temperatura VARCHAR(10),
        humedad VARCHAR(10),
        viento VARCHAR(20),
        fecha DATE
    )",
    // Tabla alertas
    "CREATE TABLE IF NOT EXISTS alertas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tipo VARCHAR(50),
        severidad VARCHAR(20),
        fecha DATE
    )",
    // Tabla calendario
    "CREATE TABLE IF NOT EXISTS calendario (
        id INT AUTO_INCREMENT PRIMARY KEY,
        evento VARCHAR(100),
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
