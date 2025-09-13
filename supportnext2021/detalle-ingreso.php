<?php 

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");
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
    	$id_usuario = $_SESSION['id_usuario'];

    	$obj = new privilegios();
    	$datos = $obj->obtenerPrivilegios($id_usuario);
    	// print_r($datos);

    	$ver_detalle = $datos->ver_detalle == "true" ? true : false;
		$guardar_detalle = $datos->s_detalle == "true" ? true : false;

		$ver_accesorio = $datos->ver_partes == "true" ? true : false;
		$guardar_accesorio = $datos->s_partes == "true" ? true : false;
		$editar_accesorio = $datos->u_partes == "true" ? true : false;
		$eliminar_accesorio = $datos->d_partes == "true" ? true : false;

		$editar_ingreso_bd = $datos->u_ingreso == "true" ? true : false;
		$editar_ingreso = $editar_ingreso_bd == true ? "editar_ingreso" : "";
		$rango = $datos->rango ;	
		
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


<div class="col-sm-12 mt-3">
	<div class="row justify-content-center">	
		<div class="col-sm-12 col-md-4 col-lg-4 text-center">
			<span class="text-light ">Nº OT : &nbsp;</span>
			<span class="text-next" id="label_otm_recibido"></span>
			<input type="hidden" id="text_otm_recibido">
		</div>
		<div class="col-sm-12 col-md-4 col-lg-4 text-center">
			<span class="text-light ">Recibido : &nbsp;</span>
			<span class="text-next" id="text_usuario_recibido"></span>
			<input type="hidden" id="hidden_usuario_recibido">
		</div>
		<div class="col-sm-12 col-md-4 col-lg-4 text-center">
			<span class="text-light ">Servicio : &nbsp;</span>
			<span class="text-next" id="text_servicio_recibido"></span>
			<input type="hidden" id="hidden_servicio_recibido">
		</div>
	</div>
</div>

<div class="col-sm-12 my-2">
	<div class="row mx-0" id="form_ingreso_recibido">
		<div class="col-sm-12 col-md-6 col-lg-6 my-2">			
			<div class="row">

				<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; <i class="fa fa-user pr-1"></i> CLIENTE</div>
					</div>
					<input type="text" class="form-control" id="text_cliente_recibido" disabled>
				</div>

				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp;&nbsp; <i class="fa fa-user pr-1"></i>DNI / RUC</div>
					</div>
					<input type="text" class="form-control activo <?php echo $editar_ingreso ?> " id="text_dni_recibido" disabled maxlength="11">
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-phone pr-1"></i>TELEFONO</div>
					</div>
					<input type="text" class="form-control activo <?php echo $editar_ingreso ?>" id="text_telefono_recibido" autocomplete="off" maxlength="45" disabled>
				</div>

				<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-map-marker pr-1"></i>DIRECCIÓN</div>
					</div>
					<input type="text" class="form-control text-uppercase" id="text_direccion_recibido" autocomplete="off" disabled>
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text">&nbsp; &nbsp;<i class="fa fa-envelope pr-1"></i>CORREO</div>
					</div>
					<input type="text" class="form-control" id="text_correo_recibido" disabled>
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; <i class="fa fa-calendar pr-1"></i>FECHA </div>
					</div>
					<input type="text" class="form-control" id="text_fecha_recibido" disabled>
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-user-plus pr-1"></i>CONTACTO</div>
					</div>
					<input type="text" class="form-control text-uppercase activo <?php echo $editar_ingreso ?>" autocomplete="off" id="text_contacto_recibido" disabled>
				</div>
			</div>
		</div>

		<div class="col-sm-12 col-md-6 col-lg-6 my-2">
			<div class="row">
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i id="icono_detalle_ingreso" class=" pr-1"></i> &nbsp; EQUIPO</div>
					</div>
					<input type="text" class="form-control text-uppercase activo <?php echo $editar_ingreso ?>" id="text_equipo_recibido" disabled autocomplete="off">
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; <i class="fa fa-tag pr-1"></i>MARCA</div>
					</div>
					<input type="text" class="form-control text-uppercase activo <?php echo $editar_ingreso ?>" id="text_marca_recibido" disabled autocomplete="off">
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-info-circle pr-1"></i>MODELO</div>
					</div>
					<input type="text" class="form-control text-uppercase activo <?php echo $editar_ingreso ?>" id="text_modelo_recibido" disabled autocomplete="off">
				</div>
				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-th-list pr-1"></i> &nbsp; &nbsp; &nbsp; SERIE</div>
					</div>
					<input type="text" class="form-control text-uppercase activo <?php echo $editar_ingreso ?>" id="text_serie_recibido" disabled autocomplete="off">
				</div>
				<div class="input-group mb-1 input-group-sm col-sm-12 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-list-ol pr-1"></i>DESCRIP.</br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;EQUIPO</div>
					</div>
					<textarea class="form-control text-uppercase <?php echo $editar_ingreso ?>" id="text_descripcion_recibido" rows="2" disabled></textarea> 
				</div>
				<div class="input-group mb-1 input-group-sm col-sm-12 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text"><i class="fa fa-sun-o pr-1"></i>FALLA Y/O </br>SERVICIO</div>
					</div>
					<textarea class="form-control text-uppercase <?php echo $editar_ingreso ?>" id="text_falla_recibido" rows="2" disabled></textarea> 
				</div>

				<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 group_prepend_notas">
					<div class="input-group-prepend">
						<div class="input-group-text">
							<i class="fa fa-usd pr-1"></i> &nbsp; &nbsp; &nbsp;&nbsp; PRECIO</div>
					</div>
					<input class="form-control" id="text_costo" placeholder="S/0.00" autocomplete="off" disabled>
				</div>

			</div>			
		</div>		
	</div>
