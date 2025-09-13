<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$error = 0;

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


if (isset($_POST["equipo"])) {

	$equipo = ($_POST["equipo"]);
	$icono = ($_POST["icono"]);

    if (trim($icono) == '') {
        $icono = 'fa fa-question-circle';
    }

	$consulta = "SELECT * FROM EQUIPO WHERE equipo = '$equipo'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$error = 1;
		
	}else{
        $filas = pg_num_rows($ejecutar);

        if ($filas > 0) {
        	$error = 2;
        }
        else{

        	$consulta="INSERT INTO equipo (equipo,icono) VALUES ('$equipo','$icono')";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;	
			}
        }
    }
    echo $error;
}
else if (isset($_POST["id_equipo_update"])) {
    
    $id_equipo = ($_POST["id_equipo_update"]);
    $equipo = ($_POST['equipo_update']);
    $icono = ($_POST["icono_update"]);

    $consulta = "SELECT * FROM EQUIPO WHERE EQUIPO = '$equipo'";
    $ejecutar = pg_query($conexion,$consulta);

    if (!$ejecutar) {
        $error = 1;
    }
    else{
        if (pg_num_rows($ejecutar)>0) {

            $consulta = "UPDATE EQUIPO SET ICONO = '$icono' WHERE ID_EQUIPO = '$id_equipo'";
            $ejecutar = pg_query($conexion,$consulta);
            
            if (!$ejecutar) {
                $error = 1;
            }
        }
        else{
            $consulta = "UPDATE EQUIPO SET EQUIPO = '$equipo', ICONO = '$icono' WHERE ID_EQUIPO = '$id_equipo'";
            $ejecutar = pg_query($conexion,$consulta);
            
            if (!$ejecutar) {
                $error = 1;
            }
        }
    }
    echo $error;
}

 ?>