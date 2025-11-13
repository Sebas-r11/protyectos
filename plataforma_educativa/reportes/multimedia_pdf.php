<?php
session_start();
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$pdf = new TCPDF();
$pdf->AddPage();
$html = '<h1>Multimedia</h1><table border="1"><tr><th>ID</th><th>Nombre</th><th>Tipo</th></tr>';
$result = $conn->query("SELECT * FROM multimedia");
while($row = $result->fetch_assoc()) {
    $html .= "<tr><td>{$row['id']}</td><td>{$row['nombre']}</td><td>{$row['tipo']}</td></tr>";
}
$html .= "</table>";
$pdf->writeHTML($html);
$pdf->Output('multimedia.pdf', 'I');
