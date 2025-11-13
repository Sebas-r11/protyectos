<?php
session_start();
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=inscripciones.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Usuario', 'Curso']);
$result = $conn->query("SELECT * FROM inscripciones");
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['usuario_id'], $row['curso_id']]);
}
