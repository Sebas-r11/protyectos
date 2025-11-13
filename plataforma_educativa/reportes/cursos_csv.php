<?php
session_start();
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=cursos.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Nombre', 'Descripción']);
$result = $conn->query("SELECT * FROM cursos");
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['nombre'], $row['descripcion']]);
}
fclose($output);
