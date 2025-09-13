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

$params = array( 
        'rucComprobante' => '20538954099', 
        'tipoComprobante' => '01',
        'serieComprobante' => 'F002',
        'numeroComprobante' => '00000013'
    ); 

    $client = new SoapClient($sunatConsultas, [ 
        'cache_wsdl' => WSDL_CACHE_NONE, 
        'trace' => TRUE , 
        // 'soap_version' => SOAP_1_1 
    ]); 

    $client->__setSoapHeaders([$headers]); 
    $fcs = $client->__getFunctions();

    $client->getStatus($params);

    $status = $client->__getLastResponse();


    $NomArch = '20538954099-03-B002-00000012';
    //Descargamos el Archivo Response
    $archivo = fopen($destination_dir.'R-'.$NomArch.'.xml','w+');
    fputs($archivo,$status);
    fclose($archivo); 

    $estado = $client->getStatus($params);


    $result = array(
        'statusCode' => $estado->status->statusCode,
        'statusMessage' => $estado->status->statusMessage
    );

    print_r($result);
    // print_r($estado);
    // print_r($status);
    // print_r($client);


// $service='https://e-factura.sunat.gob.pe/ol-it-wsconscpegem/billConsultService?wsdl';
//    $user='20538954099NEXTSOPO';
//    $pass='Next2021';
//    $headers = new CustomHeaders($user, $pass); 

//    $parametros=array(
//       'cache_wsdl' => WSDL_CACHE_NONE, 
//       'trace' => TRUE , 
//       // 'soap_version' => SOAP_1_1
//    );

//    $client = new SoapClient($service, $parametros ); 
//    $client->__setSoapHeaders($headers); 

//    $estado = $client->getStatusCdr(
//       array(
//          'rucComprobante' => '20538954099',
//          'tipoComprobante' => '01',
//          'serieComprobante' => 'F002',
//          'numeroComprobante' => '00000005'
//          )
//       );
//    $cdr = $estado->statusCdr;




   // echo $cdr->statusCode;
   // print_r($status);
    
?>


