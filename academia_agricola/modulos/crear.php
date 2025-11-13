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
    $desc = $_POST['descripcion'];
    $orden = $_POST['orden'];
    
    $conn->query("INSERT INTO modulos (curso_id, titulo, descripcion, orden) VALUES ($curso_id, '$titulo', '$desc', $orden)");
    header("Location: index.php?curso_id=$curso_id");
    exit;
}

$curso_id = $_GET['curso_id'] ?? 0;
$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Módulo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Crear Nuevo Módulo</h2>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Curso *</label>
            <select name="curso_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                <?php while($c = $cursos->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>" <?= $curso_id==$c['id'] ? 'selected' : '' ?>><?= $c['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Título del Módulo *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción *</label>
            <textarea name="descripcion" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Orden *</label>
            <input type="number" name="orden" class="form-control" value="1" required>
        </div>
        <button class="btn btn-success">Guardar Módulo</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
