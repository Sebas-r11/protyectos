<?php
session_start();
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=multimedia.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Nombre', 'Tipo', 'URL']);
$result = $conn->query("SELECT * FROM multimedia");
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['nombre'], $row['tipo'], $row['url']]);
}
