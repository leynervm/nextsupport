<?php

header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set("America/Lima");
include('../supportnext2021/conexion.php');
require('../fpdf/fpdf.php');


session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
}



$json = array();
$arrayDatos = array();
$arrayDetalle = array();
$mostrar_img = false;

if (isset($_POST['id_tarea'])) {

    $id_tarea = ($_POST['id_tarea']);
    $consulta = "SELECT * FROM CUESTIONARIO WHERE ID_TAREA = '$id_tarea'";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if (strlen($error) > 0) {
        echo $error;
    } else {

        if (pg_num_rows($resultado) > 0) {

            while ($dts = pg_fetch_array($resultado)) {

                $categoria = trim($dts["categoria"]);

                if ($categoria == "CAMARAS DE SEGURIDAD" || $categoria == "CAMARAS DE SEGURIDAD Y REDES") {
                    $mostrar_img = true;
                }

                $arrayDatos = array(
                    'id_tarea' => $dts["id_tarea"],
                    'documento_cliente' => $dts["documento_cliente"],
                    'cliente' => $dts["cliente"],
                    'telefono_cliente' => $dts["telefono_cliente"],
                    'direccion' => $dts["direccion"],
                    'referencia' => $dts["referencia"],
                    'contacto' => $dts["contacto"],
                    'telefono_contacto' => $dts["telefono_contacto"],
                    'categoria' => $dts["categoria"],
                    'fecha' => date("d/m/Y", strtotime($dts["fecha"])),
                    'nota_relacionada' => $dts["nota_relacionada"],
                    'imagen' => $dts["imagen_plano"],
                    'estado' => $dts["estado"],
                    'instalacion' => $dts["instalacion"],
                    'ofertas' => $dts["ofertas"],
                    'modalidad' => $dts["modalidad"],
                    'garantia' => $dts["garantia"],
                    'validez' => $dts["validez"],
                    'costo' => $dts["costo"] == null ? "0.00" : number_format($dts["costo"], 2),
                    'mostrar_img' => $mostrar_img
                );
            }

            $consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA = '$id_tarea' ORDER BY ORDERITEM, ID_DETALLE ASC";

            if (!pg_connection_busy($conexion)) {
                pg_send_query($conexion, $consulta);
            }

            $resultado = pg_get_result($conexion);
            $error1 = pg_result_error($resultado);

            if (strlen($error1) > 0) {
                echo $error1;
            } else {

                while ($dtl = pg_fetch_array($resultado)) {

                    $precio = $dtl["precio"] == null ? 0 : $dtl["precio"];
                    $cantidad = $dtl["cantidad"] == null ? 1 : $dtl["cantidad"];

                    $importe = $cantidad * $precio;

                    $arrayDetalle[] = array(
                        'id_detalle' => $dtl["id_detalle"],
                        'id_tarea' => $dtl["id_tarea"],
                        'equipo' => $dtl["equipo"],
                        'descripcion' => $dtl["descripcion"],
                        'canales' => $dtl["canales"],
                        'resolucion' => $dtl["resolucion"],
                        'lente' => $dtl["lente"],
                        'audio' => $dtl["audio"],
                        'almacenamiento' => $dtl["almacenamiento"],
                        'tamanio' => $dtl["tamanio"],
                        'puertos' => $dtl["puertos"],
                        'rackeable' => $dtl["rackeable"],
                        'cantidad' => $dtl["cantidad"],
                        'unidad_medida' => $dtl["unidad_medida"],
                        'codigo_equipo' => $dtl["codigo_equipo"],
                        'precio' => $precio,
                        'importe' => $importe,
                        'marca' => $dtl["marca"],
                        'modelo' => $dtl["modelo"],
                        'especificacion' => $dtl["especificacion"]
                    );
                }

                $arrayDatos["arrayDetalle"] = $arrayDetalle;
                // print_r($arrayDatos);
            }
        } else {

            $arrayDatos = array(
                'id_tarea' => $id_tarea,
                'documento_cliente' => "[...]",
                'cliente' => "[...]",
                'telefono_cliente' => "[...]",
                'direccion' => "[...]",
                'referencia' => "[...]",
                'contacto' => "[...]",
                'telefono_contacto' => "[...]",
                'categoria' => "[...]",
                'fecha' => "[...]",
                'nota_relacionada' => "[...]",
                'imagen' => "[...]",
                'estado' => "[...]",
                'instalacion' => "[...]",
                'ofertas' => "[...]",
                'modalidad' => $dts["modalidad"],
                'garantia' => $dts["garantia"],
                'validez' => $dts["validez"],
                'costo' => "0.00",
                'mostrar_img' => $mostrar_img
            );
        }
    }
}

