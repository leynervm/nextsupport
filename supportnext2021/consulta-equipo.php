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


if (isset($_POST["equipo"])) { 

	$equipo = trim(($_POST["equipo"]));
	$json = AddNewEquipo($equipo, $_POST["guardar"]);
	echo json_encode($json);

}
else if (isset($_POST["id_eliminar"])) {

	$error = eliminar_equipo($_POST["id_eliminar"]);
	echo  $error;

}
else if (isset($_GET["q"])) {

	$json = LoadSuggests(($_GET["q"]));
	echo json_encode($json);
}
else{
	$consulta = "SELECT * FROM EQUIPO ORDER BY ID_EQUIPO ASC";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[] = array('success' => 1);
		die();
	}
	else{
		if (pg_num_rows($ejecutar)>0) {

			while ($datos = pg_fetch_array($ejecutar)) {
				
				$json[]=array(
					'success' => true,
					'id_equipo' => $datos[0],
					'equipo' => $datos[1],
					'icono' => $datos[2]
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
	$consulta = "SELECT * FROM EQUIPO WHERE EQUIPO like '$buscar%' order by EQUIPO ASC";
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
			$json[] = array('success' => 2);
		}
	}
	return $json;
}

function eliminar_equipo($id){

	include("conexion.php");
	$error = 0;
	$consulta = "SELECT * FROM INGRESO WHERE ID_EQUIPO = '$id' AND ESTADO NOT IN ('ANULADO')";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		$filas = pg_num_rows($ejecutar);
		if ($filas > 0) {
			$error = 2;
		}
		else{
			$consulta = "DELETE FROM EQUIPO WHERE ID_EQUIPO='$id'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}
	return $error;
}

function AddNewEquipo($equipo,$guardarNuevo){

	include("conexion.php");
	$json = array();

	$consulta = "SELECT * FROM EQUIPO  WHERE EQUIPO = '$equipo'";
	$ejecutar = pg_query($conexion,$consulta);

	if ( pg_num_rows($ejecutar) > 0 ) {

		$d = pg_fetch_row($ejecutar);
		$json = array('success' => true,'id_equipo' => $d[0],'equipo' => $d[1]
		);
		
	}
	else{
		//solo guarda cuando estamos en registrar ingreso, cuando es de detalle ingreso nos devuelve true y datos vacios que no existe
		if ($guardarNuevo == "true") {
			$consulta = "INSERT INTO equipo (equipo,icono) VALUES('$equipo','fa fa-question-circle')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$json = array('success' => 1);
				die();				
			}
			else{
				$consulta = "SELECT * FROM EQUIPO WHERE EQUIPO = '$equipo'";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$json = array('success' => 1);
					die();	
				}
				else{

					$d = pg_fetch_row($ejecutar);
					$json = array('success' => true,'id_equipo' => $d[0],'equipo' => $d[1], 'guardar' => $guardarNuevo
					);
				}	
			}
		}
		else{
			$json = array('success' => true,'id_equipo' => '','equipo' => '','guardar' => $guardarNuevo);
		}
	}
	
	return $json;
}

 ?>