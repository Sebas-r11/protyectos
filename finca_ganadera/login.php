<?php
session_start();

// Credenciales hardcodeadas
$usuarios = [
    'admin' => ['password' => 'admin123', 'nombre' => 'Administrador', 'tipo' => 'admin'],
    'ganadero' => ['password' => 'ganadero123', 'nombre' => 'Juan Ganadero', 'tipo' => 'ganadero'],
    'veterinario' => ['password' => 'vet123', 'nombre' => 'Dr. Veterinario', 'tipo' => 'veterinario']
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    
    if(isset($usuarios[$usuario]) && $usuarios[$usuario]['password'] === $password) {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario_nombre'] = $usuarios[$usuario]['nombre'];
        $_SESSION['usuario_tipo'] = $usuarios[$usuario]['tipo'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Finca Ganadera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white text-center">
                        <h4>🐄 Finca Ganadera</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <div class="alert alert-info">
                            <b>Usuarios:</b><br>
                            • admin / admin123<br>
                            • ganadero / ganadero123<br>
                            • veterinario / vet123
                        </div>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Usuario</label>
                                <input type="text" name="usuario" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button class="btn btn-success w-100">Ingresar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