//= Creación del documetno .PDF ================================================

class PDF extends FPDF
{

    function Header()
    {

        $title = "REDES - TELECOMUNICACIONES - SEGURIDAD ELECTRÓNICA ELECTRICIDAD - PCs DE ESCRITORIO - LAPTOPS - IMPRESORAS SOLUCIONES INTEGRALES EN TIC";

        $this->SetDrawColor(15, 15, 15);
        $this->SetFillColor(15, 15, 15);
        $this->Rect(0, 0, 210, 20, 'DF');
        $this->Image('../img/logo.png', 10, 3, 40);
        $this->Image('../img/marca-agua.png', 130, 100, 80);
        $this->SetFont('Ubuntu', 'B', 8.5);
        $this->SetXY(0, 8);
        $this->SetTextColor(255);

        $this->SetFont('Ubuntu', 'BI', 8);
        $this->SetDrawColor(15, 185, 185);

        $this->SetXY(110, 3);
        $this->MultiCell(90, 3, utf8_decode($title), 0, 'J');
        $this->SetLineWidth(.8);
        $this->Line(110, 13, 200, 13);

        $this->SetLineWidth(.1);
        $this->SetXY(110, 14);
        $this->SetTextColor(15, 185, 185);
        $this->SetFont('Ubuntu', 'B', 9);
        $this->MultiCell(90, 4, utf8_decode('www.next.net.pe'), 0, 'R');
    }

    function Footer()
    {

        // $this->SetTextColor(0,0,0);
        // $this->SetFont('Arial','I',8);
        // $this->SetXY(168,280);
        // $this->Cell(30, 5, utf8_decode("Pág. ").$this->PageNo().' de {nb}', 0, 1,'R');
        $this->Image('../img/reporte-footer.png', 0, 272, 210);
    }

}

function extraer_unidad($codigo_unidad)
{

    include("../supportnext2021/conexion.php");
    $consulta = "SELECT * FROM UNIDAD_MEDIDA";
    $array = array();

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if (strlen($error) > 0) {

        return $error;
    } else {

        if (pg_num_rows($resultado) > 0) {

            while ($datos = pg_fetch_array($resultado)) {

                if ($codigo_unidad == $datos["codigo_unidad"]) {
                    return $datos["unidad_medida"];
                }
            }
        } else {

            return $codigo_unidad;
        }
    }
}


$pdf = new PDF('P', 'mm', 'A4');

$pdf->AddFont('Ubuntu', '', 'Ubuntu-Regular.php'); //Regular
$pdf->AddFont('Ubuntu', 'B', 'Ubuntu-Bold.php'); //Bold
$pdf->AddFont('Ubuntu', 'I', 'Ubuntu-Italic.php'); //Italic
$pdf->AddFont('Ubuntu', 'BI', 'Ubuntu-BoldItalic.php'); //BoldItalic

$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetAutoPageBreak(true, 20);
$pdf->SetMargins(0, 0, 0);
$pdf->SetLineWidth(0.3);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(0, 0, 0);

$is_computo = false;
$posY = $pdf->GetY() + 10;
$posYCat = $posY;
$pdf->SetY($posY);


