<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $maquinaria_id = $_POST['maquinaria_id'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    $stmt = $conn->prepare("INSERT INTO mantenimientos (maquinaria_id, fecha, descripcion) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $maquinaria_id, $fecha, $descripcion);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al guardar mantenimiento.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrar Mantenimiento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Registrar Mantenimiento</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>ID Maquinaria:</label>
            <input type="number" name="maquinaria_id" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Descripción:</label>
            <input type="text" name="descripcion" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
