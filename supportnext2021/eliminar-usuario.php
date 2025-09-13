<?php 


include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$isMaster = false;
$error = 0;
$contador = 0;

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


if (isset($_POST['id'])) {

	$id = $_POST['id'];	
	$consulta = "SELECT TIPO_USUARIO,RANGO,ID_USUARIO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id'";

	if (!pg_connection_busy($conexion)) {
			  pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorU = pg_result_error($resultado);

	if ( strlen($errorU) > 0 ) {
			        
		$json = array('success' => false, 'mensaje' => $errorU);
	}
	else{
		if (pg_num_rows($resultado) > 0 ) {
			
			$datos = pg_fetch_object($resultado);
			$isMaster = $datos->rango == 0 ? true : false;

			if ($isMaster == true) {

				$consulta = "SELECT TIPO_USUARIO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE RANGO = 0";
				
				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$errorC = pg_result_error($resultado);

				if ( strlen($errorC) > 0 ) {
						        
					$json = array('success' => false, 'mensaje' => $errorC);
				}
				else{

					if (pg_num_rows($resultado) > 1) {

						$consulta = "DELETE FROM usuario WHERE id_usuario='$id'";
						
						if (!pg_connection_busy($conexion)) {
							pg_send_query($conexion, $consulta);
						}

						$resultado = pg_get_result($conexion);
						$errorD = pg_result_error($resultado);

						if ( strlen($errorD) > 0 ) {
								        
							$json = array('success' => false, 'mensaje' => $errorD);
						}
						else{

							$consulta = "SELECT TIPO_USUARIO,RANGO,ID_PRIVILEGIO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE RANGO = 0";

							if (!pg_connection_busy($conexion)) {
								pg_send_query($conexion, $consulta);
							}

							$resultado = pg_get_result($conexion);
							$errorNC = pg_result_error($resultado);

							if ( strlen($errorNC) > 0 ) {
									        
								$json = array('success' => false, 'mensaje' => $errorNC);
							}
							else{
								if (pg_num_rows($resultado) == 1) {

									$datos = pg_fetch_row($resultado);
									$id_privilegio = $datos[2];

									$consulta = "UPDATE PRIVILEGIO SET VER_INGRESO = 'true',S_INGRESO='true',U_INGRESO='true',D_INGRESO='true', VER_DETALLE='true',S_DETALLE='true',U_DETALLE='true',D_DETALLE='true',VER_CLIENTE='true',S_CLIENTE='true',U_CLIENTE='true',D_CLIENTE='true',VER_MARCA='true',S_MARCA='true',U_MARCA='true',D_MARCA='true',VER_EQUIPO='true',S_EQUIPO='true',U_EQUIPO='true',D_EQUIPO='true',VER_STATUS='true',S_STATUS='true',U_STATUS='true',D_STATUS='true',VER_USUARIO='true',S_USUARIO='true',U_USUARIO='true',D_USUARIO='true',VER_PARTES='true',S_PARTES='true',U_PARTES='true',D_PARTES='true',VER_TIPO_USUARIO='true',S_TIPO_USUARIO='true',U_TIPO_USUARIO='true',D_TIPO_USUARIO='true', VER_SERVICIOS = 'true', S_SERVICIOS = 'true', U_SERVICIOS = 'true', D_SERVICIOS = 'true', VER_COMPROBANTES = 'true', VER_REGULARIZAR = 'true' WHERE ID_PRIVILEGIO = '$id_privilegio'";

									if (!pg_connection_busy($conexion)) {
										pg_send_query($conexion, $consulta);
									}

									$resultado = pg_get_result($conexion);
									$errorU = pg_result_error($resultado);

									if ( strlen($errorU) > 0 ) {
											        
										$json = array('success' => false, 'mensaje' => $errorU);
									}
									else {

										$json = array('success' => true, 'mensaje' => "Usuario eliminado correctamente");
									}
									
								}
							}
						}
					}
					else{
						$json = array('success' => false, 'mensaje' => "No puedes eliminar el Usuario Master del Sistema");
					}
				}
			}
			else{

				$consulta = "DELETE FROM usuario WHERE id_usuario = '$id'";

				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$error = pg_result_error($resultado);

				if ( strlen($error) > 0 ) {
						        
					$json = array('success' => false, 'mensaje' => $error);
				}
				else {

					$json = array('success' => true, 'mensaje' => "Usuario eliminado correctamente");
				}
			}
		}
		else{

			$json = array('success' => false, 'mensaje' => "No existe el registro con ID : ". $id);
		}
	}

	echo json_encode($json);

}

 ?>