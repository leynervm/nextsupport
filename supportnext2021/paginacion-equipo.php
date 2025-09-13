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

$id_usuario = $_SESSION['id_usuario'];
$obj = new privilegios();
$permisos = $obj->obtenerPrivilegios($id_usuario);

$editar_equipo = $permisos->u_equipo == "true" ? true : false;
$eliminar_equipo = $permisos->d_equipo == "true" ? true : false;
$editable = $editar_equipo == true ? "contenteditable" : "";

$consulta = "SELECT * FROM EQUIPO ORDER BY EQUIPO ASC";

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
	$numFilas = 18;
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
	  	for($count = 1; $count <= $numPaginas; $count++) {
	    	$page_array[] = $count;
	  	}
	}

	for($count = 0; $count < count($page_array); $count++) {

	  	if($paginaActual == $page_array[$count]) {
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
	    	if($page_array[$count] == '...') {
	      		$page_link .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
	    	}
	    	else {
	      		$page_link .= '<li class="page-item"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';
	    	}
	  	}
	}

	$lista .= $previous_link . $page_link . $next_link;

	// SELECT * FROM EQUIPO ORDER BY ID_EQUIPO ASC LIMIT 5 OFFSET 15
	$consulta = $consulta ." LIMIT '$numFilas' OFFSET '$limit'";

	if (!pg_connection_busy()) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$errorC = pg_result_error($resultado);

	if ( strlen($errorC) > 0 ) {

		$json = array('success' => false, 'mensaje' => $errorC);
		echo json_encode($json);
	}
	else {

		while ($datos = pg_fetch_array($resultado)) {

			$tabla = $tabla . 
			'<tr id-equipo="'.$datos["id_equipo"].'" equipo="'.$datos["equipo"].'">
				<td '. $editable.' class="align-middle py-2 m-0 px-sm-2 px-lg-5 text-left edit_equipo col_1">'.$datos["equipo"].'</td>
				<td '. $editable.' class="align-middle py-2 m-0 px-sm-1 px-lg-4 text-left edit_equipo col_2">'.$datos["icono"].'</td>
				<td class="align-middle text-center p-1 m-0 col_delete_equipo col_3">';

		if ($eliminar_equipo == true) :

			$tabla = $tabla . '
			<a class="btn btn-danger btn-sm btn-group-sm fa fa-times btn_eliminar_equipo" href="#"></a>';

		endif;

			$tabla = $tabla . '</td></tr>';
		}

		$json = array("success" => true, "tabla" => $tabla, "lista" => $lista);
		echo json_encode($json);

	}
}

 ?>