<?php
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="valoraciones.csv"');
$result = $conn->query("SELECT v.*, u.nombre as cliente, p.nombre as producto, a.nombre as agricultor FROM valoraciones v JOIN usuarios u ON v.cliente_id=u.id JOIN productos p ON v.producto_id=p.id JOIN usuarios a ON v.agricultor_id=a.id ORDER BY v.fecha DESC");
$output = fopen('php://output', 'w');
fputcsv($output, ['Fecha', 'Cliente', 'Producto', 'Calif. Producto', 'Agricultor', 'Calif. Agricultor', 'Comentario']);
while($row = $result->fetch_assoc()) {
    fputcsv($output, [date('d/m/Y', strtotime($row['fecha'])), $row['cliente'], $row['producto'], $row['calificacion_producto'], $row['agricultor'], $row['calificacion_agricultor'], $row['comentario']]);
}
fclose($output);
