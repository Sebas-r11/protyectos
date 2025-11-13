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
$stmt = $conn->prepare("SELECT * FROM calendario WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if(!$row) {
    echo "Evento no encontrado.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Evento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Detalle de Evento</h1>
    <table class="table">
        <tr><th>ID</th><td><?= $row['id'] ?></td></tr>
        <tr><th>Evento</th><td><?= htmlspecialchars($row['evento']) ?></td></tr>
        <tr><th>Fecha</th><td><?= htmlspecialchars($row['fecha']) ?></td></tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Volver</a>
</body>
</html>
