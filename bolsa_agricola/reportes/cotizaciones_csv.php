<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=cotizaciones_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'ID Producto', 'Precio', 'Fecha']);

$sql = "SELECT * FROM cotizaciones ORDER BY id DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['producto_id'], $row['precio'], $row['fecha']]);
}

fclose($output);
$conn->close();
exit;
