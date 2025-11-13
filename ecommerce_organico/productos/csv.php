<?php
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="productos.csv"');
$result = $conn->query("SELECT p.*, u.nombre as agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id ORDER BY p.id DESC");
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Producto', 'Precio', 'Stock', 'Unidad', 'Categoría', 'Agricultor', 'Certificado', 'Activo']);
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['id'], $row['nombre'], $row['precio'], $row['stock'], $row['unidad'], $row['categoria'], $row['agricultor'], $row['certificacion_organica'] ? 'Sí' : 'No', $row['activo'] ? 'Sí' : 'No']);
}
fclose($output);
