<?php


// header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set("America/Lima");
include('../supportnext2021/conexion.php');
require("include/pclzip.lib.php");
require("soapClient.php");

$json = array();
$NomArch = "";
$carpeta = "";
$destination_dir = "consultas/";
// $NomArch = '20538954099-03-B002-1';
$filename  = '20538954099-01-F002-00000013.zip';
$filename1 = '20538954099-01-F002-00000013.xml';

$params = array( 
    'rucComprobante' => '20538954099', 
    'tipoComprobante' => '01',
    'serieComprobante' => 'F002',
    'numeroComprobante' => '430'
); 


$sunatConsultas ='https://e-factura.sunat.gob.pe/ol-it-wsconscpegem/billConsultService?wsdl';
// $sunatConsultas   = 'wsdl-sunat/billConsultService.wsdl';
 
$client = new SoapClient($sunatConsultas, [ 
        'cache_wsdl' => WSDL_CACHE_NONE, 
        'trace' => TRUE , 
        // 'soap_version' => SOAP_1_1 
    ]); 

$client->__setSoapHeaders([$headers]); 

// print_r($client);
// die();

$getStatusResponse  = $client->getStatus($params); 
$getStatusCdrResponse  = $client->getStatusCdr($params);

print_r($getStatusResponse);
echo "</br></br>";
print_r($getStatusCdrResponse);

// isset($getStatusCdrResponse->statusCdr->content) ? file_put_contents($destination_dir . $filename, $getStatusCdrResponse->statusCdr->content) : '';

if (isset($getStatusCdrResponse->statusCdr->content)) {
    
    file_put_contents($destination_dir . 'R-'.$filename, $getStatusCdrResponse->statusCdr->content);

    if (file_exists($destination_dir.'R-'.$filename)) {

        $archive = new PclZip($destination_dir.'R-'.$filename);

        if ($archive->extract(PCLZIP_OPT_PATH, $destination_dir)==0) { 
            die("Error al descomprimir Zip : ".$archive->errorInfo(true)); 
        }
        else{

            if (file_exists($destination_dir.'R-'.$filename1)) {

                $xml = file_get_contents($destination_dir.'R-'.$filename1);
                $DOM = new DOMDocument('1.0', 'utf-8');
                $DOM->preserveWhiteSpace = FALSE;
                $DOM->loadXML($xml);

                // Obteniendo Codigo de Respuesta.
                $DocXML = $DOM->getElementsByTagName('ResponseCode');
                $responseCode = $DocXML->item(0)->nodeValue;

                // Obteniendo descripcion.
                $DocXML = $DOM->getElementsByTagName('Description');
                $descripcion = $DocXML->item(0)->nodeValue;

                $DocXML = $DOM->getElementsByTagName('Note');
                $NotesLength = $DocXML->length;
                $observaciones = array();

                if ($NotesLength > 0) {
                    
                    $j = 0;
                    foreach($DocXML as $Nodo){
                        // $observaciones =  $Nodo->nodeValue;
                        array_push($observaciones, $Nodo->nodeValue);
                        $j++;      
                    }


                }
            }
            else{
                echo "XML not found";
            }
        }
    }

}
else{
    $filename = '';
}

 $result = array(
    'statusCode' => $getStatusCdrResponse->statusCdr->statusCode,
    'statusMessage' => $getStatusCdrResponse->statusCdr->statusMessage,
    'cdr' => 'R-'.$filename
);

// print_r ($result);
echo "</br></br>";


$constanciaCdrSunat = $getStatusCdrResponse ->statusCdr->statusCode;
$statusCodeSunat = $getStatusResponse ->status->statusCode ;

if ($constanciaCdrSunat == "0004") {

    if (!$descripcion == null) {
        $descripcion = "</br><b>Estado del Comprobante : </b>" . $descripcion;
    }
    else{
        $descripcion = "";
    }

    if (count($observaciones) > 0) {
        $notes = "</br><b>Observaciones : </b>" ;
        $lista = '<ul>';

        foreach ($observaciones as $dato){
            $lista = $lista .'<li>' . $dato . '</li>';
            // print_r($dato);
        }
        $lista = $lista . '</ul>';
        $notes = $notes . $lista;
    }
    else{
        $notes = "";
    }
    

    print_r("<b>Codigo: </b>".$getStatusCdrResponse ->statusCdr->statusCode .  "</br><b>Mensaje: </b>" . $getStatusCdrResponse ->statusCdr->statusMessage .  $descripcion . $notes. "</br><b>CDR: </b>" . 'R-'.$filename);
 
}
else{

    print_r("<b>Codigo: </b>".$getStatusCdrResponse ->statusCdr->statusCode .  "</br><b>Mensaje: </b>" . $getStatusCdrResponse ->statusCdr->statusMessage);

    // print_r("<b>Codigo:</b>".$getStatusResponse ->status->statusCode . "</br><b>Mensaje:</b>". $getStatusResponse ->status->statusMessage);
}

?>