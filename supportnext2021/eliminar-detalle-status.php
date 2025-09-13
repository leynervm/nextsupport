<?php

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$status = "";
$new_status = "";
$estado = "";
$estatus_ingreso = "";
$hora = date(" H:i:s");
$fecha = date("Y-m-d") . $hora;
$id_usuario = $_SESSION['id_usuario'];

if (isset($_SESSION['usuario_next21'])) {

	if (time() - $_SESSION['next_time'] > $tiempo_session) {
		session_unset();
		session_destroy();
		$json = array('success' => "login");
		echo json_encode($json);
		die();
	} else {

		$_SESSION['next_time'] = time();
	}
} else {
	session_unset();
	session_destroy();
	$json = array('success' => "login");
	echo json_encode($json);
	die();
}

if (isset($_POST["id"])) {

	$id = $_POST["id"];
	$otm = $_POST["otm"];

	$consulta = "SELECT STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS  WHERE ID_DETALLE = '$id'";
	$ejecutar = pg_query($conexion, $consulta);


	//SI HAY DATOS PROCEMOS A VALIDAR ELIMINACIOPN DE ORDEN
	if (pg_num_rows($ejecutar) > 0) {

		$datos = pg_fetch_row($ejecutar);
		$status = $datos[0];

		$consulta = "SELECT status FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS WHERE otm ='$otm' ORDER BY fecha DESC";
		$ejecutar = pg_query($conexion, $consulta);

		$result = pg_fetch_row($ejecutar);
		$comparar = $result[0];

		if ($status == $comparar) {
			//SI SON IGUALES PROCEDEMOS A ELIMINAR EN ORDEN

			$consulta =  "DELETE FROM DETALLE_INGRESO WHERE ID_DETALLE = '$id'";
			$ejecutar = pg_query($conexion, $consulta);

			$updateuserTriger = "UPDATE TRIGGER_DETALLE_INGRESO SET ID_USUARIO = '$id_usuario' WHERE ID_DETALLE = '$id'";
			$ejecutarUserTrigger = pg_query($conexion, $updateuserTriger);

			$consulta = "SELECT status FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS where otm ='$otm' order by fecha desc";
			$ejecutar = pg_query($conexion, $consulta);

			if (pg_num_rows($ejecutar) > 0) {
				// NEW STATUS = NUEVO ESTATUS ACTUALIZAR DESPUES ELIMINAR
				$new_status = pg_fetch_object($ejecutar)->status;

				if ($new_status == "ENTREGADO" || $new_status == "REALIZADO" || $new_status == "EN VALIDACION" || $new_status == "DERIVADO") {
					$statusIngreso = $new_status;
				} else {
					$statusIngreso = "EN PROCESO";
				}

				// STATUS = ESTATUS ANTERIOR O ELIMINADO
				$consulta_inf = updateInforme($otm, $status, $statusIngreso);

				$consulta = "UPDATE INGRESO SET ESTADO = '$statusIngreso', STATUS = '$statusIngreso' WHERE OTM ='$otm'";
				$ejecutar = pg_query($conexion, $consulta);

				$consulta = "SELECT * FROM INFORME WHERE OTM = '$otm'";
				$ejecutar = pg_query($conexion, $consulta);

				if (pg_num_rows($ejecutar) > 0) {

					$ejecutar = pg_query($conexion, $consulta_inf);
					$json[] = array('success' => true, 'mensaje' => 'Updta Inf. si exist' . ' ESTAT -' . $new_status . ' ESTAD -' . $estado);
				} else {
					//EN CASO DE QUE NO EXISTA INFORME
					$json[] = array('success' => true, 'mensaje' => 'upd stad/status no exist inf' . ' ESTAT -' . $new_status . ' ESTAD -' . $estado);
				}
			} else {
				$consulta = "UPDATE INGRESO SET ESTADO ='PENDIENTE', STATUS = 'PENDIENTE' WHERE OTM ='$otm'";
				$ejecutar = pg_query($conexion, $consulta);

				$consulta = "SELECT * FROM INFORME WHERE OTM = '$otm'";
				$ejecutar = pg_query($conexion, $consulta);

				if (pg_num_rows($ejecutar) > 0) {
					$consulta = "DELETE FROM INFORME WHERE OTM = '$otm'";
					$ejecutar = pg_query($conexion, $consulta);

					if ($ejecutar) {

						$json[] = array('success' => true, 'mensaje' => 'Inform/rep Erased Corect si exist sin detall stat');
					}
				} else {
					$json[] = array('success' => true, 'mensaje' => 'upd correct sin exist status en detalle y sin inf');
				}
			}
		} else {
			//SI NO SON IGUALES NO PERMITIR BORRAR
			$json[] = array('success' => false);
		}
	} else {
		$json[] = array('success' => 2, 'mensaje' => 'No existe Status');
	}


	echo json_encode($json);
}

function updateInforme($otm, $status_eliminado, $statusIngreso)
{

	include("conexion.php");
	date_default_timezone_set("America/Lima");
	$consulta = "SELECT STATUS,DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS WHERE otm ='$otm' and status = '$status_eliminado' ORDER BY fecha DESC";
	$ejecutar = pg_query($conexion, $consulta);
	$row = pg_fetch_object($ejecutar);

	if ($status_eliminado == "ACCION / SOLUCION") {
		$descripcion_solucion = empty($row) ? '' : $row->descripcion;
		$consulta_inf = "UPDATE INFORME SET STATUS_SERVICIO = '$statusIngreso', SOLUCION = '$descripcion_solucion', STATUS_EQUIPO = '' WHERE OTM = '$otm'";
	} else if ($status_eliminado == "DIAGNOSTICO") {
		$descripcion_diagnostico = empty($row) ? '' : $row->descripcion;

		if (empty($row)) {
			$consulta_inf = "DELETE FROM INFORME WHERE OTM = '$otm'";
		} else {
			$consulta_inf = "UPDATE INFORME SET STATUS_SERVICIO = '$statusIngreso', DIAGNOSTICO = '$descripcion_diagnostico', STATUS_EQUIPO = '' WHERE OTM = '$otm'";
		}
	} else {
		$consulta_inf = "UPDATE INFORME SET STATUS_SERVICIO = '$statusIngreso',OBSERVACIONES ='' WHERE OTM = '$otm'";
	}

	return $consulta_inf;

	// $ejecutar = pg_query($conexion, $consulta_inf);
}
