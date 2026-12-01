<?php
require(__DIR__ . '/fpdf/fpdf/fpdf.php');
include_once __DIR__ . "/model/conexion.php";

$sentencia = $bd->query("SELECT * FROM persona");
$personas = $sentencia->fetchAll(PDO::FETCH_OBJ);

$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Grafica General de Promedios',0,1,'C');
$pdf->Ln(10);

if(count($personas) == 0) die("No hay datos");

$x_inicio = 20;
$y_base = 120;
$altura_max = 70;
$ancho_barra = 10;
$espacio = 6;

// Ejes
$pdf->Line($x_inicio-5, $y_base-$altura_max, $x_inicio-5, $y_base);
$pdf->Line($x_inicio-5, $y_base, 280, $y_base);

// Escala Y
$pdf->SetFont('Arial','',8);
for($i=0; $i<=10; $i+=2){
    $y = $y_base - ($i * $altura_max / 10);
    $pdf->SetXY(5, $y-2);
    $pdf->Cell(10,4,$i,0,0,'R');
    $pdf->Line($x_inicio-7, $y, $x_inicio-5, $y);
}

$x = $x_inicio;
foreach($personas as $dato){
    $promedio = ($dato->calificacion1 + $dato->calificacion2 + $dato->calificacion3)/3;
    $altura = ($promedio * $altura_max / 10);
    $y_barra = $y_base - $altura;

    if($promedio < 7) $pdf->SetFillColor(220,53,69);
    else $pdf->SetFillColor(25,135,84);

    $pdf->Rect($x, $y_barra, $ancho_barra, $altura, 'DF');
    
    // Valor
    $pdf->SetXY($x-2, $y_barra-5);
    $pdf->Cell($ancho_barra+4,4,round($promedio,1),0,0,'C');
    
    // Nombre cortado
    $pdf->SetXY($x-5, $y_base+1);
    $pdf->Cell(20,4,substr(utf8_decode($dato->nombre),0,8),0,0,'C', false, 0, '', '', true, 0, false, true, 0, 'C');

    $x += $ancho_barra + $espacio;
    if($x > 270){ // si ya no caben, nueva pagina
        $pdf->AddPage();
        $x = $x_inicio;
        $pdf->Line($x_inicio-5, $y_base-$altura_max, $x_inicio-5, $y_base);
        $pdf->Line($x_inicio-5, $y_base, 280, $y_base);
    }
}

$pdf->Output();
?>