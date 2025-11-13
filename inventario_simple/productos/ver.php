<?php
/**
 * ============================================
 * VER DETALLE DE PRODUCTO (READ - CRUD)
 * ============================================
 * 
 * PROPÓSITO:
 * Mostrar toda la información de un producto específico.
 * 
 * FLUJO:
 * 1. Recibir ID del producto por URL
 * 2. Consultar ese producto en la base de datos
 * 3. Mostrar todos sus detalles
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
// OBTENER ID DEL PRODUCTO
// ============================================

/**
 * Recibir el ID desde la URL
 * Ejemplo: ver.php?id=5
 * $_GET['id'] contiene el valor 5
 */
if (!isset($_GET['id'])) {
    // Si no hay ID, redirigir a la lista
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// ============================================
// CONSULTAR PRODUCTO
// ============================================

/**
 * SELECT con WHERE para obtener solo el producto con ese ID
 * Como el ID es único, solo habrá un resultado
 */
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conn->query($sql);

/**
 * Verificar si el producto existe
 * num_rows: número de filas encontradas
 */
if ($resultado->num_rows == 0) {
    // Producto no encontrado, redirigir
    header('Location: index.php');
    exit;
}

/**
 * Obtener los datos del producto
 * fetch_assoc() retorna un array asociativo con los campos
 */
$producto = $resultado->fetch_assoc();

/**
 * Calcular valores adicionales
 */
$valor_total = $producto['cantidad'] * $producto['precio'];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $producto['nombre'] ?> - Detalle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <!-- ============================================ -->
    <!-- BARRA DE NAVEGACIÓN -->
    <!-- ============================================ -->
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a href="../index.php" class="navbar-brand">📦 Inventario Simple</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">👤 <?= $_SESSION['usuario'] ?></span>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- ============================================ -->
    <!-- CONTENIDO PRINCIPAL -->
    <!-- ============================================ -->
    
    <div class="container mt-4">
        
        <!-- ============================================ -->
        <!-- ENCABEZADO CON ACCIONES -->
        <!-- ============================================ -->
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>👁️ Detalle del Producto</h2>
                <p class="text-muted">ID: <?= $producto['id'] ?></p>
            </div>
            <div>
                <!-- Botones de acción -->
                <a href="editar.php?id=<?= $producto['id'] ?>" class="btn btn-warning">
                    ✏️ Editar
                </a>
                <a href="index.php" class="btn btn-secondary">
                    ⬅️ Volver al Inventario
                </a>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- TARJETA CON INFORMACIÓN DEL PRODUCTO -->
        <!-- ============================================ -->
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><?= $producto['nombre'] ?></h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Descripción -->
                        <div class="mb-4">
                            <h5>📝 Descripción</h5>
                            <p class="lead"><?= $producto['descripcion'] ?></p>
                            <!-- lead: Clase de Bootstrap que hace el texto más grande -->
                        </div>
                        
                        <hr>
                        
                        <!-- Detalles en tabla -->
                        <h5>📊 Información Detallada</h5>
                        <table class="table table-bordered">
                            <tbody>
                                
                                <!-- Fila: ID -->
                                <tr>
                                    <th style="width: 200px;">ID del Producto</th>
                                    <td><code><?= $producto['id'] ?></code></td>
                                </tr>
                                
                                <!-- Fila: Nombre -->
                                <tr>
                                    <th>Nombre</th>
                                    <td><strong><?= $producto['nombre'] ?></strong></td>
                                </tr>
                                
                                <!-- Fila: Cantidad -->
                                <tr>
                                    <th>Cantidad en Stock</th>
                                    <td>
                                        <?php
                                        // Badge con color según stock
                                        $badge_clase = $producto['cantidad'] < 10 ? 'bg-danger' : 'bg-success';
                                        ?>
                                        <span class="badge <?= $badge_clase ?> fs-5">
                                            <?= $producto['cantidad'] ?> unidades
                                        </span>
                                        <!-- fs-5: Tamaño de fuente (Font Size) -->
                                    </td>
                                </tr>
                                
                                <!-- Fila: Precio Unitario -->
                                <tr>
                                    <th>Precio Unitario</th>
                                    <td class="fs-4">
                                        <strong>$<?= number_format($producto['precio'], 2, ',', '.') ?></strong>
                                        <small class="text-muted">COP</small>
                                    </td>
                                </tr>
                                
                                <!-- Fila: Valor Total -->
                                <tr class="table-success">
                                    <th>Valor Total en Inventario</th>
                                    <td class="fs-3">
                                        <strong>$<?= number_format($valor_total, 2, ',', '.') ?></strong>
                                        <small class="text-muted">COP</small>
                                        <br>
                                        <small class="text-muted">
                                            (<?= $producto['cantidad'] ?> unidades × $<?= number_format($producto['precio'], 2) ?>)
                                        </small>
                                    </td>
                                </tr>
                                
                                <!-- Fila: Fecha de Registro -->
                                <tr>
                                    <th>Fecha de Registro</th>
                                    <td>
                                        <?= date('d/m/Y H:i:s', strtotime($producto['fecha_registro'])) ?>
                                        <br>
                                        <small class="text-muted">
                                            <?php
                                            /**
                                             * Calcular hace cuánto tiempo se registró
                                             * time() - strtotime(fecha): Diferencia en segundos
                                             */
                                            $segundos = time() - strtotime($producto['fecha_registro']);
                                            
                                            if ($segundos < 60) {
                                                echo "Hace $segundos segundos";
                                            } elseif ($segundos < 3600) {
                                                $minutos = floor($segundos / 60);
                                                echo "Hace $minutos minuto(s)";
                                            } elseif ($segundos < 86400) {
                                                $horas = floor($segundos / 3600);
                                                echo "Hace $horas hora(s)";
                                            } else {
                                                $dias = floor($segundos / 86400);
                                                echo "Hace $dias día(s)";
                                            }
                                            ?>
                                        </small>
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
                        
                    </div>
                </div>
            </div>
            
            <!-- ============================================ -->
            <!-- PANEL LATERAL CON ACCIONES Y ESTADÍSTICAS -->
            <!-- ============================================ -->
            
            <div class="col-md-4">
                
                <!-- Tarjeta de Acciones -->
                <div class="card mb-3">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">⚡ Acciones Rápidas</h5>
                    </div>
                    <div class="card-body d-grid gap-2">
                        <a href="editar.php?id=<?= $producto['id'] ?>" class="btn btn-warning">
                            ✏️ Editar Producto
                        </a>
                        <a href="eliminar.php?id=<?= $producto['id'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                            🗑️ Eliminar Producto
                        </a>
                        <hr>
                        <a href="index.php" class="btn btn-secondary">
                            📋 Ver Todos los Productos
                        </a>
                        <a href="crear.php" class="btn btn-success">
                            ➕ Agregar Nuevo Producto
                        </a>
                    </div>
                </div>
                
                <!-- Tarjeta de Estado del Stock -->
                <div class="card">
                    <div class="card-header bg-<?= $producto['cantidad'] < 10 ? 'warning' : 'success' ?> text-white">
                        <h5 class="mb-0">📦 Estado del Stock</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($producto['cantidad'] < 10): ?>
                            <div class="alert alert-warning mb-0">
                                <strong>⚠️ Stock Bajo</strong><br>
                                Quedan solo <?= $producto['cantidad'] ?> unidades.<br>
                                Considera reabastecer pronto.
                            </div>
                        <?php elseif ($producto['cantidad'] < 30): ?>
                            <div class="alert alert-info mb-0">
                                <strong>ℹ️ Stock Moderado</strong><br>
                                Hay <?= $producto['cantidad'] ?> unidades disponibles.<br>
                                Stock suficiente por ahora.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success mb-0">
                                <strong>✅ Stock Abundante</strong><br>
                                Hay <?= $producto['cantidad'] ?> unidades disponibles.<br>
                                Stock en excelente estado.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
    
</body>
</html>

<?php
$conn->close();
?>

<!-- ============================================ -->
<!-- CONCEPTOS EXPLICADOS -->
<!-- ============================================ -->

<!--
    1. OBTENER ID POR URL:
       - ver.php?id=5
       - $_GET['id'] contiene 5
       - Verificamos que exista con isset()
    
    2. CONSULTA ESPECÍFICA:
       - WHERE id = $id
       - Solo retorna un producto
       - Verificamos que exista (num_rows > 0)
    
    3. FORMATEO AVANZADO:
       - number_format() con 2 decimales
       - date() para fechas legibles
       - Cálculo de tiempo transcurrido
    
    4. CLASES DINÁMICAS:
       - bg-<?= condicion ? 'danger' : 'success' ?>
       - Cambia colores según valores
    
    5. VALIDACIÓN DE EXISTENCIA:
       - Si ID no existe → redirigir
       - Si producto no existe → redirigir
       - Previene errores y pantallas en blanco
    
    6. ENLACES CONTEXTUALES:
       - editar.php?id=X
       - eliminar.php?id=X
       - Mantienen el contexto del producto actual
-->
