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


if(isset($_POST["otm"])){

	$otm = $_POST["otm"];
	// $otm = ($otm);
	$consulta = "SELECT OTM, NOMBRE_RAZON_SOCIAL, INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA , MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, CORREO,date(FECHA)AS F_INGRESO, to_char(FECHA, 'HH12:MI:SS') AS HORA,COSTO_SERVICIO,USUARIO,STATUS,ICONO FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM = '$otm' AND ESTADO NOT IN ('ANULADO') ORDER BY OTM ASC";

	$ejecutar = pg_query($conexion,$consulta);
	
	if (!$ejecutar) {
		$json[]=array('success' => 1);
	}
	else{

		$json = obtenerDatos($ejecutar);
		echo json_encode($json);
	}
}

function obtenerDatos($ejecutar){

	$json = array();
	
	if (pg_num_rows($ejecutar) > 0) {
		while ($datos = pg_fetch_array($ejecutar)) {			
			$json = array(
				'success' => true,
				'otm' => $datos[0],
				'nombres' => $datos[1],
				'dni' => $datos[2],
				'telefono' => $datos[3],
				'direccion' => $datos[4],
				'equipo' => $datos[6],
				'marca' => $datos[7],
				'modelo' => $datos[8],
				'serie' => $datos[9],
				'descripcion' => $datos[10],
				'falla' => $datos[11],
				'estado' => $datos[12],
				'servicio' => $datos[13],
				'contacto' => $datos[14],
				'celular_contacto' => $datos[15],
				'correo' => $datos[16],
				'fecha' => date("d/m/Y", strtotime($datos[17]))." ".$datos[18],
				'costo' => $datos[19],
				'usuario' => $datos[20],
				'status' => $datos[21],
				'icono' => $datos[22]
			);
		}
	}
	else{
		$json = array('success' => 2);
	}

	return $json;
}


 ?>