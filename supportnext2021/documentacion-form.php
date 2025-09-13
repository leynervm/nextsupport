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
	<p class="text-white text-center p-1 m-0 encabezado_next"><strong>Documentación Electrónica Soporte Técnico</strong></p>

	<div class="col-sm-12 text-center py-2">
		<div class="row justify-content-end">

			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">FILTRAR</div>
				</div>					  
				<select class="form-control form-control-sm" id="slc_filtrar_tipo_documento">
					<option class="h6" value="" selected>VER TODOS</option>
					<option class="h6" value="01">FACTURA</option>
					<option class="h6" value="03">BOLETA</option>
					<option class="h6" value="07">NOTA DE CRÉDITO</option>
					<option class="h6" value="TV">TICKET DE VENTA</option>
				</select>   
			</div>

			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">BUSCAR</div>
				</div>
				<input type="text" class="form-control text-uppercase" placeholder="BUSCAR ..." id="buscar_serie_doc_text" autocomplete="off" required="">
				<a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_doc" href="#"><i class="fa fa-search"></i></a>
			</div>

			<div class="col-lg-2 col-md-3 col-sm-12 text-center">
				
				<a class="btn btn-sm btn_ingreso_outline" id="btn_mostrar_documentacion" href="#">ACTUALIZAR</a>
				
			</div>	
		</div>	
	</div>
</form>

<div class="col-sm-12 p-0">	
	<div class="col-sm-12 custom-scrollbar-documentacion px-0">
		<div class="table-responsive">
			<table class="table texto mb-0 pb-0 table-striped table-hover texto" id="tabla_general_documentacion">
				<thead class="align-items-center text-light">
					<tr>
						<th class="align-middle px-1 col_1 text-center">Serie</th>
						<th class="align-middle px-1 text-center col_2">Documento</th>
						<th class="align-middle px-1 col_3">Doc. Cliente</th>
						<th class="align-middle px-1 col_4">F. Emisión</th>
						<th class="align-middle px-1 text-right col_5">Gravado</th>
						<th class="align-middle px-1 text-right col_6">Exonerado</th>
						<th class="align-middle px-1 text-right col_7">I.G.V</th>
						<th class="align-middle px-1 text-right col_8">Importe Total </th>
						<th class="align-middle px-1 text-center col_9">Sunat</th>
						<th class="align-middle px-1 col_10">Estado</th>
						<th class="align-middle px-1 col_detalle_doc col_11">Detalle</th>
						<th class="align-middle px-1  col_imprimir col_12">Imprimir</th>
						<th class="align-middle px-1  col_opciones col_13">Anular</th>
					</tr>
				</thead>
				<tbody id="tabla_documentacion" class="bg-light">
				</tbody>
			</table>
		</div>
	</div>
	<ul class="pagination mouse justify-content-center m-1" id="paginationDocumentacion"></ul>
</div>

