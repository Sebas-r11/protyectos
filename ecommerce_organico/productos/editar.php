<?php
session_start();
require_once("../config/db.php");
$id = $_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, stock=?, unidad=?, imagen=?, certificacion_organica=?, ubicacion=? WHERE id=?");
    $stmt->bind_param("ssdssissi", $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['categoria'], $_POST['stock'], $_POST['unidad'], $_POST['imagen'], $_POST['certificacion'], $_POST['ubicacion'], $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
$row = $conn->query("SELECT * FROM productos WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Editar Producto</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Editar Producto</h2>
<form method="POST">
<input type="text" name="nombre" class="form-control mb-2" value="<?= $row['nombre'] ?>" required>
<textarea name="descripcion" class="form-control mb-2"><?= $row['descripcion'] ?></textarea>
<input type="number" step="0.01" name="precio" class="form-control mb-2" value="<?= $row['precio'] ?>" required>
<input type="text" name="categoria" class="form-control mb-2" value="<?= $row['categoria'] ?>" required>
<input type="number" name="stock" class="form-control mb-2" value="<?= $row['stock'] ?>" required>
<input type="text" name="unidad" class="form-control mb-2" value="<?= $row['unidad'] ?>" required>
<input type="text" name="imagen" class="form-control mb-2" value="<?= $row['imagen'] ?>">
<input type="text" name="ubicacion" class="form-control mb-2" value="<?= $row['ubicacion'] ?>">
<select name="certificacion" class="form-control mb-2">
<option value="0" <?= !$row['certificacion_organica'] ? 'selected' : '' ?>>Sin certificación</option>
<option value="1" <?= $row['certificacion_organica'] ? 'selected' : '' ?>>Con certificación orgánica</option>
</select>
<button class="btn btn-success">Actualizar</button>
<a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
</body>
</html>
