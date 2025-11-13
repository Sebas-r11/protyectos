<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = $_POST['producto_id'];
    $precio = $_POST['precio'];
    $fecha = $_POST['fecha'];
    $stmt = $conn->prepare("INSERT INTO cotizaciones (producto_id, precio, fecha) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $producto_id, $precio, $fecha);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al guardar cotización.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Cotización</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Cotización</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>ID Producto:</label>
            <input type="number" name="producto_id" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
