<?php
session_start();

// Credenciales hardcodeadas
$usuarios = [
    'admin' => ['password' => 'admin123', 'nombre' => 'Administrador', 'tipo' => 'admin'],
    'agricultor' => ['password' => 'agri123', 'nombre' => 'Agricultor Demo', 'tipo' => 'agricultor'],
    'cliente' => ['password' => 'cli123', 'nombre' => 'Cliente Demo', 'tipo' => 'cliente']
];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    
    if(isset($usuarios[$usuario]) && $usuarios[$usuario]['password'] === $password) {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario'] = $usuarios[$usuario]['nombre'];
        $_SESSION['tipo'] = $usuarios[$usuario]['tipo'];
        header('Location: index.php');
        exit;
    }
    $error = "Credenciales incorrectas";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Ecommerce Orgánico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <h2>🌱 Ecommerce Orgánico</h2>
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                <b>Usuarios:</b><br>
                • admin / admin123<br>
                • agricultor / agri123<br>
                • cliente / cli123
            </div>
            
            <form method="POST">
                <input type="text" name="usuario" class="form-control mb-2" placeholder="Usuario" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Contraseña" required>
                <button class="btn btn-success w-100">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
