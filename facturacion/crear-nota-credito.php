<?php

include("../supportnext2021/conexion.php");
require dirname(__FILE__) . '/robrichards/src/xmlseclibs.php';
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecurityKey;
date_default_timezone_set("America/Lima");
session_start();
$json = array();
$cabecera = array();
// ini_set('display_errors', 0);
// ini_set('display_startup_errors', 0);
// error_reporting(E_ALL);

if (isset($_SESSION['usuario_next21'])) {

    if (time() - $_SESSION['next_time'] > $tiempo_session) {
        session_unset();
        session_destroy();
        $json = array('success' => "login");
        echo json_encode($json);
        die();
    }
    else{
        
        $_SESSION['next_time'] = time();

        if ($_POST['serie']) {

            $empresa = array();
            $detalle = array();
            $numSerieCredito = extraerSerie();

            $serie = ($_POST['serie']);
            $codNotaCred = ($_POST['codNotaCred']);
            $descNotaCred = ($_POST['descNotaCred']);
            
            $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA ='$serie'";
            $ejecutar = pg_query($conexion,$consulta);

            if (!$ejecutar) {
                $json = array('success'=>1);
                die();
            }
            else{
                if (pg_num_rows($ejecutar) > 0) {

                    $data = pg_fetch_row($ejecutar);
                    $codDocumentoIdentidad = trim(strlen($data[8])) == 8 ? '1' : '6';
                    $serieNotaCredito = trim($data[1]) == '01' ? 'FC02' : 'BC02';

                    $cabecera[] = array(
                        'serieCompleta' => $data[0],
                        'codDocumento' => $data[1],
                        'documento' => $data[2],                 
                        'fecha' => $data[3],
                        'hora' => $data[4],
                        'rucEmisor' => $data[5],
                        'serie' => $data[6],
                        'numeroComprobante' => $data[7],
                        'cliente' => $data[8],
                        'nombresCliente' => $data[9],
                        'codDocumentoIdentidad' => $codDocumentoIdentidad,
                        'gravado' => number_format($data[10],2,'.',''),
                        'exonerado' => number_format($data[11],2,'.',''),
                        'totalIgv' => number_format($data[12],2,'.',''),
                        'importeTotal' => number_format($data[13],2,'.',''),
                        'leyenda' => $data[14],
                        'moneda' => $data[15],
                        'igv' => $data[16],
                        'estado' => $data[17],
                        'referencia' => $data[18],
                        'tipoPago' => $data[20],
                        'tributo' =>  $data[23],
                        'nombreTributo' => $data[24],
                        'codTributo' => $data[25],
                        'abrevTributo' => $data[26],
                        'otrosCargos' => number_format($data[27],2,'.',''),
                        'descuentosTotal' => number_format($data[28],2,'.',''),
                        'direccionCliente' => $data[29],
                        'serieCompletaNota' => $serieNotaCredito.'-'.$numSerieCredito,
                        'soloSerieNota' => $serieNotaCredito,
                        'soloNumeroNota' => $numSerieCredito
                    );
                   
                    $empresa = datosEmpresa($data[5]);
                    $detalle = detalleDocumento($data[0],$cabecera);
                    
                   
                    // echo json_encode($recorrido);
                    crear_xml($empresa,$cabecera,$detalle,$codNotaCred,$descNotaCred);
                        
                }
            }
        }
    }
}
else{
    session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}


function datosEmpresa($ruc){
    include("../supportnext2021/conexion.php");
    $consulta = "SELECT * FROM INFORMACION_EMPRESA WHERE RUC ='$ruc'";
    $ejecutar = pg_query($conexion,$consulta);
    $empresa = array();

    if (!$ejecutar) {
        $json = array('success'=>1);
        die();
    }
    else{
        if (pg_num_rows($ejecutar) > 0) {

            $data = pg_fetch_row($ejecutar);
            $empresa[] = array(
                'ruc' => $data[0],
                'nomRazSoc' => $data[1],
                'propietario' => $data[2],
                'documentoPropietario' => $data[3],
                'direccion' => $data[4],
                'urbanizacion' => $data[5],
                'departamento' => $data[6],
                'provincia' => $data[7],
                'distrito' => $data[8],
                'ubigeo' => $data[9],
                'codigoPais' => $data[10],
                'telefono' => $data[11],
                'correo' => $data[12],
                'sitioWeb' => $data[13]
            );
        }
    }
    return $empresa;
}

