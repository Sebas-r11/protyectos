<?php
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$result = $conn->query("SELECT p.*, u.nombre as cliente FROM pedidos p JOIN usuarios u ON p.cliente_id=u.id ORDER BY p.fecha DESC");
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Pedidos', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 9);
$html = '<table border="1"><tr><th>Código</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Pago</th></tr>';
while($row = $result->fetch_assoc()) {
    $html .= '<tr><td>'.$row['codigo'].'</td><td>'.$row['cliente'].'</td><td>'.date('d/m/Y', strtotime($row['fecha'])).'</td><td>$'.number_format($row['total'], 2).'</td><td>'.ucfirst($row['estado']).'</td><td>'.$row['metodo_pago'].'</td></tr>';
}
$html .= '</table>';
$pdf->writeHTML($html);
$pdf->Output('pedidos.pdf', 'I');
