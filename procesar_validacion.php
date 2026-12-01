<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verificar si se subió un archivo sin errores
    if (isset($_FILES['archivoXML']) && $_FILES['archivoXML']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['archivoXML']['tmp_name'];
        
        // Habilitar el manejo de errores internos de libxml para capturar fallas detalladas
        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        // Cargar el archivo XML
        $cargarXML = $dom->load($fileTmpPath);

        if (!$cargarXML) {
            // El archivo no es un XML bien formado
            $errors = libxml_get_errors();
            $mensajeError = "";
            foreach ($errors as $error) {
                $mensajeError .= trim($error->message) . " ";
            }
            libxml_clear_errors();
            header("Location: validar_xml.php?resultado=invalido&msg=" . urlencode($mensajeError));
            exit();
        }

        // Leer el contenido para validaciones personalizadas del sistema
        $xmlString = file_get_contents($fileTmpPath);
        
        // Verificar si contiene elementos clave generados por tu sistema
        if (strpos($xmlString, '<persona>') === false && strpos($xmlString, '<?xml') === false) {
            header("Location: validar_xml.php?resultado=invalido&msg=" . urlencode("El XML no contiene la estructura de datos esperada del sistema."));
            exit();
        }

        // Si pasa todas las pruebas de forma exitosa
        header("Location: validar_xml.php?resultado=valido");
        exit();

    } else {
        header("Location: validar_xml.php?resultado=invalido&msg=" . urlencode("No se pudo cargar el archivo correctamente."));
        exit();
    }
} else {
    header("Location: validar_xml.php");
    exit();
}