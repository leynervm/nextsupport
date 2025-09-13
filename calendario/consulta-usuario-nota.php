<?php

include("../supportnext2021/conexion.php");
$json = array ();

$consulta = "SELECT ID_USUARIO, USUARIO, NOMBRES, APELLIDOS, PERFIL_IMG, TIPO_USUARIO, ESTADO FROM USUARIO 
INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_TIPO_USUARIO = USUARIO.ID_TIPO_USUARIO ORDER BY USUARIO ASC";

if (!pg_connection_busy($conexion)) {
    pg_send_query($conexion, $consulta);
}

$resultado = pg_get_result($conexion);
$error = pg_result_error($resultado);

if ( strlen($error) > 0 ) {
    
    $json = array ( 'success' => false, 'mensaje' => $error);
    echo json_encode($json) ;

}
else{
    
    $options = '<option class="h6" value="" selected > SELECCIONAR </option>';

    while ( $datos = pg_fetch_array( $resultado )) {

        $nombres_usuario = $datos["nombres"] == null || trim($datos["nombres"]) == "" ? $datos["usuario"] : 
                    $datos["nombres"] . " " . $datos["apellidos"];

        $usuario_lista = $datos["nombres"] == null || trim($datos["nombres"]) == "" ? $datos["usuario"] . " - " . $datos["tipo_usuario"] : 
                    $datos["nombres"] . " " . $datos["apellidos"] . " - ". $datos["tipo_usuario"];
        
        $options.='<option class="h6" data="'. $nombres_usuario .'" value="'. $datos["id_usuario"] .'">'. $usuario_lista.'</option>';
    }

    $json = array('success' => true, 'options' => $options);
    echo json_encode($json) ;
    
}

?>