<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM alertas ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Sistema Meteorológico');
$pdf->SetAuthor('Sistema Meteo');
$pdf->SetTitle('Reporte de Alertas');
$pdf->SetHeaderData('', 0, 'Reporte de Alertas Meteorológicas', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Alertas Meteorológicas</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>Tipo</th>
    <th>Severidad</th>
    <th>Fecha</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['tipo']}</td>
        <td>{$row['severidad']}</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('alertas.pdf', 'I');
$conn->close();
