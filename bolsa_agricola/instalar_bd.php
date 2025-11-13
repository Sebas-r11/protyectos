<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Script para crear la base de datos y tablas de la Bolsa Agrícola Digital
$host = 'localhost';
$user = 'appuser';     // usuario de MySQL
$pass = 'AsseRe11.';  // contraseña
$dbname = 'bolsa_agricola';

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
        tipo VARCHAR(20),
        password VARCHAR(255)
    )",
    // Tabla productos
    "CREATE TABLE IF NOT EXISTS productos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        tipo VARCHAR(50),
        calidad VARCHAR(50),
        precio DECIMAL(10,2),
        stock INT,
        unidad VARCHAR(20),
        productor_id INT,
        FOREIGN KEY (productor_id) REFERENCES usuarios(id) ON DELETE SET NULL
    )",
    // Tabla cotizaciones
    "CREATE TABLE IF NOT EXISTS cotizaciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        producto_id INT,
        precio DECIMAL(10,2),
        fecha DATETIME,
        FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
    )",
    // Tabla subastas
    "CREATE TABLE IF NOT EXISTS subastas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        producto_id INT,
        tipo VARCHAR(20),
        estado VARCHAR(20),
        fecha_inicio DATETIME,
        fecha_fin DATETIME,
        FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
    )",
    // Tabla pujas
    "CREATE TABLE IF NOT EXISTS pujas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subasta_id INT,
        usuario_id INT,
        monto DECIMAL(10,2),
        fecha DATETIME,
        FOREIGN KEY (subasta_id) REFERENCES subastas(id) ON DELETE CASCADE,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
    )",
    // Tabla transacciones
    "CREATE TABLE IF NOT EXISTS transacciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT,
        producto_id INT,
        cantidad INT,
        precio_total DECIMAL(10,2),
        estado VARCHAR(20),
        fecha DATETIME,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
        FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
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
