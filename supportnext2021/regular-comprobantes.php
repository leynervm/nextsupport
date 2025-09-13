<?php 

include("conexion.php");
require("../facturacion/soapClient.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();

// EXITO	0001	El comprobante existe y está aceptado.
// EXITO	0002	El comprobante existe  pero está rechazado.
// EXITO	0003	El comprobante existe pero está de baja.
// ERROR	0004	Formato de RUC no es válido (debe de contener 11 caracteres numéricos).
// ERROR	0005	Formato del tipo de comprobante no es válido (debe de contener 2 caracteres).
// ERROR	0006	Formato de serie inválido (debe de contener 4 caracteres).
// ERROR	0007	El numero de comprobante debe de ser mayor que cero.
// ERROR	0008	El número de RUC no está inscrito en los registros de la SUNAT.
// ERROR	0009	EL tipo de comprobante debe de ser (01, 07 o 08).
// ERROR	0010	Sólo se puede consultar facturas, notas de crédito y debito electrónicas, cuya serie empieza con "F"
// ERROR	0011	El comprobante de pago electrónico no existe.
// ERROR	0012	El comprobante de pago electrónico no le pertenece.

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

    if (isset($_POST['tipo_comprobante'])) {

		$tipo_comprobante = $_POST['tipo_comprobante'];
		$serie_comprobante = $_POST['serie_comprobante'];
		$numero_inicial = ($_POST['numero_inicial']);
		$numero_final = ($_POST['numero_final']);
		$paginaActual = $_POST['paginaActual'];

		$numero_inicial = '0000000'. $numero_inicial;
		$numero_inicial = substr($numero_inicial, -8);

		$numero_final = '0000000'. $numero_final;
		$numero_final = substr($numero_final, -8);

		$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$tipo_comprobante' AND SERIE = '$serie_comprobante' AND NUMERO_COMPROBANTE BETWEEN '$numero_inicial' AND '$numero_final'";
		$ejecutar = pg_query($conexion,$consulta);


		if ($ejecutar) {

			$ejecutar = pg_query($conexion,$consulta);
			$numRows = pg_num_rows($ejecutar);
			$numFilas = 9;
			$numPaginas = ceil($numRows/$numFilas);
			$lista = '';
			$tabla = '';
			$opciones = '';
			$previous_link = '';
			$next_link = '';
			$page_link = '';

			if ($paginaActual > 1) {
				$limit = $numFilas * ($paginaActual - 1);
			}
			else{
				$limit = 0;
			}

			$mostrar = $numFilas +  $limit;

			if (($limit + $numFilas) > $numRows) {
				$mostrar = $numRows;
			}


			if ($numPaginas == 0) {
				$numPaginas = 1 ;
			}

			if($numPaginas > 7) {
			  	if($paginaActual < 5) {
			    	for($count = 1; $count <= 5; $count++) {
			      		$page_array[] = $count;
			    	}
			    	$page_array[] = '...';
			    	$page_array[] = $numPaginas;
			  	}
			  	else {
			    	$end_limit = $numPaginas - 5;

				    if($paginaActual > $end_limit) {
				      	$page_array[] = 1;
				      	$page_array[] = '...';
				      	for($count = $end_limit; $count <= $numPaginas; $count++) {
				        	$page_array[] = $count;
				      	}
				    }
				    else {
				      	$page_array[] = 1;
				      	$page_array[] = '...';

				      	for($count = $paginaActual - 1; $count <= $paginaActual + 1; $count++) {
				        	$page_array[] = $count;
				      	}
				      	$page_array[] = '...';
				      	$page_array[] = $numPaginas;
				    }
			  	}
			}
			else {
			  	for($count = 1; $count <= $numPaginas; $count++) {
			    	$page_array[] = $count;
			  	}
			}

			for($count = 0; $count < count($page_array); $count++) {

			  	if($paginaActual == $page_array[$count]) {
			    	$page_link .= '
			    	<li class="page-item active"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';

			    	$previous_id = $page_array[$count] - 1;

				    if($previous_id > 0) {
				      	$previous_link = '<li class="page-item"><span class="page-link" id="'.$previous_id.'"><i class="fa fa-chevron-left"></i></span></li>';
				    }
				    else {
				      	$previous_link = '<li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span>
				      </li>';
				    }

				    $next_id = $page_array[$count] + 1;

				    if($next_id > $numPaginas) {
				      	$next_link = '<li class="page-item disabled"><a class="page-link"><i class="fa fa-chevron-right"></i></a>
				      </li>';
				    }
				    else {
				      	$next_link = '<li class="page-item"><span class="page-link" id="'.$next_id.'"><i class="fa fa-chevron-right"></i></span></li>';
				    }
			  	}
			  	else {
			    	if($page_array[$count] == '...') {
			      		$page_link .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
			    	}
			    	else {
			      		$page_link .= '<li class="page-item"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';
			    	}
			  	}
			}

			$lista .= $previous_link . $page_link . $next_link;


			$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$tipo_comprobante' AND SERIE = '$serie_comprobante' AND NUMERO_COMPROBANTE BETWEEN '$numero_inicial' AND '$numero_final' ORDER BY NUMERO_COMPROBANTE ASC LIMIT '$numFilas' OFFSET '$limit'";
			$ejecutar = pg_query($conexion,$consulta);

			if (pg_num_rows($ejecutar) > 0) {

				$client = new SoapClient($sunatConsultas, [ 
				    'cache_wsdl' => WSDL_CACHE_NONE, 
				    'trace' => TRUE , 
				    // 'soap_version' => SOAP_1_1 
				]);

				while ($datos = pg_fetch_array($ejecutar)) {

					$params = array( 
					    'rucComprobante' => $datos["ruc_emisor"], 
					    'tipoComprobante' => $datos["codigo_documento"],
					    'serieComprobante' => $datos["serie"],
					    'numeroComprobante' => $datos["numero_comprobante"]
					); 

					$client->__setSoapHeaders([$headers]); 
					$estado = $client->getStatusCdr($params);
					$statusCodeSunat = $estado->statusCdr->statusCode;
					$statusMessageSunat = $estado->statusCdr->statusMessage;

					$tabla = $tabla . 
					'<tr id="'.$datos["ruc_emisor"]. '-'. $datos["codigo_documento"] .'-'.$datos["serie_completa"].'">
						<td class="align-middle p-0 px-2 py-1 text-left col_1">'.$datos["serie_completa"].'</br> '. $datos["documento"] .'</td>
						<td class="align-middle p-0 px-1 py-1 text-center col_2">'.date("d/m/Y", strtotime($datos["fecha_emision"])).'</td>
						<td class="align-middle p-0 px-2 py-1 text-left col_3">'.$datos["razon_social_cliente"]. '<p><b>'.$datos["documento_cliente"].'</b></p></td>
						<td class="align-middle p-0 px-1 py-1 text-center col_4">'.$datos["estado"].'</td>';

					if (trim($datos["estado"]) == "0" ) {
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_5"><a class="badge bg-success status_ingreso">Aceptado</a></td>';
					
					}
					else if (trim($datos["estado"]) == "1") {
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_5"><a class="badge bg-danger status_ingreso"> &nbsp; &nbsp; Anulado &nbsp;</a></td>';
					}
					else{
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_5"><a class="badge bg-yellow status_ingreso">Pendiente</a></td>';
					}

					$tabla = $tabla . 
						'<td class="align-middle p-0 px-1 py-1 text-left col_6">'.$datos["notas"].'</td>
						<td class="align-middle p-0 px-1 py-1 text-center col_7">'.$statusCodeSunat.'</td>';


					if ($statusCodeSunat == "0004" ) {
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_8"><a class="badge bg-success status_ingreso">Aceptado</a></td>';
					
					}
					else if ($statusCodeSunat == "0127") {
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_8"><a class="badge bg-danger status_ingreso">No existe</a></td>';
					}
					else{
						$tabla = $tabla . 
						'<td class="align-middle p-0 p-1 text-center col_8"><a class="badge bg-yellow status_ingreso">otro</a></td>';
					}

					$tabla = $tabla . 
						'<td class="align-middle p-0 px-1 py-1 text-left col_9">'.$statusMessageSunat.'</td></tr>';

				}

				$json = array("success" => true, "tabla" => $tabla, "lista" => $lista); 
			}
			else{
				$json = array("success" => 2, "tabla" => '<tr><td class="text-center" colspan="9">No hay datos</td></tr>', "lista" => '');
			}
			
			echo json_encode($json);
		
		}
	}
} 
catch (Exception $e) {
    // echo 'Excepción capturada: ',  $e->getMessage(), "\n";
    $json = array('success' => 1, 'error' => $e->getMessage());
    echo json_encode($json);
}

 ?>