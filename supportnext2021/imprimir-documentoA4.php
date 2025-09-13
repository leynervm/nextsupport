<?php
header('Content-Type: text/html; charset=UTF-8');
// ob_start(); 
// error_reporting(0);
date_default_timezone_set("America/Lima");
include("conexion.php");
require('../facturacion/fpdf/fpdf.php');
include("../facturacion/phpqrcode/qrlib.php");
require_once("../facturacion/PDF417/vendor/autoload.php");

use BigFish\PDF417\PDF417;
use BigFish\PDF417\Renderers\ImageRenderer;

session_start();
$json = array();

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


// Variables correspondientes a la factura.
$CodTipoDoc = '';
$Documento = '';
$soloNumeracion = '';
$serie = '';
$SoloSerie = '';
$RUC = "";       // RUC.
$NomRazSocEmisor = ""; // Nombre o Razón social.
$NomRazSoCliente = "";
$direccionCliente = "";
$RucCliente = "";
$CodDocCliente = "";
$telefono = "";
$FecEmi = "";
$HoraEmi = "";       // Fecha de emisión.
$FecVenc = "";
$serieNum = ""; //Serie y Numeracion Factura.
$DomicilioEmisor = ""; // Domicilio.
$TotGrav = '0.00';    // Total gravado.
$TotExo = '0.00';   //operaciones exoneradas.
$otrosCargos = '0.00';   // Operaciones gratuitas.
$TotDesc = '0.00';   //Total descuentos.
$TotImporte = '0.00';   //Importe total.
$TotIGV = '0.00';     // Total IGV.
$TotMonto = '0.00';   // Total importe.
$tributo = '';
$Leyenda = ""; //Leyenda. 
$notas = '';
$tipo_pago = '';
$CodHash = "";
$referencia = '';
$textDocumento = '';
$arrayProd = array();


