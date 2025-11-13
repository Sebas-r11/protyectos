<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modulo_id = $_POST['modulo_id'];
    $titulo = $_POST['titulo'];
    $tipo = $_POST['tipo'];
    $contenido = $_POST['contenido'];
    $duracion = $_POST['duracion'];
    $orden = $_POST['orden'];
    
    $conn->query("INSERT INTO lecciones (modulo_id, titulo, tipo, contenido, duracion, orden) VALUES ($modulo_id, '$titulo', '$tipo', '$contenido', $duracion, $orden)");
    header("Location: index.php?modulo_id=$modulo_id");
    exit;
}

$modulo_id = $_GET['modulo_id'] ?? 0;
$modulos = $conn->query("SELECT m.id, m.titulo, c.titulo as curso FROM modulos m JOIN cursos c ON m.curso_id=c.id ORDER BY c.titulo, m.orden");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nueva Lección</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Crear Nueva Lección</h2>
    
    <form method="POST" class="col-md-8">
        <div class="mb-3">
            <label>Módulo *</label>
            <select name="modulo_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                <?php while($m = $modulos->fetch_assoc()): ?>
                <option value="<?= $m['id'] ?>" <?= $modulo_id==$m['id'] ? 'selected' : '' ?>><?= $m['curso'] ?> - <?= $m['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Título de la Lección *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo de Contenido *</label>
                <select name="tipo" class="form-control" required>
                    <option value="video">Video</option>
                    <option value="texto">Texto</option>
                    <option value="audio">Audio</option>
                    <option value="interactivo">Interactivo</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Duración (min) *</label>
                <input type="number" name="duracion" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label>Orden *</label>
                <input type="number" name="orden" class="form-control" value="1" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Contenido *</label>
            <textarea name="contenido" class="form-control" rows="6" placeholder="Para videos: URL de YouTube, Vimeo, etc. | Para texto: Contenido de la lección | Para audio: URL del archivo" required></textarea>
        </div>
        <button class="btn btn-success">Guardar Lección</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
