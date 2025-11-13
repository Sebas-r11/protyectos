<?php
session_start();
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$pdf = new TCPDF();
$pdf->AddPage();
$html = '<h1>Evaluaciones</h1><table border="1"><tr><th>ID</th><th>Título</th><th>Lección</th></tr>';
$result = $conn->query("SELECT * FROM evaluaciones");
while($row = $result->fetch_assoc()) {
    $html .= "<tr><td>{$row['id']}</td><td>{$row['titulo']}</td><td>{$row['leccion_id']}</td></tr>";
}
$html .= "</table>";
$pdf->writeHTML($html);
$pdf->Output('evaluaciones.pdf', 'I');
