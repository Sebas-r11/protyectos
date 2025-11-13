<?php
session_start();
require_once("../config/db.php");
$id = $_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE cursos SET nombre=?, descripcion=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['nombre'], $_POST['descripcion'], $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
$row = $conn->query("SELECT * FROM cursos WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Editar</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Curso</h2>
<form method="POST">
<input type="text" name="nombre" class="form-control mb-2" value="<?= $row['nombre'] ?>" required>
<textarea name="descripcion" class="form-control mb-2"><?= $row['descripcion'] ?></textarea>
<button class="btn btn-primary">Guardar</button>
<a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
</body>
</html>