$pdf->Image('../img/marca-agua.png', 130, 100, 80);
$pdf->SetDrawColor(94, 94, 94);
$pdf->SetFillColor(94, 94, 94);
$pdf->SetLineWidth(.1);

$pdf->SetTextColor(255);


if (count($arrayDetalle) > 0) {

    foreach ($arrayDetalle as $dts) {

        if ($dts["codigo_equipo"] == "COMPU") {
            $is_computo = true;
        }
    }
}


$pdf->SetXY(0, 7);

// $id_cotizar = "";

// if ($is_computo == false) {
//     $id_cotizar = $arrayDatos["nota_relacionada"] == null || $arrayDatos["nota_relacionada"] == "" ?
//          : 
//         $arrayDatos["nota_relacionada"];
// }
$pdf->SetDrawColor(135, 135, 135);
$pdf->SetFillColor(190, 190, 190);
$pdf->SetLineWidth(.2);
$pdf->SetTextColor(0);

$pdf->SetFont('Ubuntu', '', 9);
$pdf->SetXY(10, $posY);
$pdf->MultiCell(25, 6, utf8_decode("N° Cotización"), 1, 'R');
$pdf->SetXY(35, $posY);

$pdf->SetTextColor(135, 135, 135);
$pdf->SetFont('Ubuntu', 'B', 9);
$pdf->MultiCell(30, 6, utf8_decode($arrayDatos["id_tarea"]), 1, 'R');


$pdf->SetTextColor(0);
$pdf->SetFont('Ubuntu', '', 9);
$posY = $pdf->GetY();
$pdf->SetXY(10, $posY);
$pdf->MultiCell(25, 6, utf8_decode("FECHA"), 1, 'R');
$pdf->SetXY(35, $posY);

$pdf->SetTextColor(135, 135, 135);
$pdf->SetFont('Ubuntu', 'B', 9);
$pdf->MultiCell(30, 6, utf8_decode($arrayDatos["fecha"]), 1, 'R');

$pdf->SetTextColor(0);
$posEndFecha = $pdf->GetY();

$pdf->SetXY(80, $posYCat);
$pdf->SetFont('Ubuntu', 'B', 9);
$pdf->MultiCell(120, 5, utf8_decode($arrayDatos["categoria"]), 0, 'C');

$posEndCat = $pdf->GetY();

$newPosY = $posEndFecha > $posEndCat ? $posEndFecha : $posEndCat;
$pdf->SetY($newPosY + 5);
$posY = $pdf->GetY();


$pdf->SetFont('Ubuntu', 'B', 9);
$pdf->SetXY(10, $posY);
$pdf->MultiCell(25, 5, utf8_decode("CLIENTE         :"), 0, 'L');
$pdf->SetFont('Ubuntu', '', 9);
$pdf->SetXY(35, $posY);
$pdf->MultiCell(165, 5, utf8_decode($arrayDatos["cliente"]), 0, 'L');

$pdf->SetFont('Ubuntu', 'B', 9);
$posY = $pdf->GetY();
$pdf->SetXY(10, $posY);
$pdf->MultiCell(25, 5, utf8_decode("DIRECCIÓN   :"), 0, 'L');
$pdf->SetFont('Ubuntu', '', 9);
$pdf->SetXY(35, $posY);
$pdf->MultiCell(165, 5, utf8_decode($arrayDatos["direccion"]), 0, 'L');


if ($arrayDatos["referencia"] !== "") {

    $pdf->SetFont('Ubuntu', 'B', 9);
    $posY = $pdf->GetY();
    $pdf->SetXY(10, $posY);
    $pdf->MultiCell(25, 5, utf8_decode("REFERENCIA:"), 0, 'L');
    $pdf->SetFont('Ubuntu', '', 9);
    $pdf->SetXY(35, $posY);
    $pdf->MultiCell(165, 5, utf8_decode($arrayDatos["referencia"]), 0, 'L');
}


