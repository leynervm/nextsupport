<?php 

include("conexion.php");
date_default_timezone_set("America/Lima");
session_start();
$json = array();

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
    }
}
else{
	session_unset();
    session_destroy();
    $json = array('success' => "login");
    echo json_encode($json);
    die();
}

 ?>

 <form class="col-sm-12 my-3 px-0 py-0 form_soporte_next">
    <p class="text-white text-center p-1 m-0 text-uppercase encabezado_next">Regularizar Comprobantes de pago - Soporte Técnico</p>

    <div class="col-sm-12 my-2">
        <div class="row align-items-center justify-content-md-center justify-content-sm-center justify-content-lg-start">

            <div class="input-group input-group-sm mb-1 col-lg-3 col-md-6 col-sm-12 group_prepend_notas">
                <div class="input-group-prepend">
                    <div class="input-group-text"> COMPROBANTE </div>
                </div>
                <select class="form-control form-control-sm" id="slc_tipo_comprobante">
                    <option class="h6" value="" selected>SELECCIONAR ...</option>
                    <option class="h6" value="01">FACTURA</option>
                    <option class="h6" value="03">BOLETA</option>
                    <option class="h6" value="07">NOTA DE CRÉDITO</option>
                </select> 
            </div>

            <div class="input-group input-group-sm mb-1 col-lg-3 col-md-6 col-sm-12 group_prepend_notas">
                <div class="input-group-prepend">
                    <div class="input-group-text">SERIE </div>
                </div>
                <select class="form-control form-control-sm" id="slc_serie_comprobante">
                    <option class="h6" value="" selected>SELECCIONAR ...</option>
                    <option class="h6 option_regular" value="F002">F002</option>
                    <option class="h6" value="B002">B002</option>
                    <option class="h6" value="FC02">FC02</option>
                    <option class="h6" value="BC02">BC02</option>
                </select>
            </div>

            <div class="input-group input-group-sm mb-1 col-lg-3 col-md-6 col-sm-12 group_prepend_notas">
                <div class="input-group-prepend">
                    <div class="input-group-text">NUMERO INICIAL </div>
                </div>
                <input type="text" class="form-control text-uppercase regular_text" id="text_numeracion_inicial" autocomplete="off" maxlength="8" required="">
            </div>
                        
            <div class="input-group input-group-sm mb-1 col-lg-3 col-md-6 col-sm-12 group_prepend_notas">
                <div class="input-group-prepend">
                    <div class="input-group-text">NUMERO FINAL </div>
                </div>
                <input type="text" class="form-control text-uppercase regular_text" id="text_numeracion_final" autocomplete="off" maxlength="8" required="">
            </div>
        </div>
            
        <div class="col-sm-12 my-2 px-0 text-left">
 
            <a class="btn-personalizado-next m-1" id="btn_buscar_comprobantes" href="#"><i class="fa fa-check pr-1"></i>Validar Documentos</a>

            <a class="btn2-personalizado-next m-1" id="btn_limpiar_comprobantes" href="#"> <i class="fa fa-trash pr-1"></i>Limpiar</a>

            <a class="btn3-personalizado-next m-1" style="display: none;" id="btn_validar_comprobantes" href="#"><i class="fa fa-edit pr-1"></i>Regularizar Documentos</a>
                 
        </div> 
    </div>
    <!-- 20538954099 SOPORTEN Next2021   NEXT TECHNOLOGIES nexttechnologies@hotmail.com 42377946      LIMNER ELI 45752656 NEXTSOPO-->   
</form>

<div class="col-sm-12 p-0 mt-3" >  
    <div class="col-sm-12 custom-scrollbar-regular px-0">
        <div class="table-responsive mantenimientos">
            <table class="table users table-striped table-hover texto" id="tabla_comprobantes">
                <thead class="bg-dark align-items-center text-light">
                    <tr>
                        <th class="align-middle px-2 text-left col_1">Comprobante</th>
                        <th class="align-middle px-1 text-center col_2">F. Emisión</th>
                        <th class="align-middle px-2 col_3">Cliente</th>
                        <th class="align-middle px-1 text-center col_4">Código Sistema</th>
                        <th class="align-middle text-center px-1 col_5">Estado Sistema</th>
                        <th class="align-middle px-1 col_6">Descripción Sistema</th>
                        <th class="align-middle text-center px-1 _col_7">Código Sunat</th>
                        <th class="align-middle text-center px-1 col_8">Estado Sunat</th>
                        <th class="align-middle px-1 col_9">Descripción Sunat</th>
                    </tr>
                </thead>
                <tbody id="tabla_body_comprobantes" class="bg-light">
                    <tr>
                        <td class="text-center" colspan="9">Filtrar Datos :-) </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
    <ul class="pagination mouse justify-content-center m-1 px-2" id="paginationComprobantes"></ul>  
</div>  


<!-- <div class="lds-dual-ring"></div>
<div id="circle">
                                          <div class="loader">
                                            <div class="loader">
                                                <div class="loader">
                                                   <div class="loader">

                                                   </div>
                                                </div>
                                            </div>
                                          </div>
                                        </div> -->