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
    $tiempo = $_POST['tiempo_limite'];
    $intentos = $_POST['intentos_max'];
    $nota = $_POST['nota_minima'];
    
    $conn->query("INSERT INTO evaluaciones (curso_id, titulo, tiempo_limite, intentos_max, nota_minima) VALUES ($curso_id, '$titulo', $tiempo, $intentos, $nota)");
    header("Location: index.php");
    exit;
}

$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nueva Evaluación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Crear Nueva Evaluación</h2>
    
    <form method="POST" class="col-md-6">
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
            <label>Título de la Evaluación *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tiempo Límite (minutos) *</label>
            <input type="number" name="tiempo_limite" class="form-control" value="60" required>
        </div>
        <div class="mb-3">
            <label>Intentos Máximos *</label>
            <input type="number" name="intentos_max" class="form-control" value="3" required>
        </div>
        <div class="mb-3">
            <label>Nota Mínima (%) *</label>
            <input type="number" name="nota_minima" class="form-control" value="70" min="0" max="100" required>
        </div>
        <button class="btn btn-success">Guardar Evaluación</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
