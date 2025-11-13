<?php
/**
 * ============================================
 * EDITAR PRODUCTO (UPDATE - CRUD)
 * ============================================
 * 
 * PROPÓSITO:
 * Modificar los datos de un producto existente.
 * 
 * FLUJO:
 * 1. Recibir ID por URL
 * 2. Cargar datos actuales del producto (GET)
 * 3. Mostrar formulario pre-llenado con los datos
 * 4. Recibir datos modificados (POST)
 * 5. Actualizar en base de datos
 * 6. Redirigir a la lista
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

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// ============================================
// PROCESAR ACTUALIZACIÓN (POST)
// ============================================

/**
 * Este bloque se ejecuta cuando el usuario envía el formulario
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir nuevos datos del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    
    /**
     * UPDATE: Actualiza campos de una fila existente
     * Sintaxis: UPDATE tabla SET campo1=valor1, campo2=valor2 WHERE condicion
     * 
     * MUY IMPORTANTE: El WHERE es crucial
     * Sin WHERE, se actualizarían TODOS los productos
     */
    $sql = "UPDATE productos 
            SET nombre='$nombre', 
                descripcion='$descripcion', 
                cantidad=$cantidad, 
                precio=$precio 
            WHERE id=$id";
    
    // Ejecutar actualización
    if ($conn->query($sql)) {
        // Éxito: redirigir a la lista
        header('Location: index.php');
        exit;
    } else {
        // Error: mostrar mensaje
        $error = "Error al actualizar: " . $conn->error;
    }
}

// ============================================
// CARGAR DATOS ACTUALES (GET)
// ============================================

/**
 * Este bloque se ejecuta cuando se carga la página por primera vez
 * Obtiene los datos actuales para mostrarlos en el formulario
 */
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conn->query($sql);

if ($resultado->num_rows == 0) {
    // Producto no existe, redirigir
    header('Location: index.php');
    exit;
}

// Obtener datos del producto
$producto = $resultado->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar: <?= $producto['nombre'] ?></title>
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
        <!-- ENCABEZADO -->
        <!-- ============================================ -->
        
        <div class="row mb-4">
            <div class="col">
                <h2>✏️ Editar Producto</h2>
                <p class="text-muted">ID: <?= $producto['id'] ?> | Modifica los datos que necesites</p>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- MOSTRAR ERROR SI EXISTE -->
        <!-- ============================================ -->
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            ❌ <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- ============================================ -->
        <!-- FORMULARIO DE EDICIÓN -->
        <!-- ============================================ -->
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0">Datos del Producto</h5>
                    </div>
                    <div class="card-body">
                        
                        <form method="POST" action="">
                            
                            <!-- ============================================ -->
                            <!-- CAMPO: NOMBRE -->
                            <!-- ============================================ -->
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    Nombre del Producto *
                                </label>
                                <!--
                                    value="<?= $producto['nombre'] ?>"
                                    PRE-LLENA el input con el valor actual
                                    El usuario puede modificarlo
                                -->
                                <input 
                                    type="text" 
                                    name="nombre" 
                                    id="nombre"
                                    class="form-control" 
                                    value="<?= $producto['nombre'] ?>"
                                    required
                                    maxlength="100"
                                    autofocus
                                >
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- CAMPO: DESCRIPCIÓN -->
                            <!-- ============================================ -->
                            
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">
                                    Descripción *
                                </label>
                                <!--
                                    Para textarea, el valor va entre las etiquetas
                                    <textarea><?= valor ?></textarea>
                                -->
                                <textarea 
                                    name="descripcion" 
                                    id="descripcion"
                                    class="form-control" 
                                    rows="4"
                                    required
                                ><?= $producto['descripcion'] ?></textarea>
                                <!-- Sin espacios antes/después del valor para evitar espacios extra -->
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- CAMPOS NUMÉRICOS -->
                            <!-- ============================================ -->
                            
                            <div class="row">
                                
                                <!-- Cantidad -->
                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label">
                                        Cantidad en Stock *
                                    </label>
                                    <input 
                                        type="number" 
                                        name="cantidad" 
                                        id="cantidad"
                                        class="form-control" 
                                        value="<?= $producto['cantidad'] ?>"
                                        required
                                        min="0"
                                        step="1"
                                    >
                                    <small class="text-muted">
                                        Actual: <strong><?= $producto['cantidad'] ?></strong> unidades
                                    </small>
                                </div>
                                
                                <!-- Precio -->
                                <div class="col-md-6 mb-3">
                                    <label for="precio" class="form-label">
                                        Precio Unitario *
                                    </label>
                                    <input 
                                        type="number" 
                                        name="precio" 
                                        id="precio"
                                        class="form-control" 
                                        value="<?= $producto['precio'] ?>"
                                        required
                                        min="0"
                                        step="0.01"
                                    >
                                    <small class="text-muted">
                                        Actual: <strong>$<?= number_format($producto['precio'], 2) ?></strong>
                                    </small>
                                </div>
                                
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- INFORMACIÓN ADICIONAL -->
                            <!-- ============================================ -->
                            
                            <div class="alert alert-info">
                                <strong>ℹ️ Información:</strong><br>
                                Producto registrado el: <strong><?= date('d/m/Y H:i', strtotime($producto['fecha_registro'])) ?></strong><br>
                                Valor actual en inventario: <strong>$<?= number_format($producto['cantidad'] * $producto['precio'], 2) ?></strong>
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- BOTONES DE ACCIÓN -->
                            <!-- ============================================ -->
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                
                                <div>
                                    <!-- Botón Ver -->
                                    <a href="ver.php?id=<?= $producto['id'] ?>" class="btn btn-info">
                                        👁️ Ver Detalle
                                    </a>
                                    
                                    <!-- Botón Cancelar -->
                                    <a href="index.php" class="btn btn-secondary">
                                        ❌ Cancelar
                                    </a>
                                </div>
                                
                                <!-- Botón Actualizar -->
                                <button type="submit" class="btn btn-warning btn-lg">
                                    💾 Guardar Cambios
                                </button>
                                
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- ============================================ -->
            <!-- PANEL DE VISTA PREVIA -->
            <!-- ============================================ -->
            
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">👀 Datos Actuales</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>ID:</strong> <?= $producto['id'] ?></p>
                        <p><strong>Nombre:</strong><br><?= $producto['nombre'] ?></p>
                        <p><strong>Cantidad:</strong> <?= $producto['cantidad'] ?></p>
                        <p><strong>Precio:</strong> $<?= number_format($producto['precio'], 2) ?></p>
                        <p><strong>Valor Total:</strong><br>
                           $<?= number_format($producto['cantidad'] * $producto['precio'], 2) ?></p>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header bg-warning">
                        <h6 class="mb-0">⚠️ Importante</h6>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0 small">
                            <li>Los cambios se guardarán inmediatamente</li>
                            <li>No podrás deshacer los cambios</li>
                            <li>La fecha de registro no cambia</li>
                            <li>El ID del producto no se modifica</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>

