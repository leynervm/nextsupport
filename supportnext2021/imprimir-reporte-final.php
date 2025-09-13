<?php

include('conexion.php');
require('../fpdf/fpdf.php');
date_default_timezone_set("America/Lima");
session_start();

if (isset($_SESSION['usuario_next21'])) {

	if (time() - $_SESSION['next_time'] > $tiempo_session) {
		session_unset();
        session_destroy();
		header("Location:../next/index.php");
		die(); 
    }
    else{
    	$_SESSION['next_time'] = time();
    }
}
// else{
// 	session_unset();
//     session_destroy();
// 	header("Location:../next/index.php");
// 	die();
// }


function hex2dec($couleur = "#000000"){
    $R = substr($couleur, 1, 2);
    $rouge = hexdec($R);
    $V = substr($couleur, 3, 2);
    $vert = hexdec($V);
    $B = substr($couleur, 5, 2);
    $bleu = hexdec($B);
    $tbl_couleur = array();
    $tbl_couleur['R']=$rouge;
    $tbl_couleur['G']=$vert;
    $tbl_couleur['B']=$bleu;
    return $tbl_couleur;
}

//conversion pixel -> millimeter in 72 dpi
function px2mm($px){
    return $px*25.4/72;
}

function txtentities($html){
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
    // $this->SetFillColor(21,140,186);
    $this->SetFillColor(0,0,0);
    $this->SetTextColor(255);
    $this->SetDrawColor(94,94,94);
    $this->Rect(0, 0, 210, 20, 'FD');
 	$this->Image('../img/logo.png',10,3,40);
 	$this->Image('../img/marca-agua.png',130,100,80);
	$this->SetFont('Ubuntu','B',8.5);
	$this->SetXY(0,8);
	$this->Cell(210,5,('www.next.net.pe'),0,1,'C',false);
  
}

function Footer()
{
    // Go to 1.5 cm from bottom
    $this->Image('../img/reporte-footer.png',0,$this->SetY(-25),210);
    $this->SetFont('Ubuntu','',8.5);
    // Print centered page number
    $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
}

//variables of html parser
protected $B;
protected $I;
protected $U;
protected $HREF;
protected $fontList;
protected $issetfont;
protected $issetcolor;

function __construct($orientation='P', $unit='mm', $format='A4')
{
    //Call parent constructor
    parent::__construct($orientation,$unit,$format);

    //Initialization
    $this->B=0;
    $this->I=0;
    $this->U=0;
    $this->HREF='';

    // $this->tableborder=0;
    // $this->tdbegin=false;
    // $this->tdwidth=0;
    // $this->tdheight=0;
    // $this->tdalign="L";
    // $this->tdbgcolor=false;

    // $this->oldx=0;
    // $this->oldy=0;

    // $this->fontlist=array("arial","times","courier","helvetica","symbol");
    $this->issetfont=false;
    $this->issetcolor=false;
}

function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k ));
        $xc = $x+$w-$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k,($hp-$y)*$k ));

        $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);
        $xc = $x+$w-$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x+$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($y+$h))*$k));
        $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);
        $xc = $x+$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',($x)*$k,($hp-$yc)*$k ));
        $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
    }

}

$otm = '';
$f = date("Y-m-d");
$h = date(" H:i:s");
$fecha_salida = '';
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
$estado = '';
$servicio = '';
$celular = '';
$fecha_ingreso = '';
$hora_ingreso = '';
$hora_salida = '';
$falla1 = '';
$diagnostico = '';
$fecha_impresion = date("d/m/Y", strtotime($f)).$h;
$falla = "";
$solucion = "";
$observacion = "";
$status_servicio = "";
$status_equipo = "";

