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
    $subasta_id = $_POST['subasta_id'];
    $comprador_id = $_POST['comprador_id'];
    $monto = $_POST['monto'];
    $fecha = $_POST['fecha'];
    
    $stmt = $conn->prepare("UPDATE transacciones SET subasta_id=?, comprador_id=?, monto=?, fecha=? WHERE id=?");
    $stmt->bind_param("iidsi", $subasta_id, $comprador_id, $monto, $fecha, $id);
    
    if($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit;
    } else {
        $error = "Error al actualizar la transacción.";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM transacciones WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();

if(!$row) {
    echo "Transacción no encontrada.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Transacción</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Transacción</h1>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">ID Subasta</label>
            <input type="number" name="subasta_id" class="form-control" value="<?= $row['subasta_id'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">ID Comprador</label>
            <input type="number" name="comprador_id" class="form-control" value="<?= $row['comprador_id'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" class="form-control" value="<?= $row['monto'] ?>" required>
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
