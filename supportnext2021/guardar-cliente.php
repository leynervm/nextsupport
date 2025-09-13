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


if (isset($_POST['dni'])) {

	$dni = ($_POST["dni"]);
	$nombres = ($_POST['nombres']);
	$telefono = ($_POST["telefono"]);
	$direccion = ($_POST["direccion"]);
	$correo = ($_POST["correo"]);
	
	$consulta = "SELECT * FROM CLIENTE WHERE DNI_RUC = '$dni'";
	$ejecutar = pg_query($conexion,$consulta);
	
	if (!$ejecutar) {
		$error = 1;
	}
	else{

		if (pg_num_rows($ejecutar) > 0) {
			$error = 2;
		}
		else{

			$consulta="INSERT INTO CLIENTE  VALUES('$nombres','$dni','$direccion','$telefono','$correo')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}
	echo $error;
}
else if (isset($_POST['dni_update'])) {
	
	$dni = ($_POST["dni_update"]);
	$telefono = ($_POST["telefono_update"]);
	$direccion = ($_POST["direccion_update"]);
	$correo = ($_POST["correo_update"]);

	$consulta = "SELECT * FROM CLIENTE WHERE DNI_RUC = '$dni'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar) > 0) {
			$consulta = "UPDATE CLIENTE SET DIRECCION = '$direccion', TELEFONO = '$telefono', CORREO = '$correo' WHERE DNI_RUC = '$dni'";
			$ejecutar = pg_query($conexion,$consulta);
					
			if (!$ejecutar) {
				$error = 1;
			}
		}
		else{
		
			$error = 2;
			
		}
	}

	echo $error;
}

 ?>


