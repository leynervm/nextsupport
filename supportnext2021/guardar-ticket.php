<?php

include("conexion.php");
require_once '../facturacion/numeroaletras.php';
$modelonumero = new modelonumero();
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$respuesta = array();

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


if ( isset($_POST["referencia"])) {

    $referencia = ($_POST["referencia"]);
    $codigo_doc = ($_POST["codDocumento"]);
    $rucEmisor = ($_POST['rucEmisor']);
    $cliente = ($_POST['cliente']);
    $nombresCliente = ($_POST['nombresCliente']);
    $direccionCliente = ($_POST['direccionCliente']);
    $moneda = ($_POST['moneda']);
    $codDocumento = ($_POST['codDocumento']);
    $documento = ($_POST['documento']);
    $tipoPago = ($_POST['tipoPago']);
    $importeTotal = ($_POST['importeTotal']);
    $leyenda = $modelonumero->numtoletras(abs($importeTotal),'','NUEVOS SOLES');


    $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE ESTADO NOT IN('1') AND REFERENCIA = '$referencia'";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {

        while ($datos = pg_fetch_array($ejecutar)) {

            $json[] = array(
                'success' => true,
                'serie' => $datos["serie_completa"],
                'cod_doc' => $datos["codigo_documento"],
                'estado' => $datos["estado"]
            );
        }

        if (count($json) > 0) {
           
            foreach ($json as $dato){

                if ($dato["cod_doc"] == "TV") {

                    $query = "UPDATE DOCUMENTACION_SOPORTE SET ESTADO = 1 WHERE SERIE_COMPLETA = '".$dato["serie"]."'";
                    $ejecutar = pg_query($conexion,$query);

                    if (!$ejecutar) {
                        die("Error al anular Ticket de venta " . pg_result_error($ejecutar));
                    }
                }
            }

            $ejecutar = pg_query($conexion,$consulta);
            $json1 = array();

            if ($ejecutar) {

                while ($datos = pg_fetch_array($ejecutar)) {

                    $json1[] = array(
                        'success' => true,
                        'serie' => $datos["serie_completa"],
                        'cod_doc' => $datos["codigo_documento"],
                        'estado' => $datos["estado"]
                    );
                }

                if (count($json1) > 0) {

                    // print_r($json1[0]["serie"]);
                    // echo json_encode($json1);
                    $series = "";
                    foreach($json1 as $r) {
                        $series = $series . $r["serie"] . " ";
                    }

                    echo "Registros encontrados : " . $series;
                }
                else{

                    $array_serie = generarSerieTicket();

                    if (count($array_serie) > 0) {

                        $serie_ticket = $array_serie[0];
                        $numero_ticket = $array_serie[1];
                        
                        $array_datos = array();
                        array_push($array_datos, $serie_ticket,$codigo_doc,$documento,$rucEmisor,$numero_ticket,$cliente,$nombresCliente,$importeTotal,$leyenda,$moneda,$referencia,$tipoPago,$direccionCliente);

                        // print_r($array_datos);

                        try {

                            if (guardarTicketNuevo($array_datos)) {

                                if (guardarDetalleTicket($referencia,$serie_ticket)) {
                           
                                    $respuesta = array('success' => 2,'serie' => $serie_ticket);

                                    echo json_encode($respuesta);
                                }
                            }
                        }
                        catch (Exception $e) {
                            echo 'Error : ',  $e->getMessage(), "\n";
                        }
                    }
                    else{
                        echo "No se pudo obtener la serie del ticket";
                    }
                }
                
            }

        }
        else{

            $array_serie = generarSerieTicket();

            if (count($array_serie) > 0) {

                $serie_ticket = $array_serie[0];
                $numero_ticket = $array_serie[1];

                $array_datos = array();
                array_push($array_datos, $serie_ticket,$codigo_doc,$documento,$rucEmisor,$numero_ticket,$cliente,$nombresCliente,$importeTotal,$leyenda,$moneda,$referencia,$tipoPago,$direccionCliente);

                // print_r($array_datos);


                try {

                    if (guardarTicketNuevo($array_datos)) {

                        if (guardarDetalleTicket($referencia,$serie_ticket)) {
                           
                            $respuesta = array('success' => 2,'serie' => $serie_ticket);

                            echo json_encode($respuesta);
                        }
                    }
                }
                catch (Exception $e) {
                    echo 'Error : ',  $e->getMessage(), "\n";
                }
            }
            else{
                echo "No se pudo obtener la serie del ticket";
            }
        }
        
    }
    
}
else if (isset($_POST["referenciaTV"])) {

    $referencia = ($_POST["referenciaTV"]);
    $codigo_doc = ($_POST["codDocumentoTV"]);
    $rucEmisor = ($_POST['rucEmisorTV']);
    $cliente = ($_POST['clienteTV']);
    $nombresCliente = ($_POST['nombresClienteTV']);
    $direccionCliente = ($_POST['direccionClienteTV']);
    $moneda = ($_POST['monedaTV']);
    $codDocumento = ($_POST['codDocumentoTV']);
    $documento = ($_POST['documentoTV']);
    $tipoPago = ($_POST['tipoPagoTV']);
    $importeTotal = ($_POST['importeTotalTV']);
    $leyenda = $modelonumero->numtoletras(abs($importeTotal),'','NUEVOS SOLES');

    $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE ESTADO NOT IN('1') AND REFERENCIA = '$referencia' ORDER BY FECHA_EMISION DESC";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {

        while ($datos = pg_fetch_array($ejecutar)) {

            $json = array(
                'serie' => $datos["serie_completa"],
                'cod_doc' => $datos["codigo_documento"],
                'estado' => $datos["estado"]
            );
        }

        if (count($json) > 0) {

            $respuesta = array('success' => true,'serie' => $json["serie"]);
            echo json_encode($respuesta);

        }
        else {

            $array_serie = generarSerieTicket();
            // print_r($array_serie);
            if (count($array_serie) > 0) {

                $serie_ticket = $array_serie[0];
                $numero_ticket = $array_serie[1];
                        
                $array_datos = array();
                array_push($array_datos, $serie_ticket,$codigo_doc,$documento,$rucEmisor,$numero_ticket,$cliente,$nombresCliente,$importeTotal,$leyenda,$moneda,$referencia,$tipoPago,$direccionCliente);

                // print_r($array_datos);

                try {

                    if (guardarTicketNuevo($array_datos)) {

                        if (guardarDetalleTicket($referencia,$serie_ticket)) {
                           
                            $respuesta = array('success' => 2,'serie' => $serie_ticket);

                            echo json_encode($respuesta);
                        }
                    }
                }
                catch (Exception $e) {
                    echo 'Error : ',  $e->getMessage(), "\n";
                }
            }
            else{
                echo "No se pudo obtener la serie del ticket";
            }
        }
    }

}

