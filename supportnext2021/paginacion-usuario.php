<?php 

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");

date_default_timezone_set("America/Lima");
session_start();
$json = array();
$busquedaMaster = false;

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
    	$id_usuario = $_SESSION['id_usuario'];

    	$obj = new privilegios();
		$permisos = $obj->obtenerPrivilegios($id_usuario);

		$rango = $permisos->rango;
		$editar_usuario = $permisos->u_usuario == "true" ? true : false;
		$eliminar_usuario = $permisos->d_usuario == "true" ? true : false;
		$editable = $editar_usuario == true ? "contenteditable" : "";

    	$consulta = "SELECT TIPO_USUARIO,RANGO FROM TIPO_USUARIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";
		
		if (!pg_connection_busy()) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if ( strlen ($error) > 0 ) {

			$json = array('success' => false, 'mensaje' => $error);
		}
		else {

			if (pg_num_rows($resultado) > 0) {

				$datos = pg_fetch_row($resultado);

				$consulta = "SELECT ID_USUARIO,USUARIO,CLAVE,USUARIO.ID_TIPO_USUARIO,ESTADO,ID_SESION,IP_SESION,TIPO_USUARIO, RANGO,NOMBRES,APELLIDOS,CORREO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO";

				if ($datos[1] == 0) {
					$busquedaMaster = true;
				}
				else{
					$consulta = $consulta . " WHERE RANGO NOT IN (0)";
				}

				$consulta = $consulta . " ORDER BY USUARIO ASC";

				if (!pg_connection_busy()) {
					pg_send_query($conexion, $consulta);
				}

				$resultado = pg_get_result($conexion);
				$errorU = pg_result_error($resultado);

				if ( strlen ($errorU) > 0 ) {

					$json = array('success' => false, 'mensaje' => $errorU);
				}
				else{

					$numRows = pg_num_rows($resultado);
					$numFilas = 14;
					$numPaginas = ceil($numRows/$numFilas);
					$lista = '';
					$tabla = '';
					$previous_link = '';
					$next_link = '';
					$page_link = '';

					$paginaActual = isset($_POST['partida']) ? $_POST['partida'] : 1 ;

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

					if ($numPaginas > 7) {

					  	if ($paginaActual < 5) {

					    	for ($count = 1; $count <= 5; $count++) {
					      		$page_array[] = $count;
					    	}
					    	$page_array[] = '...';
					    	$page_array[] = $numPaginas;
					  	}
					  	else {
					    	$end_limit = $numPaginas - 5;

						    if ($paginaActual > $end_limit) {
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

					for ($count = 0; $count < count($page_array); $count++) {

					  	if ($paginaActual == $page_array[$count]) {

					    	$page_link .= '
					    	<li class="page-item active"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';

					    	$previous_id = $page_array[$count] - 1;

						    if ($previous_id > 0) {

						      	$previous_link = '<li class="page-item"><span class="page-link" id="'.$previous_id.'"><i class="fa fa-chevron-left"></i></span></li>';
						    }
						    else {
						      	$previous_link = '<li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span>
						      </li>';
						    }

						    $next_id = $page_array[$count] + 1;

						    if ($next_id > $numPaginas) {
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

					// SELECT * FROM USUARIO ORDER BY ID_USUARIO ASC LIMIT 5 OFFSET 15
					$consulta = $consulta. " LIMIT '$numFilas' OFFSET '$limit'";

					if ($busquedaMaster == true) {
						$consulta_option = "SELECT * FROM  TIPO_USUARIO ORDER BY RANGO ASC";
					}
					else{
						$consulta_option = "SELECT * FROM  TIPO_USUARIO WHERE RANGO NOT IN (0) ORDER BY RANGO ASC";
					}

					if (!pg_connection_busy()) {
						pg_send_query($conexion, $consulta);
					}

					$resultado = pg_get_result($conexion);
					$errorC = pg_result_error($resultado);

					if ( strlen ($errorC) > 0 ) {

						$json = array('success' => false, 'mensaje' => $errorC);
					}
					else {

						while ($datos = pg_fetch_array($resultado)) {

							$options = '';
							$id_select = $datos["id_tipo_usuario"];

							$tabla = $tabla . 
							'<tr id-usuario="'.$datos["id_usuario"].'">
							    <td '.$editable.' class="text-center align-middle p-1 m-0 edit_user col_1 px-sm-1 px-lg-3">'.$datos["usuario"].'</td>

							    <td '.$editable.' class="text-justify align-middle p-0 m-0 edit_user col_2">';

							if ($editar_usuario == true) :

							    $tabla = $tabla . '<input type="password" class="form-control" value="'.$datos["clave"].'" required maxlength="25"/>';

							else :

								$tabla = $tabla . '*******';

							endif;

							    $tabla = $tabla .
							    '</td>
							    <td class="text-justify align-middle py-1 px-sm-1 px-lg-3 m-0 col_3">';

							if ($editar_usuario == true) :

							    $tabla = $tabla .'<select class="form-control slc_editar_usuario">';

									if (!pg_connection_busy()) {
										pg_send_query($conexion, $consulta_option);
									}

									$ejecutar_option = pg_get_result($conexion);
									$errorO = pg_result_error($resultado);

									if ( strlen ($errorO) > 0 ) :

										$json = array('success' => false, 'mensaje' => $errorO);
									
									else :

										while ($select = pg_fetch_array($ejecutar_option)) {

											$seleccionado = $select[0] == $id_select ? 
												' selected ' : ''; 

							    			$options = $options .'<option '. $seleccionado.' value="'.$select[0].'" class="h6">'.$select[1].'</option>';
								    	}

									endif;

								$tabla = $tabla . $options .'</select>';

							else :

								$tabla = $tabla . $datos["tipo_usuario"];

							endif;

								$tabla = $tabla .'</td>

								<td '. $editable.' class="text-center align-middle p-1 m-0">'.$datos["estado"].'</td>

								<td class="align-middle p-1 m-0">'.$datos["nombres"].'</td>
								<td class=" align-middle p-1 m-0">'.$datos["apellidos"].'</td>
								<td class=" align-middle p-1 m-0">'.$datos["correo"].'</td>
								
								<td class="align-middle text-center p-1 m-0 col_delete_usuarios col_5">';

							if ($eliminar_usuario == true) :

								$tabla.='
								<a class="btn-sm btn-group-sm btn btn-danger fa fa-times btn_eliminar_usuario" href="#"></a>';

							endif;

								$tabla.='</td></tr>';
						}		
					}
								
									
					$json = array("success" => true, "tabla" => $tabla, "lista" => $lista);
					
				}
			}
			else{

				$json = array('success' => "login");
				
			}
		}
		echo json_encode($json);
    }
 
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


 ?>