</div>

<div class="col-sm-12 my-2" id="body_contenedor_detalle">
	<div class="row">
		<div class="col-lg-6 mb-1" id="div_status">
			<p class="p-1 text-light text-center encabezado_next">AGREGAR NUEVO STATUS DEL EQUIPO</p>

			<div class="col-sm-12 px-0">
				<div class="row">
					<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 form_group_ingreso">
						<div class="input-group-prepend">
							<div class="input-group-text"> &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;STATUS </div>
						</div>
						<select class="form-control" id="slc_status" tabindex="0">
						</select>
					</div>

					<div class="input-group input-group-sm mb-1 col-sm-12 col-md-12 col-lg-6 form_group_ingreso">
						<div class="input-group-prepend">
							<div class="input-group-text">ESTADO EQUIPO</div>
						</div>
						<select class="form-control" id="slc_stado_equipo" tabindex="1">
							<option class="h6" value="">SELECCIONAR</option>
							<option class="h6" value="OPERATIVO">OPERATIVO</option>
							<option class="h6" value="INOPERATIVO">INOPERATIVO</option>
						</select>
					</div>

					<!-- <div class="col-sm-12 col-md-12 col-lg-6 my-1" style="display: none;" id="form_status_equipo">
						<div class="row justify-content-center align-items-center align-content-center">
							<div class="form-check form-check-inline px-2">
								<input class="form-check-input estado_equipo" type="radio" name="statusEquipoRadioOptions" id="rdo_operativo" value="OPERATIVO">
								<label class="form-check-label text-light" for="rdo_operativo">OPERATIVO</label>
							</div>
							<div class="form-check form-check-inline px-2">
								<input class="form-check-input estado_equipo" type="radio" name="statusEquipoRadioOptions" id="rdo_inoperativo" value="INOPERATIVO">
								<label class="form-check-label text-light" for="rdo_inoperativo">INOPERATIVO</label>
							</div>
						</div>
					</div> -->
					
				</div>
			</div>
			<div class="input-group input-group-sm mb-1 col-sm-12 px-0 form_group_ingreso">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; DESCRIPCIÓN <br>  &nbsp; &nbsp; &nbsp; DE STATUS</div>
				</div>
				<textarea class="form-control text-uppercase" id="text_descripcion_status" rows="2" tabindex="1"></textarea> 
			</div>

			<div class="input-group input-group-sm mb-1 col-sm-12 px-0 form_group_ingreso">
				<div class="input-group-prepend">
					<div class="input-group-text">INFORMACIÓN<br>CONFIDENCIAL</div>
				</div>
				<textarea class="form-control text-uppercase" id="text_confidencial_status" rows="2" tabindex="2"></textarea> 
			</div>

			<div class="col-sm-12 pt-1 text-center">
				
			<?php if ($guardar_detalle == true) : ?>

				<a id="btn_guardar_detalle_status" href="#" class="btn_ingreso" tabindex="3"><span class="fa fa-save pr-1"></span>Guardar Status </a> 
			
			<?php endif; ?>
				
			</div>
		</div>

	<?php if ($ver_accesorio == true) : ?>

		<div class="col-lg-6 mb-1" id="div_tabla_repuestos">
			<p class="p-1 text-light text-center encabezado_next">SERVICIO REALIZADO / ACCESORIO CAMBIADO</p>

			<div class="table-responsive ">
				<table class="table texto mb-0 pb-0 table-striped" id="tabla_repuestos">
					<thead class="text-light">
						<tr>
							<th class="col_1">Cant.</th>
							<th class="col_3 px-1">U. Medida</th>
							<th class="col_2">Descripción</th>
							<th class="col_4">Serie</th>
							<th class="col_5 px-1">P. Unit</th>
							<th class="col_6 px-1">Importe</th>
							<th class="col_6 px-1">Código</th>

							<!-- <th class="col_1">Item</th>
							<th class="col_3">Descripcion</th>
							<th class="col_2">Serie</th>
							<th class="col_4">Cant.</th>
							<th class="col_5">UM</th>
							<th class="col_6">P. Unit.</th>
							<th class="col_7">Importe</th>
							<th class="col_7">Codigo</th> -->

							<?php if ($eliminar_accesorio == true): ?>
								
							<th class="col_delete_partes"></th>

							<?php endif; ?>
						</tr>
					</thead>

					<tbody class="bg-light" id="filas_repuestos">
					</tbody>
				</table>
			</div>
			<div class="col-sm-12 my-2 text-center">

			<?php if ($guardar_accesorio == true) : ?>

				<a id="btn_agregar_repuesto" href="#" class="btn_ingreso fa fa-plus mx-2"></a>
				<a id="btn_guardar_repuesto" href="#" class="btn_ingreso_success fa fa-save mx-2"></a>

			<?php endif; ?>
						
			</div>
		</div>

	<?php endif; ?>

	</div>
