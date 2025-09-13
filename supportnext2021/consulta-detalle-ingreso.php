<?php 

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$tabla = '';

if (isset($_SESSION['id_usuario'])) {

	$id_usuario = $_SESSION['id_usuario'];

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


if (isset($_POST["otm"])) {

	$otm = $_POST["otm"];
	$consulta = "SELECT ID_DETALLE,OTM,date( FECHA)AS FECHA,to_char(FECHA, 'HH12:MI:SS') AS HORA,STATUS,DESCRIPCION,INFORMACION,FECHA AS F_REG_STATUS,ID_USUARIO FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm' ORDER BY F_REG_STATUS ASC";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (strlen($error) > 0 ) {

		$json = array('success' => false , 'error' => $error);
		
	}
	else{

		$obj = new privilegios();
		$permisos = $obj->obtenerPrivilegios($id_usuario);

		$json = obtenerDatos($resultado,0,$otm,$permisos);	
	}

	echo json_encode($json);
}


function obtenerDatos($ejecutar,$condicion,$otm,$permisos){

	$tabla = '';
	$items = array();
	$eliminar_detalle = $permisos->d_detalle == "true" ? true : false;
	$editar_detalle = $permisos->u_detalle == "true" ? true : false;
	$editable = $editar_detalle == true ? "contenteditable" : "";
	$rango = $permisos->rango ;
	// include("class-privilegio-usuario.php");
	$obj = new privilegios();

	if (pg_num_rows($ejecutar) > 0) {

		$estado = obtenerStadoEquipo($otm);
		
		while ($datos = pg_fetch_array($ejecutar)) {

			if (trim($datos["status"]) == "ENTREGADO") {
				$editable = $rango == "3" || $rango == 3 ? "contenteditable" : "";
			}

			$usuario = "---";

			if ($datos["id_usuario"] !== null) {
			
				if ($obj->obtenerUsuario($datos["id_usuario"])) {
					$usuario = $obj->obtenerUsuario($datos["id_usuario"])->usuario;
				}

			}
			
			$tabla = $tabla . '
				<tr id-detalle-status="'.$datos[0].'">
					<td class="col_fecha_desc align-middle py-2 px-1 m-0 text-justify">'.date("d/m/Y", strtotime($datos[2])).'</td>
					<td class="col_status_des align-middle py-2 px-1 m-0 text-justify">'.$datos[4].'</td>
					<td '. $editable.' class="col_descripcion_desc py-2 align-middle edit_dt_ingreso text-justify">'.$datos[5].'</td>';

			if ($rango < 2) {

				$tabla = $tabla . '<td '.$editable.' class="py-2 align-middle edit_dt_ingreso text-justify col_confidencial">'.$datos[6].'</td>';
			}

			$tabla = $tabla . '
			<td class="align-middle py-2 px-1 m-0 text-center">'.$usuario.'</td>
			<td class="align-middle py-1 m-0 col_del_detalle">';

			if ( $eliminar_detalle == true ) {

				$tabla = $tabla . '
				<a class="btn btn-danger btn-sm btn-group-sm btn_eliminar_detalle_ingreso fa fa-times px-2" href="#"></a>';
			}

			$tabla = $tabla . '</td></tr>';	
				
			$json = array('success' => true,'tabla' => $tabla, 'estadoEquipo' => $estado);
				
		}	
	}
	else{
		$json = array('success' => 2,'tabla' => $tabla, 'estadoEquipo' => "");
	}
	return $json;
}

function obtenerStadoEquipo($otm){

    $estado = "";
    include("conexion.php");

    $consulta = "SELECT STATUS_EQUIPO FROM INFORME WHERE OTM = '$otm'";
    $ejecutar = pg_query($conexion,$consulta);

	
	if (pg_num_rows($ejecutar) > 0) {

		while ($datos = pg_fetch_array($ejecutar)) {
			$estado = $datos[0];
		}

	}

	return $estado;
	 
}

 ?>