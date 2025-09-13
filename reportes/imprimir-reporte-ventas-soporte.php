<?php

session_start();
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
date_default_timezone_set("America/Lima");
require('../fpdf/fpdf.php');
include('../supportnext2021/conexion.php');
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");


if (isset($_SESSION['usuario_next21'])) {

	if (time() - $_SESSION['next_time'] > $tiempo_session) {
		session_unset();
		session_destroy();
		header("Location:../next/index.php");
		die();
	} else {
		$_SESSION['next_time'] = time();
	}
} else {
	session_unset();
	session_destroy();
	header("Location:../next/index.php");
	die();
}


function hex2dec($couleur = "#000000")
{
	$R = substr($couleur, 1, 2);
	$rouge = hexdec($R);
	$V = substr($couleur, 3, 2);
	$vert = hexdec($V);
	$B = substr($couleur, 5, 2);
	$bleu = hexdec($B);
	$tbl_couleur = array();
	$tbl_couleur['R'] = $rouge;
	$tbl_couleur['G'] = $vert;
	$tbl_couleur['B'] = $bleu;
	return $tbl_couleur;
}

//conversion pixel -> millimeter in 72 dpi
function px2mm($px)
{
	return $px * 25.4 / 72;
}

function txtentities($html)
{
	$trans = get_html_translation_table(HTML_ENTITIES);
	$trans = array_flip($trans);
	return strtr($html, $trans);
}
////////////////////////////////////


class PDF extends FPDF
{
	// Cabecera de página
	function Header()
	{
		$this->SetDrawColor(15, 15, 15);
		$this->SetFillColor(15, 15, 15);
		$this->Rect(0, 0, 298, 20, 'DF');
		$this->Image('../img/logo.png', 10, 3, 40);
		$this->Image('../img/marca-agua.png', 218, 70, 80);
		$this->SetFont('Ubuntu', 'B', 8.5);
		$this->SetXY(0, 8);
		$this->SetTextColor(255);
		$this->Cell(0, 5, utf8_decode('www.next.net.pe'), 0, 1, 'C');
	}

	function Footer()
	{
		$this->SetTextColor(0);
		$this->SetFont('Ubuntu', '', 8.5);
		$this->Image('../img/reporte-footer.png', 0, $this->SetY(-24), 298, 25);
	}

	//variables of html parser
	protected $B;
	protected $I;
	protected $U;
	protected $HREF;
	protected $fontList;
	protected $issetfont;
	protected $issetcolor;

	function __construct($orientation = 'L', $unit = 'mm', $format = 'A4')
	{
		//Call parent constructor
		parent::__construct($orientation, $unit, $format);

		//Initialization
		$this->B = 0;
		$this->I = 0;
		$this->U = 0;
		$this->HREF = '';

		$this->tableborder = 0;
		$this->tdbegin = false;
		$this->tdwidth = 0;
		$this->tdheight = 0;
		$this->tdalign = "L";
		$this->tdbgcolor = false;

		$this->oldx = 0;
		$this->oldy = 0;

		$this->fontlist = array("arial", "times", "courier", "helvetica", "symbol");
		$this->issetfont = false;
		$this->issetcolor = false;
	}
}


$datos = array();
$datos_nota = array();
$datos_doc = array();
$datos_ingresos = array();

$total_general = 0.00;
$total_ticket = 0.00;
$total_boletas = 0.00;
$total_notas = 0.00;
$array_meses = ["ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO", "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"];
$mes_cadena = "";

$headerST = array('OT', 'FECHA INGRESO', 'CLIENTE', 'TIPO SERVICIO', 'FALLA / SERVICIO', 'STATUS', 'FECHA SALIDA', 'USUARIO SALIDA', 'COSTO SERVICIO');
$wcst = array(15, 24, 60, 30, 40, 20, 30, 30, 25);
$headerSTD = array('OT', 'FECHA INGRESO', 'CLIENTE', 'DETALLE', 'UN. MED', 'CANT.', 'PRECIO', 'IMPORTE');
$wcstdet = array(20, 30, 80, 60, 20, 15, 25, 25);

