<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leccion_id = $_POST['leccion_id'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $pregunta = $_POST['pregunta'] ?? '';
    $respuesta = $_POST['respuesta'] ?? '';
    $nota_minima = $_POST['nota_minima'] ?? 0;
    $tiempo_limite = $_POST['tiempo_limite'] ?? 0;
    $intentos = $_POST['intentos'] ?? 1;
    $stmt = $conn->prepare("INSERT INTO evaluaciones (leccion_id, tipo, pregunta, respuesta, nota_minima, tiempo_limite, intentos) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssdii", $leccion_id, $tipo, $pregunta, $respuesta, $nota_minima, $tiempo_limite, $intentos);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Evaluación</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Crear Evaluación</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Lección ID:</label><input type="number" name="leccion_id" required class="form-control"></div>
    <div class="mb-2"><label>Tipo:</label><input type="text" name="tipo" required class="form-control"></div>
    <div class="mb-2"><label>Pregunta:</label><textarea name="pregunta" required class="form-control"></textarea></div>
    <div class="mb-2"><label>Respuesta:</label><textarea name="respuesta" required class="form-control"></textarea></div>
    <div class="mb-2"><label>Nota mínima:</label><input type="number" step="0.01" name="nota_minima" required class="form-control"></div>
    <div class="mb-2"><label>Tiempo límite (min):</label><input type="number" name="tiempo_limite" required class="form-control"></div>
    <div class="mb-2"><label>Intentos:</label><input type="number" name="intentos" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
