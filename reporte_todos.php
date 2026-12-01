<?php
require(__DIR__ . '/fpdf/fpdf/fpdf.php');
include_once __DIR__ . "/model/conexion.php";

$sentencia = $bd->query("SELECT * FROM persona");
$personas = $sentencia->fetchAll(PDO::FETCH_OBJ);

$pdf = new FPDF('L','mm','A4'); // Horizontal para que quepa todo
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Reporte General de Alumnos',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(255,193,7);
$pdf->Cell(15,8,'#',1,0,'C',true);
$pdf->Cell(60,8,'Nombre',1,0,'C',true);
$pdf->Cell(15,8,'Edad',1,0,'C',true);
$pdf->Cell(30,8,'Signo',1,0,'C',true);
$pdf->Cell(15,8,'C1',1,0,'C',true);
$pdf->Cell(15,8,'C2',1,0,'C',true);
$pdf->Cell(15,8,'C3',1,0,'C',true);
$pdf->Cell(25,8,'Promedio',1,0,'C',true);
$pdf->Cell(30,8,'Estado',1,1,'C',true);

$pdf->SetFont('Arial','',10);
foreach($personas as $dato){
    $promedio = ($dato->calificacion1 + $dato->calificacion2 + $dato->calificacion3)/3;
    $estado = $promedio < 7 ? 'REPROBADO' : 'APROBADO';
    
    if($promedio < 7){
        $pdf->SetFillColor(248,215,218);
    } else {
        $pdf->SetFillColor(212,237,218);
    }

    $pdf->Cell(15,8,$dato->codigo,1,0,'C',true);
    $pdf->Cell(60,8,utf8_decode($dato->nombre),1,0,'',true);
    $pdf->Cell(15,8,$dato->edad,1,0,'C',true);
    $pdf->Cell(30,8,utf8_decode($dato->signo),1,0,'C',true);
    $pdf->Cell(15,8,$dato->calificacion1,1,0,'C',true);
    $pdf->Cell(15,8,$dato->calificacion2,1,0,'C',true);
    $pdf->Cell(15,8,$dato->calificacion3,1,0,'C',true);
    $pdf->Cell(25,8,round($promedio,1),1,0,'C',true);
    $pdf->Cell(30,8,$estado,1,1,'C',true);
}
$pdf->Output();
?>