function detalleDocumento($serie,$cabecera){
    include("../supportnext2021/conexion.php");
    $consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA ='$serie'";
    $ejecutar = pg_query($conexion,$consulta);
    $detalle = array();

    if (!$ejecutar) {
        $json = array('succes'=> 1);
        die();
    }
    else{
        if (pg_num_rows($ejecutar) > 0) {
            while ($datos = pg_fetch_array($ejecutar)) {
                $detalle[] = array(
                    'idProducto' => $datos[0],
                    'serie_completa' => $datos[1],
                    'item' => $datos[2],
                    'unid_medida' => trim($datos[3]),
                    'descripcion' => trim($datos[4]),
                    'cantidad' => number_format($datos[5],0,'.',''),        
                    'precio' => number_format($datos[6],2,'.',''),
                    'importe' => number_format($datos[7],2,'.',''),
                    'codProducto' => trim($datos[8]),
                    'codAfectIgvProducto' => $datos[9],
                    'codigo_producto' => trim($datos[10]),
                    'igvItem' => number_format($datos[11],2,'.',''),
                    'moneda' => $cabecera[0]["moneda"],
                    'tributo' => trim($datos[12]), //EXO IGV
                    'nombreTributo' => trim($datos[13]), //VAT
                    'codTributo' => trim($datos[14]), // 9997
                    'abrevTributo' => trim($datos[15]), //E S
                    'percent' => floatval($datos[16])
                );
            }
        }
    }
    return $detalle;
}

function extraerSerie(){
    include("../supportnext2021/conexion.php");
    $consulta = "SELECT MAX(NUMERO_COMPROBANTE) FROM DOCUMENTACION_SOPORTE WHERE CODIGO_DOCUMENTO ='07'";
    $ejecutar = pg_query($conexion,$consulta);

    if (!$ejecutar) {
        $json = array('succes'=> 1);
        die();
    }
    else{
        $data = pg_fetch_row($ejecutar);                              
        if ($data[0]!==null) {            
            $numeracion = "A".$data[0];
            $numeracion++;
            $numeracion = substr($numeracion, 1,8);
            $numeracion = trim($numeracion);                                  
        }
        else{
            $numeracion = "00000001";
        }
    }
    return $numeracion;
}


