<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria, descripcion) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $categoria, $descripcion);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al guardar producto.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Producto</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Nombre:</label>
            <input type="text" name="nombre" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Categoría:</label>
            <input type="text" name="categoria" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Descripción:</label>
            <textarea name="descripcion" required class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
