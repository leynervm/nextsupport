<?php 

	date_default_timezone_set('America/Lima');
	include("../supportnext2021/conexion.php");

	$array = array();
	$json = array();

	if ( isset($_POST["id_nota_eliminar"]) ){

		$id_eliminar = ($_POST["id_nota_eliminar"]);
		$consulta = "SELECT * FROM NOTAS WHERE ID_NOTA = '$id_eliminar'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if ( strlen($error) > 0 ) {
			
			$json = array ( 'success' => false, 'mensaje' => $error);
			echo json_encode($json) ;
		
		}
		else {

			if ( pg_num_rows($resultado) > 0 ) {

				$fecha = pg_fetch_result($resultado, 0, "fecha");
				$dateJquery = date("Y-m-d H:i:s", strtotime($fecha));

				$consulta = "DELETE FROM NOTAS WHERE ID_NOTA = '$id_eliminar'";
				
				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}
		
				$resultado = pg_get_result($conexion);
				$errore = pg_result_error($resultado);

				if ( strlen($errore) > 0 ) {
			
					$json = array ( 'success' => false, 'mensaje' => $errore);
					echo json_encode($json) ;
				
				}
				else {

					$json = array('success' => true, 'mensaje' => "Registro eliminado correctamente", 'date' => $dateJquery );
                	echo json_encode($json) ;
				}
			}
			else {
				$json = array ( 'success' => false, 'mensaje' => "No existen registros relacionados al ID seleccionado !");
				echo json_encode($json) ;
	
			}
		}
}
else if ( isset( $_POST["id_nota_notificacion"] ) ) {

	$id_nota = ($_POST["id_nota_notificacion"]);
	$consulta = "SELECT * FROM NOTAS WHERE ID_NOTA = '$id_nota'";
		
	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}
		
	$resultado = pg_get_result($conexion);
	$errorc = pg_result_error($resultado);

	if ( strlen($errorc) > 0 ) {
			
		$json = array ( 'success' => false, 'mensaje' => $errorc);
		echo json_encode($json) ;
	}
	else {

		$f = pg_fetch_result($resultado, 0, "fecha");
		$evento_programado = date("Y-m-d H:i", strtotime($f));
		$time_event = strtotime($evento_programado);

		$mostrar_alerta = pg_fetch_result($resultado, 0, "mostrar_alerta");
		$f1 = pg_fetch_result($resultado, 0, "fecha_inicio_notificacion");
		$inicio_notif = date("Y-m-d H:i", strtotime($f1));
		
		$ini_notif_time = strtotime($inicio_notif);
		$new_notif = $ini_notif_time + ($mostrar_alerta * 60);
		$nueva_notificacion = date('Y-m-d H:i', $new_notif);

		//TIEMPO DE BD ES <= FECHA EVENTO CALCULAR NEXT NOTIF 
		if ( $new_notif <=  $time_event ) {

			$consulta = "UPDATE NOTAS SET FECHA_INICIO_NOTIFICACION = '$nueva_notificacion' WHERE ID_NOTA ='$id_nota'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}
				
			$resultado = pg_get_result($conexion);
			$error = pg_result_error($resultado);
				
			if ( strlen($error) > 0 ) {
					
				$json = array ( 'success' => false, 'mensaje' => $error);
				echo json_encode($json) ;
			}
			else {
	
				$json = array ( 'success' => true, 
						'mensaje' => "Nueva fecha de Notificación guardado !",
						'evento_programado' => $evento_programado, 
						'nueva_notificacion' => $nueva_notificacion);
				echo json_encode($json) ;
			}	
		}
		else {

			$json = array ( 'success' => true, 'mensaje' => "Nueva fecha es mayor a Fecha de Evento !", 'nueva_notificacion' => $nueva_notificacion , 'evento_programado' => $evento_programado);
			echo json_encode($json) ;
		}	
	}
}
else if ( isset( $_POST["id_nota_retornar"] ) ) {

		$id_nota_retornar = ($_POST["id_nota_retornar"]);
		$consulta = "SELECT *,to_char( fecha, 'DD-MON-YYYY') FECHA_MOSTRAR,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM NOTAS WHERE ID_NOTA ='$id_nota_retornar'";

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
			
			while ( $datos = pg_fetch_array( $resultado )) {
				$json = array(
					'success' => true,
					'id_nota' => $datos["id_nota"],
					'categoria' => $datos["categoria"],
					'prioridad' => $datos["prioridad"],
					'fecha' => date("d-m-Y", strtotime($datos["fecha"])),
					'hora' => $datos["hora"],
					'descripcion' => $datos["descripcion"],
					'dni_ruc' => $datos["dni_ruc"],
					'cliente' => $datos["cliente"],
					'direccion' => $datos["direccion"],
					'referencia' => $datos["referencia"],
					'telefono' => $datos["telefono"],
					'contacto' => $datos["contacto"],
					'telefono_contacto' => $datos["telefono_contacto"],
					'responsable' => $datos["responsable"],
					'id_usuario' => trim($datos["id_usuario"]),
					'inicio_notificacion' => $datos["inicio_notificacion"],
					'mostrar_alerta' => $datos["mostrar_alerta"],
					'repetir_alerta' => $datos["repetir_alerta"],
					'status' => $datos["status"],
					'fecha_mostrar' => $datos["fecha_mostrar"],
					'hora_mostrar' => $datos["hora_mostrar"]
				);
			}

			echo json_encode($json) ;
			
		}
	}

 ?>