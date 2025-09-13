<?php

include("../supportnext2021/conexion.php");
$json = array ();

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

    $options = '<option class="h6" value="" selected > SELECCIONAR </option>';

    while ( $datos = pg_fetch_array( $resultado )) {
        $options.='<option class="h6" data="'. $datos[0] .'" value="'. $datos[1] .'">'. $datos[1] .'</option>';
    }

    $json = array('success' => true, 'options' => $options); 
    echo json_encode($json) ;
    
}

?>