function crear_xml($empresa,$cabecera,$detalle,$codNotaCred,$descNotaCred){

    $hora = date("H:i:s");
    $fecha = date("Y-m-d");

    header('Content-Type: text/html; charset=UTF-8');
    $xml = new DomDocument('1.0', "UTF-8");
    // $xml->standalone = false;
    $xml->preserveWhiteSpace = false;

    $DespatchAdvice = $xml->createElement('CreditNote');
    $DespatchAdvice = $xml->appendChild($DespatchAdvice);

    // Set the attributes.
    $DespatchAdvice->setAttribute('xmlns', 'urn:oasis:names:specification:ubl:schema:xsd:CreditNote-2');
    $DespatchAdvice->setAttribute('xmlns:cac', "urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2");
    $DespatchAdvice->setAttribute('xmlns:cbc', "urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2");
    $DespatchAdvice->setAttribute('xmlns:ccts', "urn:un:unece:uncefact:documentation:2");
    $DespatchAdvice->setAttribute('xmlns:ds', "http://www.w3.org/2000/09/xmldsig#");
    $DespatchAdvice->setAttribute('xmlns:ext', "urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2");
    $DespatchAdvice->setAttribute('xmlns:qdt', "urn:oasis:names:specification:ubl:schema:xsd:QualifiedDatatypes-2");
    $DespatchAdvice->setAttribute('xmlns:sac', "urn:sunat:names:specification:ubl:peru:schema:xsd:SunatAggregateComponents-1");
    $DespatchAdvice->setAttribute('xmlns:udt', "urn:un:unece:uncefact:data:specification:UnqualifiedDataTypesSchemaModule:2");
    $DespatchAdvice->setAttribute('xmlns:xsi', "http://www.w3.org/2001/XMLSchema-instance");
    $DespatchAdvice->setAttribute('xsi:schemaLocation', "urn:oasis:names:specification:ubl:schema:xsd:CreditNote-2 ../../../Proyecto%20OSE/UBL/2.1/maindoc/UBL-CreditNote-2.1.xsd");

    $UBLExtension = $xml->createElement('ext:UBLExtensions');
    $UBLExtension = $DespatchAdvice->appendChild($UBLExtension);
                
    $ext = $xml->createElement('ext:UBLExtension');
    $ext = $UBLExtension->appendChild($ext);

    $contents = $xml->createElement('ext:ExtensionContent');
    $contents = $ext->appendChild($contents);

    // DATOS DEL RECEPTOR DE LA MERCADERIA
    foreach ($cabecera as $dato) {
        // $serie = $dato["codigo_documento"] === '01' ? 'FC02' : 'BC02';

        $cbc = $xml->createElement('cbc:UBLVersionID', '2.1');
        $cbc = $DespatchAdvice->appendChild($cbc);

        $cbc = $xml->createElement('cbc:CustomizationID', '2.0');
        $cbc = $DespatchAdvice->appendChild($cbc);
        // $cbc->setAttribute('schemeAgencyName', 'PE:SUNAT');

        $cbc = $xml->createElement('cbc:ID', $dato["serieCompletaNota"]);
        $cbc = $DespatchAdvice->appendChild($cbc);

        $cbc = $xml->createElement('cbc:IssueDate', $fecha);
        $cbc = $DespatchAdvice->appendChild($cbc);

        $cbc = $xml->createElement('cbc:IssueTime', $hora);
        $cbc = $DespatchAdvice->appendChild($cbc);

        $DocumentCurrencyCode = $xml->createElement('cbc:DocumentCurrencyCode', $dato["moneda"]);
        $DocumentCurrencyCode = $DespatchAdvice->appendChild($DocumentCurrencyCode);

        $DiscrepancyResponse = $xml->createElement('cac:DiscrepancyResponse');
        $DiscrepancyResponse = $DespatchAdvice->appendChild($DiscrepancyResponse);

        $ReferenceID = $xml->createElement('cbc:ReferenceID',$dato["serieCompleta"]);
        $ReferenceID = $DiscrepancyResponse->appendChild($ReferenceID);

        $ResponseCode = $xml->createElement('cbc:ResponseCode',$codNotaCred);
        $ResponseCode = $DiscrepancyResponse->appendChild($ResponseCode);
       

        $Description = $xml->createElement('cbc:Description');
        $Description->appendChild($xml->createCDATASection($descNotaCred)); 
        $Description = $DiscrepancyResponse->appendChild($Description);

        $BillingReference = $xml->createElement('cac:BillingReference');
        $BillingReference = $DespatchAdvice->appendChild($BillingReference);

        $InvoiceDocumentReference = $xml->createElement('cac:InvoiceDocumentReference');
        $InvoiceDocumentReference = $BillingReference->appendChild($InvoiceDocumentReference);

        $ID = $xml->createElement('cbc:ID', $dato["serieCompleta"]);
        $ID = $InvoiceDocumentReference->appendChild($ID);

        $DocumentTypeCode = $xml->createElement('cbc:DocumentTypeCode',$dato["codDocumento"]);
        $DocumentTypeCode = $InvoiceDocumentReference->appendChild($DocumentTypeCode);
 
        $signature = $xml->createElement('cac:Signature');
        $signature = $DespatchAdvice->appendChild($signature);

        $cbc = $xml->createElement('cbc:ID', 'IDSignSP');
        $cbc = $signature->appendChild($cbc);

        $signatoryParty = $xml->createElement('cac:SignatoryParty');
        $signatoryParty = $signature->appendChild($signatoryParty);

        $partyIdentif = $xml->createElement('cac:PartyIdentification');
        $partyIdentif = $signatoryParty->appendChild($partyIdentif);

        $cbc = $xml->createElement('cbc:ID', $dato["rucEmisor"]);
        $cbc = $partyIdentif->appendChild($cbc);

        $partyName = $xml->createElement('cac:PartyName');
        $partyName = $signatoryParty->appendChild($partyName);
    }


    // DATOS DEL EMISOR
    foreach ($empresa as $emisor){  
        $cbc = $xml->createElement('cbc:Name');     
        $cbc->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); 
        $cbc = $partyName->appendChild($cbc);

        $sigAttachment = $xml->createElement('cac:DigitalSignatureAttachment');
        $sigAttachment = $signature->appendChild($sigAttachment);

        $extReference = $xml->createElement('cac:ExternalReference');
        $extReference = $sigAttachment->appendChild($extReference);

        $cbc = $xml->createElement('cbc:URI', '#SignatureSP');
        $cbc = $extReference->appendChild($cbc);

        // DATOS DEL EMISOR DE LA GUIA
        $AccountingSupplierParty = $xml->createElement('cac:AccountingSupplierParty');
            $AccountingSupplierParty = $DespatchAdvice->appendChild($AccountingSupplierParty);

            // $cbc = $xml->createElement('cbc:CustomerAssignedAccountID', $emisor["ruc"]);
            // $cbc = $DespatchSupplierParty->appendChild($cbc);

            // $cbc = $xml->createElement('cbc:AdditionalAccountID', '6');
            // $cbc = $DespatchSupplierParty->appendChild($cbc);

            $cac_party = $xml->createElement('cac:Party');
            $cac_party = $AccountingSupplierParty->appendChild($cac_party);

            $PartyIdentification = $xml->createElement('cac:PartyIdentification');
            $PartyIdentification = $cac_party->appendChild($PartyIdentification);

            $ID = $xml->createElement('cbc:ID',$emisor["ruc"]);     
            $ID = $PartyIdentification->appendChild($ID);
            $ID->setAttribute('schemeID', '6');

            $partyName = $xml->createElement('cac:PartyName');
            $partyName = $cac_party->appendChild($partyName);

            $cbc = $xml->createElement('cbc:Name');     
            $cbc->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); 
            $cbc = $partyName->appendChild($cbc);

            $PartyLegalEntity = $xml->createElement('cac:PartyLegalEntity');
            $PartyLegalEntity = $cac_party->appendChild($PartyLegalEntity);

            $RegistrationName = $xml->createElement('cbc:RegistrationName');
            $RegistrationName->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); 
            $RegistrationName = $PartyLegalEntity->appendChild($RegistrationName);
            
            $RegistrationAddress = $xml->createElement('cac:RegistrationAddress');
            $RegistrationAddress = $PartyLegalEntity->appendChild($RegistrationAddress);            

            $AddressTypeCode = $xml->createElement('cbc:AddressTypeCode','0000');
            $AddressTypeCode = $RegistrationAddress->appendChild($AddressTypeCode);

    }

    foreach ($cabecera as $dato) {  
        $AccountingCustomerParty = $xml->createElement('cac:AccountingCustomerParty');
        $AccountingCustomerParty = $DespatchAdvice->appendChild($AccountingCustomerParty);

        $cac_party = $xml->createElement('cac:Party');
        $cac_party = $AccountingCustomerParty->appendChild($cac_party);

        $PartyIdentification = $xml->createElement('cac:PartyIdentification');
        $PartyIdentification = $cac_party->appendChild($PartyIdentification);

        $ID = $xml->createElement('cbc:ID',$dato["cliente"]);
        $ID = $PartyIdentification->appendChild($ID);
        $ID->setAttribute('schemeID', $dato["codDocumentoIdentidad"]);
        
        $PartyLegalEntity = $xml->createElement('cac:PartyLegalEntity');
        $PartyLegalEntity = $cac_party->appendChild($PartyLegalEntity);

        $RegistrationName = $xml->createElement('cbc:RegistrationName');
        $RegistrationName->appendChild($xml->createCDATASection($dato["nombresCliente"])); 
        $RegistrationName = $PartyLegalEntity->appendChild($RegistrationName);

        $TaxTotal = $xml->createElement('cac:TaxTotal');
        $TaxTotal = $DespatchAdvice->appendChild($TaxTotal);

        $sumaIGV = $xml->createElement('cbc:TaxAmount', $dato["totalIgv"]);
        $sumaIGV = $TaxTotal->appendChild($sumaIGV);
        $sumaIGV->setAttribute('currencyID', $dato["moneda"]);

        $TaxSubtotal = $xml->createElement('cac:TaxSubtotal');
        $TaxSubtotal = $TaxTotal->appendChild($TaxSubtotal);

        $TaxableAmount = $xml->createElement('cbc:TaxableAmount', $dato["importeTotal"]);
        $TaxableAmount = $TaxSubtotal->appendChild($TaxableAmount);
        $TaxableAmount->setAttribute('currencyID', $dato["moneda"]);

        $sumaIGV = $xml->createElement('cbc:TaxAmount', $dato["totalIgv"]);
        $sumaIGV = $TaxSubtotal->appendChild($sumaIGV);
        $sumaIGV->setAttribute('currencyID', $dato["moneda"]);

        $TaxCategory = $xml->createElement('cac:TaxCategory');
        $TaxCategory = $TaxSubtotal->appendChild($TaxCategory);

        $ID = $xml->createElement('cbc:ID', $dato["abrevTributo"]);
        $ID = $TaxCategory->appendChild($ID);
        $ID->setAttribute('schemeID', 'UN/ECE 5305');
        $ID->setAttribute('schemeName', 'Tax Category Identifier');
        $ID->setAttribute('schemeAgencyName', 'United Nations Economic Commission for Europe');

        $TaxScheme = $xml->createElement('cac:TaxScheme');
        $TaxScheme = $TaxCategory->appendChild($TaxScheme);
     
        $ID = $xml->createElement('cbc:ID', $dato["codTributo"]);
        $ID = $TaxScheme->appendChild($ID);
        $ID->setAttribute('schemeID', 'UN/ECE 5153');
        $ID->setAttribute('schemeAgencyID', '6');

        $cbc = $xml->createElement('cbc:Name', $dato["tributo"]);
        $cbc = $TaxScheme->appendChild($cbc);
        $cbc = $xml->createElement('cbc:TaxTypeCode', $dato["nombreTributo"]);
        $cbc = $TaxScheme->appendChild($cbc);

        $monetaryTotal = $xml->createElement('cac:LegalMonetaryTotal');
        $monetaryTotal = $DespatchAdvice->appendChild($monetaryTotal);

        $LineExtensionAmount = $xml->createElement('cbc:LineExtensionAmount', '0');
        $LineExtensionAmount = $monetaryTotal->appendChild($LineExtensionAmount);
        $LineExtensionAmount->setAttribute('currencyID', $dato["moneda"]);

        $TaxInclusiveAmount = $xml->createElement('cbc:TaxInclusiveAmount', $dato["importeTotal"]);
        $TaxInclusiveAmount = $monetaryTotal->appendChild($TaxInclusiveAmount);
        $TaxInclusiveAmount->setAttribute('currencyID', $dato["moneda"]);

        $AllowanceTotalAmount = $xml->createElement('cbc:AllowanceTotalAmount', $dato["descuentosTotal"]);
        $AllowanceTotalAmount = $monetaryTotal->appendChild($AllowanceTotalAmount);
        $AllowanceTotalAmount->setAttribute('currencyID', $dato["moneda"]);

        $ChargeTotalAmount = $xml->createElement('cbc:ChargeTotalAmount', $dato["otrosCargos"]);
        $ChargeTotalAmount = $monetaryTotal->appendChild($ChargeTotalAmount);
        $ChargeTotalAmount->setAttribute('currencyID', $dato["moneda"]);

        $payableAmount = $xml->createElement('cbc:PayableAmount', $dato["importeTotal"]);
        $payableAmount = $monetaryTotal->appendChild($payableAmount);
        $payableAmount->setAttribute('currencyID', $dato["moneda"]);
    }
            
    // lINEAS DE items
    foreach ($detalle as $d){ 
        // $i++;         
        // $numerolinea = $i;

        // Lineas de Documento
        $InvoiceLine = $xml->createElement('cac:CreditNoteLine');
        $InvoiceLine = $DespatchAdvice->appendChild($InvoiceLine);
        $cbc = $xml->createElement('cbc:ID', $d["item"]);
        $cbc = $InvoiceLine->appendChild($cbc);

        $cbc = $xml->createElement('cbc:CreditedQuantity', $d["cantidad"]);
        $cbc = $InvoiceLine->appendChild($cbc);
        $cbc->setAttribute('unitCode', $d["unid_medida"]);
                
        $cbc = $xml->createElement('cbc:LineExtensionAmount', $d["importe"]);
        $cbc = $InvoiceLine->appendChild($cbc);
        $cbc->setAttribute('currencyID', $d["moneda"]);
                
        $pricingRef = $xml->createElement('cac:PricingReference');
        $pricingRef = $InvoiceLine->appendChild($pricingRef);
                
        $altCondicion = $xml->createElement('cac:AlternativeConditionPrice');
        $altCondicion = $pricingRef->appendChild($altCondicion);
                
        $cbc = $xml->createElement('cbc:PriceAmount', $d["precio"]);
        $cbc = $altCondicion->appendChild($cbc);
        $cbc->setAttribute('currencyID', $d["moneda"]);
                
        $PriceTypeCode = $xml->createElement('cbc:PriceTypeCode',$d["codProducto"]);
        $PriceTypeCode = $altCondicion->appendChild($PriceTypeCode);
                
        $taxTotal = $xml->createElement('cac:TaxTotal');
        $taxTotal = $InvoiceLine->appendChild($taxTotal);
                
        $itemIGV = $xml->createElement('cbc:TaxAmount', $d["igvItem"]);
        $itemIGV = $taxTotal->appendChild($itemIGV);
        $itemIGV->setAttribute('currencyID', $d["moneda"]);
                
        $taxSubTotal = $xml->createElement('cac:TaxSubtotal');
        $taxSubTotal = $taxTotal->appendChild($taxSubTotal);

        $TaxableAmount = $xml->createElement('cbc:TaxableAmount', $d["importe"]);
        $TaxableAmount = $taxSubTotal->appendChild($TaxableAmount);
        $TaxableAmount->setAttribute('currencyID', $d["moneda"]);
                
        $itemIGV = $xml->createElement('cbc:TaxAmount', $d["igvItem"]);
        $itemIGV = $taxSubTotal->appendChild($itemIGV);
        $itemIGV->setAttribute('currencyID', $d["moneda"]);
                
        $TaxCategory = $xml->createElement('cac:TaxCategory');
        $TaxCategory = $taxSubTotal->appendChild($TaxCategory);

        $Percent = $xml->createElement('cbc:Percent', $d["percent"]);
        $Percent = $TaxCategory->appendChild($Percent);
                
        $reasonCode = $xml->createElement('cbc:TaxExemptionReasonCode', $d["codAfectIgvProducto"]);
        $reasonCode = $TaxCategory->appendChild($reasonCode);
       
                
        $TaxScheme = $xml->createElement('cac:TaxScheme');
        $TaxScheme = $TaxCategory->appendChild($TaxScheme);
                
        $ID = $xml->createElement('cbc:ID',$d["codTributo"]);
        $ID = $TaxScheme->appendChild($ID);

        $cbc = $xml->createElement('cbc:Name',$d["tributo"]);
        $cbc = $TaxScheme->appendChild($cbc);

        $cbc = $xml->createElement('cbc:TaxTypeCode',$d["nombreTributo"]);
        $cbc = $TaxScheme->appendChild($cbc);
                
        $item = $xml->createElement('cac:Item');
        $item = $InvoiceLine->appendChild($item);
                
        $cbc = $xml->createElement('cbc:Description');
        $cbc->appendChild($xml->createCDATASection($d["descripcion"]));
        $cbc = $item->appendChild($cbc);
                
        $sellers = $xml->createElement('cac:SellersItemIdentification');
        $sellers = $item->appendChild($sellers);
                
        $cbc = $xml->createElement('cbc:ID',$d["codigo_producto"]);
        $cbc = $sellers->appendChild($cbc);
                 
        $Price = $xml->createElement('cac:Price');
        $Price = $InvoiceLine->appendChild($Price);
                
        $cbc = $xml->createElement('cbc:PriceAmount', $d["precio"]);
        $cbc = $Price->appendChild($cbc);
        $cbc->setAttribute('currencyID', $d["moneda"]);          
    }

    foreach ($cabecera as $dato){

        $name_archivo = $dato["rucEmisor"].'-07-'.$dato["serieCompletaNota"];
        $xml->formatOutput = true;
        $strings_xml       = $xml->saveXML();
        $ruta = 'nota-credito/sin-firmar/';
        $json = array();

        if ($xml->save($ruta.$name_archivo.'.xml')) {
                    
            chmod($ruta. $name_archivo .'.xml', 0777);          
            firmar_xml($ruta,$name_archivo,$cabecera,$detalle);       
        }
        else{
            die('Error al crear Nota de Crédito'). pg_last_error();
        }                 
    }    
}

