<meta charset="UTF-8">
<?php 
$array = array();

include('conexion.php');
$consulta_partes = "SELECT * FROM REPUESTO WHERE OTM = '0000006'";

$header=array('ITEM','CANTIDAD','DESCRIPCIÓN','SERIE NUEVA','SERIE ANTIGUA');
		$exec = pg_query($conexion,$consulta_partes);
		
		if ($exec) {
			if (pg_num_rows($exec)>0) {

				for ($i=0; $i < pg_num_rows($exec); $i++) { 				
					$datos = pg_fetch_array($exec); 
	                
	                $array[] = array(
	                	'id_repuesto' => $datos[0],
	                	'otm' => $datos[1],
	                	'cantidad' => $datos[2],
	                	'descripcion' => $datos[3],
	                	'serie_new' => $datos[4],
	                	'serie_old' => $datos[5]
	                );
				}
			}
		}
		// var_dump($header);
		var_dump($array);
		echo count($datos);


 ?>