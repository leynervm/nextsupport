<?php

ini_set('soap.wsdl_cache_enabled',0);
ini_set('soap.wsdl_cache_ttl',0);

// header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set("America/Lima");
include('../supportnext2021/conexion.php');
require("include/pclzip.lib.php");
require("soapClient.php");

$json = array();
$NomArch = "";
$carpeta = "";
$destination_dir = "CDR/";

if (isset($_POST['filename'])) {

   $filename = ($_POST['filename']);
   $NomArch = $filename;
   $codigoDoc = substr($NomArch,12,2);
   $rucComprobante = substr($NomArch,0,11);
   $serieComprobante = substr($NomArch,15,4);
   $numeroComprobante = substr($NomArch,20,8);

   $carpeta = $codigoDoc == "01" ? "facturas-firmadas/" : "boletas-firmadas/";

   if (file_exists($carpeta.$NomArch.'.xml')) {

        try {


                $params = array( 
                    'fileName' => $NomArch.'.zip', 
                    'contentFile' => file_get_contents($carpeta.$NomArch.'.zip')
                ); 

                // $client = new SoapClient($serviceSunat, array("trace" => true, 'exceptions' => 1));

                $client = new SoapClient($serviceSunat, [ 
                    'cache_wsdl' => WSDL_CACHE_NONE, 
                    'trace' => TRUE ,
                    // 'soap_version' => SOAP_1_1 
                ]);
                // print_r($client->__getTypes());

                $client->__setSoapHeaders([$headers]); 
                // $fcs = $client->__getFunctions();
                $client->sendBill($params);

            
                if ($client->__getLastResponse()){

                    $status = $client->__getLastResponse();

                   
                    //Descargamos el Archivo Response
                    $archivo = fopen($destination_dir.'C'.$NomArch.'.xml','w+');
                    fputs($archivo,$status);
                    fclose($archivo);

                    /*LEEMOS EL ARCHIVO XML*/
                    $xml = simplexml_load_file($destination_dir.'C'.$NomArch.'.xml'); 
                    
                    foreach ($xml->xpath('//applicationResponse') as $response){ }

                    /*AQUI DESCARGAMOS EL ARCHIVO CDR(CONSTANCIA DE RECEPCIÓN)*/
                    $cdr = base64_decode($response);
                    $archivo = fopen($destination_dir.'R-'.$NomArch.'.zip','w+');
                    fputs($archivo,$cdr);
                    fclose($archivo);
                    chmod($destination_dir.'R-'.$NomArch.'.zip', 0777);

                    $archive = new PclZip($destination_dir.'R-'.$NomArch.".zip");

                    if ($archive->extract(PCLZIP_OPT_PATH, $destination_dir)==0) {
                        
                        die("Error : ".$archive->errorInfo(true)); 
                    }
                    else{
                        // $zip->create($sourcePathname ,  PCLZIP_OPT_REMOVE_PATH ,  'firmados');
                        chmod($destination_dir.'R-'.$NomArch.'.xml', 0777);

                        /*Eliminamos el Archivo Response*/
                        unlink($destination_dir.'C'.$NomArch.'.xml');

                        $descripcion = updateStatus($destination_dir.'R-'.$filename.'.xml', $serieComprobante. "-" . $numeroComprobante);

                        if ($descripcion == false) {

                            die('Error al actualizar estado del documento electrónico, intente nuevamente');

                        }
                        else {

                           $json = array('success'=>true,'Resultado'=>$descripcion);

                        }
                        
                    }
                }
            
        }
        catch (SoapFault $fault) {
            // trigger_error("SOAP Fault: (faultcode: {$fault->faultcode}, faultstring: {$fault->faultstring})", E_USER_ERROR);
            // die("SOAP Fault:<br />fault code: {$fault->faultcode}, fault string: {$fault->faultstring}");
            // echo($fault->getTraceAsString());

            $codeError = trim(substr($fault->faultcode,-4));


            if ($codeError == "1033") {
                
                if ( file_exists($destination_dir.'R-'.$filename.'.xml') ) {

                    $descripcion = updateStatus($destination_dir.'R-'.$filename.'.xml', $serieComprobante. "-" . $numeroComprobante);

                    if ($descripcion == false) {

                        die('Error al actualizar estado del documento electrónico, intente nuevamente');

                    }
                    else {

                        $json = array('success'=>true,'Resultado'=>$descripcion);

                    }

                }
                else {


                    $paramsCDR = array( 
                        'rucComprobante' => $rucComprobante, 
                        'tipoComprobante' => $codigoDoc,
                        'serieComprobante' => $serieComprobante,
                        'numeroComprobante' => $numeroComprobante
                    ); 

                    $client = new SoapClient($sunatConsultas, [ 
                        'cache_wsdl' => WSDL_CACHE_NONE, 
                        'trace' => TRUE , 
                            // 'soap_version' => SOAP_1_1 
                    ]); 

                    $client->__setSoapHeaders([$headers]); 
                    $getStatusCdrResponse  = $client->getStatusCdr($paramsCDR);


                    if (isset($getStatusCdrResponse->statusCdr->content)) {


                        file_put_contents($folder_CDR . 'R-'.$filename. '.zip', $getStatusCdrResponse->statusCdr->content);

                        $archive = new PclZip($folder_CDR.'R-'.$filename. '.zip');

                        if ($archive->extract(PCLZIP_OPT_PATH, $folder_CDR)==0) { 
                            die("Error al descomprimir Zip : ".$archive->errorInfo(true)); 
                        }
                        else{

                            if (file_exists($folder_CDR.'R-'.$filename. '.xml')) {
                                        
                                $descripcion = updateStatus($destination_dir.'R-'.$filename.'.xml', $serieComprobante. "-" . $numeroComprobante);

                                if ($descripcion == false) {

                                    die('Error al actualizar estado del documento electrónico');

                                }
                                else {

                                   $json = array('success'=>true,'Resultado'=>$descripcion);

                                }
                            
                            }
                            else{
                                
                                die('Error al Extraer CDR - [ '. $codeCdr . ' : '. $getStatusCdrResponse->statusCdr->statusMessage . ' ]');

                            }
                        }

                    }
                    else {

                        $json = array('success'=>false,'Resultado'=> 'No se pudo obtener el CDR - [ '. $codeCdr . ' : '. $getStatusCdrResponse->statusCdr->statusMessage . ' ]');

                    }

                }
            }
            else {

                if (file_exists($carpeta.$NomArch.'.xml')) {
                    unlink($carpeta.$NomArch.'.xml');

                }
                
                if (file_exists($carpeta.$NomArch.'.zip')) {

                    unlink($carpeta.$NomArch.'.zip');
                }

                $json = array('success' => false, 'Resultado' => substr($fault->faultcode,-4). " : ". $fault->faultstring );  

            }

                

            //  echo "Código : " . substr($fault->faultcode,-4) ."</br>". $fault->faultstring ;
            
            // echo $fault->faultcode . " - " .$fault->faultstring ;
            // print_r($fault->getTrace());

            

              
            
        }
        
    }
    else{

        $json=array('success' => 3,'descripcion'=>'No existe el archivo');
    }

     echo json_encode($json);

}


function updateStatus( $filenameXML, $serie_completa ){

    date_default_timezone_set("America/Lima");
    include('../supportnext2021/conexion.php');

    $xml = file_get_contents($filenameXML);

    $DOM = new DOMDocument('1.0', 'utf-8');
    $DOM->preserveWhiteSpace = FALSE;
    $DOM->loadXML($xml);

    // Obteniendo Codigo de Respuesta.
    $DocXML = $DOM->getElementsByTagName('ResponseCode');
    $responseCode = $DocXML->item(0)->nodeValue;

    // Obteniendo descripcion.
    $DocXML = $DOM->getElementsByTagName('Description');
    $descripcion = $DocXML->item(0)->nodeValue;

    // Obteniendo serie.
    $DocXML = $DOM->getElementsByTagName('ReferenceID');
    $serie = $DocXML->item(0)->nodeValue;

    $consulta = "UPDATE DOCUMENTACION_SOPORTE SET estado = '$responseCode', notas = '$descripcion' WHERE SERIE_COMPLETA ='$serie_completa'";
    

    if (!pg_connection_busy()) {
        pg_send_query($conexion,$consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if (strlen($error) > 0 ) {

        return false;

    }
    else {

        return $descripcion;
    }
}


?>