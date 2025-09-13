<?php

include("../supportnext2021/conexion.php");
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");
session_start();


if (isset($_SESSION['usuario_next21'])) {

	$_SESSION['next_time'] = time();
	$id_usuario = $_SESSION['id_usuario'];

	$obj = new privilegios();
	$datos = $obj->obtenerPrivilegios($id_usuario);
	// print_r($datos);
	$rango = $datos->rango;
	$cotizar = $datos->ver_cotizacion == "true" ? true : false;
	// print_r($cotizar);

}

?>


<style>
	input[type=number]::-webkit-inner-spin-button,
	input[type=number]::-webkit-outer-spin-button {
		-webkit-appearance: none;
		margin: 0;
		text-align: right;
	}

	input[type=number] {
		-moz-appearance: textfield;
	}
</style>

<div class="col-sm-12 my-2 form_soporte_next form_detalle_cuestionario">
	<div class="row">

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-12 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-user pr-1"></span> DNI / RUC :
			</span>
			<label id="lbl_ruc_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-12 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-user pr-1"></span> RAZON SOCIAL :
			</span>
			<label id="lbl_razonsocial_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-12 col-md-12 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-map-marker pr-1"></span> DIRECCION :
			</span>
			<label id="lbl_direccion_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-phone pr-1"></span> TELEFONO :
			</span>
			<label id="lbl_telefono_cu"></label>
		</div>


		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-level-up pr-1"></span> REFERENCIA :
			</span>
			<label id="lbl_referencia_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-user-plus pr-1"></span> CONTACTO :
			</span>
			<label id="lbl_contacto_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-phone pr-1"></span> TELEF. CONTACTO :
			</span>
			<label id="lbl_telefoncontacto_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-tag pr-1"></span>CATEGORIA :
			</span>
			<label id="lbl_categoria_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-calendar pr-1"></span> FECHA :
			</span>
			<label id="lbl_fecha_cu"></label>
		</div>

		<div class="input-group input-group-sm mb-1 col-lg-6 col-md-6 col-sm-12">
			<span class="title_detalle_cuestionario">
				<span class="fa fa-tag pr-1"></span> ID NOTA :
			</span>
			<label id="lbl_id_nota"></label>
		</div>

		<input id="id_cuestionario_bd" type="hidden">

	</div>
</div>

<div class="col-sm-12 px-0">
	<div class="table-responsive">
		<table class="table users table-hover table-striped texto" id="tabla_detalle_cuestionario">
			<thead class="bg-dark text-light">
				<tr>
					<th class="align-middle">ITEM</th>
					<th class="align-middle">EQUIPO</th>
					<th class="align-middle">DESCRIPCION</th>
					<th class="align-middle">MARCA</th>
					<th class="align-middle">MODELO</th>
					<th class="align-middle">ESPECIFICACIONES</th>
					<th class="align-middle">CANTIDAD</th>
					<th class="align-middle">PRECIO</th>
					<th class="align-middle">IMPORTE</th>

					<?php if ($cotizar) : ?>
						<th class="align-middle">OPCIONES</th>
					<?php endif; ?>

					<?php if ($rango < 1) : ?>
						<th class="align-middle">ELIMINAR</th>
					<?php endif; ?>
				</tr>
			</thead>
			<tbody class="bg-light" id="body_detalle_cuestionario"></tbody>
		</table>
	</div>
</div>

<div class="col-sm-12 py-2 text-center">

	<a class="btn_ingreso" href="#" id="btn_inicio_cuestionario"><span class="fa fa-home pr-1"></span>Inicio</a>

	<a class="btn_ingreso" href="#" data-toggle="modal" data-target="#modal_cotizar_cuestionario" id="btn_cotizar"><span class="fa fa-check pr-1"></span>Cotizar</a>

	<a class="btn_ingreso" href="#" id="btn_imprimir_cuestionario_form"><span class="fa fa-home pr-1"></span>Imprimir</a>

</div>


<div class="modal fade in" id="modal_cotizar_cuestionario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog modal-dialog-centered modal-md" role="document">
		<div class="modal-content">

			<div class="modal-header bg_header_modal_notas">
				<h5 class="modal-title text-light">Cotizar </h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<div class="contenedor_postergar_nota col-sm-12">

					<h3 class="titulo_descripcion_nota">Cotizar Información</h3>
					<input type="hidden" id="id_cuestionario_cotizar">

					<!--  <div class="input-group input-group-sm mb-1 group_prepend_notas">
	                    <span class="input-group-prepend">
	                        <span class="input-group-text">INSTALACIÓN Y <br>CONFIGURACIÓN </span>
	                    </span>
	                    <textarea id="text_instalacion_cotizacion" tabindex="1" class="form-control text-uppercase" rows="3" required autocomplete="off"></textarea>
	                </div> -->

					<!-- <div class="input-group input-group-sm mb-1 group_prepend_notas">
	                    <span class="input-group-prepend">
	                        <span class="input-group-text"> TOTAL S/. </span>
	                    </span>
	                    <input class="hora form-control" id="text_total_cotizacion" tabindex="2" type="text" autocomplete="off" required>
	                </div> -->

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<div class="input-group-prepend">
							<span class="input-group-text">MODALIDAD PAGO</span>
						</div>
						<select class="form-control" id="slc_modalidad_cotizacion" tabindex="1">
							<option value="" class="h5">ELEGIR</option>
							<option selected value="Contado" class="h5">CONTADO</option>
							<option value="Credito" class="h5">CREDITO</option>
						</select>
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<div class="input-group-prepend">
							<span class="input-group-text">TIEMPO GARANTÍA</span>
						</div>
						<textarea id="text_garantia_cotizacion" tabindex="2" class="form-control text-uppercase" rows="3" required autocomplete="off"></textarea>
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<div class="input-group-prepend">
							<span class="input-group-text">TIEMPO VALIDÉZ</span>
						</div>
						<input id="text_validez_cotizacion" tabindex="3" value="* PROFORMA VÁLIDA POR 10 DÍAS" class="form-control text-uppercase" required autocomplete="off">
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<div class="input-group-prepend">
							<span class="input-group-text"> OFERTAS </span>
						</div>
						<textarea id="text_ofertas_cotizacion" tabindex="4" class="form-control text-uppercase" rows="2" required autocomplete="off"></textarea>
					</div>

					<div class="col-sm-12 text-center p-2">
						<a class="button btn_confirmar" href="#" id="btn_confirmar_cotizacion"><span class="fa fa-check-circle pr-1"></span> Confirmar cotización </a>
						<a class="button btn_cancelar_nota" href="#" id="btn_limpiar_cotizacion" data-dismiss="modal"><span class="fa fa-times pr-1"></span> Cancelar </a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>