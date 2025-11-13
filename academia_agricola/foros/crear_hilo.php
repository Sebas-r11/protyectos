<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $curso_id = $_POST['curso_id'];
    $titulo = $_POST['titulo'];
    $mensaje = $_POST['mensaje'];
    
    // Usar el usuario actual de la sesión
    $usuario_id = 1; // Simulación simple
    
    $conn->query("INSERT INTO foros (curso_id, usuario_id, titulo, mensaje) VALUES ($curso_id, $usuario_id, '$titulo', '$mensaje')");
    header("Location: index.php");
    exit;
}

$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Hilo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Crear Nuevo Hilo de Discusión</h2>
    
    <form method="POST" class="col-md-8">
        <div class="mb-3">
            <label>Curso *</label>
            <select name="curso_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                <?php while($c = $cursos->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= $c['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Título del Tema *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mensaje *</label>
            <textarea name="mensaje" class="form-control" rows="6" required></textarea>
        </div>
        <button class="btn btn-success">Publicar Hilo</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