<div class="modal fade in" id="modal_anular_documentacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-light">Emitir Nota de Credito &nbsp; <h5 class="text-light" id="serie_anular"></h5></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button id="btn_cerrar_anulacion">
            </div>
            <div class="modal-body rounded-bottom px-1 pt-0 pb-1 my-0" id="modal_impresion_body">
                <div id="form_nota_credito">                      
                    <div class="col-sm-12 container-fluid text-next text-center m-0 p-0">
                    	<div class="col-sm-12 row px-0 m-0 justify-content-center">
	                        <form class="col-sm-12 text-left text-dark">
								<div class="form-group row mt-2 mb-1">
								    <label for="staticEmail" class="col-sm-4 col-form-label">Tipo de Nota de Crédito :</label>
								    <!-- btn_nota_credito -->
								    <div class="col-sm-8">
								      	<select class="form-control mr-sm-2" id="slc_nota_credito" disabled>
								        <!-- <option class="h6" selected></option> -->
								        <option class="h6" value="01" selected>Anulación de la operación</option>
								        <!-- <option class="h6" value="02">Corrección por error en la descripción</option>
								        <option class="h6" value="03">Descuento global</option>
								        <option class="h6" value="03">Descuento por ítem</option>
								        <option class="h6" value="03">Devolución total</option>
								        <option class="h6" value="03">Devolución por ítem</option>
								        <option class="h6" value="03">Bonificación</option>
								        <option class="h6" value="03">Disminución en el valor</option>
								        <option class="h6" value="13">Otros Conceptos</option> -->
								      </select>
								      
								    </div>
								</div>
								<div class="form-group row mb-1">
								    <label class="col-sm-4 col-form-label">Referencia de la Nota de Crédito :</label>
								    <div class="col-sm-8">
								      	<div class="row col-sm-12 mx-0 px-0">
								      		<input type="" class="form-control col-md-4 col-sm-4" id="serie_referencia" disabled>
								      		<input type="" class="form-control col-md-8 col-sm-8" id="numeracion_referencia" disabled>
								      	</div>
								    </div>
								</div>
								<div class="form-group row">
								    <label for="staticEmail" class="col-sm-4 col-form-label">Motivo o Sustento :</label>
								    <div class="col-sm-8">
								      	<input type="text" class="form-control" disabled id="motivo_nota_credito">
								    </div>
								</div>
								<div class="col-sm-12 mt-2 text-dark">
									<div class="row justify-content-end">
										<!-- <div class="mx-2">
											<a class="btn btn-light text-capitalize" id="btn_cerrar_modal">Cerrar</a>
										</div> -->
										<a class="btn btn-primary" id="btn_nota_credito">Enviar Nota de Credito</a>
									</div>
								</div>
							</form>
                    	</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade in" id="modal_detalle_documentacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-left: 0px !important;">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-light"><span id="otm_encabezado_detalle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body rounded-bottom px-1 pt-0 pb-1 my-0" id="modal_detalle_body">
                <div class="col-sm-12 container-fluid text-center m-0 p-0">
                    <div class="col-sm-12 row px-0 m-0">
	                    <div id="imagen-logo" class="col-sm-4 border m-0 p-0 mt-1">
	                        <img src="../img/login.png" class="img-fluid p-0 logo_impresion m-0" alt="">
	                    </div>

	                    <div id="datos_empresa_detalle" class="col-sm-4 m-0 p-1 mt-1 text-dark">
		                    <p class="p-0 m-0 font-weight-bold">NEXT TECHNOLOGIES E.I.R.L</p>
		                    <p class="p-0 m-0">CAL.ZARUMILLA NRO. 1375 SECTOR PUEBLO NUEVO CAJAMARCA - JAEN - JAEN</p>
		                    <p class="p-0 m-0">945481724</p>
		                </div>   

	                    <div id="datos_serie_detalle" class="col-sm-4 border m-0 p-0 mt-1 text-dark justify-content-center align-items-center">
	                        <p id="ruc_detalle" class="m-0 p-0 font-weight-bold">20538954099</p>
	                        <p id="tipo_doc_detalle" class="m-0 p-0 font-weight-bold">TIPO DOC</p>
	                        <p id="serie_detalle" class="m-0 p-0 font-weight-bold">NUMERACION</p>
	                    </div>

	                    <div class="col-sm-12 m-0 p-2 mt-1 text-dark justify-content-center align-items-center" id="datos_cliente_detalle">
	                        <p class="m-0 p-0 font-weight-bold text-left">CLIENTE &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;      &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;   &nbsp;    : <span id="doc_cliente_detalle" class="font-weight-normal pl-1">********</span></p>

	                        <p class="m-0 p-0 font-weight-bold text-left">FECHA DE EMISIÓN :<span id="fecha_emision_detalle" class="font-weight-normal pl-1">F_EMITIDA</span></p>

	                        <p class="m-0 p-0 font-weight-bold text-left">TIPO PAGO &nbsp; &nbsp; &nbsp; &nbsp &nbsp; &nbsp; &nbsp;  &nbsp;  :<span id="tipo_pago_detalle" class="font-weight-normal pl-1"></span></p>
	                    </div>
                    </div>
                        
                    <hr id="linea_detalle" class="m-0 p-0 my-1">  

					<div class="col-sm-12 m-0 p-0 text-dark" id="body_documentacion_detalle">
						<div class="table-responsive p-0 m-0">
							<table class="table table-hover table-striped texto mb-0 pb-0" id="tabla_detalle_documentacion">
							    <thead class="bg-dark text-light">
									<tr>
										<th class="col_1">Cod.</th>
										<th class="col_2">Cant.</th>
										<th class="col_3">Descripción</th>
										<th class="col_unid_medida col_4" >U. Medida</th>
										<th class="col_5">Precio</th>
										<th class="col_6">Importe</th>
									</tr>
								</thead>
								<tbody class="bg-light" id="filas_documentacion"></tbody>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Operaciones Gravadas S/. :</td>
									<td colspan="2" id="gravado_detalle" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Operaciones Exoneradas S/. :</td>
									<td colspan="2" id="exonerado_detalle" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">I.G.V S/. :</td>
									<td colspan="2" id="igv_imprimir_detalle" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Monto total de otros cargos S/. :</td>
									<td colspan="2" id="otros_cargos_detalle" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Importe Total S/. :</td>
									<td colspan="2" id="importe_total_detalle" class="p-1 m-0">0.00</td>
								</tr>
							</table>
						</div>					
					</div>
					<!-- <hr id="linea_detalle" class="m-0 p-0 my-1">
					<div class="col-sm-12">
						<div class="row justify-content-end">
							<a class="btn btn-primary text-capitalize" class="close" data-dismiss="modal" aria-label="Close">Cerrar</a>
						</div>
					</div> -->
					<hr id="" class="m-0 p-0 my-1">

					<p class="my-1 text-right text-primary">*Se enviará un correo con los XML correspondientes (BV/F).</p>

					<div class="d-flex justify-content-end align-content-end">
						<div class="input-group input-group-sm col-sm-6 px-0 group_prepend_notas">
							<input type="hidden" id="filename_xml">
							<input type="text" class="form-control border" placeholder="Ingresar correo destino" id="correo_text" autocomplete="off" required="">
							<a class="btn btn-primary btn-group-sm ml-1" 
								id="btn_enviar_correo" href="#">Enviar Email<i class="fa fa-send ml-1"></i>
							</a>
						</div>
						
					</div>

                </div>
            </div>
        </div>
    </div>
