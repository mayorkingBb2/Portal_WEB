<?php
require(__DIR__ . '/fpdf/fpdf/fpdf.php');
include_once __DIR__ . "/model/conexion.php";

if(!isset($_GET['codigo'])) die("No se recibió el código");
$codigo = $_GET['codigo'];

$sentencia = $bd->prepare("SELECT * FROM persona WHERE codigo = ?");
$sentencia->execute([$codigo]);
$persona = $sentencia->fetch(PDO::FETCH_OBJ);
if(!$persona) die("No se encontró");

$promedio = ($persona->calificacion1 + $persona->calificacion2 + $persona->calificacion3) / 3;

$pdf = new FPDF();
$pdf->AddPage();

// Titulo
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Reporte Individual - ' . utf8_decode($persona->nombre),0,1,'C');
$pdf->Ln(5);

// Tabla de datos
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(255, 193, 7);
$pdf->Cell(0,8,'Datos del alumno',1,1,'C',true);
$pdf->SetFont('Arial','',11);
$pdf->Cell(40,8,'Codigo',1,0); $pdf->Cell(150,8,$persona->codigo,1,1);
$pdf->Cell(40,8,'Nombre',1,0); $pdf->Cell(150,8,utf8_decode($persona->nombre),1,1);
$pdf->Cell(40,8,'Promedio',1,0); $pdf->Cell(150,8,round($promedio,1),1,1);

$pdf->Ln(12);
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,10,'Grafica de calificaciones',0,1,'C');

// ----- GRAFICA DE BARRAS -----
$pdf->SetFont('Arial','',10);
$calificaciones = [
    'C1' => $persona->calificacion1,
    'C2' => $persona->calificacion2,
    'C3' => $persona->calificacion3
];

$x = 30; // posicion inicial X
$y_base = 130; // base de la grafica (donde termina)
$ancho_barra = 25;
$espacio = 30;
$altura_max = 60; // 10 de calificacion = 60mm de alto

// Eje
$pdf->Line($x-5, $y_base-60, $x-5, $y_base); // Y
$pdf->Line($x-5, $y_base, $x+120, $y_base); // X

// Etiquetas del eje Y (0 a 10)
for($i=0; $i<=10; $i+=2){
    $y = $y_base - ($i * $altura_max / 10);
    $pdf->SetXY(10, $y-3);
    $pdf->Cell(10,6,$i,0,0,'R');
    $pdf->Line($x-7, $y, $x-5, $y);
}

foreach($calificaciones as $nombre => $valor){
    $altura = ($valor * $altura_max / 10);
    $y_barra = $y_base - $altura;

    // Color: rojo si <7 verde si >=7
    if($valor < 7){
        $pdf->SetFillColor(220,53,69);
    } else {
        $pdf->SetFillColor(25,135,84);
    }

    $pdf->Rect($x, $y_barra, $ancho_barra, $altura, 'DF');
    
    // Valor arriba de la barra
    $pdf->SetXY($x, $y_barra-7);
    $pdf->Cell($ancho_barra,6,$valor,0,0,'C');
    
    // Nombre abajo
    $pdf->SetXY($x, $y_base+2);
    $pdf->Cell($ancho_barra,6,$nombre,0,0,'C');

    $x += $ancho_barra + $espacio;
}

// Promedio como linea punteada
$y_prom = $y_base - ($promedio * $altura_max / 10);
$pdf->SetDrawColor(255,193,7);
$pdf->SetLineWidth(0.8);
$pdf->Line(25, $y_prom, 145, $y_prom);
$pdf->SetXY(145, $y_prom-3);
$pdf->SetFont('Arial','B',9);
$pdf->Cell(20,6,'Prom: '.round($promedio,1));

$pdf->Output();
?>