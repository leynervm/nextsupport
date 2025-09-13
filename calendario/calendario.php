<div id="container">
	<div class="contenedor_flexible">

		<div class="slider_flex" id="slider_notas">
			<div class="content" id="contenedor_calendario">
				<div class="content_body">
					<div class="content_division">
						<div class="calendar-container">

							<div class="calendar">
								<div class="year-header">
									<span class="year" id="label"></span> 
									<span class="left-button fa fa fa-caret-up" id="prev"> </span> 
									<span class="right-button fa fa-caret-down" id="next"> </span>
								</div>
								<div class="month-header">
									<span class="mes" id="label"></span> 
									<span class="left-button-month fa fa-chevron-left" id="prev-month"> </span> 
									<span class="right-button-month fa fa-chevron-right" id="next-month"></span>
								</div> 
								<table class="days-table w-100"> 
									<td class="day">Dom</td> 
									<td class="day">Lun</td> 
									<td class="day">Mar</td> 
									<td class="day">Mie</td> 
									<td class="day">Jue</td> 
									<td class="day">Vie</td> 
									<td class="day">Sab</td>
								</table>

								<div class="frame"> 
									<table class="dates-table w-100"> 
										<tbody class="tbody">             
										</tbody> 
									</table>
								</div>
							</div>
							
							<a class="button" href="#" id="agregar_nueva_nota"><span class="fa fa-plus pr-1"></span>Agregar</a>
							<a class="button" href="#" id="btn_calendario_hoy"><span class="fa fa-calendar pr-1"></span>Hoy</a>
						</div>
								
						<div class="events_container_horizontal">
							<div class="body_event_notas_next">
								<div class="marquee"><span>NEXT TECHNOLOGIES E.I.E.R.L</span></div>
							</div>
						</div>
								
					</div>

					<div class="events-container">
						<div class="events-contenido" id="sliderv"></div>
					</div>
				</div>
			</div>
					
			<div class="form_nota" id="contenedor_form_notas">

				<div style="display: none;" class="container px-0" id="main_cuestionario">
				</div>
						
				<div class="contenido_nota col-sm-12">
					<div class="row align-items-center">
						<div class="imagen_nota col-lg-4 col-md-5 col-sm-12 d-lg-block d-md-none d-sm-none">
							<img src="../img/calendar.jpg" alt="">
						</div>

						<div class="contenedor_nota col-lg-8 col-md-12 col-sm-12">
							<div class="col-sm-12 h-100">

								<h3 class="titulo_descripcion_nota">Mis Notas Next</h3>

								<div class="row">
									<div class="col-lg-6 col-md-6 col-sm-12 px-0">

										<input type="hidden" id="id_nota_update">

										<div class="col-sm-12 form_group_notas_next mb-2">
											<div class="border_notas_next">
												<span class="header_form_notas_next">Categoría de la Nota</span>
		
												<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
													<select class="form-control" id="slc_categoria_nota" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Selecciona la categoria de la nota')">
													</select>
													<!-- <a class="button" id="btn_agregar_categoria" href="#"><span class="fa fa-plus-circle"></span></a> -->
												</div>
											</div>
										</div>

										<div class="col-sm-12 form_group_notas_next mb-2">
											<div class="border_notas_next">
												<span class="header_form_notas_next">Prioridad de la Nota</span>
														
												<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
													<select class="form-control" id="slc_prioridad_nota" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Selecciona la prioridad de la nota')">
														<option class="h6" value="" selected > SELECCIONAR </option>
														<option class="h6" value="2">ALTA</option>
														<option class="h6" value="1">MEDIA</option>
														<option class="h6" value="0">BAJA</option>
													</select>
												</div>
											</div>						
										</div>
									</div>

									<div class="col-lg-6 col-md-6 col-sm-12 form_group_notas_next mb-2">
										<div class="border_notas_next h-100">
											<span class="header_form_notas_next">Programar Fecha y Hora </span>
											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<div class="input-group-prepend">
													<span class="input-group-text">FECHA</span>
												</div>
												<input type="text" class="form-control" id="fecha_nota" autocomplete="off" required data-toggle="datepicker" readonly>
											</div>

											<div class="input-group input-group-sm col-sm-12 mb-1 group_prepend_notas">
												<div class="input-group-prepend">
													<span class="input-group-text">HORA</span>
												</div>
												<input  class="hora form-control" id="hora_nota" type="text" readonly autocomplete="off" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Establece la hora de la nota')">
												<span class="fa fa-clock-o pl-2 icono_btn_hora" id="icono_btn_hora"></span>
											</div>

										</div>
									</div>

									<div class="col-lg-12 col-md-12 col-sm-12 form_group_notas_next mb-2">
										<div class="border_notas_next">
											<span class="header_form_notas_next">Descripción</span>

											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<input class="form-control text-uppercase" type="text" id="descripcion_nota" autocomplete="off" required oninput="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Ingresa la descripcion de la nota')">
												<a class="button btn_ir_descripcion" href="#" id="btn_ir_descripcion"><span class="fa fa-user-plus"></span></a>
											</div>
										</div>						
									</div>

									<div class="col-lg-12 col-md-12 col-sm-12 form_group_notas_next mb-2">
										<div class="border_notas_next">
											<span class="header_form_notas_next">Responsable</span>

											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<select class="form-control" id="responsable_nota" required oninput="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Ingresa el responsable')">
												</select>
											</div>
										</div>
									</div>

									<div class="col-lg-6 col-md-6 col-sm-12 form_group_notas_next mb-2">
										<div class="border_notas_next">
											<span class="header_form_notas_next">Configuración de Notificaciones</span>
												
											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<div class="input-group-prepend">
													<span class="input-group-text">Notificarme</span>
												</div>
												<select class="form-control" id="slc_notificacion_nota" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Selecciona el inicio de la notificacion')">			
													<option class="h6" value="" hidden selected>SELECCIONAR</option>
													<option class="h6" value="15">15 min antes</option>
													<option class="h6" value="30">30 min antes</option>
													<option class="h6" value="60">1 hr antes</option>
													<option class="h6" value="120">2 hrs antes</option>
													<option class="h6" value="300">5 hrs antes</option>
												</select>
											</div>

											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<div class="input-group-prepend">
													<span class="input-group-text">Repetir</span>
												</div>
												<input id="repetir_notificacion_nota" type="number" class="form-control" value="1" min="1" max="5" required oninput="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Establece el numero de notificaciones que se mostrara')">
											</div>

											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">
												<div class="input-group-prepend">
													<span class="input-group-text">Mostrar cada</span>
												</div>
												<select class="form-control" id="slc_mostrar_nota_cada" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Establece el rango de tiempo en el que se mostrara la notificacion')">				
													<option class="h5" value="" hidden selected>SELECCIONAR</option>
												</select>
											</div>
												
										</div>
									</div>

									<div class="col-lg-6 col-md-6 col-sm-12 form_group_notas_next mb-2">
										<div class="border_notas_next h-100">
											<span class="header_form_notas_next">Estado</span>
											<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 group_prepend_notas">

												<select class="form-control" id="slc_estado_nota" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Selecciona el estado de la nota')">
													<option class="h6" value="">SELECCIONAR</option>
													<option class="h6" value="PENDIENTE" selected >PENDIENTE</option>
													<option class="h6" value="REALIZADO">REALIZADO</option>
												</select>
											</div>
										</div>
									</div>

								</div>
							
								<div class="col-sm-12 text-center mb-2">
											
									<a href="#" class="button btn_guardar_nota" id="btn_guardar_nota"><span class="fa fa-save pr-1"></span>Guardar</a>
									<a href="#" class="button btn_guardar_nota" id="btn_actualizar_nota"><span class="fa fa-refresh pr-1"></span>Actualizar Datos</a>

								</div>

							</div>
									<!-- #FIN DE COL-SM-12 INICIAL -->
						</div>

						<div class="contenedor_vista_nota col-lg-8 col-md-12 col-sm-12">
							<div class="col-sm-12 px-0">
		
								<h3 class="titulo_descripcion_nota">Detalle de la Nota</h3>
								<input type="hidden" id="id_nota_ver">
										
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">CATEGORIA : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_categoria"></span>
								</div>

								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">ATENCION : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_atencion"></span>
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">CLIENTE : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_cliente"></span>
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">DIRECCION : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_direccion"></span>
								</div>

								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">TELEFONO : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_telefono"></span>
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">REFERENCIA : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_referencia"></span>
								</div>
												
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">CONTACTO : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_contacto"></span>
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">CELULAR : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_celular"></span>
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">FECHA : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_fecha"></span>
									<!-- <input type="text" class="form-control descripcion_vista_nota" id="lbl_fecha" autocomplete="off" required data-toggle="datepicker" readonly> -->
								</div>
		
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">HORA : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_hora"></span>
									<!-- <input  class="hora form-control descripcion_vista_nota" id="lbl_hora" type="text" readonly autocomplete="off" required onchange="this.setCustomValidity('')" oninvalid="this.setCustomValidity('Establece la hora de la nota')">
									<span class="fa fa-clock-o pl-2 icono_btn_hora" id="icono_btn_hora_vista"></span> -->
								</div>
											
								<div class="input-group input-group-sm col-sm-12 mt-2 mb-1 input_group_vista_nota">
									<div class="input-group-prepend">
										<span class="input-group-text">RESPONSABLE : </span>
									</div>
									<span class="form-control descripcion_vista_nota" id="lbl_responsable"></span>
								</div>
		
								<div class="col-sm-12 p-2 text-center">
									<a class="button btn_postergar" href="#" id="btn_postergar" data-toggle="modal" data-target="#modal_postergar_nota"><span class="fa fa-clock-o pr-1"></span> Postergar </a>
									<a class="button btn_asistir bg-success" href="#" id="btn_asistir_nota"><span class="fa fa-arrow-right pr-1"></span> Asistir </a>
								</div>
											
							</div>
						</div>

					</div>
					<a class="" id="btn_cerrar_nota" href="#" ><i class="fa fa-times"></i></a>
						
				</div>
					
			</div>
		</div>

	</div>
