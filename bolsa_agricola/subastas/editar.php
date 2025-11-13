<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producto_id = $_POST['producto_id'];
    $precio_inicial = $_POST['precio_inicial'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    
    $stmt = $conn->prepare("UPDATE subastas SET producto_id=?, precio_inicial=?, fecha_inicio=?, fecha_fin=? WHERE id=?");
    $stmt->bind_param("idssi", $producto_id, $precio_inicial, $fecha_inicio, $fecha_fin, $id);
    
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    } else {
        $error = "Error al actualizar la subasta.";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM subastas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();

if(!$row) {
    echo "Subasta no encontrada.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Subasta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Subasta</h1>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ID Producto</label>
            <input type="number" name="producto_id" class="form-control" value="<?= $row['producto_id'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio Inicial</label>
            <input type="number" step="0.01" name="precio_inicial" class="form-control" value="<?= $row['precio_inicial'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha Inicio</label>
            <input type="datetime-local" name="fecha_inicio" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($row['fecha_inicio'])) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha Fin</label>
            <input type="datetime-local" name="fecha_fin" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($row['fecha_fin'])) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
