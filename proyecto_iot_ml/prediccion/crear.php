<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $equipo = $_POST['equipo'];
    $probabilidad = $_POST['probabilidad'];
    $fecha = $_POST['fecha'];
    $stmt = $conn->prepare("INSERT INTO prediccion (equipo, probabilidad, fecha) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $equipo, $probabilidad, $fecha);
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Predicción</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Crear Predicción</h1>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Equipo</label>
            <input type="text" name="equipo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Probabilidad</label>
            <input type="text" name="probabilidad" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="datetime-local" name="fecha" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Crear</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