if (isset($_GET['serie'])) {
    $serie = $_GET['serie'];
    $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA='$serie'";
    $ejecutar = pg_query($conexion, $consulta);

    if (!$ejecutar) {
        $json = array('success' => 1);
        die();
    } else {
        if (pg_num_rows($ejecutar) > 0) {
            while ($datos = pg_fetch_array($ejecutar)) {
                // var_dump($datos);
                $serieNum = $datos[0];
                $CodTipoDoc = $datos[1];
                $Documento = $datos[2];
                $FecEmi = date("d/m/Y", strtotime($datos[3]));
                $HoraEmi = $datos[4];
                $RUC = $datos[5];
                $SoloSerie = $datos[6];
                $primeraLetraSerie = substr($datos[6], 0, 1);
                $soloNumeracion = $datos[7];
                $RucCliente = $datos[8];
                $NomRazSoCliente = $datos[9];
                $TotGrav = number_format($datos[10], 2, '.', '');
                $TotExo = number_format($datos[11], 2, '.', '');
                $TotIGV = number_format($datos[12], 2, '.', '');
                $TotImporte = number_format($datos[13], 2, '.', '');
                $Leyenda = $datos[14];
                $tipo_moneda = $datos[15];
                $referencia = $datos[18];
                $notas = $datos[19];
                $tipo_pago = $datos[20];
                $FecVenc = ''; //$datos[21];
                $tributo = $datos[23];
                $otrosCargos = number_format($datos[27], 2, '.', '');
                $TotDesc = number_format($datos[28], 2, '.', '');
                $direccionCliente = $datos[29];
                $TotMonto = $TotImporte;   // Total importe.
                $CodDocCliente = strlen(trim($RucCliente)) == 8 ? 1 : 6;
                $nombreXML =  $RUC . '-' . $CodTipoDoc . '-' . $serie;
                $CodHash = $datos[22];
                $textDocumento = trim(strlen($RucCliente)) == 8 ? "DNI                                   :" : "RUC                                  :";
            }
            if ($RUC !== "") {
                $consulta = "SELECT * FROM INFORMACION_EMPRESA WHERE RUC = '$RUC'";
                $ejecutar = pg_query($conexion, $consulta);

                if (!$ejecutar) {
                    $json = array('success' => 1);
                    die();
                } else {
                    while ($datos = pg_fetch_array($ejecutar)) {
                        $NomRazSocEmisor = $datos[1];
                        $telefono = $datos[11];
                        $DomicilioEmisor = $datos[4];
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

            if ($CodTipoDoc == "01" || $CodTipoDoc == "03" || $CodTipoDoc == "07") {

                if ($CodTipoDoc == "01") {
                    $Documento = $Documento . ' ELECTRÓNICA';
                    $filename = 'facturas-firmadas/' . $RUC . '-' . $CodTipoDoc . '-' . $serie;
                } else if ($CodTipoDoc == "03") {
                    $Documento = $Documento . ' ELECTRÓNICA';
                    $filename = 'boletas-firmadas/' . $RUC . '-' . $CodTipoDoc . '-' . $serie;
                } else if ($CodTipoDoc == "07") {
                    $filename = 'nota-credito/firmadas/' . $RUC . '-' . $CodTipoDoc . '-' . $serie;
                }

                if (file_exists('../facturacion/' . $filename . '.xml')) {

                    if (file_get_contents('../facturacion/' . $filename . '.xml')) {

                        $xml = file_get_contents('../facturacion/' . $filename . '.xml');
                        $DOM = new DOMDocument('1.0', 'UTF-8');
                        $DOM->preserveWhiteSpace = FALSE;
                        $DOM->loadXML($xml);

                        $DocXML = $DOM->getElementsByTagName('DigestValue');
                        $CodHash = $DocXML->item(0)->nodeValue;

                        if (trim($CodHash) == '' || $CodHash == null) {
                            $CodHash = $DocXML->item(0)->nodeValue;
                        }
                    }
                }
            }
        }
    }
}

if ($CodTipoDoc == '01' || $CodTipoDoc == '03' || $CodTipoDoc == '07') {

    $dir = '../facturacion/QR/';
    if (!file_exists($dir)) {
        mkdir($dir);
    }
    $textoCodBar = "$RUC|$CodTipoDoc|$SoloSerie|$soloNumeracion|$TotIGV|$TotMonto|$FecEmi|$CodDocCliente|$RucCliente|$CodHash";

    $filename = $dir . $nombreXML . '.png';
    $tamaño = 10; //Tamaño de Pixel
    $level = 'Q'; //Precisión Baja
    $framSize = 2; //Tamaño en blanco
    $contenido = utf8_decode($textoCodBar); //Texto

    // if (!file_exists($filename)) {
    QRcode::png($contenido, $filename, $level, $tamaño, $framSize);
    chmod($filename, 0777);
    // } 
}

// $pngAbsoluteFilePath = APPLICATION_PATH . '../facturacion/QR/' . $nombreXML.'png';

// $image = $renderer->render($codigo_barra);
// $image->save('CODIGO-BARRAS/20538954099-01-F001-00000001.png');   

//= Creación del documetno .PDF ================================================

class PDF extends FPDF
{
    function Footer()
    {

        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', 'I', 8);
        $this->SetXY(168, 280);
        $this->Cell(30, 5, mb_convert_encoding("Pág. ", 'ISO-8859-1', 'UTF-8') . $this->PageNo() . ' de {nb}', 0, 1, 'R');
        $this->Rect(10, 10, 190, 275, '');
    }

    function TablaBasica($header, $margin_left, $margin_top, $array)
    {

        $this->SetFont('Ubuntu', 'B', 8);
        $medidas = array(10, 120, 11, 20, 25);
        $i = 0;
        foreach ($header as $col) {
            $this->SetFillColor(215, 215, 215);
            $this->Cell($medidas[$i], 5, $col, 0, 0, 'C', 'F');
            $i++;
        }
        $this->SetLineWidth(0.2);
        $this->line(12, $margin_top, 198, $margin_top);
        $this->Cell(1, 3.5, '', 0, 0, 'C', '');
        $this->Ln();
        $this->Ln();

        $this->SetFont('Ubuntu', '', 8);

        $HeightTotal = 0;
        $lastHeight = 0;

        for ($i = 0; $i < count($array); $i++) {

            $current_y = $this->GetY();
            $current_x = $this->GetX();
            $lastHeight = $current_y;

            $this->SetXY($margin_left, $current_y);
            $this->MultiCell($medidas[0], 3, utf8_decode($array[$i]["item"]), 0, 'C');

            $this->SetXY($margin_left + $medidas[0] + $medidas[1], $current_y);
            $this->MultiCell($medidas[2], 3, utf8_decode($array[$i]["cantidad"]), 0, 'C');

            $this->SetXY($margin_left + $medidas[0] + $medidas[1] + $medidas[2], $current_y);
            $this->MultiCell($medidas[3], 3, utf8_decode($array[$i]["precio_unitario"]), 0, 'R');

            $this->SetXY($margin_left + $medidas[0] + $medidas[1] + $medidas[2] + $medidas[3], $current_y);
            $this->MultiCell($medidas[4], 3, utf8_decode($array[$i]["importe"]), 0, 'R');

            $this->SetXY($margin_left + $medidas[0], $current_y);
            $this->MultiCell($medidas[1], 3, utf8_decode($array[$i]["descripcion"]), 0, 'L');

            $this->Ln();
        }

        global $finItems;
        $finItems = $this->GetY();
        // $this->line(3,$finItems, 76,$finItems);

        $finItems = $margin_top + $HeightTotal;
        if ($finItems < 220) {
            $finItems = 220;
        }

        $this->Rect(12, $margin_top - 5, 186, $finItems - $margin_top + 5, '');

        $m = $margin_left;

        for ($i = 0; $i < count($medidas); $i++) {
            $this->line($m, $margin_top - 5, $m, $finItems);
            $m = $m + $medidas[$i];
        }
    }
}

$NomArchPDF = $nombreXML . ".pdf";
$pdf = new PDF('P', 'mm', 'A4');


$pdf->AddFont('Ubuntu', '', 'Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu', 'B', 'Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu', 'I', 'Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu', 'BI', 'Ubuntu-BoldItalic.php'); //BoldItalic

$pdf->AliasNbPages();
$pdf->AddPage();
// $pdf->AddFont('IDAutomationHC39M','','IDAutomationHC39M.php');
// $pdf->AddFont('verdana','','verdana.php');
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetMargins(0, 0, 0);
$pdf->SetLineWidth(0.3);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(0, 0, 0);

$inicio = 10;

$pdf->image("../img/login.png", 7, $inicio - 3, 65, 27);

$pdf->SetFont('Ubuntu', 'B', 11);
$pdf->SetXY(70, $inicio + 2);
$pdf->Cell(55, 5, utf8_decode($NomRazSocEmisor), 0, 1, 'C', 0);

$pdf->SetFont('Ubuntu', 'B', 7);
$pdf->SetXY(70, $inicio + 8);
$pdf->MultiCell(55, 3.5, utf8_decode($DomicilioEmisor), 0, 'C', 0);

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->SetXY(70, $inicio + 15);
$pdf->Cell(55, 5, utf8_decode($telefono), 0, 1, 'C', 0);

$pdf->SetLineWidth(0.4);
$pdf->Rect(130, $inicio + 2, 68, 18, '');

$pdf->SetFont('Ubuntu', 'B', 11);
$pdf->SetXY(130, $inicio + 2);
$pdf->Cell(68, 6, $RUC, 0, 1, 'C');

$pdf->SetXY(130, $inicio + 8);
$pdf->Cell(68, 6, utf8_decode($Documento), 0, 0, 'C');

$pdf->SetXY(130, $inicio + 14);
$pdf->Cell(68, 6, $serie, 0, 1, 'C');

$cli = 40;
$pdf->SetXY(12, $inicio + 30);
$pdf->SetFont('Ubuntu', '', 9);
$pdf->Cell(40, 5, utf8_decode("FECHA DE EMISIÓN    :"), 0, 0, 'L');
$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->Cell(146, 5, utf8_decode($FecEmi), 0, 0, 'L');
$c = 8;

$pdf->SetXY(12, $inicio + 35);
$pdf->SetFont('Ubuntu', '', 9);
$pdf->Cell(40, 5, utf8_decode("CLIENTE                          :"), 0, 0, 'L');
$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->MultiCell(146, 5, utf8_decode(strtoupper($NomRazSoCliente)), 0, 'L');

$espacio = $pdf->GetY();

$pdf->SetXY(12, $espacio);
$pdf->SetFont('Ubuntu', '', 9);
$pdf->Cell(40, 5, utf8_decode($textDocumento), 0, 0, 'L');
$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->MultiCell(146, 5, utf8_decode($RucCliente), 0, 'L');

$espacio = $pdf->GetY();

$pdf->SetXY(12, $espacio);
$pdf->SetFont('Ubuntu', '', 9);
$pdf->Cell(40, 5, utf8_decode("DIRECCIÓN                    :"), 0, 0, 'L');
$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->MultiCell(146, 5, utf8_decode($direccionCliente), 0, 'L');

$espacio = $pdf->GetY();

$pdf->SetXY(12, $espacio);
$pdf->SetFont('Ubuntu', '', 9);
$pdf->Cell(40, 5, utf8_decode("FORMA DE PAGO        :"), 0, 0, 'L', 0);
$pdf->SetFont('Ubuntu', 'B', 8);
// $First = $inicio + 53;
$pdf->MultiCell(146, 5, utf8_decode(strtoupper($tipo_pago)), 0, 'L');

$espacio = $pdf->GetY();

if ($CodTipoDoc == '07') {

    $pdf->SetXY(12, $espacio);
    $pdf->SetFont('Ubuntu', '', 9);
    $pdf->Cell(50, 5, utf8_decode("DOCUMENTO QUE MODIFICA     :"), 0, 0, 'L', 0);
    $pdf->SetFont('Ubuntu', 'B', 9);
    $pdf->Cell(136, 5, utf8_decode(strtoupper($referencia)), 0, 1, 'L');

    $inicio = $inicio + 5;
}

$espacio = $pdf->GetY();

$pdf->SetLineWidth(0.3);
$pdf->line(12, $espacio + 1, 198, $espacio + 1);

$pdf->SetXY(12, $espacio + 3);
$header = array('ITEM', utf8_decode('DESCRIPCIÓN'), 'CANT.', 'PRECIO', 'IMPORTE');
$pdf->TablaBasica($header, 12, $espacio + 5 + 3, $arrayProd);

$pdf->SetFont('Ubuntu', 'B', 7);
$pdf->SetXY(12, $finItems);
$pdf->MultiCell(140, 5, utf8_decode("SON : " . $Leyenda), 0, 'J', 0);

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->SetXY(153, $finItems);
$pdf->Cell(20, 5, utf8_decode("S/. :"), 0, 0, 'R');
$pdf->Cell(25, 5, number_format($TotImporte, 2, ".", ""), 1, 1, 'R');

$pdf->SetXY(120, $finItems + 8);
$pdf->Cell(53, 5, utf8_decode("OPERACIONES GRAVADAS              S/. :"), 0, 0, 'L');
$pdf->Cell(25, 5, number_format($TotGrav, 2, ".", ""), 1, 1, 'R');

$pdf->SetXY(120, $finItems + 15);
$pdf->Cell(53, 5, utf8_decode("OPERACIONES EXONERADAS         S/. :"), 0, 0, 'L');
$pdf->Cell(25, 5, $TotExo, 1, 1, 'R');

$pdf->SetXY(120, $finItems + 22);
$pdf->Cell(53, 5, utf8_decode(" IGV                                                            S/. :"), 0, 0, 'L');
$pdf->Cell(25, 5, number_format($TotIGV, 2, ".", ""), 1, 1, 'R');

$pdf->SetXY(120, $finItems + 29);
$pdf->Cell(53, 5, utf8_decode("IMPORTE TOTAL                                  S/. :"), 0, 0, 'L');
$pdf->Cell(25, 5, $TotMonto, 1, 1, 'R');

$imagen = $filename;
if (file_exists($imagen)) {
    $pdf->image($imagen, 21, $finItems + 7, 27, 27);
}

// $pdf->SetFont('Ubuntu','',8);
// $pdf->SetXY(12,($finItems + 35));
// $pdf->Cell(80,5, $CodHash, 0, 1,'L');

$pdf->SetFont('Ubuntu', '', 9);
$pdf->SetXY(12, ($finItems + 7 + 32));
$pdf->MultiCell(186, 3.5, utf8_decode("Estimado cliente, no hay devolución de dinero. Todo cambio de mercadería solo podrá realizarse dentro de las 48 horas, previa presentacion del comprobante."), 0, 'J', 0);

$pdf->SetXY(12, ($finItems + 7 + 39));
$pdf->MultiCell(186, 3.5, utf8_decode("Representación impresa del comprobante de venta electrónico, este puede ser consultado en www.sunat.gob.pe. Autorizado mediante resolución N° 155-2017/Sunat."), 0, 'J', 0);

$pdf->SetFont('Ubuntu', 'B', 8);
$pdf->SetXY(12, ($finItems + 5 * 2 + 43));
$pdf->MultiCell(186, 4, utf8_decode("BIENES TRANSFERIDOS EN LA AMAZONIA PARA SER CONSUMIDOS EN LA MISMA Y/O SERVICIOS PRESTADOS EN LA AMAZONIA."), 0, 'J', 0);

$pdf->SetTitle("Next Technologies - Imprimir Documento Electrónico", true);
$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);
// header('Content-Type: text/html; charset=utf-8');

//==============================================================================

// $pdf->Output('../facturacion/PDF-FACTURAS/'.$NomArchPDF, 'F'); // Se graba el documento .PDF en el disco duro o unidad de estado sólido.
// chmod ('../facturacion/PDF-FACTURAS/'.$NomArchPDF,0777);  // Se dan permisos de lectura y escritura.

// $pdf->Output($NomArchPDF, 'I'); // Se muestra el documento .PDF en el navegador. 
// ob_end_flush();
$pdf->Output();
