<?php

include('../supportnext2021/conexion.php');

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}


$json = array();

$consulta = "SELECT * FROM UNIDAD_MEDIDA ORDER BY UNIDAD_MEDIDA ASC";

if (!pg_connection_busy($conexion)) {
    pg_send_query($conexion, $consulta);
}

    $ejecutar = pg_get_result($conexion);
    $error = pg_result_error($ejecutar);

    $option = '<option value="">SELECCIONAR</option>';

    if ( strlen($error) > 0 ) {

        $json = array('success' => false, 'mensaje' => $error);

    }
    else{

        while ($dts = pg_fetch_array($ejecutar)) {

            $option.= '<option value="'. $dts["codigo_unidad"].'">'. $dts["unidad_medida"] .'</option>';
        
        }

        $json = array('success' => true, 'data' => $option);

}

echo json_encode($json);



?>