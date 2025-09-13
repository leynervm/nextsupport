<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$tabla = '';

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
    	
    	if (isset($_POST['serie'])) {

			$serie = ($_POST['serie']);
			$consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA ='$serie'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();
			}
			else{
				if (pg_num_rows($ejecutar) > 0) {
					$unidadMedida = "";
					while ($datos = pg_fetch_array($ejecutar)) {

						$unidadMedida = trim($datos[3]);

						if ($unidadMedida == "NIU") {
							$unidadMedida = "UNIDAD";
						}
						else if ($unidadMedida == "ZZ") {
							$unidadMedida = "SERVICIO";
						}
						else{
							$unidadMedida = trim($datos[3]);
						}

						$tabla  = $tabla . '
						<tr id="'.$datos[0].'">
							<td class="text-center p-1 m-0">'.trim($datos[10]).'</td>	
							<td class="p-1 m-0 text-center">'.number_format($datos[5],0).'</td>
							<td class="text-left p-1 m-0">'.$datos[4].'</td>
							<td class="text-center p-1 m-0">'.$unidadMedida.'<input type="hidden" value="'.trim($datos[3]).'"></td>
							<td class="text-right p-1">'.number_format($datos[6], 2).'</td>
							<td class="text-right p-1">'.number_format($datos[7],2).'</td>
						</tr>';
					}
					$json = array('success' => true, 'tabla' => $tabla);
				}
				else{
					$tabla  = $tabla . '
					<tr id="">
						<td colspan="6" class="p-1 m-0">No hay datos...</td>
					</tr>';
					$json = array('success' => 2,'tabla' => $tabla, 'mensaje' => 'No hay detalle');
				}
			}
			$jsonstring=json_encode($json);
			echo $jsonstring;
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

 ?>