<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=notificaciones_' . date('Y-m-d') . '.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Mensaje', 'Fecha']);
$sql = "SELECT * FROM notificaciones ORDER BY id DESC";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['mensaje'], $row['fecha']]);
}
fclose($output);
$conn->close();
exit;