$pdf->SetFont('Ubuntu', 'B', 10);

// if ( strlen(trim($arrayDatos["documento_cliente"])) > 8) {

//     $posY = $pdf->GetY();
//     $pdf->SetXY(12, $posY);
//     $pdf->MultiCell(25, 5, utf8_decode("Contacto :"), 0,'L');
//     $pdf->SetFont('Ubuntu','',9);
//     $pdf->SetXY(37, $posY);
//     $pdf->MultiCell(161, 5, utf8_decode($arrayDatos["contacto"]), 0,'L');

//     $pdf->SetFont('Ubuntu','B',10);
//     $pdf->SetXY(140, $posY);
//     $pdf->MultiCell(25, 5, utf8_decode("Telef./Cel. :"), 0,'L');
//     $pdf->SetFont('Ubuntu','',9);
//     $pdf->SetXY(165, $posY);
//     $h = strlen(trim($arrayDatos["telefono_contacto"])) > 15 ? 3 : 5;

//     $pdf->MultiCell(33, $h, utf8_decode($arrayDatos["telefono_contacto"]), 0,'L');

// }

$posY = $pdf->GetY() + 5;
$pdf->SetY($posY);
$posY = $pdf->GetY();

$totalProductos = 0;
$total_general = 0;


if (count($arrayDetalle) > 0) {

    if ($is_computo == false) {

        $pdf->SetFont('Ubuntu', 'B', 8);
        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(30, 6, utf8_decode("PRODUCTOS"), 1, 'C', 1);

        $pdf->SetXY(40, $posY);
        $pdf->MultiCell(25, 6, utf8_decode("MARCA"), 1, 'C', 1);

        $pdf->SetXY(65, $posY);
        $pdf->MultiCell(30, 6, utf8_decode("MODELO"), 1, 'C', 1);

        $pdf->SetXY(95, $posY);
        $pdf->MultiCell(55, 6, utf8_decode("DESCRIPCION"), 1, 'C', 1);

        $pdf->SetXY(150, $posY);
        $pdf->MultiCell(11, 6, utf8_decode("CANT."), 1, 'C', 1);

        $pdf->SetXY(160, $posY);
        $pdf->MultiCell(20, 6, utf8_decode("PRECIO"), 1, 'C', 1);

        $pdf->SetXY(180, $posY);
        $pdf->MultiCell(20, 6, utf8_decode("IMPORTE"), 1, 'C', 1);


        foreach ($arrayDetalle as $dts) {

            $codigo_equipo = $dts["codigo_equipo"];
            $marca = $dts["marca"] == null ? "" : " " . trim($dts["marca"]) . " ";
            $modelo = $dts["modelo"] == null ? "" : " " . trim($dts["modelo"]) . " ";
            $especificacion = $dts["especificacion"] == null ? "" : " " . trim($dts["especificacion"]) . " ";



            $total_general = $total_general + $dts["importe"];

            if ($codigo_equipo == "COMPU") {
            } else if ($codigo_equipo == "MOBRA") {
            } else if ($codigo_equipo !== "OTROS") {

                if ($dts["unidad_medida"] == "NIU") {
                    $unidad_medida = "UNID.";
                } else {
                    $unidad_medida = $dts["unidad_medida"];
                }

                $equipo = $dts["equipo"];
                $descripcion = $dts["descripcion"];
                $canales = $dts["canales"];
                $resolucion = $dts["resolucion"];
                $lente = $dts["lente"];
                $audio = $dts["audio"];
                $almacenamiento = $dts["almacenamiento"];
                $tamanio = $dts["tamanio"];
                $puertos = $dts["puertos"];
                $rackeable = $dts["rackeable"];
                $importe = $dts["importe"];
                $totalProductos = $totalProductos + $importe;

                if ($codigo_equipo == "CAM") {
                    $equipo = $dts["descripcion"] . " " . $resolucion . " " . $lente;
                    $descripcion = "LENTE : " . $lente .
                        ", AUDIO : " . $audio;
                } else if ($codigo_equipo == "GRABA") {
                    $equipo = $descripcion . " " . $resolucion . " " . $canales;
                    $descripcion = "CHANNELS : " . $canales;
                } else if ($codigo_equipo == "SWCAM") {
                    $equipo = $dts["equipo"] . " " . $dts["descripcion"] . " " . $puertos;
                    $descripcion .= ", PUERTOS : " . $puertos;
                } else if ($codigo_equipo == "SWRED") {
                    $descripcion .= ", PUERTOS : " . $puertos . ", RACKEABLE : " . $rackeable;
                } else if ($codigo_equipo == "GABIN") {
                    $descripcion .= ", TAMAÑO : " . $tamanio;
                } else if ($codigo_equipo == "ROUTE") {
                    $descripcion .= "";
                } else if ($codigo_equipo == "ALMAC") {
                    $equipo = "DISCO DURO " . $descripcion;
                    $descripcion = "";
                } else if ($codigo_equipo == "PROD") {
                    $equipo = $descripcion;
                    $descripcion = "";
                }

                $pdf->SetFillColor(220, 220, 220);
                $pdf->SetFont('Ubuntu', 'B', 7);
                $posY = $pdf->GetY();
               

                if ($posY  > 260) {

                    $pdf->AddPage();
                    $pdf->SetY(30);
                    $posY = $pdf->GetY();
                }

                $pdf->SetFont('Ubuntu', '', 7);
                $pdf->SetXY(95, $posY);
                $w = ceil($pdf->GetStringWidth(utf8_decode(trim($especificacion)))) + 2;
                
                if ($w > 55) {
                    $alt = ceil($w / 55) < 3 ? 5 : 4;
                    $pdf->MultiCell(55, $alt, utf8_decode(trim($especificacion)), 1, 'L');
                }
                else {
                    $pdf->MultiCell(55, 10, utf8_decode(trim($especificacion)), 1, 'L');
                }

                $height = $pdf->GetY() - $posY;
                if ($height < 10) {
                    $height = 10;
                }

                $w = ceil($pdf->GetStringWidth(utf8_decode(trim($equipo)))) + 2;
                $h = $height;

                if ($w > 30) {
                    $h = $height / 2;
                }

                $pdf->SetFont('Ubuntu', 'B', 7);
                $pdf->SetXY(10, $posY);
                $pdf->MultiCell(30, $h, utf8_decode($equipo) , 1, 'C',);
                $pdf->SetFont('Ubuntu', '', 7);

                $w = ceil($pdf->GetStringWidth(utf8_decode(trim($marca)))) + 2;
                $h = $height;

                if ($w > 25) {
                    $h = $height / 2;
                }

                $pdf->SetXY(40, $posY);
                $pdf->MultiCell(25, $h, utf8_decode(trim($marca)) , 1, 'C');

                $w = ceil($pdf->GetStringWidth(utf8_decode(trim($modelo)))) + 2;
                $h = $height;

                if ($w > 30) {
                    $h = $height / 2;
                }

                $pdf->SetXY(65, $posY);
                $pdf->MultiCell(30, $h, utf8_decode(trim($modelo)), 1, 'C');

                $pdf->SetXY(150, $posY);
                $pdf->MultiCell(10, $height, utf8_decode(floatval($dts["cantidad"])), 1, 'C');

                $pdf->SetXY(160, $posY);
                $pdf->MultiCell(20, $height, utf8_decode("S/. " . number_format($dts["precio"], 2)), 1, 'R');

                $pdf->SetXY(180, $posY);
                $pdf->MultiCell(20, $height, utf8_decode("S/. " . number_format($dts["importe"], 2)), 1, 'R');
            }
        }

        $posY = $pdf->GetY();

        if ($posY + 18  > 260) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }

        $pdf->SetFont('Ubuntu', 'B', 9);
        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(150, 8, "TOTAL EQUIPOS Y PARTES ", 0, 'L');
        $pdf->SetXY(160, $posY);
        $pdf->MultiCell(40, 8, "S/. " . number_format($totalProductos, 2), 0, 'R');
    }
}

