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

	$buscar = trim(($_GET['q']));
	$consulta = "SELECT * FROM CLIENTE WHERE DNI_RUC LIKE '$buscar%' ORDER BY NOMBRE_RAZON_SOCIAL ASC LIMIT 10";

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'mensaje' => $error);
        echo json_encode($json) ;

    }
	else{

		$json = obtenerDatos( $resultado, true );
		echo json_encode( $json );
	}

}
else if (isset($_POST["documento"])) {

	$dni = ($_POST["documento"]);
	$consulta = "SELECT * FROM CLIENTE WHERE dni_ruc = '$dni'";

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'mensaje' => $error);
        echo json_encode($json) ;

    }
	else{

		$json = obtenerDatos( $resultado, false );
		echo json_encode( $json );
	}
}
else if (isset($_POST['dni'])){

	$dni = ($_POST['dni']);
	$consulta="SELECT * FROM CLIENTE WHERE DNI_RUC = $$".$dni."$$";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[]=array('success' => 1);
	}
	else{
		$json = obtenerDatos($ejecutar,false);
		echo json_encode($json);
	}
}
else if (isset($_POST["cliente_eliminar"])) {

	$dni = ($_POST["cliente_eliminar"]);
	$error = eliminar_cliente($dni);
	echo $error;
}
else{
	$consulta = "SELECT * FROM CLIENTE ORDER BY DNI_RUC ASC, NOMBRE_RAZON_SOCIAL ASC";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[]=array('success' => 1);
	}
	else{
		$json = obtenerDatos($ejecutar,false);
		echo json_encode($json);
	}
}

function obtenerDatos( $ejecutar, $sugerencias ){

	$json = array();

	if ( pg_num_rows($ejecutar) > 0) {
		
		while ($datos = pg_fetch_array($ejecutar)) {

			if ($sugerencias == true) {

				$json[] = $datos[1];

			}
			else{

				$json[]= array (
					'success' => true,
					'nombres' => $datos[0],
					'dni' => $datos[1],
					'direccion' => $datos[2],
					'telefono' => $datos[3],
					'correo' => $datos[4]
				);
			}
		}
	}
	else{

		$json[]= array ('success' => false, 'mensaje' => 'No se encontraron resultados');	
	}

	return $json;
}

function eliminar_cliente($dni){

	include("conexion.php");
	$error = 0;

	$consulta="SELECT * FROM INGRESO WHERE dni_ruc = '$dni' AND ESTADO NOT IN ('ANULADO')";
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
			$consulta="DELETE FROM CLIENTE WHERE DNI_RUC='$dni'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}	
	return $error;
}

 ?>