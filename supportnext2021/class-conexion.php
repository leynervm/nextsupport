<?php 
	

	class conectar
	{
		private $servidor = "localhost";
		private $usuario = "postgres";
		private $bd = "next";
		private $password = "12345";

		public function conexion() {
			
			// $conexion = pg_connect(
			// 	$this->servidor,
			// 	$this->usuario,
			// 	$this->password,
			// 	$this->bd
			// );
			$conexion = pg_connect("host=localhost dbname=next user=postgres password=12345") or die ("Error en la conexion".pg_last_error());

			$tiempo_session = 1200;

			return $conexion;

		}

	}
 ?>