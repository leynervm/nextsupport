<?php 

// error_reporting(0);
include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");
session_start();

if (isset($_SESSION['usuario_next21'])) {

    if (time() - $_SESSION['next_time'] < $tiempo_session) {

        $_SESSION['next_time'] = time();
        header("Location:../next/principal.php");  
    }
    else{
        session_unset();
        session_destroy();
        header("Location:../next/index.php"); 
    }
}
else{
    session_unset();
    session_destroy();
    header("Location:../next/index.php"); 

}

 ?>