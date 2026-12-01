<?php

// ============================================================
// 1. INCLUIR EL ARCHIVO DE CONEXIÓN A LA BASE DE DATOS
// ============================================================

// require: carga otro archivo PHP y detiene la ejecución si no
// puede encontrarlo o si ocurre un error al incluirlo.
//
// __DIR__: constante mágica que contiene la ruta de la carpeta
// donde se encuentra este archivo PHP.
//
// conexion.php debe definir, entre otras cosas:
// $pdo  = conexión PDO con MySQL.
// $db   = nombre de la base de datos.
// También debe proporcionar las funciones:
// quoteIdentifier() y xmlWriteRow().
//
// Ejemplo:
// require __DIR__ . '/conexion.php';

require __DIR__. '/model/conexion.php';


// ============================================================
// 2. CREAR EL OBJETO QUE CONSTRUIRÁ EL DOCUMENTO XML
// ============================================================

// new XMLWriter(): crea un objeto de la clase XMLWriter.
// Esta clase permite construir documentos XML de forma segura,
// escapando caracteres especiales en los valores de texto.
//
// XML significa Extensible Markup Language y permite representar
// información mediante etiquetas organizadas jerárquicamente.

$xml = new XMLWriter();


// ============================================================
// 3. PREPARAR LA GENERACIÓN DEL XML EN MEMORIA
// ============================================================

// openMemory(): indica que el XML se construirá en memoria RAM.
// El documento se podrá recuperar posteriormente como una cadena
// de texto mediante outputMemory().

$xml->openMemory();


// setIndent(true): activa la indentación automática.
// Esto agrega espacios y saltos de línea para facilitar la lectura
// del documento XML generado.

$xml->setIndent(true);


// setIndentString('  '): establece dos espacios como indentación
// por cada nivel de anidamiento del documento XML.

$xml->setIndentString('  ');


// ============================================================
// 4. INICIAR EL DOCUMENTO XML
// ============================================================

// startDocument(): escribe la declaración XML.
//
// '1.0': versión de XML.
// 'UTF-8': codificación de caracteres que permite representar
// correctamente letras acentuadas y otros caracteres Unicode.

$xml->startDocument('1.0', 'UTF-8');


// ============================================================
// 5. CREAR EL ELEMENTO RAÍZ DEL DOCUMENTO
// ============================================================

// startElement('database'): crea la etiqueta raíz <database>.
//
// Todas las tablas exportadas estarán contenidas dentro de ella.

$xml->startElement('database');


// writeAttribute(): agrega un atributo al elemento actual.
//
// name: almacena el nombre de la base de datos exportada.
// $db: variable que debe contener el nombre de esa base de datos.
//
// Ejemplo de resultado:
// <database name="crud">

$xml->writeAttribute('name', $db);


// Agrega el atributo mode="full" para indicar que la exportación
// representa el contenido completo de la base de datos.
//
// Este atributo es una etiqueta descriptiva del archivo;
// no ejecuta por sí mismo ninguna operación de respaldo.

$xml->writeAttribute('mode', 'full');


// ============================================================
// 6. OBTENER LA LISTA DE TABLAS DE MYSQL
// ============================================================

// query(): ejecuta directamente una consulta SQL.
//
// SHOW TABLES: instrucción de MySQL que devuelve las tablas
// existentes en la base de datos seleccionada en la conexión.
//
// fetchAll(PDO::FETCH_NUM): recupera todas las filas del resultado
// como arreglos numéricos.
//
// Ejemplo de $tables:
// [
//     [0 => 'persona'],
//     [0 => 'usuarios'],
//     [0 => 'calificaciones']
// ]

$tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM);


// ============================================================
// 7. RECORRER TODAS LAS TABLAS ENCONTRADAS
// ============================================================

// foreach: recorre cada elemento del arreglo $tables.
//
// $item: representa la fila correspondiente a una tabla.
//
// En cada repetición se procesará una tabla diferente.

