<?php
/**
 * ============================================
 * INSTALADOR DE BASE DE DATOS
 * ============================================
 * 
 * PROPÓSITO:
 * Este archivo crea la base de datos y tabla necesarias para el sistema.
 * Solo debe ejecutarse UNA vez, al instalar el sistema.
 * 
 * ¿QUÉ HACE?
 * 1. Se conecta al servidor MySQL
 * 2. Crea la base de datos 'inventario_simple' si no existe
 * 3. Crea la tabla 'productos' con sus campos
 * 4. Inserta 5 productos de ejemplo
 * 5. Muestra un mensaje de éxito
 * 
 * CÓMO USAR:
 * Abrir en el navegador: http://localhost/proyectos/inventario_simple/instalar_bd.php
 */

// ============================================
// PASO 1: CONFIGURACIÓN DE CONEXIÓN
// ============================================

// Datos de conexión al servidor MySQL
$host = "localhost";        // Dirección del servidor (generalmente localhost)
$user = "appuser";          // Usuario de MySQL con permisos
$pass = "AsseRe11.";        // Contraseña del usuario
// Nota: No especificamos la base de datos aquí porque aún no existe

// ============================================
// PASO 2: CONECTAR AL SERVIDOR MYSQL
// ============================================

// Crear conexión usando mysqli (MySQL Improved)
$conn = new mysqli($host, $user, $pass);

// Verificar si la conexión fue exitosa
if ($conn->connect_error) {
    // Si hay error, detener ejecución y mostrar mensaje
    die("❌ Error de conexión: " . $conn->connect_error);
}

echo "✅ Conexión al servidor MySQL exitosa<br>";

// ============================================
// PASO 3: CREAR BASE DE DATOS
// ============================================

// Ejecutar comando SQL para crear la base de datos
// IF NOT EXISTS: Solo crea si no existe, evita errores
$sql_crear_bd = "CREATE DATABASE IF NOT EXISTS inventario_simple";

if ($conn->query($sql_crear_bd)) {
    echo "✅ Base de datos 'inventario_simple' creada<br>";
} else {
    die("❌ Error creando base de datos: " . $conn->error);
}

// ============================================
// PASO 4: SELECCIONAR LA BASE DE DATOS
// ============================================

// Ahora que existe, la seleccionamos para usarla
$conn->select_db("inventario_simple");
echo "✅ Base de datos seleccionada<br>";

// ============================================
// PASO 5: CREAR TABLA DE PRODUCTOS
// ============================================

/**
 * ESTRUCTURA DE LA TABLA:
 * 
 * - id: Número único para cada producto (auto-incremental)
 * - nombre: Nombre del producto (máximo 100 caracteres)
 * - descripcion: Descripción detallada (texto largo)
 * - cantidad: Unidades en stock (número entero)
 * - precio: Precio unitario (número decimal con 2 decimales)
 * - fecha_registro: Fecha de creación (se establece automáticamente)
 */

$sql_crear_tabla = "CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identificador único del producto',
    nombre VARCHAR(100) NOT NULL COMMENT 'Nombre del producto',
    descripcion TEXT COMMENT 'Descripción detallada',
    cantidad INT DEFAULT 0 COMMENT 'Cantidad en stock',
    precio DECIMAL(10,2) DEFAULT 0.00 COMMENT 'Precio unitario',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de registro automática'
)";

if ($conn->query($sql_crear_tabla)) {
    echo "✅ Tabla 'productos' creada<br>";
} else {
    die("❌ Error creando tabla: " . $conn->error);
}

// ============================================
// PASO 6: INSERTAR DATOS DE EJEMPLO
// ============================================

/**
 * Insertamos 5 productos de ejemplo para probar el sistema
 * En un sistema real, esto se haría a través del formulario
 */

// Array con los productos de ejemplo
$productos_ejemplo = [
    ['Laptop HP', 'Laptop HP Pavilion 15.6" Intel Core i5, 8GB RAM, 256GB SSD', 25, 2800000.00],
    ['Mouse Logitech', 'Mouse inalámbrico Logitech M280, ergonómico, batería 18 meses', 150, 45000.00],
    ['Teclado Mecánico', 'Teclado mecánico RGB, switches blue, retroiluminación personalizable', 80, 180000.00],
    ['Monitor Samsung', 'Monitor Samsung 24" Full HD, 75Hz, panel IPS', 40, 650000.00],
    ['Audífonos Sony', 'Audífonos Sony WH-1000XM4, cancelación de ruido, bluetooth', 60, 950000.00]
];

// Contador de productos insertados
$insertados = 0;

// Recorrer el array e insertar cada producto
foreach ($productos_ejemplo as $producto) {
    // Extraer valores del array
    $nombre = $producto[0];
    $descripcion = $producto[1];
    $cantidad = $producto[2];
    $precio = $producto[3];
    
    // Crear consulta SQL INSERT
    // Usamos comillas simples para los textos
    $sql_insertar = "INSERT INTO productos (nombre, descripcion, cantidad, precio) 
                     VALUES ('$nombre', '$descripcion', $cantidad, $precio)";
    
    // Ejecutar la inserción
    if ($conn->query($sql_insertar)) {
        $insertados++;
    }
}

echo "✅ $insertados productos de ejemplo insertados<br>";

// ============================================
// PASO 7: VERIFICAR INSTALACIÓN
// ============================================

// Contar cuántos productos hay en la tabla
$resultado = $conn->query("SELECT COUNT(*) as total FROM productos");
$fila = $resultado->fetch_assoc();
$total_productos = $fila['total'];

echo "<br>📊 <strong>Total de productos en inventario: $total_productos</strong><br>";

// ============================================
// PASO 8: CERRAR CONEXIÓN
// ============================================

// Siempre es buena práctica cerrar la conexión cuando terminamos
$conn->close();

// ============================================
// MENSAJE FINAL
// ============================================
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instalación Completa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success">
            <h3>🎉 ¡Instalación Completada!</h3>
            <hr>
            <p><strong>Base de datos:</strong> inventario_simple</p>
            <p><strong>Tabla:</strong> productos</p>
            <p><strong>Productos de ejemplo:</strong> <?= $total_productos ?></p>
            <hr>
            <p class="mb-0">
                <strong>Próximo paso:</strong> 
                <a href="login.php" class="btn btn-primary">Ir al Login</a>
            </p>
        </div>
        
        <div class="card">
            <div class="card-header bg-info text-white">
                📝 Credenciales de Acceso
            </div>
            <div class="card-body">
                <p><strong>Usuario:</strong> admin</p>
                <p><strong>Contraseña:</strong> 1234</p>
            </div>
        </div>
    </div>
</body>
</html>
