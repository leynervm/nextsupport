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


if (isset($_POST["id_repuesto"])) {

	$id_repuesto = ($_POST["id_repuesto"]);
	$otm = ($_POST["otm"]);
	$precio = ($_POST["precio"]);
	$cantidad = ($_POST["cantidad"]);
	$serie_nueva =  ($_POST["serie_nueva"]);
	$serie_antigua = ($_POST["serie_antigua"]);
	$fecha = date("Y-m-d H:i:s");

	if ($precio < 100000000) {

		if ($id_repuesto == '') {

			$descripcion = ($_POST["descripcion"]);
			$unidad = ($_POST["unidad"]);
			$codigo = ($_POST["codigo"]);

			$consulta = "INSERT INTO REPUESTO (OTM, CANTIDAD, DESCRIPCION, SERIE_NEW, SERIE_OLD,PRECIO,UNIDAD_MEDIDA,CODIGO_PRODUCTO, FECHA) VALUES ('$otm','$cantidad','$descripcion','$serie_nueva','$serie_antigua','$precio','$unidad','$codigo', '$fecha')";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {

				$json = updateCodigoProducto($otm);
			}
		} else {
			$consulta = "SELECT * FROM REPUESTO WHERE ID_REPUESTO = '$id_repuesto'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {
				if (pg_num_rows($ejecutar) > 0) {
					$consulta = "UPDATE REPUESTO SET CANTIDAD = '$cantidad', SERIE_NEW = '$serie_nueva', PRECIO = '$precio' WHERE ID_REPUESTO = '$id_repuesto'";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						$json = updateCostoIngreso($otm);
					}
				} else {
					$consulta = "INSERT INTO REPUESTO (OTM, CANTIDAD, DESCRIPCION, SERIE_NEW, SERIE_OLD,PRECIO,UNIDAD_MEDIDA,CODIGO_PRODUCTO,FECHA) VALUES ('$otm','$cantidad', '$descripcion', '$serie_nueva', '$serie_antigua','$precio','$unidad','$codigo','$fecha')";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						$json = updateCostoIngreso($otm);
					}
				}
			}
		}
	} else {
		$json = array('success' => 4, 'respuesta' => $precio);
	}
	echo json_encode($json);
}


function updateCodigoProducto($otm)
{
	include("conexion.php");
	$json = array();
	$errores = 0;

	$consulta = "SELECT * FROM REPUESTO WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {
			while ($datos = pg_fetch_array($ejecutar)) {
				$idItem = $datos[0];
				if (trim($datos[8]) == "") {

					$consulta = "UPDATE REPUESTO SET CODIGO_PRODUCTO = '$idItem' WHERE ID_REPUESTO = '$idItem'";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$errores = 1;
						die();
					}
				}
			}

			if ($errores == 0) {
				$json = updateCostoIngreso($otm);
			} else {
				$json = array('success' => 1);
			}
		} else {
			$json = updateCostoIngreso($otm);
		}
	}
	return $json;
}

function updateCostoIngreso($otm)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT (PRECIO*CANTIDAD) AS PRECIO FROM REPUESTO WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {
			$costoServicio = 0;
			while ($datos = pg_fetch_array($ejecutar)) {
				$costoServicio = $costoServicio + $datos[0];
			}

			if ($costoServicio < 100000000) {
				$consulta = "UPDATE INGRESO SET COSTO_SERVICIO = '$costoServicio' WHERE OTM = '$otm'";
				$ejecutar = pg_query($conexion, $consulta);


				if (!$ejecutar) {
					$json = array('success' => 1);
					die();
				} else {
					$json = array('success' => true, 'respuesta' => $costoServicio);
				}
			} else {
				$json = array('success' => 3, 'respuesta' => $costoServicio);
			}
		} else {
			$consulta = "UPDATE INGRESO SET COSTO_SERVICIO = '0.00' WHERE OTM = '$otm'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {
				$json = array('success' => true, 'respuesta' => '0.00');
			}
		}
	}
	return $json;
}
