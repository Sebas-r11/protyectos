<?php
/**
 * ============================================
 * ELIMINAR PRODUCTO (DELETE - CRUD)
 * ============================================
 * 
 * PROPÓSITO:
 * Eliminar permanentemente un producto del inventario.
 * 
 * FLUJO:
 * 1. Recibir ID del producto por URL
 * 2. Ejecutar DELETE en la base de datos
 * 3. Redirigir a la lista de productos
 * 
 * IMPORTANTE:
 * Esta acción es IRREVERSIBLE.
 * En un sistema real, se recomienda:
 * - Confirmación adicional
 * - Soft delete (marcar como eliminado en vez de borrar)
 * - Registro de auditoría
 */

// ============================================
// VERIFICAR AUTENTICACIÓN
// ============================================

session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// ============================================
// CONECTAR A BASE DE DATOS
// ============================================

require_once("../config/db.php");

// ============================================
// VERIFICAR QUE SE RECIBIÓ EL ID
// ============================================

/**
 * Validar que exista el parámetro 'id' en la URL
 * Ejemplo: eliminar.php?id=5
 */
if (!isset($_GET['id'])) {
    // No hay ID, no podemos eliminar nada
    // Redirigir a la lista
    header('Location: index.php');
    exit;
}

// Obtener el ID del producto a eliminar
$id = $_GET['id'];

// ============================================
// VERIFICAR QUE EL PRODUCTO EXISTE
// ============================================

/**
 * OPCIONAL pero recomendado:
 * Verificar que el producto exista antes de intentar eliminarlo
 * Esto previene errores silenciosos
 */
$sql_verificar = "SELECT id FROM productos WHERE id = $id";
$resultado = $conn->query($sql_verificar);

if ($resultado->num_rows == 0) {
    // Producto no existe, redirigir
    header('Location: index.php');
    exit;
}

// ============================================
// EJECUTAR ELIMINACIÓN
// ============================================

/**
 * DELETE: Elimina filas de una tabla
 * Sintaxis: DELETE FROM tabla WHERE condicion
 * 
 * ⚠️ CRUCIAL: SIEMPRE usar WHERE
 * Sin WHERE, se eliminarían TODOS los productos
 */
$sql_eliminar = "DELETE FROM productos WHERE id = $id";

/**
 * Ejecutar la eliminación
 */
if ($conn->query($sql_eliminar)) {
    /**
     * Eliminación exitosa
     * 
     * NOTA: En un sistema real podrías:
     * 1. Guardar un mensaje en sesión:
     *    $_SESSION['mensaje'] = "Producto eliminado exitosamente"
     * 
     * 2. Registrar la acción en un log:
     *    INSERT INTO logs (usuario, accion, fecha) VALUES (...)
     * 
     * 3. Enviar notificación
     */
    
    // Redirigir a la lista de productos
    header('Location: index.php');
    exit;
    
} else {
    /**
     * Error al eliminar
     * 
     * Posibles causas:
     * - Restricción de clave foránea (si otras tablas dependen de este registro)
     * - Error de conexión
     * - Permisos insuficientes
     */
    
    // En un sistema real, mostrarías un mensaje de error amigable
    // Por ahora, mostrar el error técnico
    die("❌ Error al eliminar producto: " . $conn->error);
}

// ============================================
// CERRAR CONEXIÓN
// ============================================

$conn->close();

?>

<!-- ============================================ -->
<!-- EXPLICACIÓN COMPLETA -->
<!-- ============================================ -->

