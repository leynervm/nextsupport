<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$arrySerie = array();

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

if (isset($_POST['otm'])) {

	$otm = $_POST['otm'];
	$tipo_documento = trim($_POST['codTipoDocumento']);
	
	//CONSULTA PARA CARGAR SOLOS LOS B/F QUE NO ESTEN ANULADOS [1 = ANULADO]	
	$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE REFERENCIA ='$otm' AND ESTADO NOT IN ('1') AND CODIGO_DOCUMENTO NOT IN ('TV') ORDER BY FECHA_EMISION DESC";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {
			
			while ($datos = pg_fetch_array($ejecutar)) {
				
				$arrySerie = array(
					'serie' => $datos["serie_completa"],
                	'cod_doc' => $datos["codigo_documento"],
                	'estado' => $datos["estado"]
				);
			}

			if (count($arrySerie) > 0) {

				// print_r($arrySerie["serie"]);
				$json = extraerDatosExistentes($arrySerie["serie"]);
				// $json = array('success' => true, 'serie_completa' => $arrySerie["serie"]);
				echo json_encode($json);
			}
			else{

				$serieNueva = generarNuevaSerie($tipo_documento);
				$json = array('success' => 2, 'serie_completa' => $serieNueva);
				echo json_encode($json);
			}
		}
		else{
			$serieNueva = generarNuevaSerie($tipo_documento);
			$json = array('success' => 2, 'serie_completa' => $serieNueva);
			echo json_encode($json);
		}
	}
	else{
		die('Error de consulta' . pg_result_error($ejecutar));
	}
}
else if (isset($_POST['serie'])){

	$serie = ($_POST['serie']);

	$consulta = "SELECT *  FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA = '$serie'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		$datos = pg_fetch_row($ejecutar);

		if ($datos[0]!==null) {

			if ($datos[17] == "0") {
				$estado = "ACEPTADO";
			}
			else if ($datos[17] == "1") {
				$estado = "ANULADO";
			}
			else{
				$estado = "PENDIENTE";
			}

			$json = array(
				'success' => true,
				'serie_completa' => $datos[0],
				'codigo_documento' => $datos[1],
				'documento' => $datos[2],						
				'fecha' => date("d/m/Y", strtotime($datos[3])),
				'hora' => $datos[4],		
				'ruc_emisor' => $datos[5],
				'serie' => $datos[6],
				'num_comp' => $datos[7],
				'documento_cliente' => $datos[8],
				'cliente' => $datos[9],
				'gravado' => number_format($datos[10],2,".",""),
				'exonerado' => number_format($datos[11],2,".",""),
				'total_igv' => number_format($datos[12],2,".",""),
				'importe_total' => number_format($datos[13],2,".",""),
				'leyenda' => $datos[14],
				'moneda' => $datos[15],
				'igv' => $datos[16],
				'estado' => $datos[17],
				'estadoTexto' => $estado,
				'referencia' => $datos[18],
				'notas' => $datos[19],
				'tipo_pago' => $datos[20],
				'otros_cargos' => number_format($datos[27],2,".",""),
				'descuentos_globales' => number_format($datos[28],2,".",""),
				'direccion_cliente' => $datos[29]
			);
		}
		else{
			$json = array('success' => 2);
		}
		
		echo json_encode($json);
	}
}
else{
	
	$consulta = "SELECT *  FROM DOCUMENTACION_SOPORTE ORDER BY FECHA_EMISION DESC";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar)>0) {

			while ($datos = pg_fetch_array($ejecutar)) {

				$json[] = array(
					'success' => true,
					'serie_completa' => $datos[0],
					'codigo_documento' => $datos[1],
					'documento' => $datos[2],						
					'fecha' => date("d/m/Y", strtotime($datos[3])),
					'hora' => $datos[4],		
					'ruc_emisor' => $datos[5],
					'serie' => $datos[6],
					'num_comp' => $datos[7],
					'documento_cliente' => $datos[8],
					'cliente' => $datos[9],
					'gravado' => ($datos[10]),
					'exonerado' => ($datos[11]),
					'total_igv' => ($datos[12]),
					'importe_total' => ($datos[13]),
					'leyenda' => $datos[14],
					'moneda' => $datos[15],
					'igv' => $datos[16],
					'estado' => $datos[17],
					'referencia' => $datos[18],
					'notas' => $datos[19]
				);
			}
		}
		else{

			$json[] =array('success' => 2);
		}

	
		echo json_encode($json);
	}
}

function extraerDatosExistentes($serieCompleta) {

	include("conexion.php");
	$json = array();

	try {

		$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA ='$serieCompleta'";
		$ejecutar = pg_query($conexion,$consulta);

		if ($ejecutar) {

			while ($datos = pg_fetch_array($ejecutar)) {
				$json = array(
					'success' => true,
					'serie_completa' => $datos["serie_completa"],
					'codigo_documento' => $datos["codigo_documento"],
					'documento' => $datos["documento"],						
					'fecha' => date("d/m/Y", strtotime($datos["fecha_emision"])),
					'hora' => $datos["hora_emision"],		
					'ruc_emisor' => $datos["ruc_emisor"],
					'serie' => $datos["serie"],
					'num_comp' => $datos["numero_comprobante"],
					'documento_cliente' => $datos["documento_cliente"],
					'cliente' => $datos["razon_social_cliente"],
					'gravado' => number_format($datos["gravado"],2,".",""),
					'exonerado' => number_format($datos["exonerado"],2,".",""),
					'total_igv' => number_format($datos["total_igv"],2,".",""),
					'importe_total' => number_format($datos["importe_total"],2,".",""),
					'leyenda' => $datos["leyenda"],
					'moneda' => $datos["moneda"],
					'igv' => $datos["igv"],
					'estado' => $datos["estado"],
					'referencia' => $datos["referencia"],
					'tipo_pago' => $datos["tipo_pago"],
					'otros_cargos' => number_format($datos["otros_cargos"],2,".",""),
					'descuentos_globales' => number_format($datos["descuentos_globales"],2,".",""),
					'direccion_cliente' => $datos["direccion_cliente"]
				);
			}

			return $json;
		}
		else{
			return ('Error de consulta' . pg_result_error($ejecutar));
		}	
	}
	catch (Exception $e) {
		die('Error ' .$e->getMessage());
	}
}

function generarNuevaSerie($tipoDocumento){

	include("conexion.php");

	try {
		
		$consulta = "SELECT MAX(NUMERO_COMPROBANTE) FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$tipoDocumento'";
		$ejecutar = pg_query($conexion,$consulta);


		if ($ejecutar) {

	        $data = pg_fetch_row($ejecutar);
	        $numero = $data[0] !== null ? "A".$data[0] : "A00000500";
	        $numero++;
	        $serie = $tipoDocumento == "01" ? "F002-" : "B002-";
				        
	        return $serie . substr($numero,1);
	    }
	    else{

	        return ("Error al extraer nueva serie " . pg_result_error($ejecutar));

	    }
	}
	catch (Exception $e) {
		die('Error ' .$e->getMessage());
	}
}

 ?>