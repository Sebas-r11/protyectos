<?php
/**
 * ============================================
 * LISTAR PRODUCTOS (READ - CRUD)
 * ============================================
 * 
 * PROPÓSITO:
 * Mostrar todos los productos del inventario en una tabla.
 * Es la página principal del módulo de productos.
 * 
 * FUNCIONES:
 * - Listar todos los productos
 * - Buscar productos por nombre
 * - Filtrar productos con stock bajo
 * - Enlaces para ver, editar y eliminar cada producto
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
// PROCESAR FILTROS Y BÚSQUEDAS
// ============================================

/**
 * Construcción dinámica de la consulta SQL
 * Empezamos con una consulta básica y agregamos condiciones según filtros
 */

// Consulta base
$sql = "SELECT * FROM productos";

// Arreglo para almacenar condiciones WHERE
$condiciones = [];

/**
 * FILTRO 1: Buscar por nombre
 * Verifica si existe el parámetro 'buscar' en la URL
 * Ejemplo: index.php?buscar=laptop
 */
if (isset($_GET['buscar']) && $_GET['buscar'] != '') {
    $buscar = $_GET['buscar'];
    // LIKE '%texto%' busca coincidencias parciales
    $condiciones[] = "nombre LIKE '%$buscar%'";
}

/**
 * FILTRO 2: Stock bajo
 * Verifica si existe el parámetro 'filtro' con valor 'bajo_stock'
 * Ejemplo: index.php?filtro=bajo_stock
 */
if (isset($_GET['filtro']) && $_GET['filtro'] == 'bajo_stock') {
    $condiciones[] = "cantidad < 10";
}

/**
 * Si hay condiciones, agregarlas a la consulta
 * implode(' AND ', array) une elementos de array con ' AND '
 */
if (count($condiciones) > 0) {
    $sql .= " WHERE " . implode(' AND ', $condiciones);
}

// Ordenar por ID descendente (más recientes primero)
$sql .= " ORDER BY id DESC";

// ============================================
// EJECUTAR CONSULTA
// ============================================

/**
 * $conn->query() ejecuta la consulta SQL
 * Retorna un objeto mysqli_result
 */
$resultado = $conn->query($sql);

/**
 * Contar cuántos productos se encontraron
 * num_rows: propiedad que contiene el número de filas
 */
