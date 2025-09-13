<?php

date_default_timezone_set('America/Lima');
include("../supportnext2021/conexion.php");
$json = array();
$card = '';

if ( isset($_POST["fecha"]) ) {

	$fecha = ($_POST["fecha"]);
	$fecha = date("Y-m-d", strtotime($fecha));
	$id_usuario = trim($_POST["id_usuario"]);
	$rango = extraer_rango($id_usuario);

	if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM NOTAS WHERE date(fecha) = '$fecha' ORDER BY FECHA ASC";	

	}
	else {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM NOTAS WHERE date(fecha) = '$fecha' AND ID_USUARIO = '$id_usuario' OR date(fecha) = '$fecha' AND USUARIO_LOGUEADO = '$id_usuario' ORDER BY FECHA ASC";
	}
	
	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
    
    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'mensaje' => $error );
        echo json_encode($json) ;
    
    }
	else {

		if ( pg_num_rows( $resultado ) > 0 ) {

			$hoy = new DateTime( date("Y-m-d H:i") );
			$hoy_dia = new DateTime( date("Y-m-d") );

			$dias = 0;
			$horas = 0;
			$minutos = 0;

			while ( $datos = pg_fetch_array ($resultado )) {

				$f = date("Y-m-d H:i", strtotime($datos["fecha"]));
				$f1 = date("Y-m-d", strtotime($datos["fecha"]));
				$fecha = new DateTime($f1);

				#PRIMERO CALCULAMOS FECHA EN DIAS 
				$diff = $hoy_dia->diff($fecha); 
				$invert = $diff->invert; #0 = RESTANTE; #1 = PASADO;
				$tiempo =  $invert > 0 ? "PASADOS" : "RESTANTES" ;

				#SI FECHA ES PASADA = EXPIRADO SINO CALCULAMOS RESTANRTE
				if ( $invert > 0 ) {

					$tiempo_evento =  "EXPIRADO";
					$text_danger = "event-expired";

				}
				else {

					$text_danger = "";
					
					#LUEGO SI DIAS RESTANTES > 0
					if ( $diff->days > 0 ) { 

						if ( $diff->days == 1 ) {
							$tiempo_evento =  "MAÑANA";
						}
						else if ( $diff->days == 2 ) {
							$tiempo_evento =  "PASADO";
						}
						else {
							$tiempo_evento =  "INICIA EN $diff->days DIAS" ;
						}
					
					}
					else {  #SINO DIAS RESTANTES < 0 CALCULAMOS HORAS Y MINUTOS
						
						$fecha = new DateTime($f);
						$diff = $hoy->diff($fecha);
						$invert = $diff->invert; #0 = RESTANTE; #1 = PASADO;
						$dias = $diff->days;
						$horas = $diff->h;
						$minutos = $diff->i;
						$tiempo =  $invert > 0 ? "PASADOS" : "RESTANTES" ;

						if ( $invert > 0) {

							$tiempo_evento =  "EXPIRADO";
							$text_danger = "event-expired";

						}
						else {

							if ( $horas == 0 && $minutos == 0 ) {
								$tiempo_evento =  "AHORA";
							}
							else if ( $horas < 5 ) {
								$tiempo_evento =  "INICIA PRONTO";
							}
							else {
								$tiempo_evento =  "HOY";
							}							

						}
					}
				}
				

				if ( trim( $datos["prioridad"] ) == 0 ) {
					$prioridad = "BAJA";
					$class ="prioridad_baja";
				}
				else if ( trim( $datos["prioridad"] ) == 1 ) {
					$prioridad = "MEDIA";
					$class ="prioridad_media";
				}
				else {
					$prioridad = "ALTA";
					$class ="prioridad_alta";
				}

				
				$card.='
				<div class="slider_section">
					<div class="event-card">
						<span class="event-name">' . $datos["categoria"] . '</span>
						<div class="event-body">
							<div class="event-content">
								<div class="event-toast">
									<span class="event-status">' . $datos["status"] . '</span>
									<span class="event-prioridad '. $class.'">PRIORIDAD : ' . $prioridad . '</span>
								</div>
								<div class="event-descipcion">

									<p class="event-descripcion">' . $datos["descripcion"] . '</p>';

									// '<p>'. $dias .' - '. $horas .' - '. $minutos .' - '. $tiempo .'</p>';

									if ($datos["cliente"]!= "" || $datos["cliente"]!= null ) {
										$card.='<p class="event-text"><span class="fa fa-user pr-1"></span>' . $datos["cliente"] . '</p>';
									}

									if ($datos["direccion"]!="" || $datos["direccion"]!=null) {
										$card.='<p class="event-text"><span class="fa fa-map-marker pr-1"></span>' . $datos["direccion"] . '</p>';
									}
											
									if ($datos["telefono"]!= "" || $datos["telefono"]!= null) {
										$card.='<p class="event-text"><span class="fa fa-phone pr-1"></span>' . $datos["telefono"] . '</p>';
									}

									if ( $datos["observaciones"] == null || trim($datos["observaciones"]) == "") {
										
									}
									else{
										$card.='<p class="event-text"><span class="fa fa-info-circle pr-1"></span> OBSERVACIONES : ' . $datos["observaciones"] . '</p>';
									}

								$card.='
								</div>
							</div>
							<div class="event-time">
								<div class="event-time-body">
									<span class="event-actual '. $text_danger .'" data="' . $datos["hora"] . '">'. $tiempo_evento .'</span>
									<div class="event-time-clock">
										<span class="event-clock-title fa fa-clock-o"></span>
										<span class="event-clock">' . $datos["hora_mostrar"] . '</span>
									</div>
								</div>
							</div>
						</div>
						<div class="event-footer"><span>RESPONSABLE : </span>'. $datos["responsable"] .'</div>';

						if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

							$card.='<a class="button btn_eliminar_nota" href="#" id="'. $datos["id_nota"] .'"><span class="fa fa-times"></span></a>';

						}
						else if ( $id_usuario == trim($datos["usuario_logueado"])) {

							$card.='<a class="button btn_eliminar_nota" href="#" id="'. $datos["id_nota"] .'"><span class="fa fa-times"></span></a>';

						}

						if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

							$card.='<a class="button btn_editar_nota" href="#" id="'. $datos["id_nota"] .'" ><span class="fa fa-pencil"></span></a>';

						}
						else if ( $id_usuario == trim($datos["usuario_logueado"])) {

							$card.='<a class="button btn_editar_nota" href="#" id="'. $datos["id_nota"] .'" ><span class="fa fa-pencil"></span></a>';

						}

						$card.='<a class="button btn_ver_detalle" href="#" id="'. $datos["id_nota"] .'" ><span class="fa fa-eye"></span></a>
					</div>
				</div>';

			}
		}
		else {

			$card.='
			<div class="slider_section h-100">
				<div class="event-card bg-transparent h-100">
					<span class="event-name bg-transparent h-100">
						<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i>
						<span class="sr-only">Loading...</span>
					</span>
				</div>
			</div>';

		}

		$json = array( 'success' => true, 'respuesta' => $card );
		echo json_encode( $json );

	}
}
else if ( isset($_POST["year_event"]) ) {

	$dias_eventos = array();
	$mes = ($_POST['mes_event']);
    $year = ($_POST['year_event']);
    $id_usuario = trim($_POST["id_usuario"]);
	$mes = "00". "$mes";
	$month = substr($mes, -2);
	$rango = extraer_rango($id_usuario);

	if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

		$consulta = "SELECT TO_CHAR(fecha,'DD') DIA FROM NOTAS WHERE TO_CHAR(fecha,'YYYY') = '$year' AND TO_CHAR(fecha,'MM') = '$month' 
			GROUP BY TO_CHAR(fecha,'DD')";

	}
	else {

		$consulta = "SELECT TO_CHAR(fecha,'DD') DIA FROM NOTAS WHERE TO_CHAR(fecha,'YYYY') = '$year' AND TO_CHAR(fecha,'MM') = '$month' AND ID_USUARIO = '$id_usuario' OR TO_CHAR(fecha,'YYYY') = '$year' AND TO_CHAR(fecha,'MM') = '$month' AND USUARIO_LOGUEADO = '$id_usuario' GROUP BY TO_CHAR(fecha,'DD')";
	}


	// print_r($month . "-" . $year);
	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
    
    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'respuesta' =>  $dias_eventos, 'mensaje' => $error );
        echo json_encode($json) ;
    
    }
	else {

		while ( $datos = pg_fetch_array($resultado)) {
			$dias_eventos[] = array ('day' => intval($datos[0]) );
		}
		
		$json = array('success' => true, 'respuesta' =>  $dias_eventos);
		echo json_encode($json) ;

	}
}
else if ( isset($_POST["events_general_hoy"]) ) {

	$eventos_minuto_anterior = 0;
	$fecha = date("Y-m-d");
	$id_usuario = trim($_POST["id_usuario"]);
	$rango = extraer_rango($id_usuario);

	if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE date(fecha) = '$fecha' ORDER BY FECHA ASC";

	}
	else {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM NOTAS WHERE date(fecha) = '$fecha' AND ID_USUARIO = '$id_usuario' OR date(fecha) = '$fecha' AND USUARIO_LOGUEADO = '$id_usuario' ORDER BY FECHA ASC";
	}

	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
    
    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'mensaje' => $error );
        echo json_encode($json) ;
    
    }
	else {

		
		$count = 0;
		$now = strtotime(date("Y-m-d H:i"));
		
		// $fecha_hoy = new DateTime(date("Y-m-d H:i"));
		// $now = $fecha_hoy-> getTimestamp();
		
		while ( $datos = pg_fetch_array( $resultado )) {

			$date = date("Y-m-d H:i", strtotime($datos["fecha"]));
			// $time_event = new DateTime($date);
			// $timestamp_event = $time_event-> getTimestamp();
			$timestamp_event = strtotime($date);

			if ( $now <= $timestamp_event ) {
				
				$count++;
			}
		}

		$eventos_minuto_anterior = eventos_minuto_anterior();

		$json = array('success' => true, 
			'total_eventos_hoy' =>  pg_num_rows($resultado), 
			'eventos_pendientes' =>  $count,
			'eventos_minuto_anterior' => $eventos_minuto_anterior,
			'date' => date("Y-m-d H:i")
			 );

		echo json_encode($json) ;

		
	}
}
else if ( isset($_POST["timestamp"])) {

	$fecha = date("Y-m-d");
	$inicio_notif = date("Y-m-d H:i");
	$id_usuario = trim($_POST["id_usuario"]);
	$rango = extraer_rango($id_usuario);
	
	if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$inicio_notif' ORDER BY FECHA ASC";

	}
	else {

		$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$inicio_notif' AND ID_USUARIO = '$id_usuario' OR date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$inicio_notif' AND USUARIO_LOGUEADO = '$id_usuario' ORDER BY FECHA ASC";
	}


	if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
    
    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
        $json = array ( 'success' => false, 'mensaje' => $error, 'fecha' => date("Y-m-d"));
        echo json_encode($json) ;
    
    }
	else {

		if ( pg_num_rows($resultado) > 0 ) {

			while ( $datos = pg_fetch_array( $resultado )) {
				$json[] = array(
					'success' => true,
					'numero_registros' => pg_num_rows($resultado),
					'id_nota' => $datos["id_nota"],
					'fecha' => date("Y-m-d", strtotime($datos["fecha"])),
					'inicio_notificacion' => $datos["inicio_notificacion"],
					'mostrar_alerta' => $datos["mostrar_alerta"],
					'repetir_alerta' => $datos["repetir_alerta"],
					'categoria' => $datos["categoria"],
					'descripcion' => $datos["descripcion"],
					'hora_mostrar' => $datos["hora_mostrar"]
				);
			}
		}
		else {

			$time_inicio_not = strtotime($inicio_notif) - 60;
			// $t = $time_inicio_not-> getTimestamp() - 60;
			$f = date("Y-m-d H:i", $time_inicio_not);
			
			if ( $rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) {

				$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$f' ORDER BY FECHA ASC";

			}
			else {

				$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$f' AND ID_USUARIO = '$id_usuario' OR date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$f' AND USUARIO_LOGUEADO = '$id_usuario' ORDER BY FECHA ASC";
			}


			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorA = pg_result_error($resultado);

			if ( strlen($errorA) > 0 ) {
        
				$json = array ( 'success' => false, 'mensaje' => $errorA, 'fecha' => date("Y-m-d"));
				echo json_encode($json) ;
			}
			else {

				while ( $datos = pg_fetch_array( $resultado )) {
					$json[] = array(
						'success' => true,
						'registros_minuto_anterior' => pg_num_rows($resultado),
						'fecha' => date("Y-m-d", strtotime($datos["fecha"]))
					);
				}
			}

		}	

		echo json_encode( $json );
	}
}


function eventos_minuto_anterior() {

	date_default_timezone_set('America/Lima');
	include("../supportnext2021/conexion.php");

	$time_inicio_not = new DateTime(date("Y-m-d H:i"));
	$time = $time_inicio_not-> getTimestamp() - 60;
	$fecha = date("Y-m-d");
	$f = date("Y-m-d H:i", $time);
	$filas = 0;

	$consulta = "SELECT *,TO_CHAR(FECHA,'HH12:MIPM') HORA_MOSTRAR FROM  NOTAS WHERE  date(fecha) = '$fecha' AND FECHA_INICIO_NOTIFICACION = '$f' ORDER BY FECHA ASC";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
		return $error;
	}
	else {

		$filas = pg_num_rows($resultado);

		return $filas;
	}
}

function extraer_rango($id_usuario) {

	include("../supportnext2021/conexion.php");
	$rango = "";

	$consulta = "SELECT TIPO_USUARIO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
        
		return $error;
	}
	else {

		$data = pg_fetch_row($resultado);
		$rango = $data[1] == null || trim($data[1]) == "" ? "" : $data[1];
		return $rango;
	}
}

?>