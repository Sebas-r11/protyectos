<?php
session_start();

// Credenciales simples hardcodeadas
$usuarios = [
    'admin' => ['password' => 'admin123', 'nombre' => 'Administrador', 'rol' => 'admin'],
    'operador' => ['password' => 'oper123', 'nombre' => 'Operador', 'rol' => 'operador']
];

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    if (isset($usuarios[$usuario]) && $usuarios[$usuario]['password'] === $password) {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario_nombre'] = $usuarios[$usuario]['nombre'];
        $_SESSION['usuario_rol'] = $usuarios[$usuario]['rol'];
        header('Location: index.php');
        exit;
    } else {
        $mensaje = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Iniciar Sesión - Maquinaria Agrícola</h2>
    <?php if($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
    
    <div class="alert alert-info col-md-4">
        <b>Usuarios disponibles:</b><br>
        • admin / admin123<br>
        • operador / oper123
    </div>
    
    <form method="POST" class="col-md-4">
        <div class="mb-2">
            <label>Usuario:</label>
            <input type="text" name="usuario" required class="form-control" placeholder="admin o operador">
        </div>
        <div class="mb-2">
            <label>Contraseña:</label>
            <input type="password" name="password" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Ingresar</button>
    </form>
</body>
</html>