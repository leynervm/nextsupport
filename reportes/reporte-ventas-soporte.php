<?php 

include("../supportnext2021/conexion.php");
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

$lista = '';
$tabla = '';
$partida = 1;
$guion = "";

if (isset($_POST['fecha'])) {

    $fecha = ($_POST['fecha']);
    $fecha = date("Y-m-d", strtotime($fecha));

    $consulta = "SELECT SERIE_COMPLETA, DOCUMENTO,CODIGO_DOCUMENTO, TO_CHAR(FECHA_EMISION,'YYYY-MM-DD') AS FECHA,DOCUMENTO_CLIENTE,RAZON_SOCIAL_CLIENTE,IMPORTE_TOTAL,REFERENCIA,TIPO_PAGO,ESTADO FROM DOCUMENTACION_SOPORTE WHERE TO_CHAR(FECHA_EMISION,'YYYY-MM-DD')='$fecha'";
    $ejecutar = pg_query($conexion, $consulta);

    if ($ejecutar) {
 
        while ($datos = pg_fetch_array($ejecutar)) {

            $guion = $datos["codigo_documento"] == "07" ? "-" : "";
            $otm = strlen(trim($datos["referencia"])) == 6 ? "OT-" : "";
            $tachado = $datos["estado"] == "1" ? "tachado" : "";

            $tabla = $tabla. '
                <tr id="'.$datos["serie_completa"].'" class="'.$tachado.'">
                    <td class="align-middle py-2 m-0 px-1 col_1">'.date("d/m/Y", strtotime($datos["fecha"])).'</td>
                    <td class="align-middle py-2 m-0 px-1 text-left col_2">'.$datos["serie_completa"].'</td>
                    <td class="align-middle py-2 m-0 px-1 text-center col_3">'.$datos["documento"].'</td>                   
                    <td class="align-middle py-2 m-0 px-3 text-justify col_4">'.$datos["documento_cliente"]. '</td>
                    <td class="align-middle py-2 m-0 px-1 text-uppercase text-left col_5">'.$datos["razon_social_cliente"].'</td>
                    <td class="align-middle py-2 m-0 px-1 text-center col_6">'.$guion.$datos["importe_total"].'</td>
                    <td class="align-middle py-2 m-0 px-1 text-center col_7">'.$otm.$datos["referencia"].'</td>
                    <td class="align-middle py-2 m-0 px-1 text-center col_8">'.$datos["tipo_pago"].'</td></tr>';
        }

        $tabla = $tabla . '<tr>
            <td colspan="6" class="align-middle py-2 m-0 px-1 text-right col_9"><b>Total Ingresos : <b></td>
            <td colspan="2" class="align-middle py-2 m-0 px-1 text-right col_9"><b>S/. 0.00 <b></td>
            </tr>
            <tr>
            <td colspan="6" class="align-middle py-2 m-0 px-1 text-right col_9"><b>Total Anulaciones : <b></td>
            <td colspan="2" class="align-middle py-2 m-0 px-1 text-right col_9"><b>S/. 0.00 <b></td>
            </tr>
            <tr>
                <td colspan="6" class="align-middle py-2 m-0 px-1 text-right col_9"><b>Resumen Total de Ventas : <b></td>
                <td colspan="2" class="align-middle py-2 m-0 px-1 text-right col_9"><b>S/. 0.00 <b></td>
            </tr>
            ';

        echo $tabla;
    }
}






?>