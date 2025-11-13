<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
$id = $_GET['id'] ?? '';
if (!$id) { echo 'ID no especificado.'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'] ?? '';
    $curso_id = $_POST['curso_id'] ?? '';
    $fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
    $fecha_fin = $_POST['fecha_fin'] ?? date('Y-m-d');
    $progreso = $_POST['progreso'] ?? 0;
    $certificado = $_POST['certificado'] ?? '';
    $stmt = $conn->prepare("UPDATE inscripciones SET usuario_id=?, curso_id=?, fecha_inicio=?, fecha_fin=?, progreso=?, certificado=? WHERE id=?");
    $stmt->bind_param("iissdsi", $usuario_id, $curso_id, $fecha_inicio, $fecha_fin, $progreso, $certificado, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
$res = $conn->query("SELECT * FROM inscripciones WHERE id=$id");
$insc = $res->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head><title>Editar Inscripción</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Inscripción</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Usuario ID:</label><input type="number" name="usuario_id" value="<?= htmlentities($insc['usuario_id']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Curso ID:</label><input type="number" name="curso_id" value="<?= htmlentities($insc['curso_id']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Fecha inicio:</label><input type="date" name="fecha_inicio" value="<?= htmlentities($insc['fecha_inicio']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Fecha fin:</label><input type="date" name="fecha_fin" value="<?= htmlentities($insc['fecha_fin']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Progreso (%):</label><input type="number" step="0.01" name="progreso" value="<?= htmlentities($insc['progreso']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Certificado:</label><input type="text" name="certificado" value="<?= htmlentities($insc['certificado']) ?>" class="form-control"></div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
