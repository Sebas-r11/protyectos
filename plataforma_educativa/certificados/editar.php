<?php
session_start();
require_once("../config/db.php");
$id = $_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE certificados SET usuario_id=?, curso_id=? WHERE id=?");
    $stmt->bind_param("iii", $_POST['usuario_id'], $_POST['curso_id'], $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
$row = $conn->query("SELECT * FROM certificados WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Editar</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Certificado</h2>
<form method="POST">
<input type="number" name="usuario_id" class="form-control mb-2" value="<?= $row['usuario_id'] ?>" placeholder="Usuario ID" required>
<input type="number" name="curso_id" class="form-control mb-2" value="<?= $row['curso_id'] ?>" placeholder="Curso ID" required>
<button class="btn btn-primary">Guardar</button>
<a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
</body>
</html>
