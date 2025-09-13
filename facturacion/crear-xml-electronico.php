<?php

session_start();
// ini_set('display_errors', 0);
// ini_set('display_startup_errors', 0);
// error_reporting(E_ALL);

include("../supportnext2021/conexion.php");
// include("convertir_a_letras.php");
require_once '../facturacion/numeroaletras.php';
$modelonumero = new modelonumero();
require dirname(__FILE__) . '/robrichards/src/xmlseclibs.php';
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecurityKey;

$json = array();
$cabecera = array();
$empresa = array();
$detalle = array();
$codTipoDoc = '';


if (isset($_SESSION['usuario_next21'])) {
    $usuario = $_SESSION['usuario_next21'];
    $clave = $_SESSION['clave'];
    $tipo_usuario = $_SESSION['tipo_usuario'];
    $usuario_validado = $_SESSION["usuario_validado"];

    if ($usuario_validado!== "true") { 
        $json = array('success' => "login");
        $jsonstring = json_encode($json);
        echo $jsonstring;
    }
    else{
        if ($_POST['serieCompleta']) {
   
            $serieCompleta = ($_POST['serieCompleta']);

            $consulta = "SELECT * FROM DOCUMENTACION_SOPORTE WHERE SERIE_COMPLETA ='$serieCompleta'";
            $ejecutar = pg_query($conexion,$consulta);

            if ($ejecutar) {

                if (pg_num_rows($ejecutar) > 0) {

                    while ($datos = pg_fetch_array($ejecutar)) {

                        $codDocumentoIdentidad = strlen(trim($datos["documento_cliente"])) == 8 ? "1" : "6";
                        $moneda = $datos["moneda"];
                        $rucEmisor = $datos["ruc_emisor"];

                        $cabecera[] = array(
                            'serieCompleta' => $datos["serie_completa"],
                            'rucEmisor' => $datos["ruc_emisor"],
                            'cliente' => $datos["documento_cliente"],
                            'nombresCliente' => $datos["razon_social_cliente"],
                            'direccionCliente' => $datos["direccion_cliente"],
                            'codDocumentoIdentidad' => $codDocumentoIdentidad,
                            'moneda' => $datos["moneda"],
                            'codDocumento' => $datos["codigo_documento"],
                            'documento' => $datos["documento"],
                            'tipoPago' => $datos["tipo_pago"],
                            'igv' => $datos["igv"],
                            'importeTotal' => number_format($datos["importe_total"],2,'.',''),
                            'totalIgv' => number_format($datos["total_igv"],2,'.',''),
                            'gravado' => number_format($datos["gravado"],2,'.',''),
                            'exonerado' => number_format($datos["exonerado"],2,'.',''),
                            'otrosCargos' => number_format($datos["otros_cargos"],2,'.',''),
                            'descuentosTotal' => number_format($datos["descuentos_globales"],2,'.',''),
                            'abrevTributo' => $datos["abreviatura_tributo"],
                            'nombreTributo' => $datos["nombre_tributo"],
                            'tributo' => $datos["tributo"],
                            'codTributo' => $datos["codigo_tributo"],
                            'serie' => $datos["serie"],
                            'numeroComprobante' => $datos["numero_comprobante"],
                            'hora' => date("H:i:s", strtotime($datos["hora_emision"])),
                            'fecha' => date("Y-m-d", strtotime($datos["fecha_emision"])),
                            'referencia' => $datos["referencia"] ,
                            'leyenda' =>  $datos["leyenda"]
                        );
                    }

                    $consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA ='$serieCompleta'";
                    $ejecutar = pg_query($conexion,$consulta);

                    $float = '';

                    if ($ejecutar) {
                        if (pg_num_rows($ejecutar) > 0 ) {

                            while ($datos = pg_fetch_array($ejecutar)) {

                                $float = floatval($datos["importe_item"]);

                                $detalle[] = array(
                                    'item' => $datos["item"],
                                    'serie' => $datos["serie_completa"],
                                    'codigo_producto' => trim($datos["codigo_producto"]),
                                    'cantidad' => $datos["cantidad"],
                                    'descripcion' => $datos["descripcion"],
                                    'unid_medida' => $datos["unidad_medida"],
                                    'precio' => number_format($datos["precio"],2,'.',''),
                                    'importe' => number_format($datos["importe_item"],2,'.',''),
                                    'igvItem' => number_format($datos["igv_item"],2,'.',''),
                                    'tributo' => $datos["tributo"],
                                    'nombreTributo' => $datos["nombre_tributo"],
                                    'codTributo' => $datos["codigo_tributo"],
                                    'abrevTributo' => $datos["abreviatura_tributo"],
                                    'moneda' => $moneda,
                                    'percent' => floatval($datos["percent"]),
                                    'codAfectIgvProducto' => $datos["cod_afect_igv"],
                                    'codProducto' => $datos["cod_precio_unit"]
                                );
                            }
                        }
                        else{
                            $json = array('success' => 2, 'mensaje' => 'No hay datos del Emisor');
                            echo json_encode($json);
                            die();
                        }
                    }


                    // $cabecera[] = array(
                    //     'serieCompleta' => $serieCompleta,
                    //     'rucEmisor' => $rucEmisor,
                    //     'cliente' => $cliente,
                    //     'nombresCliente' => $nombresCliente,
                    //     'direccionCliente' => $direccionCliente,
                    //     'codDocumentoIdentidad' => $codDocumentoIdentidad,
                    //     'moneda' => $moneda,
                    //     'codDocumento' => $codDocumento,
                    //     'documento' => $documento,
                    //     'tipoPago' => $tipoPago,
                    //     'igv' => floatval($igv),
                    //     'importeTotal' => floatval($importeTotal),
                    //     'totalIgv' => floatval($totalIgv),
                    //     'gravado' => floatval($gravado),
                    //     'exonerado' => floatval($exonerado),
                    //     'otrosCargos' => floatval($otrosCargos),
                    //     'descuentosTotal' => floatval($descuentosTotal),
                    //     'abrevTributo' => $abrevTributo,
                    //     'nombreTributo' => $nombreTributo,
                    //     'tributo' => $tributo,
                    //     'codTributo' => $codTributo,
                    //     'serie' => $serie,
                    //     'numeroComprobante' => $numeroComprobante,
                    //     'hora' => $hora,
                    //     'fecha' => $fecha,
                    //     'referencia' => $referencia ,
                    //     'leyenda' =>  $leyenda
                    // );

                    $consulta = "SELECT * FROM INFORMACION_EMPRESA WHERE RUC ='$rucEmisor'";
                    $ejecutar = pg_query($conexion,$consulta);

                    if ($ejecutar) {

                        if (pg_num_rows($ejecutar) > 0) {
                                   
                            while ($datos = pg_fetch_array($ejecutar)) {
                                $empresa[] = array(
                                    'ruc' => $datos[0],
                                    'nomRazSoc' => $datos[1],
                                    'propietario' => $datos[2],
                                    'documentoPropietario' => $datos[3],
                                    'direccion' => $datos[4],
                                    'urbanizacion' => $datos[5],
                                    'departamento' => $datos[6],
                                    'provincia' => $datos[7],
                                    'distrito' => $datos[8],
                                    'ubigeo' => $datos[9],
                                    'codigoPais' => $datos[10],
                                    'telefono' => $datos[11],
                                    'correo' => $datos[12],
                                    'sitioWeb' => $datos[13]
                                );
                            }

                            crear_xml($empresa,$cabecera,$detalle);
                           
                        }
                        else{

                            $json = array('success' => 2, 'mensaje' => 'No hay datos del Emisor');
                            echo json_encode($json);
                            die();
                        }
                    }
                }
            }
        }
    }
}
else{
    $json = array('success' => "login");
    $jsonstring = json_encode($json);
    echo $jsonstring;
}

