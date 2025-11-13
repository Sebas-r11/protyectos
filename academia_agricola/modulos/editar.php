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
    $desc = $_POST['descripcion'];
    $orden = $_POST['orden'];
    
    $conn->query("UPDATE modulos SET titulo='$titulo', descripcion='$desc', orden=$orden WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT m.*, c.titulo as curso FROM modulos m JOIN cursos c ON m.curso_id=c.id WHERE m.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Módulo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Módulo</h2>
    
    <div class="alert alert-info">Curso: <strong><?= $row['curso'] ?></strong></div>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Título del Módulo *</label>
            <input type="text" name="titulo" class="form-control" value="<?= $row['titulo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Descripción *</label>
            <textarea name="descripcion" class="form-control" rows="3" required><?= $row['descripcion'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Orden *</label>
            <input type="number" name="orden" class="form-control" value="<?= $row['orden'] ?>" required>
        </div>
        <button class="btn btn-success">Actualizar Módulo</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
