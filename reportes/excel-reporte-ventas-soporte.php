<style type="text/css">
	.xl65 {
		mso-style-parent: style0;
		mso-number-format: "\@";
	}

	.xl64 {
		mso-number-format: "#,##0.00";
	}
</style>

<?php

session_start();
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
date_default_timezone_set("America/Lima");
include('../supportnext2021/conexion.php');
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");

$obj = new privilegios();
$total_general = 0.00;
$total_ticket = 0.00;
$total_boletas = 0.00;
$total_notas = 0.00;
$array_meses = ["ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO", "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"];

$mes_cadena = "";
$filename = "REPORTE ";

if (isset($_POST['tipo_doc'])) {

	$tipo_doc = ($_POST['tipo_doc']);
	$tipo = isset($_POST['tipo']) ? ($_POST['tipo']) : "";
	$visualizacion = ($_POST['visualizacion']);
	$name_tipo = $tipo_doc == "*" ? "GENERAL " : $tipo_doc . " ";
	$filename .= $name_tipo . " " . strtoupper($visualizacion) . " ";

	if ($tipo_doc == "SOPORTE") {

		// $join = $visualizacion == "detallado" ? " INNER JOIN REPUESTO ON INGRESO.OTM = REPUESTO.OTM  ": "";
		$join = "";
		$alias = $visualizacion == "detallado" ? ", INGRESO.FECHA AS FECHA_INGRESO "  : "";
		// $order = $visualizacion == "detallado" ? "INGRESO."  : "";

		$consulta = "SELECT * $alias FROM INGRESO" . $join . " WHERE ESTADO NOT IN ('ANULADO') AND COSTO_SERVICIO > 0 AND STATUS = 'ENTREGADO'";

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$consulta .= " AND date(F_ULT_PROGRESO) BETWEEN '$fecha' AND '$fecha1'";
			$filename .= $fecha . " - " . $fecha1;
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];
			$filename .= $mes_cadena . " " . $year;

			$consulta .= " AND TO_CHAR(F_ULT_PROGRESO,'YYYY') = '$year' AND TO_CHAR(F_ULT_PROGRESO,'MM') = '$mes'";
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));
			$filename .= $fecha;

			$consulta .= " AND date(F_ULT_PROGRESO) = '$fecha'";
		}

		$consulta .= " ORDER BY OTM ASC";

		// print_r($consulta);

	} else if ($tipo_doc == "TV") {

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$filename .= $fecha . " - " . $fecha1;

			$consulta_rango_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_rango_tv;
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];

			$filename .= $mes_cadena . " " . $year;

			$consulta_mensual_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND IMPORTE_TOTAL > 0 AND CODIGO_DOCUMENTO = 'TV' AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_mensual_tv;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$filename .= $fecha;

			$consulta_diario_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_diario_tv;
		}
	} else if ($tipo_doc == "BF") {

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$filename .= $fecha . " - " . $fecha1;

			$consulta_rango_bf = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE 
			date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '01'
			OR date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '07'
			OR date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '03'
			ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_rango_bf;
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];

			$filename .= $mes_cadena . " " . $year;

			$consulta_mensual_bf = "SELECT * FROM DOCUMENTACION_SOPORTE 
			WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '01' 
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes'AND CODIGO_DOCUMENTO = '03'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes'AND CODIGO_DOCUMENTO = '07'ORDER BY FECHA_EMISION ASC ";

			$consulta = $consulta_mensual_bf;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$filename .= $fecha;

			$consulta_diario_bf = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '01'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '07'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '03'
				ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_diario_bf;
		}
	} else {

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$filename .= $fecha . " - " . $fecha1;

			$consulta_rango = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1')
				OR date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '01'
				OR date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '07'
				OR date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = '03'
				ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_rango;
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];

			$filename .= $mes_cadena . " " . $year;

			$consulta_mensual = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND IMPORTE_TOTAL > 0 AND CODIGO_DOCUMENTO = 'TV' AND ESTADO NOT IN('1')
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '01'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '03'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '07'
			ORDER BY FECHA_EMISION ASC";

			$consulta = $consulta_mensual;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$filename .= $fecha;

			$consulta_diario = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1')
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '01'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '07'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '03'
				ORDER BY FECHA_EMISION ASC";

			$consulta = $consulta_diario;
		}
	}


	if ($tipo_doc == "SOPORTE") {

		$salida = '
		<table border="1" bordercolor="#2f75b5">
			<thead>
				<th bgcolor="#b4c6e7">OT</th>
				<th bgcolor="#b4c6e7">FECHA INGRESO</th>
				<th bgcolor="#b4c6e7">DOCUMENTO</th>
				<th bgcolor="#b4c6e7">CLIENTE</th>';

		$header = $visualizacion == "detallado"
			? '<th bgcolor="#b4c6e7">DETALLE</th>
				<th bgcolor="#b4c6e7">UNID. MED</th>
				<th bgcolor="#b4c6e7">CANT.</th>
				<th bgcolor="#b4c6e7">PRECIO</th>
				<th bgcolor="#b4c6e7">IMPORTE</th></thead>'
			: '
				<th bgcolor="#b4c6e7">TIPO SERVICIO</th>
				<th bgcolor="#b4c6e7">FALLA / SERVICIO</th>
				<th bgcolor="#b4c6e7">STATUS</th>
				<th bgcolor="#b4c6e7">FECHA SALIDA</th>
				<th bgcolor="#b4c6e7">USUARIO SALIDA</th>
				<th bgcolor="#b4c6e7">COSTO SERVICIO</th></thead>';
	} else {
		$salida = '
		<table border="1" bordercolor="#2f75b5">
			<thead>
				<th bgcolor="#b4c6e7">FECHA</th>
				<th bgcolor="#b4c6e7">TIPO</th>
				<th bgcolor="#b4c6e7">SERIE</th>
				<th bgcolor="#b4c6e7">DNI/RUC</th>
				<th bgcolor="#b4c6e7">CLIENTE</th>
				<th bgcolor="#b4c6e7">REFERENCIA</th>';

		$header = $visualizacion == "detallado"
			? '<th bgcolor="#b4c6e7">DETALLE</th>
			<th bgcolor="#b4c6e7">UNID. MED</th>
			<th bgcolor="#b4c6e7">CANT.</th>
			<th bgcolor="#b4c6e7">PRECIO</th>
			<th bgcolor="#b4c6e7">IMPORTE</th></thead>'
			: '<th bgcolor="#b4c6e7">TOTAL</th></thead>';
	}

	$salida .= $header;

	$ejecutar = pg_query($conexion, $consulta);

	if (pg_num_rows($ejecutar) > 0) {

		foreach (pg_fetch_all($ejecutar) as $d) {

			if ($tipo_doc == "SOPORTE") {

				$cliente = "";

				if ($d["dni_ruc"] !== null) {
					$cliente = $obj->cliente($d["dni_ruc"])->nombre_razon_social;
				}

				$fecha_salida = "";
				$usuario_salida = "";
				$detalle = $obj->detalle_ingreso($d["otm"]);
				$isEntregado = false;

				if ($detalle) {
					foreach ($detalle as $dt) {

						$status = $obj->status($dt["id_status"])->status;
						if ($status == "ENTREGADO") {

							$isEntregado = true;
							$fecha_salida = date("d/m/Y", strtotime($dt["fecha"]));
							$usuario_salida = utf8_decode($dt["informacion"]);
							$usuario_salida = str_replace("ENTREGADO POR EL USUARIO : ", "", $usuario_salida);
						}
					}
				}

				$fecha = $visualizacion == "detallado" ? $d["fecha_ingreso"] : $d["fecha"];

				if ($isEntregado) {

					if ($visualizacion == "detallado") {

						$repuestos = $obj->repuestos($d["otm"]);

						if ($repuestos) {
							foreach ($repuestos as $rpt) {

								$unid = $rpt["unidad_medida"] == "ZZ" ? "SERVICIO" : "UND";

								$salida .= '<tr>
								<td class="xl65" align="center">' . $d["otm"] . '</td>
								<td align="center">' . date("d/m/Y", strtotime($fecha)) . '</td>
								<td align="center">' . $d["dni_ruc"] . '</td>
								<td align="justify">' . utf8_decode(str_replace('"', "", $cliente)) . '</td>
								<td align="left">' . utf8_decode($rpt["descripcion"]) . '</td>
								<td align="center">' . $unid . '</td>
								<td align="center">' . floatval($rpt["cantidad"]) . '</td>
								<td class="xl64" align="right">' . number_format($rpt["precio"], 2) . '</td>
								<td class="xl64" align="right">' . number_format(floatval($rpt["cantidad"]) *  number_format($rpt["precio"], 2, '.', ''), 2) . '</td>
								</tr>';
							}
						} else {
							$salida .= '<tr>
								<td class="xl65" align="center">' . $d["otm"] . '</td>
								<td align="center">' . date("d/m/Y", strtotime($fecha)) . '</td>
								<td align="center">' . $d["dni_ruc"] . '</td>
								<td align="justify">' . utf8_decode(str_replace('"', "", $cliente)) . '</td>
								<td align="left"></td>
								<td align="center"></td>
								<td align="center"></td>
								<td align="right"></td>
								<td class="xl64" align="right">' . number_format($d["costo_servicio"], 2) . '</td>
								</tr>';
						}
					} else {

						$salida .= '
					<tr>
						<td class="xl65" align="center">' . $d["otm"] . '</td>
						<td align="center">' . date("d/m/Y", strtotime($fecha)) . '</td>
						<td align="center">' . $d["dni_ruc"] . '</td>
						<td align="justify">' . utf8_decode(str_replace('"', "", $cliente)) . '</td>
						<td align="center">' . utf8_decode($d["servicio"]) . '</td>
						<td align="center">' . utf8_decode($d["falla"]) . '</td>
						<td align="justify">' .  utf8_decode($d["status"]) . '</td>
						<td align="right">' . $fecha_salida . '</td>
						<td align="center">' . $usuario_salida . '</td>
						<td class="xl64" align="right">' .  number_format($d["costo_servicio"], 2, '.', '') . '</td>
					</tr>';
					}
				}
			} else {

				$serie_completa = $d["serie_completa"];

				if ($d["codigo_documento"] == "TV" && $d["estado"] == "1") {
				} else if ($d["codigo_documento"] == "01" && $d["estado"] == "1" && trim($d["notas"]) == "") {
				} else if ($d["codigo_documento"] == "03" && $d["estado"] == "1" && trim($d["notas"]) == "") {
				} else {

					if ($d["codigo_documento"] == "TV") {
						$total_ticket = $total_ticket + number_format($d["importe_total"], 2, '.', '');
					}
					if ($d["codigo_documento"] == "01" || $d["codigo_documento"] == "03") {
						$total_boledtas = $total_boletas + number_format($d["importe_total"], 2, '.', '');
					}
					if ($d["codigo_documento"] == "07") {
						$total_notas = $total_notas + number_format($d["importe_total"], 2, '.', '');
					}


					$menos = $d["codigo_documento"] == "07" ? "-" : "";
					$estado = $d["estado"] == null ? "" : trim($d["estado"]);
					$notas = $d["notas"] == null ? "" : trim($d["notas"]);

					if ($estado == "1" && $notas == "") {
					} else {

						$rf = strlen(trim($d["referencia"])) == 6 ? "OT-" . $d["referencia"] : $d["referencia"];
						$string = $estado == "0" || $estado == "1" && strlen($notas) > 0 ? "Aceptada" : "";

						if ($visualizacion == "detallado") {

							$items = $obj->itemsComprobante($serie_completa);

							if ($items) {
								foreach ($items as $item) {

									$unidad = $item["unidad_medida"] == "ZZ" ? "SERVICIO" : "UND";

									$salida .= '<tr>
									<td>' . date("d/m/Y", strtotime($d["fecha_emision"])) . '</td>
									<td align="center">' . $d["documento"] . '</td>
									<td>' . $d["serie_completa"] . '</td>
									<td align="center">' . $d["documento_cliente"] . '</td>
									<td align="justify">' . utf8_decode($d["razon_social_cliente"]) . '</td>
									<td>' . $rf . '</td>
									<td align="left">' . utf8_decode($item["descripcion"]) . '</td>
									<td align="center">' . $unidad . '</td>
									<td align="center">' . floatval($item["cantidad"]) . '</td>
									<td class="xl64" align="right">' . number_format($item["precio"], 2) . '</td>
									<td class="xl64" align="right">' . number_format(floatval($item["cantidad"]) *  number_format($item["precio"], 2, '.', ''), 2) . '</td>
									</tr>';
								}
							} else {
								$salida .= '<tr>
								<td>' . date("d/m/Y", strtotime($d["fecha_emision"])) . '</td>
								<td align="center">' . $d["documento"] . '</td>
								<td>' . $d["serie_completa"] . '</td>
								<td align="center">' . $d["documento_cliente"] . '</td>
								<td align="justify">' . utf8_decode($d["razon_social_cliente"]) . '</td>
								<td>' . $rf . '</td>
								<td align="left"></td>
								<td align="center"></td>
								<td align="center"></td>
								<td align="right"></td>
								<td class="xl64" align="right">' . $menos . number_format($d["importe_total"], 2) . '</td>
								</tr>';
							}
						} else {

							$salida .= '<tr>
								<td>' . date("d/m/Y", strtotime($d["fecha_emision"])) . '</td>
								<td align="center">' . $d["documento"] . '</td>
								<td>' . $d["serie_completa"] . '</td>
								<td align="center">' . $d["documento_cliente"] . '</td>
								<td align="justify">' . utf8_decode($d["razon_social_cliente"]) . '</td>
								<td>' . $rf . '</td>
								<td class="xl64" align="right">' . $menos . number_format($d["importe_total"], 2) . '</td>
							</tr>';
						}
					}
				}
			}

			$total_general = ($total_ticket + $total_boletas) - $total_notas;
		}
	}

	$salida .= '</table>';

	header("Content-type: application/vnd.ms-excel");
	header("Content-Disposition: attachment; filename=" . $filename . ".xls");
	header("Pragma: no-cache");
	header("Expires: 0");

	echo $salida;
}

?>