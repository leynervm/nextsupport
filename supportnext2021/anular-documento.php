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

if(isset($_POST["serie"])){

	$serie = $_POST["serie"];
	$consulta = "UPDATE DOCUMENTACION_SOPORTE SET estado = '1' WHERE SERIE_COMPLETA ='$serie'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		
		$json=array('success' => 1);
		
	}
	else{

		$json=array('success' => true);
	}
	$jsonstring = json_encode($json);
	echo $jsonstring;
}


 ?>