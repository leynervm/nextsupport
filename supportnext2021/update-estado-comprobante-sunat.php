<?php 

include("conexion.php");
require("../facturacion/soapClient.php");
require("../facturacion/include/pclzip.lib.php"); 
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$isOk = true;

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


try {

    if (isset($_POST['arraySerie'])) {

		$array = json_decode($_POST['arraySerie'],true);
		$client = new SoapClient($sunatConsultas, [ 
		    'cache_wsdl' => WSDL_CACHE_NONE, 
		    'trace' => TRUE , 
		    // 'soap_version' => SOAP_1_1 
		]);

		$folder_CDR = '../facturacion/CDR/';

		$j = 1;
		$tot_actualizados = 0;
		$tot_fallidos = 0;
		$nombre = '';

		foreach ($array as $a){

			$filename = 'R-' . $a;
			$rucComprobante = substr($a,0,11);
    		$tipoComprobante = substr($a,12,2);
    		$serieComprobante = substr($a,-13,4);
    		$numeroComprobante = substr($a,-8,8);		

    		$params = array( 
				   'rucComprobante' => $rucComprobante, 
				   'tipoComprobante' => $tipoComprobante,
				   'serieComprobante' => $serieComprobante,
				   'numeroComprobante' => $numeroComprobante
			);

			$client->__setSoapHeaders([$headers]);  
			$getStatusCdrResponse  = $client->getStatusCdr($params);

			if (!file_exists($folder_CDR.$filename.'.xml')) {

				if (isset($getStatusCdrResponse->statusCdr->statusCode)) {

					$statusCode = $getStatusCdrResponse->statusCdr->statusCode;

					$nombre = $serieComprobante; 

					if ($statusCode == "0004") {
						

						if (isset($getStatusCdrResponse->statusCdr->content)) {

							if (file_exists($folder_CDR.$filename.'.zip')) {
								unlink($folder_CDR.$filename.'.zip');
							}

							file_put_contents($folder_CDR . $filename.'.zip', $getStatusCdrResponse->statusCdr->content);
							
							if (file_exists($folder_CDR.$filename.'.zip')) {

								$archive = new PclZip($folder_CDR.$filename.'.zip');

								if ($archive->extract(PCLZIP_OPT_PATH, $folder_CDR)==0) { 
								    die("Error al descomprimir Zip : ".$archive->errorInfo(true)); 
								}
							}
						}
					}
				}
			}

			if (file_exists($folder_CDR.$filename.'.xml')) {

				$xml = file_get_contents($folder_CDR.$filename.'.xml');
				$DOM = new DOMDocument('1.0', 'utf-8');
				$DOM->preserveWhiteSpace = FALSE;
				$DOM->loadXML($xml);

				// Obteniendo Codigo de Respuesta
				$DocXML = $DOM->getElementsByTagName('ResponseCode');
				$responseCode = $DocXML->item(0)->nodeValue;

				// Obteniendo descripcion.
				$DocXML = $DOM->getElementsByTagName('Description');
				$descripcion = $DocXML->item(0)->nodeValue;

				$consulta = "UPDATE  DOCUMENTACION_SOPORTE SET ESTADO = '$responseCode', NOTAS = '$descripcion' WHERE SERIE_COMPLETA = '".$serieComprobante . '-'. $numeroComprobante."'";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {

					die('Error al actualizar comprobante ' . $serieComprobante . '-'. $numeroComprobante . pg_result_error($ejecutar));
				}

				$tot_actualizados++;
			}
			else{
				$tot_fallidos++;
			}

			$j++;
		}

		$json = array("success" => true, 'registrosCorrectos' => $tot_actualizados, 'registrosFallidos' => $tot_fallidos, 'file' => $nombre); 
		
		echo json_encode($json);

	}
}
catch (Exception $e) {
    // echo 'Excepción capturada: ',  $e->getMessage(), "\n";
    $json = array('success' => 1, 'error' => $e->getMessage());
    echo json_encode($json);
}

 ?>