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
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];
    $fecha = $_POST['fecha'];
    
    $stmt = $conn->prepare("UPDATE sensores SET nombre=?, tipo=?, valor=?, fecha=? WHERE id=?");
    $stmt->bind_param("ssssi", $nombre, $tipo, $valor, $fecha, $id);
    
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    } else {
        $error = "Error al actualizar el sensor.";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM sensores WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();

if(!$row) {
    echo "Sensor no encontrado.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Sensor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Sensor</h1>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" value="<?= $row['tipo'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Valor</label>
            <input type="text" name="valor" class="form-control" value="<?= $row['valor'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="datetime-local" name="fecha" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($row['fecha'])) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
