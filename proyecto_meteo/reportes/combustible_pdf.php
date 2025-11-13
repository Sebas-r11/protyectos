<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM combustible ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Sistema Meteorológico');
$pdf->SetAuthor('Sistema Meteo');
$pdf->SetTitle('Reporte de Combustible');
$pdf->SetHeaderData('', 0, 'Reporte de Combustible', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Registro de Combustible</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>ID Maquinaria</th>
    <th>Fecha</th>
    <th>Cantidad</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['maquinaria_id']}</td>
        <td>{$row['fecha']}</td>
        <td>{$row['cantidad']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('combustible.pdf', 'I');
$conn->close();
