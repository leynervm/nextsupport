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


if (isset($_POST["marca"])) {

	$marca = trim(($_POST["marca"]));
	$consulta = "SELECT * FROM MARCA WHERE MARCA = '$marca'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {
			$error = 2;
		}
		else{

			$consulta = "INSERT INTO MARCA (marca) VALUES('$marca')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}

	echo $error;
}
else if (isset($_POST['id_marca_update'])) {

	$id_marca = ($_POST["id_marca_update"]);
	$marca = ($_POST['marca_update']);
	
	$consulta = "SELECT * FROM MARCA WHERE MARCA = '$marca'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar)>0) {
			$error = 2;
		}
		else{
			$consulta = "UPDATE MARCA SET MARCA = '$marca' WHERE ID_MARCA = '$id_marca'";
			$ejecutar = pg_query($conexion,$consulta);
			
			if (!$ejecutar) {
				$error = 1;
			}
		}
	}

	echo $error;
}

 ?>