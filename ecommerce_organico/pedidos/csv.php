<?php
require_once("../config/db.php");
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="pedidos.csv"');
$result = $conn->query("SELECT p.*, u.nombre as cliente FROM pedidos p JOIN usuarios u ON p.cliente_id=u.id ORDER BY p.fecha DESC");
$output = fopen('php://output', 'w');
fputcsv($output, ['Código', 'Cliente', 'Fecha', 'Total', 'Estado', 'Método Pago', 'Dirección']);
while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['codigo'], $row['cliente'], date('d/m/Y H:i', strtotime($row['fecha'])), $row['total'], $row['estado'], $row['metodo_pago'], $row['direccion_entrega']]);
}
fclose($output);