foreach ($tables as $item) {

    // Obtiene el nombre de la tabla.
    //
    // $item[0] contiene el primer valor de la fila devuelta
    // por SHOW TABLES.
    //
    // (string): convierte el valor a una cadena de texto.

    $table = (string)$item[0];


    // --------------------------------------------------------
    // 8. CREAR EL ELEMENTO XML PARA LA TABLA ACTUAL
    // --------------------------------------------------------

    // Crea una etiqueta <table> dentro de <database>.

    $xml->startElement('table');


    // Añade el atributo name con el nombre de la tabla actual.
    //
    // Ejemplo:
    // <table name="persona">

    $xml->writeAttribute('name', $table);


    // --------------------------------------------------------
    // 9. CONSULTAR TODOS LOS REGISTROS DE LA TABLA
    // --------------------------------------------------------

    // SELECT *: solicita todas las columnas de cada registro.
    //
    // FROM: indica la tabla de origen.
    //
    // quoteIdentifier($table): función auxiliar que debe delimitar
    // correctamente el identificador SQL de la tabla.
    //
    // No es lo mismo delimitar un identificador SQL que escapar
    // un valor de texto. Esta función debe estar implementada
    // correctamente en conexion.php.
    //
    // query(): ejecuta la consulta y devuelve un objeto PDOStatement.
    //
    // Ejemplo de consulta:
    // SELECT * FROM `persona`

    $rows = $pdo->query(
        'SELECT * FROM ' . quoteIdentifier($table)
    );


    // --------------------------------------------------------
    // 10. RECUPERAR Y EXPORTAR CADA REGISTRO
    // --------------------------------------------------------

    // while: repite las instrucciones mientras existan registros.
    //
    // fetch(PDO::FETCH_ASSOC): obtiene un registro por iteración
    // y lo devuelve como arreglo asociativo.
    //
    // Las claves del arreglo son los nombres de las columnas.
    //
    // Ejemplo:
    // [
    //     'codigo' => 1,
    //     'nombre' => 'Ana',
    //     'edad' => 20,
    //     'signo' => 'Leo'
    // ]

    while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {

        // xmlWriteRow(): función auxiliar definida en conexion.php.
        //
        // Recibe:
        // 1. El objeto XMLWriter que construye el documento.
        // 2. El arreglo asociativo del registro actual.
        //
        // Esta función debe convertir las columnas y sus valores
        // en elementos XML.
        //
        // Su estructura exacta depende de cómo esté implementada.

        xmlWriteRow($xml, $row);
    }


    // --------------------------------------------------------
    // 11. CERRAR EL ELEMENTO DE LA TABLA
    // --------------------------------------------------------

    // endElement(): cierra la etiqueta <table> que se abrió
    // al comenzar el procesamiento de la tabla actual.
    //
    // El comentario // table solo documenta qué etiqueta se cierra;
    // no forma parte del XML generado.

    $xml->endElement(); // table

}


// ============================================================
// 12. CERRAR EL ELEMENTO RAÍZ Y FINALIZAR EL DOCUMENTO
// ============================================================

// Cierra la etiqueta raíz <database>.

$xml->endElement(); // database


// endDocument(): finaliza formalmente el documento XML.

$xml->endDocument();


// ============================================================
// 13. INDICAR AL NAVEGADOR QUE SE ENVIARÁ UN ARCHIVO XML
// ============================================================

// header(): envía encabezados HTTP al navegador.
//
// Content-Type: indica que el contenido es XML codificado en UTF-8.
// Debe enviarse antes de imprimir el contenido del documento.

header('Content-Type: application/xml; charset=UTF-8');


// Content-Disposition: attachment indica que el navegador debe
// tratar la respuesta como una descarga.
//
// preg_replace(): sustituye los caracteres no permitidos por "_"
// para formar un nombre de archivo más seguro.
//
// El nombre resultante tendrá una estructura similar a:
// respaldo_crud.xml

header(
    'Content-Disposition: attachment; filename="respaldo_' .
    preg_replace('/[^a-zA-Z0-9_-]/', '_', $db) .
    '.xml"'
);


// ============================================================
// 14. ENVIAR EL CONTENIDO XML AL NAVEGADOR
// ============================================================

// outputMemory(): recupera como cadena de texto todo el XML
// que XMLWriter construyó en memoria.
//
// echo: envía esa cadena en el cuerpo de la respuesta HTTP.
// El navegador recibe el documento y, debido al encabezado
// Content-Disposition, normalmente inicia su descarga.

echo $xml->outputMemory();

?>
