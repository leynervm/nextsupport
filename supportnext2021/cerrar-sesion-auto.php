<?php 

date_default_timezone_set("America/Lima");
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
session_start();
include("../supportnext2021/conexion.php");
$json = array();

if (isset($_POST['id_usuario'])) {

    if (isset($_SESSION['usuario_next21'])) {

        $today_timer = time();
        $timer_expired = $_SESSION['next_time'] + $tiempo_session;

        $sesion_expire = date("d-m-Y H:i:s", $timer_expired);
        $today = date("d-m-Y H:i:s", $today_timer);

        if ( $today_timer > $timer_expired) {

            session_unset();
            session_destroy();
            $json = array( 'success' => "login");

        }
        else {

            $json = array(
                'success' => true, 'expire' => $sesion_expire, 'ahora' => $today,
            );

        }

        echo json_encode($json);

    }
    else{
        session_unset();
        session_destroy();
        $json = array('success' => "login");
        echo json_encode($json);
    }
}

?>