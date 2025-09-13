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

if (isset($_POST['dni'])) {

	$hora = date(" H:i:s");
	$fecha = date("Y-m-d") . $hora;
	$f_ult_proceso = date("Y-m-d");

	$dni = ($_POST['dni']);
	$equipo = ($_POST["equipo"]);
	$marca = ($_POST["marca"]);
	$modelo = ($_POST["modelo"]);
	$serie = ($_POST["serie"]);
	$descripcion = ($_POST["descripcion"]);
	$falla = ($_POST["falla"]);
	$estado = "PENDIENTE";
	$servicio = ($_POST['servicio']);
	$contacto = ($_POST['contacto']);
	$celular = ($_POST['celular']);
	$usuario_acceso = ($_POST['usuario']);
	$name_pc = gethostbyaddr($_SERVER['REMOTE_ADDR']);
	$array = json_decode($_POST['jsonCliente'], true);

	// $n="A0000000"; 
	// $n++;
	// $otm=substr($n, 1,7);

	$consulta = "SELECT * FROM INGRESO";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (strlen($error) > 0) {

		$json = array('success' => false, 'mensaje' => $error);
		echo json_encode($json);
	} else {

		if (pg_num_rows($resultado) > 0) {

			$consulta = "SELECT MAX(OTM) FROM INGRESO";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorMax = pg_result_error($resultado);

			if (strlen($errorMax) > 0) {

				$json = array('success' => false, 'mensaje' => $errorMax);
				echo json_encode($json);
			} else {

				$dt = pg_fetch_row($resultado);
				$otm = $dt[0];
			}
		} else {

			$otm = "000000";
		}

		$otm = "A" . $otm;
		$otm++;
		$otm_guardar = substr($otm, 1, 7);
		$otm_guardar = trim($otm_guardar);

		$consulta = "INSERT INTO INGRESO VALUES('$otm_guardar','$dni','$fecha','$equipo','$marca','$modelo','$serie','$descripcion','$falla','$estado','$servicio','$contacto','$celular','PENDIENTE','$f_ult_proceso','$usuario_acceso','$name_pc',0)";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$errorS = pg_result_error($resultado);

		if (strlen($errorS) > 0) {

			$json = array('success' => false, 'mensaje' => $errorS);
			echo json_encode($json);
		} else {

			if (count($array) > 0) {

				if (AddNewCliente($dni, $array)) {

					$json = array('success' => true, 'otm' => $otm_guardar);
					echo json_encode($json);
				}
			} else {

				$json = array('success' => true, 'otm' => $otm_guardar);
				echo json_encode($json);
			}
		}
	}
} else if (isset($_POST['otmUpdate'])) {

	include("conexion.php");
	$json = array();
	$direccion = "";
	$telefono = "";
	$dni_ruc = "";
	$otmUpdate = trim(($_POST['otmUpdate']));
	$campo = trim(($_POST['campo']));
	$dato = trim(($_POST['dato']));
	$datoOpcional =  trim(($_POST['datoOpcional']));

	if (isset($_POST['direccion'])) {
		$direccion =  trim(($_POST['direccion']));
	}
	if (isset($_POST['telefono'])) {
		$telefono =  trim(($_POST['telefono']));
	}
	if (isset($_POST['dni_ruc'])) {
		$dni_ruc =  trim(($_POST['dni_ruc']));
	}

	if ($dato == "") {

		$consultageneral = "SELECT $campo FROM INGRESO WHERE OTM = '$otmUpdate'";

		$consultaEquipo = "SELECT EQUIPO.EQUIPO FROM INGRESO INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO WHERE OTM = '$otmUpdate'";

		$consultaMarca = "SELECT MARCA.MARCA FROM INGRESO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM = '$otmUpdate'";

		if ($campo == "ID_EQUIPO" || $campo == "ID_MARCA") {

			$consulta = $campo == "ID_EQUIPO" ? $consultaEquipo : $consultaMarca;
		} else {

			$consulta = $consultageneral;
		}

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$errorT = pg_result_error($resultado);

		if (strlen($errorT) > 0) {

			$json = array('success' => false, 'respuesta' => $errorT);
		} else {

			while ($datos = pg_fetch_array($resultado)) {

				$json = array('success' => true, 'respuesta' => $datos[0]);
			}
		}
	} else {

		$consulta = "SELECT $campo FROM INGRESO WHERE OTM = '$otmUpdate'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'respuesta' => $error);
		} else {

			while ($datos = pg_fetch_array($resultado)) {

				$textoGuardado = trim($datos[0]);

				if ($dato == $textoGuardado) {

					$json = array('success' => 2, 'respuesta' => $datoOpcional);
				} else {

					if ($campo == "DNI_RUC") {

						$arrayCliente = array();
						$arrayCliente[] = array(
							'cliente' => $datoOpcional,
							'direccion' => $direccion,
							'telefono' => $telefono,
							'correo' => ""
						);

						if (AddNewCliente($dato, $arrayCliente)) {

							$consulta = "UPDATE INGRESO SET CELULAR = '$telefono' WHERE OTM = '$otmUpdate'";

							if (!pg_connection_busy($conexion)) {
								pg_send_query($conexion, $consulta);
							}

							$resultado = pg_get_result($conexion);
							$errorT = pg_result_error($resultado);

							if (strlen($errorT) > 0) {

								$json = array('success' => false, 'respuesta' => $errorT);
							}
						} else {

							$json = array('success' => false, 'respuesta' => AddNewCliente($dato, $arrayCliente));
						}
					}

					$consulta = "UPDATE INGRESO SET $campo = '$dato' WHERE OTM = '$otmUpdate'";
					if (!pg_connection_busy($conexion)) {
						pg_send_query($conexion, $consulta);
					}

					$resultado = pg_get_result($conexion);
					$errorU = pg_result_error($resultado);

					if (strlen($errorU) > 0) {

						$json = array('success' => false, 'respuesta' => $errorU);
					} else {

						// echo $campo.$dato.$dni_ruc;

						if ($campo == "CELULAR") {

							if ($dni_ruc !== "") {

								if (update_dato_cliente('TELEFONO', $dato, $dni_ruc)) {
								} else {
									$json = array('success' => false, 'respuesta' => update_dato_cliente($campo, $dato, $dni_ruc));
								}
							}
						}

						if ($campo == "FALLA") {

							if (updateFallaInforme($otmUpdate, $dato)) {
							} else {

								$json = array('success' => false, 'respuesta' => updateFallaInforme($otmUpdate, $dato));
							}
						}

						if ($campo == 'ID_EQUIPO' || $campo == 'ID_MARCA') {

							$json = array('success' => true, 'respuesta' => $datoOpcional);
						} else {

							$json = array('success' => true, 'respuesta' => $dato);
						}
					}
				}
			}
		}
	}

	echo json_encode($json);
} else if (isset($_POST['otm_eliminar'])) {

	$otm = $_POST['otm_eliminar'];
	$consulta = "SELECT * FROM INGRESO WHERE OTM ='$otm'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$error = 1;
	} else {
		if (pg_num_rows($ejecutar) > 0) {
			// $consulta = "DELETE FROM INGRESO WHERE OTM = '$otm'";
			$consulta = "UPDATE INGRESO SET ESTADO = 'ANULADO' WHERE OTM = '$otm'";
			$ejecutar = pg_query($conexion, $consulta);

			if (!$ejecutar) {
				$error = 1;
			} else {
				$consulta = "SELECT * FROM INFORME WHERE OTM ='$otm'";
				$ejecutar = pg_query($conexion, $consulta);

				if (!$ejecutar) {
					$error = 1;
				} else {
					if (pg_num_rows($ejecutar) > 0) {

						$consulta = "UPDATE INFORME SET STATUS_SERVICIO = 'ANULADO' WHERE OTM = '$otm'";
						$ejecutar = pg_query($conexion, $consulta);

						if (!$ejecutar) {
							$error = 1;
						}
					}
				}
			}
		} else {
			$error = 2;
		}
	}
	echo $error;
}