</div>

<div class="col-sm-12 py-2 text-center">

	<a class="btn_ingreso" href="/next_old/next"><i class="fa fa-home"></i>&nbsp; Inicio</a>

	<div class="dropdown d-inline">
		
		<a class="btn_ingreso" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-print pr-2"></i> Imprimir <i class="fa fa-caret-down pl-2"></i></a>
		<div class="dropdown-menu">
			<a class="dropdown-item text-dark" id="btn_print_ingreso" href="#">Orden de Trabajo</a>
			<a class="dropdown-item text-dark" id="btn_print_salida" href="#">Constancia de Entrega</a>
			<a class="dropdown-item text-dark" id="btn_print_informe" href="#">Informe Servicio</a>

			<div class="dropdown-divider" style="border-top: 2px solid rgba(0,0,0,0.15);"></div>
				<a class="dropdown-item text-dark" id="btn_documento_electronico" href="#">Generar Documento Electrónico</a>
		</div>	
	</div>
	
</div>

<?php if ( $ver_detalle == true ): ?>
	
<div class="col-sm-12">
	<div class="table-responsive">
		<table class="table users table-hover table-striped texto">
			<thead class="bg-dark text-light">
				<tr>
					<th class="align-middle col_fecha_desc">FECHA</th>
					<th class="align-middle col_status_des">STATUS</th>
					<th class="align-middle col_descripcion_desc">DESCRIPCIÓN</th>
					<?php if ( $rango < 2) { ?>

					<th class="align-middle">INFORMACION CONFIDENCIAL</th>

					<?php } ?>
					<th class="align-middle col_usuario_des text-center">USUARIO</th>
					<th class="align-middle col_del_detalle"></th>	
				</tr>
			</thead>
			<tbody class="text-center bg-light" id="body_detalle_ingreso"></tbody>
		</table>  
	</div>
</div>
<?php endif ?>

