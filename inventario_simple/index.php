<?php
/**
 * ============================================
 * DASHBOARD PRINCIPAL
 * ============================================
 * 
 * PROPÓSITO:
 * Página principal del sistema después del login.
 * Muestra estadísticas del inventario y enlaces a módulos.
 * 
 * CARACTERÍSTICAS:
 * - Protegido por sesión (requiere login)
 * - Muestra estadísticas en tiempo real
 * - Enlaces a gestión de productos
 */

// ============================================
// PASO 1: VERIFICAR AUTENTICACIÓN
// ============================================

/**
 * Iniciar sesión para verificar si el usuario está logueado
 */
session_start();

/**
 * Verificar si existe la variable de sesión 'usuario'
 * Si NO existe, significa que no ha iniciado sesión
 */
if (!isset($_SESSION['usuario'])) {
    // Redirigir al login si no está autenticado
    header('Location: login.php');
    exit;
}

// ============================================
// PASO 2: CONECTAR A LA BASE DE DATOS
// ============================================

/**
 * require_once: Incluye un archivo solo una vez
 * Importa la conexión a base de datos ($conn)
 */
require_once("config/db.php");

// ============================================
// PASO 3: OBTENER ESTADÍSTICAS
// ============================================

/**
 * ESTADÍSTICA 1: Total de productos en inventario
 */
$sql_total = "SELECT COUNT(*) as total FROM productos";
$resultado_total = $conn->query($sql_total);
$fila_total = $resultado_total->fetch_assoc();
$total_productos = $fila_total['total'];

/**
 * ESTADÍSTICA 2: Valor total del inventario
 * Suma de (cantidad * precio) de todos los productos
 */
$sql_valor = "SELECT SUM(cantidad * precio) as valor_total FROM productos";
$resultado_valor = $conn->query($sql_valor);
$fila_valor = $resultado_valor->fetch_assoc();
$valor_total = $fila_valor['valor_total'] ?? 0; // Si es NULL, usar 0

/**
 * ESTADÍSTICA 3: Productos con stock bajo (menos de 10 unidades)
 */
$sql_bajo_stock = "SELECT COUNT(*) as bajo_stock FROM productos WHERE cantidad < 10";
$resultado_bajo = $conn->query($sql_bajo_stock);
$fila_bajo = $resultado_bajo->fetch_assoc();
$productos_bajo_stock = $fila_bajo['bajo_stock'];

/**
 * ESTADÍSTICA 4: Cantidad total de unidades en inventario
 */
$sql_unidades = "SELECT SUM(cantidad) as total_unidades FROM productos";
$resultado_unidades = $conn->query($sql_unidades);
$fila_unidades = $resultado_unidades->fetch_assoc();
$total_unidades = $fila_unidades['total_unidades'] ?? 0;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inventario</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Estilos personalizados para las tarjetas de estadísticas */
        .stat-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .stat-icon {
            font-size: 3rem;
        }
    </style>
