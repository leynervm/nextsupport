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

if (isset($_POST["otm"])) {

	$otm = $_POST["otm"];
	$consulta = "SELECT * FROM INFORME WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion,$consulta);


	if (!$ejecutar) {
		$json = array('success' => 1);
	}
	else{

		if (pg_num_rows($ejecutar)> 0) {
			while ($datos = pg_fetch_array($ejecutar)) {
				$json = array(
					'success' => true,
					'id_informe' => $datos[0],
					'otm' => $datos[1],
					'falla' => $datos[2],
					'diagnostico' => $datos[3],
					'solucion' => $datos[4],
					'status_servicio' => $datos[5],
					'status_equipo' => $datos[6],
					'fecha' => date("d/m/Y", strtotime($datos[7])),
					'observaciones' => $datos[8]
				);
			}	
		}
		else{	
			$json = array('success' => 2);	
		}
	}
	echo json_encode($json);
}

 ?>