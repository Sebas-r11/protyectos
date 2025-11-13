<?php
require_once("../config/db.php");
if(!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    header("Location: ../maquinaria/index.php");
    exit;
}
$id = intval($_GET['id']);
$maquinaria_id = intval($_GET['maquinaria_id']);

$stmt = $conn->prepare("SELECT * FROM combustible WHERE id=? AND maquinaria_id=?");
$stmt->bind_param("ii", $id, $maquinaria_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if(!$row) {
    echo "Registro de combustible no encontrado.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Consumo de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Detalle de Consumo de Combustible</h1>
    <table class="table">
        <tr><th>ID</th><td><?= $row['id'] ?></td></tr>
        <tr><th>Fecha</th><td><?= htmlentities($row['fecha']) ?></td></tr>
        <tr><th>Litros</th><td><?= htmlentities($row['litros']) ?></td></tr>
        <tr><th>Precio</th><td><?= htmlentities($row['precio']) ?></td></tr>
        <tr><th>Rendimiento</th><td><?= htmlentities($row['rendimiento']) ?></td></tr>
        <tr><th>Operador</th><td><?= htmlentities($row['operador']) ?></td></tr>
    </table>
    <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-secondary">Volver</a>
</body>
</html>