if (isset($_GET['otm'])) {

	$otm = $_GET['otm'];

	$consulta = "SELECT OTM,NOMBRE_RAZON_SOCIAL,INGRESO.DNI_RUC,TELEFONO,DIRECCION,FECHA,CORREO,CONTACTO,EQUIPO.EQUIPO,MARCA.MARCA,MODELO,SERIE,DESCRIPCION,FALLA,ESTADO,SERVICIO,CELULAR,date(INGRESO.FECHA)AS FECHA_INGRESO,to_char(INGRESO.FECHA, 'HH12:MI:SS') AS HORA  FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM='$otm' AND ESTADO NOT IN ('ANULADO')";

	$consulta_informe = "SELECT *,date(FECHA)AS FECHA_SALIDA,to_char(FECHA, 'HH12:MI:SS') AS HORA FROM INFORME WHERE OTM = '$otm' AND STATUS_SERVICIO NOT IN ('ANULADO')";

	$consulta_status = "SELECT STATUS,DESCRIPCION FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS=STATUS.ID_STATUS WHERE OTM = '$otm'";

	$consulta_partes = "SELECT * FROM REPUESTO WHERE OTM = '$otm' ORDER BY ID_REPUESTO ASC";

	$ejecutar = pg_query($conexion,$consulta);

	while ($datos = pg_fetch_array($ejecutar)) {
		$f_ing = $datos[17];
		$hour = $datos[18];

		$otm = $datos[0];
		$ruc_dni = $datos[2];
		$cliente = $datos[1];
		$fecha = date("d/m/Y", strtotime($f_ing))." ". $hour;
		$telefono = $datos[3];
		$direccion = $datos[4];
		$correo = $datos[6];
		$contacto = $datos[7];
		$equipo = $datos[8];
		$marca = $datos[9];
		$modelo = $datos[10];
		$serie = $datos[11];
		$descripcion = $datos[12];
		$falla1 = $datos[13];
		$estado = $datos[14];
		$servicio = $datos[15];
		$celular = $datos[16];
		$fecha_ingreso = date("d/m/Y", strtotime($datos[17]));
		$hora_ingreso = $datos[18];		
	}

	$exec = pg_query($conexion,$consulta_partes);
	$array = pg_fetch_all($exec);


}	

$execute = pg_query($conexion,$consulta_informe);

if (!$execute) {

	$falla = "Error...";
	$diagnostico = "Error...";
	$solucion = "Error...";
	$observacion = "Error...";
	$status_servicio = "Error...";
	$status_equipo = "Error...";
	$fecha_salida = "Error...";
}
else{
	if (pg_num_rows($execute) > 0) {
		while ($datos = pg_fetch_array($execute)) {
			$falla = $datos["falla"];
			$diagnostico = $datos["diagnostico"];
			$solucion = $datos["solucion"];
			$observacion = $datos["observaciones"];
			$status_equipo = $datos["status_equipo"];
			$status_servicio = $datos["status_servicio"];
			$f = $datos["fecha_salida"];
			$fecha_salida = date("d-m-Y", strtotime($f));	
		}

		$observacion = str_replace("&nbsp;", " ", $observacion);	
		$solucion = trim($solucion) == '' ? '...' : $solucion;
		$diagnostico = trim($diagnostico) == '' ? '...' : $diagnostico;
		$status_servicio = trim($status_servicio) == '' ? '...' : $status_servicio;
		$status_equipo = trim($status_equipo) == '' ? '...' : $status_equipo;

	}
	else{

		$falla = $falla1;
		$fecha_salida = "...";	
		$diagnostico = "...";
		$solucion = "...";
		$status_equipo = "...";
		$status_servicio = "...";
		$observacion = "...";
	}
}	

$titulo_contacto = strlen($ruc_dni) == 8 ? "" : "CONTACTO        :";

$pos_otm = 13;
$pos_informe = 25;
$pos_espacio = 10;
$margin = 5;

$salto = 10;
$posInicial = 25;
$posY = $posInicial;

// Creación del objeto de la clase heredada
$pdf = new PDF();
$pdf->AddFont('Consola','','consola.php'); //Regular
$pdf->AddFont('Consola','B','consolab.php'); //Bold
$pdf->AddFont('Consola','I','consolai.php'); //Italic
$pdf->AddFont('Coolvetica','','coolvetica_rg.php'); //Regular

