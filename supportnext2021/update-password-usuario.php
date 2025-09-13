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

if (isset($_POST['id_usuario'])) {

	$id_usuario = ($_POST["id_usuario"]);

	$consulta = "SELECT ID_USUARIO,USUARIO,CLAVE,ESTADO,ID_SESION,IP_SESION,TIPO_USUARIO.ID_TIPO_USUARIO,TIPO_USUARIO,NOMBRES,APELLIDOS,CORREO,PERFIL_IMG,ESTADO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO  WHERE ID_USUARIO = '$id_usuario'";
	$ejecutar = pg_query($conexion, $consulta);

	if (!$ejecutar) {
		$array = array('success' => 1);
	} else {
		if (pg_num_rows($ejecutar) > 0) {

			$data = pg_fetch_row($ejecutar);
			$array = array(
				'success' => true,
				'id_usuario'  => $data[0],
				'usuario'  => $data[1],
				'clave'  => $data[2],
				'estado'  => $data[3],
				'id_sesion'  => $data[4],
				'ip_sesion'  => $data[5],
				'id_tipo_usuario'  => $data[6],
				'estado'  => $data[12],
				'tipo_usuario'  => $data[7],
				'nombres' => $data[8],
				'apellidos' => $data[9],
				'correo' => $data[10],
				'imagen' => $data[11]

			);
		} else {
			$array = array('success' => 2);
		}
	}

	echo json_encode($array);
} else if (isset($_POST['id_user_update'])) {

	$id_usuario = (trim($_POST["id_user_update"]));
	$password_New = (trim($_POST["contraseña"]));
	$nombres = (trim($_POST["nombres"]));
	$apellidos = (trim($_POST["apellidos"]));
	$correo = (trim($_POST["correo"]));
	$usuario = (trim($_POST["usuario"]));

	$consulta = "SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_usuario'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (strlen($error) > 0) {

		$json = array('success' => false, 'mensaje' => $error);
	} else {

		if (pg_num_rows($resultado) > 0) {

			$data = pg_fetch_row($resultado);

			if ($password_New == "") {

				$json = array('success' => false, 'mensaje' => "Ingrese una contraseña válida !");
			} else if ($usuario == trim($data[1])) {

				$consulta = "UPDATE USUARIO SET CLAVE = '$password_New', NOMBRES = '$nombres', APELLIDOS = '$apellidos', CORREO = '$correo' WHERE ID_USUARIO = '$id_usuario'";

				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$errorU = pg_result_error($resultado);

				if (strlen($errorU) > 0) {

					$json = array('success' => false, 'mensaje' => $errorU);
				} else {

					$json = array('success' => true, 'mensaje' => 'Datos actualizados correctamente');
				}
			} else {

				$consulta = "SELECT * FROM USUARIO WHERE USUARIO = '$usuario'";

				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$errorC = pg_result_error($resultado);

				if (strlen($errorC) > 0) {

					$json = array('success' => false, 'mensaje' => $errorC);
				} else {
					if (pg_num_rows($resultado) > 0) {

						$json = array('success' => false, 'mensaje' => "Ya existe un usuario con el mismo ID USUARIO : " . $usuario);
					} else {

						$consulta = "UPDATE USUARIO SET USUARIO = '$usuario', CLAVE = '$password_New', NOMBRES = '$nombres', APELLIDOS = '$apellidos', CORREO = '$correo' WHERE ID_USUARIO = '$id_usuario'";
						$ejecutar = pg_query($conexion, $consulta);

						if (!pg_connection_busy($conexion)) {
							pg_send_query($conexion, $consulta);
						}

						$resultado = pg_get_result($conexion);
						$errorU = pg_result_error($resultado);

						if (strlen($errorU) > 0) {

							$json = array('success' => false, 'mensaje' => $errorU);
						} else {

							$json = array('success' => true, 'mensaje' => 'Datos actualizados correctamente');
						}
					}
				}
			}
		} else {

			$json = array('success' => false, 'mensaje' => "ID de usuario no registrado !");
		}
	}

	if (update_user_notas($id_usuario)) {
	} else {
		$json = array('success' => false, 'mensaje' => "Error al actualizar datos del Responsable Notas !");
	}

	echo json_encode($json);
}

function update_user_notas($id_usuario)
{

	include("conexion.php");

	$consulta = "SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_usuario'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorC = pg_result_error($resultado);

	if (strlen($errorC) > 0) {

		return $errorC;
	} else {

		if (pg_num_rows($resultado) > 0) {

			while ($datos = pg_fetch_array($resultado)) {

				$usuario = $datos["usuario"];
				$nombres = $datos["nombres"] == null ? "" : trim($datos["nombres"]);
				$apellidos = $datos["apellidos"] == null ? "" : trim($datos["apellidos"]);
			}

			if ($nombres == "") {
				$responsable = $usuario;
			} else {
				$responsable = $nombres . " " . $apellidos;
			}


			$consulta = "UPDATE NOTAS SET RESPONSABLE = '$responsable' WHERE ID_USUARIO = '$id_usuario'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorG = pg_result_error($resultado);

			if (strlen($errorG) > 0) {

				return $errorG;
			} else {

				return true;
			}
		} else {

			return true;
		}
	}
}
