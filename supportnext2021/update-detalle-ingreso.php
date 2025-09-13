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


if (isset($_POST['id_dt'])) {

	$id_detalle = $_POST["id_dt"];
	$descripcion = $_POST['descripcion'];
	$observaciones = $_POST['observacion'];
	$id_usuario = $_SESSION['id_usuario'];
	
	$descripcion = ($descripcion);
	$observaciones = ($observaciones);

	$consulta = "UPDATE DETALLE_INGRESO SET DESCRIPCION = '$descripcion', INFORMACION = '$observaciones', ID_USUARIO = '$id_usuario' WHERE ID_DETALLE = '$id_detalle'";
	$ejecutar = pg_query($conexion,$consulta);
			
	if (!$ejecutar) {
		$error = 1;
	}
	else{
		$consulta = "SELECT OTM,STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS WHERE ID_DETALLE = '$id_detalle'";
		$ejecutar = pg_query($conexion,$consulta);
		if ($ejecutar) {
			if (pg_num_rows($ejecutar)>0) {
				$data = pg_fetch_row($ejecutar);
				$otm = $data[0];
				$status = $data[1];

				if ($status == "DIAGNOSTICO") {
					$consulta = "UPDATE INFORME SET DIAGNOSTICO = '$descripcion'WHERE OTM = '$otm'";
					$ejecutar = pg_query($conexion,$consulta);
					if (!$ejecutar) {
						$error = 1;
					}
				}
				else if ($status == "ACCION / SOLUCION" || $status == "ACCION/SOLUCION") {
					$consulta = "UPDATE INFORME SET SOLUCION = '$descripcion'WHERE OTM = '$otm'";
					$ejecutar = pg_query($conexion,$consulta);
					if (!$ejecutar) {
						$error = 1;
					}
				}
				if ($status == "ENTREGADO") {
					$consulta = "UPDATE INFORME SET observaciones = '$descripcion'WHERE OTM = '$otm'";
					$ejecutar = pg_query($conexion,$consulta);
					if (!$ejecutar) {
						$error = 1;
					}
				}
			}
			else{
				$error = 2;
			}
		}
		else{
			$error = 1;
		}
	}

	echo $error;
}
