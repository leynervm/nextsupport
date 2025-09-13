<?php 

include("../supportnext2021/conexion.php");

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}



if ( isset($_POST["id_cuestionario"])) {

	$id_tarea = ($_POST["id_cuestionario"]);
	$modalidad = ($_POST["modalidad"]);
	$garantia = ($_POST["garantia"]);
    $validez = ($_POST["validez"]);
	$ofertas = ($_POST["ofertas"]);
	$estado = ($_POST["estado"]);

	$consulta = "SELECT * FROM CUESTIONARIO WHERE ID_TAREA = '$id_tarea'";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
                    
    $resultado = pg_get_result($conexion);   
    $error = pg_result_error($resultado);

    if  ( strlen( trim( $error ) ) > 0 ) {

        $json = array('success' => false, 'mensaje' => $error);
    }
    else {

    	if (pg_num_rows($resultado) > 0 ) {

    		$consulta = "UPDATE CUESTIONARIO SET ESTADO = '$estado', OFERTAS = '$ofertas', MODALIDAD = '$modalidad', VALIDEZ = '$validez', GARANTIA = '$garantia' WHERE ID_TAREA = '$id_tarea'";

            if (!pg_connection_busy($conexion)) {
                pg_send_query($conexion, $consulta);
            }
                        
            $resultado = pg_get_result($conexion);   
            $errorD = pg_result_error($resultado);

            if  ( strlen( trim( $errorD ) ) > 0 ) {

                $json = array('success' => false, 'mensaje' => $errorD);
            }
            else {

            	$json = array('success' => true, 'mensaje' => "Información cotizada correctamente");
            }
    	}
    	else {

    		 $json = array('success' => false, 'mensaje' => "No existen registros con el ID : " . $id_tarea);
    	}
    }

    echo json_encode($json);

}


 ?>