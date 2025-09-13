 <?php

	include("../supportnext2021/conexion.php");
	date_default_timezone_set("America/Lima");

	session_start();
	if (isset($_SESSION['id_usuario'])) {

		$_SESSION['next_time'] = time();
	}


	$json = array();
	$numFilas = 9;
	$lista = '';
	$tabla = '';
	$partida = 1;

	$consulta = "SELECT * FROM CUESTIONARIO";

	if (isset($_POST["buscar"])) {

		$buscar = (trim($_POST["buscar"]));
		$partida = isset($_POST["partida"]) ? $_POST["partida"] : 1;

		$consulta = $consulta . " WHERE DOCUMENTO_CLIENTE LIKE '$buscar%' OR CLIENTE LIKE '%$buscar%' OR CONTACTO LIKE '%$buscar%'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
			echo json_encode($json);
		} else {

			$rows = pg_num_rows($resultado);
			$json = pagination($rows, $numFilas, $partida, $consulta);
			echo json_encode($json);
		}
	} else if (isset($_POST["estado"])) {

		$estado = (trim($_POST["estado"]));
		$partida = isset($_POST["partida"]) ? $_POST["partida"] : 1;

		$consulta = $consulta . " WHERE ESTADO ='$estado'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
			echo json_encode($json);
		} else {

			$rows = pg_num_rows($resultado);
			$json = pagination($rows, $numFilas, $partida, $consulta);
			echo json_encode($json);
		}
	} else {

		$partida = isset($_POST["partida"]) ? $_POST["partida"] : 1;

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
			echo json_encode($json);
		} else {

			$rows = pg_num_rows($resultado);
			$json = pagination($rows, $numFilas, $partida, $consulta);
			echo json_encode($json);
		}
	}


	function pagination($rows, $numFilas, $paginaActual, $consulta)
	{


		include("../supportnext2021/conexion.php");
		include("../supportnext2021/class-conexion.php");
		include("../supportnext2021/class-privilegio-usuario.php");
		date_default_timezone_set("America/Lima");

		if (isset($_SESSION['id_usuario'])) {

			$_SESSION['next_time'] = time();
			$id_usuario = $_SESSION['id_usuario'];

			$obj = new privilegios();
			$datos = $obj->obtenerPrivilegios($id_usuario);
			// print_r($datos);
			$rango = $datos->rango;
			$cotizar = $datos->ver_cotizacion == "true" ? true : false;
			// print_r($rango);

		}


		$json = array();

		$numPaginas = ceil($rows / $numFilas);
		$lista = '';
		$tabla = '';
		$previous_link = '';
		$next_link = '';
		$page_link = '';

		if ($paginaActual > 1) {
			$limit = $numFilas * ($paginaActual - 1);
		} else {
			$limit = 0;
		}

		$mostrar = $numFilas +  $limit;

		if (($limit + $numFilas) > $rows) {
			$mostrar = $rows;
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

		$consulta = $consulta . " ORDER BY ID_TAREA  DESC LIMIT '$numFilas' OFFSET '$limit'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			$json = array('success' => false, 'mensaje' => $error);
			return $json;
		} else {

			while ($datos = pg_fetch_array($resultado)) {

				$tabla = $tabla . '
			<tr id="' . $datos[0] . '">
				<td class="align-middle py-1 m-0 px-1">' . $datos[0] . '</td>
				<td class="align-middle py-1 m-0 px-1">' . $datos[2] . '<p><i class ="fa fa-phone pr-1 text-success"></i><b>' . $datos[3] . '</b></p></td>
				<td class="align-middle py-1 m-0 px-1">' . $datos[4] . '</td>
				<td class="align-middle py-1 m-0 px-1">' . $datos[8] . '</td>
				<td class="align-middle py-1 m-0 px-1">' . date("d/m/Y", strtotime($datos["fecha"])) . '</td>
				<td class="align-middle py-1 m-0 px-1"> S/. ' . number_format($datos["costo"], 2) . '</td>';

				if ($datos["estado"] == "0") {

					$tabla = $tabla . '<td class="align-middle py-1 m-0 px-1 col_status"><span class="badge bg-warning status_ingreso">Pendiente</span></td>';
				} else {

					$tabla = $tabla . '<td class="align-middle py-1 m-0 px-1 col_status"><span class="badge bg-success status_ingreso">Realizado</span></td>';
				}

				$tabla = $tabla . '
				<td class="align-middle m-0 px-1">
					<a class="btn_detalle_cuestionario text-capitalize px-2 font-weight-bold" href="#"><span class="fa fa-plus pr-1"></span>Ver</a>
				</td>';


				if ($cotizar) {

					$tabla = $tabla . '
					<td class="align-middle m-0 px-1 py-0 text-center">
						<a class="button btn_eliminar_next  btn_editar_cuestionario fa fa-edit" href="#"></a>
					</td>';
				}

				if ($rango < 1) {

					$tabla = $tabla . '
						<td class="align-middle m-0 px-1 py-0 text-center">
							<a class="button btn_eliminar_next btn_eliminar_cuestionario fa fa-times" href="#"></a>
						</td>';
				}

				$tabla = $tabla . '</tr>';
			}

			$json = array('success' => true, "tabla" => $tabla, "lista" => $lista);
			return $json;
		}
	}

	?>