<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$cargar_sugerencias = false;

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


$consulta = "SELECT * FROM INGRESO";

if (isset($_GET["q"])){

	$buscar = trim(($_GET["q"]));
	$consulta = "SELECT SERIE FROM INGRESO WHERE SERIE LIKE '$buscar%' GROUP BY SERIE ORDER BY SERIE ASC LIMIT 10";
	$cargar_sugerencias = true;

}
else if (isset($_POST['serie'])) {
	
	$buscar = trim(($_POST['serie']));
	$consulta = "SELECT SERIE,MODELO,INGRESO.ID_EQUIPO,EQUIPO,INGRESO.ID_MARCA,MARCA FROM INGRESO INNER JOIN EQUIPO AS E ON E.ID_EQUIPO = INGRESO.ID_EQUIPO INNER JOIN MARCA AS M ON M.ID_MARCA = INGRESO.ID_MARCA WHERE SERIE = '$buscar' ORDER BY SERIE ASC";
	
}

$ejecutar = pg_query($conexion,$consulta);

if (!$ejecutar) {
	$json[] = array('success' => 1);
}
else{

	if (pg_num_rows($ejecutar)> 0) {
		while ($datos = pg_fetch_array($ejecutar)) {

			if ($cargar_sugerencias == true) {
				$json[] = $datos[0];
			}
			else{
				$json[]=array(
					'success' => true,
					'serie' => $datos[0],
					'modelo' => $datos[1],
					'id_equipo' => $datos[2],
					'equipo' => $datos[3],
					'id_marca' => $datos[4],
					'marca' => $datos[5]
				);
			}
		}
	}
	else{
		$json[]=array('success' => 2);
	}	
}

echo json_encode($json);

 ?>