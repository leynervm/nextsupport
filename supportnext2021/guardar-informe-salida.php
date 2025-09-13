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

$sol = array("ACCION/SOLUCION", "ACCION / SOLUCION", ("ACCIÓN/SOLUCIÓN"), ("ACCIÓN / SOLUCIÓN"));
$isSolucionado = false;
$isDiagnosticado = false;
$isRealizado = false;
$isEntregado = false;
$diagnostico = '';
$solucion = '';
$status_servicio = '';
$observaciones = '';

if (isset($_POST['otm'])) {

	$otm = ($_POST["otm"]);
	$falla = ($_POST["falla"]);
	$estado_equipo = $_POST["estado_equipo"];
	$hora = date(" H:i:s");
	$fecha = date("Y-m-d") . $hora;


	$consulta = "SELECT * FROM INFORME WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if (pg_num_rows($ejecutar) > 0) {

		$consulta = "SELECT STATUS,DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS WHERE otm ='$otm' ORDER BY fecha DESC";
		$ejecutar = pg_query($conexion, $consulta);


		while ($datos = pg_fetch_array($ejecutar)) {

			if (trim($datos[0]) == "ENTREGADO") {
				if (!$isEntregado) {
					$observaciones = trim($datos[1]);
				}
				$isEntregado = true;
			}

			if (trim($datos[0]) == "REALIZADO") {
				$isRealizado = true;
			}

			foreach ($sol as $s) {
				if (trim($datos[0]) == $s) {
					if (!$isSolucionado) {
						$solucion = $datos[1];
					}
					$isSolucionado = true;
				}
			}

			if (trim($datos[0]) == "DIAGNOSTICO" || trim($datos[0]) == ("DIAGNÓSTICO")) {
				if (!$isDiagnosticado) {
					$diagnostico = $datos[1];
				}
				$isDiagnosticado = true;
			}
		}

		if ($isEntregado == true) {
			$status_servicio = "ENTREGADO";
		} else if ($isRealizado == true) {
			$status_servicio = "REALIZADO";
		} else if ($isSolucionado == true) {
			$status_servicio = "ACCIÓN / SOLUCION";
		} else if ($isDiagnosticado == true) {
			$status_servicio = "DIAGNOSTICADO";
		} else {
			$status_servicio = "EN PROCESO";
		}

		if ($estado_equipo == "") {

			$consulta = "UPDATE INFORME SET DIAGNOSTICO = '$diagnostico', SOLUCION = '$solucion', STATUS_SERVICIO = '$status_servicio', FECHA = '$fecha',observaciones='$observaciones' WHERE OTM = '$otm'";
		} else {

			$consulta = "UPDATE INFORME SET DIAGNOSTICO = '$diagnostico', SOLUCION = '$solucion', STATUS_SERVICIO = '$status_servicio', STATUS_EQUIPO = '$estado_equipo', FECHA = '$fecha',observaciones='$observaciones' WHERE OTM = '$otm'";
		}


		$ejecutar = pg_query($conexion, $consulta);

		if (!$ejecutar) {
			$json = array('success' => 1);
		} else {
			$json = array('success' => true,);
		}
	} else {

		$consulta = "SELECT STATUS,DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON STATUS.ID_STATUS = DETALLE_INGRESO.ID_STATUS where otm ='$otm' ORDER BY fecha DESC";
		$ejecutar = pg_query($conexion, $consulta);


		if (pg_num_rows($ejecutar) > 0) {

			$data = pg_fetch_row($ejecutar);

			if (trim($data[0]) == "DIAGNOSTICO" || trim($data[0]) == ("DIAGNÓSTICO")) {

				$consulta = "INSERT INTO INFORME(otm, falla, diagnostico, solucion , status_servicio, status_equipo, fecha, observaciones)  VALUES('$otm','$falla','" . $data[1] . "','','EN PROCESO','$estado_equipo','$fecha','$observaciones')";
				$ejecutar = pg_query($conexion, $consulta);

				if (!$ejecutar) {
					$json = array('success' => 1);
				} else {
					$json = array('success' => true,);
				}
			} else {

				foreach ($sol as $s) {

					if (trim($data[0]) == $s) {
						$isSolucionado = true;
					}
				}

				if ($isSolucionado == true) {

					$consulta = "INSERT INTO INFORME(otm, falla, diagnostico, solucion , status_servicio, status_equipo, fecha, observaciones)  VALUES('$otm','$falla','','" . trim($data[1]) . "','" . trim($data[0]) . "','$estado_equipo','$fecha','$observaciones')";
				} else {
					$consulta = "INSERT INTO INFORME(otm, falla, diagnostico, solucion , status_servicio, status_equipo, fecha, observaciones)  VALUES('$otm','$falla','','','" . trim($data[0]) . "','$estado_equipo','$fecha','$observaciones')";
				}

				$ejecutar = pg_query($conexion, $consulta);

				if (!$ejecutar) {
					$json = array('success' => 1);
				} else {
					$json = array('success' => true,);
				}
			}
		} else {
			$json = array('success' => 2, 'respuesta' => 'No hay ningun status guardado');
		}
	}

	$jsonstring = json_encode($json);
	echo $jsonstring;
}
