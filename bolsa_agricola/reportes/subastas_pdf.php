<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM subastas ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Bolsa Agrícola');
$pdf->SetAuthor('Bolsa Agrícola');
$pdf->SetTitle('Reporte de Subastas');
$pdf->SetHeaderData('', 0, 'Reporte de Subastas', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Subastas</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>ID Producto</th>
    <th>Precio Inicial</th>
    <th>Fecha Inicio</th>
    <th>Fecha Fin</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['producto_id']}</td>
        <td>{$row['precio_inicial']}</td>
        <td>{$row['fecha_inicio']}</td>
        <td>{$row['fecha_fin']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('subastas.pdf', 'I');
$conn->close();
