<?php 

date_default_timezone_set("America/Lima");
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
session_start();
include("../supportnext2021/conexion.php");
$json = array();

if (isset($_SESSION['usuario_next21'])) {

    if (time() - $_SESSION['next_time'] > $tiempo_session) {
        session_unset();
        session_destroy();
        $json = array('success' => "login");
    }
    else{

        $_SESSION['next_time'] = time();
        $id_usuario = $_SESSION['id_usuario'];

        $consulta = "SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_usuario'";

		if (!pg_connection_busy($conexion)) {
	        pg_send_query($conexion, $consulta);
	    }

	    $resultado = pg_get_result($conexion);
	    $error = pg_result_error($resultado);

	    if ( strlen($error) > 0 ) {
	        
	        $json = array('success' => false, 'mensaje' => $error);
	    }
		else{
			if ( pg_num_rows($resultado) > 0) {

				// $consulta = "SELECT TIPO_USUARIO.ID_PRIVILEGIO,ID_USUARIO,VER_INGRESO,S_INGRESO,U_INGRESO,D_INGRESO,VER_DETALLE,S_DETALLE,U_DETALLE,D_DETALLE,VER_CLIENTE,S_CLIENTE,U_CLIENTE,D_CLIENTE,VER_EQUIPO,S_EQUIPO,U_EQUIPO,D_EQUIPO,VER_MARCA,S_MARCA,U_MARCA,D_MARCA,VER_STATUS,S_STATUS,U_STATUS,D_STATUS,VER_USUARIO,S_USUARIO,U_USUARIO,D_USUARIO,VER_TIPO_USUARIO,S_TIPO_USUARIO,U_TIPO_USUARIO,D_TIPO_USUARIO,VER_PARTES,S_PARTES,U_PARTES,D_PARTES,VER_SERVICIOS,S_SERVICIOS,U_SERVICIOS,D_SERVICIOS,VER_COMPROBANTES,VER_REGULARIZAR,TIPO_USUARIO.ID_TIPO_USUARIO,TIPO_USUARIO,RANGO FROM USUARIO INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_TIPO_USUARIO = USUARIO.ID_TIPO_USUARIO INNER JOIN PRIVILEGIO ON PRIVILEGIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_PRIVILEGIO WHERE ID_USUARIO = '$id_usuario'";

				$consulta = "SELECT * FROM USUARIO INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_TIPO_USUARIO = USUARIO.ID_TIPO_USUARIO INNER JOIN PRIVILEGIO ON PRIVILEGIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_PRIVILEGIO WHERE ID_USUARIO = '$id_usuario'";
				
				if (!pg_connection_busy($conexion)) {
			        pg_send_query($conexion, $consulta);
			    }

			    $resultado = pg_get_result($conexion);
			    $errorU = pg_result_error($resultado);

			    if ( strlen($errorU) > 0 ) {
			        
			        $json = array('success' => false, 'mensaje' => $errorU);
			    }
				else{
					if (pg_num_rows($resultado) > 0) {
						
						$json = array(
							'success' => true, 
							'datos' => pg_fetch_object($resultado)
						);
						
					}
					else{
						$json = array('success' => "login");
					}
				}
			}
			else{
				session_unset();
				session_destroy();
				$json = array('success' => "login");
			}
		}
    }

    echo json_encode($json);

}
else{
    session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
}


 ?>