function updateFallaInforme($otm, $falla)
{

	include("conexion.php");

	#$consulta = "SELECT * FROM INGRESO WHERE OTM='$otm' AND ESTADO NOT IN ('ANULADO')";
	$consulta = "SELECT * FROM INFORME WHERE OTM ='$otm'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (strlen($error) > 0) {

		return $error;
	} else {

		if (pg_num_rows($resultado) > 0) {

			$consulta = "UPDATE INFORME SET FALLA = '$falla' WHERE OTM = '$otm'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorU = pg_result_error($resultado);

			if (strlen($errorU) > 0) {

				return $error;
			} else {
				return true;
			}
		} else {

			return true;
		}
	}
}

function AddNewCliente($dni, $array)
{

	include("conexion.php");
	$cliente = trim(($array[0]["cliente"]));
	$direccion = trim(($array[0]["direccion"]));
	$telefono = trim(($array[0]["telefono"]));
	$correo = trim(($array[0]["correo"]));

	$consulta = "SELECT * FROM CLIENTE WHERE dni_ruc = '$dni'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorC = pg_result_error($resultado);

	if (strlen($errorC) > 0) {

		return $errorC;
		// $json = array ( 'success' => false, 'mensaje' => $errorC);
		// echo json_encode($json) ;

	} else {
		if (pg_num_rows($resultado) > 0) {

			$dt = pg_fetch_row($resultado);
			$consulta = "UPDATE CLIENTE SET";
			$columnTelef = "";
			$columnCorreo = "";

			if (trim($dt[3]) == "" && strlen($telefono) > 0) {

				$columnTelef = " TELEFONO = '$telefono' ";
			}
			if (trim($dt[4]) == "" && strlen($correo) > 0) {

				$columnCorreo = $columnTelef == "" ? " CORREO = '$correo' " : ", CORREO = '$correo' ";
			}

			if ($columnTelef !== "" || $columnCorreo !== "") {

				$consulta .= $columnTelef . $columnCorreo . "WHERE DNI_RUC = '$dni'";
				// print_r ($consulta . "\n") ;

				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$errorU = pg_result_error($resultado);

				if (strlen($errorU) > 0) {

					// die($errorU);
					return $errorU;
				} else {
					return true;
				}
			} else {

				return true;
			}
		} else {

			$consulta = "INSERT INTO CLIENTE  VALUES('$cliente','$dni','$direccion','$telefono','$correo')";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorAdd = pg_result_error($resultado);

			if (strlen($errorAdd) > 0) {

				// die($errorAdd);
				return $errorAdd;
			} else {
				return true;
			}
		}
	}
}

function update_dato_cliente($campo, $dato, $dni)
{

	include("conexion.php");

	$consulta = "SELECT $campo FROM CLIENTE WHERE dni_ruc = '$dni'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorC = pg_result_error($resultado);

	if (strlen($errorC) > 0) {

		return $errorC;
	} else {

		if (pg_num_rows($resultado)) {

			$dt = pg_fetch_row($resultado);
			$dato_obtenido = $dt[0];

			//update si esta vacio
			$consulta = "UPDATE CLIENTE SET $campo = '$dato' WHERE DNI_RUC = '$dni'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorE = pg_result_error($resultado);

			if (strlen($errorE) > 0) {

				return $errorE;
			} else {
				return true;
			}
		} else {
			return true;
		}
	}
}
