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


if (isset($_POST['usuario'])) {

	$usuario =  (trim($_POST['usuario']));
	$clave = (trim($_POST["clave"]));
	$nombres = (trim($_POST["nombres"]));
	$apellidos = (trim($_POST["apellidos"]));
	$correo = (trim($_POST["correo"]));
	$id_tipo_usuario = ($_POST["tipo_usuario"]);
	$est = 0;

	$consulta = "SELECT * FROM USUARIO WHERE USUARIO ='$usuario'";

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
        $json = array('success' => 1, 'mensaje' => $error);
    }
	else{

		if (pg_num_rows($resultado) > 0) {

			$json = array('success' => 2);

		}
		else{

			$consulta = "INSERT INTO usuario(usuario,clave,id_tipo_usuario,estado,id_sesion,ip_sesion,nombres,apellidos,correo) VALUES('$usuario','$clave','$id_tipo_usuario','0','','','$nombres', '$apellidos', '$correo')";

			if (!pg_connection_busy($conexion)) {
		        pg_send_query($conexion, $consulta);
		    }

		    $resultado = pg_get_result($conexion);
		    $errorG = pg_result_error($resultado);

			if ( strlen($errorG) > 0 ) {
		        
		        $json = array('success' => 1, 'mensaje' => $errorG);
		    }
		    else {

		    	$json = array('success' => true, 'mensaje' => "Usuario guardado correctamente");
		    }
		}
	}

	echo json_encode($json);
}
else if (isset($_POST['id_usuario_update'])) {

	$id_usuario = ($_POST["id_usuario_update"]);
	$clave = ($_POST["clave_update"]);
	$estado = ($_POST["estado_update"]);
	$id_tipo_usuario = ($_POST["id_tipo_usuario_update"]);
	
	//ID_TIPO_USUARIO SOLO SE ENVIA VACIO CUANDO ES UN UPDATE DE BLUR EN TABLA
	if ($id_tipo_usuario == "") {

		$usuario = ($_POST["usuario_update"]);

		$consulta = "SELECT * FROM USUARIO WHERE USUARIO = '$usuario'";
		$ejecutar = pg_query($conexion,$consulta);

		//SI EXISTEN USUARIOS CON EL MISMO USUARIO ACTUALIZAMOS OTROS CAMPOS SINO ACTUALIZAMOS EL USUARIO TAMBIEN
		if (pg_num_rows($ejecutar) > 0) {

			$consulta = "UPDATE USUARIO SET CLAVE = '$clave',ESTADO = '$estado' WHERE ID_USUARIO = '$id_usuario'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
		else{

			$consulta = "UPDATE USUARIO SET USUARIO = '$usuario', CLAVE = '$clave',ESTADO = '$estado' WHERE ID_USUARIO = '$id_usuario'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}
	 //ID_TIPO_USUARIO SOLO SE ENVIA CONTENIDO CUANDO ES UN UPDATE DE TIPO_USUARIO EN SLC_EDITAR_USUARIO EN CAMBIO DE TIPO DE USUARIO
	else{

		$consulta = "SELECT TIPO_USUARIO, RANGO FROM USUARIO INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_TIPO_USUARIO = USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";
		$ejecutar = pg_query($conexion,$consulta);

		$data = pg_fetch_row($ejecutar);
		$rango = $data[1];
		// VALIDAMOS SI EL USUARIO ES UN MASTER
		if ($rango!== null || $rango!== "") {

			if ($rango == "0") {

				$consulta = "SELECT TIPO_USUARIO, RANGO FROM USUARIO INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_TIPO_USUARIO = USUARIO.ID_TIPO_USUARIO WHERE RANGO = 0";
				$ejecutar = pg_query($conexion,$consulta);

				// VALIDAMOS SI EL USUARIO ES UN MASTER Y ES UNICO O HAY VARIOS(VARIOS = UPDATE TIPO USUARIO | UNICO = ERROR 3 QUE NO SE PUEDE CAMBIAR DE PRIVILEGIO POR SER UNICO MASTER)
				if (pg_num_rows($ejecutar) > 1) {

					$consulta = "UPDATE USUARIO SET CLAVE = '$clave',ESTADO = '$estado', ID_TIPO_USUARIO = '$id_tipo_usuario' WHERE ID_USUARIO = '$id_usuario'";
					$ejecutar = pg_query($conexion,$consulta);

					if (!$ejecutar) {
						$error = 1;
					}
				}
				else{
					$error = 3;
				}
			}
			else{

				$consulta = "UPDATE USUARIO SET CLAVE = '$clave',ESTADO = '$estado', ID_TIPO_USUARIO = '$id_tipo_usuario' WHERE ID_USUARIO = '$id_usuario'";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$error = 1;
				}
			}
		}	
	}

	if (update_user_notas ($id_usuario)) {
			
	}
	else {
		$error = 1 ;
	}

	echo $error;
}


function update_user_notas ($id_usuario) {

	include("conexion.php");

	$consulta = "SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_usuario'";
	
	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorC = pg_result_error($resultado);

	if ( strlen($errorC) > 0 ) {
		        
		return $errorC;
	}
	else {

		if ( pg_num_rows($resultado) > 0 ) {

			while ( $datos = pg_fetch_array($resultado) ) {

				$usuario = $datos["usuario"];
				$nombres = $datos["nombres"] == null ? "" : trim($datos["nombres"]);
				$apellidos = $datos["apellidos"] == null ? "" : trim($datos["apellidos"]);

			}
			
			if ( $nombres == "" ) {
				$responsable = $usuario;
			}
			else {
				$responsable = $nombres . " " . $apellidos;
			}
			

			$consulta = "UPDATE NOTAS SET RESPONSABLE = '$responsable' WHERE ID_USUARIO = '$id_usuario'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorG = pg_result_error($resultado);

			if ( strlen($errorG) > 0 ) {
				        
				return $errorG;
			}
			else {

				return true;
			}
		}
		else {

			return true;
		}		
	}
}

 ?>