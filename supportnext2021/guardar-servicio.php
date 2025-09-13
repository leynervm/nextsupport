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

if (isset($_POST["codigoSave"])) {

	$codigoSave = ($_POST["codigoSave"]);
	$descripcion = ($_POST["descripcion"]);
	$precio = ($_POST["precio"]);
	$codigo1 = ($_POST["codigo1"]);

	$json = guardarServicio($codigoSave, $descripcion, $precio, $codigo1);
	echo json_encode($json);
} else if (isset($_POST["idServicioUpdate"])) {

	$idServicioUpdate = ($_POST["idServicioUpdate"]);
	$descripcion = ($_POST["descripcion"]);
	$precio = ($_POST["precio"]);
	$codigo = ($_POST["codigo"]);

	$json = updateServicio($idServicioUpdate, $codigo, $descripcion, $precio);
	echo json_encode($json);
} else if (isset($_POST["idServicioDelete"])) {

	$idServicioDelete = ($_POST["idServicioDelete"]);
	$json = eliminarServicio($idServicioDelete);
	echo json_encode($json);
} else if (isset($_POST["servicioIngresado"])) {

	$servicioIngresado = ($_POST["servicioIngresado"]);
	$json = obtenerDatosServicio($servicioIngresado);
	echo json_encode($json);
} else if (isset($_POST["codigoValidar"])) {

	$codigoValidar = ($_POST["codigoValidar"]);
	$json = validarCodigoExistente($codigoValidar);
	echo json_encode($json);
}

function guardarServicio($codigo, $descripcion, $precio, $codigo1)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE DESCRIPCION = '$descripcion'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {
			$json = array('success' => 2);
		} else {

			$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE CODIGO = '$codigo'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {
				if (pg_num_rows($ejecutar) > 0) {

					$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE CODIGO = '$codigo1'";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						if (pg_num_rows($ejecutar) > 0) {
							$json = array('success' => 3);
						} else {
							$consulta = "INSERT INTO SERVICIO_SOPORTE (CODIGO,DESCRIPCION,UNIDAD_MEDIDA,PRECIO) VALUES ('$codigo1','$descripcion','ZZ','$precio')";
							$ejecutar = pg_query($conexion, $consulta);

							if (!$ejecutar) {
								$json = array('success' => 1);
								die();
							} else {
								$json = array('success' => true);
							}
						}
					}
				} else {
					$consulta = "INSERT INTO SERVICIO_SOPORTE (CODIGO,DESCRIPCION,UNIDAD_MEDIDA,PRECIO) VALUES ('$codigo','$descripcion','ZZ','$precio')";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						$json = array('success' => true);
					}
				}
			}
		}
	}

	return $json;
}

function updateServicio($idServicio, $codigo, $descripcion, $precio)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE ID_SERVICIO = '$idServicio'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {

		if (pg_num_rows($ejecutar) > 0) {

			$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE DESCRIPCION = '$descripcion'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {
				if (pg_num_rows($ejecutar) > 0) {
					$consulta = "UPDATE SERVICIO_SOPORTE SET PRECIO = '$precio' WHERE ID_SERVICIO = '$idServicio'";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						$json = array('success' => true);
					}
				} else {
					$consulta = "UPDATE SERVICIO_SOPORTE SET DESCRIPCION = '$descripcion', PRECIO = '$precio' WHERE ID_SERVICIO = '$idServicio'";
					$ejecutar = pg_query($conexion, $consulta);

					if (!$ejecutar) {
						$json = array('success' => 1);
						die();
					} else {
						$json = array('success' => true);
					}
				}
			}
		} else {
			$json = array('success' => 2);
		}
	}
	return $json;
}

function eliminarServicio($idServicio)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE ID_SERVICIO = '$idServicio'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {

			$consulta = "DELETE FROM SERVICIO_SOPORTE WHERE ID_SERVICIO = '$idServicio'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			} else {
				$json = array('success' => true);
			}
		} else {
			$json = array('success' => 2);
		}
	}
	return $json;
}

function obtenerDatosServicio($servicio)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE DESCRIPCION = '$servicio'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {

			while ($datos = pg_fetch_array($ejecutar)) {
				$json = array(
					'success' => true,
					'codigo' => $datos[1],
					'unidad_medida' => $datos[3],
					'precio' => number_format($datos[4], 2, ".", "")
				);
			}
		} else {
			$json = array('success' => 2);
		}
	}
	return $json;
}

function validarCodigoExistente($codigoValidar)
{

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM SERVICIO_SOPORTE WHERE CODIGO = '$codigoValidar'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$json = array('success' => 1);
		die();
	} else {
		if (pg_num_rows($ejecutar) > 0) {

			$json = array('success' => true);
		} else {
			$json = array('success' => false);
		}
	}
	return $json;
}
