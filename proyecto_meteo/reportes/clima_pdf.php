<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

// Consulta
$sql = "SELECT * FROM datos_climaticos ORDER BY id DESC";
$result = $conn->query($sql);

// Inicializa PDF
$pdf = new TCPDF();
$pdf->SetCreator('Sistema Meteorológico');
$pdf->SetAuthor('Sistema Meteo');
$pdf->SetTitle('Reporte de Datos Climáticos');
$pdf->SetHeaderData('', 0, 'Reporte de Datos Climáticos', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Datos Climáticos</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>Ciudad</th>
    <th>Temperatura</th>
    <th>Humedad</th>
    <th>Viento</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['ciudad']}</td>
        <td>{$row['temperatura']}</td>
        <td>{$row['humedad']}</td>
        <td>{$row['viento']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('datos_climaticos.pdf', 'I');
$conn->close();
