<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");

$sql = "SELECT * FROM sensores ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('IoT/ML Platform');
$pdf->SetAuthor('IoT/ML Platform');
$pdf->SetTitle('Reporte de Sensores');
$pdf->SetHeaderData('', 0, 'Reporte de Sensores', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Sensores</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Valor</th>
    <th>Fecha</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['tipo']}</td>
        <td>{$row['valor']}</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('sensores.pdf', 'I');
$conn->close();

