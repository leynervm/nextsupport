<?php

if (isset($_GET["filename"])) {

    $filename = $_GET["filename"];

    if (file_exists("CDR/" . $filename)) {

        //LA URL DEL ARCHIVO DEBE SER CON CONEXION FTP EN POCAS PALABRAS /home/userFTP/carpeta/documento
        $nombre_fichero = 'CDR/' . $filename;
        $fichero_texto = fopen('CDR/' . $filename, "r");
        $contenido_fichero = fread($fichero_texto, filesize($nombre_fichero));

        header('Content-Type: text/xml');
        header("Content-Disposition:attachment ; filename=" . $filename);
        header("Cache-Control: no-store, no-cache, must-revalidate");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        echo $contenido_fichero;
    } 
    else {
        echo "NO EXISTE";
    }
} 
else if (isset($_GET["filenameXML"])) {

    $filename = $_GET["filenameXML"];
    $code = substr($filename, 12, 2);
    $ruta = "";

    if ($code == "01") {
        $ruta = "facturas-firmadas/";
    } 
    else if ($code == "03") {
        $ruta = "boletas-firmadas/";
    } 
    else {
        $ruta = "nota-credito/firmadas/";
    }

    $nombre_fichero = $ruta . $filename. ".xml";
    $fichero_texto = fopen($ruta . $filename. ".xml", "r");
    $contenido_fichero = fread($fichero_texto, filesize($nombre_fichero));

    header('Content-Type: text/xml');
    header("Content-Disposition:attachment ; filename=" . $filename. ".xml");
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");

    echo $contenido_fichero;
}