function crear_xml($empresa,$cabecera,$detalle){

    header('Content-Type: text/html; charset=UTF-8');

    $xml = new DomDocument('1.0', "UTF-8");
    $xml->standalone = false;
    $xml->preserveWhiteSpace = false;

    $DespatchAdvice = $xml->createElement('Invoice');
    $DespatchAdvice = $xml->appendChild($DespatchAdvice);

    // Set the attributes.
    $DespatchAdvice->setAttribute('xmlns', 'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2');
    $DespatchAdvice->setAttribute('xmlns:cac', "urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2");
    $DespatchAdvice->setAttribute('xmlns:cbc', "urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2");
    $DespatchAdvice->setAttribute('xmlns:ccts', "urn:un:unece:uncefact:documentation:2");
    $DespatchAdvice->setAttribute('xmlns:ds', "http://www.w3.org/2000/09/xmldsig#");
    $DespatchAdvice->setAttribute('xmlns:ext', "urn:oasis:names:specification:ubl:schema:xsd:CommonExtensionComponents-2");
    $DespatchAdvice->setAttribute('xmlns:qdt', "urn:oasis:names:specification:ubl:schema:xsd:QualifiedDatatypes-2");
    // $DespatchAdvice->setAttribute('xmlns:sac', "urn:sunat:names:specification:ubl:peru:schema:xsd:SunatAggregateComponents-1");
     $DespatchAdvice->setAttribute('xmlns:udt', "urn:un:unece:uncefact:data:specification:UnqualifiedDataTypesSchemaModule:2");
    $DespatchAdvice->setAttribute('xmlns:xsi', "http://www.w3.org/2001/XMLSchema-instance");

    $UBLExtension = $xml->createElement('ext:UBLExtensions');
    $UBLExtension = $DespatchAdvice->appendChild($UBLExtension);
                
    $ext = $xml->createElement('ext:UBLExtension');
    $ext = $UBLExtension->appendChild($ext);

    $contents = $xml->createElement('ext:ExtensionContent');
    $contents = $ext->appendChild($contents);

    // DATOS DEL RECEPTOR DE LA MERCADERIA
    foreach ($cabecera as $dato) {
     //CLAVE
    $cbc = $xml->createElement('cbc:UBLVersionID', '2.1');
    $cbc = $DespatchAdvice->appendChild($cbc);

    $cbc = $xml->createElement('cbc:CustomizationID', '2.0');
    $cbc = $DespatchAdvice->appendChild($cbc);
    $cbc->setAttribute('schemeAgencyName', 'PE:SUNAT');

    $ProfileID = $xml->createElement('cbc:ProfileID', '0101');
    $ProfileID = $DespatchAdvice->appendChild($ProfileID);
    $ProfileID->setAttribute('schemeName', 'Tipo de Operacion');
    $ProfileID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $ProfileID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo17');

    $cbc = $xml->createElement('cbc:ID', $dato["serieCompleta"]); //Serie y número del comprobante
    $cbc = $DespatchAdvice->appendChild($cbc);

    $cbc = $xml->createElement('cbc:IssueDate', $dato["fecha"]); //Fecha de emisión
    $cbc = $DespatchAdvice->appendChild($cbc);

    $cbc = $xml->createElement('cbc:IssueTime', $dato["hora"]); //Hora de emisión
    $cbc = $DespatchAdvice->appendChild($cbc);

    $cbc = $xml->createElement('cbc:DueDate', $dato["fecha"]); //Fecha de vencimiento
    $cbc = $DespatchAdvice->appendChild($cbc);

    $InvoiceTypeCode = $xml->createElement('cbc:InvoiceTypeCode', $dato["codDocumento"]);  //Código de tipo de documento
    $InvoiceTypeCode = $DespatchAdvice->appendChild($InvoiceTypeCode);
    $InvoiceTypeCode->setAttribute('listAgencyName', 'PE:SUNAT');
    $InvoiceTypeCode->setAttribute('listName', 'Tipo de Documento');
    $InvoiceTypeCode->setAttribute('listURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo01');
    $InvoiceTypeCode->setAttribute('listID', '0101');
    $InvoiceTypeCode->setAttribute('name', 'Tipo de Operacion');
    $InvoiceTypeCode->setAttribute('listSchemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo51');


    $Note = $xml->createElement('cbc:Note', $dato["leyenda"]); //Leyenda
    $Note = $DespatchAdvice->appendChild($Note);
    $Note->setAttribute('languageLocaleID', '1000'); //Código de leyenda

    $DocumentCurrencyCode = $xml->createElement('cbc:DocumentCurrencyCode', $dato["moneda"]);
    $DocumentCurrencyCode = $DespatchAdvice->appendChild($DocumentCurrencyCode);
    $DocumentCurrencyCode->setAttribute('listID', 'ISO 4217 Alpha');
    $DocumentCurrencyCode->setAttribute('listName', 'Currency');
    $DocumentCurrencyCode->setAttribute('listAgencyName', 'United Nations Economic Commission for Europe');

    $cbc = $xml->createElement('cbc:LineCountNumeric', count($detalle)); //Cantidad de ítems de la factura
    $cbc = $DespatchAdvice->appendChild($cbc);

    //DATOS DEL EMISOR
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

    $cbc = $xml->createElement('cbc:Name', $emisor["nomRazSoc"]);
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

    $cac_party = $xml->createElement('cac:Party');
    $cac_party = $AccountingSupplierParty->appendChild($cac_party);

    $PartyIdentification = $xml->createElement('cac:PartyIdentification');
    $PartyIdentification = $cac_party->appendChild($PartyIdentification);

    $ID = $xml->createElement('cbc:ID',$emisor["ruc"]);     
    $ID = $PartyIdentification->appendChild($ID);
    $ID->setAttribute('schemeID', '6');
    $ID->setAttribute('schemeName', 'Documento de Identidad');
    $ID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $ID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');

    $partyName = $xml->createElement('cac:PartyName');
    $partyName = $cac_party->appendChild($partyName);

    $cbc = $xml->createElement('cbc:Name');     
    $cbc->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); //Nombre Comercial del emisor
    $cbc = $partyName->appendChild($cbc);

    $PartyTaxScheme = $xml->createElement('cac:PartyTaxScheme');
    $PartyTaxScheme = $cac_party->appendChild($PartyTaxScheme);

    $RegistrationName = $xml->createElement('cbc:RegistrationName');
    $RegistrationName->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); //Nombre o razón social del emisor 
    $RegistrationName = $PartyTaxScheme->appendChild($RegistrationName);

    $CompanyID = $xml->createElement('cbc:CompanyID',$emisor["ruc"]); //Número de RUC del emisor
    $CompanyID = $PartyTaxScheme->appendChild($CompanyID);
    $CompanyID->setAttribute('schemeID', '6'); //Tipo de Documento de Identidad del Emisor
    $CompanyID->setAttribute('schemeName', 'SUNAT:Identificador de Documento de Identidad');
    $CompanyID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $CompanyID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');

    $TaxScheme = $xml->createElement('cac:TaxScheme');
    $TaxScheme = $PartyTaxScheme->appendChild($TaxScheme);

    $ID = $xml->createElement('cbc:ID',$emisor["ruc"]);
    $ID = $TaxScheme->appendChild($ID);
    $ID->setAttribute('schemeID', '6');
    $ID->setAttribute('schemeName', 'SUNAT:Identificador de Documento de Identidad');
    $ID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $ID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');

    $PartyLegalEntity = $xml->createElement('cac:PartyLegalEntity');
    $PartyLegalEntity = $cac_party->appendChild($PartyLegalEntity);

    $RegistrationName = $xml->createElement('cbc:RegistrationName');
    $RegistrationName->appendChild($xml->createCDATASection($emisor["nomRazSoc"])); 
    $RegistrationName = $PartyLegalEntity->appendChild($RegistrationName);
            
    $RegistrationAddress = $xml->createElement('cac:RegistrationAddress');
    $RegistrationAddress = $PartyLegalEntity->appendChild($RegistrationAddress);

    $ID = $xml->createElement('cbc:ID',$emisor["ubigeo"]);
    $ID = $RegistrationAddress->appendChild($ID);
    $ID->setAttribute('schemeName', 'Ubigeos');
    $ID->setAttribute('schemeAgencyName', 'PE:INEI');

    $AddressTypeCode = $xml->createElement('cbc:AddressTypeCode','0000');
    $AddressTypeCode = $RegistrationAddress->appendChild($AddressTypeCode);
    $AddressTypeCode->setAttribute('listAgencyName', 'PE:SUNAT');
    $AddressTypeCode->setAttribute('listName', 'Establecimientos anexos');

    $cbc = $xml->createElement('cbc:CityName');
    $cbc->appendChild($xml->createCDATASection($emisor["departamento"])); 
    $cbc = $RegistrationAddress->appendChild($cbc);

    $cbc = $xml->createElement('cbc:CountrySubentity');
    $cbc->appendChild($xml->createCDATASection($emisor["provincia"])); 
    $cbc = $RegistrationAddress->appendChild($cbc);

    $cbc = $xml->createElement('cbc:District');
    $cbc->appendChild($xml->createCDATASection($emisor["distrito"])); 
    $cbc = $RegistrationAddress->appendChild($cbc);

    $AddressLine = $xml->createElement('cac:AddressLine');
    $AddressLine = $RegistrationAddress->appendChild($AddressLine);

    $Line = $xml->createElement('cbc:Line');
    $Line->appendChild($xml->createCDATASection($emisor["direccion"])); 
    $Line = $AddressLine->appendChild($Line);

    $country = $xml->createElement('cac:Country');
    $country = $RegistrationAddress->appendChild($country);

    $IdentificationCode = $xml->createElement('cbc:IdentificationCode',$emisor["codigoPais"]);
    $IdentificationCode = $country->appendChild($IdentificationCode);
    $IdentificationCode->setAttribute('listID', 'ISO 3166-1');
    $IdentificationCode->setAttribute('listAgencyName', 'United Nations Economic Commission for Europe');
    $IdentificationCode->setAttribute('listName', 'Country');

    $Contact = $xml->createElement('cac:Contact');
    $Contact = $cac_party->appendChild($Contact);

    $Name = $xml->createElement('cbc:Name');
    $Name->appendChild($xml->createCDATASection('')); 
    $Name = $Contact->appendChild($Name);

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
    $ID->setAttribute('schemeName', 'Documento de Identidad');
    $ID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $ID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');
            
    $PartyName = $xml->createElement('cac:PartyName');
    $PartyName = $cac_party->appendChild($PartyName);

    $Name = $xml->createElement('cbc:Name');
    $Name->appendChild($xml->createCDATASection($dato["nombresCliente"]));
    $Name = $PartyName->appendChild($Name);


    $PartyTaxScheme = $xml->createElement('cac:PartyTaxScheme');
    $PartyTaxScheme = $cac_party->appendChild($PartyTaxScheme);

    $RegistrationName = $xml->createElement('cbc:RegistrationName');
    $RegistrationName->appendChild($xml->createCDATASection($dato["nombresCliente"]));
    $RegistrationName = $PartyTaxScheme->appendChild($RegistrationName);

    $CompanyID = $xml->createElement('cbc:CompanyID',$dato["cliente"]);
    $CompanyID = $PartyTaxScheme->appendChild($CompanyID);
    $CompanyID->setAttribute('schemeID', $dato["codDocumentoIdentidad"]);
    $CompanyID->setAttribute('schemeName', 'SUNAT:Identificador de Documento de Identidad');
    $CompanyID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $CompanyID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');

    $TaxScheme = $xml->createElement('cac:TaxScheme');
    $TaxScheme = $PartyTaxScheme->appendChild($TaxScheme);

    $ID = $xml->createElement('cbc:ID',$dato["cliente"]);
    $ID = $TaxScheme->appendChild($ID);
    $ID->setAttribute('schemeID', $dato["codDocumentoIdentidad"]);
    $ID->setAttribute('schemeName', 'SUNAT:Identificador de Documento de Identidad');
    $ID->setAttribute('schemeAgencyName', 'PE:SUNAT');
    $ID->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');


    $PartyLegalEntity = $xml->createElement('cac:PartyLegalEntity');
    $PartyLegalEntity = $cac_party->appendChild($PartyLegalEntity);

    $RegistrationName = $xml->createElement('cbc:RegistrationName');
    $RegistrationName->appendChild($xml->createCDATASection($dato["nombresCliente"]));
    $RegistrationName = $PartyLegalEntity->appendChild($RegistrationName);

    $RegistrationAddress = $xml->createElement('cac:RegistrationAddress');
    $RegistrationAddress = $PartyLegalEntity->appendChild($RegistrationAddress);
            
    $ID = $xml->createElement('cbc:ID');
    $ID = $RegistrationAddress->appendChild($ID);
    $ID->setAttribute('schemeName', 'Ubigeos');
    $ID->setAttribute('schemeAgencyName', 'PE:INEI');

    $CityName = $xml->createElement('cbc:CityName');
    $CityName->appendChild($xml->createCDATASection('')); 
    $CityName = $RegistrationAddress->appendChild($CityName);

    $CountrySubentity = $xml->createElement('cbc:CountrySubentity');
    $CountrySubentity->appendChild($xml->createCDATASection('')); 
    $CountrySubentity = $RegistrationAddress->appendChild($CountrySubentity);

    $District = $xml->createElement('cbc:District');
    $District->appendChild($xml->createCDATASection('')); 
    $District = $RegistrationAddress->appendChild($District);

    $AddressLine = $xml->createElement('cac:AddressLine');
    $AddressLine = $RegistrationAddress->appendChild($AddressLine);

    $Line = $xml->createElement('cbc:Line');
    $Line->appendChild($xml->createCDATASection($dato["direccionCliente"])); 
    $Line = $AddressLine->appendChild($Line);

    $country = $xml->createElement('cac:Country');
    $country = $RegistrationAddress->appendChild($country);

    $IdentificationCode = $xml->createElement('cbc:IdentificationCode','PERU');
    $IdentificationCode = $country->appendChild($IdentificationCode);
    $IdentificationCode->setAttribute('listID', 'ISO 3166-1');
    $IdentificationCode->setAttribute('listAgencyName', 'United Nations Economic Commission for Europe');
    $IdentificationCode->setAttribute('listName', 'Country');

    $PaymentTerms = $xml->createElement('cac:PaymentTerms');
    $PaymentTerms = $DespatchAdvice->appendChild($PaymentTerms);

    $ID = $xml->createElement('cbc:ID','FormaPago');
    $ID = $PaymentTerms->appendChild($ID);

    $PaymentMeansID = $xml->createElement('cbc:PaymentMeansID','Contado');
    $PaymentMeansID = $PaymentTerms->appendChild($PaymentMeansID);

    $TaxTotal = $xml->createElement('cac:TaxTotal');
    $TaxTotal = $DespatchAdvice->appendChild($TaxTotal);

    $sumaIGV = $xml->createElement('cbc:TaxAmount', $dato["totalIgv"]); //Monto total del impuestos (Corresponde al importe total de impuestos ISC, IGV e IVAP de Corresponder) Se deberá colocar la sumatoria total de los impuestos. 

    $sumaIGV = $TaxTotal->appendChild($sumaIGV);
    $sumaIGV->setAttribute('currencyID', $dato["moneda"]);

    $TaxSubtotal = $xml->createElement('cac:TaxSubtotal');
    $TaxSubtotal = $TaxTotal->appendChild($TaxSubtotal);

    $TaxableAmount = $xml->createElement('cbc:TaxableAmount', $dato["importeTotal"]); //Monto las operaciones gravadas/exoneradas/inafectas del impuesto || RESUMEN = Valor de venta total sin impuestos|| (Total valor de venta - operaciones gravadas. ==Este elemento es usado solo si al menos una línea de ítem está gravada con el IGV. Contiene a la sumatoria de los valores de venta gravados por ítem (ver definición de valor de venta en punto 37) y la deducción de descuentos globales si lo hubiere. El total valor de venta no incluye IGV, ISC, cargos y otros Tributos si los hubiera. La sumatoria tampoco debe contener el valor de venta de las transferencias de bienes o servicios prestados a título gratuito comprendidos en la factura y que estuviesen gravados con el IGV.)

   // Total valor de venta - operaciones exoneradas.==  Este elemento es usado solo si al menos una línea de ítem se encuentra exonerada al IGV. Contiene a la sumatoria de valor de venta por ítem exonerados por item (ver definición de valor de venta x ítem en punto 37) y la deducción de descuentos globales si lo hubiere. El valor de venta no incluye ISC, cargos u otros Tributos si los hubiera. La sumatoria tampoco debe contener el valor de venta de las transferencias de bienes o servicios prestados a título gratuito comprendidos en la factura y que estuviesen exonerados del IGV.

    //ejm Gravado : TaxableAmount = 8560 es el total base de venta y en TaxAmount = al igv(18%)= 8560 * 0.18

    //ejm Exonerado TaxableAmount = 8560 es el total base de venta y en TaxAmount = al 0.00


    $TaxableAmount = $TaxSubtotal->appendChild($TaxableAmount);
    $TaxableAmount->setAttribute('currencyID', $dato["moneda"]);

    $sumaIGV = $xml->createElement('cbc:TaxAmount', $dato["totalIgv"]); //Monto total del impuesto

    $sumaIGV = $TaxSubtotal->appendChild($sumaIGV);
    $sumaIGV->setAttribute('currencyID', $dato["moneda"]);

    $TaxCategory = $xml->createElement('cac:TaxCategory');
    $TaxCategory = $TaxSubtotal->appendChild($TaxCategory);

    $ID = $xml->createElement('cbc:ID',$dato["abrevTributo"]); //Categoría de impuestos [E - S]
    $ID = $TaxCategory->appendChild($ID);
    $ID->setAttribute('schemeID', 'UN/ECE 5305');
    $ID->setAttribute('schemeName', 'Tax Category Identifier');
    $ID->setAttribute('schemeAgencyName', 'United Nations Economic Commission for Europe');

    $TaxScheme = $xml->createElement('cac:TaxScheme');
    $TaxScheme = $TaxCategory->appendChild($TaxScheme);
     
    $ID = $xml->createElement('cbc:ID',$dato["codTributo"]); //Código de tributo   [9997]
    $ID = $TaxScheme->appendChild($ID);
    $ID->setAttribute('schemeID', 'UN/ECE 5153');
    $ID->setAttribute('schemeAgencyID', '6');

    $cbc = $xml->createElement('cbc:Name',$dato["tributo"]); //Nombre de tributo [EXO - IGV]
    $cbc = $TaxScheme->appendChild($cbc);
    $cbc = $xml->createElement('cbc:TaxTypeCode',$dato["nombreTributo"]); //Código internacional tributo [VAT]
    $cbc = $TaxScheme->appendChild($cbc);

    $monetaryTotal = $xml->createElement('cac:LegalMonetaryTotal');
    $monetaryTotal = $DespatchAdvice->appendChild($monetaryTotal);

    $LineExtensionAmount = $xml->createElement('cbc:LineExtensionAmount', $dato["importeTotal"]); //Total valor de venta(Es decir el importe total de la venta sin considerar los descuentos, impuestos u otros tributos)

    $LineExtensionAmount = $monetaryTotal->appendChild($LineExtensionAmount);
    $LineExtensionAmount->setAttribute('currencyID', $dato["moneda"]);

    $TaxInclusiveAmount = $xml->createElement('cbc:TaxInclusiveAmount', $dato["importeTotal"]); //Total precio de venta (se debe indicar el valor de venta total de la operación incluido los impuestos)

    $TaxInclusiveAmount = $monetaryTotal->appendChild($TaxInclusiveAmount);
    $TaxInclusiveAmount->setAttribute('currencyID', $dato["moneda"]);

    $AllowanceTotalAmount = $xml->createElement('cbc:AllowanceTotalAmount', $dato["descuentosTotal"]); //Monto total de descuentos globales del comprobante(se debe indicar el valor total de los descuentos globales realizados de ser el caso. )


    $AllowanceTotalAmount = $monetaryTotal->appendChild($AllowanceTotalAmount);
    $AllowanceTotalAmount->setAttribute('currencyID', $dato["moneda"]);

    $ChargeTotalAmount = $xml->createElement('cbc:ChargeTotalAmount',  $dato["otrosCargos"]); //Monto total de otros cargos del comprobante(Corresponde al total de otros cargos cobrados al adquirente o usuario y que no forman parte de la operación que se factura, es decir no forman parte del(os) valor(es) de ventas señaladas anteriormente, pero sí forman parte del importe total de la Venta (Ejemplo:propinas, garantías para devolución de envases, etc.))


    $ChargeTotalAmount = $monetaryTotal->appendChild($ChargeTotalAmount);
    $ChargeTotalAmount->setAttribute('currencyID', $dato["moneda"]);

    $payableAmount = $xml->createElement('cbc:PayableAmount', $dato["importeTotal"]); //Importe total de la venta, cesión en uso o del servicio prestado (Corresponde al importe total de la venta, de la cesión en uso o del servicio prestado. Es el resultado de la suma y/o resta (Según corresponda) de los siguientes puntos: 31-32+33 (Total precio Venta + Total Descuentos + Sumatoria Otros Cargos) menos los anticipos que hubieran sido recibidos. )


    $payableAmount = $monetaryTotal->appendChild($payableAmount);
    $payableAmount->setAttribute('currencyID', $dato["moneda"]);

    }

            
    // lINEAS DE items
    foreach ($detalle as $d){ 
    
    $InvoiceLine = $xml->createElement('cac:InvoiceLine');
    $InvoiceLine = $DespatchAdvice->appendChild($InvoiceLine);
    $cbc = $xml->createElement('cbc:ID', $d["item"]); //Número de orden del Ítem
    $cbc = $InvoiceLine->appendChild($cbc);

    $cbc = $xml->createElement('cbc:InvoicedQuantity', $d["cantidad"]); //Cantidad de unidades del ítem
    $cbc = $InvoiceLine->appendChild($cbc);
    $cbc->setAttribute('unitCode', $d["unid_medida"]); //Código de unidad de medida del ítem
    $cbc->setAttribute('unitCodeListID', 'UN/ECE rec 20');
    $cbc->setAttribute('unitCodeListAgencyName', 'United Nations Economic Commission for Europe');
                
    $cbc = $xml->createElement('cbc:LineExtensionAmount', $d["importe"]); //Valor de venta del ítem(es el producto de la cantidad por el valor unitario (Q x Valor Unitario) y la deducción de los descuentos aplicados a dicho ítem (de existir). Este importe no incluye los tributos (IGV, ISC y otros Tributos), los descuentos globales o cargos.)


    $cbc = $InvoiceLine->appendChild($cbc);
    $cbc->setAttribute('currencyID', $d["moneda"]); //Código de tipo de moneda del valor de venta del ítem
                
    $pricingRef = $xml->createElement('cac:PricingReference');
    $pricingRef = $InvoiceLine->appendChild($pricingRef);
                
    $altCondicion = $xml->createElement('cac:AlternativeConditionPrice');
    $altCondicion = $pricingRef->appendChild($altCondicion);
                
    $cbc = $xml->createElement('cbc:PriceAmount', floatval($d["precio"])); // 01 Precio de venta unitario/ 02  Valor referencial unitario en operaciones no onerosas (es el monto correspondiente al precio unitario facturado del bien vendido o servicio vendido. Este monto es la suma total que queda obligado a pagar el adquirente o usuario por cada bien o servicio. Esto incluye los tributos (IGV, ISC y otros Tributos) y la deducción de descuentos por ítem. Para identificar este monto se debe consignar el código “01” (Catálogo No. 16))

    //(Cuando la transferencia de bienes o de servicios se efectúe gratuitamente, se consignará el importe del valor de venta unitario que hubiera correspondido a dicho bien o servicio, en operaciones onerosas con terceros. En su defecto se aplicará el valor de mercado. Para identificar este valor, se debe de consignar el código “02” (incluido en el Catálogo No. 16).


    $cbc = $altCondicion->appendChild($cbc);
    $cbc->setAttribute('currencyID', $d["moneda"]);
                
    $PriceTypeCode = $xml->createElement('cbc:PriceTypeCode',$d["codProducto"]); //Código de tipo de precio (01 || 02)

    $PriceTypeCode = $altCondicion->appendChild($PriceTypeCode);
    $PriceTypeCode->setAttribute('listName', 'Tipo de Precio');
    $PriceTypeCode->setAttribute('listAgencyName', 'PE:SUNAT');
    $PriceTypeCode->setAttribute('listURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo16');
                
    $taxTotal = $xml->createElement('cac:TaxTotal');
    $taxTotal = $InvoiceLine->appendChild($taxTotal);
                
    $itemIGV = $xml->createElement('cbc:TaxAmount', floatval($d["igvItem"])); //Monto de tributo del ítem (Total)
    $itemIGV = $taxTotal->appendChild($itemIGV);
    $itemIGV->setAttribute('currencyID', $d["moneda"]);
                
    $taxSubTotal = $xml->createElement('cac:TaxSubtotal');
    $taxSubTotal = $taxTotal->appendChild($taxSubTotal);

    $TaxableAmount = $xml->createElement('cbc:TaxableAmount', floatval($d["importe"])); //Monto de la operación
    $TaxableAmount = $taxSubTotal->appendChild($TaxableAmount);
    $TaxableAmount->setAttribute('currencyID', $d["moneda"]);
                
    $itemIGV = $xml->createElement('cbc:TaxAmount', floatval($d["igvItem"])); //Monto de tributo del ítem
    $itemIGV = $taxSubTotal->appendChild($itemIGV);
    $itemIGV->setAttribute('currencyID', $d["moneda"]);
                
    $TaxCategory = $xml->createElement('cac:TaxCategory');
    $TaxCategory = $taxSubTotal->appendChild($TaxCategory);

    $ID = $xml->createElement('cbc:ID', $d["abrevTributo"]); //Categoría de impuestos [E - S]
    $ID = $TaxCategory->appendChild($ID);
    $ID->setAttribute('schemeID', 'UN/ECE 5305');
    $ID->setAttribute('schemeName', 'Tax Category Identifier');
    $ID->setAttribute('schemeAgencyName', 'United Nations Economic Commission for Europe');

    $Percent = $xml->createElement('cbc:Percent', $d["percent"]); //Porcentaje del impuesto
    $Percent = $TaxCategory->appendChild($Percent);
                
    $reasonCode = $xml->createElement('cbc:TaxExemptionReasonCode', $d["codAfectIgvProducto"] ); //Código de tipo de afectación del IGV [10 ||20]
    $reasonCode = $TaxCategory->appendChild($reasonCode);
    $reasonCode->setAttribute('listAgencyName', 'PE:SUNAT');
    $reasonCode->setAttribute('listName', 'Afectacion del IGV');
    $reasonCode->setAttribute('listURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo07');
                
    $TaxScheme = $xml->createElement('cac:TaxScheme');
    $TaxScheme = $TaxCategory->appendChild($TaxScheme);
                
    $ID = $xml->createElement('cbc:ID',$d["codTributo"]); //Código internacional tributo [9997]
    $ID = $TaxScheme->appendChild($ID);
    $ID->setAttribute('schemeID', 'UN/ECE 5153');
    $ID->setAttribute('schemeName', 'Codigo de tributos');
    $ID->setAttribute('schemeAgencyName', 'PE:SUNAT');

    $cbc = $xml->createElement('cbc:Name',$d["tributo"]); //Nombre de tributo [EXO - IGV]
    $cbc = $TaxScheme->appendChild($cbc);

    $cbc = $xml->createElement('cbc:TaxTypeCode',$d["nombreTributo"]); //Código del tributo [VAT]
    $cbc = $TaxScheme->appendChild($cbc);

                
    $item = $xml->createElement('cac:Item');
    $item = $InvoiceLine->appendChild($item);
                
    $cbc = $xml->createElement('cbc:Description');
    $cbc->appendChild($xml->createCDATASection($d["descripcion"])); //Descripción detallada del servicio prestado, bien vendido o cedido en uso, indicando las características.
    $cbc = $item->appendChild($cbc);
                
    $sellers = $xml->createElement('cac:SellersItemIdentification');
    $sellers = $item->appendChild($sellers);
                
    // $cbc = $xml->createElement('cbc:ID',$d["codigo_producto"]); 
    // $cbc = $sellers->appendChild($cbc);

    $cbc = $xml->createElement('cbc:ID');
    $cbc->appendChild($xml->createCDATASection($d["codigo_producto"]));  //Código de producto del ítem
    $cbc = $sellers->appendChild($cbc);

                 
    $Price = $xml->createElement('cac:Price');
    $Price = $InvoiceLine->appendChild($Price);
                
    $cbc = $xml->createElement('cbc:PriceAmount', floatval($d["precio"])); //Valor unitario del ítem(Se consignará el importe correspondiente al valor o monto unitario del bien vendido, cedido o servicio prestado, indicado en una línea o ítem de la factura. Este importe no incluye los tributos (IGV, ISC y otros Tributos) ni los cargos globales.)

    $cbc = $Price->appendChild($cbc);
    $cbc->setAttribute('currencyID', $d["moneda"]);          
    }


    foreach ($cabecera as $dato){

        $name_archivo = $dato["rucEmisor"].'-'.$dato["codDocumento"].'-'.$dato["serieCompleta"];
        $xml->formatOutput = true;
        $strings_xml       = $xml->saveXML();
        $ruta = '';

        $ruta = $dato["codDocumento"] == "01" ? 'factura-sin-firmar/' : 'boleta-sin-firmar/';

        if ($xml->save($ruta.$name_archivo.'.xml')) {
                        
            chmod($ruta. $name_archivo .'.xml', 0777);                  
            firmar_xml($name_archivo,$ruta,$dato["codDocumento"],$dato["cliente"],$dato["nombresCliente"],$dato["direccionCliente"],$dato["serieCompleta"]);       
        }
        else{
            die('Error al guardar XML Sin firma '). pg_last_error();
        }        
    }    
}

