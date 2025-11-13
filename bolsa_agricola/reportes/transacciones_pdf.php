<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM transacciones ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Bolsa Agrícola');
$pdf->SetAuthor('Bolsa Agrícola');
$pdf->SetTitle('Reporte de Transacciones');
$pdf->SetHeaderData('', 0, 'Reporte de Transacciones', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Transacciones</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>ID Subasta</th>
    <th>ID Comprador</th>
    <th>Monto</th>
    <th>Fecha</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['subasta_id']}</td>
        <td>{$row['comprador_id']}</td>
        <td>{$row['monto']}</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('transacciones.pdf', 'I');
$conn->close();
