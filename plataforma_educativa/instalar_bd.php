<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Script para crear la base de datos y tablas de la Plataforma Educativa Agrícola
$host = 'localhost';
$user = 'appuser';     // usuario de MySQL
$pass = 'AsseRe11.';  // contraseña
$dbname = 'plataforma_educativa';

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
    // Tabla cursos
    "CREATE TABLE IF NOT EXISTS cursos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100),
        categoria VARCHAR(50),
        nivel VARCHAR(20),
        precio DECIMAL(10,2),
        acceso VARCHAR(20)
    )",
    // Tabla modulos
    "CREATE TABLE IF NOT EXISTS modulos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        curso_id INT,
        nombre VARCHAR(100),
        orden INT,
        FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
    )",
    // Tabla lecciones
    "CREATE TABLE IF NOT EXISTS lecciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        modulo_id INT,
        tipo_contenido VARCHAR(20),
        titulo VARCHAR(100),
        contenido TEXT,
        duracion INT,
        orden INT,
        FOREIGN KEY (modulo_id) REFERENCES modulos(id) ON DELETE CASCADE
    )",
    // Tabla evaluaciones
    "CREATE TABLE IF NOT EXISTS evaluaciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        leccion_id INT,
        tipo VARCHAR(20),
        pregunta TEXT,
        respuesta TEXT,
        nota_minima DECIMAL(5,2),
        tiempo_limite INT,
        intentos INT,
        FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
    )",
    // Tabla inscripciones
    "CREATE TABLE IF NOT EXISTS inscripciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT,
        curso_id INT,
        fecha_inicio DATE,
        fecha_fin DATE,
        progreso DECIMAL(5,2),
        certificado VARCHAR(255),
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
        FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
    )",
    // Tabla multimedia
    "CREATE TABLE IF NOT EXISTS multimedia (
        id INT AUTO_INCREMENT PRIMARY KEY,
        leccion_id INT,
        tipo VARCHAR(10),
        archivo VARCHAR(255),
        tamano INT,
        formato VARCHAR(10),
        FOREIGN KEY (leccion_id) REFERENCES lecciones(id) ON DELETE CASCADE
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
