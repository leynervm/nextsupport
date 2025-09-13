<?php

include("conexion.php");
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

<div class="col-sm-12 my-3 px-0" id="form_ingreso">
	<div class="col-sm-12 border_next p-0">

		<p class="text-white text-center p-1 encabezado_next">Servicio</p>

		<div class="col-sm-12 mb-3 text-light">
			<div class="row justify-content-center">
				<div class="form-check form-check-inline px-3">
					<input class="form-check-input servicio_ingreso" type="radio" name="radioServioOptions" id="rdo_garantia" value="GARANTÍA">
					<label class="form-check-label" for="rdo_garantia">GARANTÍA MARCA</label>
				</div>
				<div class="form-check form-check-inline px-3">
					<input class="form-check-input servicio_ingreso" type="radio" name="radioServioOptions" id="rdo_garantia_tienda" value="GARANTÍA TIENDA">
					<label class="form-check-label" for="rdo_garantia_tienda">GARANTÍA TIENDA</label>
				</div>
				<div class="form-check form-check-inline px-3">
					<input class="form-check-input servicio_ingreso" type="radio" name="radioServioOptions" id="rdo_contrato" value="CONTRATO">
					<label class="form-check-label" for="rdo_contrato">CONTRATO</label>
				</div>
				<div class="form-check form-check-inline px-3">
					<input class="form-check-input servicio_ingreso" type="radio" name="radioServioOptions" id="rdo_facturable" value="FACTURABLE">
					<label class="form-check-label" for="rdo_facturable">FACTURABLE</label>
				</div>
			</div>
		</div>	
	</div>

	<div class="col-sm-12 mt-3 px-0">
		<div class="row justify-content-center mx-0">

			<div class="col-sm-12 col-md-12 col-lg-4 px-0 mb-3">
				<p class="text-white text-center p-1 mb-2 encabezado_next">Detalles del cliente</p>
				
				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; DNI / RUC</div>
					</div>
					<input type="text" class="form-control" placeholder="DNI / RUC" id="dni_cliente_text" autocomplete="off" required maxlength="11" tabindex="0">
					<a class="btn btn-primary btn-sm btn-group-sm btn_border_none_sm" id="btn_seleccionar_cliente" href="#"><i class="fa fa-search"></i></a>	
				</div>

				<div id="form_dni" style="display: none;">			
					<div class="input-group input-group-sm mb-1 form_group_ingreso">
						<div class="input-group-prepend">
						    <div class="input-group-text"> &nbsp;&nbsp; &nbsp; &nbsp;  CLIENTE </div>
						</div>
						<input type="text" class="form-control text-uppercase" placeholder="NOMBRES DEL CLIENTE" id="nombres_cliente_text" tabindex="1" autocomplete="off">	 
					</div>
					
					<div class="input-group mb-1 input-group-sm form_group_ingreso">
					  	<div class="input-group-prepend">
					    	<div class="input-group-text"> &nbsp; DIRECCIÓN</div>
					  	</div>
					  	 <input type="text" class="form-control text-uppercase" id="direccion_cliente_text" autocomplete="off" tabindex="2"> 
					</div>
					<div class="input-group mb-1 input-group-sm form_group_ingreso">
						<div class="input-group-prepend">
							<div class="input-group-text">TELEF. / CEL.</div>
						</div>
						<input type="text" class="form-control" id="telefono_cliente_text" maxlength="45" autocomplete="off" tabindex="3">
					</div>
					<div class="input-group mb-1 input-group-sm form_group_ingreso">
						<div class="input-group-prepend">
							<div class="input-group-text"> &nbsp; &nbsp; &nbsp; CORREO</div>
						</div>
						<input type="email" class="form-control" id="correo_cliente_text" maxlength="255" autocomplete="off" tabindex="4">
					</div>
				</div>

				<div id="form_ruc" style="display: none;">
					<div class="row">
						<div class="input-group mb-1 input-group-sm col-sm-12 form_group_ingreso">
							<div class="input-group-prepend">
							    <div class="input-group-text"> &nbsp;&nbsp; &nbsp; &nbsp;  CLIENTE</div>
							</div>
							<input type="text" class="form-control text-uppercase" id="razon_social_text" tabindex="1" autocomplete="off">	 
						</div>
						<div class="input-group mb-1 input-group-sm col-sm-12 form_group_ingreso">
							<div class="input-group-prepend">
							    <div class="input-group-text"> &nbsp; DIRECCION</div>
							</div>
							<input type="text" class="form-control text-uppercase" id="direccion_text" tabindex="2">	 
						</div>
						<div class="input-group mb-1 input-group-sm col-sm-12 form_group_ingreso">
							<div class="input-group-prepend">
								<div class="input-group-text">TELEF. / CEL.</div>
							</div>
							<input type="text" class="form-control" id="telefono_cliente_ruc" maxlength="45" autocomplete="off" tabindex="3">
						</div>
						<div class="input-group mb-1 input-group-sm col-sm-12 form_group_ingreso">
							<div class="input-group-prepend">
								<div class="input-group-text"> &nbsp; &nbsp; &nbsp; CORREO</div>
							</div>
							<input type="email" class="form-control" id="correo_empresa_text" maxlength="255" autocomplete="off" tabindex="4">
						</div>
						<div class="input-group mb-1 input-group-sm col-sm-12 form_group_ingreso">
						  	<div class="input-group-prepend">
						    	<div class="input-group-text">&nbsp; CONTACTO</div>
						  	</div>
						  	<input type="text" class="form-control text-uppercase" id="contacto_cliente_text" maxlength="255" autocomplete="off" tabindex="5"> 
						</div>
						<input type="hidden" id="estado_text" name="">
						<input type="hidden" id="condicion_text" name="">
					</div>
				</div>							
			</div>
			
			<div class="col-sm-12 col-md-12 col-lg-4 px-0 px-lg-2 mb-3">
				<p class="text-white text-center p-1 encabezado_next mb-2">Información del equipo</p>						
				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text">TIPO. EQUIPO</div>
					</div>
					<input type="text" class="form-control text-uppercase" id="equipo_text" autocomplete="off" required maxlength="255" tabindex="5">	
				</div>
				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; MARCA</div>
					</div>
					<input type="text" class="form-control text-uppercase" id="marca_equipo_text" autocomplete="off" required maxlength="255" tabindex="6">
	
				</div>

				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp;  MODELO</div>
					</div>
					<input type="text" class="form-control text-uppercase" id="ingreso_modelo_text" autocomplete="off" required tabindex="7">
				</div>
						
				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  SERIE</div>
					</div>
					<input type="text" class="form-control text-uppercase" id="ingreso_serie_text" autocomplete="off" required tabindex="8">

				</div>
				<div class="input-group mb-1 input-group-sm form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text">DESCRIPCION<br>
						 &nbsp; &nbsp;  &nbsp; &nbsp;  EQUIPO</div>
					</div>
					<textarea class="form-control text-uppercase" id="ingreso_descripcion_text" rows="3" autocomplete="off" required tabindex="9"></textarea> 
				</div>			
			</div>

			<div class="col-sm-12 col-md-12 col-lg-4 px-0 mb-3">
				<p class="p-1 text-white text-center encabezado_next mb-2">Descripcion del Servicio</p>
				<div class="input-group input-group-sm mb-1 form_group_ingreso">
					<div class="input-group-prepend">
						<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; FALLA <br>
						&nbsp; &nbsp; &nbsp; SERVICIO </div>
					</div>
					<textarea class="form-control text-uppercase" id="ingreso_falla_text" rows="3" autocomplete="off" required tabindex="10"></textarea> 
				</div>
			</div>
		</div>
	</div>

	<div class="col-sm-12 mt-2 text-center">
		<a class="btn_ingreso mx-2 mb-1" href="#" id="btn_home_ingresos"><i class="fa fa-home"></i>&nbsp; Inicio</a>
		<a class="btn_ingreso_success mx-2 mb-1 text-capitalize" href="#" id="btn-guardar-ingreso"><i class="fa fa-save"></i>&nbsp; Guardar Registro</a>
		<a class="btn_ingreso mx-2 mb-1 text-capitalize" href="#" id="btn-imprimir-ultimo"><i class="fa fa-print"></i> &nbsp; Imprimir Ultimo</a>
	</div>
</div>
