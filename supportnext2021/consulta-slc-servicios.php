<?php 

include("conexion.php");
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

$consulta = "SELECT * FROM SERVICIO_SOPORTE ORDER BY DESCRIPCION ASC";
$ejecutar = pg_query($conexion,$consulta);
$json = array();
$option = '';

while ($datos = pg_fetch_array($ejecutar)){
    $json[] = array(
        "codigo" => $datos[1],
        "descripcion" => $datos[2],
        "unidad" => $datos[3]
    );
    $option = $option . '<option unidad="'. $datos[3] .'" val="'. $datos[1] .'">'.$datos[2].'</option>';
}
$json_encode = json_encode($json);
// echo $json_encode;
echo $option;
// var_dump($json_encode);
// foreach ($json as $row){
//     echo $row["marca"];
// }

?>