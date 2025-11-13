<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'] ?? '';
    $curso_id = $_POST['curso_id'] ?? '';
    $fecha = $_POST['fecha'] ?? date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO inscripciones (usuario_id, curso_id, fecha_inicio, fecha_fin, progreso, certificado) VALUES (?, ?, ?, ?, 100, 'Certificado emitido')");
    $stmt->bind_param("iiss", $usuario_id, $curso_id, $fecha, $fecha);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Emitir Certificado</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Emitir Certificado</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Usuario ID:</label><input type="number" name="usuario_id" required class="form-control"></div>
    <div class="mb-2"><label>Curso ID:</label><input type="number" name="curso_id" required class="form-control"></div>
    <div class="mb-2"><label>Fecha:</label><input type="date" name="fecha" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Emitir</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
