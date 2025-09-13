<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$error = 0;
$existe_user_master = false;
$usuario = "NEXT2021";
$clave = "next2021";
$a = "true";


$consulta = "SELECT Table_Name, COUNT(*) As NumeroCampos FROM Information_Schema.Columns WHERE Table_Name = 'privilegio' GROUP BY Table_Name";
$ejecutar = pg_query($conexion,$consulta);

if (!$ejecutar) {
	$error = 1;
}
else{
	$datos = pg_fetch_row($ejecutar);
	$num_cols = $datos[1];
	$num_cols  = $num_cols  -1 ;
}

if (isset($_POST['usuario'])) {

	$guardar = $_POST['usuario'];

	if ($guardar == "si") {

		$consulta = "SELECT * FROM usuario";
		$ejecutar = pg_query($conexion,$consulta);

		if (!$ejecutar) {
			$error = 1;
		}
		else{
			if (pg_num_rows($ejecutar)>0) {
				$error = "Si hay Usuarios registrados" ;
			}
			else{
				$consulta = "SELECT * FROM tipo_usuario";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$error = 1;
				}
				else{
					if (pg_num_rows($ejecutar)>0) {
						
						while ($datos = pg_fetch_array($ejecutar)) {
							if ($datos["rango"] == "0") {
								$id_tipo_usuario = $datos["id_tipo_usuario"];
								$existe_user_master = true;
							}
						}
						if ($existe_user_master == true) {
								
							guardar_usuario($usuario,$clave,$num_cols);
						}
						else{					
							guardar_tipo_usuario($usuario,$clave,$num_cols);
								
						}
					}
					else{
						guardar_tipo_usuario($usuario,$clave,$num_cols);
					}
				}
			}
		}
	}
	else{
		$error = "No se va guardar nada";
	}	
	echo $error;
}


function guardar_tipo_usuario($usuario,$clave,$num_cols){

	include('conexion.php');
	$id_privilegio = guardarNuevoPrivilegio();

	$consulta = "INSERT INTO tipo_usuario(tipo_usuario,rango,id_privilegio) VALUES('MASTER','0','$id_privilegio')";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		$consulta = "SELECT MAX(ID_TIPO_USUARIO) FROM TIPO_USUARIO";
		$ejecutar = pg_query($conexion,$consulta);

		if ($ejecutar) {
			$data = pg_fetch_row($ejecutar);
			$id_tipo_usuario = $data[0];

			guardar_usuario($usuario,$clave,$id_tipo_usuario);
		}
	}
 }

function guardar_usuario($usuario,$clave,$id_tipo_user){

	include('conexion.php');

 	$consulta = "SELECT * FROM TIPO_USUARIO WHERE RANGO = '0'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		$datos = pg_fetch_row($ejecutar);
		$id_tipo_usuario = $datos[0];

		if (!(is_null($id_tipo_usuario))) {
			$consulta = "INSERT INTO usuario(usuario, clave, id_tipo_usuario, estado) VALUES('$usuario','$clave','$id_tipo_usuario','0','','')";
			$ejecutar = pg_query($conexion,$consulta);

			if ($ejecutar) {

				$json = array();
				$json = array('success' => true, 'mensaje' => 'Usuario creado correctamente');
				echo json_encode($json);

			}
		}
	}
 }
 
function guardarNuevoPrivilegio(){

	include('conexion.php');
	$id_privilegio = "";

	$consulta = "SELECT Table_Name, COUNT(*) As NumeroCampos FROM Information_Schema.Columns WHERE Table_Name = 'privilegio' GROUP BY Table_Name";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		$datos = pg_fetch_row($ejecutar);
		$num_cols = $datos[1] -1;
		$a = "true";

		$consulta = "INSERT INTO PRIVILEGIO (ver_ingreso,s_ingreso,u_ingreso,d_ingreso,ver_detalle,s_detalle,u_detalle,d_detalle,ver_cliente,s_cliente,u_cliente,d_cliente,ver_marca,s_marca,u_marca,d_marca,ver_equipo,s_equipo,u_equipo,d_equipo,ver_status,s_status,u_status,d_status,ver_usuario,s_usuario,u_usuario,d_usuario,ver_partes,s_partes,u_partes,d_partes,ver_tipo_usuario,s_tipo_usuario,u_tipo_usuario,d_tipo_usuario,ver_comprobantes,ver_regularizar,VER_CUESTIONARIO,VER_COTIZACION) VALUES (";

		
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

