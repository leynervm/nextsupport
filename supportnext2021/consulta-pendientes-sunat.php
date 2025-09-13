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

#ESTA CONSULTA SERIA PARA CUANDO TODOS MIS COMPROBANTES ANTERIORES ESTEN ENVIADOS CORRECTAMENTE A SUNAT CUANDO NO HUBIESEN PASADO LA FECHA DE ENVIO-PERO COMO HAY QUE SE PASARON LA FECHA DE VENCIMIENTO POR ESO UTILIZO LA SEGUNDA CONSULTA
#$consulta ="SELECT *, EXTRACT(DAY FROM age(timestamp 'now()',date(fecha_emision))) as diferencia_dias,(timestamp 'now()') as hoy FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV') AND ESTADO = '' AND EXTRACT(DAY FROM age(timestamp 'now()',date(fecha_emision))) > 0  ORDER BY SERIE_COMPLETA DESC";

#PARA VALIDAR DOCUMENTOS QUE NO FALTEN ENVIAR Y SE REGITRARON HASTA HACE 3 DIAS ATRAS, PORQUE SI NO LE PONGO LIMITE ME VALIDARA CON LOS ANTIGUOS QUE ESTAN SIN ENVIAR PORQUE SU LIMITE DE ENVIO SE PASO Y ESTAN PENDIENTES Y ESOS ME BLOQUEARAN PARA ENVIAR
$consulta ="SELECT *, EXTRACT(DAY FROM age(timestamp 'now()',date(fecha_emision))) as diferencia_dias,(timestamp 'now()') as hoy FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO NOT IN('TV') AND ESTADO = '' AND EXTRACT(DAY FROM age(timestamp 'now()',date(fecha_emision))) BETWEEN 1 AND 3 ORDER BY SERIE_COMPLETA DESC";

$ejecutar = pg_query($conexion,$consulta);

if ($ejecutar) {
	if (pg_num_rows($ejecutar) > 0) {
		$json = array('success' => false);
		echo json_encode($json);
	}
	else{
		$json = array('success' => true);
		echo json_encode($json);
	}
}
else{
	echo 'Error de consulta ' . pg_result_error($ejecutar);
}


 ?>