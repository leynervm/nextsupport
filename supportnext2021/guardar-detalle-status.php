<?php

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$id_usuario = "";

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
// $arrayDetalle = array();

if (isset($_POST['otm'])) {

	$otm = trim($_POST['otm']);
	$status = ($_POST["status"]);
	$descripcion = ($_POST["descripcion"]);
	$informacion = ($_POST["informacion"]);
	$id_usuario = $_SESSION['id_usuario'];
	$fecha = date("Y-m-d") . date(" H:i:s");
	$isRealizado = false;
	$isEntregado = false;
	$isValidacion = false;
	$isDerivado = false;

	$consulta = "SELECT STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS = STATUS.ID_STATUS WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if (pg_num_rows($ejecutar) > 0) {

		while ($datos = pg_fetch_array($ejecutar)) {

			if ($datos[0] == "REALIZADO") {
				$isRealizado = true;
			}
			if ($datos[0] == "ENTREGADO") {
				$isEntregado =  true;
			}
		}

		$consulta = "SELECT STATUS FROM STATUS WHERE id_status = '$status'";
		$ejecutar = pg_query($conexion, $consulta);
		$name_status = pg_fetch_object($ejecutar)->status;
		$entregado = $name_status == "ENTREGADO" ? true : false;
		$validaciones = false;

		if ($name_status == "ENTREGADO" || $name_status == "REALIZADO" || $name_status == "EN VALIDACION" || $name_status == "DERIVADO") {

			$statusGuardar = $name_status;

			if ($name_status == "ENTREGADO") {

				if ($isRealizado == false) {
					$validaciones = true;
					$json = array('success' => 8, 'respuesta' => 'Primero debe estar Realizado para ser entregado');
				}
			} else if ($name_status == "REALIZADO") {

				if ($isRealizado == true) {
					$validaciones = true;
					$json = array('success' => 2, 'respuesta' => 'Ya se encuentra REALIZADO');
				}
			} else {

				if ($isRealizado == true) {
					$validaciones = true;
					$json = array('success' => 9, 'respuesta' => 'Equipo está en espera de ser ENTREGADO');
				}
			}
		} else {

			$statusGuardar = "EN PROCESO";
			if ($isRealizado == true) {
				$validaciones = true;
				$json = array('success' => 9, 'respuesta' => 'No puedes guardar despues de Realizado');
			}
		}

		if (!$validaciones) {

			$consulta = "INSERT INTO DETALLE_INGRESO(otm,fecha,id_status,descripcion,informacion,id_usuario) VALUES('$otm','$fecha','$status','$descripcion','$informacion', '$id_usuario')";
			$ejecutar = pg_query($conexion, $consulta);
			$json = updateStatusIngreso($otm, $statusGuardar, $entregado);
		}
	} else {

		$consulta = "SELECT STATUS FROM STATUS WHERE id_status = '$status'";
		$ejecutar = pg_query($conexion, $consulta);
		$name_status = pg_fetch_object($ejecutar)->status;
		$entregado = $name_status == "ENTREGADO" ? true : false;

		if ($name_status == "ENTREGADO" || $name_status == "REALIZADO" || $name_status == "EN VALIDACION" || $name_status == "DERIVADO") {

			$statusGuardar = $name_status;
		} else {

			$statusGuardar = "EN PROCESO";
		}

		$consulta = "INSERT INTO DETALLE_INGRESO (otm,fecha,id_status,descripcion,informacion,id_usuario) VALUES('$otm','$fecha','$status','$descripcion','$informacion', '$id_usuario')";
		$ejecutar = pg_query($conexion, $consulta);
		$json = updateStatusIngreso($otm, $statusGuardar, $entregado);
	}


	$jsonstring = json_encode($json);
	echo $jsonstring;
}

function updateStatusIngreso($otm, $status, $entregado)
{

	include('conexion.php');
	$json = array();
	date_default_timezone_set("America/Lima");

	$consulta = "UPDATE INGRESO SET ESTADO ='$status', STATUS = '$status',F_ULT_PROGRESO='" . date("Y-m-d") . "' WHERE OTM ='$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if ($ejecutar) {

		if ($entregado == true) {
			$json = array('success' => 7);
		} else {
			$json = array('success' => true);
		}
	}

	return $json;
}
