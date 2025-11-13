<?php
require_once("../config/db.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $stmt = $conn->prepare("UPDATE productos SET nombre=?, categoria=?, descripcion=? WHERE id=?");
    $stmt->bind_param("sssi", $nombre, $categoria, $descripcion, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al actualizar producto.";
    }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT nombre, categoria, descripcion FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nombre, $categoria, $descripcion);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Producto</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Categoría:</label>
            <input type="text" name="categoria" value="<?= htmlspecialchars($categoria) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Descripción:</label>
            <textarea name="descripcion" required class="form-control"><?= htmlspecialchars($descripcion) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