function firmar_xml($ruta,$nameXML,$cabecera,$detalle){
    
    // header('Content-Type: text/html; charset=UTF-8'); 

    // Cargar el XML a firmar
    $doc = new DOMDocument();
    $doc->load($ruta.$nameXML.'.xml');

    // Crear un nuevo objeto de seguridad
    $objDSig = new XMLSecurityDSig();

    // Utilizar la canonización exclusiva de c14n
    $objDSig->setCanonicalMethod(XMLSecurityDSig::EXC_C14N);

    // Firmar con SHA-256
    $objDSig->addReference(
        $doc,
        XMLSecurityDSig::SHA1,
        array('http://www.w3.org/2000/09/xmldsig#enveloped-signature'),
        array('force_uri' => true)
    );

    //Crear una nueva clave de seguridad (privada)
    $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, array('type' => 'private'));

    //Cargamos la clave privada
    $objKey->loadKey('archivos_pem/private_key.pem', true);
    $objDSig->sign($objKey);

    // Agregue la clave pública asociada a la firma
    $objDSig->add509Cert(file_get_contents('archivos_pem/public_key.pem'), true, false, array('subjectName' => true)); // array('issuerSerial' => true, 'subjectName' => true));

    // Anexar la firma al XML
    $objDSig->appendSignature($doc->getElementsByTagName('ExtensionContent')->item(0));

    $rutaSave = 'nota-credito/firmadas/';

    // Guardar el XML firmado
    require("include/pclzip.lib.php");
    $json = array();

    if ($doc->save($rutaSave.$nameXML.'.xml')) {
        chmod($rutaSave.$nameXML.'.xml', 0777);
        $fileName = $nameXML.'.xml';
        $sourcePathname = $rutaSave. $fileName;

        $zip = new PclZip($rutaSave.$nameXML.".zip");
        $zip->create($sourcePathname ,  PCLZIP_OPT_REMOVE_PATH ,  $rutaSave);
        chmod($rutaSave.$nameXML . ".zip", 0777);

        // $json = array('success'=> true);
        // sleep(0.5);
        foreach ($cabecera as $c){

            $filename = $c["rucEmisor"] . '-07-' . $c["serieCompletaNota"].'.xml';

            if (file_exists($rutaSave.$filename)) {

                $xml = file_get_contents($rutaSave.$filename);
                $DOM = new DOMDocument('1.0', 'utf-8');
                $DOM->preserveWhiteSpace = FALSE;
                $DOM->loadXML($xml);

                // Obteniendo Codigo Hash.
                $DocXML = $DOM->getElementsByTagName('DigestValue');
                $CodHash = $DocXML->item(0)->nodeValue;

                enviarNotaSunat($nameXML,$cabecera,$detalle,$CodHash);

            }
            else{
                $json = array('success'=> 1,'mensaje'=> 'Error al firmar Nota de Crédito');
                $json_string = json_encode($json);
                echo $json_string;
                die();
            }
        } 
    }
    else{
        $json = array('success'=> 1,'mensaje'=> 'Error al firmar Nota de Crédito');
        $json_string = json_encode($json);
        echo $json_string;
        die();
    }

}

