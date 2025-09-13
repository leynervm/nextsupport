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
    }
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}

if (isset($_GET["q"])) {

	$json = LoadSuggests($_GET["q"]);
	echo json_encode($json);
}
else if (isset($_POST["marca"])) {	
	
	$marca = trim(($_POST["marca"]));
	$json = AddNewMarca($marca, $_POST["guardar"]);
	echo json_encode($json);
}
else if (isset($_POST["id_eliminar"])) {	
	
	$id = ($_POST["id_eliminar"]);

	$consulta = "SELECT * FROM INGRESO WHERE ID_MARCA ='$id' AND ESTADO NOT IN ('ANULADO')";
	
	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error > 0 )) {

		$json = array('success' => false, 'mensaje' => $error);

	}
	else{
		

		if (pg_num_rows($resultado) > 0 ) {

			$json = array('success' => false, 'mensaje' => "No puedes eliminar este registro, clave principal relacionada con otros registros");

		}
		else{

			$consulta = "DELETE FROM MARCA WHERE ID_MARCA = '$id'";

			if (!pg_connection_busy()) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorD = pg_result_error($resultado);

			if ( strlen($errorD > 0 )) {

				$json = array('success' => false, 'mensaje' => $errorD);

			}
			else {

				$json = array('success' => true, 'mensaje' => "Marca eliminado correctamente");
			}
		}
	}

	echo json_encode($json);
	
}
else{

	$consulta = "SELECT * FROM MARCA ORDER BY ID_MARCA ASC";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[]=array('success' => 1);
	}
	else{

		if (pg_num_rows($ejecutar) >0) {
			while ($datos = pg_fetch_array($ejecutar)) {

				$json[]=array(
					'success' => true,'id_marca' => $datos[0],'marca' => $datos[1]
				);		
			}
		}
		else{
			
			$json[]=array('success' => 2);
			
		}	
	}
	echo json_encode($json);
}


function LoadSuggests($buscar){

	include("conexion.php");
	$json = array();

	$buscar = ($buscar);
	$consulta="SELECT * FROM MARCA WHERE MARCA like '$buscar%' order by MARCA ASC";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[] = array('success' => 1);
		die();
	}
	else{
		if (pg_num_rows($ejecutar)>0) {

			while ($datos = pg_fetch_array($ejecutar)) {
			
				$json[] = $datos[1];	
							
			}
		}
		else{	
			$json[]=array('success' => 2);
		}
	}
	return $json;
}

function eliminar_marca($id){

	include("conexion.php");

	$consulta = "SELECT * FROM INGRESO WHERE ID_MARCA ='$id' AND ESTADO NOT IN ('ANULADO')";
	
	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error > 0 )) {

		return $error;

	}
	else{
		

		if (pg_num_rows($resultado) > 0 ) {

			return 2;

		}
		else{

			$consulta = "DELETE FROM MARCA WHERE ID_MARCA = '$id'";

			if (!pg_connection_busy()) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorD = pg_result_error($resultado);

			if ( strlen($errorD > 0 )) {

				return $errorD;

			}
			else {

				return true;
			}
		}
	}
}

function AddNewMarca($marca,$guardarNuevo){

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM MARCA WHERE MARCA = '$marca'";
	$ejecutar = pg_query($conexion,$consulta);

	if (pg_num_rows($ejecutar)>0) {

		$d = pg_fetch_row($ejecutar);
		$json = array('success' => true,'id_marca' => $d[0],'marca' => $d[1]
		);
		
	}
	else{

		if ($guardarNuevo == "true") {
			
			$consulta = "INSERT INTO MARCA (marca) VALUES('$marca')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();				
			}
			else{
				$consulta = "SELECT * FROM MARCA WHERE MARCA = '$marca'";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$json = array('success' => 1);
					die();	
				}
				else{

					$d = pg_fetch_row($ejecutar);
					$json = array('success' => true,'id_marca' => $d[0],'marca' => $d[1]
					);
				}	
			}
		}
		else{
			$json = array('success' => true,'id_marca' => '','marca' => '','guardar' => $guardarNuevo);
		}
	}	
	return $json;
}



 ?>