<div class="modal fade in p-0 " id="modal_impresion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-light">Imprimir &nbsp; <span id="otm_encabezado_impresion"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button id="btn_cerrar_impresion">
            </div>
            <div class="modal-body rounded-bottom px-1 pt-0 pb-1 my-0" id="modal_impresion_body">                      
                <div class="col-sm-12 container-fluid text-next text-center m-0 p-0">
                <div class="col-sm-12 row px-0 m-0">
	                <div id="imagen-logo" class="col-sm-4 border m-0 p-0 mt-1">
	                    <img src="../img/login.png" class="img-fluid p-0 m-0 logo_impresion" alt="">
	                </div>

	                <div id="datos_empresa" class="col-sm-4 m-0 p-1 mt-1 text-dark">
	                    <p class="p-0 m-0 font-weight-bold">NEXT TECHNOLOGIES E.I.R.L</p>
	                    <p class="p-0 m-0">CAL.ZARUMILLA NRO. 1375 SECTOR PUEBLO NUEVO CAJAMARCA - JAEN - JAEN</p>
	                    <p class="p-0 m-0">945481724</p>
	                </div>   

	                <div id="datos_serie" class="col-sm-4 border m-0 p-0 mt-1 text-dark justify-content-center align-items-center">
	                    <p id="ruc_imprimir" class="m-0 p-0 font-weight-bold">20538954099</p>
	                    <p id="tipo_doc_imprimir" class="m-0 p-0 font-weight-bold">TIPO DOC</p>
	                    <p id="serie_imprimir_text" class="m-0 p-0 font-weight-bold">NUMERACION</p>
	                    <input type="hidden" id="serie_imprimir">
	                </div>

	                <div id="datos_cliente" class="col-sm-12 m-0 px-0 mt-3 text-dark justify-content-center align-items-center">
                      	<div class="input-group input-group-sm mb-1 col-sm-5 px-0">
							<div class="input-group-prepend">
								<span class="input-group-text">TIPO DOCUMENTO :</span>
							</div>
							<select id="slc_tipo_documento" class="form-control">
								<option class="h6" value="01">FACTURA</option>
								<option class="h6" value="03">BOLETA DE VENTA</option>
							</select>
						</div>
						<div class="col-sm-12">
							<div class="row align-content-start">
								<div class="input-group input-group-sm mb-1 col-sm-7 px-0">
									<div class="input-group-prepend">
										<span class="input-group-text">CLIENTE :</span>
									</div>
									<input class="form-control col-sm-3" id="doc_cliente_imprimir" tabindex="1" maxlength="11" autocomplete="off">
									<input class="form-control text-uppercase col-sm-9" id="nombre_cliente_imprimir" placeholder="NOMBRES DEL CLIENTE" tabindex="1" disabled>
											
									<a class="btn btn-primary btn-sm btn-group-sm btn_border_none_sm" id="btn_buscarClienteFactura" href="#"><i class="fa fa-search"></i></a>
								</div>

								<div class="input-group input-group-sm mb-1 col-sm-5 px-0 pl-lg-1">
									<div class="input-group-prepend">
										<span class="input-group-text">DIRECCIÓN :</span>
									</div>
									<input class="form-control text-uppercase col-sm-10" id="direccion_cliente_imprimir" placeholder="DIRECCION DEL CLIENTE" tabindex="1" autocomplete="off">
									<input type="hidden" id="estado_cliente_imprimir">
									<input type="hidden" id="condicion_cliente_imprimir">
								</div>
							</div>
						</div>
						
						<div class="col-sm-12 ">
							<div class="row align-content-start">
								<div class="input-group input-group-sm mb-1 col-sm-4 px-0">
									<div class="input-group-prepend">
										<span class="input-group-text">MONEDA :</span>
									</div>
									<select id="slc_tipo_moneda" class="form-control" disabled>
										<option class="h6" value="PEN" selected>SOLES</option>
										<option class="h6" value="USD">DOLAR</option>
									</select>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="row align-content-start">
								<div class="input-group input-group-sm mb-1 col-sm-4 px-0">
									<div class="input-group-prepend">
										<span class="input-group-text">TIPO DE TRIBUTO</span>
									</div>
									<select id="slc_tipo_tributo" class="form-control" disabled>
										<option class="h6" codigo="1000" nameCode="VAT" value="S" name="IGV">IGV IMPUESTO GENERAL A LAS VENTAS</option>
											  	<!-- <option class="h6 disabled" codigo="2000" nameCode="EXC" value="S">ISC IMPUESTO SELECTIVO AL CONSUMO</option>
											  	<option class="h6 disabled" codigo="9995" nameCode="FRE" value="G">EXPORTACIÓN</option>
											  	<option class="h6" codigo="9996" nameCode="FRE" value="Z">GRATUITO</option> -->
										<option class="h6" codigo="9997" nameCode="VAT" value="E" name="EXO" selected>EXONERADO</option>
											  	<!-- <option class="h6" codigo="9998" nameCode="FRE" value="O">INAFECTO</option>
											  	<option class="h6" codigo="999" nameCode="OTH" value="S">OTROS CONCEPTOS DE PAGO</option> -->
									</select>
								</div>
								<div class="input-group input-group-sm mb-1 col-sm-4 px-0 pl-lg-1">
									<div class="input-group-prepend">
										<span class="input-group-text">FORMA DE PAGO :</span>
									</div>
									<select id="slc_tipo_pago" class="form-control" disabled="">
										<option class="h5" value="Contado" selected>Contado</option>
										<option class="h5" value="Credito">Credito</option>
									</select>
								</div>
								<div class="input-group input-group-sm mb-1 col-sm-4 px-0 pl-lg-1">
									<div class="input-group-prepend">
										<span class="input-group-text">FECHA :</span>
									</div>
									<input type="text" class="form-control text-uppercase" id="fecha_emision_imprimir" disabled>
									<input class="form-control text-uppercase" id="hora_emision_imprimir" disabled>
								</div>
							</div>
						</div>
	                    </div>
                    </div>
                        
                    <hr id="linea_login" class="m-0 p-0 my-1">                 
					<div class="col-sm-12 m-0 p-0 text-dark" id="body_documentacion">
						<div class="table-responsive p-0 m-0">
							<table class="table texto table-hover table-striped mb-0 pb-0" id="tabla_detalle_documentos">
							    <thead class="bg-dark text-light">
									<tr>
										<th class="col_1">Cod.</th>
										<th class="col_2">Cant.</th>
										<th class="col_3">Descripción</th>
										<th class="col_unid_medida col_4" >U. Medida</th>
										<th class="col_5">Precio</th>
										<th class="col_6">Importe</th>
										<th class="col_delete_Factura col_7"></th>
									</tr>
								</thead>
								<tbody class="bg-light" id="filas_documentos"></tbody>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Operaciones Gravadas S/. :</td>
									<td colspan="3" id="gravado_imprimir" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Operaciones Exoneradas S/. :</td>
									<td colspan="3" id="exonerado_imprimir" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">I.G.V S/. :</td>
									<td colspan="3" id="igv_imprimir" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Monto total de otros cargos S/. :</td>
									<td colspan="3" id="otros_cargos_imprimir" class="p-1 m-0">0.00</td>
								</tr>
								<tr class="text-right">
									<td colspan="4" class="p-1 m-0">Importe Total S/. :</td>
									<td colspan="3" id="importe_total_imprimir" class="p-1 m-0">0.00</td>
								</tr>
								</table>
							</div>					
						</div>
						<div id="alertBoleta">
							<div class="row align-items-center justify-content-center">
								<div id="alert_modalBoleta"><i class="fa fa-info"></i>Alerta</div>
							</div>
						</div>

						<div class="col-sm-12 mt-2" >
							<div class="row justify-content-around justify-content-lg-between justify-content-md-between">

								<a class="btn btn-primary btn_border_none mb-1" id="btn_imprimir_ticket" href="#"><i class="fa fa-print pr-1"></i>Generar Ticket</a>

								<div class="mensaje_pago">
									<i class="fa fa-info mr-1"></i>Solo se emiten BOLETAS/FACTURAS al "CONTADO"
								</div>

								<div class="btn-group mb-1"> 
									<a class="btn btn-primary btn_border_none" id="btn_registrar_venta" href="#">Generar Boleta / Factura</a>
									<div class="btn-group">
										<a id="btn_imprimir_boleta" class="btn btn-dark text-capitalize dropdown-toggle dropdown-toggle-split"data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-print pr-2"></i><span class="sr-only">Toggle Dropdown</span></a>
										<div class="dropdown-menu">
											<a class="dropdown-item text-dark btn_imprimir_documento" data="ticket" href="#">Ticket</a>
											<a class="dropdown-item text-dark btn_imprimir_documento" data="a4" href="#">A4</a>
										</div>
									</div>
								</div>
							</div>
						</div>
                    </div>
            </div>
        </div>
    </div>
</div>