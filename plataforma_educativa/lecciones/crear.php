<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modulo_id = $_POST['modulo_id'] ?? '';
    $tipo_contenido = $_POST['tipo_contenido'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $contenido = $_POST['contenido'] ?? '';
    $duracion = $_POST['duracion'] ?? 0;
    $orden = $_POST['orden'] ?? 1;
    $stmt = $conn->prepare("INSERT INTO lecciones (modulo_id, tipo_contenido, titulo, contenido, duracion, orden) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssii", $modulo_id, $tipo_contenido, $titulo, $contenido, $duracion, $orden);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Lección</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Crear Lección</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Módulo ID:</label><input type="number" name="modulo_id" required class="form-control"></div>
    <div class="mb-2"><label>Tipo de contenido:</label><input type="text" name="tipo_contenido" required class="form-control"></div>
    <div class="mb-2"><label>Título:</label><input type="text" name="titulo" required class="form-control"></div>
    <div class="mb-2"><label>Contenido:</label><textarea name="contenido" required class="form-control"></textarea></div>
    <div class="mb-2"><label>Duración (min):</label><input type="number" name="duracion" required class="form-control"></div>
    <div class="mb-2"><label>Orden:</label><input type="number" name="orden" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