function guardarTicketNuevo($array){

    include("conexion.php");
    $hora = date("H:i:s");
    $fv = date("Y-m-d");
    $fecha= $fv. " " .$hora;

    $consulta = "INSERT INTO DOCUMENTACION_SOPORTE VALUES ('".$array[0]."','".$array[1]."','".$array[2]."','$fecha','$hora','".$array[3]."','T002','".$array[4]."','".$array[5]."','".$array[6]."',0,0,0,'".$array[7]."','".$array[8]."','".$array[9]."',0,'','".$array[10]."','','".$array[11]."','$fv','','','','','',0,0,'".$array[12]."')";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {
        return true;
    }
    else{
        return false;
    }

}

function generarSerieTicket(){

    include("conexion.php");
    $array = array();

    $consulta = "SELECT MAX(NUMERO_COMPROBANTE) FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO = 'TV'";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {

        $data = pg_fetch_row($ejecutar);
        $numero = $data[0] !== null ? "A".$data[0] : "A000000";
        $numero++;
        array_push($array,"T002-" . substr($numero,1),substr($numero,1));
        
        return $array;
    }
    else{
        return ("Error al extraer nueva serie " . pg_result_error($ejecutar));
    }
}

function guardarDetalleTicket($otm,$serie_ticket){

    include("conexion.php");
    $array = array();

    $consulta = "SELECT * FROM REPUESTO WHERE OTM = '$otm'";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {

        while ($datos = pg_fetch_array($ejecutar)) {
            
            $serie = $datos["serie_new"] == null || trim($datos["serie_new"]) == "" ? "" : " (S/N: " . trim($datos["serie_new"]). ")";
            
            $array[] = array(
                'cantidad' => $datos["cantidad"],
                'descripcion' => $datos["descripcion"] . $serie,
                'unidad_medida' => $datos["unidad_medida"],
                'precio' => $datos["precio"],
                'importe_item' => ($datos["cantidad"] * $datos["precio"]),
                'codigo_producto' => $datos["codigo_producto"],
            );
        }

        if (count($array) > 0) {

            $item = 1;
            foreach ($array as $d) {

                $query = "INSERT INTO DETALLE_DOC_SOPORTE(serie_completa,item,unidad_medida,descripcion,cantidad,precio,importe_item,cod_precio_unit,cod_afect_igv,codigo_producto,igv_item,tributo,nombre_tributo,codigo_tributo,abreviatura_tributo,percent) VALUES ('$serie_ticket','$item','".$d["unidad_medida"]."','".$d["descripcion"]."','".$d["cantidad"]."','".$d["precio"]."','".$d["importe_item"]."','','','".$d["codigo_producto"]."','0','','','','','0')";
                $ejecutar = pg_query($conexion,$query);

                $item++;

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
    else {
        return false;
    }
}



?>