<!--
    FLUJO DE ELIMINACIÓN:
    
    1. Usuario está en index.php viendo la lista de productos
    
    2. Usuario hace clic en el botón "🗑️" de un producto
       - El botón es un enlace: eliminar.php?id=5
       - Antes de navegar, JavaScript muestra confirmación:
         onclick="return confirm('¿Estás seguro?')"
       - Si el usuario acepta, navega a eliminar.php?id=5
       - Si cancela, no pasa nada
    
    3. El navegador carga eliminar.php?id=5
       - PHP recibe id=5 en $_GET['id']
    
    4. PHP ejecuta la eliminación:
       - Verifica que el usuario esté autenticado
       - Verifica que se recibió un ID
       - Verifica que el producto existe
       - Ejecuta DELETE FROM productos WHERE id=5
       - Solo elimina ESE producto específico
    
    5. Redirige inmediatamente a index.php
       - El producto ya no aparece en la lista
       - La acción está completa
    
    CONSIDERACIONES DE SEGURIDAD:
    
    1. AUTENTICACIÓN:
       ✅ Verificamos sesión al inicio
       → Solo usuarios autenticados pueden eliminar
    
    2. VALIDACIÓN DE ID:
       ✅ Verificamos que $_GET['id'] exista
       ✅ Verificamos que el producto exista
       → Previene errores y manipulación de URL
    
    3. WHERE EN DELETE:
       ✅ SIEMPRE incluimos WHERE con ID específico
       → Solo elimina el producto deseado
    
    4. CONFIRMACIÓN (en index.php):
       ✅ onclick="return confirm(...)"
       → Usuario debe confirmar antes de eliminar
    
    MEJORAS PARA PRODUCCIÓN:
    
    1. SOFT DELETE:
       En vez de eliminar permanentemente, marcar como eliminado:
       
       UPDATE productos SET eliminado=1 WHERE id=$id
       
       Ventajas:
       - Se puede restaurar
       - Se mantiene historial
       - Auditoría completa
    
    2. MENSAJES DE CONFIRMACIÓN:
       Guardar mensaje en sesión:
       
       $_SESSION['mensaje'] = "Producto eliminado exitosamente";
       
       Y mostrarlo en index.php
    
    3. REGISTRO DE AUDITORÍA:
       Guardar quién eliminó qué y cuándo:
       
       INSERT INTO logs (usuario, accion, producto_id, fecha) 
       VALUES ('admin', 'eliminar', 5, NOW())
    
    4. TRANSACCIONES:
       Si la eliminación afecta varias tablas:
       
       $conn->begin_transaction();
       // Eliminar de tabla1
       // Eliminar de tabla2
       $conn->commit();
    
    5. PERMISOS:
       Verificar que el usuario tenga permiso para eliminar:
       
       if ($_SESSION['rol'] != 'admin') {
           die("No tienes permisos");
       }
    
    COMPARACIÓN: DELETE vs UPDATE
    
    DELETE (eliminar permanentemente):
    DELETE FROM productos WHERE id=5
    → El registro desaparece para siempre
    → No se puede recuperar (sin backup)
    
    SOFT DELETE (marcar como eliminado):
    UPDATE productos SET activo=0 WHERE id=5
    → El registro sigue en la base de datos
    → No se muestra en listados (WHERE activo=1)
    → Se puede restaurar (UPDATE activo=1)
    
    ¿CUÁL USAR?
    
    DELETE: Para datos temporales, logs, caché
    SOFT DELETE: Para datos importantes, productos, usuarios
    
    En este ejemplo simple usamos DELETE real por simplicidad,
    pero en producción casi siempre se usa soft delete.
-->

<!-- ============================================ -->
<!-- PREGUNTA FRECUENTE -->
<!-- ============================================ -->

<!--
    P: ¿Por qué este archivo no tiene HTML?
    
    R: Porque no necesitamos mostrar nada al usuario.
       El flujo es:
       1. Recibir ID
       2. Eliminar
       3. Redirigir
       
       Todo sucede en milisegundos.
       El usuario nunca "ve" esta página.
       
    P: ¿Dónde está la confirmación?
    
    R: En index.php, en el botón de eliminar:
       onclick="return confirm('¿Estás seguro?')"
       
       Esto muestra un popup de JavaScript ANTES de
       que el navegador vaya a eliminar.php
       
    P: ¿Qué pasa si alguien accede directamente a eliminar.php?
    
    R: Sin parámetro 'id', redirige a index.php
       Con 'id' inválido, redirige a index.php
       Con 'id' válido, elimina (por eso es importante la confirmación)
       
    P: ¿Se puede deshacer?
    
    R: No. DELETE es permanente.
       Solo se puede restaurar desde un backup de la base de datos.
       Por eso en sistemas reales se usa soft delete.
-->
