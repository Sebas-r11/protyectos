<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
$id = $_GET['id'] ?? '';
if (!$id) { echo 'ID no especificado.'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leccion_id = $_POST['leccion_id'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $pregunta = $_POST['pregunta'] ?? '';
    $respuesta = $_POST['respuesta'] ?? '';
    $nota_minima = $_POST['nota_minima'] ?? 0;
    $tiempo_limite = $_POST['tiempo_limite'] ?? 0;
    $intentos = $_POST['intentos'] ?? 1;
    $stmt = $conn->prepare("UPDATE evaluaciones SET leccion_id=?, tipo=?, pregunta=?, respuesta=?, nota_minima=?, tiempo_limite=?, intentos=? WHERE id=?");
    $stmt->bind_param("isssdiii", $leccion_id, $tipo, $pregunta, $respuesta, $nota_minima, $tiempo_limite, $intentos, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
$res = $conn->query("SELECT * FROM evaluaciones WHERE id=$id");
$eval = $res->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head><title>Editar Evaluación</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Evaluación</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Lección ID:</label><input type="number" name="leccion_id" value="<?= htmlentities($eval['leccion_id']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Tipo:</label><input type="text" name="tipo" value="<?= htmlentities($eval['tipo']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Pregunta:</label><textarea name="pregunta" required class="form-control"><?= htmlentities($eval['pregunta']) ?></textarea></div>
    <div class="mb-2"><label>Respuesta:</label><textarea name="respuesta" required class="form-control"><?= htmlentities($eval['respuesta']) ?></textarea></div>
    <div class="mb-2"><label>Nota mínima:</label><input type="number" step="0.01" name="nota_minima" value="<?= htmlentities($eval['nota_minima']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Tiempo límite (min):</label><input type="number" name="tiempo_limite" value="<?= htmlentities($eval['tiempo_limite']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Intentos:</label><input type="number" name="intentos" value="<?= htmlentities($eval['intentos']) ?>" required class="form-control"></div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
