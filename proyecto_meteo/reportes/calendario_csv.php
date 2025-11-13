<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=calendario_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Evento', 'Fecha']);

$sql = "SELECT * FROM calendario ORDER BY fecha DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['evento'], $row['fecha']]);
}

fclose($output);
$conn->close();
exit;
