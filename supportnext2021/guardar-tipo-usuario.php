<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$error = 0;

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


if (isset($_POST["tipo_usuario"])) {

	$tipo_usuario = ($_POST["tipo_usuario"]);

	$consulta ="SELECT * FROM TIPO_USUARIO WHERE TIPO_USUARIO = '$tipo_usuario'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {
		$filas = pg_num_rows($ejecutar);

		if ($filas > 0) {
			$error = 2;
		}
		else{
				
			$id_privilegio = guardarNuevoPrivilegio();
			$rango = extraerMaxRango();

			$consulta = "INSERT INTO TIPO_USUARIO (tipo_usuario,rango,id_privilegio) VALUES('$tipo_usuario','$rango','$id_privilegio')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
		}
	}
	else{
		$error = 1;
	}
	echo $error;
}
else if (isset($_POST['id_tipo_usuario_update'])) {

	$id_tipo_usuario = ($_POST["id_tipo_usuario_update"]);
	$tipo_usuario_update = ($_POST['tipo_usuario_update']);
	$rango_update = ($_POST['rango_update']);
	
	$consulta = "SELECT * FROM TIPO_USUARIO WHERE TIPO_USUARIO = '$tipo_usuario_update'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		if (pg_num_rows($ejecutar)>0) {

			$consulta = "UPDATE TIPO_USUARIO SET RANGO = '$rango_update' WHERE ID_TIPO_USUARIO = '$id_tipo_usuario'";
			$ejecutar = pg_query($conexion,$consulta);
			
			if (!$ejecutar) {
				$error = 1;
			}
		}
		else{
			$consulta = "UPDATE TIPO_USUARIO SET TIPO_USUARIO = '$tipo_usuario_update', RANGO = '$rango_update' WHERE ID_TIPO_USUARIO = '$id_tipo_usuario'";
			$ejecutar = pg_query($conexion,$consulta);
			
			if (!$ejecutar) {
				$error = 1;
			}
		}
	}

	echo $error;
}


function extraerMaxRango(){

	include("conexion.php");
	$rango = "1";

	$consulta = "SELECT MAX(RANGO) AS RANGO FROM TIPO_USUARIO";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
	}
	else{
		$data = pg_fetch_row($ejecutar);
		if ($data[0] !== null || $data[0] !== "") {
			$rango = $data[0] + 1;
		}
		else{
			$rango = "1";
		}
	}

	return $rango;
}

 
function guardarNuevoPrivilegio(){

	include('conexion.php');
	$id_privilegio = "";

	$consulta = "SELECT Table_Name, COUNT(*) As NumeroCampos FROM Information_Schema.Columns WHERE Table_Name = 'privilegio' GROUP BY Table_Name";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		$datos = pg_fetch_row($ejecutar);
		$num_cols = $datos[1] -1;
		$a = "false";

		$consulta = "INSERT INTO PRIVILEGIO (ver_ingreso,s_ingreso,u_ingreso,d_ingreso,ver_detalle,s_detalle,u_detalle,d_detalle,ver_cliente,s_cliente,u_cliente,d_cliente,ver_marca,s_marca,u_marca,d_marca,ver_equipo,s_equipo,u_equipo,d_equipo,ver_status,s_status,u_status,d_status,ver_usuario,s_usuario,u_usuario,d_usuario,ver_tipo_usuario,s_tipo_usuario,u_tipo_usuario,d_tipo_usuario,ver_partes,s_partes,u_partes,d_partes,ver_servicios,s_servicios,u_servicios,d_servicios,ver_comprobantes,ver_regularizar,VER_CUESTIONARIO,VER_COTIZACION) VALUES (";

		
		for ($i = 0; $i < $num_cols ; $i++) {

			if ($i == $num_cols-1) {
				$coma = "";
			}
			else{
				$coma = ", ";
			}												
			$consulta.= "'$a'" . $coma;			
		}	

		$consulta.=")";	
		$ejecutar = pg_query($conexion,$consulta);

		if ($ejecutar) {

			$consulta = "SELECT MAX(ID_PRIVILEGIO) FROM PRIVILEGIO";
			$ejecutar = pg_query($conexion,$consulta);

			if ($ejecutar) {
				$data = pg_fetch_row($ejecutar);
				$id_privilegio = $data[0];
			}
		}
	}

	return $id_privilegio;
 }

 ?>