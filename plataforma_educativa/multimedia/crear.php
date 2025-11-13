<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leccion_id = $_POST['leccion_id'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $archivo = $_POST['archivo'] ?? '';
    $tamano = $_POST['tamano'] ?? 0;
    $formato = $_POST['formato'] ?? '';
    $stmt = $conn->prepare("INSERT INTO multimedia (leccion_id, tipo, archivo, tamano, formato) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $leccion_id, $tipo, $archivo, $tamano, $formato);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Agregar Multimedia</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Agregar Multimedia</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Lección ID:</label><input type="number" name="leccion_id" required class="form-control"></div>
    <div class="mb-2"><label>Tipo:</label><input type="text" name="tipo" required class="form-control"></div>
    <div class="mb-2"><label>Archivo:</label><input type="text" name="archivo" required class="form-control"></div>
    <div class="mb-2"><label>Tamaño (bytes):</label><input type="number" name="tamano" required class="form-control"></div>
    <div class="mb-2"><label>Formato:</label><input type="text" name="formato" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
