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


if (isset($_POST['id_privilegio'])) {
	
	$id_privilegio = ($_POST['id_privilegio']);

    $consulta = "SELECT * FROM TIPO_USUARIO INNER JOIN PRIVILEGIO ON PRIVILEGIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_PRIVILEGIO WHERE TIPO_USUARIO.ID_PRIVILEGIO = '$id_privilegio'";
		$ejecutar = pg_query($conexion,$consulta);

	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);		
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {

		$json = array('success' => false, 'mensaje' => $error);
	}
	else{

		$json = array('success' => true, 'datos' => pg_fetch_object($resultado), 'registros' => pg_num_rows($resultado));	
		
	}

	echo json_encode($json);

}

 ?>