function enviarNotaSunat($NomArch,$cabecera,$detalle,$CodHash){

    date_default_timezone_set("America/Lima");
    include("../supportnext2021/conexion.php");
    require("soapClient.php");
    $json = array();
    $carpeta = "nota-credito/firmadas/";
    $destination_dir = "CDR/";

    if (file_exists($carpeta.$NomArch.'.xml')) {

        try {

            $params = array( 
                'fileName' => $NomArch.'.zip', 
                'contentFile' => file_get_contents($carpeta.$NomArch.'.zip')
            ); 

            $client = new SoapClient($serviceSunat, [ 
                'cache_wsdl' => WSDL_CACHE_NONE, 
                'trace' => TRUE , 
                // 'soap_version' => SOAP_1_1 
            ]); 

            $client->__setSoapHeaders([$headers]); 
            // $fcs = $client->__getFunctions();
            // $status = $client->sendBill($params);
            $client->sendBill($params);

            if ($client->__getLastResponse()){

                $status = $client->__getLastResponse();

                $archivo = fopen($destination_dir.'C'.$NomArch.'.xml','w+');
                fputs($archivo,$status);
                fclose($archivo);

                /*LEEMOS EL ARCHIVO XML*/
                $xml = simplexml_load_file($destination_dir.'C'.$NomArch.'.xml'); 
                foreach ($xml->xpath('//applicationResponse') as $response){ }

                /*AQUI DESCARGAMOS EL ARCHIVO CDR(CONSTANCIA DE RECEPCIÓN)*/
                $cdr = base64_decode($response);
                $archivo = fopen($destination_dir.'R-'.$NomArch.'.zip','w+');
                fputs($archivo,$cdr);
                fclose($archivo);
                chmod($destination_dir.'R-'.$NomArch.'.zip', 0777);

                $archive = new PclZip($destination_dir.'R-'.$NomArch.".zip");

                if ($archive->extract(PCLZIP_OPT_PATH, $destination_dir)==0) { 

                    $json = array('success'=>1,'ruta'=>$carpeta.$NomArch);
                    die("Error : ".$archive->errorInfo(true)); 
                }
                else{
                    chmod($destination_dir.'R-'.$NomArch.'.xml', 0777);
                    unlink($destination_dir.'C'.$NomArch.'.xml');
                }
            }

            if (file_exists($destination_dir.'R-'.$NomArch.'.xml')) {

                $hora = date("H:i:s");
                $fecha = date("Y-m-d");
                $detalleOk = true;

                $xml = file_get_contents($destination_dir.'R-'.$NomArch.'.xml');
                $DOM = new DOMDocument('1.0', 'utf-8');
                $DOM->preserveWhiteSpace = FALSE;
                $DOM->loadXML($xml);

                // Obteniendo Codigo de Respuesta.
                $DocXML = $DOM->getElementsByTagName('ResponseCode');
                $responseCode = $DocXML->item(0)->nodeValue;

                // Obteniendo descripcion.
                $DocXML = $DOM->getElementsByTagName('Description');
                $descripcion = $DocXML->item(0)->nodeValue;

                foreach ($cabecera as $c){
                    $consulta = "UPDATE DOCUMENTACION_SOPORTE SET estado = '1' WHERE SERIE_COMPLETA ='".$c["serieCompleta"]."'";
                }

                $ejecutar = pg_query($conexion,$consulta);

                if ($ejecutar) {

                    foreach ($cabecera as $c){

                        $serieNotaCredito = $c["serieCompletaNota"];

                        $consulta = "INSERT INTO DOCUMENTACION_SOPORTE VALUES ('".$c["serieCompletaNota"]."','07','NOTA DE CREDITO','".$fecha. date(" H:i:s")."','$hora','".$c["rucEmisor"]."','".$c["soloSerieNota"]."','".$c["soloNumeroNota"]."','".$c["cliente"]."','".$c["nombresCliente"]."','".$c["gravado"]."','".$c["exonerado"]."','".$c["totalIgv"]."','".$c["importeTotal"]."','".$c["leyenda"]."','".$c["moneda"]."','".$c["igv"]."','$responseCode','".$c["serieCompleta"]."','$descripcion','".$c["tipoPago"]."','".$fecha."','$CodHash','".$c["tributo"]."','".$c["nombreTributo"]."','".$c["codTributo"]."','".$c["abrevTributo"]."','".$c["otrosCargos"]."','".$c["descuentosTotal"]."','".$c["direccionCliente"]."')";
                    

                        $ejecutar = pg_query($conexion,$consulta);

                        if ($ejecutar) {

                            foreach ($detalle as $d) {
                                $consulta = "INSERT INTO DETALLE_DOC_SOPORTE(serie_completa,item,unidad_medida,descripcion,cantidad,precio,importe_item,cod_precio_unit,cod_afect_igv,codigo_producto,igv_item,tributo,nombre_tributo,codigo_tributo,abreviatura_tributo,percent) VALUES ('$serieNotaCredito','".$d["item"]."','".$d["unid_medida"]."','".$d["descripcion"]."','".$d["cantidad"]."','".$d["precio"]."','".$d["importe"]."','".$d["codProducto"]."','".$d["codAfectIgvProducto"]."','".$d["codigo_producto"]."','".$d["igvItem"]."','".$d["tributo"]."','".$d["nombreTributo"]."','".$d["codTributo"]."','".$d["abrevTributo"]."','".$d["percent"]."')";

                                $ejecutar = pg_query($conexion,$consulta);

                                if (!$ejecutar) {
                                    $detalleOk = false;
                                    die();
                                }
                            }
                            
                            if ($detalleOk == true) {

                                $json = array('success'=>true,'mensaje'=> $descripcion);
                            }
                            else{

                                $json = array('success'=>1,'mensaje'=> $descripcion);
                            }                    
                        }
                    }
                }
            }
            else{

                $json =array('success' => 4,'mensaje'=>'Error al extraer archivo XML');
                die();
            }

        }
        catch (SoapFault $fault){
            echo "Código : " . substr($fault->faultcode,-4) ."</br>". $fault->faultstring ;
        }
    }
    else{
        $json =array('success' => 3,'mensaje'=>'No existe el archivo a enviar');
        
    }
    
    $jsonstring = json_encode($json);
    echo $jsonstring;
}

?>



