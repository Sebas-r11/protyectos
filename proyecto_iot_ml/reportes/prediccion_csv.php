<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=prediccion_' . date('Y-m-d') . '.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Equipo', 'Probabilidad', 'Fecha']);
$sql = "SELECT * FROM prediccion ORDER BY id DESC";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['equipo'], $row['probabilidad'], $row['fecha']]);
}
fclose($output);
$conn->close();
exit;
