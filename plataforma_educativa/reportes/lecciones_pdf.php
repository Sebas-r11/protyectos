<?php
session_start();
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$pdf = new TCPDF();
$pdf->AddPage();
$html = '<h1>Lecciones</h1><table border="1"><tr><th>ID</th><th>Título</th><th>Curso</th></tr>';
$result = $conn->query("SELECT * FROM lecciones");
while($row = $result->fetch_assoc()) {
    $html .= "<tr><td>{$row['id']}</td><td>{$row['titulo']}</td><td>{$row['curso_id']}</td></tr>";
}
$html .= "</table>";
$pdf->writeHTML($html);
$pdf->Output('lecciones.pdf', 'I');
