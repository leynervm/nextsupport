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

    	if (isset($_POST['id_eliminar'])) {

    		$error = eliminar_status($_POST['id_eliminar']);
    		echo $error;

    	}
    	else{
    		$consulta = "SELECT TIPO_USUARIO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";
			$ejecutar = pg_query($conexion,$consulta);
			
			if (!$ejecutar) {
				$json[]=array('success' => 1);
			}
			else{
				if (pg_num_rows($ejecutar)>0) {
					$datos = pg_fetch_row($ejecutar);
					$tipo_usuario = $datos[0];
					$rango_usuario = $datos[1];

					
					if ($rango_usuario == 3) {
						$consulta ="SELECT * FROM STATUS WHERE STATUS = 'ENTREGADO'";
					}
					else{
						$consulta ="SELECT * FROM STATUS ORDER BY ID_STATUS ASC";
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
									'id_status' => $datos[0],
									'status' => $datos[1]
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
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


function eliminar_status($id){

	include("conexion.php");
	$error = 0;	

	$consulta = "SELECT * FROM DETALLE_INGRESO WHERE ID_STATUS = '$id'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar) > 0) {
			$error = 2;
		}
		else{
			$consulta = "DELETE FROM STATUS WHERE ID_STATUS='$id'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}
	return $error;
}


 ?>