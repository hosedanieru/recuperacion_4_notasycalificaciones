<?php
require_once 'functions.php';
require('fpdf/fpdf.php');

$notas = fetchAll("SELECT e.nombre as estudiante, c.nombre as curso, n.nota
                   FROM notas n
                   JOIN estudiantes e ON n.estudiante_id=e.id
                   JOIN cursos c ON n.curso_id=c.id
                   ORDER BY e.nombre");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Boletin de Notas',0,1,'C');

$pdf->SetFont('Arial','B',10);
$pdf->Cell(60,8,'Estudiante',1);
$pdf->Cell(60,8,'Curso',1);
$pdf->Cell(40,8,'Nota',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
foreach($notas as $n){
  $pdf->Cell(60,8,$n['estudiante'],1);
  $pdf->Cell(60,8,$n['curso'],1);
  $pdf->Cell(40,8,$n['nota'],1,0,'C');
  $pdf->Ln();
}

$pdf->Output('D','boletin.pdf');
