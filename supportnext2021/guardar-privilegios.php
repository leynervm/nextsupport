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


if (isset($_POST["json"])) {
	
	$array = json_decode($_POST['json'],true);

	$consulta = "SELECT * FROM PRIVILEGIO WHERE ID_PRIVILEGIO = '".$array[0]."'";
	
	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorF = pg_result_error($resultado);

	if ( strlen($errorF) > 0 ) {

		$json = array('success' => false, 'mensaje' => $errorF);
	}
	else{

		if (pg_num_rows($resultado) > 0) {
			
			$consulta = "UPDATE PRIVILEGIO SET 
			VER_INGRESO = '".valor($array,1)."',
			S_INGRESO='".valor($array,2)."',
			U_INGRESO='".valor($array,3)."',
			D_INGRESO='".valor($array,4)."', 
			VER_DETALLE='".valor($array,5)."',
			S_DETALLE='".valor($array,6)."',
			U_DETALLE='".valor($array,7)."',
			D_DETALLE='".valor($array,8)."',
			VER_CLIENTE='".valor($array,9)."',
			S_CLIENTE='".valor($array,10)."',
			U_CLIENTE='".valor($array,11)."',
			D_CLIENTE='".valor($array,12)."',
			VER_EQUIPO='".valor($array,13)."',
			S_EQUIPO='".valor($array,14)."',
			U_EQUIPO='".valor($array,15)."',
			D_EQUIPO='".valor($array,16)."',
			VER_MARCA='".valor($array,17)."',
			S_MARCA='".valor($array,18)."',
			U_MARCA='".valor($array,19)."',
			D_MARCA='".valor($array,20)."',
			VER_STATUS='".valor($array,21)."',
			S_STATUS='".valor($array,22)."',
			U_STATUS='".valor($array,23)."',
			D_STATUS='".valor($array,24)."',
			VER_USUARIO='".valor($array,25)."',
			S_USUARIO='".valor($array,26)."',
			U_USUARIO='".valor($array,27)."',
			D_USUARIO='".valor($array,28)."',
			VER_TIPO_USUARIO='".valor($array,29)."',
			S_TIPO_USUARIO='".valor($array,30)."',
			U_TIPO_USUARIO='".valor($array,31)."',
			D_TIPO_USUARIO='".valor($array,32)."',
			VER_PARTES='".valor($array,33)."',
			S_PARTES='".valor($array,34)."',
			U_PARTES='".valor($array,35)."',
			D_PARTES='".valor($array,36)."',
			VER_SERVICIOS='".valor($array,37)."',
			S_SERVICIOS='".valor($array,38)."',
			U_SERVICIOS='".valor($array,39)."',
			D_SERVICIOS='".valor($array,40)."',
			VER_COMPROBANTES='".valor($array,41)."',
			VER_REGULARIZAR='".valor($array,42)."',
			VER_CUESTIONARIO='".valor($array,43)."',
			VER_COTIZACION='".valor($array,44)."'
			WHERE ID_PRIVILEGIO = '".$array[0]."'";

			if (!pg_connection_busy()) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$error = pg_result_error($resultado);

			if ( strlen($error) > 0 ) {

				$json = array('success' => false, 'mensaje' => $error);
			}
			else{
				$json = array('success' => true,'mensaje' => "Privilegios actualizados corectamente", 'Accion' => $consulta);
			}
		}
		else{

			$consulta = "INSERT INTO PRIVILEGIO VALUES (";

			for ($i=0; $i < count($array) ; $i++) {

				$coma = ($i == count($array)-1) ? "" : ", ";
				$consulta.= "'".valor($array[$i])."'" . $coma;

			}	

			$consulta.=")";

			if (!pg_connection_busy()) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorS = pg_result_error($resultado);

			if ( strlen($errorS) > 0 ) {

				$json = array('success' => false, 'mensaje' => $errorS);
			}
			else{
				$json = array('success' => true, 'mensaje' => "Privilegios guardados correctamente", 'Accion' => $consulta);
			}
		}
	}

	echo json_encode($json);
	
}

function valor($array,$index){
	$valor = (boolval($array[$index]) ? 'true' : 'false');
	return $valor;
}


 ?>