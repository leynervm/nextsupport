<?php

session_start();
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
date_default_timezone_set("America/Lima");
require('../fpdf/fpdf.php');
include('conexion.php');
include('class-conexion.php');
include('class-privilegio-usuario.php');
$obj = new privilegios();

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





class PDF extends FPDF
{
	// Cabecera de página
	function Header()
	{

		$this->Rect(0, 0, 210, 20, 'DF');
		$this->Image('../img/logo.png', 10, 3, 40);
	}

	//variables of html parser
	protected $B;
	protected $I;
	protected $U;
	protected $HREF;
	protected $fontList;
	protected $issetfont;
	protected $issetcolor;
}

// Creación del objeto de la clase heredada
$pdf = new PDF();
$pdf->AddFont('Consola', '', 'consola.php'); //Regular
$pdf->AddFont('Consola', 'B', 'consolab.php'); //Bold
$pdf->AddFont('Consola', 'I', 'consolai.php'); //Italic
$pdf->AddFont('Coolvetica', '', 'coolvetica_rg.php'); //Regular

$pdf->AddFont('Corbel', '', 'corbel.php'); //Regular
$pdf->AddFont('Corbel', 'B', 'corbelb.php'); //Bold
$pdf->AddFont('Corbel', 'I', 'corbeli.php'); //Italic
$pdf->AddFont('Corbel', 'BI', 'corbelz.php'); //BoldItalic

$pdf->AddFont('Ubuntu', '', 'Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu', 'B', 'Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu', 'I', 'Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu', 'BI', 'Ubuntu-BoldItalic.php'); //BoldItalic

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 0);
$pdf->SetMargins(0, 0, 0);

$otm = '';
$ruc_dni = '';
$cliente = '';
$fecha = '';
$telefono = '';
$direccion = '';
$correo = '';
$contacto = '';
$equipo = '';
$marca = '';
$modelo = '';
$serie = '';
$descripcion = '';
$falla = '';
$servicio = '';
$celular = '';
$footer = '"SE DA LA CONFORMIDAD DE LO ENTREGADO POR PARTE DEL CLIENTE"';
$entregado = "";

if (isset($_GET['otm'])) {

	$otm = $_GET['otm'];

	$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC,TELEFONO,DIRECCION,FECHA,CORREO,CONTACTO,EQUIPO.EQUIPO,MARCA.MARCA,MODELO,SERIE,DESCRIPCION,FALLA,ESTADO,SERVICIO,CELULAR,date(INGRESO.FECHA)AS FECHA_INGRESO,to_char(INGRESO.FECHA, 'HH12:MI:SS') AS HORA  FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM='$otm' AND ESTADO NOT IN ('ANULADO')";
	$ejecutar = pg_query($conexion, $consulta);

	while ($datos = pg_fetch_array($ejecutar)) {
		$f_ing = $datos[17];
		$hour = $datos[18];

		$otm = $datos[0];
		$ruc_dni = $datos[2];
		$cliente = $datos[1];
		$fecha = date("d/m/Y", strtotime($f_ing));
		$telefono = $datos[3];
		$direccion = $datos[4];
		$correo = $datos[6];
		$contacto = $datos[7];
		$equipo = $datos[8];
		$marca = $datos[9];
		$modelo = $datos[10];
		$serie = $datos[11];
		$descripcion = $datos[12];
		$falla = $datos[13];
		$servicio = $datos[15];
		$celular = $datos[16];

		if ($datos["otm"] !== null) {

			$detalle_ingreso = $obj->detalle_ingreso($datos["otm"]);

			if (count($detalle_ingreso) > 0) {
				foreach ($detalle_ingreso as $d) {

					$status = $obj->status($d["id_status"])->status;
					if ($status == "ENTREGADO") {
						$entregado =  $d["descripcion"];
					}
				}
			}
		}
	}

	$titulo_contacto = strlen($ruc_dni) == 8 ? "" : "Contacto         :";

	$consulta_informe = "SELECT *,date(FECHA)AS FECHA_SALIDA,to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INFORME WHERE OTM = '$otm'";
	$execute = pg_query($conexion, $consulta_informe);

	$consulta_entregado = "SELECT STATUS, DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON INGRESO.OTM=DETALLE_INGRESO.OTM WHERE OTM = '$otm' ORDER BY F DESC";

	$diagnostico = "";
	$solucion = "";
	$status_equipo = "";
	$fecha_salida = "";
	$hora_salida = "";

	if (!$execute) {
		$diagnostico = "Error...";
		$solucion = "Error...";
		$status_equipo = "Error...";
		$fecha_salida = "Error...";
	} else {

		if (pg_num_rows($execute) > 0) {
			while ($datos = pg_fetch_array($execute)) {
				$diagnostico = $datos["diagnostico"];
				$solucion = $datos["solucion"];
				$status_equipo = $datos["status_equipo"];
				$f = $datos["fecha_salida"];
				$hora_salida = $datos["hora"];
			}

			$solucion = trim($solucion) == '' ? '...' : $solucion;
			$diagnostico = trim($diagnostico) == '' ? '...' : $diagnostico;
			$fecha_salida = date("d/m/Y", strtotime($f)) . " - " . $hora_salida;
		} else {
			$diagnostico = "No hay datos...";
			$solucion = "No hay datos...";
			$status_equipo = "No hay datos...";
			$fecha_salida = "No hay datos...";
		}
	}
}

