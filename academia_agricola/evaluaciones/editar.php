<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $tiempo = $_POST['tiempo_limite'];
    $intentos = $_POST['intentos_max'];
    $nota = $_POST['nota_minima'];
    
    $conn->query("UPDATE evaluaciones SET titulo='$titulo', tiempo_limite=$tiempo, intentos_max=$intentos, nota_minima=$nota WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT e.*, c.titulo as curso FROM evaluaciones e JOIN cursos c ON e.curso_id=c.id WHERE e.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Evaluación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Evaluación</h2>
    
    <div class="alert alert-info">Curso: <strong><?= $row['curso'] ?></strong></div>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Título de la Evaluación *</label>
            <input type="text" name="titulo" class="form-control" value="<?= $row['titulo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Tiempo Límite (minutos) *</label>
            <input type="number" name="tiempo_limite" class="form-control" value="<?= $row['tiempo_limite'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Intentos Máximos *</label>
            <input type="number" name="intentos_max" class="form-control" value="<?= $row['intentos_max'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Nota Mínima (%) *</label>
            <input type="number" name="nota_minima" class="form-control" value="<?= $row['nota_minima'] ?>" min="0" max="100" required>
        </div>
        <button class="btn btn-success">Actualizar Evaluación</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
