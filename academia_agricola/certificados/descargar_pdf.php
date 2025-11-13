<?php
require_once("../config/db.php");
require_once("../TCPDF/tcpdf.php");

$codigo = $_GET['codigo'];
$result = $conn->query("SELECT cert.*, u.nombre, c.titulo, c.instructor, c.duracion, cert.fecha_emision FROM certificados cert JOIN usuarios u ON cert.usuario_id=u.id JOIN cursos c ON cert.curso_id=c.id WHERE cert.codigo='$codigo'");
$data = $result->fetch_assoc();

if (!$data) {
    die("Certificado no encontrado");
}

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8');
$pdf->SetCreator('Academia Agrícola');
$pdf->SetAuthor('Academia Agrícola');
$pdf->SetTitle('Certificado de Finalización');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->AddPage();

// Borde decorativo
$pdf->SetLineWidth(3);
$pdf->SetDrawColor(34, 139, 34);
$pdf->Rect(10, 10, 277, 190);

// Título
$pdf->SetFont('helvetica', 'B', 36);
$pdf->SetTextColor(34, 139, 34);
$pdf->SetY(40);
$pdf->Cell(0, 20, 'CERTIFICADO DE FINALIZACIÓN', 0, 1, 'C');

// Texto
$pdf->SetFont('helvetica', '', 16);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetY(70);
$pdf->Cell(0, 10, 'Se certifica que', 0, 1, 'C');

$pdf->SetFont('helvetica', 'B', 24);
$pdf->SetTextColor(34, 139, 34);
$pdf->Cell(0, 15, strtoupper($data['nombre']), 0, 1, 'C');

$pdf->SetFont('helvetica', '', 14);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 10, 'ha completado satisfactoriamente el curso', 0, 1, 'C');

$pdf->SetFont('helvetica', 'B', 18);
$pdf->SetTextColor(34, 139, 34);
$pdf->Cell(0, 12, $data['titulo'], 0, 1, 'C');

$pdf->SetFont('helvetica', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetY(130);
$pdf->Cell(0, 8, 'Duración: '.$data['duracion'].' horas | Instructor: '.$data['instructor'], 0, 1, 'C');
$pdf->Cell(0, 8, 'Fecha de emisión: '.date('d/m/Y', strtotime($data['fecha_emision'])), 0, 1, 'C');

// Código
$pdf->SetY(160);
$pdf->SetFont('helvetica', 'I', 10);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 6, 'Código de verificación: '.$data['codigo'], 0, 1, 'C');

// Firma
$pdf->SetY(175);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 6, '________________________________', 0, 1, 'C');
$pdf->Cell(0, 6, 'Academia Agrícola de Colombia', 0, 1, 'C');

$pdf->Output('Certificado_'.$codigo.'.pdf', 'I');
?>
