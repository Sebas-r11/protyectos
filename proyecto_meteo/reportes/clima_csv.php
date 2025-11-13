<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

// Configurar encabezados para CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=datos_climaticos_' . date('Y-m-d') . '.csv');

// Abrir salida
$output = fopen('php://output', 'w');

// Encabezados CSV
fputcsv($output, ['ID', 'Ciudad', 'Temperatura', 'Humedad', 'Viento']);

// Consulta
$sql = "SELECT * FROM datos_climaticos ORDER BY id DESC";
$result = $conn->query($sql);

// Escribir filas
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['ciudad'], $row['temperatura'], $row['humedad'], $row['viento']]);
}

fclose($output);
$conn->close();
exit;
