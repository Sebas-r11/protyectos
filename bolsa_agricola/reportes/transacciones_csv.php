<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=transacciones_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'ID Subasta', 'ID Comprador', 'Monto', 'Fecha']);

$sql = "SELECT * FROM transacciones ORDER BY id DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['subasta_id'], $row['comprador_id'], $row['monto'], $row['fecha']]);
}

fclose($output);
$conn->close();
exit;
