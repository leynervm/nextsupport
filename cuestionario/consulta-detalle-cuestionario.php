<?php 

include("../supportnext2021/conexion.php");
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");
date_default_timezone_set("America/Lima");

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    $id_usuario = $_SESSION['id_usuario'];

	$obj = new privilegios();
	$datos = $obj->obtenerPrivilegios($id_usuario);
	// print_r($datos);
	$rango = $datos->rango;
	$cotizar = $datos->ver_cotizacion == "true" ? true : false;
}


$tabla = '';

if ( isset($_POST["id_cuestionario"])) {

	$id = (trim( $_POST["id_cuestionario"] ));
	$id_usuario = (trim( $_POST["id_usuario"] ));

	$precio_total = 0;

	$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA = '$id' ORDER BY ORDERITEM, ID_DETALLE ASC";

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array('success' => false, 'mensaje' => $error);
        echo json_encode($json) ;
    }
    else {

		$item = 1;

    	while ($datos = pg_fetch_array($resultado)) {

    		$codigo = trim($datos["codigo_equipo"]);
    		$precio = $datos["precio"] == null ? 0 : $datos["precio"];

    		$importe = $datos["cantidad"] * $precio;
    		$precio_total = $precio_total + $importe;

    		$unidad_medida = extraer_unidad(trim($datos["unidad_medida"]));

    		$marca = $datos["marca"] == null ? "" : trim($datos["marca"]);
    		$modelo = $datos["modelo"] == null ? "" : trim($datos["modelo"]);
    		$especificaciones = $datos["especificacion"] == null ? "" : trim($datos["especificacion"]);


    		if ( $codigo == "MOBRA" || $codigo == "COMPU") {
    			
    			$tabla = $tabla. '
				<tr id="'.$datos[0].'">
					<td class="align-middle p-1">'. $item .'</td>';
    		}
    		else {
    			
    		$tabla = $tabla. '
			<tr id="'.$datos[0].'">
				<td class="align-middle p-1">'. $item.'</td>';

    		}

    		$tabla = $tabla. '<td class="align-middle p-1">'.$datos["equipo"].'</td>';
    		

			if ($codigo == "CAM") {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'<p><b>Resolución : </b>'.$datos["resolucion"].'   
						<b>Lente : </b>'.$datos["lente"].'
						<b>Audio : </b>'.$datos["audio"].'</p>
				</td>';

			}
			else if ( $codigo == "GABIN") {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'<p><b>Tamaño : </b>'.$datos["tamanio"].'</p>
				</td>';

			}
			else if ( $codigo == "SWRED") {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'<p><b>Puertos : </b>'.$datos["puertos"].'   
						<b>Rackeable : </b>'.$datos["rackeable"]. '</p>
				</td>';

			}
			else if ( $codigo == "SWCAM") {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'<p><b>Puertos : </b>'.$datos["puertos"]. '</p>
				</td>';

			}
			else if ( $codigo == "GRABA") {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'<p><b>Canales : </b>'.$datos["canales"].'   
						<b>Resolución : </b>'.$datos["resolucion"]. '</p>
				</td>';

			}
			else if ( $codigo == "MOBRA" || $codigo == "COMPU") {

				$tabla = $tabla.'
				<td class="align-middle p-1">
					<textarea class="form-control text-uppercase w-100 border-0 rounded-0 detalle_item_cu" columName ="descripcion" rows="3" data="'. $datos["descripcion"] .'">'.$datos["descripcion"].'</textarea>
				</td>';

			}
			else {

				$tabla = $tabla.'
				<td class="align-middle p-1">'.$datos["descripcion"].'</td>';
			}

			if ($codigo == "MOBRA" ) {

				$tabla = $tabla.'
				<td class="align-middle px-1 py-1 m-0"></td>
				<td class="align-middle px-1 py-1 m-0"></td>
				<td class="align-middle px-1 py-1 m-0"></td>';

			}
			else {
				$tabla = $tabla.'
				<td class="align-middle px-1 py-1 m-0">
					<input class="form-control w-100 border-0 rounded-0 detalle_item_cu" type="text" columName ="marca" value="'.$marca.'" data="'. $marca .'" />
				</td>
				<td class="align-middle px-1 py-1 m-0">
					<input class="form-control w-100 border-0 rounded-0 detalle_item_cu" type="text" columName ="modelo" value="'.$modelo.'" data="'. $modelo .'" />
				</td>
				<td class="align-middle px-1 py-1 m-0">
					<textarea  class="form-control w-100 border-0 rounded-0 detalle_item_cu" columName ="especificacion" rows="3" data="'. $especificaciones .'">'.$especificaciones.'</textarea>
				</td>';
			}

			if ( $codigo == "MOBRA" || $codigo == "COMPU") {
    			
    			$tabla = $tabla. '<td class="align-middle p-1">--</td>';
    		}
    		else {
    			
    			$tabla = $tabla. '
				<td class="align-middle p-1">
					<div class="d-flex align-items-center">
						<input class="form-control border-0 rounded-0 detalle_item_cu" type="number" columName ="cantidad" value="'.$datos["cantidad"].'" data="'. $datos["cantidad"] .'" />
						<small class="pl-1 font-italic">'. $unidad_medida. '</small>
					</div>
				</td>';
    		}

				
			$tabla = $tabla.'
				<td class="align-middle p-1 m-0">
					<input class="form-control w-100 border-0 rounded-0 detalle_item_cu" type="number" columName ="precio" value="'.$precio.'" data="'. $precio .'" />
				</td>
				<td class="align-middle py-1 m-0 px-1">S/. '.number_format($importe, 2).'</td>';

			if ( $cotizar ){

				if ( $codigo == "OTROS" ) {
					$tabla = $tabla .'
					<td class="align-middle p-0">
						<a class="button button_add btn_to_producto_dt rounded" href="#">Cambiar a Producto</a>
					</td>';
				}
				else if ( $codigo == "PROD" ) {
					$tabla = $tabla .'
					<td class="align-middle p-0">
						<a class="button button_add btn_to_accesorio_dt bg-warning rounded" href="#">Cambiar a Accesorio</a>
					</td>';
				}
				else {
					$tabla = $tabla .'
					<td class="align-middle p-0"></td>';
				}
			}

			if ($rango < 1 ){

				$tabla = $tabla .'
				<td class="align-middle p-0">
					<a class="button btn_eliminar_next btn_eliminar_dt_cuestionario fa fa-times" href="#"></a>
				</td>';

			}


			$tabla = $tabla .'</tr>';

			$item++;

    	}

    	$tabla = $tabla . '
    	<tr>
			<td></td>
    		<td></td>
    		<td></td>
    		<td></td>
    		<td></td>
    		<td></td>
    		<td></td>
    		<td>
    			<span class="font-weight-bold">TOTAL</span> 
    		</td>
    		<td class="text-center">
    			<span class="font-weight-bold">S/. ' .number_format($precio_total, 2).'</span>
    		</td>';

			if ($cotizar) {
				$tabla = $tabla . '<td></td>';
			}
			if ($rango < 1) {
				$tabla = $tabla . '<td></td>';
			}
    		
    	$tabla = $tabla . '</tr>';


    	$json = array('success' => true, 
    		'tabla' => $tabla, 
    		'datos' => extraer_cuestionario($id),
    		'precio_total' => $precio_total
    	);

    	echo json_encode($json) ;

    }
}
else if ( isset($_POST["id_cuestionario_print"]) ) {

	$id = (trim( $_POST["id_cuestionario_print"] ));

	$consulta = "SELECT *,to_char( fecha, 'DD-MON-YYYY') FECHA_REGISTRO FROM CUESTIONARIO WHERE ID_TAREA = '$id'";
 	$array = array();

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array('success' => false, 'mensaje' => $error );
    }
    else {

    	if ( pg_num_rows($resultado) > 0 ) {

    		$json = array('success' => true, 'datos' => pg_fetch_object($resultado) );
    	}
    	else {

    		$json = array('success' => false, 'mensaje' => "No hay datos para imprimir" );
    	}
    }

    echo json_encode($json) ;
    
}
else if ( isset($_POST["id_eliminar"]) ) {

	$id = (trim( $_POST["id_eliminar"] ));

	$consulta = "SELECT * FROM CUESTIONARIO WHERE ID_TAREA = '$id'";
 	$json = array();

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array('success' => false, 'mensaje' => $error );
    }
    else {

    	if ( pg_num_rows($resultado) > 0 ) {

    		$consulta = "DELETE FROM CUESTIONARIO WHERE ID_TAREA = '$id'";

    		if (!pg_connection_busy($conexion)) {
		        pg_send_query($conexion, $consulta);
		    }

		    $resultado = pg_get_result($conexion);
		    $errorD = pg_result_error($resultado);

		    if ( strlen($errorD) > 0 ) {
        
		        $json = array('success' => false, 'mensaje' => $errorD );
		    }
		    else {
		    	$json = array('success' => true, 'mensaje' => "Registro eliminado correctamebnte" );
		    }
    	}
    	else {

    		$json = array('success' => false, 'mensaje' => "No se encontraron registros con el ID : " . $id );
    	}
    }

    echo json_encode($json);

}
else if ( isset($_POST["id_eliminar_dt"]) ) {

	$id = (trim( $_POST["id_eliminar_dt"] ));

	$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";
 	$json = array();

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        $json = array('success' => false, 'mensaje' => $error );
    }
    else {

    	if ( pg_num_rows($resultado) > 0 ) {

    		$consulta = "DELETE FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";

    		if (!pg_connection_busy($conexion)) {
		        pg_send_query($conexion, $consulta);
		    }

		    $resultado = pg_get_result($conexion);
		    $errorD = pg_result_error($resultado);

		    if ( strlen($errorD) > 0 ) {
        
		        $json = array('success' => false, 'mensaje' => $errorD );
		    }
		    else {
		    	$json = array('success' => true, 'mensaje' => "Registro eliminado correctamebnte" );
		    }
    	}
    	else {

    		$json = array('success' => false, 'mensaje' => "No se encontraron registros con el ID : " . $id );
    	}
    }

    echo json_encode($json);

}


function extraer_cuestionario($id) {

 	include("../supportnext2021/conexion.php");
 	$consulta = "SELECT *,to_char( fecha, 'DD-MON-YYYY') FECHA_REGISTRO FROM CUESTIONARIO WHERE ID_TAREA = '$id'";
 	$array = array();

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        return $error ;
    }
    else {

    	return pg_fetch_object($resultado);
	
    }
}


function extraer_unidad($codigo_unidad) {

 	include("../supportnext2021/conexion.php");
 	$consulta = "SELECT * FROM UNIDAD_MEDIDA";
 	$array = array();

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
        
        return $error ;
    }
    else {

    	if (pg_num_rows($resultado) > 0 ) {

    		while ($datos = pg_fetch_array($resultado)) {

    			if ( $codigo_unidad == $datos["codigo_unidad"]) {
    				return $datos["unidad_medida"];
    			}
    			
    		}
    	}
    	else {

    		return $codigo_unidad;

    	}
    }
}
