<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $titulo = $_POST['titulo'];
    $mensaje = $_POST['mensaje'];
    
    if ($usuario_id == 'todos') {
        // Enviar a todos
        $usuarios = $conn->query("SELECT id FROM usuarios");
        while($u = $usuarios->fetch_assoc()) {
            $conn->query("INSERT INTO notificaciones (usuario_id, titulo, mensaje) VALUES (".$u['id'].", '$titulo', '$mensaje')");
        }
    } else {
        $conn->query("INSERT INTO notificaciones (usuario_id, titulo, mensaje) VALUES ($usuario_id, '$titulo', '$mensaje')");
    }
    
    header("Location: index.php");
    exit;
}

$usuarios = $conn->query("SELECT id, nombre FROM usuarios ORDER BY nombre");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nueva Notificación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Enviar Nueva Notificación</h2>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Destinatario *</label>
            <select name="usuario_id" class="form-control" required>
                <option value="todos">📢 Todos los usuarios</option>
                <option value="">─────────────</option>
                <?php while($u = $usuarios->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Título *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mensaje *</label>
            <textarea name="mensaje" class="form-control" rows="4" required></textarea>
        </div>
        <button class="btn btn-success">Enviar Notificación</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
