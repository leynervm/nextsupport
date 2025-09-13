<?php

session_start();
include('conexion.php');
require('../fpdf/fpdf.php');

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
		$this->Rect(0, 0, 210, 20, 'DF');
		$this->Image('../img/logo.png', 10, 3, 40);
		// $this->SetFont('Arial','B',9);
		// $this->Image('../img/fondo-banner.jpg',0,0,210);

	}

	//variables of html parser
	protected $B;
	protected $I;
	protected $U;
	protected $HREF;
	protected $fontList;
	protected $issetfont;
	protected $issetcolor;

	function TextWithDirection($x, $y, $txt, $direction = 'R')
	{
		if ($direction == 'R')
			$s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', 1, 0, 0, 1, $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		elseif ($direction == 'L')
			$s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', -1, 0, 0, -1, $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		elseif ($direction == 'U')
			$s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', 0, 1, -1, 0, $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		elseif ($direction == 'D')
			$s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', 0, -1, 1, 0, $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		else
			$s = sprintf('BT %.2F %.2F Td (%s) Tj ET', $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		if ($this->ColorFlag)
			$s = 'q ' . $this->TextColor . ' ' . $s . ' Q';
		$this->_out($s);
	}

	function TextWithRotation($x, $y, $txt, $txt_angle, $font_angle = 0)
	{
		$font_angle += 90 + $txt_angle;
		$txt_angle *= M_PI / 180;
		$font_angle *= M_PI / 180;

		$txt_dx = cos($txt_angle);
		$txt_dy = sin($txt_angle);
		$font_dx = cos($font_angle);
		$font_dy = sin($font_angle);

		$s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', $txt_dx, $txt_dy, $font_dx, $font_dy, $x * $this->k, ($this->h - $y) * $this->k, $this->_escape($txt));
		if ($this->ColorFlag)
			$s = 'q ' . $this->TextColor . ' ' . $s . ' Q';
		$this->_out($s);
	}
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

// $pdf->AddFont('Ubuntu','','corbel.php'); //Regular
// $pdf->AddFont('Ubuntu','B','corbelb.php'); //Bold
// $pdf->AddFont('Ubuntu','I','corbeli.php'); //Italic
// $pdf->AddFont('Ubuntu','BI','corbelz.php'); //BoldItalic


$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 0);
$pdf->SetMargins(0, 0, 0);

setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');


$hoja = 148;
$pos_ma_x = 30;
$pos_ma_y = 0;
$pos_titulo = 7;
$pos_otm = 13;
$pos_fing = 133;
$pos_serv = 22;
$pos_cliente = 28;
$pos_correo = 33;
$pos_direccion = 38;
$pos_equipo = 53;
$pos_rect_diag = 62;
$pos_tit_desc = 66;
$pos_diag = 63;
$pos_rect_sol = 84;
$w_rect_diag = 18;
$w_rect_sol = 18;
$pos_tit_soluc = 88;
$pos_soluc = 85;
$pos_st_eq = 103;
$pos_salida = 13;
$pos_conf = 104;
$pos_footer = 104;
$pos_lineas = 123;

$dia = '';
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
$hour = '';
$footer = '*** IMPORTANTE: LA EMPRESA SE HACE RESPONSABLE POR LA TENENCIA DE SU EQUIPO SOLO POR 45 DIAS A PARTIR DE LA FECHA DE INGRESO ***';
$riesgos = '*** CONDICIONES DEL SERVICIO BRINDADO, VISITA NUESTRA PAGINA WEB ***';


