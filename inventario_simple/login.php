<?php
/**
 * ============================================
 * PÁGINA DE INICIO DE SESIÓN
 * ============================================
 * 
 * PROPÓSITO:
 * Autenticar usuarios antes de permitir acceso al sistema.
 * 
 * FLUJO:
 * 1. Mostrar formulario de login
 * 2. Recibir usuario y contraseña
 * 3. Validar credenciales (hardcoded para simplicidad)
 * 4. Si es correcto: crear sesión y redirigir a index.php
 * 5. Si es incorrecto: mostrar mensaje de error
 */

// ============================================
// INICIAR SESIÓN PHP
// ============================================

/**
 * session_start() SIEMPRE debe ir al inicio del archivo
 * Antes de cualquier salida HTML
 * 
 * ¿Qué hace?
 * - Crea un archivo temporal en el servidor
 * - Genera un ID único para el usuario
 * - Permite guardar datos que persistan entre páginas
 */
session_start();

// ============================================
// PROCESAR FORMULARIO DE LOGIN
// ============================================

// Variable para almacenar mensajes de error
$error = "";

/**
 * Verificar si el formulario fue enviado
 * $_SERVER['REQUEST_METHOD'] contiene el método HTTP usado (GET o POST)
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ============================================
    // RECIBIR DATOS DEL FORMULARIO
    // ============================================
    
    /**
     * $_POST es un array que contiene los datos enviados por el formulario
     * La clave corresponde al atributo "name" del input
     */
    $usuario_ingresado = $_POST['usuario'];     // Del input name="usuario"
    $password_ingresado = $_POST['password'];   // Del input name="password"
    
    // ============================================
    // CREDENCIALES VÁLIDAS (HARDCODED)
    // ============================================
    
    /**
     * En un sistema real, esto se consultaría en la base de datos
     * Para simplicidad, usamos valores fijos
     */
    $usuario_valido = "admin";
    $password_valido = "1234";
    
    // ============================================
    // VALIDAR CREDENCIALES
    // ============================================
    
    /**
     * Comparar los valores ingresados con los valores válidos
     * && significa "Y" (ambas condiciones deben cumplirse)
     */
    if ($usuario_ingresado == $usuario_valido && $password_ingresado == $password_valido) {
        
        // ============================================
        // LOGIN EXITOSO
        // ============================================
        
        /**
         * Guardar datos en la sesión
         * $_SESSION es un array que persiste entre páginas
         * Podemos guardar cualquier información que necesitemos
         */
        $_SESSION['usuario'] = $usuario_ingresado;
        $_SESSION['hora_login'] = date('Y-m-d H:i:s');
        
        /**
         * Redirigir al dashboard
         * header('Location: ...') redirige a otra página
         * exit detiene la ejecución del script
         */
        header('Location: index.php');
        exit;
        
    } else {
        
        // ============================================
        // LOGIN FALLIDO
        // ============================================
        
        // Guardar mensaje de error para mostrarlo en el formulario
        $error = "Usuario o contraseña incorrectos";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Inventario</title>
    
    <!-- Bootstrap CSS desde CDN (Content Delivery Network) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Estilos personalizados para centrar el formulario */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    
    <!-- ============================================ -->
    <!-- CONTENEDOR PRINCIPAL -->
    <!-- ============================================ -->
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <!-- ============================================ -->
                <!-- TARJETA DE LOGIN -->
                <!-- ============================================ -->
                
                <div class="card login-card">
                    <div class="card-header bg-primary text-white text-center">
                        <h3>📦 Sistema de Inventario</h3>
                        <p class="mb-0">Iniciar Sesión</p>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        <!-- ============================================ -->
                        <!-- MOSTRAR ERROR SI EXISTE -->
                        <!-- ============================================ -->
                        
                        <?php if ($error != ""): ?>
                        <!-- 
                            Solo se muestra si la variable $error tiene contenido
                            <?php if (...): ?> es la sintaxis alternativa de if en HTML
                        -->
                        <div class="alert alert-danger" role="alert">
                            ❌ <?= $error ?>
                            <!-- <?= ... ?> es lo mismo que <?php echo ... ?> -->
                        </div>
                        <?php endif; ?>
                        
                        <!-- ============================================ -->
                        <!-- FORMULARIO DE LOGIN -->
                        <!-- ============================================ -->
                        
                        <!--
                            method="POST": Los datos se envían de forma no visible
                            action="": Se envía a la misma página
                        -->
                        <form method="POST" action="">
                            
                            <!-- Campo Usuario -->
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Usuario</label>
                                <!--
                                    name="usuario": Identificador para $_POST['usuario']
                                    required: Validación HTML5, campo obligatorio
                                    autofocus: Cursor automático en este campo
                                -->
                                <input 
                                    type="text" 
                                    name="usuario" 
                                    id="usuario"
                                    class="form-control" 
                                    placeholder="Ingrese su usuario"
                                    required
                                    autofocus
                                >
                            </div>
                            
                            <!-- Campo Contraseña -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <!--
                                    type="password": Oculta los caracteres con puntos
                                -->
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    class="form-control" 
                                    placeholder="Ingrese su contraseña"
                                    required
                                >
                            </div>
                            
                            <!-- Botón de Envío -->
                            <div class="d-grid">
                                <!--
                                    type="submit": Envía el formulario
                                    btn btn-primary: Clases de Bootstrap para estilo
                                    d-grid: Hace que el botón ocupe todo el ancho
                                -->
                                <button type="submit" class="btn btn-primary btn-lg">
                                    🔐 Iniciar Sesión
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- ============================================ -->
                    <!-- PIE DE TARJETA CON INFORMACIÓN -->
                    <!-- ============================================ -->
                    
                    <div class="card-footer text-center bg-light">
                        <small class="text-muted">
                            <strong>Credenciales de prueba:</strong><br>
                            Usuario: <code>admin</code> | Contraseña: <code>1234</code>
                        </small>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    
</body>
</html>

<!-- ============================================ -->
<!-- NOTAS IMPORTANTES -->
<!-- ============================================ -->

<!--
    FLUJO COMPLETO:
    
    1. Usuario abre login.php
    2. Ve el formulario
    3. Ingresa usuario y contraseña
    4. Click en "Iniciar Sesión"
    5. El navegador envía los datos (POST) a la misma página
    6. PHP procesa: if ($_SERVER['REQUEST_METHOD'] == 'POST')
    7. Compara credenciales
    8. Si correcto: guarda en sesión y redirige
    9. Si incorrecto: muestra mensaje de error
    
    SEGURIDAD (Limitaciones en este ejemplo simple):
    
    - Las credenciales están hardcoded (en código)
    - No hay encriptación de contraseña
    - No hay protección contra fuerza bruta
    - No hay validación contra inyección SQL (no aplica aquí)
    
    En producción se debería:
    - Consultar usuarios en base de datos
    - Usar password_hash() y password_verify()
    - Implementar límite de intentos
    - Usar HTTPS
    - Validar y sanitizar entradas
-->
