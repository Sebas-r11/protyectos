<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$sql = "SELECT * FROM productos ORDER BY id DESC";
$result = $conn->query($sql);

$pdf = new TCPDF();
$pdf->SetCreator('Bolsa Agrícola');
$pdf->SetAuthor('Bolsa Agrícola');
$pdf->SetTitle('Catálogo de Productos');
$pdf->SetHeaderData('', 0, 'Catálogo de Productos Agrícolas', 'Fecha de emisión: ' . date('Y-m-d'));
$pdf->setPrintFooter(false);
$pdf->AddPage();

$html = '<h1>Productos Agrícolas</h1>
<table border="1" cellspacing="0" cellpadding="4">
<tr style="background-color:#E0E0E0;">
    <th>ID</th>
    <th>Nombre</th>
    <th>Categoría</th>
    <th>Descripción</th>
</tr>';

while($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['categoria']}</td>
        <td>{$row['descripcion']}</td>
    </tr>";
}
$html .= "</table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('productos.pdf', 'I');
$conn->close();
