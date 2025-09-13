<?php
session_start();

include("../facturacion/phpqrcode/qrlib.php");
include('conexion.php');
// define('FPDF_FONTPATH', '../facturacion/fpdf/font/');
// define('FPDF_FONTPATH', __DIR__ . '/fpdf/font/');

// require('../facturacion/fpdf/fpdf.php');
date_default_timezone_set("America/Lima");
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');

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


$arrayProd = array();
$RUC = '';
$NomRazSoc = '';
$serieNum = '';
$FecEmi = '';
$telefono = '';
$Domicilio = '';
$NomRazSoCliente = '';
$direccionCliente = '';
$tipo_moneda = '';
$TotGrav = '0.00';
$TotMonto = '0.00';
$TotExonerado = '0.00';
$TotIGV = '0.00';
$Leyenda = '';
$DocCliente = '';
$Documento = '';
$codDoc = '';
$primeraLetraSerie = '';
$SoloSerie = '';
$soloNumeracion = '';
$CodDocCliente = 1;
$CodHash = '';
$filename = '';
$referencia = '';

if (isset($_GET['serie'])) {

    $serie = ($_GET['serie']);
    $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA='$serie'";
    $ejecutar = pg_query($conexion, $consulta);
    if (!$ejecutar) {
        die();
    } else {
        if (pg_num_rows($ejecutar) > 0) {
            while ($datos = pg_fetch_array($ejecutar)) {
                // var_dump($datos);
                $serieNum = $datos[0];
                $codDoc = $datos[1];
                $Documento = $datos[2];
                $FecEmi = date("d/m/Y", strtotime($datos[3]));
                $RUC = $datos[5];
                $SoloSerie = $datos[6];
                $primeraLetraSerie = substr($datos[6], 0, 1);
                $soloNumeracion = $datos[7];
                $DocCliente = $datos[8];
                $NomRazSoCliente = $datos[9];
                $TotGrav = number_format($datos[10], 2, '.', '');
                $TotExonerado = number_format($datos[11], 2, '.', '');
                $TotIGV = number_format($datos[12], 2, '.', '');
                $TotMonto = number_format($datos[13], 2, '.', '');
                $Leyenda = $datos[14];
                $tipo_moneda = $datos[15];
                $referencia = $datos[18];
                $notas = $datos[19];
                $tipo_pago = $datos[20];
                $CodHash = $datos[22];
                $direccionCliente = $datos[29];
                $CodDocCliente = strlen(trim($DocCliente)) == 8 ? 1 : 6;
            }
            if ($RUC !== "") {
                $consulta = "SELECT * FROM INFORMACION_EMPRESA WHERE RUC = '$RUC'";
                $ejecutar = pg_query($conexion, $consulta);

                if (!$ejecutar) {
                    die();
                } else {
                    while ($datos = pg_fetch_array($ejecutar)) {
                        $NomRazSoc = $datos[1];
                        $telefono = $datos[11];
                        $Domicilio = $datos[4];
                    }
                }
            }
            if ($serie !== "") {
                $consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA = '$serie'";
                $ejecutar = pg_query($conexion, $consulta);
                if (!$ejecutar) {
                    die();
                } else {
                    if (pg_num_rows($ejecutar) > 0) {

                        while ($datos = pg_fetch_array($ejecutar)) {

                            $arrayProd[] = array(
                                'codigo_producto' => $datos[0],
                                'item' => $datos[2],
                                'unidad_medida' => $datos[3],
                                'descripcion' => $datos[4],
                                'cantidad' => number_format($datos[5], 0, '.', ''),
                                'precio_unitario' => number_format($datos[6], 2, '.', ''),
                                'precio_venta' => number_format($datos[6], 2, '.', ''),
                                'importe' => number_format($datos[7], 2, '.', ''),
                                'codPrecioUnit' => $datos[8]
                            );
                        }
                    }
                }
            }

            if ($codDoc == "01" || $codDoc == "03" || $codDoc == '07') {

                if ($codDoc == "01") {
                    $filename = 'facturas-firmadas/' . $RUC . '-' . $codDoc . '-' . $serie;
                } else if ($codDoc == "03") {
                    $filename = 'boletas-firmadas/' . $RUC . '-' . $codDoc . '-' . $serie;
                } else if ($codDoc == "07") {
                    $filename = 'nota-credito/firmadas/' . $RUC . '-' . $codDoc . '-' . $serie;
                }

                if (file_exists('../facturacion/' . $filename . '.xml')) {

                    if (file_get_contents('../facturacion/' . $filename . '.xml')) {

                        $xml = file_get_contents('../facturacion/' . $filename . '.xml');
                        $DOM = new DOMDocument('1.0', 'UTF-8');
                        $DOM->preserveWhiteSpace = FALSE;
                        $DOM->loadXML($xml);

                        $DocXML = $DOM->getElementsByTagName('DigestValue');

                        if (trim($CodHash) == '' || $CodHash == null) {
                            $CodHash = $DocXML->item(0)->nodeValue;
                        }
                    }
                }
            }
        }
    }
}

