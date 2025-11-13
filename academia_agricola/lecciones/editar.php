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
    $tipo = $_POST['tipo'];
    $contenido = $_POST['contenido'];
    $duracion = $_POST['duracion'];
    $orden = $_POST['orden'];
    
    $conn->query("UPDATE lecciones SET titulo='$titulo', tipo='$tipo', contenido='$contenido', duracion=$duracion, orden=$orden WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT l.*, m.titulo as modulo FROM lecciones l JOIN modulos m ON l.modulo_id=m.id WHERE l.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Lección</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Lección</h2>
    
    <div class="alert alert-info">Módulo: <strong><?= $row['modulo'] ?></strong></div>
    
    <form method="POST" class="col-md-8">
        <div class="mb-3">
            <label>Título de la Lección *</label>
            <input type="text" name="titulo" class="form-control" value="<?= $row['titulo'] ?>" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo de Contenido *</label>
                <select name="tipo" class="form-control" required>
                    <option value="video" <?= $row['tipo']=='video' ? 'selected' : '' ?>>Video</option>
                    <option value="texto" <?= $row['tipo']=='texto' ? 'selected' : '' ?>>Texto</option>
                    <option value="audio" <?= $row['tipo']=='audio' ? 'selected' : '' ?>>Audio</option>
                    <option value="interactivo" <?= $row['tipo']=='interactivo' ? 'selected' : '' ?>>Interactivo</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Duración (min) *</label>
                <input type="number" name="duracion" class="form-control" value="<?= $row['duracion'] ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label>Orden *</label>
                <input type="number" name="orden" class="form-control" value="<?= $row['orden'] ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Contenido *</label>
            <textarea name="contenido" class="form-control" rows="6" required><?= $row['contenido'] ?></textarea>
        </div>
        <button class="btn btn-success">Actualizar Lección</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
