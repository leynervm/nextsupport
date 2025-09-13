<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$option = '<option class="h6" selected value="">SELECCIONAR...</option>';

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

    		$error = eliminar_tipo_usuario($_POST['id_eliminar']);
    		echo $error;
    	}
    	else{

    		$consulta = "SELECT TIPO_USUARIO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";
			$ejecutar = pg_query($conexion,$consulta);
			
			if ($ejecutar) {

				if (pg_num_rows($ejecutar) > 0) {

					$datos = pg_fetch_row($ejecutar);

					if ($datos[1] == 0) {
						$consulta = "SELECT * FROM TIPO_USUARIO ORDER BY RANGO ASC";
					}
					else{
						$consulta = "SELECT * FROM TIPO_USUARIO WHERE RANGO NOT IN (0) ORDER BY RANGO ASC";
					}

					$ejecutar = pg_query($conexion,$consulta);

					if ($ejecutar) {
						
						if (pg_num_rows($ejecutar) > 0) {

							while ($datos = pg_fetch_array($ejecutar)) {
								$option = $option. '<option class="h6" value="'.$datos[0].'">'.$datos[1].'</option>';
							}

							$json = array('success' => true, 'options' => $option);

						}
						else{
							
							$json = array('success' => 2, 'options' => $option);
						}
					}
				}
				else{
					session_unset();
			        session_destroy();
			        $json = array('success' => "login");
				}
			}
			else{
				session_unset();
		        session_destroy();
		        $json = array('success' => "login");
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


function eliminar_tipo_usuario($id){

	include("conexion.php");
	$error = 0;

	$consulta = "SELECT * FROM TIPO_USUARIO WHERE ID_TIPO_USUARIO ='$id'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {

			$data = pg_fetch_row($ejecutar);
			$id_privilegio = $data[3];
			$id_tipo_usuario = $data[0];

			if ($id_tipo_usuario!== null || $id_tipo_usuario!== "") {

				$consulta = "SELECT * FROM USUARIO WHERE ID_TIPO_USUARIO ='$id'";
				$ejecutar = pg_query($conexion,$consulta);

				if ($ejecutar) {
					if (pg_num_rows($ejecutar) > 0) {
						$error = 3;
					}
					else{

						$consulta = "DELETE FROM TIPO_USUARIO WHERE ID_TIPO_USUARIO='$id'";
						$ejecutar = pg_query($conexion,$consulta);

						if ($ejecutar) {

							if ($id_privilegio!== null || $id_privilegio!== "") {

								$consulta = "SELECT * FROM PRIVILEGIO WHERE ID_PRIVILEGIO='$id_privilegio'";
								$ejecutar = pg_query($conexion,$consulta);

								if (pg_num_rows($ejecutar) > 0) {
									$consulta = "DELETE FROM PRIVILEGIO WHERE ID_PRIVILEGIO='$id_privilegio'";
									$ejecutar = pg_query($conexion,$consulta);

									if (!$ejecutar) {
										$error = 1;
									}
								}				
							}
						}
					}
				}
			}
		}
		else{
			$error = 2;
		}
	}
	return $error;
}

 ?>