class PDF extends FPDF
{

    //variables of html parser
    protected $B;
    protected $I;
    protected $U;
    protected $HREF;
    protected $fontList;
    protected $issetfont;
    protected $issetcolor;

    function TablaBasica($header, $margin_left, $margin_top, $array)
    {

        $this->SetFont('Ubuntu', 'B', 6);
        $medidas = array(8, 41, 12, 12);
        $i = 0;
        foreach ($header as $col) {
            $this->Cell($medidas[$i], 6, $col, 0, 0, 'C');
            $i++;
        }
        $this->Ln();
        $this->SetFont('Ubuntu', '', 6.5);
        $this->SetLineWidth(0.1);

        $this->line(3, $margin_top - 5, 76, $margin_top - 5);
        $this->line(3, $margin_top, 76, $margin_top);

        $HeightTotal = 0;
        $lastHeight = 0;

        for ($i = 0; $i < count($array); $i++) {

            $current_y = $this->GetY();
            $current_x = $this->GetX();
            $lastHeight = $current_y;

            $this->SetXY($margin_left, $current_y);
            $this->MultiCell($medidas[0], 3, utf8_decode($array[$i]["cantidad"]), 0, 'C');

            $this->SetXY($margin_left + $medidas[0] + $medidas[1], $current_y);
            $this->MultiCell($medidas[2], 3, utf8_decode($array[$i]["precio_unitario"]), 0, 'R');

            $this->SetXY($margin_left + $medidas[0] + $medidas[1] + $medidas[2], $current_y);
            $this->MultiCell($medidas[2], 3, utf8_decode($array[$i]["importe"]), 0, 'R');

            $this->SetXY($margin_left + $medidas[0], $current_y);
            $this->MultiCell($medidas[1], 3, utf8_decode($array[$i]["descripcion"]), 0, 'L');

            $this->Ln();
        }

        global $finItems;
        $finItems = $this->GetY();
        $this->line(50, $finItems, 76, $finItems);
    }
}


//ENCABEZADO = 66 + 5 DE HEADER DE LA TABLA + 1 DE MARGEN AL CONTENIDO DE LA TABLA
$Header = 80;
$Footer = 30;
if ($codDoc == "01" || $codDoc == "03" || $codDoc == "07") {
    $Footer = 120;
}

$altoItems = 0;

for ($i = 0; $i < count($arrayProd); $i++) {

    $lineasCell = ceil(strlen($arrayProd[$i]["descripcion"]) / 30);
    $altoItems = ($altoItems +  ($lineasCell * 6)) + 6;
}

//TAMAÑO HOJA = HEADER + ALTO DE ITEMS + ESPACIO DEL FOOTER
$HeightPrint = $Header + $altoItems + $Footer;

// $NomArchPDF = "20538954099-01-F001-00000001.pdf";
$pdf = new PDF('P', 'mm', array(80, $HeightPrint + 30));
// $pdf=new PDF('P','mm',array(80,200));

$pdf->AddFont('Ubuntu', '', 'Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu', 'B', 'Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu', 'I', 'Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu', 'BI', 'Ubuntu-BoldItalic.php'); //BoldItalic


$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 0);
$pdf->SetMargins(0, 0, 0);
$pdf->SetLineWidth(0.1);
$pdf->SetTextColor(0, 0, 0);

// $pdf->Line(1,$TamaniohastaEmision+5,79,$TamaniohastaEmision+5);
$inicio = 5;
$gapHeader = 4;
$pdf->image("../img/login.png", 25, $inicio, 28, 11);

$pdf->SetFont('Ubuntu', 'B', 7);
$pdf->SetXY(3, $inicio + 15);
$pdf->Cell(73, 3, utf8_decode($NomRazSoc), 0, 1, 'C', 0);

$pdf->SetFont('Ubuntu', '', 7);
$pdf->SetXY(3, $inicio + 19);
$pdf->Cell(73, 3, utf8_decode($RUC), 0, 1, 'C', 0);

$pdf->SetXY(5, $inicio + 23);
$pdf->MultiCell(70, 3, utf8_decode($Domicilio), 0, 'C');

$pdf->SetXY(3, $inicio + 30);
$pdf->MultiCell(73, 3, utf8_decode("TELEF. : " . $telefono), 0, 'C');

