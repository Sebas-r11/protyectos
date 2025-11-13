<?php
session_start();
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=evaluaciones.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Título', 'Lección']);
$result = $conn->query("SELECT * FROM evaluaciones");
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['titulo'], $row['leccion_id']]);
}
