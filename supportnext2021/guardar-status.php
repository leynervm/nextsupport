<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$error = 0;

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



if (isset($_POST["status"])) {

	$status = (trim($_POST["status"]));
	$consulta="SELECT * FROM STATUS WHERE STATUS = '$status'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;	
	}
	else{

		if ( pg_num_rows($ejecutar) > 0) {
			$error = 2;
		}
		else{
			$consulta="INSERT INTO status (status) VALUES('$status')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;				
			}
		}
    }
    
    echo $error;
}
else if (isset($_POST['id_status_update'])) {

	$id_status = ($_POST["id_status_update"]);
	$status = ($_POST['status_update']);
	
	$consulta = "SELECT * FROM STATUS WHERE STATUS = '$status'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar)>0) {
			$error = 2;
		}
		else{
			$consulta = "UPDATE STATUS SET STATUS = '$status' WHERE ID_STATUS = '$id_status'";
			$ejecutar = pg_query($conexion,$consulta);
					
			if (!$ejecutar) {
				$error = 1;
			}
		}
	}

	echo $error;
}

 ?>