<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
$id = $_GET['id'] ?? '';
if (!$id) { echo 'ID no especificado.'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modulo_id = $_POST['modulo_id'] ?? '';
    $tipo_contenido = $_POST['tipo_contenido'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $contenido = $_POST['contenido'] ?? '';
    $duracion = $_POST['duracion'] ?? 0;
    $orden = $_POST['orden'] ?? 1;
    $stmt = $conn->prepare("UPDATE lecciones SET modulo_id=?, tipo_contenido=?, titulo=?, contenido=?, duracion=?, orden=? WHERE id=?");
    $stmt->bind_param("isssiii", $modulo_id, $tipo_contenido, $titulo, $contenido, $duracion, $orden, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
$res = $conn->query("SELECT * FROM lecciones WHERE id=$id");
$leccion = $res->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head><title>Editar Lección</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Lección</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Módulo ID:</label><input type="number" name="modulo_id" value="<?= htmlentities($leccion['modulo_id']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Tipo de contenido:</label><input type="text" name="tipo_contenido" value="<?= htmlentities($leccion['tipo_contenido']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Título:</label><input type="text" name="titulo" value="<?= htmlentities($leccion['titulo']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Contenido:</label><textarea name="contenido" required class="form-control"><?= htmlentities($leccion['contenido']) ?></textarea></div>
    <div class="mb-2"><label>Duración (min):</label><input type="number" name="duracion" value="<?= htmlentities($leccion['duracion']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Orden:</label><input type="number" name="orden" value="<?= htmlentities($leccion['orden']) ?>" required class="form-control"></div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
