<?php 
include("conexion.php");
session_start();
	
if (isset($_SESSION['id_usuario'])) {
	$id_usuario = $_SESSION['id_usuario'];
	$consulta = "UPDATE USUARIO SET estado = 0 WHERE ID_USUARIO = '$id_usuario'";
	$ejecutar = pg_query($conexion,$consulta);
}

session_unset();
session_destroy();
header("Location:../next/index.php");

 ?>