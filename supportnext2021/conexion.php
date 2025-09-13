<?php 
	$conexion = pg_connect("host=localhost dbname=next user=postgres password=12345") or die ("Error en la conexion".pg_last_error());
	$tiempo_session = 1200; //segundos  = 20min.

 ?>