$total_productos = $resultado->num_rows;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Productos</title>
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
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">🚪 Salir</a>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- ============================================ -->
    <!-- CONTENIDO PRINCIPAL -->
    <!-- ============================================ -->
    
    <div class="container mt-4">
        
        <!-- ============================================ -->
        <!-- ENCABEZADO -->
        <!-- ============================================ -->
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>📋 Inventario de Productos</h2>
                <p class="text-muted">Total: <?= $total_productos ?> producto(s)</p>
            </div>
            <div>
                <!-- Botón para agregar nuevo producto -->
                <a href="crear.php" class="btn btn-success btn-lg">
                    ➕ Nuevo Producto
                </a>
                <!-- Botón para volver al dashboard -->
                <a href="../index.php" class="btn btn-secondary">
                    🏠 Dashboard
                </a>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- BARRA DE BÚSQUEDA Y FILTROS -->
        <!-- ============================================ -->
        
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    
                    <!-- Campo de búsqueda -->
                    <div class="col-md-6">
                        <input 
                            type="text" 
                            name="buscar" 
                            class="form-control" 
                            placeholder="Buscar por nombre..."
                            value="<?= $_GET['buscar'] ?? '' ?>"
                        >
                        <!-- 
                            value="<?= $_GET['buscar'] ?? '' ?>"
                            Mantiene el texto buscado en el input después de buscar
                        -->
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">
                            🔍 Buscar
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            🔄 Limpiar Filtros
                        </a>
                        <a href="index.php?filtro=bajo_stock" class="btn btn-warning">
                            ⚠️ Stock Bajo
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- TABLA DE PRODUCTOS -->
        <!-- ============================================ -->
        
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Lista de Productos</h5>
            </div>
            <div class="card-body p-0">
                
                <!--
                    table: Clase base de Bootstrap para tablas
                    table-striped: Filas alternadas con color
                    table-hover: Resalta fila al pasar el mouse
                    mb-0: Margen inferior 0
                -->
                <table class="table table-striped table-hover mb-0">
                    
                    <!-- ============================================ -->
                    <!-- ENCABEZADOS DE TABLA -->
                    <!-- ============================================ -->
                    
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Valor Total</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    
                    <!-- ============================================ -->
                    <!-- CUERPO DE TABLA (DATOS) -->
                    <!-- ============================================ -->
                    
                    <tbody>
                        <?php
                        /**
                         * RECORRER RESULTADOS
                         * 
                         * while: Bucle que se repite mientras haya filas
                         * fetch_assoc(): Obtiene la siguiente fila como array asociativo
                         * En cada iteración, $row contiene los datos de un producto
                         */
                        while ($row = $resultado->fetch_assoc()):
                            
                            /**
                             * Calcular valor total de este producto
                             * cantidad * precio
                             */
                            $valor_total = $row['cantidad'] * $row['precio'];
                            
                            /**
                             * Determinar clase de color según stock
                             * Si cantidad < 10: fila amarilla (advertencia)
                             */
                            $clase_fila = $row['cantidad'] < 10 ? 'table-warning' : '';
                        ?>
                        
                        <!-- Fila de producto -->
                        <tr class="<?= $clase_fila ?>">
                            
                            <!-- ID -->
                            <td><?= $row['id'] ?></td>
                            
                            <!-- Nombre -->
                            <td>
                                <strong><?= $row['nombre'] ?></strong>
                            </td>
                            
                            <!-- Descripción (limitada a 50 caracteres) -->
                            <td>
                                <?php
                                /**
                                 * substr(): Obtiene parte de un string
                                 * substr(texto, inicio, longitud)
                                 * Mostramos solo los primeros 50 caracteres
                                 */
                                echo substr($row['descripcion'], 0, 50);
                                
                                // Si la descripción es más larga, agregar "..."
                                if (strlen($row['descripcion']) > 50) {
                                    echo '...';
                                }
                                ?>
                            </td>
                            
                            <!-- Cantidad con badge de color -->
                            <td>
                                <?php
                                /**
                                 * Badge con color según stock:
                                 * - Rojo si < 10
                                 * - Verde si >= 10
                                 */
                                $badge_clase = $row['cantidad'] < 10 ? 'bg-danger' : 'bg-success';
                                ?>
                                <span class="badge <?= $badge_clase ?>">
                                    <?= $row['cantidad'] ?> unidades
                                </span>
                            </td>
                            
                            <!-- Precio formateado -->
                            <td>
                                $<?= number_format($row['precio'], 0, ',', '.') ?>
                            </td>
                            
                            <!-- Valor total (cantidad × precio) -->
                            <td>
                                <strong>$<?= number_format($valor_total, 0, ',', '.') ?></strong>
                            </td>
                            
                            <!-- Fecha de registro -->
                            <td>
                                <small class="text-muted">
                                    <?= date('d/m/Y H:i', strtotime($row['fecha_registro'])) ?>
                                    <!--
                                        date(): Formatea una fecha
                                        strtotime(): Convierte fecha de texto a timestamp
                                        Resultado: 12/11/2025 14:30
                                    -->
                                </small>
                            </td>
                            
                            <!-- Botones de acción -->
                            <td>
                                <div class="btn-group" role="group">
                                    
                                    <!-- Botón Ver -->
                                    <a href="ver.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-info btn-sm"
                                       title="Ver detalle">
                                        👁️
                                    </a>
                                    
                                    <!-- Botón Editar -->
                                    <a href="editar.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-warning btn-sm"
                                       title="Editar">
                                        ✏️
                                    </a>
                                    
                                    <!-- Botón Eliminar -->
                                    <a href="eliminar.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       title="Eliminar"
                                       onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                        🗑️
                                    </a>
                                    <!--
                                        onclick="return confirm(...)"
                                        Muestra un cuadro de confirmación
                                        Si el usuario cancela, no sigue el enlace
                                    -->
                                    
                                </div>
                            </td>
                        </tr>
                        
                        <?php endwhile; ?>
                        <!--
                            endwhile: Fin del bucle while
                            Es la sintaxis alternativa de while { }
                            Se usa cuando mezclamos HTML y PHP
                        -->
                        
                        <!-- ============================================ -->
                        <!-- MENSAJE SI NO HAY PRODUCTOS -->
                        <!-- ============================================ -->
                        
                        <?php if ($total_productos == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="alert alert-info mb-0">
                                    ℹ️ No se encontraron productos
                                    <?php if (isset($_GET['buscar'])): ?>
                                        con el término "<?= $_GET['buscar'] ?>"
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    
</body>
</html>

<?php
// Cerrar conexión
$conn->close();
?>

<!-- ============================================ -->
<!-- CONCEPTOS CLAVE EXPLICADOS -->
<!-- ============================================ -->

<!--
    1. CONSULTA DINÁMICA:
       - Empezamos con SELECT * FROM productos
       - Agregamos WHERE si hay filtros
       - Usamos arrays para manejar múltiples condiciones
    
    2. MÉTODO GET:
       - Los filtros se envían por URL
       - Fácil de compartir enlaces filtrados
       - Se obtienen con $_GET['nombre_parametro']
    
    3. BUCLE WHILE:
       - Recorre cada fila del resultado
       - fetch_assoc() obtiene la siguiente fila
       - Cuando no hay más filas, el bucle termina
    
    4. FORMATEO DE DATOS:
       - number_format(): Formatea números
       - date(): Formatea fechas
       - substr(): Corta strings
    
    5. CLASES DINÁMICAS:
       - Cambiamos colores según valores
       - Usamos operador ternario: condicion ? si_true : si_false
    
    6. CONFIRMACIÓN JAVASCRIPT:
       - onclick="return confirm(...)"
       - Previene acciones accidentales
       - No requiere JavaScript adicional
-->
