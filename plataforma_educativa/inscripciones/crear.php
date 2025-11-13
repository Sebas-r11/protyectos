<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'] ?? '';
    $curso_id = $_POST['curso_id'] ?? '';
    $fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
    $fecha_fin = $_POST['fecha_fin'] ?? date('Y-m-d');
    $progreso = $_POST['progreso'] ?? 0;
    $certificado = $_POST['certificado'] ?? '';
    $stmt = $conn->prepare("INSERT INTO inscripciones (usuario_id, curso_id, fecha_inicio, fecha_fin, progreso, certificado) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissds", $usuario_id, $curso_id, $fecha_inicio, $fecha_fin, $progreso, $certificado);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Inscripción</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Crear Inscripción</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Usuario ID:</label><input type="number" name="usuario_id" required class="form-control"></div>
    <div class="mb-2"><label>Curso ID:</label><input type="number" name="curso_id" required class="form-control"></div>
    <div class="mb-2"><label>Fecha inicio:</label><input type="date" name="fecha_inicio" required class="form-control"></div>
    <div class="mb-2"><label>Fecha fin:</label><input type="date" name="fecha_fin" required class="form-control"></div>
    <div class="mb-2"><label>Progreso (%):</label><input type="number" step="0.01" name="progreso" required class="form-control"></div>
    <div class="mb-2"><label>Certificado:</label><input type="text" name="certificado" class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