$headerDE = array('FECHA', 'TIPO DOC.', 'SERIE', 'DNI/RUC', 'CLIENTE', 'REFERENCIA', 'TOTAL');
$wcde = array(20, 40, 30, 30, 110, 20, 25);
$headerDED = array('FECHA', 'TIPO DOC.', 'SERIE', 'DNI/RUC', 'CLIENTE', 'REFERENCIA', 'DETALLE', 'UN. MED', 'CANT.', 'PRECIO', 'IMPORTE');
$wcdedet = array(20, 30, 20, 20, 65, 20, 50, 15, 10, 15, 15);

// $header_detalle = array('CANT.', 'DESCRIPCION DEL PRODUCTO/SERVICIO', 'PRECIO', 'IMPORTE');
// $wc = array(20, 150, 20, 50);

if (isset($_POST['tipo_doc'])) {

	$tipo_doc = ($_POST['tipo_doc']);
	$tipo = isset($_POST['tipo']) ? ($_POST['tipo']) : "";
	$visualizacion = ($_POST['opcion']);
	$obj = new privilegios();


	if ($tipo_doc == "SOPORTE") {
		if ($visualizacion == "detallado") {
			$header = $headerSTD;
			$wcs =  $wcstdet;
		} else {
			$header = $headerST;
			$wcs =  $wcst;
		}
	} else {
		if ($visualizacion == "detallado") {
			$header = $headerDED;
			$wcs =  $wcdedet;
		} else {
			$header = $headerDE;
			$wcs =  $wcde;
		}
	}

	if ($tipo_doc == "SOPORTE") {

		$alias = $visualizacion == "detallado" ? ", INGRESO.FECHA AS FECHA_INGRESO "  : "";
		$consulta = "SELECT * $alias FROM INGRESO WHERE ESTADO NOT IN ('ANULADO') AND COSTO_SERVICIO > 0 AND STATUS = 'ENTREGADO'";

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$consulta .= " AND date(F_ULT_PROGRESO) BETWEEN '$fecha' AND '$fecha1'";
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];

			$consulta .= " AND TO_CHAR(F_ULT_PROGRESO,'YYYY') = '$year' AND TO_CHAR(F_ULT_PROGRESO,'MM') = '$mes'";
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));
			$consulta .= " AND date(F_ULT_PROGRESO) = '$fecha'";
		}

		$consulta .= "ORDER BY OTM ASC";
	} else if ($tipo_doc == "TV") {

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

			$consulta_rango_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) BETWEEN '$fecha' AND '$fecha1' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_rango_tv;
		} else if ($tipo == "MES") {

			$mes = ($_POST['mes']);
			$year = ($_POST['year']);
			$mes_cadena = $array_meses[intval($mes) - 1];

			$consulta_mensual_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND IMPORTE_TOTAL > 0 AND CODIGO_DOCUMENTO = 'TV' AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_mensual_tv;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$consulta_diario_tv = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1') ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_diario_tv;
		}
	} else if ($tipo_doc == "BF") {

		if ($tipo == "RANGO") {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$fecha1 = ($_POST['fecha1']);
			$fecha1 = date("Y-m-d", strtotime($fecha1));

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

			$consulta_mensual_bf = "SELECT * FROM DOCUMENTACION_SOPORTE 
			WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '01' 
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes'AND CODIGO_DOCUMENTO = '03'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes'AND CODIGO_DOCUMENTO = '07'ORDER BY FECHA_EMISION ASC ";

			$consulta = $consulta_mensual_bf;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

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

			$consulta_mensual = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND IMPORTE_TOTAL > 0 AND CODIGO_DOCUMENTO = 'TV' AND ESTADO NOT IN('1')
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '01'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '03'
			OR TO_CHAR(FECHA_EMISION,'YYYY') = '$year' AND TO_CHAR(FECHA_EMISION,'MM') = '$mes' AND CODIGO_DOCUMENTO = '07'
			ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_mensual;
		} else {

			$fecha = ($_POST['fecha']);
			$fecha = date("Y-m-d", strtotime($fecha));

			$consulta_diario = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = 'TV' AND IMPORTE_TOTAL > 0 AND ESTADO NOT IN('1')
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '01'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '07'
				OR date(FECHA_EMISION) = '$fecha' AND CODIGO_DOCUMENTO = '03'
				ORDER BY FECHA_EMISION ASC";
			$consulta = $consulta_diario;
		}
	}

	$ejecutar = pg_query($conexion, $consulta);

}


// Creación del objeto de la clase heredada
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddFont('Ubuntu', '', 'Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu', 'B', 'Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu', 'I', 'Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu', 'BI', 'Ubuntu-BoldItalic.php'); //BoldItalic

