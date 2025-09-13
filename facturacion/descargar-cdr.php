<?php

include("../supportnext2021/conexion.php");
require("include/pclzip.lib.php");
require("soapClient.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();

if (isset($_SESSION['usuario_next21'])) {

    if (time() - $_SESSION['next_time'] > $tiempo_session) {
        session_unset();
        session_destroy();
        $json = array('success' => "login");
        echo json_encode($json);
        die();
    }
    else{
    	
    	$_SESSION['next_time'] = time();
    }
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


if (isset($_POST['serieComprobante'])) {

	$rucComprobante = ($_POST['rucComprobante']);
    $tipoComprobante = ($_POST['tipoComprobante']);
    $serieComprobante = ($_POST['serieComprobante']);
    $numeroComprobante = ($_POST['numeroComprobante']);

    $folder_CDR = 'CDR/';
	$filename  = $rucComprobante . '-'.$tipoComprobante.'-'. $serieComprobante . '-'. $numeroComprobante;

    try {
    	if (file_exists($folder_CDR . 'R-' . $filename . '.xml')) {

   			// $zip = 'R-'. $filename . '.zip';
			// header("Content-disposition: attachment; filename=$zip");
			// header("Content-type: application/zip");
			// readfile($folder_CDR . $zip);
			$json = array('success' => true, 'filename' => 'R-' . $filename . '.xml');
    	}
    	else{

			$params = array( 
				   'rucComprobante' => $rucComprobante, 
				   'tipoComprobante' => $tipoComprobante,
				   'serieComprobante' => $serieComprobante,
				   'numeroComprobante' => $numeroComprobante
			); 

			$client = new SoapClient($sunatConsultas, [ 
			        'cache_wsdl' => WSDL_CACHE_NONE, 
			        'trace' => TRUE , 
			        // 'soap_version' => SOAP_1_1 
			    ]); 

			$client->__setSoapHeaders([$headers]); 
			$getStatusCdrResponse  = $client->getStatusCdr($params);

			if (isset($getStatusCdrResponse->statusCdr->statusCode)) {

				$codeCdr = $getStatusCdrResponse->statusCdr->statusCode;

				if ($codeCdr == "0127") {
					$json = array('success' => $codeCdr, 'mensaje' => 'Para obtener el CDR, debe estar emitido a la Sunat - [ '.  $codeCdr . ' : '. $getStatusCdrResponse->statusCdr->statusMessage . ' ]');
				}
				else{
					if (isset($getStatusCdrResponse->statusCdr->content)) {
					
						file_put_contents($folder_CDR . 'R-'.$filename. '.zip', $getStatusCdrResponse->statusCdr->content);

						$archive = new PclZip($folder_CDR.'R-'.$filename. '.zip');

				        if ($archive->extract(PCLZIP_OPT_PATH, $folder_CDR)==0) { 
				            die("Error al descomprimir Zip : ".$archive->errorInfo(true)); 
				        }
		        		else{

				            if (file_exists($folder_CDR.'R-'.$filename. '.xml')) {
				            	
				            	$json = array('success' => true, 'filename' => 'R-'.$filename . '.xml');
				            	
							}
							else{
								
								$json = array('success' => 2, 'mensaje' => 'Error al Extraer CDR - [ '. $codeCdr . ' : '. $getStatusCdrResponse->statusCdr->statusMessage . ' ]');
							}
						}
					}
					else{
						$json = array('success' => 2, 'mensaje' => 'No se pudo obtener el CDR - [ '. $codeCdr . ' : '.  $getStatusCdrResponse->statusCdr->statusMessage . ' ]');
					}
				}
			}
			else{
				$json = array('success' => 2, 'mensaje' => 'No se pudo consultar el CDR' );
			}
    	}

    	echo json_encode($json);

    }
    catch (Exception $e) {
    	echo 'Excepción capturada: ',  $e->getMessage(), "\n";
    }
}
else if ( isset($_POST['fileXML'])) {

	$filename = $_POST['fileXML'];
	$code = substr($filename, 12,2);
	$ruta = "";

	if ( $code == "01") {
		$ruta = "facturas-firmadas/";
	}
	else if ( $code == "03") {
		$ruta = "boletas-firmadas/";
	}
	else {
		$ruta = "nota-credito/firmadas/";
	}

	if (file_exists($ruta . $filename . ".xml")) {

		$json = array('success' => true, 'mensaje' => 'Si existe archivo XML', 'filename' => $filename);
	}
	else {
		$json = array('success' => true, 'mensaje' => 'No existe el archivo XML');
	}

	echo json_encode($json);

}

?>