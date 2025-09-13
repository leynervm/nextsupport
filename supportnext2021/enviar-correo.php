<?php

// include("conexion.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$tabla = '';

if (isset($_SESSION['id_usuario'])) {

    $id_usuario = $_SESSION['id_usuario'];

    if (time() - $_SESSION['next_time'] > $tiempo_session) {
        session_unset();
        session_destroy();
        $json = array('success' => "login");
        echo json_encode($json);
        die();
    } else {

        $_SESSION['next_time'] = time();
    }
} else {
    session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


if (isset($_POST["correo"])) {

    $correo = $_POST["correo"];
    $fileXML = $_POST["fileXML"];
    $code = substr($fileXML, 12, 2);
    $serie = substr($fileXML, -13);
    $filename = $serie . ".xml";
    $ruta = "";
    $rutaCDR = "../facturacion/CDR/";
    $messagge = "</br>Documentos Anexados :";
    

    if ($code == "01") {
        $ruta = "../facturacion/facturas-firmadas/";
    } else if ($code == "03") {
        $ruta = "../facturacion/boletas-firmadas/";
    } else {
        $ruta = "../facturacion/nota-credito/firmadas/";
    }

    $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA = '$serie'";
    $ejecutar = pg_query($conexion, $consulta);
    $datos = pg_fetch_object($ejecutar);

    if ( pg_num_rows($ejecutar) > 0) {

        $detalle = array();
        $gravado = number_format($datos->gravado,2);
        $exonerado = number_format($datos->exonerado,2);
        $igv = number_format($datos->total_igv,2);
        $total = number_format($datos->importe_total,2);
        $fecha = date("d/m/Y", strtotime($datos->fecha_emision));
        $texto_dni_ruc = trim(strlen($datos->documento_cliente)) == 8 ? 'DOC.NACIONAL DE IDENTIDAD (DNI)' : 'REG.UNICO DE CONTRIBUYENTES (RUC)';
        $documento_modifica = "";

        if ( $datos->codigo_documento == "07") {
            $documento_modifica.= "<h4 class='p-4 m-3 text-md color-dark'>DOCUMENTO QUE MODIFICA: $datos->referencia</h4>";
        }

        $obj = new privilegios();
    	$detalle = $obj->detalleDocumentacion($datos->serie_completa);
        $detalleStr = "";
        
        if ($datos->estado == "1") {

            $json =  array('success' => false, 'mensaje' => 'No se puede enviar correo, Documento Electrónico se encuentra anulado');
       
        } 
        else {

            $mail = new PHPMailer(true);

            try {

                //Server settings
                // $mail->SMTPDebug = SMTP::DEBUG_SERVER;     //Enable verbose debug output
                $mail->isSMTP();               //Send using SMTP
                $mail->Host       = 'smtp.gmail.com'; //smtp.gmail.com     //Set the SMTP server to send through
                $mail->SMTPAuth   = true;       //Enable SMTP authentication
                $mail->Username   = 'leynervega49@gmail.com';    //SMTP username
                $mail->Password   = 'vtjt jdls whxk ggvr';  //wajynisyuvevzddm
                // $mail->SMTPSecure = "tls";
                $mail->Port       = 587;      //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                //Recipients
                $mail->setFrom('leynervega49@next.net.pe', 'NEXT TECHNOLOGIES');
                $mail->addAddress($correo);     //Add a recipient

                //Attachments

                if (file_exists($ruta . $fileXML . '.xml')) {
                    $messagge .= "</br>". $filename;
                    $mail->addAttachment($ruta . $fileXML . '.xml', $filename);
                }

                if (file_exists($rutaCDR . 'R-' . $fileXML . '.xml')) {
                    $messagge .= "</br>R-" . $filename;
                    $mail->addAttachment($rutaCDR . 'R-' . $fileXML . '.xml', 'R-' . $filename);    //Optional name
                }

                //Content
                $mail->isHTML(true);                                  //Set email format to HTML
                $mail->Subject = 'Resumen del comprobante ' . $datos->serie_completa;
                // $mail->Body    = "Notificación de envío de de documentos para la $datos->documento: <b>$datos->serie_completa</b>, con RUC:<b>$datos->documento_cliente</b> - <b>$datos->razon_social_cliente</b>";

                $mail->Body    = "
                <!DOCTYPE html>
                <html lang='es'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Mensaje</title>
                    <style>
                    body {
                        width: 100%;
                        background-color: #ffffff;
                        margin: 0;
                        padding: 0;
                        font-family: 'Ubuntu';
                        
                    }
            
                    .color-next {
                        color:#0FB9B9;
                    }

                    .text-sm {
                        font-size: 10px;
                    }

                    .text-md {
                        font-size: 12px;
                    }

                    .color-dark {
                        color:#606060;
                    }
                    
                
                    table {
                        border-collapse: collapse;
                    }
                    
                    td#logo {
                        margin: 0 auto;
                    }
                    
                    img {
                        border: none;
                        display: block;
                    }
                
                    a.blue-btn {
                        display: inline-block;
                        margin-bottom: 34px;
                        border: 1px solid #0FB9B9;
                        padding: 11px 38px;
                        font-size: 12px;
                        font-weight: bold;
                        color: #0FB9B9;
                        text-decoration: none;
                        text-align: center;
                    }
                    
                    a.blue-btn:hover {
                        background-color: #0FB9B9;
                        color: #fff;
                    }
                    
                    .border-complete {
                        border-top: 1px solid #dadada;
                        border-left: 1px solid #dadada;
                        border-right: 1px solid #dadada;
                    }
                    
                    .border-lr {
                        border-left: 1px solid #dadada;
                        border-right: 1px solid #dadada;
                    }
                    
                    #banner-txt {
                        color: #fff;
                        padding: 15px 32px 0px 32px;
                        font-size: 13px;
                        text-align: center;
                    }
                    
                    h2#coupons {
                        color: #0FB9B9;
                        text-align: center;
                        margin-top: 30px;
                    }
                
                    p#coupons {
                        color: #AAA;
                        text-align: center;
                        font-size: 12px;
                        text-align: justify;
                        padding: 0 32px;
                    }

                    .p-4 {
                        padding: 0 12px;
                    }

                    .m-3 {
                        margin:3px 0;
                    }

                    .mt-6 {
                        margin-top:9px;
                    }

                    .tex-left {
                        text-align:left;
                    }

                    .tex-center {
                        text-align:center;
                    }

                    
                    #socials {
                        padding-top: 12px;
                    }
                    
                    p#footer-txt {
                        text-align: center;
                        color: #FFF;
                        font-size: 10px;
                        padding: 0 32px;
                    }
                
                    #social-icons {
                        width: 28%;
                    }
            
                    .flex {
                        display:flex;
                        gap:10px;
                        align-items:center;
                        justify-content:space-between;
                        align-content:space-around;
                    }
                    
                    .flex a {
                        padding:8px;
                        background: transparent;
                        border:1px solid #FFF;
                        display:block;
                        width:20px;
                        height:20px;
                        border-radius:50%;
                        text-align:center;   
                        color:#FFF;
                        font-weight:bold;
                    }
                
                    @media only screen and (max-width: 640px) {
                        body[yahoo] .deviceWidth {
                        width: 440px!important;
                        padding: 0;
                        }
                        body[yahoo] .center {
                        text-align: center!important;
                        }
                        #social-icons {
                        width: 40%;
                        }
                    }
                
                    @media only screen and (max-width: 479px) {
                        body[yahoo] .deviceWidth {
                        width: 280px!important;
                        padding: 0;
                        }
                        body[yahoo] .center {
                        text-align: center!important;
                        }
                        #social-icons {
                        width: 60%;
                        }
                    }
                </style>
                </head>
                <body leftmargin='0' topmargin='0' marginwidth='0' marginheight='0' yahoo='fix'>

                    <table width='100%' border='0' cellpadding='0' cellspacing='0' align='center'>
                        <tr>
                            <td style='text-align: left;'>
                                <h4 class='color-next p-4'>Resumen del comprobante <b>$datos->serie_completa</b> - ( $datos->documento )</h4>
                            </td>
                        </tr>
                    </table>

                    <table width='100%' border='0' cellpadding='0' cellspacing='0' align='center'>

                        <table width='400' border='0' cellpadding='0' cellspacing='0' align='center' class='border-complete deviceWidth' bgcolor='#FFF'>
                            
                            <tr>
                                <td id='logo' align='center'>
                                    <img src='https://next.net.pe/img/login.png' alt='' border='0' />
                                </td>
                            </tr>
                        </table>

                        <table width='400' border='0' cellpadding='0' cellspacing='0' align='center' class='border-lr deviceWidth' bgcolor='#fff'>
                            <tr>
                                <td style='text-align: center;'>
                                    <h3 class='p-4 color-dark'>NEXT TECHNOLOGIES E.I.R.L.</h3>
                                    <p class='p-4 m-3 mt-6 text-sm color-dark'>20538954099</p>
                                    <p class='p-4 m-3 text-sm color-dark'>CAL.ZARUMILLA NRO. 1375 SECTOR PUEBLO NUEVO
                                    CAJAMARCA - JAEN - JAEN</p>
                                    <p class='p-4 m-3 text-sm color-dark'>TELEF. : 984641828</p>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: center;'>
                                    <h3 class='m-3 color-dark'>$datos->documento ELECTRÓNICA</h3>
                                    <h4 class='mt-6 color-dark'>$datos->serie_completa</h4>
                                </td>
                            </tr>
                            <tr>
                                <td style='text-align: left;'>
                                    <h4 class='p-4 m-3 text-md color-dark'>FECHA EMISIÓN: $fecha</h4>
                                    <h4 class='p-4 m-3 text-md color-dark'>CLIENTE: $datos->razon_social_cliente</h4>
                                    <h4 class='p-4 m-3 text-md color-dark'>TIPO Y N° DOC. : $texto_dni_ruc</h4>
                                    <h4 class='p-4 m-3 text-md color-dark'>$datos->documento_cliente</h4>
                                    <h4 class='p-4 m-3 text-md color-dark'>DIRECCION: $datos->direccion_cliente</h4>
                                    <h4 class='p-4 m-3 text-md color-dark'>FORMA DE PAGO: $datos->tipo_pago</h4>$documento_modifica
                                </td>
                            </tr>
                        </table>

                        <table width='400' border='0' cellpadding='0' cellspacing='0' align='center' class='border-lr deviceWidth' bgcolor='#fff'>
                            <tr>
                                <td width='30' class='color-dark text-sm p-4' style='text-align: center;'>CANT.</td>
                                <td class='color-dark text-sm p-4 m-3' style='text-align: center;'>DESCRIPCIÓN</td>
                                <td class='color-dark text-sm p-4 m-3' style='text-align: right;'>PRECIO</td>
                                <td class='color-dark text-sm p-4 m-3' style='text-align: right;'>IMPORTE</td>
                            </tr>";

                        if (count($detalle) > 0) {

                            foreach ($detalle as $d) {

                                $cantidad = floatval($d["cantidad"]);
                                $descripcion = $d["descripcion"];
                                $precio = number_format($d["precio"],2);
                                $importe = number_format($d["importe_item"],2);

                                $mail->Body.="
                                <tr>
                                    <td class='color-dark text-sm p-4 m-3' style='text-align: center;'>$cantidad</td>
                                    <td class='color-dark text-sm p-4 m-3' style='text-align: justify;'>$descripcion</td>
                                    <td class='color-dark text-sm p-4 m-3' style='text-align: right;'>$precio</td>
                                    <td class='color-dark text-sm p-4 m-3' style='text-align: right;'>$importe</td>
                                </tr>";
                            }
                
                        }
                            
                        $mail->Body.="</table>

                        <table width='400' border='0' cellpadding='0' cellspacing='0' align='center' class='border-lr deviceWidth' bgcolor='#fff'>
                            
                            <tr>
                                <td style='text-align: right;'>
                                    <h4 class='p-4 m-3 mt-6 text-md color-dark'>TOTAL S/. : $total</h4>
                                    <h4 class='p-4 m-3 mt-6 text-md color-dark'>OP. GRAVADA S/. : $gravado</h4>
                                    <h4 class='p-4 m-3 mt-6 text-md color-dark'>OP. EXONERADAS S/. : $exonerado</h4>
                                    <h4 class='p-4 m-3 mt-6 text-md color-dark'>I.G.V S/. : $igv</h4>
                                    <h4 class='p-4 m-3 mt-6 text-md color-dark'>IMPORTE TOTAL S/. : $total</h4>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: center;'>
                                    <h4 class='p-4 text-md color-dark'>SON :$datos->leyenda</h4>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: justify;'>
                                    <p class='p-4 text-sm color-dark'>Representación impresa del comprobante de venta electrónico,
                                    este puede ser consultado en www.sunat.gob.pe. Autorizado
                                    mediante resolución N° 155-2017/Sunat.</p>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: center;'>
                                    <h5 class='p-4 text-md color-dark'>BIENES TRANSFERIDOS EN LA AMAZONIA PARA SER
                                    CONSUMIDOS EN LA MISMA Y/O SERVICIOS PRESTADOS
                                    EN LA AMAZONIA.</h5>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: justify;'>
                                    <p class='p-4 text-sm color-dark'>Estimado cliente, no hay devolución de dinero. Todo cambio de
                                    mercadería solo podrá realizarse dentro de las 48 horas, previa
                                    presentacion del comprobante.</p>
                                </td>
                            </tr>

                            <tr>
                                <td style='text-align: center;'>
                                    <h5 class='p-4 m-3 text-md color-dark'>www.next.net.pe</h5>
                                    <h5 class='p-4 m-3 text-md color-dark'>GRACIAS POR SU COMPRA</h5>
                                    <a href='www.next.net.pe' class='blue-btn m-3 mt-6' align='center'>VISITANOS</a>
                                </td>
                            </tr>

                        </table>


                        <table width='400' border='0' cellpadding='0' cellspacing='0' align='center' class='border-lr deviceWidth' bgcolor='#000'>
                            <tr>
                                <td style='text-align: center;'>
                                    <p id='footer-txt'><b>© Next Technologies EIRL 2012 - Todos los derechos reservados.
                                    </p>
                                </td>
                            </tr>
                        </table>

                    </table>
                    </body>

                </html>";
                // $mail->AltBody = 'Texto desde Altbody';


                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64';
                $mail->setLanguage('es', '../phpmailer/language/phpmailer.lang-es.php');

                $mail->send();

                $json =  array('success' => true, 'mensaje' => 'El mensaje se envió correctamente a : ' . $correo .$messagge);

                // echo 'Message has been sent';
            } catch (Exception $e) {
                // echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                $json =  array('success' => false, 'mensaje' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            }
        }
    }
    else {

        $json =  array('success' => false, 'mensaje' => 'No se encontraron registros para enviar');
    
    }

    echo json_encode($json);
}