<?php
$conn->close();
?>

<!-- ============================================ -->
<!-- EXPLICACIÓN DEL FLUJO DE EDICIÓN -->
<!-- ============================================ -->

<!--
    FLUJO COMPLETO:
    
    1. Usuario hace clic en "Editar" desde index.php o ver.php
       URL: editar.php?id=5
    
    2. Primera carga (GET):
       - PHP recibe id=5 desde $_GET
       - Consulta el producto con ese ID
       - Muestra formulario con datos actuales
       - Los inputs tienen value="datos_actuales"
    
    3. Usuario modifica algunos campos:
       - Nombre: "Laptop HP" → "Laptop HP Pavilion 15"
       - Cantidad: 25 → 30
       - Deja precio igual
    
    4. Usuario hace clic en "Guardar Cambios"
       - Formulario se envía (POST) a la misma página
       - $_POST contiene los nuevos valores
    
    5. PHP procesa el POST:
       - Entra al if ($_SERVER['REQUEST_METHOD'] == 'POST')
       - Obtiene nuevos valores de $_POST
       - Ejecuta UPDATE con WHERE id=5
       - Solo actualiza ese producto específico
    
    6. Redirige a index.php:
       - Usuario ve la lista actualizada
       - Los cambios están reflejados
    
    DIFERENCIAS CON CREAR:
    
    CREAR (crear.php):
    - Formulario vacío
    - INSERT INTO
    - Crea nuevo registro
    - Genera nuevo ID
    
    EDITAR (editar.php):
    - Formulario pre-llenado
    - UPDATE ... WHERE id=X
    - Modifica registro existente
    - Mantiene el mismo ID
    
    IMPORTANTE - WHERE:
    
    ✅ CORRECTO:
    UPDATE productos SET nombre='X' WHERE id=5
    → Solo actualiza el producto con id=5
    
    ❌ PELIGROSO:
    UPDATE productos SET nombre='X'
    → Actualiza TODOS los productos (desastre!)
    
    SIEMPRE usar WHERE en UPDATE y DELETE
-->
