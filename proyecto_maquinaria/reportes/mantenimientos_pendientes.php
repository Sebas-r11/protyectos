<?php
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

// Recupera mantenimientos con próxima revisión en el futuro
$sql = "SELECT m.*, ma.tipo AS maq_tipo, ma.marca, ma.modelo, ma.numero_serie
        FROM mantenimientos m
        JOIN maquinaria ma ON m.maquinaria_id = ma.id
        WHERE m.proxima_revision >= CURDATE()
        ORDER BY m.proxima_revision ASC";
$result = $conn->query($sql);

// Inicializa PDF
$pdf = new TCPDF();
$pdf->SetCreator('Sistema de Maquinaria');
$pdf->SetAuthor('SENA');
$pdf->SetTitle('Mantenimientos Pendientes');
$pdf->SetHeaderData('', 0, 'Reporte de Mantenimientos Pendientes', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Mantenimientos Pendientes</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>Máquina</th>
    <th>Matrícula</th>
    <th>Último Servicio</th>
    <th>Tipo</th>
    <th>Técnico</th>
    <th>Próxima Revisión</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['maq_tipo']} {$row['marca']} {$row['modelo']}</td>
        <td>{$row['numero_serie']}</td>
        <td>{$row['fecha']}</td>
        <td>{$row['tipo']}</td>
        <td>{$row['tecnico']}</td>
        <td>{$row['proxima_revision']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output('mantenimientos_pendientes.pdf', 'I');
$conn->close();