function firmar_xml($nameXML,$ruta,$codDocumento,$cliente,$nombresCliente,$direccion,$serieCompleta){

    $json = array();
    header('Content-Type: text/html; charset=UTF-8'); 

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

    $rutaSave = '';
    $rutaSave = $codDocumento == "01" ?  'facturas-firmadas/' : 'boletas-firmadas/';

    // Guardar el XML firmado
    require("include/pclzip.lib.php");

    if ($doc->save($rutaSave.$nameXML.'.xml')) {

        chmod($rutaSave.$nameXML.'.xml', 0777);
        $fileName = $nameXML.'.xml';
        $sourcePathname = $rutaSave. $fileName;

        $zip = new PclZip($rutaSave.$nameXML.".zip");
        $zip->create($sourcePathname ,  PCLZIP_OPT_REMOVE_PATH ,  $rutaSave);
        chmod($rutaSave.$nameXML . ".zip", 0777);

        //EXTRAEMOS EL DIGEST VALUE DE XML
        if (file_exists($rutaSave.$nameXML.'.xml')) {

            $xml = file_get_contents($rutaSave.$nameXML.'.xml');
            $DOM = new DOMDocument('1.0', 'UTF-8');
            $DOM->preserveWhiteSpace = FALSE;
            $DOM->loadXML($xml);

            $DocXML = $DOM->getElementsByTagName('DigestValue');
            $CodHash = $DocXML->item(0)->nodeValue;

        }

        $json = agregarNuevoCliente($cliente,$nombresCliente,$direccion,$CodHash,$serieCompleta,$nameXML);
    }
    else{
        die('Error al guardar XML firmado');
    }

    echo json_encode($json);

    }