if (isset($_GET['otm'])) {

	$otm = $_GET['otm'];

	$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, CORREO, CONTACTO, EQUIPO.EQUIPO,MARCA.MARCA,MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CELULAR, date(INGRESO.FECHA)AS FECHA_INGRESO, to_char(INGRESO.FECHA, 'HH12:MI:SS') AS HORA FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM='$otm' AND ESTADO NOT IN ('ANULADO')";
	$ejecutar = pg_query($conexion, $consulta);

	while ($datos = pg_fetch_array($ejecutar)) {
		$f_ing = $datos[17];
		$hour = $datos[18];

		$document = $datos[2] == null ? "" : trim($datos[2]);

		$otm = $datos[0];
		$cliente = $datos[1];
		$ruc_dni = $document;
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
	}

	$fecha = date("d/m/Y", strtotime($f_ing)) . " - " . $hour;
	$titulo_contacto = strlen($ruc_dni) == 8 ? "" : "Contacto         :";

	$pdf->Image('../img/reporte-footer.png', 0, 123, 210);
	$pdf->Image('../img/marca-agua.png', 130, $pos_ma_x, 80);
	$pdf->SetDrawColor(94, 94, 94);
	$pdf->SetFillColor(94, 94, 94);
	$pdf->SetLineWidth(.1);

	$pdf->Rect(10, 26, 190, 19, 'D');
	$pdf->Rect(10, 49, 190, 57, 'D');

	$pdf->SetTextColor(255);
	$pdf->SetFont('Ubuntu', 'B', 8.5);
	$pdf->SetXY(0, $pos_otm);
	$pdf->Cell(210, 5, mb_convert_encoding('www.next.net.pe', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C', false);

	$pdf->SetXY(0, $pos_titulo);
	$pdf->SetFont('Ubuntu', 'B', 14);
	$pdf->Cell(200, 5, mb_convert_encoding('ORDEN DE TRABAJO', 'ISO-8859-1', 'UTF-8'), 0, 1, 'R', false);


	$pdf->SetFont('Ubuntu', 'B', 14);
	$pdf->SetXY(0, $pos_otm);
	$pdf->MultiCell(200, 5, mb_convert_encoding($otm, 'ISO-8859-1', 'UTF-8'), 0, 'R', 0, 1, '', '', false);

	$pdf->SetTextColor(0);
	$pdf->SetFont('Coolvetica', '', 9);
	$pdf->SetXY(160, $pos_serv);
	$pdf->Cell(15, 5, mb_convert_encoding('Servicio :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');
	$pdf->SetFont('Ubuntu', 'I', 8);
	$pdf->Cell(25, 5, mb_convert_encoding($servicio, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');

	$pdf->SetXY(170, $pos_fing);
	$pdf->SetFont('Ubuntu', 'I', 8);
	$pdf->Cell(30, 5, mb_convert_encoding($fecha, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');

	$pdf->SetFont('Coolvetica', '', 9);
	$pdf->SetXY(10, $pos_cliente);
	$pdf->Cell(20, 5, mb_convert_encoding('Cliente       :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
	$pdf->SetXY(115, $pos_cliente);
	$pdf->Cell(20, 5, mb_convert_encoding('Documento      :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
	$pdf->SetXY(10, $pos_correo);
	$pdf->Cell(20, 5, mb_convert_encoding('Correo        :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
	$pdf->SetXY(115, $pos_correo);
	$pdf->Cell(20, 5, mb_convert_encoding('Teléf / Cel         :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
	$pdf->SetXY(10, $pos_direccion);
	$pdf->Cell(20, 5, mb_convert_encoding('Dirección    :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);
	$pdf->SetXY(115, $pos_direccion);
	$pdf->Cell(20, 5, mb_convert_encoding($titulo_contacto, 'ISO-8859-1', 'UTF-8'), 0, 0, 'R', false);

	$pdf->SetFont('Ubuntu', 'I', 8);
	$pdf->SetXY(30, $pos_cliente + 1);
	$pdf->MultiCell(80, 3, mb_convert_encoding(trim($cliente), 'ISO-8859-1', 'UTF-8'), 0, 'L', false);
	$pdf->SetXY(135, $pos_cliente);

	$str_dni = substr($ruc_dni, 0, -3);
	$pdf->Cell(75, 5, mb_convert_encoding(trim($str_dni . "***"), 'ISO-8859-1', 'UTF-8'), 0, 0, 'L', false);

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
	$pdf->Cell(20, 5, mb_convert_encoding('Equipo        :', 'ISO-8859-1', 'UTF-8'), 0, 0, 'R');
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


	$pdf->SetXY(10, $pos_tit_desc);
	$pdf->SetFont('coolvetica', '', 9);
	$pdf->MultiCell(20, 4, mb_convert_encoding('Descripción  del Equipo   :', 'ISO-8859-1', 'UTF-8'), 0, 'R', 0, 1, '', '', false);

	$pdf->SetXY(31, $pos_diag);
	$pdf->SetFont('Ubuntu', 'I', 7);
	$widthDesc = $pdf->GetStringWidth($descripcion);
	$descripcion = ceil($widthDesc) > 800 ? substr($descripcion, 0, 600) . " [...]" : $descripcion;
	$pdf->MultiCell(168, 3.5, mb_convert_encoding($descripcion, 'ISO-8859-1', 'UTF-8'), 0, 'L', 0, 2, '', '', false);

	$pdf->SetXY(10, $pos_tit_soluc);
	$pdf->SetFont('coolvetica', '', 9);
	$pdf->MultiCell(20, 3.5, mb_convert_encoding('Falla            :', 'ISO-8859-1', 'UTF-8'), 0, 'R', 0, 1, '', '', false);

	$pdf->SetXY(31, $pos_soluc);
	$pdf->SetFont('Ubuntu', 'I', 7);
	$widthFalla = $pdf->GetStringWidth($falla);
	$falla = ceil($widthFalla) > 800 ? substr($falla, 0, 582) . " [...]" : $falla;
	$pdf->MultiCell(168, 3.5, mb_convert_encoding('CLIENTE REPORTA: ' . $falla, 'ISO-8859-1', 'UTF-8'), 0, 'J', 0, 1, '', '', false);

	$pdf->SetFillColor(255);
	$pdf->SetFont('Ubuntu', '', 6);
	$pdf->SetXY(30, $pos_footer);
	$pdf->MultiCell(150, 4, mb_convert_encoding($footer, 'ISO-8859-1', 'UTF-8'), 0, 'C', true);
	$pdf->SetX(30);
	$pdf->MultiCell(150, 4, mb_convert_encoding($riesgos, 'ISO-8859-1', 'UTF-8'), 0, 'C', true);

	$pdf->SetFont('Ubuntu', 'B', 8);
	$pdf->SetLineWidth(.1);
	$pdf->Line(30, $pos_lineas, 90, $pos_lineas);
	$pdf->Line(130, $pos_lineas, 190, $pos_lineas);
	$pdf->SetXY(30, $pos_lineas);
	$pdf->Cell(60, 5, mb_convert_encoding('FIRMA TECNICO RESPONSABLE', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
	$pdf->SetXY(145, $pos_lineas);
	$pdf->Cell(30, 5, mb_convert_encoding('FIRMA CLIENTE', 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');

	$pdf->SetFont('Ubuntu', 'I', 7);
	$pdf->SetXY(100, $pos_lineas + 23.5);

	$pdf->TextWithRotation(204, 110, mb_convert_encoding('Consulta el trámite de tu equipo en : https://next.net.pe/buscar', 'ISO-8859-1', 'UTF-8'), 90, 0);

	$pdf->SetTitle("Next Technologies - Imprimir Orden de Trabajo", true);
	$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
	$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);
	$pdf->Output();
}
