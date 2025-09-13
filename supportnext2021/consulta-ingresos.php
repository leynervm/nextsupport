 <?php

	include("conexion.php");
	include("class-conexion.php");
	include("class-privilegio-usuario.php");

	date_default_timezone_set("America/Lima");
	session_start();
	$json = array();
	$numFilas = 9;
	$lista = '';
	$tabla = '';
	$partida = 1;

	if (isset($_SESSION['usuario_next21'])) {

		if (time() - $_SESSION['next_time'] > $tiempo_session) {
			session_unset();
			session_destroy();
			$json = array('success' => "login");
			echo json_encode($json);
			die();
		} else {

			$_SESSION['next_time'] = time();
			$id_usuario = $_SESSION['id_usuario'];

			$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO, FECHA AS F_INGRESO, COSTO_SERVICIO,ICONO,
						CASE STATUS
							WHEN 'PENDIENTE' THEN '1'
							WHEN 'EN PROCESO' THEN '2'
							WHEN 'DERIVADO' THEN '3'
							WHEN 'EN VALIDACION' THEN '4'
							WHEN 'REALIZADO' THEN '5'
							WHEN 'ENTREGADO' THEN '6'
						END ORDER_STATUS
					FROM INGRESO 
					INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC 
					INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO 
					INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA";

			$obj = new privilegios();
			$c = new conectar();
			$dbcon = $c->conexion();
			$permisos = $obj->obtenerPrivilegios($id_usuario);

			if (isset($_POST["usuario_ingresado"])) {

				$usuario_ingresado = ($_POST["usuario_ingresado"]);
				$json = ultimo_ingreso_usuario($usuario_ingresado);
				echo json_encode($json);
			} else if (isset($_POST["otm"])) {

				$json = verificarEntrega($_POST["otm"]);
				echo json_encode($json);
			} else if (isset($_POST["estado"])) {

				$partida = ($_POST["partida"]);
				$estado = ($_POST["estado"]);

				if ($estado == "GARANTÍA" || $estado == "GARANTÍA TIENDA") {
					$consulta = $consulta . " WHERE SERVICIO = '$estado' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
				} else {
					$consulta = $consulta . " WHERE STATUS = '$estado' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
				}


				if (!pg_connection_busy()) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$error = pg_result_error($resultado);

				if (strlen($error) > 0) {

					$json = array('success' => false, 'mensaje' => $error);
					echo json_encode($json);
				} else {

					$numRows = pg_num_rows($resultado);
					$json = returnDataIngresos($numRows, $numFilas, $partida, 1, $estado, null, $permisos);
					echo json_encode($json);
				}
			} else if (isset($_POST["buscar"])) {

				$partida = ($_POST["partida"]);
				$buscar = ($_POST["buscar"]);
				$tipoBusqueda = ($_POST["tipoBusqueda"]);
				$lengthBuscar = trim(strlen($buscar));

				if ($tipoBusqueda == "false") {

					if ($lengthBuscar > 6) {
						$consulta = $consulta . " WHERE INGRESO.DNI_RUC LIKE '$buscar%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
					} else {
						$buscarOt = '0000000' . $buscar;
						$buscarOt = substr($buscarOt, -6, 6);
						$buscarOt = trim($buscarOt);
						$consulta = $consulta . " WHERE OTM ='$buscarOt' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
					}
				} else if ($tipoBusqueda == "serie") {

					$consulta = $consulta . " WHERE SERIE LIKE '$buscar%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
				} else {
					$consulta = $consulta . " WHERE NOMBRE_RAZON_SOCIAL LIKE '%$buscar%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";
				}

				if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$error = pg_result_error($resultado);

				if (strlen($error) > 0) {

					$json = array('success' => false, 'mensaje' => $error);
					echo json_encode($json);
				} else {

					$numRows = pg_num_rows($resultado);
					$json = returnDataIngresos($numRows, $numFilas, $partida, 2, $buscar, $tipoBusqueda, $permisos);
					echo json_encode($json);
				}
			} else {

				$partida = isset($_POST["partida"]) ? $_POST["partida"] : 1;
				$consulta = $consulta . " WHERE ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC";

				if (!pg_connection_busy($dbcon)) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$error = pg_result_error($resultado);

				if (strlen($error) > 0) {

					$json = array('success' => false, 'mensaje' => $error);
					echo json_encode($json);
				} else {

					$numRows = pg_num_rows($resultado);
					$json = returnDataIngresos($numRows, $numFilas, $partida, 0, '', null, $permisos);
					echo json_encode($json);
				}
			}
		}
	} else {
		session_unset();
		session_destroy();
		$json = array('success' => "login");
		echo json_encode($json);
		die();
	}

	function returnDataIngresos($numRows, $numFilas, $partida, $filtrar, $string, $tipoBusqueda, $permisos)
	{

		include("conexion.php");
		$c = new conectar();
		$dbcon = $c->conexion();
		$json = array();
		$numPaginas = ceil($numRows / $numFilas);
		$lista = '';
		$tabla = '';
		$previous_link = '';
		$next_link = '';
		$page_link = '';

		$delete_ingreso = $permisos->d_ingreso == "true" ? true : false;

		$paginaActual = $partida;

		if ($paginaActual > 1) {
			$limit = $numFilas * ($paginaActual - 1);
		} else {
			$limit = 0;
		}

		$mostrar = $numFilas +  $limit;

		if (($limit + $numFilas) > $numRows) {
			$mostrar = $numRows;
		}


		if ($numPaginas == 0) {
			$numPaginas = 1;
		}

		if ($numPaginas > 7) {
			if ($paginaActual < 5) {
				for ($count = 1; $count <= 5; $count++) {
					$page_array[] = $count;
				}
				$page_array[] = '...';
				$page_array[] = $numPaginas;
			} else {
				$end_limit = $numPaginas - 5;

				if ($paginaActual > $end_limit) {
					$page_array[] = 1;
					$page_array[] = '...';
					for ($count = $end_limit; $count <= $numPaginas; $count++) {
						$page_array[] = $count;
					}
				} else {
					$page_array[] = 1;
					$page_array[] = '...';

					for ($count = $paginaActual - 1; $count <= $paginaActual + 1; $count++) {
						$page_array[] = $count;
					}
					$page_array[] = '...';
					$page_array[] = $numPaginas;
				}
			}
		} else {
			for ($count = 1; $count <= $numPaginas; $count++) {
				$page_array[] = $count;
			}
		}

		for ($count = 0; $count < count($page_array); $count++) {

			if ($paginaActual == $page_array[$count]) {
				$page_link .= '
	    	<li class="page-item active"><span class="page-link" id="' . $page_array[$count] . '">' . $page_array[$count] . '</span></li>';

				$previous_id = $page_array[$count] - 1;

				if ($previous_id > 0) {
					$previous_link = '<li class="page-item"><span class="page-link" id="' . $previous_id . '"><i class="fa fa-chevron-left"></i></span></li>';
				} else {
					$previous_link = '<li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span>
		      </li>';
				}

				$next_id = $page_array[$count] + 1;

				if ($next_id > $numPaginas) {
					$next_link = '<li class="page-item disabled"><a class="page-link"><i class="fa fa-chevron-right"></i></a>
		      </li>';
				} else {
					$next_link = '<li class="page-item"><span class="page-link" id="' . $next_id . '"><i class="fa fa-chevron-right"></i></span></li>';
				}
			} else {
				if ($page_array[$count] == '...') {
					$page_link .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
				} else {
					$page_link .= '<li class="page-item"><span class="page-link" id="' . $page_array[$count] . '">' . $page_array[$count] . '</span></li>';
				}
			}
		}

		$lista .= $previous_link . $page_link . $next_link;

		$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA, MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, STATUS, F_ULT_PROGRESO, FECHA AS F_INGRESO, COSTO_SERVICIO,ICONO,
					CASE STATUS
						WHEN 'PENDIENTE' THEN '1'
						WHEN 'EN PROCESO' THEN '2'
						WHEN 'DERIVADO' THEN '3'
						WHEN 'EN VALIDACION' THEN '4'
						WHEN 'REALIZADO' THEN '5'
						WHEN 'ENTREGADO' THEN '6'
					END ORDER_STATUS
				FROM INGRESO 
				INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC 
				INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO 
				INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA";

		if ($filtrar == 1) {

			$string = ($string);

			if ($string == "GARANTÍA" || $string == "GARANTÍA TIENDA") {
				$consulta = $consulta . " WHERE SERVICIO = '$string' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
			} else {
				$consulta = $consulta . " WHERE STATUS = '$string' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
			}

			// $consulta = $consulta . " WHERE STATUS = '$string' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC LIMIT '$numFilas' OFFSET '$limit'";
		} else if ($filtrar == 2) {

			$lengthBuscar = trim(strlen($string));
			// print_r( $tipoBusqueda ."\n");

			if ($tipoBusqueda == "false") {
				if ($lengthBuscar > 5) {

					$consulta = $consulta . " WHERE INGRESO.DNI_RUC LIKE '$string%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
				} else {

					$buscarOt = '0000000' . $string;
					$buscarOt = substr($buscarOt, -6, 6);
					$buscarOt = trim($buscarOt);
					$consulta = $consulta . " WHERE OTM ='$buscarOt' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
				}
			} else if ($tipoBusqueda == "serie") {

				$consulta = $consulta . " WHERE SERIE LIKE '$string%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
			} else {

				$consulta = $consulta . "  WHERE NOMBRE_RAZON_SOCIAL LIKE '%$string%' AND ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
			}
		} else {
			$consulta = $consulta . " WHERE ESTADO NOT IN ('ANULADO') ORDER BY ORDER_STATUS ASC, F_INGRESO DESC LIMIT '$numFilas' OFFSET '$limit'";
		}

		if (!pg_connection_busy($dbcon)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
		} else {

			while ($datos = pg_fetch_array($resultado)) {

				$tabla = $tabla . '<tr otm="' . $datos[0] . '">
			<td data-titulo="N° OT" class="align-middle py-2 m-0 px-1 col_1">' . $datos[0] . '</td>
			<td data-titulo="Cliente" class="align-middle py-2 m-0 px-1 text-left col_2">' . $datos[1] . '<p class="mb-0"><i class ="fa fa-phone pr-1 text-success"></i><b>' . $datos["celular"] . '</b></p></td>
			<td data-titulo="Fecha ingreso" class="align-middle py-2 m-0 px-1 text-center col_3">' . date("d/m/Y", strtotime($datos[5])) . '</td>					
			<td data-titulo="Descripción del equipo" class="align-middle py-2 m-0 px-1 text-justify col_4">' . $datos[6] . '<i class="' . $datos[20] . ' px-2"></i><p class="mb-0"><b>Marca :</b>' . $datos[7] . '<b class="pl-3">Modelo :</b>' . $datos[8] . '</p><p class="mb-0"><b>Serie :</b>' . $datos[9] . '</p></td>
			<td data-titulo="Falla / Servicio" class="align-middle py-2 m-0 px-1 text-left col_5">' . $datos[11] . '</td>
			<td data-titulo="Tipo de servicio" class="align-middle py-2 m-0 px-1 text-center col_6">' . $datos[13] . '</td>';

				if ($datos[16] == "PENDIENTE") {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-danger status_ingreso">' . $datos[16] . '</a></td>';
				} else if ($datos[16] == "EN PROCESO") {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-yellow status_ingreso">' . $datos[16] . '</a></td>';
				} else if ($datos[16] == "EN VALIDACION") {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-info status_ingreso">' . $datos[16] . '</a></td>';
				} else if ($datos[16] == "DERIVADO") {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-dark status_ingreso">' . $datos[16] . '</a></td>';
				} else if ($datos[16] == "REALIZADO") {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-primary status_ingreso">' . $datos[16] . '</a></td>';
				} else {
					$tabla = $tabla . '<td data-titulo="Status" class="align-middle py-2 m-0 px-1 col_status text-center col_7"><a class="badge bg-success status_ingreso">' . $datos[16] . '</a></td>';
				}

				$tabla = $tabla . '
			<td data-titulo="Última actualización" class="align-middle py-2 m-0 px-1 text-justify col_8">' . date("d/m/Y", strtotime($datos[17])) . '</td>
			<td class="align-middle m-0 px-1 col_detalle_ingreso col_9">
				<a class="btn-detalle-ingreso text-capitalize px-2 font-weight-bold" href="../supportnext2021/detalle-ingreso-ot.php?otm=' . $datos[0] . '">
					<i class="fa fa-plus pr-1"></i>Ver
				</a>
			</td>';

				if ($delete_ingreso == true) {

					$tabla = $tabla . '
				<td class="align-middle m-0 px-1 py-0 col_eliminar_ingreso col_10"><a class="btn btn-danger btn_eliminar_ingreso fa fa-times px-2" href="#"></a></td>';
				}

				$tabla = $tabla . '</tr>';
			}

			$json = array('success' => true, "tabla" => $tabla, "lista" => $lista);
		}

		return $json;
	}

	function verificarEntrega($otm)
	{

		include("conexion.php");
		$json = array();

		$otm = ($otm);
		$consulta = "SELECT * FROM INGRESO WHERE OTM = '$otm' AND ESTADO NOT IN ('ANULADO')";
		$ejecutar = pg_query($conexion, $consulta);

		if (!$ejecutar) {
			$json = array('success' => 1);
		} else {
			if (pg_num_rows($ejecutar) > 0) {

				$d = pg_fetch_row($ejecutar);

				if ($d[13] == "REALIZADO" || $d[13] == "ENTREGADO") {

					// $estado = extraer_solucion($otm);
					// $json = array('success' => 3,'status' => $estado);
					$json = array('success' => 3, 'status' => $d[13]);
				} else {
					$json = array('success' => true, 'status' => $d[13]);
				}
			} else {
				$json = array('success' => 2);
			}
		}
		return $json;
	}

	function extraer_solucion($otm)
	{

		include('conexion.php');
		$sol = array("ACCION/SOLUCION", "ACCION / SOLUCION", "ACCIÓN/SOLUCIÓN", "ACCIÓN / SOLUCIÓN");
		$validarSoluc = false;

		$consulta = "SELECT STATUS,DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm'";
		$ejecutar = pg_query($conexion, $consulta);

		if (pg_num_rows($ejecutar) > 0) {
			while ($datos = pg_fetch_array($ejecutar)) {

				foreach ($sol as $s) {
					if ($datos[0] == $s) {
						$validarSoluc = true;
						$descripcion = $datos[1];
					}
				}
			}
		}
		return $descripcion;
	}

	function ultimo_ingreso_usuario($usuario)
	{

		include("conexion.php");
		$json = array();

		$consulta = "SELECT MAX(OTM) AS ULTIMO FROM INGRESO where usuario = '$usuario' AND ESTADO NOT IN ('ANULADO')";
		$ejecutar = pg_query($conexion, $consulta);

		if (!$ejecutar) {
			$json = array('success' => 1);
		} else {
			if (pg_num_rows($ejecutar) > 0) {
				$datos = pg_fetch_row($ejecutar);
				$ultimo_otm = $datos[0];

				if (!(is_null($ultimo_otm)) || $ultimo_otm !== null) {
					$json = array('success' => true, 'ultimo' => $ultimo_otm);
				} else {
					$json = array('success' => 2);
				}
			} else {
				$json = array('success' => 2);
			}
		}

		return $json;
	}

	// $json[]=array(
	// 	'success' => true,
	// 	'otm' => $datos[0],
	// 	'nombres' => $datos[1],
	// 	'dni' => $datos[2],
	// 	'telefono' => $datos[3],
	// 	'direccion' => $datos[4],
	// 	'fecha' => date("d/m/Y", strtotime($datos[5])),
	// 	'equipo' => $datos[6],
	// 	'marca' => $datos[7],
	// 	'modelo' => $datos[8],
	// 	'serie' => $datos[9],
	// 	'descripcion' => $datos[10],
	// 	'falla' => $datos[11],
	// 	'estado' => $datos[12],
	// 	'servicio' => $datos[13],
	// 	'contacto' => $datos[14],
	// 	'celular' => $datos[15],
	// 	'status' => $datos[16],
	// 	'f_ult_progreso' => date("d/m/Y", strtotime($datos[17])),
	// 	'f_ingreso' => $datos[18],
	// 	'costo' => $datos[19],
	// );

	?>