$hoja = 148;
$pos_ma_x = 30;
$pos_ma_y = 0;
$pos_titulo = 7;
$pos_otm = 13;
$pos_serv = 22;
$pos_cliente = 28;
$pos_correo = 33;
$pos_direccion = 38;
$pos_equipo = 53;
$pos_rect_diag = 62;
$pos_rect_sol = 84;
$w_rect_diag = 18;
$w_rect_sol = 18;
$pos_tit_diag = 61;
$pos_diag = 63;
$pos_tit_soluc = 90;
$pos_soluc = 85;
$pos_fecha = 133;
$pos_salida = 13;
$pos_conf = 100;
$pos_footer = 104;
$pos_lineas = 123;


$pdf->Image('../img/reporte-footer.png', 0, 123, 210);
$pdf->Image('../img/marca-agua.png', 130, $pos_ma_x, 80);
// $pdf->Image('../img/marca-agua.png',130,$pos_ma_x + $hoja,80);
$pdf->SetDrawColor(94, 94, 94);
$pdf->SetFillColor(94, 94, 94);
$pdf->SetLineWidth(.1);

$pdf->Rect(10, 26, 190, 19, 'D');
$pdf->Rect(10, 49, 190, 57, 'D');

$pdf->SetTextColor(255);
$pdf->SetFont('Ubuntu', 'B', 8.5);
$pdf->SetXY(0, $pos_otm);
$pdf->Cell(210, 5, mb_convert_encoding('www.next.net.pe', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', false);

$pdf->SetFont('Ubuntu', 'B', 14);
$pdf->SetXY(0, $pos_titulo);
$pdf->Cell(200, 5, mb_convert_encoding('CONSTANCIA DE ENTREGA', 'ISO-8859-1', 'UTF-8'), 0, 1, 'R', false);

$pdf->SetFont('Ubuntu', 'B', 14);
$pdf->SetXY(0, $pos_otm);
$pdf->MultiCell(200, 5, mb_convert_encoding($otm, 'ISO-8859-1', 'UTF-8'), 0, 'R', 0, 1, '', '', false);

$pdf->SetTextColor(0);
$pdf->SetFont('Coolvetica', '', 9);
$pdf->SetXY(160, $pos_serv);
$pdf->Cell(15, 5, mb_convert_encoding('Servicio :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');
$pdf->SetFont('Ubuntu', 'I', 8);
$pdf->Cell(25, 5, mb_convert_encoding($servicio, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');

$pdf->SetFont('Coolvetica', '', 9);
$pdf->SetXY(10, $pos_cliente);
$pdf->Cell(20, 5, mb_convert_encoding('Cliente         :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
$pdf->SetXY(115, $pos_cliente);
$pdf->Cell(20, 5, mb_convert_encoding('Documento      :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
$pdf->SetXY(10, $pos_correo);
$pdf->Cell(20, 5, mb_convert_encoding('Correo         :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
$pdf->SetXY(115, $pos_correo);
$pdf->Cell(20, 5, mb_convert_encoding('Teléf / Cel         :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
$pdf->SetXY(10, $pos_direccion);
$pdf->Cell(20, 5, mb_convert_encoding('Dirección     :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
$pdf->SetXY(115, $pos_direccion);
$pdf->Cell(20, 5, mb_convert_encoding($titulo_contacto, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);

$pdf->SetFont('Ubuntu', 'I', 8);
$pdf->SetXY(30, $pos_cliente + 1);
$pdf->MultiCell(80, 3, mb_convert_encoding(trim($cliente), 'ISO-8859-1', 'UTF-8'), 0, 'L', false);
$pdf->SetXY(135, $pos_cliente);
$pdf->Cell(75, 5, mb_convert_encoding(trim($ruc_dni), 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', false);
$pdf->SetXY(30, $pos_correo);

$pdf->Cell(70, 5, mb_convert_encoding(trim($correo), 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', false);
$pdf->SetXY(135, $pos_correo);

$pdf->Cell(75, 5, mb_convert_encoding(trim($celular), 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', false);
$pdf->SetXY(30, $pos_direccion + 1);
$pdf->MultiCell(70, 3, mb_convert_encoding(trim($direccion), 'ISO-8859-1', 'UTF-8'), 0, 'L', false);
$pdf->SetXY(135, $pos_direccion);
$pdf->Cell(80, 5, mb_convert_encoding(trim($contacto), 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', false);

$pdf->SetFont('Coolvetica', '', 9);
$pdf->SetXY(10, $pos_equipo);
$pdf->Cell(20, 5, mb_convert_encoding('Equipo         :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');
$pdf->SetXY(75, $pos_equipo);
$pdf->Cell(12, 5, mb_convert_encoding('Marca :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'L');
$pdf->SetXY(117, $pos_equipo);
$pdf->Cell(12, 5, mb_convert_encoding('Modelo :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'L');
$pdf->SetXY(160, $pos_equipo);
$pdf->Cell(10, 5, mb_convert_encoding('Serie :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');

$pdf->SetFont('Ubuntu', 'I', 8);
$pdf->SetXY(31, $pos_equipo);
$pdf->Cell(43, 5, mb_convert_encoding($equipo, 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->SetXY(86, $pos_equipo);
$pdf->Cell(30, 5, mb_convert_encoding($marca, 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->SetXY(130, $pos_equipo);
$pdf->Cell(30, 5, mb_convert_encoding($modelo, 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->SetXY(170, $pos_equipo);
$pdf->Cell(29, 5, mb_convert_encoding($serie, 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');

$pdf->Rect(31, $pos_rect_diag, 168, $w_rect_diag, 'D');
$pdf->Rect(31, $pos_rect_sol, 168, $w_rect_sol, 'D');

$pdf->SetXY(10, $pos_tit_diag);
$pdf->SetFont('coolvetica', '', 9);
$widthDiag = $pdf->GetStringWidth($diagnostico);
$diagnostico = ceil($widthDiag) > 800 ? substr($diagnostico, 0, 600) . " [...]" : $diagnostico;

$pdf->Cell(20, 20, mb_convert_encoding('Diagnóstico :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);

$pdf->SetXY(31, $pos_diag);
$pdf->SetFont('Ubuntu', 'I', 7);
$pdf->MultiCell(168, 3.5, mb_convert_encoding($diagnostico, 'ISO-8859-1', 'UTF-8'), 0, 'J', 0, 2, '', '', false);

$pdf->SetXY(10, $pos_tit_soluc);
$pdf->SetFont('coolvetica', '', 9);
$pdf->Cell(20, 5, mb_convert_encoding('Solución        :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);

$pdf->SetXY(31, $pos_soluc);
$pdf->SetFont('Ubuntu', 'I', 7);


$widthSolucion = $pdf->GetStringWidth($solucion);
$result = number_format(($widthSolucion / 168), 2, ".", "");
$caracteres = trim(strlen($solucion));

$solucion = ceil($widthSolucion) > 800 ? substr($solucion, 0, 600) . " [...]" : $solucion;
$pdf->MultiCell(168, 3.5, mb_convert_encoding($solucion, 'ISO-8859-1', 'UTF-8'), 0, 'J', 0, 1, '', '', false);


$pdf->SetXY(170, $pos_fecha);
$pdf->SetFont('Ubuntu', 'I', 8);
$pdf->Cell(30, 5, mb_convert_encoding($fecha_salida, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);

$pdf->SetFillColor(255);
$pdf->SetFont('Ubuntu', '', 6);
$pdf->SetXY(65, $pos_footer);
$pdf->MultiCell(80, 4, mb_convert_encoding($footer, 'ISO-8859-1', 'UTF-8'), 0, 'C', true);
$pdf->SetX(10);
$pdf->SetFont('Ubuntu', 'B', 12);
$pdf->MultiCell(190, 6, mb_convert_encoding($entregado, 'ISO-8859-1', 'UTF-8'), 1, 'C', true);

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->Line(30, $pos_lineas, 90, $pos_lineas);
$pdf->Line(130, $pos_lineas, 190, $pos_lineas);
$pdf->SetXY(30, $pos_lineas);
$pdf->Cell(60, 5, mb_convert_encoding('FIRMA TECNICO RESPONSABLE', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
$pdf->SetXY(145, $pos_lineas);
$pdf->Cell(30, 5, mb_convert_encoding('FIRMA CLIENTE', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');

$pdf->SetTitle("Next Technologies - Imprimir Constancia de Entrega", true);
$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);

$pdf->Output();
