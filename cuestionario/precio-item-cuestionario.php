<?php

include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}


$json = array();



if (isset($_POST["id_item"])) {


	$id = ($_POST["id_item"]);
	$value = ($_POST["value"]);
	$colum = ($_POST["colum"]);

	if ($id !== "") {

		$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
			echo json_encode($json);
		} else {

			if (pg_num_rows($resultado) > 0) {

				$data = pg_fetch_row($resultado);
				$id_cuestionario = $data[1] == null || $data[1] == "" ? "" : $data[1];

				$consulta = "UPDATE DETALLE_CUESTIONARIO SET $colum = '$value' WHERE ID_DETALLE = '$id'";

				//  		if ( isset($_POST["precio"])) {

				// 	$precio = ($_POST["precio"]);
				// 	$consulta = "UPDATE DETALLE_CUESTIONARIO SET PRECIO = '$precio' WHERE ID_DETALLE = '$id'";

				// }
				// else if ( isset($_POST["marca"]) ) {

				// 	$marca = ($_POST["marca"]);
				// 	$consulta = "UPDATE DETALLE_CUESTIONARIO SET MARCA = '$marca' WHERE ID_DETALLE = '$id'";
				// }
				// else if ( isset($_POST["mano_obra"])) {

				// 	$mano_obra = ($_POST["mano_obra"]);
				// 	$consulta = "UPDATE DETALLE_CUESTIONARIO SET DESCRIPCION = '$mano_obra' WHERE ID_DETALLE = '$id'";

				// }


				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$error1 = pg_result_error($resultado);

				if (strlen($error1) > 0) {

					$json = array('success' => false, 'mensaje' => $error1);
					echo json_encode($json);
				} else {

					if (update_price_cotizacion($id_cuestionario)) {

						$json = array('success' => true, 'id_cuestionario' => $id_cuestionario, 'mensaje' => "Datos actualizados correctamente");
					} else {
						$json = array('success' => true, 'id_cuestionario' => $id_cuestionario, 'mensaje' => "Datos actualizados, algunos cambios no fueron registrados correctamente");
					}

					$json = array('success' => true, 'id_cuestionario' => $id_cuestionario, 'mensaje' => "Datos actualizados correctamente");
					echo json_encode($json);
				}
			} else {
				$json = array('success' => false, 'mensaje' => "Item no encontrado");
				echo json_encode($json);
			}
		}
	}
} 
else if (isset($_POST["id_detalle"])) {

	$id = ($_POST["id_detalle"]);
	$codigo_update = ($_POST["codigo_update"]);
	$equipo = ($_POST["equipo"]);

	$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (pg_num_rows($resultado) > 0) {

		$data = pg_fetch_row($resultado);
		$id_cuestionario = $data[1] == null || $data[1] == "" ? "" : $data[1];

		$consulta = "UPDATE DETALLE_CUESTIONARIO SET EQUIPO ='$equipo', CODIGO_EQUIPO = '$codigo_update' WHERE ID_DETALLE = '$id'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'id_cuestionario' => $id_cuestionario, 'mensaje' => "Error al actualizar datos");

		} 
		else {
			$json = array('success' => true, 'id_cuestionario' => $id_cuestionario, 'mensaje' => "Datos actualizados correctamente");
		}

	} 
	else {

		$json = array('success' => false, 'mensaje' => "Item no encontrado");

	}

	echo json_encode($json);

}


function update_price_cotizacion($id)
{

	include("../supportnext2021/conexion.php");
	date_default_timezone_set("America/Lima");
	$total_cotizacion = 0;

	$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA = '$id'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if (strlen($error) > 0) {

		return $error;
	} else {

		while ($datos = pg_fetch_object($resultado)) {

			$precio = $datos->precio == null ? 0 : $datos->precio;
			$cantidad = $datos->cantidad == null ? 1 : $datos->cantidad;

			$importe = $precio * $cantidad;

			$total_cotizacion = ($total_cotizacion + $importe);
		}

		$consulta = "UPDATE CUESTIONARIO SET COSTO = '$total_cotizacion' WHERE ID_TAREA = '$id'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			return $error;
		} else {
			return true;
		}
	}
}
