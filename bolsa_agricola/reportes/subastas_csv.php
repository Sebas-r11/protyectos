<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=subastas_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'ID Producto', 'Precio Inicial', 'Fecha Inicio', 'Fecha Fin']);

$sql = "SELECT * FROM subastas ORDER BY id DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['producto_id'], $row['precio_inicial'], $row['fecha_inicio'], $row['fecha_fin']]);
}

fclose($output);
$conn->close();
exit;
