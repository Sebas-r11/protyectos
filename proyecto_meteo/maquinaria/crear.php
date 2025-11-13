<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("INSERT INTO maquinaria (nombre, tipo, estado) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $tipo, $estado);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al guardar maquinaria.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Maquinaria</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Maquinaria</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Nombre:</label>
            <input type="text" name="nombre" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Tipo:</label>
            <input type="text" name="tipo" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Estado:</label>
            <input type="text" name="estado" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