</div>
		
<div class="modal fade in" id="modal_descripcion_nota" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog modal-dialog-centered modal-md" role="document">
		<div class="modal-content">

			<div class="modal-header bg_header_modal_notas">
				<h5 class="modal-title text-light">Notas Next </h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button id="btn_cerrar_info_sunat">
			</div>

			<div class="modal-body">
				<div class="contenedor_descripcion_nota col-sm-12">

					<h3 class="titulo_descripcion_nota">Detalle de la Nota</h3>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-text-width pr-1"></span> ATENCIÓN </br> A REALIZAR &nbsp; </span>
						</span>
						<textarea class="form-control text-uppercase" tabindex="1" id="detalle_descripcion" title="Completa descripcion"  rows="2" autocomplete="off" required tabindex="1"></textarea> 
						<!-- <input type="text" id="detalle_descripcion" class="form-control" title="Completa descripcion" autocapitalize="on"> -->
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-credit-card pr-1"></span> DNI / RUC &nbsp;  &nbsp;&nbsp; </span>
						</span>
						<input type="text" id="detalle_dni_ruc" class="form-control" tabindex="2" autocomplete="off" maxlength="11" placeholder="BUSCAR CLIENTE ..." onkeyup="this.value = this.value.replace(/\s+/g, '').trim(); 
							var val = this.value; val = val.replace(/[^0-9]+/g, '');
							 $(this).val(val); " onblur="this.value = this.value.replace(/\s+/g, '').trim(); 
							var val = this.value; val = val.replace(/[^0-9]+/g, '');
							 $(this).val(val);">
						<a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_cliente_nota" href="#"><i class="fa fa-search"></i></a>
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span id="span_cliente" class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-user-plus pr-1"></span> CLIENTE &nbsp; &nbsp; &nbsp;&nbsp;</span>
						</span>
						<input type="text" id="detalle_cliente" tabindex="3" class="form-control text-uppercase" autocomplete="off">
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-map-marker pr-1"></span> DIRECCIÓN &nbsp; &nbsp; </span>
						</span>
						<input type="text" id="detalle_direccion" tabindex="4" class="form-control text-uppercase" autocomplete="off">
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-home pr-1"></span>REFERENCIA</span>
						</span>
						<input type="text" id="detalle_referencia" class="form-control text-uppercase" autocomplete="off" tabindex="5">
					</div>

					<div class="input-group input-group-sm mb-1 group_prepend_notas">
						<span  class="input-group-prepend">
							<span class="input-group-text"><span class="fa fa-phone pr-1"></span> TELEFONO &nbsp; &nbsp; </span>
						</span>
						<input type="text" id="detalle_telf" class="form-control" maxlength="9" autocomplete="off" tabindex="6" onkeyup="this.value = this.value.replace(/[^0-9]+/g, '');	    
      						this.value = this.value.replace(/\s/g, '').trim();">
					</div>

					<div id="deslizar_contacto_nota">
						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<span class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-user pr-1"></span> CONTACTO &nbsp;&nbsp; </span>
							</span>
							<input type="text" id="detalle_contacto" class="form-control text-uppercase" autocomplete="off" tabindex="7" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
						</div>

						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<span class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-mobile pr-1"></span> CELULAR &nbsp; &nbsp; &nbsp; &nbsp; </span>
							</span>
							<input type="text" id="detalle_celular" class="form-control" maxlength="9" autocomplete="off" tabindex="8" onkeyup="this.value = this.value.replace(/[^0-9]+/g, '');	    
      								this.value = this.value.replace(/\s/g, '').trim();">
						</div>
					</div>

					<div class="col-sm-12 text-center p-2">
						<a class="button btn_confirmar" href="#" id="btn_confirmar"><span class="fa fa-check-circle pr-1"></span> Confirmar Datos </a>
						<a class="button btn_cancelar_nota" href="#" id="btn_limpiar_detalle_nota"><span class="fa fa-trash pr-1"></span> Limpiar </a>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>

		


