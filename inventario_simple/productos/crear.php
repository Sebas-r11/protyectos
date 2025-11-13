<?php
/**
 * ============================================
 * CREAR PRODUCTO (CREATE - CRUD)
 * ============================================
 * 
 * PROPÓSITO:
 * Agregar un nuevo producto al inventario.
 * 
 * FLUJO:
 * 1. Mostrar formulario vacío (método GET)
 * 2. Recibir datos del formulario (método POST)
 * 3. Insertar en base de datos
 * 4. Redirigir a la lista de productos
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
// PROCESAR FORMULARIO
// ============================================

/**
 * Verificar si el formulario fue enviado
 * $_SERVER['REQUEST_METHOD'] contiene el método HTTP
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ============================================
    // RECIBIR DATOS DEL FORMULARIO
    // ============================================
    
    /**
     * $_POST es un array con los datos enviados
     * La clave coincide con el atributo 'name' del input
     */
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    
    // ============================================
    // PREPARAR CONSULTA SQL
    // ============================================
    
    /**
     * INSERT INTO: Inserta una nueva fila en la tabla
     * Sintaxis: INSERT INTO tabla (campo1, campo2, ...) VALUES (valor1, valor2, ...)
     * 
     * Nota: No incluimos 'id' porque es AUTO_INCREMENT
     * Nota: No incluimos 'fecha_registro' porque tiene DEFAULT CURRENT_TIMESTAMP
     */
    $sql = "INSERT INTO productos (nombre, descripcion, cantidad, precio) 
            VALUES ('$nombre', '$descripcion', $cantidad, $precio)";
    
    /**
     * IMPORTANTE - SEGURIDAD:
     * En un sistema real deberías usar prepared statements para prevenir SQL Injection:
     * 
     * $stmt = $conn->prepare("INSERT INTO productos (nombre, ...) VALUES (?, ?, ?, ?)");
     * $stmt->bind_param("ssid", $nombre, $descripcion, $cantidad, $precio);
     * $stmt->execute();
     * 
     * Para este ejemplo simple usamos consulta directa.
     */
    
    // ============================================
    // EJECUTAR INSERCIÓN
    // ============================================
    
    if ($conn->query($sql)) {
        /**
         * Si la inserción fue exitosa:
         * - Redirigir a la lista de productos
         * - El usuario verá el nuevo producto en la tabla
         */
        header('Location: index.php');
        exit;
    } else {
        /**
         * Si hubo un error:
         * - Mostrar mensaje de error
         * - No redirigir (el usuario ve qué falló)
         */
        $error = "Error al crear producto: " . $conn->error;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto - Inventario</title>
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
                <h2>➕ Agregar Nuevo Producto</h2>
                <p class="text-muted">Completa los datos del producto a agregar</p>
            </div>
        </div>
        
        <!-- ============================================ -->
        <!-- MOSTRAR ERROR SI EXISTE -->
        <!-- ============================================ -->
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ❌ <?= $error ?>
            <!-- Botón para cerrar la alerta -->
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- ============================================ -->
        <!-- FORMULARIO DE CREACIÓN -->
        <!-- ============================================ -->
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Datos del Producto</h5>
                    </div>
                    <div class="card-body">
                        
                        <!--
                            method="POST": Envía datos de forma no visible
                            action="": Se envía a la misma página (crear.php)
                        -->
                        <form method="POST" action="">
                            
                            <!-- ============================================ -->
                            <!-- CAMPO: NOMBRE -->
                            <!-- ============================================ -->
                            
                            <div class="mb-3">
                                <label for="nombre" class="form-label">
                                    Nombre del Producto *
                                </label>
                                <!--
                                    name="nombre": Identificador para $_POST['nombre']
                                    required: Campo obligatorio (validación HTML5)
                                    maxlength: Máximo de caracteres permitidos
                                -->
                                <input 
                                    type="text" 
                                    name="nombre" 
                                    id="nombre"
                                    class="form-control" 
                                    placeholder="Ej: Laptop HP Pavilion"
                                    required
                                    maxlength="100"
                                    autofocus
                                >
                                <small class="text-muted">Máximo 100 caracteres</small>
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- CAMPO: DESCRIPCIÓN -->
                            <!-- ============================================ -->
                            
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">
                                    Descripción *
                                </label>
                                <!--
                                    textarea: Campo de texto multilínea
                                    rows: Número de líneas visibles
                                -->
                                <textarea 
                                    name="descripcion" 
                                    id="descripcion"
                                    class="form-control" 
                                    rows="4"
                                    placeholder="Descripción detallada del producto"
                                    required
                                ></textarea>
                                <small class="text-muted">Describe las características del producto</small>
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- CAMPOS EN DOS COLUMNAS -->
                            <!-- ============================================ -->
                            
                            <div class="row">
                                
                                <!-- CAMPO: CANTIDAD -->
                                <div class="col-md-6 mb-3">
                                    <label for="cantidad" class="form-label">
                                        Cantidad en Stock *
                                    </label>
                                    <!--
                                        type="number": Solo permite números
                                        min="0": No permite negativos
                                        step="1": Solo números enteros
                                    -->
                                    <input 
                                        type="number" 
                                        name="cantidad" 
                                        id="cantidad"
                                        class="form-control" 
                                        placeholder="0"
                                        required
                                        min="0"
                                        step="1"
                                        value="0"
                                    >
                                    <small class="text-muted">Unidades disponibles</small>
                                </div>
                                
                                <!-- CAMPO: PRECIO -->
                                <div class="col-md-6 mb-3">
                                    <label for="precio" class="form-label">
                                        Precio Unitario *
                                    </label>
                                    <!--
                                        step="0.01": Permite decimales (para centavos)
                                        min="0": No permite precios negativos
                                    -->
                                    <input 
                                        type="number" 
                                        name="precio" 
                                        id="precio"
                                        class="form-control" 
                                        placeholder="0.00"
                                        required
                                        min="0"
                                        step="0.01"
                                        value="0"
                                    >
                                    <small class="text-muted">Precio en COP</small>
                                </div>
                                
                            </div>
                            
                            <!-- ============================================ -->
                            <!-- BOTONES DE ACCIÓN -->
                            <!-- ============================================ -->
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                
                                <!-- Botón Cancelar -->
                                <a href="index.php" class="btn btn-secondary">
                                    ❌ Cancelar
                                </a>
                                
                                <!-- Botón Guardar -->
                                <button type="submit" class="btn btn-success btn-lg">
                                    💾 Guardar Producto
                                </button>
                                <!--
                                    type="submit": Envía el formulario
                                    Al hacer clic, se ejecuta la parte PHP del inicio
                                -->
                                
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- ============================================ -->
            <!-- PANEL DE AYUDA -->
            <!-- ============================================ -->
            
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-header">
                        <h5 class="mb-0">💡 Instrucciones</h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Todos los campos son obligatorios</li>
                            <li>El nombre debe ser descriptivo</li>
                            <li>La cantidad debe ser un número entero</li>
                            <li>El precio puede tener decimales</li>
                            <li>Al guardar, serás redirigido al inventario</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">📋 Ejemplo</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Nombre:</strong><br>Mouse Logitech M280</p>
                        <p><strong>Descripción:</strong><br>Mouse inalámbrico con batería de 18 meses</p>
                        <p><strong>Cantidad:</strong> 50</p>
                        <p class="mb-0"><strong>Precio:</strong> 45000</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- Bootstrap JS (para la funcionalidad de cerrar alertas) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>

<?php
$conn->close();
?>

<!-- ============================================ -->
<!-- EXPLICACIÓN DEL FLUJO -->
<!-- ============================================ -->

<!--
    FLUJO COMPLETO:
    
    1. Usuario hace clic en "Nuevo Producto" desde index.php
    
    2. Se carga crear.php (método GET)
       - No entra al if ($_SERVER['REQUEST_METHOD'] == 'POST')
       - Solo muestra el formulario vacío
    
    3. Usuario llena el formulario:
       - Nombre: "Laptop HP"
       - Descripción: "Laptop para oficina"
       - Cantidad: 25
       - Precio: 2800000
    
    4. Usuario hace clic en "Guardar Producto"
       - El navegador envía los datos (POST) a crear.php
    
    5. PHP procesa el formulario:
       - Entra al if ($_SERVER['REQUEST_METHOD'] == 'POST')
       - Obtiene valores con $_POST['nombre'], etc.
       - Crea consulta SQL INSERT
       - Ejecuta la inserción
    
    6. Si es exitoso:
       - Redirige a index.php
       - El nuevo producto aparece en la tabla
    
    7. Si hay error:
       - Muestra mensaje de error
       - El usuario puede corregir y reintentar
    
    VALIDACIONES:
    
    1. HTML5 (navegador):
       - required: Campo obligatorio
       - type="number": Solo números
       - min="0": No negativos
       - maxlength: Límite de caracteres
    
    2. PHP (servidor):
       - Verificación de sesión
       - Manejo de errores SQL
    
    En producción también deberías:
    - Validar longitud de strings
    - Sanitizar entradas (evitar XSS)
    - Usar prepared statements (evitar SQL Injection)
    - Validar tipos de datos
    - Mostrar mensajes más amigables
-->
