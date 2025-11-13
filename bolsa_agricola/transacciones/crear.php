<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subasta_id = $_POST['subasta_id'];
    $comprador_id = $_POST['comprador_id'];
    $monto = $_POST['monto'];
    $fecha = $_POST['fecha'];
    
    $stmt = $conn->prepare("INSERT INTO transacciones (subasta_id, comprador_id, monto, fecha) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iids", $subasta_id, $comprador_id, $monto, $fecha);
    
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    } else {
        $error = "Error al crear la transacción.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Transacción</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Crear Transacción</h1>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ID Subasta</label>
            <input type="number" name="subasta_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">ID Comprador</label>
            <input type="number" name="comprador_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" required>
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
