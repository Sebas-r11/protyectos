<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $duracion = $_POST['duracion'] ?? 0;
    $stmt = $conn->prepare("INSERT INTO cursos (nombre, descripcion, duracion) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombre, $descripcion, $duracion);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Curso</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Crear Curso</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Nombre:</label><input type="text" name="nombre" required class="form-control"></div>
    <div class="mb-2"><label>Descripción:</label><textarea name="descripcion" required class="form-control"></textarea></div>
    <div class="mb-2"><label>Duración (horas):</label><input type="number" name="duracion" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
