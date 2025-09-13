<?php 

include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");
$json = array();
$busqueda_dni = false;
$busqueda_otm = false;

if (isset($_GET['q'])) {

	$buscar = ($_GET['q']);
	$longitud = strlen(trim($buscar));

	// if ($longitud <= 6){
	// 	$consulta = "SELECT OTM, NOMBRE_RAZON_SOCIAL, INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, 
	// 	DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO, date(FECHA) AS FECHA_SALIDA, to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO 
	// INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE to_number(OTM,'999999')::char(6) = '$buscar' OR NOMBRE_RAZON_SOCIAL LIKE '$buscar%' OR INGRESO.DNI_RUC LIKE '$buscar%' ORDER BY FECHA DESC LIMIT 10";
	// }
	
	if ($longitud >= 8 ) {
		$busqueda_otm = false;
		$busqueda_dni = true;
		$consulta = "SELECT OTM, NOMBRE_RAZON_SOCIAL, INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, 
		DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO, date(FECHA) AS FECHA_SALIDA, to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC 
	INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO 
	INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA
	WHERE INGRESO.DNI_RUC = '$buscar' AND ESTADO NOT IN ('ANULADO') ORDER BY FECHA DESC LIMIT 10";
	}
	else{
		$busqueda_dni = false;
		$busqueda_otm = true;
		$consulta = "SELECT OTM, NOMBRE_RAZON_SOCIAL, INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, 
		DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO, date(FECHA) AS FECHA_SALIDA, to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC 
	INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO 
	INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA
	WHERE to_number(OTM,'999999')::char(6) = '$buscar' AND ESTADO NOT IN ('ANULADO') ORDER BY FECHA DESC LIMIT 10";
	}

	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) == 1) {
			while ($datos = pg_fetch_array($ejecutar)) {
			    $json[]=array(
					'success' => 3,
					'otm' => $datos[0],
					'nombres' => $datos[1],
					'dni' => $datos[2],
					'telefono' => $datos[3],
					'direccion' => $datos[4],
					'fecha' => $datos[5],			
					'equipo' => $datos[6],
					'marca' => $datos[7],
					'modelo' => $datos[8],
					'serie' => $datos[9],
					'descripcion' => $datos[10],
					'falla' => $datos[11],
					'estado' => $datos[12],
					'servicio' => $datos[13],
					'contacto' => $datos[14],
					'celular' => $datos[15],
					'status' => $datos[16],
					'f_ult_progreso' => $datos[17],
					'f_ingreso' => date("d/m/Y", strtotime($datos[18])) ."-". $datos[19]
				);
			}
		}
		else if (pg_num_rows($ejecutar) > 1) {
			while ($datos = pg_fetch_array($ejecutar)) {
				if ($busqueda_dni == true) {
					// $json[] = $datos[0] . " - " . $datos[6]. " - " . $datos[7]. " - " . $datos[8];	
					$json[]=array(
						'success' => true,
						'otm' => $datos[0],
						'equipo' => $datos[6],
						'marca' => $datos[7],
						'modelo' => $datos[8]
					);
				}									
			}	
		}
		else{
			$json[]=array('success' => 2);
		}
	}

	$jsonstring = json_encode($json);
	echo $jsonstring;
}
else if (isset($_POST['buscar'])){

	$buscar = ($_POST['buscar']);

	$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO,date(FECHA)AS FECHA_SALIDA,to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE to_number(OTM,'999999')::char(6) = '$buscar' AND ESTADO NOT IN ('ANULADO') ORDER BY FECHA DESC LIMIT 10";

	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[]=array('success' => 1);
	}
	else{

		if (pg_num_rows($ejecutar)> 0) {
			if (pg_num_rows($ejecutar) == 1) {
				while ($datos = pg_fetch_array($ejecutar)) {
					$json[]=array(
						'success' => 3,
						'otm' => $datos[0],
						'nombres' => $datos[1],
						'dni' => $datos[2],
						'telefono' => $datos[3],
						'direccion' => $datos[4],
						'fecha' => $datos[5],			
						'equipo' => $datos[6],
						'marca' => $datos[7],
						'modelo' => $datos[8],
						'serie' => $datos[9],
						'descripcion' => $datos[10],
						'falla' => $datos[11],
						'estado' => $datos[12],
						'servicio' => $datos[13],
						'contacto' => $datos[14],
						'celular' => $datos[15],
						'status' => $datos[16],
						'f_ult_progreso' => $datos[17],
						'f_ingreso' => date("d/m/Y", strtotime($datos[18])) ."-". $datos[19]
					);
				}
			}
			else{
				while ($datos = pg_fetch_array($ejecutar)) {
					$json[]=array(
						'success' => true,
						'otm' => $datos[0],
						'nombres' => $datos[1],
						'dni' => $datos[2],
						'telefono' => $datos[3],
						'direccion' => $datos[4],
						'fecha' => $datos[5],			
						'equipo' => $datos[6],
						'marca' => $datos[7],
						'modelo' => $datos[8],
						'serie' => $datos[9],
						'descripcion' => $datos[10],
						'falla' => $datos[11],
						'estado' => $datos[12],
						'servicio' => $datos[13],
						'contacto' => $datos[14],
						'celular' => $datos[15],
						'status' => $datos[16],
						'f_ult_progreso' => $datos[17],
						'f_ingreso' => date("d/m/Y", strtotime($datos[18])) ."-". $datos[19]
					);
				}
			}
		}
		else{
			$json[]=array('success' => 2);
		}
	}
	
	$jsonstring = json_encode($json);
	echo $jsonstring;
}
else if (isset($_POST["otm_busqueda"])){
	$otm = $_POST["otm_busqueda"];
	$consulta = "SELECT ID_DETALLE,OTM,date( FECHA)AS FECHA,to_char(FECHA, 'HH12:MI:SS') AS HORA,STATUS,DESCRIPCION,INFORMACION,FECHA AS F_REG_STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm' ORDER BY F_REG_STATUS ASC";
	
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) { 
	
		$json = obtenerDatos($ejecutar,$otm);
	}
	echo json_encode($json);
}


function obtenerDatos($ejecutar,$otm){

	$tabla = '';
	$items = array();

	if (pg_num_rows($ejecutar) > 0) {

		$estado = obtenerStadoEquipo($otm);
		
		while ($datos = pg_fetch_array($ejecutar)) {	

			$items[] = array('estado' => $datos[4], 'descripcion' => $datos[5]);           
			$json = array('success' => true,'tabla' => $items, 'estadoEquipo' => $estado);	
		}
	}
	else{
		$json = array('success' => 2,'tabla' => $tabla);
	}
	return $json;
}

function obtenerStadoEquipo($otm){

	include("../supportnext2021/conexion.php");
    $estado = " - - - ";
    
    $consulta = "SELECT STATUS_EQUIPO FROM INFORME WHERE OTM = '$otm'";
    $ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		die();
	}
	else{
		if (pg_num_rows($ejecutar) > 0) {
			while ($datos = pg_fetch_array($ejecutar)) {
				$estado = $datos[0];
			}
		}
	}
	return $estado;
}


 ?>