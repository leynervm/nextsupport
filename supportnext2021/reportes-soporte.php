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
    <p class="text-white text-center p-1 m-0 encabezado_next">REPORTES - SOPORTE TECNICO</p>

    <div class="col-sm-12 col-md-9 col-lg-7 py-2 mx-auto">
                    
        <!-- <div class="input-group input-group-sm  mb-1 group_prepend_notas">
            <div class="input-group-prepend">
                <div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;   &nbsp;&nbsp; ORIGEN </div>
            </div>                    
            <select class="form-control" id="slc_reporte">
                <option class="h6" value="" selected>SELECCIONAR</option>
                <option class="h6" value="boletas_soporte">BOLETAS / FACTURAS (SOPORTE TECNICO)</option>
            </select>
        </div> -->

        <div class="input-group input-group-sm mb-1 group_prepend_notas">
            <div class="input-group-prepend">
                <div class="input-group-text"> &nbsp;TIPO REPORTE</div>
            </div>                    
            <select class="form-control" id="slc_tipo_comprobantes_reporte">
                <option class="h6" value="" selected>SELECCIONAR</option>
                <option class="h6" value="SOPORTE">SOPORTE TECNICO</option>
                <option class="h6" value="*">DOCUMENTOS ELECTRÓNICOS EN GENERAL</option>
                <option class="h6" value="BF">BOLETAS / FACTURAS / NOTA CREDITO ELECTRÓNICOS</option>
                <option class="h6" value="TV">TICKET DE VENTA</option>
            </select>
        </div>

        <div class="input-group input-group-sm mb-1 group_prepend_notas">
            <div class="input-group-prepend">
                <div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; FILTRAR</div>
            </div>                    
            <select class="form-control" id="slc_tipo_reporte">
                <option class="h6" value="" selected>SELECCIONAR</option>
                <option class="h6" value="DIA">DIARIO</option>
                <option class="h6" value="RANGO">RANGO DE FECHAS</option>
                <option class="h6" value="MES">MENSUAL</option>
            </select>
        </div>

        <div class="input-group input-group-sm mb-1 group_prepend_notas">
            <div class="input-group-prepend">
                <div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;   &nbsp;  &nbsp;  &nbsp; FECHA </div>
            </div>
            <input type="text" class="form-control text-uppercase" readonly id="datepicker" autocomplete="off" required="">
        </div>

        <div class="input-group input-group-sm mb-1 group_prepend_notas" id="div_hasta" style="display: none;">
            <div class="input-group-prepend">
                <div class="input-group-text"> &nbsp; &nbsp;   &nbsp;   &nbsp; &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;  HASTA </div>
            </div>
            <input type="text" class="form-control text-uppercase" readonly id="datepicker_hasta">
        </div>

        <div class="input-group input-group-sm mb-1 group_prepend_notas">
            <div class="input-group-prepend">
                <div class="input-group-text">VISUALIZACIÓN</div>
            </div>                    
            <select class="form-control" id="slc_opciones_reporte">
                <option class="h6" value="" selected>SELECCIONAR</option>
                <option class="h6" value="simple">SIMPLE</option>
                <option class="h6" value="detallado">DETALLADO</option>
            </select>
        </div>
                        
        <div class="col-sm-12 my-2 text-center">
            <a class="button btn_ingreso" id="btn_exportar_reporte" href="#">Imprimir<i class="fa fa-file-text pl-1"></i></a>

            <a class="button btn_ingreso" id="btn_exportar_reporte_excel" href="#">Excel
                <i class="fa fa-file-excel-o pl-1"></i>
            </a>
        </div>
                   
    </div>
</form>