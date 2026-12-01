<?php
require __DIR__. '/model/conexion.php';
$tabla = $_GET['tabla']?? 'persona';
$id = $_GET['id']?? null;
if ($id === null || $id === '') { http_response_code(400); exit('Falta el parámetro id'); }
$tables = array_map(fn($r) => (string)$r[0], $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM));
if (!in_array($tabla, $tables, true)) { http_response_code(400); exit('La tabla no existe'); }
$pk = getPrimaryKey($pdo, $tabla);
if ($pk === null) { http_response_code(400); exit('No tiene clave primaria'); }
$sql = 'SELECT * FROM '. quoteIdentifier($tabla). ' WHERE '. quoteIdentifier($pk). ' = :id LIMIT 1';
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row === false) { http_response_code(404); exit('No se encontró el registro'); }
$xml = new XMLWriter();
$xml->openMemory();
$xml->setIndent(true);
$xml->startDocument('1.0', 'UTF-8');
$xml->startElement('database');
$xml->writeAttribute('name', $db?? 'crud');
$xml->writeAttribute('mode', 'single');
$xml->startElement('table');
$xml->writeAttribute('name', $tabla);
xmlWriteRow($xml, $row);
$xml->endElement();
$xml->endElement();
$xml->endDocument();
header('Content-Type: application/xml; charset=UTF-8');
header('Content-Disposition: attachment; filename="'. $tabla. '_registro_'. $id. '.xml"');
echo $xml->outputMemory();