<?php 

include("conexion.php");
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


$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV') ORDER BY FECHA_EMISION DESC";

if (isset($_POST['codTipoDoc'])) {

	$codTipoDoc = ($_POST['codTipoDoc']);

	if ($codTipoDoc == "TV") {
		$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$codTipoDoc' AND ESTADO NOT IN ('1')";
	}
	else{
		$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$codTipoDoc'";
	}
}
else if (isset($_POST['buscar'])) {

	$buscar = ($_POST['buscar']);

	$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV','07') AND SERIE_COMPLETA LIKE '$buscar%' OR CODIGO_DOCUMENTO NOT IN('TV','07') AND DOCUMENTO_CLIENTE LIKE '$buscar%' OR CODIGO_DOCUMENTO NOT IN('TV','07') AND RAZON_SOCIAL_CLIENTE LIKE '$buscar%' ORDER BY FECHA_EMISION DESC LIMIT 10";
}

$ejecutar = pg_query($conexion,$consulta);
$numRows = pg_num_rows($ejecutar);
$numFilas = 12;
$numPaginas = ceil($numRows/$numFilas);
$lista = '';
$tabla = '';
$opciones = '';
$previous_link = '';
$next_link = '';
$page_link = '';

if (isset($_POST['partida'])) {
	
	$paginaActual = $_POST['partida'];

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

	$opciones1 =  
	'<td class="align-middle p-0 px-1 py-0 col_13">
		<div class="dropdown">
			<div class="btn-group btn-group-sm">
				<a class="btn btn-warning btn_nota_credito text-capitalize disabled" data="anular">Anular</a>
				<a class="btn btn-warning btn_anular_sunat fa fa-ellipsis-v"></a>
		</div>
	</td>';

	$opciones2 =  
	'<td class="align-middle p-0 px-1 py-0 col_13">
		<div class="dropdown">
			<div class="btn-group btn-group-sm">
				<a class="btn btn-warning btn_nota_credito text-capitalize" data="anular">Anular</a>
				<a class="btn btn-warning btn_anular_sunat fa fa-ellipsis-v disabled"></a>
		</div>
	</td>';

	$opciones3 =  
	'<td class="align-middle p-0 px-1 py-0 col_13">
		<div class="dropdown">
			<div class="btn-group btn-group-sm">
				<a class="btn btn-warning btn_nota_credito text-capitalize disabled" data="anular">Anular</a>
				<a class="btn btn-warning btn_anular_sunat fa fa-ellipsis-v disabled"></a>
		</div>
	</td>';

	// SELECT * FROM DOCUMENTACION_SOPORTE ORDER BY FECHA_EMISION DESC LIMIT 5 OFFSET 15
	$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV') ORDER BY FECHA_EMISION DESC LIMIT '$numFilas' OFFSET '$limit'";

	if (isset($_POST['codTipoDoc'])) {

		$codTipoDoc = $_POST['codTipoDoc'];

		if ($codTipoDoc == "TV") {
			$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$codTipoDoc' AND ESTADO NOT IN ('1') ORDER BY FECHA_EMISION DESC LIMIT '$numFilas' OFFSET '$limit'";
		}
		else{
			$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$codTipoDoc' ORDER BY FECHA_EMISION DESC LIMIT '$numFilas' OFFSET '$limit'";
		}
	}
	else if (isset($_POST['buscar'])){
		$buscar = ($_POST['buscar']);
		$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV','07') AND SERIE_COMPLETA LIKE '$buscar%' OR CODIGO_DOCUMENTO NOT IN('TV','07') AND DOCUMENTO_CLIENTE LIKE '$buscar%' OR CODIGO_DOCUMENTO NOT IN('TV','07') AND RAZON_SOCIAL_CLIENTE LIKE '$buscar%' ORDER BY FECHA_EMISION DESC LIMIT '$numFilas' OFFSET '$limit'";
	}
	$ejecutar = pg_query($conexion,$consulta);

	while ($datos = pg_fetch_array($ejecutar)) {
		$tabla = $tabla . 
		'<tr id="'.$datos["ruc_emisor"].'-'.$datos["codigo_documento"].'-'.$datos["serie_completa"].'">
			<td data-titulo="Serie comprobante" class="align-middle p-0 px-1 py-2 col_1">'.$datos["serie_completa"].'</td>
			<td data-titulo="Tipo comprobante" class="align-middle p-0 px-1 py-2 text-center col_2">'.$datos["documento"].'</td>
			<td data-titulo="Cliente" class="align-middle p-0 px-1 py-2 col_3 text-left">'.$datos["razon_social_cliente"].'<p class="mb-0"><b>'. $datos["documento_cliente"] .'</b></p></td>
			<td data-titulo="Fecha registro" class="align-middle p-0 px-1 py-2 col_4">'.date("d/m/Y", strtotime($datos["fecha_emision"])).'</td>
			
			<td data-titulo="Operaciones Gravadas" class="align-middle p-0 px-1 py-2 col_5 text-right">'.number_format($datos["gravado"],2).'</td>
			<td data-titulo="Operaciones Exoneradas" class="align-middle p-0 px-1 py-2 col_6 text-right">'.number_format($datos["exonerado"],2).'</td>
			<td data-titulo="I.G.V" class="align-middle p-0 px-1 py-2 col_7 text-right">'.number_format($datos["total_igv"],2).'</td>
			<td data-titulo="Importe Total" class="align-middle p-0 px-1 py-2 col_8 text-right">'.number_format($datos["importe_total"],2).'</td>';

			if ($datos["codigo_documento"] == "TV") {
				$tabla = $tabla . 
				'<td data-titulo="" class="align-middle p-0 px-1 py-2 col_9"></td>
				 <td data-titulo="" class="align-middle p-0 px-1 py-2 col_10"></td>';
			}
			else if (trim($datos["estado"]) == "") {
				$tabla = $tabla . 
				'<td data-titulo="Enviar SUNAT" class="align-middle p-0 px-1 py-2 col_9"><a class="btn_enviar_sunat btn btn-primary btn-sm text-capitalize">&nbsp;Enviar&nbsp;&nbsp;</a></td>
				<td data-titulo="Estado SUNAT" class="align-middle p-0 px-1 py-2 col_10"><a class="badge bg-yellow status_ingreso">Pendiente</a></td>';
			}
			else if (trim($datos["estado"]) == "0") {
				$tabla = $tabla . 
				'<td data-titulo="Enviar SUNAT" class="align-middle p-0 px-1 py-2 col_9"><a class="btn_enviar_sunat btn btn-primary disabled btn-sm text-capitalize">Enviado</a></td>
				<td data-titulo="Estado SUNAT" class="align-middle p-0 px-1 py-2 col_10"><a class="badge bg-success status_ingreso">Aceptado</a></td>';
			}
			else if (trim($datos["estado"]) == "1" && trim($datos["notas"]) == "") {
				$tabla = $tabla . 
				'<td data-titulo="Enviar SUNAT" class="align-middle p-0 px-1 py-2 col_9"><a class="btn_enviar_sunat btn btn-primary disabled btn-sm text-capitalize">Enviar</a></td>
				<td data-titulo="Estado SUNAT" class="align-middle p-0 px-1 py-2 col_10"><a class="badge bg-danger status_ingreso">Anulado</a></td>';
			}
			else{				
				$tabla = $tabla . 
				'<td data-titulo="Enviar SUNAT" class="align-middle p-0 px-1 py-2 col_9"><a class="btn_enviar_sunat btn btn-primary disabled btn-sm text-capitalize">Enviado</a></td>
				<td data-titulo="Estado SUNAT" class="align-middle p-0 px-1 py-2 col_10"><a class="badge bg-danger status_ingreso">Anulado</a></td>';
			}
		
			$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_11">
					<a class="btn_detalle_doc text-capitalize px-1 font-weight-bold" href="#"><i class="fa fa-plus pr-1"></i>Ver</a>
				</td>';

			if ($datos["codigo_documento"] == "TV") {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">
					<a class="btn btn-sm btn-primary btn_ticket_documentacion" data="0" href="#"><i class="fa fa-print px-1"></i>&nbsp;</a>
				</td>
				<td  class="align-middle p-0 px-1 py-2 col_13"></td>';
			}
			else if (trim($datos["codigo_documento"]) == "07") {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">	
					<div class="btn-group btn-group-sm" id="menu_opciones">
						<a class="btn btn-primary text-capitalize dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="window">
						<i class="fa fa-print">&nbsp;</i>
						<span class="sr-only">Toggle Dropdown</span></a>
						<div class="dropdown-menu">
						<a class="dropdown-item text-dark btn_ticket_documentacion" data="1" href="#">Ticket</a>
						<a class="dropdown-item text-dark btn_a4_documentacion" data="a4" href="#">A4</a>
							<div class="dropdown-divider" style="border-top: 1px solid rgba(0,0,0,0.15);"></div>
						<a class="dropdown-item text-dark btn_info_sunat" href="#">Información SUNAT</a>
						<a class="dropdown-item text-dark btn_descargar_xml" href="#">Descargar XML <i class="fa fa-download pl-2"></i></a>
						<a class="dropdown-item text-dark btn_descargar_cdr" href="#">Descargar CDR <i class="fa fa-download pl-2"></i></a>
						</div>
					</div>		
				</td>
				<td class="align-middle p-0 px-1 py-2 col_13"></td>';	
			}
			else if (trim($datos["estado"]) == "") {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">	
					<div class="btn-group btn-group-sm" id="menu_opciones">
						<a class="btn btn-primary text-capitalize dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="window">
						<i class="fa fa-print">&nbsp;</i>
						<span class="sr-only">Toggle Dropdown</span></a>
						<div class="dropdown-menu">
						<a class="dropdown-item text-dark btn_ticket_documentacion" data="1" href="#">Ticket</a>
						<a class="dropdown-item text-dark btn_a4_documentacion" data="a4" href="#">A4</a>
							<div class="dropdown-divider" style="border-top: 1px solid rgba(0,0,0,0.15);"></div>
						<a class="dropdown-item text-dark btn_info_sunat" href="#">Información SUNAT</a>
						<a class="dropdown-item text-dark btn_descargar_xml" href="#">Descargar XML <i class="fa fa-download pl-2"></i></a>
						<a class="dropdown-item text-dark btn_descargar_cdr" href="#">Descargar CDR <i class="fa fa-download pl-2"></i></a>
						</div>
					</div>		
				</td>' . $opciones2;
			}
			else if (trim($datos["estado"]) == "1") {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">	
					<div class="btn-group btn-group-sm" id="menu_opciones">
						<a class="btn btn-primary text-capitalize dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="window">
							<i class="fa fa-print">&nbsp;</i>
						<span class="sr-only">Toggle Dropdown</span></a>
						<div class="dropdown-menu">
						<a class="dropdown-item text-dark btn_info_sunat" href="#">Información SUNAT</a>
						<a class="dropdown-item text-dark btn_descargar_xml" href="#">Descargar XML <i class="fa fa-download pl-2"></i></a>
						<a class="dropdown-item text-dark btn_descargar_cdr" href="#">Descargar CDR <i class="fa fa-download pl-2"></i></a>
						</div>
					</div>							
				</td>' .$opciones3;	
			}
			else if (trim($datos["estado"]) == "0") {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">	
					<div class="btn-group btn-group-sm" id="menu_opciones">
						<a class="btn btn-primary text-capitalize dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="window">
						<i class="fa fa-print">&nbsp;</i>
						<span class="sr-only">Toggle Dropdown</span></a>
						<div class="dropdown-menu">
						<a class="dropdown-item text-dark btn_ticket_documentacion" data="1" href="#">Ticket</a>
						<a class="dropdown-item text-dark btn_a4_documentacion" data="a4" href="#">A4</a>
							<div class="dropdown-divider" style="border-top: 1px solid rgba(0,0,0,0.15);"></div>
						<a class="dropdown-item text-dark btn_info_sunat" href="#">Información SUNAT</a>
						<a class="dropdown-item text-dark btn_descargar_xml" href="#">Descargar XML <i class="fa fa-download pl-2"></i></a>
						<a class="dropdown-item text-dark btn_descargar_cdr" href="#">Descargar CDR <i class="fa fa-download pl-2"></i></a>
						</div>
					</div>		
				</td>' . $opciones1;
			}
			else {
				$tabla = $tabla .'
				<td class="align-middle p-0 px-1 py-2 col_12">	
					<div class="btn-group btn-group-sm" id="menu_opciones">
						<a class="btn btn-primary text-capitalize dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="window">
						<i class="fa fa-print">&nbsp;</i>
						<span class="sr-only">Toggle Dropdown</span></a>
						<div class="dropdown-menu">
						<a class="dropdown-item text-dark btn_ticket_documentacion" data="1" href="#">Ticket</a>
						<a class="dropdown-item text-dark btn_a4_documentacion" data="a4" href="#">A4</a>
							<div class="dropdown-divider" style="border-top: 1px solid rgba(0,0,0,0.15);"></div>
						<a class="dropdown-item text-dark btn_info_sunat" href="#">Información SUNAT</a>
						<a class="dropdown-item text-dark btn_descargar_xml" href="#">Descargar XML <i class="fa fa-download pl-2"></i></a>
						<a class="dropdown-item text-dark btn_descargar_cdr" href="#">Descargar CDR <i class="fa fa-download pl-2"></i></a>
						</div>
					</div>		
				</td>
				<td class="align-middle p-0 px-1 py-2 col_13"></td>';
			}
			

		$tabla = $tabla . '</tr>';
	}
	
	$json = array("tabla"=>$tabla,"lista"=>$lista); 
	echo json_encode($json);

}

 ?>