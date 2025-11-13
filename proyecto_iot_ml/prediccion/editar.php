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
    $equipo = $_POST['equipo'];
    $probabilidad = $_POST['probabilidad'];
    $fecha = $_POST['fecha'];
    $stmt = $conn->prepare("UPDATE prediccion SET equipo=?, probabilidad=?, fecha=? WHERE id=?");
    $stmt->bind_param("sssi", $equipo, $probabilidad, $fecha, $id);
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT * FROM prediccion WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if(!$row) { echo "Predicción no encontrada."; exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Predicción</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Predicción</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Equipo</label>
            <input type="text" name="equipo" class="form-control" value="<?= $row['equipo'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Probabilidad</label>
            <input type="text" name="probabilidad" class="form-control" value="<?= $row['probabilidad'] ?>" required>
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
