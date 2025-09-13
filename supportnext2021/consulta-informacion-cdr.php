<?php 

include("conexion.php");
require("../facturacion/include/pclzip.lib.php"); 
require("../facturacion/soapClient.php");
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

    	if (isset($_POST['serieComprobante'])) {

    		try {

    			$rucComprobante = ($_POST['rucComprobante']);
    			$tipoComprobante = ($_POST['tipoComprobante']);
    			$serieComprobante = ($_POST['serieComprobante']);
    			$numeroComprobante = ($_POST['numeroComprobante']);

    			$folder_CDR = '../facturacion/CDR/';
				$destination_dir = "../facturacion/consultas/";
				$filename  = $rucComprobante . '-'.$tipoComprobante.'-'. $serieComprobante . '-'. $numeroComprobante;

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

				// $getStatusResponse  = $client->getStatus($params); 
				$getStatusCdrResponse  = $client->getStatusCdr($params);
				$responseDate = '';
				$responseTime = '';
				$responseCode = '';
				$descripcion = '';
				$observaciones = array();


				if (!file_exists($folder_CDR.'R-'.$filename.'.xml')) {
					
					if (isset($getStatusCdrResponse->statusCdr->content)) {

						if (file_exists($folder_CDR.'R-'.$filename.'.zip')) {
							unlink($folder_CDR.'R-'.$filename.'.zip');
						}

						file_put_contents($folder_CDR . 'R-'.$filename.'.zip', $getStatusCdrResponse->statusCdr->content);
						
						if (file_exists($folder_CDR.'R-'.$filename.'.zip')) {

							$archive = new PclZip($folder_CDR.'R-'.$filename.'.zip');

							if ($archive->extract(PCLZIP_OPT_PATH, $folder_CDR)==0) { 
							    die("Error al descomprimir Zip : ".$archive->errorInfo(true)); 
							}
						}
					}
				}
				
				if (isset($getStatusCdrResponse->statusCdr->statusCode)) {

					$statusCdrResponse = $getStatusCdrResponse->statusCdr->statusCode;
					$messageCdrResponse = $getStatusCdrResponse->statusCdr->statusMessage;

					if (file_exists($folder_CDR.'R-'.$filename.'.xml')) {

						$xml = file_get_contents($folder_CDR.'R-'.$filename.'.xml');
						$DOM = new DOMDocument('1.0', 'utf-8');
						$DOM->preserveWhiteSpace = FALSE;
						$DOM->loadXML($xml);

						// Obteniendo Fecha y Hora de Respuesta.
						$DocXML = $DOM->getElementsByTagName('ResponseDate');
						$responseDate = $DocXML->item(0)->nodeValue;
						$responseDate = date("d-m-Y", strtotime($responseDate));

						$DocXML = $DOM->getElementsByTagName('ResponseTime');
						$responseTime = $DocXML->item(0)->nodeValue;

						// Obteniendo Codigo de Respuesta
						$DocXML = $DOM->getElementsByTagName('ResponseCode');
						$responseCode = $DocXML->item(0)->nodeValue;

						// Obteniendo descripcion.
						$DocXML = $DOM->getElementsByTagName('Description');
						$descripcion = $DocXML->item(0)->nodeValue;

						$DocXML = $DOM->getElementsByTagName('Note');
						$NotesLength = $DocXML->length;
							            
						if ($NotesLength > 0) {
							                    
							$j = 0;
							foreach($DocXML as $Nodo){

							    array_push($observaciones, $Nodo->nodeValue);
							    $j++;      
							}
						}
					}
				}
								
				$json = array(
					'success' => true,
				    'codeStatusCdr' => $statusCdrResponse,
				    'messageStatusCdr' => $messageCdrResponse,
				    'responseCode' => $responseCode,
				    'descripcion' => $descripcion,
				    'observaciones' => $observaciones,
				    'fechaResponse' => $responseDate,
				    'horaResponse' => $responseTime,
				    'filename' => $filename . '.zip'
				);

				echo json_encode($json);
	    			    		
    		} 
    		catch (Exception $e) {
    			echo 'Excepción capturada: ',  $e->getMessage(), "\n";
    		}
    	}
    }
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}

?>