// $pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetMargins(10, 0, 10);

$pdf->SetDrawColor(94, 94, 94);
$pdf->SetFillColor(200, 200, 200);
$pdf->SetLineWidth(.1);

$pos_otm = 13;
$pos_informe = 35;
$pos_espacio = 10;
$margin = 5;

$pdf->SetTextColor(255);
$pdf->SetXY(90, 7);
$pdf->SetFont('Ubuntu', 'B', 14);
$pdf->Cell(200, 5, utf8_decode('FECHA DE REPORTE'), 0, 1, 'R', false);

$pdf->SetFont('Ubuntu', 'B', 11);
$pdf->SetXY(90, 13);

if ($tipo == "RANGO") {

	$fecha = date("d/m/Y", strtotime($fecha));
	$fecha1 = date("d/m/Y", strtotime($fecha1));
	$pdf->MultiCell(200, 5, utf8_decode($fecha . " - " . $fecha1), 0, 'R');
} else if ($tipo == "MES") {

	$pdf->MultiCell(200, 5, utf8_decode($mes_cadena . " - " . $year), 0, 'R');
} else {

	$fecha = date("d/m/Y", strtotime($fecha));
	$pdf->MultiCell(200, 5, utf8_decode($fecha), 0, 'R');
}

$pdf->SetTextColor(0);
$pdf->SetFont('Ubuntu', 'B', 14);
$pdf->SetXY(0, 25);

$title = $tipo_doc == "SOPORTE" ? "INGRESOS GENERADOS SOPORTE TECNICO" : "DOCUMENTOS ELECTRÓNICOS EMITIDOS";
$pdf->Cell(297, 5, utf8_decode($title), 0, 1, 'C');

$pdf->SetFont('Ubuntu', '', 12);
$pdf->SetXY(10, $pdf->GetY() + 5);

$pdf->SetFillColor(190, 190, 190);
$pdf->SetDrawColor(150, 150, 150);
$pdf->SetFont('Ubuntu', '', 7);

$pdf->SetFont('Ubuntu', 'B', 8);

for ($i = 0; $i < count($header); $i++) {

	$pdf->Cell($wcs[$i], 8, $header[$i], 0, 0, 'C', 1);
	$pdf->Rect(10, $pdf->GetY(), array_sum($wcs), 8, 'D');
}
$pdf->SetFont('Ubuntu', '', 7);


$pdf->Ln();

