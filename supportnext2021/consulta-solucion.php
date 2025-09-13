<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$sol = array("ACCION/SOLUCION","ACCION / SOLUCION","ACCIÓN/SOLUCIÓN","ACCIÓN / SOLUCIÓN");
$diag = array("DIAGNOSTICO","DIAGNÓSTICO");
$error = 10;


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

	$validarDiag=false;
	$validarSoluc=false;
	$validarReal=false;
	$validarEntreg=false;

	$otm = $_POST["otm"];
	$consulta = "SELECT ID_DETALLE, OTM, FECHA, DETALLE_INGRESO.ID_STATUS, STATUS, DESCRIPCION, INFORMACION FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm' ORDER BY FECHA DESC";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar) > 0) {
			while ($datos = pg_fetch_array($ejecutar)) {

				if ($datos[4] == "ENTREGADO") {
					$validarEntreg = true;
					
				}
				if ($datos[4] == "REALIZADO") {
					$validarReal = true;
				}
				
			    foreach($sol as $s){
					if ($datos[4] == $s) {
						$validarSoluc = true;
					}
				}
			    foreach($diag as $d){	
				    if ($datos[4] == $d) {
						$validarDiag = true;
					}
			    }
			}		
		}
		else{
			$error = 2;
		}		
	}

	if ($validarEntreg == true) {
		$error = 5;
	}
	else if ($validarReal == true) {
		$error = 4;
	}
	else if ($validarSoluc == true) {
		$error = 0;
	}
	else if ($validarDiag == true) {
		$error = 3;
	}
	
	echo $error;
}
else if (isset($_POST["otm_salida"])) {
	
	$salida = false;
	$otm = $_POST["otm_salida"];
	$consulta = "SELECT ID_DETALLE, OTM, FECHA, DETALLE_INGRESO.ID_STATUS, STATUS, DESCRIPCION, INFORMACION FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {
			while ($datos = pg_fetch_array($ejecutar)) {

				if ($datos["status"] == "ENTREGADO") {
					$salida = true;
				}
				if ($datos["status"] == "REALIZADO") {
					$salida = true;
				}
			}
			if ($salida == true) {
				$error = 0;
			}
			else{
				$error = 3;
			}
		}
		else{
			$error = 2;
		}
	}
	
	echo $error;
}


?>