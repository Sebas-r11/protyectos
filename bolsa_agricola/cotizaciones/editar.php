<?php
require_once("../config/db.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = $_POST['producto_id'];
    $precio = $_POST['precio'];
    $fecha = $_POST['fecha'];
    $stmt = $conn->prepare("UPDATE cotizaciones SET producto_id=?, precio=?, fecha=? WHERE id=?");
    $stmt->bind_param("idsi", $producto_id, $precio, $fecha, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al actualizar cotización.";
    }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT producto_id, precio, fecha FROM cotizaciones WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($producto_id, $precio, $fecha);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Cotización</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Cotización</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>ID Producto:</label>
            <input type="number" name="producto_id" value="<?= htmlspecialchars($producto_id) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($precio) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
