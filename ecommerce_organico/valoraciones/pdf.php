<?php
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$result = $conn->query("SELECT v.*, u.nombre as cliente, p.nombre as producto, a.nombre as agricultor FROM valoraciones v JOIN usuarios u ON v.cliente_id=u.id JOIN productos p ON v.producto_id=p.id JOIN usuarios a ON v.agricultor_id=a.id ORDER BY v.fecha DESC");
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Valoraciones', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 8);
$html = '<table border="1"><tr><th>Fecha</th><th>Cliente</th><th>Producto</th><th>★ Prod</th><th>Agricultor</th><th>★ Agri</th><th>Comentario</th></tr>';
while($row = $result->fetch_assoc()) {
    $html .= '<tr><td>'.date('d/m/Y', strtotime($row['fecha'])).'</td><td>'.$row['cliente'].'</td><td>'.$row['producto'].'</td><td>'.$row['calificacion_producto'].'</td><td>'.$row['agricultor'].'</td><td>'.$row['calificacion_agricultor'].'</td><td>'.substr($row['comentario'], 0, 50).'</td></tr>';
}
$html .= '</table>';
$pdf->writeHTML($html);
$pdf->Output('valoraciones.pdf', 'I');