</div>



<div class="modal fade in" id="modal_info_sunat" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-light">Información de Sunat &nbsp; <h5 class="text-light" id="serie_info"></h5></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button id="btn_cerrar_info_sunat">
            </div>
            <div class="modal-body rounded-bottom px-1 pt-0 pb-1 my-0" id="modal_info_sunat_body">
                 <div class="col-sm-12">
                    <div class="row justify-content-center">

						<div class="col-sm-12 row form-group mt-3 mb-0" id="fecha_emitida_sunat"></div>

						<div class="col-sm-12 row form-group mb-0">
							<label class="font-weight-bold">Codigo : </label>
							<label class="ml-2 badge status_ingreso" id="codigo_sunat">----</label>
						</div>

						<div class="col-sm-12 row form-group mb-0">
							<label class="font-weight-bold">Mensaje : </label>
							<label class="ml-2" id="mensaje_sunat">----</label>
						</div>

						<div class="col-sm-12 row form-group mb-0" id="estado_comprobante"></div>

						<div class="col-sm-12 row form-group mb-0" id="sunat_observaciones"></div>

                    </div>
                    <!-- <div class="col-sm-12 mt-3 text-dark">
						<div class="row justify-content-end">
							<a class="btn btn-primary text-capitalize" class="close" data-dismiss="modal" aria-label="Close">Cerrar</a>
						</div>
					</div>  -->                   
                </div>
            </div>
        </div>
    </div>
</div>