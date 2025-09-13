<?php 

include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");
$json = array();

$numFilas = 18;
$lista = '';
$tabla = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$consulta = "SELECT * FROM CATEGORIA_NOTA ORDER BY CATEGORIA ASC";

if (!pg_connection_busy($conexion)) {
    pg_send_query($conexion, $consulta);
}

$resultado = pg_get_result($conexion);
$error = pg_result_error($resultado);

if ( strlen($error) > 0 ) {
    
    $json = array('success' => false, 'mensaje' => $error);
    echo json_encode($json) ;
}
else{

	$numRows = pg_num_rows($resultado);
	$numPaginas = ceil($numRows/$numFilas);

	if (isset($_POST['partida'])) {

		$paginaActual = $_POST['partida'];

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
		  	for ( $count = 1; $count <= $numPaginas; $count++) {
		    	$page_array[] = $count;
		  	}
		}

		for ( $count = 0; $count < count($page_array); $count++) {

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

		$consulta = $consulta. " LIMIT '$numFilas' OFFSET '$limit'";
		
		if (!pg_connection_busy($conexion)) {
		    pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$errorP = pg_result_error($resultado);

		if ( strlen($errorP) > 0 ) {
		    
		    $json = array('success' => false, 'mensaje' => $errorP);
		    echo json_encode($json) ;
		}
		else {

			while ($datos = pg_fetch_array($resultado)) {

				$tabla = $tabla . 
				'<tr id="'.$datos[0].'">
					<td class="align-middle p-1 m-0 px-3 col_1">'.$datos[0].'</td>
					<td class="align-middle p-1 m-0 px-3 col_2">'.$datos[1].'</td>
					<td class="align-middle p-1">
					<a href="#" class="button btn_edit_editable btn_edit_categoria"><span class="fa fa-edit"></span></a>
					<a href="#" class="button btn_update_categoria btn_update_editable"><span class="fa fa-check"></span></a>
					<a href="#" data="'.$datos[1].'" class="button btn_cancel_categoria btn_cancel_editable"><span class="fa fa-ban"></span></a></td>
					<td class="align-middle p-1"><a href="#" class="button btn_delete_cat_nota"><span class="fa fa-trash"></span></a></td>
				</tr>';
			}

			$json = array('success' => true, 'tabla' => $tabla, 'lista' => $lista);
			echo json_encode($json);
		}
	}
}


 ?>