<?php 

include("conexion.php");
require_once '../facturacion/numeroaletras.php';
date_default_timezone_set("America/Lima");
session_start();
$modelonumero = new modelonumero();
$json = array();
$serieArray = array();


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


if (isset($_POST['serieCompleta'])) {

	$serieCompleta = ($_POST['serieCompleta']);
	$rucEmisor = ($_POST['rucEmisor']);
	$cliente = ($_POST['cliente']);
	$nombresCliente = ($_POST['nombresCliente']);
	$direccionCliente = ($_POST['direccionCliente']);
	$codDocumentoIdentidad = ($_POST['codDocumentoIdentidad']);
	$moneda = ($_POST['moneda']);
	$codDocumento = ($_POST['codDocumento']);
	$documento = ($_POST['documento']);
	$tipoPago = ($_POST['tipoPago']);
	$igv = ($_POST['igv']);
	$importeTotal = ($_POST['importeTotal']);
	$totalIgv = ($_POST['totalIgv']);
	$gravado = ($_POST['gravado']);
	$exonerado = ($_POST['exonerado']);
	$otrosCargos = ($_POST['otrosCargos']);
	$descuentosTotal = ($_POST['descuentosTotal']);
	$serie = ($_POST['serie']);
	$numeroComprobante = ($_POST['numeroComprobante']);
	$hora = ($_POST['hora']);
	$fecha = ($_POST['fecha']);
	$referencia = ($_POST['referencia']);
	$leyenda = $modelonumero->numtoletras(abs($importeTotal),'','NUEVOS SOLES');
	$tributo = ($_POST['tributo']);
	$nombreTributo = ($_POST['nombreTributo']);
	$codTributo = ($_POST['codTributo']);
	$abrevTributo = ($_POST['abrevTributo']);

	// $leyenda = strtoupper($leyenda);
	$detalle_documento = json_decode($_POST['detalle_documento'],true);

	// $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA = '$serieCompleta'";
	// $ejecutar = pg_query($conexion,$consulta);

	$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE REFERENCIA ='$referencia' AND ESTADO NOT IN ('1') AND CODIGO_DOCUMENTO NOT IN ('TV') ORDER BY FECHA_EMISION DESC";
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

			$json = array('success' => true,'serie' => $arrySerie["serie"]);
            echo json_encode($json);
				
		}
		else{

			$array_serie = generarNuevaSerie($codDocumento);
			
			if (count($array_serie) > 0) {
				
				$serie_nueva = $array_serie[0];
				$serie_corta_nueva = $array_serie[1];
                $numero_nuevo = $array_serie[2];
                $fv = date("Y-m-d");

                try {

                $consulta = "INSERT INTO DOCUMENTACION_SOPORTE VALUES ('$serie_nueva','$codDocumento','$documento','$fecha','$hora','$rucEmisor','$serie_corta_nueva','$numero_nuevo','$cliente','$nombresCliente','$gravado','$exonerado','$totalIgv','$importeTotal','$leyenda','$moneda','$igv','','$referencia','','$tipoPago','$fv','','$tributo','$nombreTributo','$codTributo','$abrevTributo','$otrosCargos','$descuentosTotal','$direccionCliente')";
                	$ejecutar = pg_query($conexion,$consulta);

                	if ($ejecutar) {

                        if (guardarDetalleDocumento($detalle_documento)) {
                           
                           if (anularTicketVenta($referencia)) {
                           		
                           		$json = array('success' => true,'serie' => $serie_nueva);

                            	echo json_encode($json);
                           }
                        }
                    }
                	
                }
                catch (Exception $e) {
                	echo 'Error : ',  $e->getMessage(), "\n";
                }
				// echo($serie_nueva . $serie_corta_nueva . $numero_nuevo);
			}
			 else{

                echo "No se pudo obtener la serie del ticket";
            }		
		}
	}
}

function guardarDetalleDocumento($detalle){

    include("conexion.php");

    if (count($detalle) > 0) {

    	foreach ($detalle as $d) {
					
			$consulta = "INSERT INTO DETALLE_DOC_SOPORTE(serie_completa,item,unidad_medida,descripcion,cantidad,precio,importe_item,cod_precio_unit,cod_afect_igv,codigo_producto,igv_item,tributo,nombre_tributo,codigo_tributo,abreviatura_tributo,percent) VALUES ('". $d["serie"] ."','".$d["item"]."','".$d["unid_medida"]."','".$d["descripcion"]."','".$d["cantidad"]."','".$d["precio"]."','".$d["importe"]."','".$d["codProducto"]."','".$d["codAfectIgvProducto"]."','".$d["codigo_producto"]."','".$d["igvItem"]."','".$d["tributo"]."','".$d["nombreTributo"]."','".$d["codTributo"]."','".$d["abrevTributo"]."','".$d["percent"]."')";

			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {

				return false;	
			}
		}

        return true;
    }
    else{
        return true;
    }  
}

function anularTicketVenta($referencia){

	include("conexion.php");
	$array = array();

	$consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE ESTADO NOT IN('1') AND REFERENCIA = '$referencia' AND CODIGO_DOCUMENTO = 'TV'";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {

    	if (pg_num_rows($ejecutar) > 0) {

    		while ($datos = pg_fetch_array($ejecutar)) {

    			$query = "UPDATE DOCUMENTACION_SOPORTE SET ESTADO = 1 WHERE SERIE_COMPLETA = '".$datos["serie_completa"]."'";
	            $ejecutar = pg_query($conexion,$query);

	            if (!$ejecutar) {
	                return false;
	            }
        	}

        	return true;
    	}
    	else {

    		return true;

    	}
    }
    else {
    	return false;
    }
}

function generarNuevaSerie($tipoDocumento){

	include("conexion.php");
	$array = array();

	try {
		
		$consulta = "SELECT MAX(NUMERO_COMPROBANTE) FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = '$tipoDocumento'";
		$ejecutar = pg_query($conexion,$consulta);


		if ($ejecutar) {

	        $data = pg_fetch_row($ejecutar);
	        $numero = $data[0] !== null ? "A".$data[0] : "A00000500";
	        $numero++;
	        $serie = $tipoDocumento == "01" ? "F002" : "B002";
			
	        array_push($array,$serie ."-". substr($numero,1),$serie,substr($numero,1));
      
        	return $array;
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