$pdf->SetFillColor(190, 190, 190);
$pdf->SetFont('Ubuntu', 'B', 9);
//CALCULAMOS Y EN REFERENCIA SI ALCANZA LA TABLA CON TITLE , HEADER Y UNA FILA EN LA PRIMERA HOJA
// Y = GETY + MARGIN TOP + (ALTO TITLE + ALTO HEADER + ALTO DE 1 FILA)
//Y= GETY + 5 + 18
$posY = $pdf->GetY() + 5;

if ($posY + 18  > 260) {

    $pdf->AddPage();
    $pdf->SetY(30);
    $posY = $pdf->GetY();
}


$hc = array(10, 120, 20, 20, 20);

if ($is_computo == false) {

    $pdf->SetXY(10, $posY);
    $pdf->MultiCell(190, 6, utf8_decode("MATERIALES Y ACCESORIOS"), 0, 'L', 0);

    $pdf->SetFont('Ubuntu', 'B', 8);
    $posY = $pdf->GetY();

    $pdf->SetXY(10, $posY);
    $pdf->MultiCell($hc[0], 6, utf8_decode("ITEM"), 1, 'C', 1);
    $pdf->SetXY(10 + $hc[0], $posY);
    $pdf->MultiCell($hc[1], 6, utf8_decode("DESCRIPCIÓN"), 1, 'C', 1);
    $pdf->SetXY(10 + $hc[0] + $hc[1], $posY);
    $pdf->MultiCell($hc[2], 6, utf8_decode("CANT."), 1, 'C', 1);
    $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2], $posY);
    $pdf->MultiCell($hc[3], 6, utf8_decode("PRECIO"), 1, 'C', 1);
    $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2] + $hc[3], $posY);
    $pdf->MultiCell($hc[4], 6, utf8_decode("IMPORTE"), 1, 'C', 1);
}


