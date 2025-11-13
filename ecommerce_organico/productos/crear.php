<?php
session_start();
require_once("../config/db.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO productos (agricultor_id, nombre, descripcion, precio, categoria, stock, unidad, imagen, certificacion_organica, ubicacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsissis", $_SESSION['usuario_id'], $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['categoria'], $_POST['stock'], $_POST['unidad'], $_POST['imagen'], $_POST['certificacion'], $_POST['ubicacion']);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Producto</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Agregar Producto</h2>
<form method="POST">
<input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
<textarea name="descripcion" class="form-control mb-2" placeholder="Descripción"></textarea>
<input type="number" step="0.01" name="precio" class="form-control mb-2" placeholder="Precio" required>
<input type="text" name="categoria" class="form-control mb-2" placeholder="Categoría" required>
<input type="number" name="stock" class="form-control mb-2" placeholder="Stock" required>
<input type="text" name="unidad" class="form-control mb-2" placeholder="Unidad (kg, unidades)" required>
<input type="text" name="imagen" class="form-control mb-2" placeholder="URL Imagen">
<input type="text" name="ubicacion" class="form-control mb-2" placeholder="Ubicación">
<select name="certificacion" class="form-control mb-2">
<option value="0">Sin certificación</option>
<option value="1">Con certificación orgánica</option>
</select>
<button class="btn btn-success">Guardar</button>
<a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
</body>
</html>
