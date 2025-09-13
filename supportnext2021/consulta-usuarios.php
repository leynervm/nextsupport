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
    }
    else{
    	
    	$_SESSION['next_time'] = time();
    	$id_usuario = $_SESSION['id_usuario'];

    	$consulta = "SELECT ID_USUARIO,USUARIO,CLAVE,ID_PRIVILEGIO,ESTADO, PRIVILEGIO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";
		$ejecutar = pg_query($conexion,$consulta);
		
		if (!$ejecutar) {
			$json[]=array('success' => 1);
		}
		else{
			if (pg_num_rows($ejecutar)>0) {
				$datos = pg_fetch_row($ejecutar);
				$privilegio = $datos[5];

				if ($privilegio == "ADMINISTRADOR") {
					$consulta ="SELECT ID_USUARIO, USUARIO,CLAVE,ID_PRIVILEGIO, ESTADO,PRIVILEGIO,NOMBRES,APELLIDOS,CORREO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_TIPO_USUARIO ORDER BY ID_USUARIO ASC";
				}
				else{
					$consulta ="SELECT ID_USUARIO, USUARIO, CLAVE, ID_PRIVILEGIO, ESTADO, PRIVILEGIO,NOMBRES,APELLIDOS,CORREO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE PRIVILEGIO NOT IN ('ADMINISTRADOR') ORDER BY ID_USUARIO ASC";
				}

				if (isset($_POST["id_usuario"])) {

					$id_user = $_POST["id_usuario"];
					$id_user = ($id_user);
					$consulta ="SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_user'";
				}

				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$json[]=array('success' => 1);
				}
				else{
					$filas = pg_num_rows($ejecutar);

					if ($filas > 0) {
						while ($datos = pg_fetch_array($ejecutar)) {
							$json[]=array(
								'success' => true,
								'id_usuario' => $datos[0],
								'usuario' => $datos[1],
								'clave' => $datos[2],
								'id_privilegio' => $datos[3],
								'estado' => $datos[4],
								'nombres' => $datos["nombres"],
								'apellidos' => $datos["apellidos"],
								'correo' => $datos["correo"],	
							);
						}
					}
					else{					
						$json[]=array('success' => 2);	
					}
				}
			}
			else{
				$json[]=array('success' => 2,'desc'=>'No existe el tipo de Usuario para este Usuario');
			}
		}

		echo json_encode($json);
    }
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


 ?>