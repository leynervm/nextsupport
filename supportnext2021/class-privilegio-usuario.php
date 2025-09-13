<?php

class privilegios
{

	public function obtenerPrivilegios($id_usuario)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM PRIVILEGIO INNER JOIN TIPO_USUARIO ON TIPO_USUARIO.ID_PRIVILEGIO = PRIVILEGIO.ID_PRIVILEGIO INNER JOIN USUARIO ON USUARIO.ID_TIPO_USUARIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE ID_USUARIO = '$id_usuario'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}

	public function detalleDocumentacion($serie)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA = '$serie'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_all($resultado);
			return $datos;
		}
	}

	public function obtenerUsuario($id_usuario)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  USUARIO  WHERE ID_USUARIO = '$id_usuario'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}

	public function cliente($id_cliente)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  CLIENTE  WHERE DNI_RUC = '$id_cliente'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}

	public function marca($id_marca)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  MARCA  WHERE ID_MARCA = '$id_marca'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}

	public function equipo($id_equipo)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  EQUIPO  WHERE ID_EQUIPO = '$id_equipo'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}


	public function detalle_ingreso($otm)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  DETALLE_INGRESO WHERE OTM = '$otm'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_all($resultado);
			return $datos;
		}
	}

	public function status($id_status)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  STATUS WHERE ID_STATUS = '$id_status'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_object($resultado);
			return $datos;
		}
	}

	public function repuestos($otm)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  REPUESTO WHERE OTM = '$otm' ORDER BY ID_REPUESTO ASC";

		if (!pg_connection_busy()) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_all($resultado);
			return $datos;
		}
	}

	public function itemsComprobante($serie_completa)
	{

		$c = new conectar();
		$conexion = $c->conexion();

		$consulta = "SELECT * FROM  DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA = '$serie_completa' ORDER BY ID_DETALLE ASC";

		if (!pg_connection_busy()) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {
			return $error;
		} else {

			$datos = pg_fetch_all($resultado);
			return $datos;
		}
	}
}
