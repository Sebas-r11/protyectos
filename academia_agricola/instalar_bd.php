<?php
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Error: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS academia_agricola");
$conn->select_db("academia_agricola");

// Tabla usuarios
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    telefono VARCHAR(20),
    departamento VARCHAR(50),
    municipio VARCHAR(50),
    tipo_agricultor ENUM('pequeño', 'mediano', 'grande'),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla cursos
$conn->query("CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200),
    descripcion TEXT,
    categoria VARCHAR(100),
    instructor VARCHAR(100),
    duracion INT,
    nivel ENUM('básico', 'intermedio', 'avanzado'),
    precio DECIMAL(10,2),
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla inscripciones
$conn->query("CREATE TABLE IF NOT EXISTS inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    curso_id INT,
    progreso INT DEFAULT 0,
    calificacion DECIMAL(5,2) NULL,
    fecha_inscripcion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_finalizacion DATETIME NULL
)");

// Tabla módulos
$conn->query("CREATE TABLE IF NOT EXISTS modulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    titulo VARCHAR(200),
    descripcion TEXT,
    orden INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla lecciones
$conn->query("CREATE TABLE IF NOT EXISTS lecciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modulo_id INT,
    titulo VARCHAR(200),
    tipo ENUM('video', 'texto', 'audio', 'interactivo'),
    contenido TEXT,
    duracion INT,
    orden INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla evaluaciones
$conn->query("CREATE TABLE IF NOT EXISTS evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    titulo VARCHAR(200),
    tiempo_limite INT,
    intentos_max INT DEFAULT 3,
    nota_minima DECIMAL(5,2) DEFAULT 60,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla preguntas
$conn->query("CREATE TABLE IF NOT EXISTS preguntas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evaluacion_id INT,
    pregunta TEXT,
    tipo ENUM('multiple', 'verdadero_falso', 'texto'),
    opciones TEXT,
    respuesta_correcta VARCHAR(255),
    puntos INT DEFAULT 10
)");

// Tabla certificados
$conn->query("CREATE TABLE IF NOT EXISTS certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    curso_id INT,
    codigo VARCHAR(50) UNIQUE,
    fecha_emision DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla notificaciones
$conn->query("CREATE TABLE IF NOT EXISTS notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    titulo VARCHAR(200),
    mensaje TEXT,
    leida TINYINT(1) DEFAULT 0,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla foros
$conn->query("CREATE TABLE IF NOT EXISTS foros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT,
    usuario_id INT,
    titulo VARCHAR(200),
    mensaje TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Datos de ejemplo - Usuarios
$conn->query("INSERT IGNORE INTO usuarios (id, nombre, email, telefono, departamento, municipio, tipo_agricultor) VALUES 
(1, 'Juan Pérez', 'juan@agro.com', '3001234567', 'Cundinamarca', 'Mosquera', 'pequeño'),
(2, 'María García', 'maria@agro.com', '3007654321', 'Valle', 'Palmira', 'mediano'),
(3, 'Carlos López', 'carlos@agro.com', '3009876543', 'Antioquia', 'Medellín', 'grande')");

// Datos de ejemplo - Cursos
$conn->query("INSERT IGNORE INTO cursos (id, titulo, descripcion, categoria, instructor, duracion, nivel, precio) VALUES 
(1, 'Fundamentos de Agricultura Orgánica', 'Aprende los principios básicos de la agricultura sin químicos', 'Cultivos', 'Dr. Pedro Rojas', 40, 'básico', 0),
(2, 'Manejo Integrado de Plagas', 'Técnicas avanzadas para control de plagas', 'Fitosanidad', 'Ing. Ana Torres', 60, 'intermedio', 50000),
(3, 'Riego Tecnificado y Ahorro de Agua', 'Sistemas modernos de riego eficiente', 'Tecnología', 'Ing. Luis Martín', 30, 'avanzado', 80000),
(4, 'Producción de Hortalizas', 'Cultivo de verduras para autoconsumo y venta', 'Cultivos', 'Agr. Rosa Silva', 50, 'básico', 0),
(5, 'Comercialización de Productos Agrícolas', 'Estrategias de mercadeo para agricultores', 'Negocios', 'Econ. Jorge Díaz', 35, 'intermedio', 45000)");

// Datos de ejemplo - Módulos
$conn->query("INSERT IGNORE INTO modulos (id, curso_id, titulo, orden) VALUES 
(1, 1, 'Introducción a la Agricultura Orgánica', 1),
(2, 1, 'Preparación del Suelo', 2),
(3, 1, 'Compostaje y Fertilización Natural', 3),
(4, 2, 'Identificación de Plagas Comunes', 1),
(5, 2, 'Métodos de Control Biológico', 2)");

// Datos de ejemplo - Lecciones
$conn->query("INSERT IGNORE INTO lecciones (id, modulo_id, titulo, tipo, duracion, orden) VALUES 
(1, 1, '¿Qué es la agricultura orgánica?', 'video', 15, 1),
(2, 1, 'Principios fundamentales', 'texto', 10, 2),
(3, 2, 'Análisis de suelos', 'video', 20, 1),
(4, 3, 'Cómo hacer compost casero', 'interactivo', 25, 1),
(5, 4, 'Plagas en cultivos de tomate', 'video', 18, 1)");

// Datos de ejemplo - Inscripciones
$conn->query("INSERT IGNORE INTO inscripciones (usuario_id, curso_id, progreso, calificacion) VALUES 
(1, 1, 60, NULL),
(1, 4, 30, NULL),
(2, 2, 100, 85.5),
(3, 3, 45, NULL)");

echo "✓ Base de datos 'academia_agricola' creada<br>";
echo "✓ 10 tablas creadas<br>";
echo "✓ Datos de ejemplo insertados<br><br>";
echo "<b>Usuarios de prueba:</b><br>";
echo "• Juan Pérez - juan@agro.com<br>";
echo "• María García - maria@agro.com<br>";
echo "• Carlos López - carlos@agro.com<br><br>";
echo "<b>5 cursos disponibles</b><br>";
echo "<a href='login.php'>Ir al Login</a>";
?>
