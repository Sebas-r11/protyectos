<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$sql = "SELECT * FROM notificaciones ORDER BY id DESC";
$result = $conn->query($sql);
$pdf = new TCPDF();
$pdf->SetCreator('IoT/ML Platform');
$pdf->SetAuthor('IoT/ML Platform');
$pdf->SetTitle('Reporte de Notificaciones');
$pdf->SetHeaderData('', 0, 'Reporte de Notificaciones', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();
$html = '<h1>Notificaciones</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>Mensaje</th>
    <th>Fecha</th>
</tr>';
while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['mensaje']}</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
$html .= "</table>";
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('notificaciones.pdf', 'I');
$conn->close();
