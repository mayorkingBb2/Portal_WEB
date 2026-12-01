<?php
include_once "model/conexion.php";
$sentencia = $bd->query("SELECT * FROM persona");
$personas = $sentencia->fetchAll(PDO::FETCH_OBJ);

header('Content-Type: text/xml; charset=UTF-8');
header('Content-Disposition: attachment; filename="calificaciones.xml"');

$xml = new DOMDocument('1.0', 'UTF-8');
$xml->formatOutput = true;

$root = $xml->createElement('personas');
$xml->appendChild($root);

foreach($personas as $p){
    $promedio = ($p->calificacion1 + $p->calificacion2 + $p->calificacion3 + $p->calificacion4 + $p->calificacion5) / 5;

    $persona = $xml->createElement('persona');
    
    $persona->appendChild($xml->createElement('nombre', $p->nombre));
    $persona->appendChild($xml->createElement('edad', $p->edad));
    $persona->appendChild($xml->createElement('signo', $p->signo));
    $persona->appendChild($xml->createElement('calificacion1', $p->calificacion1));
    $persona->appendChild($xml->createElement('calificacion2', $p->calificacion2));
    $persona->appendChild($xml->createElement('calificacion3', $p->calificacion3));
    $persona->appendChild($xml->createElement('calificacion4', $p->calificacion4));
    $persona->appendChild($xml->createElement('calificacion5', $p->calificacion5));
    $persona->appendChild($xml->createElement('promedio', round($promedio,1)));
    
    // Para que pinte rojo/verde en el XML si quieres
    $estado = $promedio < 7 ? 'Reprobado' : 'Aprobado';
    $persona->appendChild($xml->createElement('estado', $estado));

    $root->appendChild($persona);
}

echo $xml->saveXML();
?>