<?php
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS finca_ganadera");
$conn->select_db("finca_ganadera");

// Tabla usuarios
$conn->query("CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    tipo ENUM('admin', 'ganadero', 'veterinario') DEFAULT 'ganadero',
    telefono VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla animales
$conn->query("CREATE TABLE IF NOT EXISTS animales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    arete VARCHAR(50) UNIQUE,
    especie VARCHAR(50),
    raza VARCHAR(100),
    sexo ENUM('Macho', 'Hembra'),
    fecha_nacimiento DATE,
    peso_actual DECIMAL(10,2),
    foto VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla historial veterinario
$conn->query("CREATE TABLE IF NOT EXISTS historial_veterinario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id INT,
    tipo VARCHAR(100),
    producto VARCHAR(200),
    dosis VARCHAR(100),
    fecha DATE,
    veterinario VARCHAR(100),
    observaciones TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla eventos reproductivos
$conn->query("CREATE TABLE IF NOT EXISTS eventos_reproductivos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id INT,
    tipo_evento ENUM('Celo', 'Monta', 'Inseminación', 'Parto', 'Aborto'),
    fecha_evento DATE,
    fecha_parto_estimada DATE NULL,
    observaciones TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Tabla transacciones
$conn->query("CREATE TABLE IF NOT EXISTS transacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    animal_id INT,
    tipo ENUM('Compra', 'Venta'),
    nombre_tercero VARCHAR(200),
    documento VARCHAR(50),
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    precio DECIMAL(10,2),
    metodo_pago VARCHAR(50),
    fecha_transaccion DATE,
    observaciones TEXT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Usuarios por defecto
$conn->query("INSERT IGNORE INTO usuarios (nombre, email, password, tipo) VALUES 
('Administrador', 'admin@finca.com', MD5('admin123'), 'admin'),
('Juan Ganadero', 'ganadero@finca.com', MD5('ganadero123'), 'ganadero'),
('Dr. Veterinario', 'vet@finca.com', MD5('vet123'), 'veterinario')");

echo "✓ Base de datos creada exitosamente<br>";
echo "✓ Tablas: usuarios, animales, historial_veterinario, eventos_reproductivos, transacciones<br>";
echo "<br><b>Usuarios:</b><br>";
echo "- Admin: admin@finca.com / admin123<br>";
echo "- Ganadero: ganadero@finca.com / ganadero123<br>";
echo "- Veterinario: vet@finca.com / vet123<br>";
echo "<br><a href='login.php'>Ir al Login</a>";
?>
