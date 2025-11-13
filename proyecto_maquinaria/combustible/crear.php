<?php
require_once("../config/db.php");
if (!isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    header("Location: ../maquinaria/index.php");
    exit;
}
$maquinaria_id = intval($_GET['maquinaria_id']);
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $litros = floatval($_POST['litros']);
    $precio = floatval($_POST['precio']);
    $rendimiento = floatval($_POST['rendimiento']);
    $operador = $_POST['operador'];

    $stmt = $conn->prepare("INSERT INTO combustible (maquinaria_id, fecha, litros, precio, rendimiento, operador) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isddds', $maquinaria_id, $fecha, $litros, $precio, $rendimiento, $operador);

    if($stmt->execute()){
        header("Location: index.php?maquinaria_id=$maquinaria_id");
        exit;
    } else {
        $mensaje = "Error al guardar.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Consumo de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Consumo de Combustible</h1>
    <?php if($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Litros:</label>
            <input type="number" name="litros" min="0" step="0.01" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Precio:</label>
            <input type="number" name="precio" min="0" step="0.01" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Rendimiento:</label>
            <input type="number" name="rendimiento" min="0" step="0.01" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Operador:</label>
            <input type="text" name="operador" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>