<?php
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$result = $conn->query("SELECT p.*, u.nombre as agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id ORDER BY p.id DESC");
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Reporte de Productos', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 10);
$html = '<table border="1"><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Stock</th><th>Agricultor</th><th>Certificado</th></tr>';
while($row = $result->fetch_assoc()) {
    $html .= '<tr><td>'.$row['id'].'</td><td>'.$row['nombre'].'</td><td>$'.$row['precio'].'</td><td>'.$row['stock'].' '.$row['unidad'].'</td><td>'.$row['agricultor'].'</td><td>'.($row['certificacion_organica'] ? 'Sí' : 'No').'</td></tr>';
}
$html .= '</table>';
$pdf->writeHTML($html);
$pdf->Output('productos.pdf', 'I');
