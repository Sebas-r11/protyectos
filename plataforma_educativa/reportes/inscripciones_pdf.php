<?php
session_start();
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$pdf = new TCPDF();
$pdf->AddPage();
$html = '<h1>Inscripciones</h1><table border="1"><tr><th>ID</th><th>Usuario</th><th>Curso</th></tr>';
$result = $conn->query("SELECT * FROM inscripciones");
while($row = $result->fetch_assoc()) {
    $html .= "<tr><td>{$row['id']}</td><td>{$row['usuario_id']}</td><td>{$row['curso_id']}</td></tr>";
}
$html .= "</table>";
$pdf->writeHTML($html);
$pdf->Output('inscripciones.pdf', 'I');
