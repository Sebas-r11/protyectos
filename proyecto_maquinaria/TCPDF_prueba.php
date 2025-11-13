<?php
require_once("TCPDF/tcpdf.php");

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->writeHTML('<h1>¡TCPDF funciona correctamente!</h1>');
$pdf->Output('prueba_tcpdf.pdf', 'I');
?>