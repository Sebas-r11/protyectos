<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
require_once("../config/db.php");
$id = $_GET['id'] ?? '';
if (!$id) { echo 'ID no especificado.'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leccion_id = $_POST['leccion_id'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $archivo = $_POST['archivo'] ?? '';
    $tamano = $_POST['tamano'] ?? 0;
    $formato = $_POST['formato'] ?? '';
    $stmt = $conn->prepare("UPDATE multimedia SET leccion_id=?, tipo=?, archivo=?, tamano=?, formato=? WHERE id=?");
    $stmt->bind_param("issisi", $leccion_id, $tipo, $archivo, $tamano, $formato, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: index.php'); exit;
}
$res = $conn->query("SELECT * FROM multimedia WHERE id=$id");
$mult = $res->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head><title>Editar Multimedia</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Multimedia</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Lección ID:</label><input type="number" name="leccion_id" value="<?= htmlentities($mult['leccion_id']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Tipo:</label><input type="text" name="tipo" value="<?= htmlentities($mult['tipo']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Archivo:</label><input type="text" name="archivo" value="<?= htmlentities($mult['archivo']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Tamaño (bytes):</label><input type="number" name="tamano" value="<?= htmlentities($mult['tamano']) ?>" required class="form-control"></div>
    <div class="mb-2"><label>Formato:</label><input type="text" name="formato" value="<?= htmlentities($mult['formato']) ?>" required class="form-control"></div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
