<?php 

include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");
$json = array();

if (isset($_POST["categoria_nota"])) {

	$categoria = trim(($_POST["categoria_nota"]));
	$id = trim(($_POST["id_categoria"]));

	$c1 = "SELECT * FROM CATEGORIA_NOTA WHERE CATEGORIA = '$categoria'";
	$c2 = "SELECT * FROM CATEGORIA_NOTA WHERE ID_CATEGORIA = '$id'";

	$consulta = trim($id) == "" ? $c1 : $c2;
	$mensaje = trim($id) == "" ? "Datos registrados correctamente" : "Datos actualizados correctamente";
    $title = trim($id) == "" ? "Guardado" : "Actualizado";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
	    
		$json = array('success' => false, 'mensaje' => $error);
	}
	else {

		if (pg_num_rows($resultado) > 0) {

			 if ( trim($id) == "") {

		    	$json = array('success' => 2, 'mensaje' => "Ya existe un registro similar");
		    }
		    else {

		    	if (!pg_connection_busy($conexion)) {
					pg_send_query($conexion, $c1);
				}

				$resultado = pg_get_result($conexion);
				$errorCU = pg_result_error($resultado);

				if ( strlen($errorCU) > 0 ) {
		    
				    $json = array('success' => false, 'mensaje' => $errorCU);
				}
				else {

					if ( pg_num_rows($resultado) > 0 ) {

						$json = array('success' => 2, 'mensaje' => 'Ya existe la misma categoria', 'title' => $title);

					}
					else {

						$consulta = "UPDATE CATEGORIA_NOTA SET CATEGORIA = '$categoria' WHERE ID_CATEGORIA = '$id'";

						if (!pg_connection_busy($conexion)) {
							pg_send_query($conexion, $consulta);
						}

						$resultado = pg_get_result($conexion);
						$errorU = pg_result_error($resultado);

						if ( strlen($errorU) > 0 ) {
				    
						    $json = array('success' => false, 'mensaje' => $errorU);
						}
						else {

							$json = array('success' => true, 'mensaje' => $mensaje, 'title' => $title);
						}
					}
				}
		    }
		}
		else{

			$consulta = "INSERT INTO CATEGORIA_NOTA (CATEGORIA) VALUES('$categoria')";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorG = pg_result_error($resultado);

			if ( strlen($errorG) > 0 ) {
	    
			    $json = array('success' => false, 'mensaje' => $errorG);
			}
			else {

				$json = array('success' => true, 'mensaje' => $mensaje, 'title' => $title);
			}
		}
	}

	echo json_encode($json);

}
else if (isset($_POST['id_eliminar'])) {

	$id = trim(($_POST["id_eliminar"]));
	$consulta = "SELECT * FROM CATEGORIA_NOTA WHERE ID_CATEGORIA = '$id'";

	if (!pg_connection_busy($conexion)) {
		pg_send_query($conexion, $consulta);
	}

	$resultado = pg_get_result($conexion);
	$error = pg_result_error($resultado);

	if ( strlen($error) > 0 ) {
	    
		$json = array ('success' => false, 'mensaje' => $error);
	}
	else {

		if (pg_num_rows($resultado) > 0) {

		    $consulta = "DELETE FROM CATEGORIA_NOTA WHERE ID_CATEGORIA = '$id'";

			if (!pg_connection_busy($conexion)) {
				pg_send_query($conexion, $consulta);
			}

			$resultado = pg_get_result($conexion);
			$errorD = pg_result_error($resultado);

			if ( strlen($errorD) > 0 ) {
		    
				$json = array('success' => false, 'mensaje' => $errorD);
			}
			else {

				$json = array('success' => true, 'mensaje' => "Registro eliminado correctamente", 'title' => "Eliminado");
			}
		}
		else {

			$json = array('success' => 2, 'mensaje' => "ID no existe");
		}
	}

	echo json_encode($json);

}

 ?>