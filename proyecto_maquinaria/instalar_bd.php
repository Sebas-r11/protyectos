<?php
// Datos de conexión
// quitar los # al final de las líneas y cambiar si es necesario
$host = 'localhost#';
$user = 'appuser#';     // usuario de MySQL
$pass = 'AsseRe11.#';         // contraseña
$dbname = 'maquinaria_agricola#';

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
    die("Error creado base de datos: " . $conn->error);
}

// Seleccionar base de datos
$conn->select_db($dbname);

// Crear tablas
$tablas = [

    // Tabla maquinaria
    "CREATE TABLE IF NOT EXISTS maquinaria (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tipo VARCHAR(100),
        marca VARCHAR(100),
        modelo VARCHAR(100),
        ano INT,
        numero_serie VARCHAR(100) UNIQUE,
        horas_uso DECIMAL(10,2) DEFAULT 0,
        estado VARCHAR(50)
    )",

    // Tabla usuarios
    "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255),
        rol VARCHAR(20) DEFAULT 'usuario'
    )",

    // Tabla mantenimientos
    "CREATE TABLE IF NOT EXISTS mantenimientos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        maquinaria_id INT,
        fecha DATE,
        tipo VARCHAR(50),
        costo DECIMAL(10,2),
        tecnico VARCHAR(100),
        proxima_revision DATE,
        FOREIGN KEY (maquinaria_id) REFERENCES maquinaria(id) ON DELETE CASCADE
    )",

    // Tabla combustible
    "CREATE TABLE IF NOT EXISTS combustible (
        id INT AUTO_INCREMENT PRIMARY KEY,
        maquinaria_id INT,
        fecha DATE,
        litros DECIMAL(10,2),
        precio DECIMAL(10,2),
        rendimiento DECIMAL(10,2),
        operador VARCHAR(100),
        FOREIGN KEY (maquinaria_id) REFERENCES maquinaria(id) ON DELETE CASCADE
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