$pdf->SetFont('Ubuntu', '', 6);
$totalOtros = 0;
$instalacion = "";
$costo_inst = 0;


if (count($arrayDetalle) > 0) {

    $item = 1;

    foreach ($arrayDetalle as $dto) {

        $posY = $pdf->GetY();
        $pdf->SetFont('Ubuntu', '', 6);

        if ($posY  > 260) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }

        $codigo_equipo = $dto["codigo_equipo"];

        if ($codigo_equipo == "OTROS") {

            $totalOtros = $totalOtros + $dto["importe"];

            $um = $dto["unidad_medida"] == null ? "" : trim($dto["unidad_medida"]);

            $unidad_medida = extraer_unidad($um);

            $pdf->SetXY(10, $posY);
            $pdf->MultiCell($hc[0], 6, $item, 1, 'C');

            $pdf->SetFont('Ubuntu', '', 6);
            $pdf->SetXY(10 + $hc[0], $posY);
            $pdf->MultiCell($hc[1], 6, utf8_decode($dto["descripcion"]), 1, 'L');

            $pdf->SetXY(10 + $hc[0] + $hc[1], $posY);
            $pdf->MultiCell($hc[2], 6, utf8_decode(number_format($dto["cantidad"], 1) . " " . $unidad_medida), 1, 'C');

            $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2], $posY);
            $pdf->MultiCell($hc[3], 6, utf8_decode("S/. " . number_format($dto["precio"], 2)), 1, 'R');

            $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2] + $hc[3], $posY);
            $pdf->MultiCell($hc[4], 6, utf8_decode("S/. " . number_format($dto["importe"], 2)), 1, 'R');
            $item++;
        } else if ($codigo_equipo == "COMPU") {

            $pdf->SetFont('Ubuntu', 'B', 9);
            $pdf->SetXY(10, $posY);
            $pdf->MultiCell(190, 6, utf8_decode("COMPUTO"), 0, 'L', 0);

            $pdf->SetFont('Ubuntu', '', 8);
            $posY = $pdf->GetY();
            $pdf->SetXY(15, $posY);
            $pdf->MultiCell(185, 5, utf8_decode($dto["descripcion"]), 0, 'J');

            $pdf->SetFont('Ubuntu', '', 9);
            $posY = $pdf->GetY();
            $pdf->SetXY(15, $posY);
            $pdf->MultiCell(30, 10, utf8_decode("S/. " . number_format($dto["importe"], 2)), 0, 'L');
        } else if ($codigo_equipo == "MOBRA") {

            $instalacion = trim($dto["descripcion"]);
            $costo_inst = ($dto["precio"]);
        }
    }

    if ($is_computo == false) {

        $posY = $pdf->GetY();

        if ($posY + 18  > 260) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }


        $pdf->SetFont('Ubuntu', 'B', 9);

        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(150, 8, "TOTAL MATERIALES Y ACCESORIOS ", 0, 'L');

        $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2], $posY);
        $pdf->MultiCell($hc[3] + $hc[4], 6, "S/. " . number_format($totalOtros, 2), 0, 'R');
    }

    if ($is_computo == false) {

        $posY = $pdf->GetY() + 5;
        $pdf->SetFont('Ubuntu', 'B', 9);

        if ($posY + 18  > 260) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }

        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(190, 6, utf8_decode("INSTALACION Y CONFIGURACIÓN"), 0, 'L', 0);

        $pdf->SetFont('Ubuntu', '', 8);
        $posY = $pdf->GetY();

        $posIMO = $posY;

        if ($instalacion !== "") {

            $pdf->SetXY(15, $posY);
            $pdf->MultiCell($hc[0] + $hc[1], 4, utf8_decode(strtoupper(($instalacion))), 0, 'J', 0);

            $hIMO = $pdf->GetY() - $posIMO;
            $pdf->SetXY(10 + $hc[0] + $hc[1] + $hc[2], $posIMO);
            $pdf->SetFont('Ubuntu', 'B', 9);
            $pdf->MultiCell($hc[3] + $hc[4], $hIMO, utf8_decode("S/. " . number_format($costo_inst, 2)), 0, 'R', 0);
        }


        $posY = $pdf->GetY() + 5;
        $pdf->SetFont('Ubuntu', 'B', 10);

        if ($posY + 18  > 260) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }

        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(160, 6, utf8_decode("TOTAL DE LA PROFORMA"), 0, 'L', 0);
        $pdf->SetXY(170, $posY);
        $pdf->MultiCell(30, 6, utf8_decode("S/. " . number_format($total_general, 2)), 0, 'R', 0);
    }
}

