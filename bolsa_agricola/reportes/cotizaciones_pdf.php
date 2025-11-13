<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM cotizaciones ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Bolsa Agrícola');
$pdf->SetAuthor('Bolsa Agrícola');
$pdf->SetTitle('Reporte de Cotizaciones');
$pdf->SetHeaderData('', 0, 'Reporte de Cotizaciones', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Cotizaciones</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>ID Producto</th>
    <th>Precio</th>
    <th>Fecha</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['producto_id']}</td>
        <td>{$row['precio']}</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('cotizaciones.pdf', 'I');
$conn->close();
