<?php
session_start();
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=lecciones.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Título', 'Curso ID', 'Contenido']);
$result = $conn->query("SELECT * FROM lecciones");
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['titulo'], $row['curso_id'], $row['contenido']]);
}