if ($is_computo == false) {
    $posY = $pdf->GetY() + 5;

    if ($posY  > 260) {

        $pdf->AddPage();
        $pdf->SetY(30);
        $posY = $pdf->GetY();
    }


    if ($arrayDatos["ofertas"] == null || $arrayDatos["ofertas"] == "") {
    } else {

        $pdf->SetDrawColor(135, 135, 135);
        $pdf->SetLineWidth(.2);

        $pdf->SetFont('Ubuntu', 'B', 9);
        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(190, 6, utf8_decode("OFERTAS"), 1, 'C', 1);


        $pdf->SetFont('Ubuntu', '', 8);
        $pdf->SetTextColor(15, 185, 185);
        $posY = $pdf->GetY();
        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(190, 5, utf8_decode($arrayDatos["ofertas"]), 1, 'C');
        $pdf->SetTextColor(0, 0, 0);
    }

    $posY = $pdf->GetY() + 5;

    if ($posY  > 260) {

        $pdf->AddPage();
        $pdf->SetY(30);
        $posY = $pdf->GetY();
    }

    $pdf->SetFont('Ubuntu', 'B', 9);
    $pdf->SetXY(10, $posY);
    $pdf->MultiCell(60, 6, utf8_decode("CONDICIONES COMERIALES :"), 0, 'L');
    $pdf->SetXY(70, $posY);
    $pdf->SetFont('Ubuntu', '', 9);
    $pdf->MultiCell(130, 6, utf8_decode("Modalidad de Pago: " . $arrayDatos["modalidad"]), 0, 'L');

    $pdf->SetFont('Ubuntu', 'B', 14);
    $posY = $pdf->GetY() + 5;
    $posYGar = $posY;
    $pdf->SetXY(10, $posY);
    $pdf->MultiCell(60, 6, utf8_decode("GARANTÍA :"), 0, 'L');

    $pdf->SetLineWidth(.5);
    $pdf->Line(10, $posY, 38, $posY);
    $pdf->Line(10, $posY + 5.5, 38, $posY + 5.5);
    $pdf->SetLineWidth(.2);

    $pdf->SetFont('Ubuntu', '', 7);
    $posY = $pdf->GetY();
    $pdf->SetXY(10, $posY);
    $pdf->MultiCell(55, 4, utf8_decode($arrayDatos["validez"]), 0, 'L');


    $pdf->SetFont('Ubuntu', 'B', 8);
    $pdf->SetY($posYGar);
    $posY = $pdf->GetY();
    $pdf->SetXY(70, $posY);
    $pdf->MultiCell(130, 5, utf8_decode($arrayDatos["garantia"]), 0, 'L');

    // $posY = $pdf->GetY() + 5;

    // if ( $posY  > 260) {

    //     $pdf->AddPage();
    //     $pdf->SetY(30);
    //     $posY = $pdf->GetY();
    // }

    // $pdf->SetFont('Ubuntu','B',10);
    // $pdf->SetXY(10, $posY);
    // $pdf->MultiCell(190, 6, utf8_decode(".:. PROFORMA VÁLIDA POR 7 DÍAS"), 0, 'L');
}


