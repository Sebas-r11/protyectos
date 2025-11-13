<?php
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

// Consulta costos por maquinaria
$sql = "SELECT 
            ma.id, ma.tipo, ma.marca, ma.modelo, ma.numero_serie,
            IFNULL((SELECT SUM(costo) FROM mantenimientos WHERE maquinaria_id = ma.id), 0) as total_mant,
            IFNULL((SELECT SUM(precio) FROM combustible WHERE maquinaria_id = ma.id), 0) as total_comb
        FROM maquinaria ma
        ORDER BY ma.id";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Sistema de Maquinaria');
$pdf->SetAuthor('SENA');
$pdf->SetTitle('Costos Operativos por Máquina');
$pdf->SetHeaderData('', 0, 'Costos Operativos', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Costos Operativos por Máquina</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#ECECEC;">
    <th>Máquina</th>
    <th>Matrícula</th>
    <th>Total Mantenimientos</th>
    <th>Total Combustible</th>
    <th>Total Operativo</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $total = $row['total_mant'] + $row['total_comb'];
    $html .= "<tr>
        <td>{$row['tipo']} {$row['marca']} {$row['modelo']}</td>
        <td>{$row['numero_serie']}</td>
        <td>$" . number_format($row['total_mant'],2) . "</td>
        <td>$" . number_format($row['total_comb'],2) . "</td>
        <td><b>$" . number_format($total,2) . "</b></td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('costos_operativos.pdf', 'I');
$conn->close();