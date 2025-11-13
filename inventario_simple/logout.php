<?php
/**
 * ============================================
 * CERRAR SESIÓN (LOGOUT)
 * ============================================
 * 
 * PROPÓSITO:
 * Destruir la sesión del usuario y redirigir al login.
 * 
 * ¿CUÁNDO SE USA?
 * Cuando el usuario hace click en "Cerrar Sesión"
 */

// ============================================
// INICIAR SESIÓN
// ============================================

/**
 * Necesitamos iniciar la sesión para poder destruirla
 * Parece contradictorio, pero es necesario para acceder a $_SESSION
 */
session_start();

// ============================================
// DESTRUIR TODAS LAS VARIABLES DE SESIÓN
// ============================================

/**
 * session_unset() elimina todas las variables de sesión
 * Es como hacer: $_SESSION = array();
 */
session_unset();

// ============================================
// DESTRUIR LA SESIÓN COMPLETAMENTE
// ============================================

/**
 * session_destroy() elimina el archivo de sesión del servidor
 * Después de esto, la sesión ya no existe
 */
session_destroy();

// ============================================
// REDIRIGIR AL LOGIN
// ============================================

/**
 * Enviar al usuario de vuelta a la página de login
 */
header('Location: login.php');
exit;

?>

<!-- ============================================ -->
<!-- NOTAS -->
<!-- ============================================ -->

<!--
    Este archivo es muy simple pero muy importante.
    
    FLUJO:
    1. Usuario hace click en "Cerrar Sesión" (enlace a logout.php)
    2. Se ejecuta este archivo
    3. Se destruye toda la sesión
    4. Usuario es redirigido a login.php
    5. Si intenta acceder a páginas protegidas, será bloqueado
    
    DIFERENCIA ENTRE session_unset() y session_destroy():
    
    - session_unset(): Limpia las variables ($_SESSION['usuario'] = null)
    - session_destroy(): Elimina el archivo de sesión del servidor
    
    Ambos son necesarios para un logout completo.
-->
