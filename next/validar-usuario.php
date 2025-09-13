<?php 
include("../supportnext2021/conexion.php");
$ip_iniciar = getRealIP();
$sesion_logueado = session_id();
$array = array();
// session_start();

if (isset($_POST['usuario_next'])) {

	$usuario = ($_POST['usuario_next']);
	$clave = ($_POST['clave_next']);

	$consulta = "SELECT ID_USUARIO,USUARIO,CLAVE,ESTADO,ID_SESION,IP_SESION,TIPO_USUARIO, RANGO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO  WHERE USUARIO = '$usuario'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {

			$consulta = "SELECT ID_USUARIO,USUARIO,CLAVE,ESTADO,ID_SESION,IP_SESION,TIPO_USUARIO, RANGO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE USUARIO = '$usuario' AND CLAVE = '$clave'";
			$ejecutar = pg_query($conexion,$consulta);

			if ($ejecutar) {

				if (pg_num_rows($ejecutar) > 0) {
					$data = pg_fetch_row($ejecutar);
					$id_usuario = $data[0];
					$estado = $data[3];
					$id_sesionDB = $data[4];
					$ip_iniciado = $data[5];
					$tipo_usuario = $data[6];

					$user_cod = base64_encode($usuario);
					$id_cod = base64_encode($id_usuario);
				
					if ($estado == 1) {
						$mensaje = 2;
						$msg_cod = base64_encode($mensaje);

						if ($ip_iniciar == $ip_iniciado && $sesion_logueado == $id_sesionDB) {
							session_start();				
							$_SESSION['id_usuario'] = $id_usuario;
							$_SESSION['usuario_next21'] = $usuario;
							$_SESSION['clave'] = $clave;
							$_SESSION['tipo_usuario'] = $tipo_usuario;
							$_SESSION['next_time'] = time();
							$_SESSION["usuario_validado"] = "true";
							$id_sesion = session_id();
							$consulta = "UPDATE USUARIO SET estado = 1,ID_SESION= '$id_sesion',IP_SESION = '$ip_iniciar' WHERE ID_USUARIO='$id_usuario'";
							$ejecutar = pg_query($conexion,$consulta);
							// header("Location:principal.php");
							$array = array('success' => true);
							echo json_encode($array);
						}
						else{
							// header("Location:index.php?msg=$msg_cod&usuario=$user_cod&id=$id_cod");
							session_start();				
							$_SESSION['id_usuario'] = $id_usuario;
							$_SESSION['usuario_next21'] = $usuario;
							$_SESSION['clave'] = $clave;
							$_SESSION['tipo_usuario'] = $tipo_usuario;
							$_SESSION['next_time'] = time();
							$_SESSION["usuario_validado"] = "true";
							$id_sesion = session_id();
							$consulta = "UPDATE USUARIO SET estado = 1,ID_SESION= '$id_sesion',IP_SESION = '$ip_iniciar' WHERE ID_USUARIO='$id_usuario'";
							$ejecutar = pg_query($conexion,$consulta);
							// header("Location:principal.php");
							$array = array('success' => true);
							echo json_encode($array);
						}
					}
					else{
						
						// ini_set('session.cookie_lifetime', 60 * 60 * 24 * 7);
						session_start();				
						$_SESSION['id_usuario'] = $id_usuario;
						$_SESSION['usuario_next21'] = $usuario;
						$_SESSION['clave'] = $clave;
						$_SESSION['tipo_usuario'] = $tipo_usuario;
						$_SESSION['next_time'] = time();
						$_SESSION["usuario_validado"] = "true";
						$id_sesion = session_id();
						$consulta = "UPDATE USUARIO SET estado = 1,ID_SESION= '$id_sesion',IP_SESION = '$ip_iniciar' WHERE ID_USUARIO='$id_usuario'";
						$ejecutar = pg_query($conexion,$consulta);
						// header("Location:principal.php");
						$array = array('success' => true);
						echo json_encode($array);
					}			
					
				}
				else{
					$mensaje = 1;
					$msg_cod = base64_encode($mensaje);
					$user_cod = base64_encode($usuario);
					$array = array('success' => 3);
					echo json_encode($array);
					// header("Location:index.php?msg=$msg_cod&usuario=$user_cod");
				}
			}
		}
		else{
			$mensaje = 0;
			$msg_cod = base64_encode($mensaje);
			$array = array('success' => 2);
			echo json_encode($array);
			// header("Location:index.php?msg=$msg_cod");
		}
	}
}

function getRealIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP']))
        return $_SERVER['HTTP_CLIENT_IP'];
       
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
   
    return $_SERVER['REMOTE_ADDR'];
}

 ?>