$pdf->AddFont('Corbel','','corbel.php'); //Regular
$pdf->AddFont('Corbel','B','corbelb.php'); //Bold
$pdf->AddFont('Corbel','I','corbeli.php'); //Italic
$pdf->AddFont('Corbel','BI','corbelz.php'); //BoldItalic

$pdf->AddFont('Ubuntu','','Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu','B','Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu','I','Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu','BI','Ubuntu-BoldItalic.php'); //BoldItalic

$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,0);
$pdf->SetMargins(0,0,0);

$pdf->SetDrawColor(94,94,94);
$pdf->SetFillColor(94,94,94);
$pdf->SetLineWidth(.1);

$pdf->SetTextColor(255);
$pdf->SetXY(0,7);
$pdf->SetFont('Ubuntu','B',14);
$pdf->Cell(200,5,('INFORME DE SERVICIO'),0,1,'R',false);

$pdf->SetFont('Ubuntu','B',14);
$pdf->SetXY(0,13);
$pdf->MultiCell(200,5,($otm),0,'R', 0, 1, '' ,'', false);

$pdf->SetTextColor(0);
$pdf->SetFont('Ubuntu','B',14);
$pdf->SetXY(0,$posInicial);
$pdf->MultiCell(210,5,('DETALLE DEL SERVICIO'), 0, 'C');

$pdf->Line(10,$posY + $salto,200,$posY + $salto);
$pdf->SetFont('Ubuntu','B',8);

$posY = $pdf->GetY() + 5;
$pdf->Line(10,$posY + 5,200,$posY + 5);

$pdf->SetXY(10,$posY);
$pdf->Cell(25,5, ('CLIENTE              :'),0,0,'L',false);
$pdf->SetFont('Ubuntu','',8);
$pdf->MultiCell(165,5,  trim($ruc_dni) . " - ". (trim($cliente)),0,'L');

$posY = $pdf->GetY();
$pdf->Line(10,$posY + 5,200,$posY + 5);

$pdf->SetXY(10, $posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,('CORREO              :'),0,0,'L',false);
$pdf->SetFont('Ubuntu','',8);
$pdf->MultiCell(70,5,(trim($correo)),0, 'L');

$pdf->SetXY(105, $posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,('TELEF / CEL.        :'),0,0,'L',false);
$pdf->SetFont('Ubuntu','',8);
$pdf->MultiCell(70,5,(trim($celular)),0, 'L');

$posY = $pdf->GetY();
$pdf->Line(10,$posY + 5,200,$posY + 5);

$pdf->SetXY(10, $posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,('DIRECCIÓN         :'), 0, 0, 'L',false);
$pdf->SetFont('Ubuntu','',8);
$pdf->MultiCell(165, 5,(trim($direccion)),0, 'L');

$posY = $pdf->GetY();
$pdf->Line(10,$posY + 5,200,$posY + 5);

$pdf->SetXY(10, $posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,($titulo_contacto),0,0,'L',false);
$pdf->SetFont('Ubuntu','',8);
$pdf->MultiCell(165,5,(trim($contacto)),0, 'L');


$pdf->SetFillColor(192);
$posY = $pdf->GetY() + $salto;

$pdf->SetXY(10,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,('SERVICIO            :'),0,0,'L');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(70,5,($servicio),1,0,'L');

$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,('FECHA INGRESO :'),0,0,'R');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(70,5,($fecha_ingreso),1,0,'L');

$posY = $pdf->GetY() + $salto;

$pdf->SetFont('Ubuntu','B',8);
$pdf->SetXY(10, $posY);
$pdf->Cell(25,5,(trim("EQUIPO               :")),0,0,'L',false);
$pdf->SetXY(35, $posY);
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(165,5,(trim($equipo)),1,0,'L',false);

$posY = $pdf->GetY() + $salto;

