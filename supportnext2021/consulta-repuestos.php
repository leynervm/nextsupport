<?php

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");

date_default_timezone_set("America/Lima");
session_start();
$json = array();
$tabla = "";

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


$id_usuario = $_SESSION['id_usuario'];
$obj = new privilegios();
$permisos = $obj->obtenerPrivilegios($id_usuario);

$editar_accesorios = $permisos->u_partes == "true" ? true : false;
$eliminar_accesorios = $permisos->d_partes == "true" ? true : false;
$editable = $editar_accesorios == true ? "contenteditable" : "";
$disabled = $editar_accesorios == true ? "" : "disabled";

if (isset($_POST["otm"])) {

	$otm = $_POST["otm"];
	$consulta = "SELECT * FROM REPUESTO WHERE OTM = '$otm' ORDER BY ID_REPUESTO ASC";
	
	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {

		$json = array('success' => false, 'mensaje' => $error);
		echo json_encode($json);
	}
	else {

		// $btn_delete = validarEntregado($otm);

		if (pg_num_rows($resultado) > 0) {

			while ($datos = pg_fetch_array($resultado)) {

				$unidad = $datos[7];

				if ($unidad == "NIU") {
					$unidad = "UNIDAD";
				}
				else if ($unidad == "ZZ") {
					$unidad = "SERVICIO";
				}
				else{
					$unidad = $datos[7];
				}

				$tabla  = $tabla . '
				<tr id="'.$datos[0].'">
					<td class="align-middle p-0 m-0 text-center edit_repuestos col_1">
						<input class="form-control cant_partes" type="number" min="1" max="100" value="'.$datos[2].'" '.$disabled.'></td>
					<td class="align-middle p-0 px-1 m-0 text-uppercase text-center col_3">'.$unidad.' <input type="hidden" value="'.$datos[7].'"></td>
					<td class="align-middle p-0 px-1 m-0 text-uppercase text-left col_2">'.$datos[3].'</td>
					<td '.$editable.' class="align-middle edit_repuestos p-0 px-1 m-0 text-uppercase text-left col_4">'.$datos[4].'</td>
					<td '.$editable.' maxlength="10" class="align-middle edit_repuestos p-0 px-1 m-0 text-right col_5">'.number_format($datos[6], 2,".","").'</td>
					
					<td class="align-middle p-0 px-1 m-0 text-right col_6">'.number_format($datos[6] * $datos[2], 2,".","" ) .'</td>

					<td class="align-middle p-0 px-1 m-0 text-uppercase text-center col_6">'.$datos[8].'<input type="hidden" value="'.$datos[8].'"></td>';

					//TRUE = ENTREGADO / FALSE = NO ENTREGADO
				if ($eliminar_accesorios == true) : 

					$tabla  = $tabla .'<td class="align-middle p-0 px-1 m-0 col_delete_partes col_7"><a class="btn btn-danger btn-sm btn-group-sm fa fa-times btn_quitar_repuesto" href="#"></a></td>';
				endif;

				$tabla  = $tabla .'</tr>';	
			}
		}
		else{
			$tabla = '
			<tr id="" class="text_sin_guardar">
			    <td class="align-middle p-0 m-0 text-center edit_repuestos col_1">
			    	<input class="form-control text_sin_guardar cant_partes" type="number" min="1" max="100" value="1" '.$disabled.'>
			    </td>
			    <td class="align-middle p-0 m-0 text-uppercase text-center col_3">
			    	<select disabled class="form-control slc_unid_medida text_sin_guardar">
						<option class="h6" value="">ELEGIR...</option>
						<option class="h6" value="NIU" selected>PRODUCTO</option>
						<option class="h6" value="ZZ">SERVICIO</option>
					</select></td>
				<td class="align-middle p-0 m-0 text-uppercase text-left col_2">
					<select id="slc_servicio" class="form-control w-100 slc_servicio">
					</select></td>	
				<td '.$editable.' class="align-middle edit_repuestos p-0 px-1 m-0 text-uppercase text-left col_4"></td>
				<td '.$editable.' max="10" class="align-middle edit_repuestos p-0 px-1 m-0 text-right col_5"></td>
				
				<td class="align-middle p-0 px-1 m-0 text-right col_6"></td>
				
				<td class="align-middle p-0 px-1 m-0 text-uppercase text-center col_6"></td>';

			if ($eliminar_accesorios == true) :

				$tabla = $tabla . '<td class="align-middle p-0 px-1 m-0 col_delete_partes col_7"><a class="btn btn-danger btn-sm btn-group-sm fa fa-times btn_quitar_repuesto" href="#"></a></td>';
			endif;

			$tabla  = $tabla .'</tr>';

		}

		$json = array('success' => true, 'tabla' => $tabla,'btn_delete' => $eliminar_accesorios);
	}

	echo json_encode($json);

}
else if (isset($_POST["otmItems"])) {

	$otm = $_POST["otmItems"];
	$consulta = "SELECT * FROM REPUESTO WHERE OTM = '$otm' ORDER BY ID_REPUESTO ASC";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {
		
		if (pg_num_rows($ejecutar) > 0 ) {

			while ($datos = pg_fetch_array($ejecutar)) {
				
				$unidad = trim($datos[7]);
				$serie = $datos["serie_new"] == null || trim($datos["serie_new"]) == "" ? "" : " (S/N: " . trim($datos["serie_new"]). ")";

				if (trim($datos[7]) == "NIU") {
					$unidad = "UNIDAD";
				}
				if (trim($datos[7]) == "ZZ") {
					$unidad = "SERVICIO";
				}

				$tabla  = $tabla . '
				<tr id="'.$datos[0].'">			
					<td class="p-1 text-center codigo_item_imprimir">'.$datos[8].'</td>
					<td class="p-1 m-0 text-center cantidad_imprimir">'.$datos[2].'</td>
					<td class="text-left p-1 m-0 descripcion_imprimir">'.$datos[3]. $serie. '</td>
					<td class="text-center align-middle p-0 m-0 unid_medida_imprimir">'.$unidad.'
						<input type="hidden" value="'.$datos[7].'">
					</td>
					<td class="text-right p-1 precio_servicio_imprimir">'.number_format($datos[6], 2,".","").'</td>
					<td class="text-right p-1 align-items-center importe_item_imprimir">'.number_format($datos[6] * $datos[2], 2,".","") .'</td>
					<td class="text-center align-middle p-1"><a class="btn btn-danger btn-sm fa fa-times btn_quitarItem_imprimir"></a>
					</td>
				</tr>';
			}
			$json = array('success' => true, 'tabla' => $tabla);
		}
		else{
			$tabla  = $tabla . '
				<tr id="">
					<td class="text-right p-1 codigo_item_imprimir"></td>
					<td class="p-1 m-0 text-center cantidad_imprimir"></td>
					<td class="text-left p-1 m-0 descripcion_imprimir"></td>
					<td class="text-left p-1 m-0 unid_medida_imprimir"></td>
					<td class="text-right p-1 precio_servicio_imprimir"></td>
					<td class="text-right p-1 importe_item_imprimir"></td>
					<td class="text-center align-middle p-1"><a class="btn btn-danger btn-sm fa fa-times btn_quitarItem_imprimir"></a>
					</td>
				</tr>';
			$json = array('success' => 2, 'tabla' => $tabla);
		}
	}

	echo json_encode($json);
}


function validarEntregado ($otm){

	include("conexion.php");
	$salida = false;

	$consulta = "SELECT STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion,$consulta);

	if ($ejecutar) {

		if (pg_num_rows($ejecutar) > 0) {

			while ($datos = pg_fetch_array($ejecutar)) {

				if ($datos["status"] == "ENTREGADO") {
					$salida = true;
				}
			}
		}
		return $salida;
	}
}

 ?>