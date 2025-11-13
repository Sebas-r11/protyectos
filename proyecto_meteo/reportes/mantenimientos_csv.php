<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=mantenimientos_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'ID Maquinaria', 'Fecha', 'Descripción']);

$sql = "SELECT * FROM mantenimientos ORDER BY id DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['maquinaria_id'], $row['fecha'], $row['descripcion']]);
}

fclose($output);
$conn->close();
exit;