// $pdf->line(1, $ini+$salto*7, 79,$ini+$salto*7);
$TipoDocumento = '';
$DocIdentidad = '';
$TipoDocumento = $codDoc == "TV" || $codDoc == "07" ? $TipoDocumento : ' ELECTRÓNICA';
$DocIdentidad = trim(strlen($DocCliente)) == 8 ? 'DOC.NACIONAL DE IDENTIDAD (DNI)' : 'REG.UNICO DE CONTRIBUYENTES (RUC)';

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->SetXY(3, $inicio + 35);
$pdf->MultiCell(73, 5, utf8_decode($Documento . $TipoDocumento), 0, 'C');

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->SetXY(3, $inicio + 39);
$pdf->MultiCell(73, 5, $serieNum, 0, 'C');

$inicio = $pdf->GetY();

$pdf->SetFont('Ubuntu', 'B', 7);
$pdf->SetXY(3, $inicio);
$pdf->MultiCell(73, 4, utf8_decode("FECHA EMISIÓN: " . $FecEmi), 0, 'L');

$inicio = $pdf->GetY();

$pdf->SetXY(3, $inicio);
$pdf->MultiCell(73, 4, utf8_decode("CLIENTE: " . $NomRazSoCliente), 0, 'L');


$inicio = $pdf->GetY();

$pdf->SetXY(3, $inicio);
$pdf->MultiCell(73, 4, utf8_decode("TIPO Y N° DOC. : " . $DocIdentidad), 0, 'L');

$inicio = $pdf->GetY();

$pdf->SetXY(3, $inicio);
$pdf->MultiCell(73, 4, utf8_decode($DocCliente), 0, 'L');

if ($codDoc == '01' || $codDoc == '03' || $codDoc == '07') {

    $inicio = $pdf->GetY();

    $pdf->SetXY(3, $inicio);
    $pdf->MultiCell(73, 3.5, utf8_decode("DIRECCION: " . $direccionCliente), 0, 'L');

    $inicio = $pdf->GetY();

    $pdf->SetXY(3, $inicio);
    $pdf->MultiCell(73, 4, utf8_decode("FORMA DE PAGO: " . strtoupper($tipo_pago)), 0, 'L');

    $inicio = $pdf->GetY();

    if ($codDoc == '07') {

        $pdf->SetXY(3, $inicio);
        $pdf->MultiCell(73, 4, utf8_decode("DOCUMENTO QUE MODIFICA: " . $referencia), 0, 'L');
    }
}

#HASTA AQUI ES EL HEADER = $INICIO + 65

$inicio = $pdf->GetY() + 3;

$pdf->SetXY(3, $inicio);
$header = array('CANT.', utf8_decode('DESCRIPCIÓN'), 'PRECIO', 'IMPORTE');
$pdf->TablaBasica($header, 3, $inicio + 5, $arrayProd);

#==========PARTE FINAL===========
#$mitad = $Header+ $widthCell;

$pdf->SetFont('Ubuntu', 'B', 7);
$pdf->SetXY(16, $finItems + 1);
$pdf->Cell(40, 4, utf8_decode("TOTAL                                             S/. : "), 0, 0, 'l');
$pdf->Cell(20, 4, $TotMonto, 0, 1, 'R');

$Ln = 1;
if ($codDoc == '01' || $codDoc == '03' || $codDoc == '07') {

    $Ln = 8;
    $pdf->SetXY(16, $finItems + $Ln);
    $pdf->Cell(40, 4, utf8_decode("OP. GRAVADA                              S/. :"), 0, 0, 'L');
    $pdf->Cell(20, 4, $TotGrav, 0, 1, 'R');

    $Ln = 12;
    $pdf->SetXY(16, $finItems + $Ln);
    $pdf->Cell(40, 4, utf8_decode("OP. EXONERADAS                      S/. :"), 0, 0, 'L');
    $pdf->Cell(20, 4, $TotExonerado, 0, 1, 'R');

    $Ln = 16;
    $pdf->SetXY(16, $finItems + $Ln);
    $pdf->Cell(40, 4, utf8_decode("I.G.V                                                 S/. :"), 0, 0, 'L');
    $pdf->Cell(20, 4, $TotIGV, 0, 1, 'R');
}

$pdf->line(3, $finItems + $Ln + 4, 76, $finItems + $Ln + 4);

$pdf->SetXY(16, $finItems + $Ln + 5);
$pdf->Cell(40, 4, utf8_decode("IMPORTE TOTAL                         S/. :"), 0, 0, 'l');
$pdf->Cell(20, 4, $TotMonto, 0, 1, 'R');