// if (count($datos_ingresos) > 0) {
if (pg_num_rows($ejecutar) > 0) {

	// $cant = count($wcs) - 1;
	$i = 0;

	foreach (pg_fetch_all($ejecutar) as $d) {

		$pintar = ($i % 2) == 0 ? 0 : 1;

		$posX = 10;
		$posY = $pdf->GetY();

		if ($posY >= 180) {

			$pdf->AddPage();
			$pdf->SetY(35);
			$posY = $pdf->GetY();
		}


		if ($tipo_doc == "SOPORTE") {

			$cliente = "";

			if ($d["dni_ruc"] !== null) {
				$cliente = $obj->cliente($d["dni_ruc"])->nombre_razon_social;
			}

			$fecha_salida = "";
			$usuario_salida = "";
			$detalle = $obj->detalle_ingreso($d["otm"]);
			$repuestos = $obj->repuestos($d["otm"]);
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

				$i++;

				$w = strlen(utf8_decode($cliente));
				$cliente = $w > $wcs[2] - 25 ? substr(trim($cliente), 0, ($wcs[2] - 25)) . "***" : trim($cliente);

				$pdf->SetXY($posX, $posY);
				$pdf->MultiCell($wcs[0], 8, $d["otm"], 0, 'C', $pintar);

				$posX = $posX + $wcs[0];
				$pdf->SetXY($posX, $posY);
				$pdf->MultiCell($wcs[1], 8, date("d/m/Y", strtotime($fecha)), 0, 'C', $pintar);

				$posX = $posX + $wcs[1];
				$pdf->SetXY($posX, $posY);
				$pdf->MultiCell($wcs[2], 8, utf8_decode(str_replace('"', "", $cliente)), 0, 'J', $pintar);

				$posIniY = $posY;
				if ($visualizacion == "detallado") {

					if ($repuestos) {

						$pdf->setY($posIniY);

						foreach ($repuestos as $rpt) {
							$posX = 10;
							$posY = $pdf->GetY();
							$unidad = $rpt["unidad_medida"] == "ZZ" ? "SERVICIO" : "UND";

							if ($posY >= 180) {

								$pdf->AddPage();
								$pdf->SetY(35);
								$posY = $pdf->GetY();
							}

							$posX = $posX + $wcs[0] + $wcs[1] + $wcs[2];
							$pdf->SetXY($posX, $posY);

							$w = strlen(utf8_decode(trim($rpt["descripcion"])));
							$substrDesc = $w > $wcs[3] - 25 ? substr(trim($rpt["descripcion"]), 0, ($wcs[3] - 25)) . "***" : trim($rpt["descripcion"]);

							$pdf->MultiCell($wcs[3], 8, utf8_decode($substrDesc), 0, 'L', $pintar);

							$posX = $posX + $wcs[3];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[4], 8, $unidad, 0, 'C', $pintar);

							$posX = $posX + $wcs[4];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[5], 8, floatval($rpt["cantidad"]), 0, 'C', $pintar);

							$posX = $posX + $wcs[5];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[6], 8, number_format($rpt["precio"], 2), 0, 'C', $pintar);

							$posX = $posX + $wcs[6];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[7], 8, number_format(number_format($rpt["precio"], 2, ".", "") * floatval($rpt["cantidad"]), 2), 0, 'R', $pintar);
						}
					} else {

						$posX = $posX + $wcs[2];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[3], 8, "", 0, 'R', $pintar);

						$posX = $posX + $wcs[3];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[4], 8, "", 0, 'R', $pintar);

						$posX = $posX + $wcs[4];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[5], 8, "", 0, 'R', $pintar);

						$posX = $posX + $wcs[5];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[6], 8, "", 0, 'R', $pintar);

						$posX = $posX + $wcs[6];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[7], 8, number_format($d["costo_servicio"], 2), 0, 'R', $pintar);
					}
				} else {

					$w = strlen(utf8_decode(trim($d["falla"])));
					$falla = $w > $wcs[4] - 20 ? substr(trim($d["falla"]), 0, ($wcs[4] - 20)) . "***" : trim($d["falla"]);

					$posX = $posX + $wcs[2];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[3], 8, utf8_decode($d["servicio"]), 0, 'C', $pintar);

					$posX = $posX + $wcs[3];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[4], 8, utf8_decode($falla), 0, 'J', $pintar);

					$posX = $posX + $wcs[4];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[5], 8, utf8_decode($d["status"]), 0, 'C', $pintar);

					$posX = $posX + $wcs[5];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[6], 8, $fecha_salida, 0, 'C', $pintar);

					$posX = $posX + $wcs[6];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[7], 8, $usuario_salida, 0, 'C', $pintar);

					$posX = $posX + $wcs[7];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[8], 8, number_format($d["costo_servicio"], 2), 0, 'R', $pintar);
				}

				$total_general = $total_general + number_format($d["costo_servicio"], 2, '.', '');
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
					$total_boletas = $total_boletas + number_format($d["importe_total"], 2, '.', '');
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

					$items = $obj->itemsComprobante($serie_completa);

					$cd = $d["codigo_documento"];
					$ot = strlen(trim($d["referencia"])) == 6 ? "OT-" : "";
					$documento = $d["documento"];

					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[0], 8, date("d/m/Y", strtotime($d["fecha_emision"])), 0, 'C', $pintar);

					$posX = $posX + $wcs[0];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[1], 8, $documento, 0, 'C', $pintar);

					$posX = $posX + $wcs[1];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[2], 8, $d["serie_completa"], 0, 'C', $pintar);

					$posX = $posX + $wcs[2];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[3], 8, $d["documento_cliente"], 0, 'C', $pintar);

					$w = strlen(utf8_decode(trim($d["razon_social_cliente"])));
					$cliente = $w > $wcs[4] - 25 ? substr(trim($d["razon_social_cliente"]), 0, ($wcs[4] - 25)) . "***" : trim($d["razon_social_cliente"]);

					$posX = $posX + $wcs[3];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[4], 8, $cliente, 0, 'L', $pintar);

					$posX = $posX + $wcs[4];
					$pdf->SetXY($posX, $posY);
					$pdf->MultiCell($wcs[5], 8, $ot . $d["referencia"], 0, 'C', $pintar);

					$posIniY = $posY;
					if ($visualizacion == "detallado") {

						if ($items) {

							$pdf->setY($posIniY);

							foreach ($items as $item) {
								$posX = 10;
								$posY = $pdf->GetY();

								if ($posY >= 180) {

									$pdf->AddPage();
									$pdf->SetY(35);
									$posY = $pdf->GetY();
								}

								$posX = $posX + $wcs[0] + $wcs[1] + $wcs[2] + $wcs[3] + $wcs[4] + $wcs[5];
								$pdf->SetXY($posX, $posY);

								$w = strlen(utf8_decode(trim($item["descripcion"])));
								$substrDesc = $w > $wcs[6] - 25 ? substr(trim($item["descripcion"]), 0, ($wcs[6] - 25)) . "***" : trim($item["descripcion"]);

								$pdf->MultiCell($wcs[6], 8, utf8_decode($substrDesc), 0, 'L', $pintar);

								$posX = $posX + $wcs[6];
								$pdf->SetXY($posX, $posY);

								$unidad = $item["unidad_medida"] == "ZZ" ? "SERVICIO" : "UND";
								$pdf->MultiCell($wcs[7], 8, $unidad, 0, 'C', $pintar);

								$posX = $posX + $wcs[7];
								$pdf->SetXY($posX, $posY);
								$pdf->MultiCell($wcs[8], 8, floatval($item["cantidad"]), 0, 'C', $pintar);

								$posX = $posX + $wcs[8];
								$pdf->SetXY($posX, $posY);
								$pdf->MultiCell($wcs[9], 8, number_format($item["precio"], 2), 0, 'C', $pintar);

								$posX = $posX + $wcs[9];
								$pdf->SetXY($posX, $posY);
								$pdf->MultiCell($wcs[10], 8, number_format($item["importe_item"], 2), 0, 'R', $pintar);
							}
						} else {

							$posX = $posX + $wcs[2];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[3], 8, "", 0, 'R', $pintar);

							$posX = $posX + $wcs[3];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[4], 8, "", 0, 'R', $pintar);

							$posX = $posX + $wcs[4];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[5], 8, "", 0, 'R', $pintar);

							$posX = $posX + $wcs[5];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[6], 8, "", 0, 'R', $pintar);

							$posX = $posX + $wcs[6];
							$pdf->SetXY($posX, $posY);
							$pdf->MultiCell($wcs[7], 8, number_format($d["costo_servicio"], 2), 0, 'R', $pintar);
						}

						
						$pdf->Line(10, $pdf->getY(), 290, $pdf->getY());

					} else {

						$posX = $posX + $wcs[5];
						$pdf->SetXY($posX, $posY);
						$pdf->MultiCell($wcs[6], 8, $menos .  number_format($d["importe_total"], 2, '.', ''), 0, 'R', $pintar);
					}

					$i++;
				}			
			}
		}
	}

	if ($tipo_doc == "SOPORTE") {
		$total_general = $total_general;
	} else if ($tipo_doc == "TV") {
		$total_general = $total_ticket;
	} else if ($tipo_doc == "BF") {
		$total_general = $total_boletas - $total_notas;
	} else {
		$total_general = $total_ticket + ($total_boletas - $total_notas);
	}

	$pdf->Ln();
	$posY = $pdf->GetY();

	if ($posY >= 180) {

		$pdf->AddPage();
		$pdf->SetY(35);
		$posY = $pdf->GetY();
	}

	// $pdf->SetXY(10 ,$posY);
	$pdf->SetFont('Ubuntu', 'B', 8);
	$pdf->MultiCell(array_sum($wcs) - (end($wcs) + $wcs[count($wcs) -1]), 8, "TOTAL", 1, 'L', 1);

	$pdf->SetXY(10 + array_sum($wcs) - (end($wcs) + $wcs[count($wcs) -1]), $posY);
	$pdf->MultiCell($wcs[count($wcs) -1] + end($wcs), 8, "S/.    " . number_format($total_general, 2), 1, 'R', 0);
} else {
	$pdf->SetFont('Ubuntu', '', 8);
	$pdf->MultiCell(190, 8, "NO HAY REGISTROS GENERADOS PARA SU BUSQUEDA   :'(", 0, 'L');
}

$pdf->Output();