</head>
<body class="bg-light">
    
    <!-- ============================================ -->
    <!-- BARRA DE NAVEGACIÓN -->
    <!-- ============================================ -->
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <!-- Logo/Título -->
            <span class="navbar-brand mb-0 h1">📦 Sistema de Inventario Simple</span>
            
            <!-- Menú derecho -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <!-- Mostrar nombre del usuario logueado -->
                    <span class="nav-link">
                        👤 <?= $_SESSION['usuario'] ?>
                    </span>
                </li>
                <li class="nav-item">
                    <!-- Botón de cerrar sesión -->
                    <a href="logout.php" class="nav-link">
                        🚪 Cerrar Sesión
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- ============================================ -->
    <!-- CONTENIDO PRINCIPAL -->
    <!-- ============================================ -->
    
    <div class="container mt-4">
        
        <!-- ============================================ -->
        <!-- TÍTULO Y DESCRIPCIÓN -->
        <!-- ============================================ -->
        
        <div class="row mb-4">
            <div class="col">
                <h2>Panel de Control</h2>
                <p class="text-muted">Vista general del estado de tu inventario</p>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- TARJETAS DE ESTADÍSTICAS -->
        <!-- ============================================ -->
        
        <div class="row g-4 mb-4">
            
            <!-- TARJETA 1: Total de Productos -->
            <div class="col-md-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">📦</div>
                        <h3 class="display-4"><?= $total_productos ?></h3>
                        <p class="mb-0">Total Productos</p>
                    </div>
                </div>
            </div>
            
            <!-- TARJETA 2: Valor Total -->
            <div class="col-md-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">💰</div>
                        <!-- number_format formatea números con separador de miles -->
                        <h3 class="display-6">$<?= number_format($valor_total, 0, ',', '.') ?></h3>
                        <p class="mb-0">Valor Total</p>
                    </div>
                </div>
            </div>
            
            <!-- TARJETA 3: Total Unidades -->
            <div class="col-md-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">📊</div>
                        <h3 class="display-4"><?= $total_unidades ?></h3>
                        <p class="mb-0">Total Unidades</p>
                    </div>
                </div>
            </div>
            
            <!-- TARJETA 4: Stock Bajo -->
            <div class="col-md-3">
                <div class="card stat-card bg-warning text-dark">
                    <div class="card-body text-center">
                        <div class="stat-icon">⚠️</div>
                        <h3 class="display-4"><?= $productos_bajo_stock ?></h3>
                        <p class="mb-0">Stock Bajo</p>
                        <small>Menos de 10 unidades</small>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- ============================================ -->
        <!-- ACCIONES RÁPIDAS -->
        <!-- ============================================ -->
        
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">🚀 Acciones Rápidas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            
                            <!-- Botón: Ver Inventario -->
                            <div class="col-md-4">
                                <a href="productos/index.php" class="btn btn-primary btn-lg w-100">
                                    📋 Ver Inventario Completo
                                </a>
                            </div>
                            
                            <!-- Botón: Agregar Producto -->
                            <div class="col-md-4">
                                <a href="productos/crear.php" class="btn btn-success btn-lg w-100">
                                    ➕ Agregar Nuevo Producto
                                </a>
                            </div>
                            
                            <!-- Botón: Productos con Stock Bajo -->
                            <div class="col-md-4">
                                <a href="productos/index.php?filtro=bajo_stock" class="btn btn-warning btn-lg w-100">
                                    ⚠️ Ver Stock Bajo
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- PIE DE PÁGINA -->
        <!-- ============================================ -->
        
        <footer class="mt-5 mb-3 text-center text-muted">
            <hr>
            <p class="mb-0">
                Sistema de Inventario Simple v1.0 | 
                Sesión iniciada: <?= $_SESSION['hora_login'] ?? 'N/A' ?>
            </p>
        </footer>
        
    </div>
    
</body>
</html>

<?php
// ============================================
// CERRAR CONEXIÓN
// ============================================

/**
 * Cerrar la conexión a la base de datos
 * (Opcional: PHP lo hace automáticamente al finalizar)
 */
$conn->close();
?>

<!-- ============================================ -->
<!-- EXPLICACIÓN DEL CÓDIGO -->
<!-- ============================================ -->

<!--
    FLUJO DE EJECUCIÓN:
    
    1. Verificar sesión (si no está logueado → redirigir a login)
    2. Conectar a base de datos
    3. Ejecutar 4 consultas SQL para obtener estadísticas
    4. Mostrar datos en tarjetas de Bootstrap
    5. Ofrecer botones para acciones rápidas
    6. Cerrar conexión
    
    CONSULTAS SQL USADAS:
    
    1. COUNT(*): Cuenta filas
       SELECT COUNT(*) as total FROM productos
    
    2. SUM(campo): Suma valores de un campo
       SELECT SUM(cantidad * precio) as valor_total FROM productos
    
    3. WHERE condición: Filtra resultados
       SELECT COUNT(*) FROM productos WHERE cantidad < 10
    
    OPERADOR ??:
    
    $valor = $variable ?? 0;
    
    Significa: Si $variable es NULL o no existe, usar 0
    Es equivalente a: isset($variable) ? $variable : 0
    
    FUNCIÓN number_format():
    
    number_format(numero, decimales, separador_decimal, separador_miles)
    number_format(2800000, 0, ',', '.') → "2.800.000"
-->