function agregarNuevoCliente($dni,$cliente,$direccion,$CodHash,$serieCompleta,$filename){

    include("../supportnext2021/conexion.php");
    $json = array();
    $dni = ($dni);

    $consulta = "UPDATE DOCUMENTACION_SOPORTE SET CODIGO_HASH = '$CodHash' WHERE SERIE_COMPLETA = '$serieCompleta'";
    $ejecutar = pg_query($conexion,$consulta);

    if ($ejecutar) {
       
        $consulta = "SELECT * FROM CLIENTE WHERE dni_ruc = '$dni'";
        $ejecutar = pg_query($conexion,$consulta);

        if ($ejecutar) {

            if (pg_num_rows($ejecutar) > 0) {

                $json = array('success'=> true,'mensaje'=> 'XML generado correctamente - Cliente ya existe', 'filename' => $filename);
                //SI HAY FILAS ES PORQUE EXISTE YA UN REGISTRO CON ESE DOC
            }
            else{
                
                $consulta = "INSERT INTO CLIENTE  VALUES('$cliente','$dni','$direccion','','')";
                
                $ejecutar = pg_query($conexion,$consulta);

                if ($ejecutar) {
                   
                    $json = array('success'=> true,'mensaje'=> 'XML generado correctamente - Cliente nuevo agregado', 'filename' => $filename);
                }
                else {
                    die('Error de consulta '. pg_result_error($ejecutar));
                }
            }
        }
        else{
            die('Error de consulta '. pg_result_error($ejecutar));
        }
    }
    else{
        die('Error de consulta '. pg_result_error($ejecutar));
    }

    return $json;
}


?>