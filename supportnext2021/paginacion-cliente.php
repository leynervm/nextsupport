<?php 

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");

date_default_timezone_set("America/Lima");
session_start();
$json = array();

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


$consulta = "SELECT * FROM CLIENTE";
$id_usuario = $_SESSION['id_usuario'];

$obj = new privilegios();
$permisos = $obj->obtenerPrivilegios($id_usuario);
$editar_cliente = $permisos->u_cliente == "true" ? true : false;
$eliminar_cliente = $permisos->d_cliente == "true" ? true : false;
$editable = $editar_cliente == true ? "contenteditable" : "";

if (isset($_POST['buscar'])){

	$buscar = ($_POST['buscar']);

	if ($buscar !== "") {
		$consulta .= " WHERE DNI_RUC LIKE '$buscar%' OR NOMBRE_RAZON_SOCIAL LIKE '%$buscar%'";
	}
}

$consulta .= " ORDER BY NOMBRE_RAZON_SOCIAL ASC";

if (!pg_connection_busy()) {
	pg_send_query($conexion, $consulta);
}

$resultado = pg_get_result($conexion);
$error = pg_result_error($resultado);

if ( strlen($error) > 0 ) {

	$json = array('success' => false, 'mensaje' => $error);
	echo json_encode($json);
}
else {

	$numRows = pg_num_rows($resultado);
	$numFilas = 17;
	$numPaginas = ceil($numRows/$numFilas);
	$lista = '';
	$tabla = '';
	$previous_link = '';
	$next_link = '';
	$page_link = '';

	$paginaActual = isset($_POST['partida']) ? $_POST['partida'] : 1;

	if ($paginaActual > 1) {
		$limit = $numFilas * ($paginaActual - 1);
	}
	else{
		$limit = 0;
	}

	$mostrar = $numFilas +  $limit;

	if (($limit + $numFilas) > $numRows) {
		$mostrar = $numRows;
	}


	if ($numPaginas == 0) {
		$numPaginas = 1 ;
	}

	if($numPaginas > 7) {
	  	if($paginaActual < 5) {
	    	for($count = 1; $count <= 5; $count++) {
	      		$page_array[] = $count;
	    	}
	    	$page_array[] = '...';
	    	$page_array[] = $numPaginas;
	  	}
	  	else {
	    	$end_limit = $numPaginas - 5;

		    if($paginaActual > $end_limit) {
		      	$page_array[] = 1;
		      	$page_array[] = '...';
		      	for($count = $end_limit; $count <= $numPaginas; $count++) {
		        	$page_array[] = $count;
		      	}
		    }
		    else {
		      	$page_array[] = 1;
		      	$page_array[] = '...';

		      	for($count = $paginaActual - 1; $count <= $paginaActual + 1; $count++) {
		        	$page_array[] = $count;
		      	}
		      	$page_array[] = '...';
		      	$page_array[] = $numPaginas;
		    }
	  	}
	}
	else {
	  	for ($count = 1; $count <= $numPaginas; $count++) {
	    	$page_array[] = $count;
	  	}
	}

	for($count = 0; $count < count($page_array); $count++) {

	  	if ($paginaActual == $page_array[$count]) {
	    	$page_link .= '
	    	<li class="page-item active"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';

	    	$previous_id = $page_array[$count] - 1;

		    if($previous_id > 0) {
		      	$previous_link = '<li class="page-item"><span class="page-link" id="'.$previous_id.'"><i class="fa fa-chevron-left"></i></span></li>';
		    }
		    else {
		      	$previous_link = '<li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span>
		      </li>';
		    }

		    $next_id = $page_array[$count] + 1;

		    if($next_id > $numPaginas) {
		      	$next_link = '<li class="page-item disabled"><a class="page-link"><i class="fa fa-chevron-right"></i></a>
		      </li>';
		    }
		    else {
		      	$next_link = '<li class="page-item"><span class="page-link" id="'.$next_id.'"><i class="fa fa-chevron-right"></i></span></li>';
		    }
	  	}
	  	else {
	    	if ($page_array[$count] == '...') {
	      		$page_link .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
	    	}
	    	else {
	      		$page_link .= '<li class="page-item"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';
	    	}
	  	}
	}

	$lista .= $previous_link . $page_link . $next_link;

	// SELECT * FROM MARCA ORDER BY ID_MARCA ASC LIMIT 5 OFFSET 15
	// $consulta = "SELECT * FROM CLIENTE ORDER BY NOMBRE_RAZON_SOCIAL ASC LIMIT '$numFilas' OFFSET '$limit'";
	// $ejecutar = pg_query($conexion,$consulta);

	$consulta = $consulta . " LIMIT '$numFilas' OFFSET '$limit'";

	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorP = pg_result_error($resultado);

	if ( strlen($errorP) > 0 ) {

		$json = array('success' => false, 'mensaje' => $errorP);
		echo json_encode($json);
	}
	else {

		while ($datos = pg_fetch_array($resultado)) {

			$consulta1 = "SELECT * FROM INGRESO WHERE DNI_RUC = '".$datos["dni_ruc"]."'";

			if (!pg_connection_busy()) {
				pg_send_query($conexion, $consulta);
			}

			$result = pg_get_result($conexion);
			$errorC = pg_result_error($result);

			if ( strlen($errorC) > 0 ) {

				$json = array('success' => false, 'mensaje' => $errorC);
			}
			else {

				$disabled =  pg_num_rows($result) > 0 ? "disabled" : "";

				$tabla = $tabla . 
				'<tr dni-cliente="'.$datos["dni_ruc"].'">
				    <td class="py-2 m-0 px-1 align-middle text-center col_1">'.$datos["dni_ruc"].'</td>
				    <td class="py-2 m-0 px-1 align-middle text-left col_2">'.$datos["nombre_razon_social"].'</td>
					<td '.$editable.' maxlength="45" class="py-2 m-0 px-1 align-middle edit_client text-center col_3">'.$datos["telefono"].'</td>
					<td '.$editable.' class="py-2 m-0 px-1 align-middle edit_client text-left col_4">'.$datos["direccion"].'</td>
					<td '.$editable.' class="py-2 m-0 px-1 align-middle edit_client text-left col_5">'.$datos["correo"].'</td>
					<td class="align-middle text-center p-1 m-0 col_delete_cliente col_6">';

				if ($eliminar_cliente == true) :

					$tabla = $tabla .'<a class="btn btn-danger btn-sm btn-group-sm fa fa-times btn_eliminar_cliente '. $disabled.'" href="#"></a>';
				endif;

					$tabla = $tabla .'</td></tr>';
			}
		}

		$json = array("success" => true, "tabla" => $tabla, "lista" => $lista);
		echo json_encode($json);

	}
}

 ?>