$pdf->SetXY(10, $posY );
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(25,5,("MARCA                :"),0,0,'L');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(40,5,($marca),1,0,'L');
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(15,5,('MODELO:'),0,0,'L');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(58,5,($modelo),1,0,'L');
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(12,5,('SERIE:'),0,0,'L');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(40,5,($serie),1,0,'L');

$posY = $pdf->GetY() + $salto;

$pdf->SetXY(10, $posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->MultiCell(25,4,("DESCRIPCIÓN DEL EQUIPO     :"),0,'L');
$pdf->SetXY(35,$posY + 1);
$pdf->SetFont('Ubuntu','I',8);
$pdf->MultiCell(165,3,($descripcion ),0,'J');

$heigRectangle = 15;

$pdf->Rect(35, $posY, 165, $heigRectangle , 'D');

$posY = $pdf->GetY() +  $heigRectangle;

$pdf->SetXY(10,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->MultiCell(25,4,("FALLA                  :"),0,'L');
$pdf->SetXY(35,$posY + 1);
$pdf->SetFont('Ubuntu','I',8);
$pdf->MultiCell(165,3,($falla),0,'J');

$pdf->Rect(35, $posY, 165, $heigRectangle, 'D');

$posY = $pdf->GetY() + $heigRectangle;

$pdf->SetXY(10,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->MultiCell(25,5,("DIAGNÓSTICO :"),0,'L');
$pdf->SetXY(35,$posY  + 1);
$pdf->SetFont('Ubuntu','I',8);
$pdf->MultiCell(165,3,(strtoupper($diagnostico)),0,'J');

$pdf->Rect(35, $posY, 165, $heigRectangle, 'D');


$posY = $pdf->GetY() + $heigRectangle;

$pdf->SetXY(10,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->MultiCell(25,5,("SOLUCIÓN        :"),0,'L');
$pdf->SetXY(35,$posY + 1);
$pdf->SetFont('Ubuntu','I',8);
$pdf->MultiCell(165,3,($solucion),0,'J');

$pdf->Rect(35, $posY, 165, $heigRectangle, 'D');
$posY = $pdf->GetY() + $heigRectangle;


if ($array ) :

	$pdf->SetFont('Ubuntu','B',8);
	$pdf->SetXY(10,$posY);
	$pdf->Cell(190,5,('SERVICIO REALIZADO / ACCESORIO CAMBIADO :'),0,0,'L');
	
	$header = array('ITEM', 'DESCRIPCIÓN', 'CANT.','UNID.','P: UNIT', 'IMPORTE');
	$wch = array(8, 102, 15, 25, 20,20);

	$pdf->SetXY(10, $pdf->getY()+5);

	$i = 0;
	foreach ($header as $h) {
		
		$pdf->Cell($wch[$i], 6, ($h), 0, 0,'C',true);	
		$i++;
	}

	$pdf->Rect(10, $pdf->getY(), array_sum($wch), 6);

	$pdf->Ln();
	$item = 1;
	$pdf->SetFont('Ubuntu','',7);
	$total = 0;

	foreach ($array as $value) {

		$posY = $pdf->GetY();

		if ($posY >260) {
			$pdf->AddPage();
			$pdf->SetY($posInicial);
			$posY = $pdf->GetY();
		}


		$serie = $value["serie_new"] == null ? "" : " (S/N: ". trim($value["serie_new"]) . ")";
		$unidad = $value["unidad_medida"];
		$total = $total + ( $value["precio"]* $value["cantidad"]);

		if ( $unidad == "ZZ") {
			$unidad = "SERVICIO";
		}
		else if ( $unidad == "NIU" ) {
			$unidad = "UNIDAD";
		}

		$pdf->SetXY(10 + $wch[0], $posY);
		$pdf->MultiCell($wch[1],5,($value["descripcion"] .  $serie ) ,0,'L');

		$height = $pdf->GetY() - $posY;
		$pdf->SetXY(10, $posY);
		$pdf->MultiCell($wch[0], $height,$item,0,'C');

		$pdf->SetXY(10 + $wch[0] + $wch[1], $posY);
		$pdf->MultiCell($wch[2], $height, $value["cantidad"] ,0,'C');

		$pdf->SetXY(10 + $wch[0] + $wch[1] + $wch[2] , $posY);
		$pdf->MultiCell($wch[3],$height,$unidad, 0,'C');

		$pdf->SetXY(10 + array_sum($wch) - (end($wch) + $wch[4]), $posY);
		$pdf->MultiCell($wch[4], $height, number_format($value["precio"], 2),0,'R');

		$pdf->SetXY(10 + array_sum($wch) - end($wch) , $posY);
		$pdf->MultiCell($wch[5],$height, number_format($value["precio"]* $value["cantidad"], 2 ),0,'R');
		
		$pdf->Rect(10, $posY, array_sum($wch), $height);
		
		$item++;
	}

	$posY = $pdf->getY();
	$pdf->SetFont('Ubuntu','B',8);

	$pdf->SetXY(10  , $posY);
	$pdf->MultiCell(array_sum($wch) - (end($wch) + $wch[4]), 5, "TOTAL",0, 'R');

	$pdf->SetXY(10 + array_sum($wch) - (end($wch) + $wch[4]) , $posY);
	$pdf->MultiCell(+ $wch[4] + end($wch), 5, "S/.    ". number_format($total, 2),1, 'R');

else:

	$posY = $pdf->GetY() + $salto;
	$pdf->SetY($posY);

endif;


$posY = $pdf->GetY() + $salto;

if ($posY >260) {
	$pdf->AddPage();
	$pdf->SetY($posInicial);
	$posY = $pdf->GetY();
}


$pdf->SetXY(10,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(40,5,('ESTATUS DEL SERVICIO :'),0,0,'L');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(60,5,(trim($status_servicio)),1,0,'L',false);

$pdf->SetXY(110,$posY);
$pdf->SetFont('Ubuntu','B',8);
$pdf->Cell(40,5,('ESTATUS DEL EQUIPO :'),0,0,'R');
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(50,5,(trim($status_equipo)),1,0,'L',false);

$posY = $pdf->GetY() + $salto;

if ($posY >260) {
	$pdf->AddPage();
	$pdf->SetY($posInicial);
	$posY = $pdf->GetY();
}

$pdf->SetFont('Ubuntu','B',8);
$pdf->SetXY(10,$posY );
$pdf->Cell(25,5,('OBSERVACION :'),0,0,'L');
$pdf->SetXY(35,$posY + 1);
$pdf->SetFont('Ubuntu','I',8);
$pdf->MultiCell(165,3,($observacion),0,'L');

$pdf->Rect(35, $posY, 165, $heigRectangle, 'D');

$posY = $pdf->GetY() + $heigRectangle + $salto ;

if ($posY >260) {
	$pdf->AddPage();
	$pdf->SetY($posInicial + $salto + $heigRectangle);
	$posY = $pdf->GetY();
}

$pdf->Line(30,$posY,90,$posY);
$pdf->Line(130,$posY,190,$posY);

$pdf->SetFont('Ubuntu','B',8);
$pdf->SetXY(30,$posY);
$pdf->Cell(60,5,('NEXT TECHNOLOGIES'),0,0,'C');

$pdf->SetXY(145,$posY);
$pdf->Cell(30,5,('CLIENTE'),0,0,'C');

$pdf->SetXY(0,$posY + $salto);
$pdf->SetFont('Ubuntu','I',8);
$pdf->Cell(210,3,('CONFORMIDAD DEL SERVICIO PRESTADO'),0,0,'C');

// $pdf->Image('../img/reporte-footer.png',0,272.8,210);

$pdf->SetFont('Ubuntu','I',8);
$pdf->SetXY(160,282);
$pdf->Cell(40,5,(date("d/m/Y"). " - " .date("H:i:s")),0,0,'R',false);
$pdf->SetTitle("Next Technologies - Imprimir Informe de Servicio", true);
$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);

$pdf->Output();

?>