$widthImage = 120;
$heightImage = 5;

if ($arrayDatos["mostrar_img"] == true) {

    if (file_exists("../plano_camaras/" . $arrayDatos["imagen"] . ".jpg")) {

        $imgSize = getimagesize("../plano_camaras/" . $arrayDatos["imagen"] . ".jpg");
        $widthIMG = $imgSize[0];
        $heightIMG = $imgSize[1];

        if ($widthIMG >  $heightIMG) {
            $posX = 40;
            $widthImage = 120;
            $heightImage = 80;
        } else if ($heightIMG > $widthIMG) {
            $posX = 60;
            $widthImage = 80;
            $heightImage = 110;
        } else {

            $posX = 50;
            $widthImage = 100;
            $heightImage = 100;
        }

        $pdf->SetFont('Ubuntu', 'B', 10);
        $posY = $pdf->GetY() + 5;

        //Y = POSY + ALTO TITLE + ALTO IMAGEN
        if (($posY + 6 + $heightImage) > 265) {

            $pdf->AddPage();
            $pdf->SetY(30);
            $posY = $pdf->GetY();
        }

        $pdf->SetXY(10, $posY);
        $pdf->MultiCell(190, 6, utf8_decode(".:. CROQUIS DE UBICACIÓN DE CÁMARAS"), 0, 'L');

        $posY = $pdf->GetY();
        $pdf->Image("../plano_camaras/" . $arrayDatos["imagen"] . ".jpg", $posX, $posY + 2, $widthImage, $heightImage);
    }


    // if ( file_exists( "../plano_camaras/". $arrayDatos["imagen"].".jpg" )) {
    // }

}


$pdf->SetTitle("Next Technologies - Imprimir Toma Pedidos", true);
$pdf->SetAuthor("NEXT TECHNOLOGIES E.I.R.L", true);
$pdf->SetCreator("NEXT TECHNOLOGIES E.I.R.L", true);

$pdf->Output();
