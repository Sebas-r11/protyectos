<?php
session_start();
$mensaje = '';
// Usuario y contraseña fijos para ejemplo
$usuario_valido = 'admin';
$contrasena_valida = '1234';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    if ($usuario === $usuario_valido && $contrasena === $contrasena_valida) {
        $_SESSION['usuario'] = $usuario;
        header('Location: index.php');
        exit;
    } else {
        $mensaje = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Meteorológico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">☁️ Iniciar Sesión - Sistema Meteorológico</h2>
    <?php if($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
    
    <div class="alert alert-info col-md-4">
        <b>Usuario:</b> admin<br>
        <b>Contraseña:</b> 1234
    </div>
    
    <form method="POST" class="col-md-4">
        <div class="mb-2">
            <label>Usuario:</label>
            <input type="text" name="usuario" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Contraseña:</label>
            <input type="password" name="contrasena" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Ingresar</button>
    </form>
</body>
</html>
