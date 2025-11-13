<?php
require_once("../config/db.php");
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM maquinaria WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if(!$row) {
    echo "Maquinaria no encontrada.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Maquinaria</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Detalle de Maquinaria</h1>
    <table class="table">
        <tr><th>ID</th><td><?= $row['id'] ?></td></tr>
        <tr><th>Tipo</th><td><?= htmlspecialchars($row['tipo']) ?></td></tr>
        <tr><th>Marca</th><td><?= htmlspecialchars($row['marca']) ?></td></tr>
        <tr><th>Modelo</th><td><?= htmlspecialchars($row['modelo']) ?></td></tr>
        <tr><th>Año</th><td><?= htmlspecialchars($row['ano']) ?></td></tr>
        <tr><th>N° Serie</th><td><?= htmlspecialchars($row['numero_serie']) ?></td></tr>
        <tr><th>Horas Uso</th><td><?= htmlspecialchars($row['horas_uso']) ?></td></tr>
        <tr><th>Estado</th><td><?= htmlspecialchars($row['estado']) ?></td></tr>
    </table>
    <a href="index.php" class="btn btn-secondary">Volver</a>
</body>
</html>