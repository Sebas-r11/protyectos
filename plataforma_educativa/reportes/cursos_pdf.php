<?php
session_start();
require_once("../config/db.php");
require_once("../../proyecto_maquinaria/TCPDF/tcpdf.php");
$pdf = new TCPDF();
$pdf->AddPage();
$html = '<h1>Cursos</h1><table border="1"><tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr>';
$result = $conn->query("SELECT * FROM cursos");
while($row = $result->fetch_assoc()) {
    $html .= "<tr><td>{$row['id']}</td><td>{$row['nombre']}</td><td>{$row['descripcion']}</td></tr>";
}
$html .= "</table>";
$pdf->writeHTML($html);
$pdf->Output('cursos.pdf', 'I');
