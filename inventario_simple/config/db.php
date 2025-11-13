<?php
/**
 * ============================================
 * ARCHIVO DE CONEXIÓN A BASE DE DATOS
 * ============================================
 * 
 * PROPÓSITO:
 * Establece la conexión con la base de datos MySQL.
 * Este archivo se incluye en todos los demás archivos que necesiten acceso a la BD.
 * 
 * USO:
 * require_once("../config/db.php");
 * 
 * VARIABLE DISPONIBLE:
 * $conn - Objeto de conexión mysqli
 */

// ============================================
// CONFIGURACIÓN DE CONEXIÓN
// ============================================

$host = "localhost";              // Servidor MySQL (generalmente localhost)
$user = "appuser";                // Usuario de MySQL
$pass = "AsseRe11.";              // Contraseña del usuario
$db = "inventario_simple";        // Nombre de la base de datos

// ============================================
// CREAR CONEXIÓN
// ============================================

/**
 * mysqli: MySQL Improved Extension
 * Parámetros:
 * 1. Host (servidor)
 * 2. Usuario
 * 3. Contraseña
 * 4. Base de datos
 */
$conn = new mysqli($host, $user, $pass, $db);

// ============================================
// VERIFICAR CONEXIÓN
// ============================================

/**
 * Si hay un error de conexión:
 * - Detener la ejecución (die)
 * - Mostrar mensaje de error
 */
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

/**
 * Establecer codificación de caracteres
 * Esto permite usar tildes y ñ correctamente
 */
$conn->set_charset("utf8mb4");

// ============================================
// NOTAS IMPORTANTES
// ============================================

/**
 * 1. Este archivo NO tiene HTML, solo PHP puro
 * 2. La conexión se mantiene abierta mientras se ejecuta la página
 * 3. Se debe cerrar con $conn->close() al final (opcional, PHP lo hace automáticamente)
 * 4. La variable $conn estará disponible en el archivo que incluya este
 */

?>
