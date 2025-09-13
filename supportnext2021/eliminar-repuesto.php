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


if (isset($_POST['id_repuesto'])) {

	$id_repuesto = ($_POST['id_repuesto']);
	$otm = ($_POST['otm']);

	$consulta = "DELETE FROM REPUESTO WHERE ID_REPUESTO = '$id_repuesto'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	}
	else{
		$json = updateCostoIngreso($otm);
	}

	echo json_encode($json);
}

function updateCostoIngreso($otm){

	include("conexion.php");
	$json = array();

	$consulta = "SELECT PRECIO FROM REPUESTO WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
	    die();
	}
	else{
		if (pg_num_rows($ejecutar) > 0) {
			$costoServicio = 0;
			while ($datos = pg_fetch_array($ejecutar)) {
			    $costoServicio = $costoServicio + number_format($datos[0],2,".","");
			}

			$consulta = "UPDATE INGRESO SET COSTO_SERVICIO = '$costoServicio' WHERE OTM = '$otm'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
			    die();
			}
			else{
				$json = array('success' => true, 'respuesta' => $costoServicio);
			}
		}
		else{
			$consulta = "UPDATE INGRESO SET COSTO_SERVICIO = '0.00' WHERE OTM = '$otm'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
			    die();
			}
			else{
				$json = array('success' => true, 'respuesta' => '0.00');
			}
		}
	}  
	return $json;
}

 ?>