# $finItems +$Ln+18;
if ($codDoc == '01' || $codDoc == '03' || $codDoc == '07') {
    $pdf->SetXY(3, $finItems + $Ln + 12);
    $pdf->MultiCell(73, 3, utf8_decode("SON :" . $Leyenda), 0, 'C', 0);
}

$HeightQR = 0;
$imagen = "../facturacion/QR/" . $RUC . "-" . $codDoc . "-" . $serieNum . ".png";
$textoCodBar = "$RUC|$codDoc|$SoloSerie|$soloNumeracion|$TotIGV|$TotMonto|$FecEmi|$CodDocCliente|$DocCliente|$CodHash";

// $filename = $imagen;
$tamaño = 10; //Tamaño de Pixel
$level = 'Q'; //Precisión Baja
$framSize = 2; //Tamaño en blanco
$contenido = utf8_decode($textoCodBar); //Texto


if ($codDoc == '01' || $codDoc == '03' || $codDoc == '07') {
    $HeightQR = 25;

    // generating
    // if (!file_exists($imagen)) {
    QRcode::png($contenido, $imagen, $level, $tamaño, $framSize);
    chmod($imagen, 0777);
    $pdf->image($imagen, 27, $finItems + $Ln + 18, $HeightQR, $HeightQR);
    // }
    // else{
    //     $pdf->image($imagen,27, $finItems +$Ln+18, $HeightQR, $HeightQR);
    // }

    // $pdf->SetFont('Ubuntu','',7);
    // $pdf->SetXY(3,$finItems +$Ln+17 + $HeightQR);
    // $pdf->Cell(73,4, $CodHash, 0, 1,'C');

    $pdf->SetFont('Ubuntu', '', 7);
    $pdf->SetXY(3, $finItems + $Ln + 20 + $HeightQR);
    $pdf->MultiCell(73, 3, utf8_decode("Representación impresa del comprobante de venta electrónico, este puede ser consultado en www.sunat.gob.pe. Autorizado mediante resolución N° 155-2017/Sunat."), 0, 'J', 0);

    $pdf->SetFont('Ubuntu', 'B', 7);
    $pdf->SetXY(3, $finItems + $Ln + 30 + $HeightQR);
    #$HeightTicket = $finItems +$Ln+23 + $HeightQR;
    $pdf->MultiCell(73, 3, utf8_decode("BIENES TRANSFERIDOS EN LA AMAZONIA PARA SER CONSUMIDOS EN LA MISMA Y/O SERVICIOS PRESTADOS EN LA AMAZONIA."), 0, 'C', 0);

    $pdf->SetFont('Ubuntu', '', 7);
    $pdf->SetXY(3, $finItems + $Ln + 40 + $HeightQR);
    $pdf->MultiCell(73, 3, utf8_decode("Estimado cliente, no hay devolución de dinero. Todo cambio de mercadería solo podrá realizarse dentro de las 48 horas, previa presentacion del comprobante."), 0, 'J', 0);

    $pdf->SetFont('Ubuntu', 'B', 8);
    $pdf->SetXY(3, $finItems + $Ln + 52 + $HeightQR);
    $pdf->MultiCell(73, 3, utf8_decode("www.next.net.pe"), 0, 'C', 0);

    $pdf->SetFont('Ubuntu', 'B', 7);
    $pdf->SetXY(3, $finItems + $Ln + 55 + $HeightQR);
    $pdf->MultiCell(73, 3, utf8_decode("GRACIAS POR SU COMPRA"), 0, 'C', 0);
} else {
    $pdf->SetFont('Ubuntu', 'B', 8);
    $pdf->SetXY(3, $finItems + $Ln + 15);
    $pdf->MultiCell(73, 3, utf8_decode("www.next.net.pe"), 0, 'C', 0);

    $pdf->SetFont('Ubuntu', 'B', 7);
    $pdf->SetXY(3, $finItems + $Ln + 18);
    $pdf->MultiCell(73, 3, utf8_decode("GRACIAS POR SU COMPRA"), 0, 'C', 0);
}



$pdf->SetTitle("Next Technologies - Imprimir Documento Electrónico", true);
$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);




#===================================================================  
// $pdf->Output('PDF-FACTURAS/'.$NomArchPDF, 'F'); 
// Se graba el documento .PDF en el disco duro o unidad de estado sólido.
// chmod ('PDF-FACTURAS/'.$NomArchPDF,0777);  // Se dan permisos de lectura y escritura.

// $pdf->Output($NomArchPDF, 'I'); 
// Se muestra el documento .PDF en el navegador. 
// ob_end_flush();

$pdf->Output();
