$(document).ready(function () {

	var timerId;
	var rucEmisionElectronica = '20538954099';

	var print_salida = false;
	var solucion = false;
	var diagnosticado = false;
	var solucionado = false;
	var contadorIngreso = 0;

	toastr.options = {
		"closeButton": true,
		"debug": false,
		"newestOnTop": true,
		"progressBar": false,
		"positionClass": "toast-top-center",
		"preventDuplicates": true,
		"onclick": null,
		"showDuration": "300",
		"hideDuration": "1000",
		"timeOut": "4000",
		"extendedTimeOut": "1000",
		"showEasing": "swing",
		"hideEasing": "linear",
		"showMethod": "fadeIn",
		"hideMethod": "fadeOut"
	}

	// timerId = setInterval(function(){
	// 	cerrarSesionAuto();
	// },300000);

	if ($('#id_usuario_validado').val() == undefined) {

		clearInterval(timerId);

	}
	else {
		timerId = setInterval(cerrarSesionAuto, 300000);
	}


	$("#resultados_busqueda").fadeOut(0);
	$("#resultados_step").fadeOut(0);

	if ($("#list_soporte_tecnico .lista_features").first().find('li').length > 3) {

		$("#list_soporte_tecnico .lista_features").first().addClass("justify-content-around");

	}

	if ($("#list_soporte_tecnico .lista_features").last().find('li').length > 3) {

		$("#list_soporte_tecnico .lista_features").last().addClass("justify-content-around");

	}


	$("#list_utilidades").click(function (e) {

		$(".subMenu_section").hide();

		if ($("#list_soporte_tecnico").children('.subMenu_features').is(":visible")) {
			$("#list_soporte_tecnico").children(".subMenu_features").toggle();
		}

		$(this).children(".subMenu_features").toggle();

		e.preventDefault();
	})


	$(document).on("click", function (e) {

		var container = $(".list_item");

		if (!container.is(e.target) && container.has(e.target).length === 0) {
			//Se ha pulsado en cualquier lado fuera de los elementos contenidos en la variable container
			$(".subMenu_features").slideUp();
			$(".subMenu_section").hide();
		}

	});


	function cerrarSesionAuto() {

		var id_usuario = $('#id_usuario_validado').val();

		if (id_usuario !== undefined) {

			$.post('../supportnext2021/cerrar-sesion-auto.php', { id_usuario }, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);
					// console.log(datos);

					if (datos.success == "login") {

						window.location = "../next/index.php";

					}
				}
				else {

					console.log(respuesta);

				}
			})
		}
	}

	extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {

		if (data.success == true) {

			if (data.apellidos == null || data.nombres == null ||
				data.apellidos.trim() == "" || data.nombres.trim() == "") {

				$(".circle_notification").css("display", "block");

			}
			else {
				$(".circle_notification").hide();

			}
		}
	})


	$("#list_soporte_tecnico").click(function (e) {

		$(".subMenu_section").hide();

		if ($("#list_utilidades").children('.subMenu_features').is(":visible")) {
			$("#list_utilidades").children(".subMenu_features").toggle();
		}

		$(this).children(".subMenu_features").toggle();
		e.preventDefault();

	})

	$(".subMenu_features").click(function (e) {

		e.stopPropagation();

	})


	$("#list_perfil").click(function (e) {

		$(".subMenu_features").hide();
		$(".alert_mensaje").css("opacity", "0");
		$(".alert_mensaje").css("display", "none");

		$(this).children(".subMenu_section").toggle();
		e.preventDefault();

	})

	$(".subMenu_section").click(function (e) {

		e.stopPropagation();

	})


	function openNav() {
		// document.getElementById("Medium").style.width = "100%";
		$('#Medium').css({ 'width': '320px' });
	}

	function closeNav() {
		// document.getElementById("Medium").style.width = "0%";
		$('#Medium').css({ 'width': '0%' });
	}

	// var checkJSON = function (m) {

	// 	if (typeof m == 'object') {

	// 		try {
	// 			m = JSON.stringify(m);
	// 		}
	// 		catch (err) {
	// 			return false;
	// 		}
	// 	}

	// 	if (typeof m == 'string') {

	// 		try {
	// 			m = JSON.parse(m);
	// 		}
	// 		catch (err) {
	// 			return false;
	// 		}
	// 	}

	// 	if (typeof m != 'object') {
	// 		return false;
	// 	}

	// 	return true;

	// };

	// jquery extend function
	$.extend({

		redirectPost: function (location, args, target) {
			var form = '';
			$.each(args, function (key, value) {
				// value = value.split('"').join('\"');
				// value = typeof value === 'string' ? value.split('"').join('\"') : '';
				value = typeof value === 'string' ? value.split('"').join('\"') : value;
				form += '<input type="hidden" name="' + key + '" value="' + value + '">';
			});

			$('<form action="' + location + '" target="' + target + '" method="POST">' + form + '</form>').appendTo($(document.body)).submit();
		}
	})


	function mostrarPassword(identifText, identifSpan) {

		var textClave = identifText;

		if (textClave.attr('type') == "text") {
			textClave.attr('type', 'password');
			identifSpan.removeClass('fa fa-eye-slash').addClass('fa fa-eye');
		}
		else {
			textClave.attr('type', 'text');
			identifSpan.removeClass('fa fa-eye').addClass('fa fa-eye-slash');
		}
	}

	$(document).on('click', '#show_password', function () {
		mostrarPassword($('#text_clave_principal'), $('.icon_contraseña'));
	});

	$(document).on('click', '#show_password1', function () {
		mostrarPassword($('#text_clave_cambiar1'), $('.icon_contraseña1'));
	});

	$(document).on('click', '#show_password2', function () {
		mostrarPassword($('#text_clave_cambiar2'), $('.icon_contraseña2'));
	});


	$(document).on('click', '#btn_editar_imagen_user', function () {

		toastr.info("Proximamente en nuevas actualizaciones", "FUNCIÓN NO DISPONIBLE POR EL MOMENTO !");

	});


	function extraer_datos_usuario(id_usuario, callback) {

		$.post('../supportnext2021/update-password-usuario.php', { id_usuario }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				callback(datos);

			}
			else {
				console.log(respuesta);
			}
		})
	}

	$(document).on('click', '#btn_update_password', function () {

		var passOriginal = $('#text_clave_principal').val().trim();
		var pasNew1 = $('#text_clave_cambiar1').val().trim();
		var pasNew2 = $('#text_clave_cambiar2').val().trim();

		var usuario = $('#text_usuario_edit_form').val().trim().toUpperCase();
		var nombres = $('#text_nombres_edit_form').val().trim().toUpperCase();
		var apellidos = $('#text_apellidos_edit_form').val().trim().toUpperCase();
		var correo = $('#text_correo_edit_form').val().trim();

		extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {

			var passOriginalBD = data.clave;

			var datos = {
				id_user_update: data.id_usuario,
				nombres: nombres,
				apellidos: apellidos,
				correo: correo,
				usuario: usuario
			}


			if (nombres == "") {

				toastr.info("Por favor ingrese su nombre", "INGRESAR NOMBRES USUARIO !");
				$('#text_nombres_edit_form').focus();

			}
			else if (apellidos == "") {

				toastr.info("Por favor ingrese sus apellidos", "INGRESAR APELLIDOS USUARIO !");
				$('#text_apellidos_edit_form').focus();
			}
			else if (usuario == "") {

				toastr.info("Por favor ingrese su ID USUARIO", "INGRESAR ID USUARIO !");
				$('#text_usuario_edit_form').focus();
			}
			else if (pasNew1 !== "" || pasNew2 !== "") {

				if (pasNew1.length < 8) {

					toastr.info("Las contraseña debe contener mínimo de 8 dígitos", "CONTRASEÑA NUEVA INCORERECTA !");
					$('#text_clave_cambiar1').focus();

				}
				else if (pasNew2.length < 8) {

					toastr.info("Las contraseña debe contener mínimo de 8 dígitos", "CONTRASEÑA NUEVA INCORERECTA !");
					$('#text_clave_cambiar2').focus();
				}
				else if (pasNew2 !== pasNew1) {

					toastr.info("Las contraseñas nuevas no coinciden", "CONTRASEÑAS NUEVAS DIFERENTES !");
					$('#text_clave_cambiar2').focus();

				}
				else if (passOriginal == "") {

					toastr.info("Ingrese la contraseña actual", "INGRESAR CONTRASEÑA ACTUAL !");
					$('#text_clave_principal').focus();

				}
				else if (passOriginal !== passOriginalBD) {

					toastr.info("La contraseña actual es incorrecta", "CONTRASEÑA ACTUAL INCORRECTA !");
					$('#text_clave_principal').focus();

				}
				else {

					datos.contraseña = pasNew1;
					actualizarPasswordUsuario(datos);

				}
			}
			else {

				datos.contraseña = data.clave;
				actualizarPasswordUsuario(datos);

			}
		})
	})

	function actualizarPasswordUsuario(datos) {

		$.post('../supportnext2021/update-password-usuario.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					swal({
						type: "success", title: "Datos actualizados", text: datos.mensaje,
						timer: 1500, showConfirmButton: false, allowOutsideClick: true
					})

					extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {

						console.log(data);

						if (data.success == true) {

							$("#id_usuario_entregado").val(data.usuario);
							$("#nombre_usuario").text(data.usuario);

							if (data.apellidos == null || data.nombres == null ||
								data.apellidos.trim() == "" || data.nombres.trim() == "") {

								$(".item_link .circle_notification").show();

							}
							else {

								$(".item_link .circle_notification").hide();

							}
						}
					})

				}
				else {

					swal({
						type: "Error", title: "Error", text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}
		})
	}


	$(document).on('keypress', '#text_clave_principal', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 32) {

			return false;
		}
	})

	$(document).on('keyup', '#text_clave_principal', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 32) {

			return false;
		}
	})


	$(document).on('keypress', '#text_clave_cambiar1', function (e) {
		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '32') {
			return false;
		}
	})

	$(document).on('keyup', '#text_clave_cambiar1', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 32) {

			return false;
		}
	})


	$(document).on('keypress', '#text_clave_cambiar2', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 32) {

			return false;
		}
	})

	$(document).on('keyup', '#text_clave_cambiar2', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 32) {

			return false;
		}
	})


	$(document).on('click', '#btn_cerrar_perfil', function () {

		// var pagina = obtenerPagina('paginationIngresos') == undefined ? 1 : obtenerPagina('paginationIngresos');
		// cargar_tabla_ingresos(pagina); 
		$("#datos").fadeOut('slow', function () {

		});

	})


	


	///////////////////// ///////////////////////

	$('#btn_cerrar_alerta').click(function () {

		$('alerta').fadeOut(300);

	})

	// $('.soporte').click(function(){
	//      	$('#barra').css({
	// 		'background':'linear-gradient(235deg, rgba(3,83,108,1) 50%, rgba(11,11,11,1) 50%)',
	//   	});

	//   	$('.navbar-collapse').collapse('hide');
	// });


	// $(document).on('click','#menu_soporte',function(){

	// 	$('body').removeClass('modal-open');
	// 	$('.modal-backdrop').remove();

	// 	ver_usuario();

	// 	$('#barra').css({
	// 		'background':'rgba(11,11,11,1)',
	//   	});

	// 	$("#datos").html('');
	// 	$("#datos").hide();

	// 	if (mostrar_privilegios == "0" || mostrar_privilegios == "1" || mostrar_privilegios == "3"){		
	// 		$('#doc_soporte').show();
	// 	}
	// 	else{
	// 		$('#doc_soporte').hide();
	// 	}
	// });


	// $(document).on('click','#mostrar_todo',function(){

	// 	cargar_tabla_ingresos(1);
	// 	return false;

	// });

	// $(document).on('click', '#btn_volver_inicio', function () {

	// 	var pagina = obtenerPagina('paginationIngresos');
	// 	cargar_tabla_ingresos(pagina);

	// });


	$(document).on('click', '#btn_home_ingresos', function () {

		$("#datos").fadeOut('fast', function () {

			cargar_tabla_ingresos(1);

		});

	});


	$('#vista_general_ingresos').click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			cargar_tabla_ingresos(1);

		})

		return false;

	})

	$(".item_link_features").click(function (e) {

		$('#navbarTogglerDemo03').collapse('hide');
		e.preventDefault();

	})

	function validar_notificacion(datos) {

		if (datos.success == true) {

			if (data.apellidos == null || data.apellidos == "" ||
				data.nombres == null || data.nombres == "") {

				$(".alert_mensaje").css('opacity', "1");
				$(".alert_mensaje").css('display', "block");
				$(".item_link .circle_notification").hide();

			}
			else {

			}
		}
	}

	$(".list_item.push").hover(function () {

		extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {

			if (data.success == true) {
				if (data.apellidos == null || data.nombres == null ||
					data.apellidos.trim() == "" || data.nombres.trim() == "") {


					if ($(".subMenu_section").is(":visible")) {

					}
					else {

						$(".alert_mensaje").css('opacity', "1");
						$(".alert_mensaje").css('display', "block");
						$(".item_link .circle_notification").hide();

					}
				}
				else {
					$(".circle_notification").hide();

				}
			}
		})
	},
		function () {

			$(".alert_mensaje").css('opacity', "0");
			$(".alert_mensaje").css('display', "none");

			extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {
				if (data.success == true) {
					if (data.apellidos == null || data.nombres == null ||
						data.apellidos.trim() == "" || data.nombres.trim() == "") {

						$(".item_link .circle_notification").show();

					}
				}
			})
		});


	$('#ir_editar_perfil').on('click', function (e) {

		$('#navbarTogglerDemo03').collapse('hide');

		if ($(".subMenu_section").is(":visible")) {
			$(".subMenu_section").hide();
		}

		ver_usuario(function (datos) {

			$.get("../supportnext2021/editar-perfil-form.php", function (html) {

				$('#datos').fadeOut('fast', function () {

					extraer_datos_usuario($('#id_usuario_validado').val(), function (data) {
						// console.log(data)
						$('#datos').fadeIn('fast').html(html);
						$("#text_nombres_edit_form").val(data.nombres);
						$("#text_apellidos_edit_form").val(data.apellidos);
						$("#text_correo_edit_form").val(data.correo);
						$("#text_tipo_usuario_edit_form").val(data.tipo_usuario);
						$("#text_usuario_edit_form").val(data.usuario);
						$("#text_id_sesion_edit_form").val(data.id_sesion);

					});
				})
			})
		})

		e.preventDefault();

	});


	$('#registrar_ingreso').on('click', function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/registrar-ingreso.php', function (html) {

				$('#datos').fadeOut('fast', function () {

					contadorIngreso = 0;

					$('#datos').fadeIn('fast').html(html);
					$('#form_ruc').hide();
					$('#form_dni').hide();

					cargar_autocomplete_equipo();
					cargar_autocomplete_marca();
					cargar_autocomplete_serie();
					cargar_autocomplete_clientes();

				});
			})
		})

		return false;

	});

	function cargar_autocomplete_equipo() {

		$("#equipo_text").autocomplete({
			source: function (request, response) {
				$.ajax({
					url: '../supportnext2021/consulta-equipo.php',
					dataType: 'json',
					data: { q: request.term.trim().toUpperCase() },
					success: function (data) {
						// console.log(data);

						if (data.success == "login") {
							window.location = "../next/index.php";
						}
						else if (data[0].success == 2) {
							$(".ui-menu-item").hide();
							console.log("No hay Equipos");
						}
						else if (data[0].success == 1) {
							$(".ui-menu-item").hide();
							console.log("Error al cargar Equipos");
						}
						else {
							response(data);
						}
					}
				});
			},

			minLength: 1

		}).keydown(function (e) {

			if (e.keyCode === 13) {

				tab_next('equipo_text');
			}

		})
	}

	function cargar_autocomplete_marca() {

		$("#marca_equipo_text").autocomplete({
			source: function (request, response) {
				$.ajax({
					url: '../supportnext2021/consulta-marca.php',
					dataType: 'json',
					data: { q: request.term.trim().toUpperCase() },
					success: function (data) {
						// console.log(data);
						if (data.success == "login") {
							window.location = "../next/index.php";
						}
						else if (data[0].success == 2) {
							$(".ui-menu-item").hide();
							console.log("No hay Marcas");
						}
						else if (data[0].success == 1) {
							$(".ui-menu-item").hide();
							console.log("Error al cargar Marcas");
						}
						else {
							response(data);
						}
					}
				});
			},

			minLength: 1

		}).keydown(function (e) {

			if (e.keyCode === 13) {

				tab_next('marca_equipo_text');

			}
		});
	}

	function cargar_autocomplete_serie() {

		$("#ingreso_serie_text").autocomplete({
			source: function (request, response) {
				$.ajax({
					url: '../supportnext2021/consulta-modelo.php',
					dataType: 'json',
					data: { q: request.term.trim().toUpperCase() },
					success: function (data) {
						// console.log(data);
						if (data.success == "login") {
							window.location = "../next/index.php";
						}
						else if (data[0].success == 2) {
							$(".ui-menu-item").hide();
							console.log("No hay Series");
						}
						else if (data[0].success == 1) {
							$(".ui-menu-item").hide();
							console.log("Error al cargar Series");
						}
						else {
							response(data);
						}
					}
				});
			},

			minLength: 1,

			select: function (event, ui) {
				// console.log(ui.item.label.trim().toUpperCase());
				autocompletar_datos_serie(ui.item.label);
			}
		}).keydown(function (e) {

			if (e.keyCode === 13) {

				autocompletar_datos_serie($("#ingreso_serie_text").val().trim().toUpperCase());
				tab_next('ingreso_serie_text');
			}
		});
	}

	function cargar_autocomplete_clientes() {

		$("#dni_cliente_text").autocomplete({
			source: function (request, response) {
				$.ajax({
					url: '../supportnext2021/consulta-clientes.php',
					dataType: 'json',
					data: { q: request.term.trim().toUpperCase() },
					success: function (data) {
						// console.log(data);
						if (data.success == "login") {
							window.location = "../next/index.php";
						}
						else if (data[0].success == false) {
							$(".ui-autocomplete").hide();
							console.log(data[0].mensaje);
						}
						else {
							response(data);
						}
					}
				});
			},

			minLength: 1,

			select: function (event, ui) {
				// console.log(ui.item.label);
				var dni = ui.item.label.trim();
				var inputsFormDNI = ["#nombres_cliente_text"];
				var inputsFormRUC = ["#razon_social_text", "#direccion_text", "#estado_text", "#condicion_text"];
				var inputsFormDNIDB = ["#nombres_cliente_text", "#direccion_cliente_text", "#telefono_cliente_text", "#correo_cliente_text"];
				var inputsFormRUCDB = ["#razon_social_text", "#direccion_text", "#telefono_cliente_ruc", "#correo_empresa_text"];
				var formMostrar = dni.length == 8 ? "#form_dni" : "#form_ruc";
				var formOcultar = dni.length == 8 ? "#form_ruc" : "#form_dni";

				if (dni.length == 8 || dni.length == 11) {

					var inputsForm = dni.length == 8 ? inputsFormDNI : inputsFormRUC;
					var inputsFormDB = dni.length == 8 ? inputsFormDNIDB : inputsFormRUCDB;

					extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

						if (dt.success == true) {

							$(formOcultar).slideUp('fast', function () {

								$(formMostrar).slideDown('fast');

							});
						}
						else {

							extraer_cliente_callback(dni, inputsForm, function (data) {

								$(formOcultar).slideUp('fast', function () {

									$(formMostrar).slideDown('fast');

								});

							})
						}
					})
				}
				else {
					swal({
						type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
		}).keyup(function (e) {

			$("#form_ruc :input, #form_dni :input").val("");
			var dni = $(this).val().trim();
			var inputsFormDNI = ["#nombres_cliente_text"];
			var inputsFormRUC = ["#razon_social_text", "#direccion_text", "#estado_text", "#condicion_text"];
			var inputsFormDNIDB = ["#nombres_cliente_text", "#direccion_cliente_text", "#telefono_cliente_text", "#correo_cliente_text"];
			var inputsFormRUCDB = ["#razon_social_text", "#direccion_text", "#telefono_cliente_ruc", "#correo_empresa_text"];
			var formMostrar = dni.length == 8 ? "#form_dni" : "#form_ruc";
			var formOcultar = dni.length == 8 ? "#form_ruc" : "#form_dni";

			if (e.keyCode == 13) {

				if (dni.length == 8 || dni.length == 11) {

					var inputsForm = dni.length == 8 ? inputsFormDNI : inputsFormRUC;
					var inputsFormDB = dni.length == 8 ? inputsFormDNIDB : inputsFormRUCDB;

					extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

						if (dt.success == true) {

							$(formOcultar).slideUp('fast', function () {

								$(formMostrar).slideDown('fast');

							});
						}
						else {

							extraer_cliente_callback(dni, inputsForm, function (data) {

								$(formOcultar).slideUp('fast', function () {

									$(formMostrar).slideDown('fast');

								});

							})
						}
					})

				}
				else {
					swal({
						type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				// tab_next('dni_cliente_text'); 	
			}

			$(".ui-autocomplete").hide();

		});
	}


	$('#doc_soporte').on('click', function () {

		ver_usuario(function (datos) {

			$("#list_soporte_tecnico").children(".subMenu_features").toggle();

			$.get('../supportnext2021/documentacion-form.php', function (html) {

				$("#datos").fadeOut('fast', function () {

					$('#datos').fadeIn('fast').html(html);
					paginationDocumentacion(1);

				})
			})
		})

		return false;

	});


	$('#regular_comprobantes').on('click', function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/regular-comprobantes-form.php', function (html) {

				if (checkJSON(html)) {

					if (JSON.parse(html).success == "login") {
						window.location = "../next/index.php";
					}
				}
				else {

					$("#datos").fadeOut('fast', function () {

						$('#datos').fadeIn('fast').html(html);

					})
				}
			});
		})

		return false;

	});


	$('#reportes_soporte').on('click', function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/reportes-soporte.php', function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
				}
				else {

					$("#datos").fadeOut('fast', function () {

						$('#datos').fadeIn('fast').html(respuesta);
						// $( "#datepicker" ).datepicker({changeMonth:true, changeYear:true});

						$("#datepicker_hasta").datepicker({
							maxDate: new Date(),
							closeText: 'Cerrar',
							currentText: 'Hoy',
							showOn: "both",
							showButtonPanel: true,
							buttonText: "<i class='fa fa-calendar'></i>",
							firstDay: 1,
							dateFormat: 'dd-mm-yy',
							changeMonth: true,
							changeYear: true,
							monthNames: ['ENERO', 'FEBRERO', 'MARZO',
								'ABRIL', 'MAYO', 'JUNIO',
								'JULIO', 'AGOSTO', 'SEPTIEMBRE',
								'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
							monthNamesShort: ['ENERO', 'FEBRERO', 'MARZO',
								'ABRIL', 'MAYO', 'JUNIO',
								'JULIO', 'AGOSTO', 'SEPTIEMBRE',
								'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
							dayNamesMin: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab']
						});

						$("#datepicker").datepicker({
							maxDate: new Date(),
							setDate: new Date(),
							showOn: "both",
							closeText: 'Cerrar',
							currentText: 'Hoy',
							buttonText: "<i class='fa fa-calendar'></i>",
							firstDay: 1,
							changeMonth: true,
							changeYear: true,
							showButtonPanel: true,
							dateFormat: 'dd-mm-yy',
							monthNames: ['ENERO', 'FEBRERO', 'MARZO',
								'ABRIL', 'MAYO', 'JUNIO',
								'JULIO', 'AGOSTO', 'SEPTIEMBRE',
								'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
							monthNamesShort: ['ENERO', 'FEBRERO', 'MARZO',
								'ABRIL', 'MAYO', 'JUNIO',
								'JULIO', 'AGOSTO', 'SEPTIEMBRE',
								'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
							dayNamesMin: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],

							onSelect: function (fecha) {
								$("#datepicker_hasta").datepicker("option", "disabled", false);
								$("#datepicker_hasta").datepicker('setDate', new Date());
								$("#datepicker_hasta").datepicker("option", "minDate", fecha);
								$("#datepicker_hasta").datepicker("option", "maxDate", new Date());
							}
						});

						$("#datepicker").datepicker("setDate", new Date());
						$("#datepicker_hasta").datepicker("option", "disabled", false);
						$("#datepicker_hasta").datepicker('setDate', new Date());
						$("#datepicker_hasta").datepicker("option", "minDate", new Date());
						$("#datepicker_hasta").datepicker("option", "maxDate", new Date());

					});
				}
			});
		})

		return false;

	});

	////////////////   FUNCIONES TABS/////////////


	$("#ir_clientes_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/clientes-form.php', function (html) {

				$("#datos").fadeOut('fast', function () {

					$("#datos").fadeIn('fast').html(html);
					paginationCliente(1);

				})
			})

		})

		return false;

	})

	$("#ir_equipos_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/equipos-form.php', function (html) {

				$("#datos").fadeOut('fast', function () {

					$("#datos").fadeIn('fast').html(html);
					paginationEquipo(1);

				})
			})
		})

		return false;

	})

	$("#ir_marcas_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		ver_usuario(function (datos) {

			$.get('../supportnext2021/marcas-form.php', function (html) {

				$("#datos").fadeOut('fast', function () {

					$("#datos").fadeIn('fast').html(html);
					paginationMarca(1);

				})
			})
		})

		return false;
	})

	$("#ir_status_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		$.get('../supportnext2021/estatus-form.php', function (html) {

			$("#datos").fadeOut('fast', function () {

				$("#datos").fadeIn('fast').html(html);
				paginationStatus(1);

			})
		})

		return false;
	})


	$("#ir_usuarios_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		$.get('../supportnext2021/usuarios-form.php', function (html) {

			$("#datos").fadeOut('fast', function () {

				$("#datos").fadeIn('fast').html(html);
				paginationUsuario(1);

			})
		})

		return false;

	})

	$("#ir_tipo_usuarios_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		$.get('../supportnext2021/tipo-usuarios-form.php', function (html) {

			$("#datos").fadeOut('fast', function () {

				$("#datos").fadeIn('fast').html(html);
				paginationTipoUsuario(1);

			})
		})

		return false;

	})

	$("#ir_servicios_form").click(function () {

		$("#list_soporte_tecnico").children(".subMenu_features").toggle();

		$.get('../supportnext2021/servicios-form.php', function (html) {

			$("#datos").fadeOut('fast', function () {

				$("#datos").fadeIn('fast').html(html);
				paginationServicios(1);

			})
		})

		return false;
	})

	////////////////////RADIO BUTTON////////////

	// $(document).on('click','#btn_prueba_check',function(){
	//  		var check = $('input:radio[name=statusEquipoRadioOptions]:checked').val();
	// 	if ( check == undefined || check == "" ){
	// 		console.log("Falta seleccionar");
	// 	}else{console.log(check);}

	// 	var esVisible = $("#form_status_equipo").is(":visible");
	// 	console.log('Estado del div form_status_equipo :  ' + esVisible);

	// })

	/////////////////VALIDAR USUARIO Y CONTRASEÑA ///////////////////////////

	$(document).on('click', '.returnSearch', function () {

		$("#resultados_step").fadeOut(200);
		$('#public_buscar_text').val('');
		$('#public_buscar_text').removeClass('text_activo');

		setTimeout(function () {
			$('#form_buscar').fadeIn(300);
			$('#logo_buscar').fadeIn(300);
		}, 200);

	});


	$(document).on('click', '#public_btn_buscar', function () {

		var buscar = $("#public_buscar_text").val().trim();

		if (buscar == '') {

			$("#resultados_busqueda").hide();
			setTimeout(function () {
				$('#alert_modalBusqueda').fadeOut(500);
			}, 2000);

			$('#alert_modalBusqueda').html('<span class="fa fa-info"></span>Ingrese  N° OTM a buscar !').fadeIn(500);
			$("#public_buscar_text").val('').focus();
		}
		else if (buscar.length >= 8) {
			$("#public_buscar_text").autocomplete('search');
			$("#public_buscar_text").focus();
		}
		else {

			mostrar_resultados_buscar(buscar);
		}

	});

	$("#public_buscar_text").blur(function () {

		if ($(this).val().trim() !== "") {

			$(this).addClass('text_activo');

		}
		else {
			$(this).val('');
			$(this).removeClass('text_activo');
		}
	})

	$("#public_buscar_text").autocomplete({
		source: function (request, response) {
			$.ajax({
				url: '../buscar/buscar-mi-otm.php',
				dataType: 'json',
				data: { q: request.term.trim() },
				success: function (data) {

					try {

						if (data[0].success == true) {
							var titles = $.map(data, function (item) {
								return {
									label: item.otm + ' - ' + item.equipo + ' - ' + item.marca,
									value: item.otm
								};
							});
							// console.log(titles);
							response(titles);
						}
						else if (data[0].success == 2) {
							$(".ui-autocomplete").fadeOut(0).hide();
							console.log("No hay datos");
						}
						else if (data[0].success == 3) {
							$(".ui-autocomplete").fadeOut(0).hide();
						}
						else {
							$(".ui-autocomplete").hide();
							console.log("Error al cargar sugerencias de OTM del cliente buscado");
						}
					}
					catch (e) {
						swal({
							type: 'error', title: e,
							showConfirmButton: false, allowOutsideClick: true
						})
						console.log(e);
					}
				}
			});
		},
		minLength: 1,
		select: function (event, ui) {
			// console.log(ui.item.value)
			mostrar_resultados_buscar(ui.item.value);
		},
		open: function () {
			$(this).removeClass("ui-corner-all").addClass("ui-corner-top");
		},
		close: function () {
			$(this).removeClass("ui-corner-top").addClass("ui-corner-all");
		}

	}).keydown(function (e) {
		if (e.keyCode === 13) {

			if ($(this).val().trim() == "") {
				setTimeout(function () {
					$('#alert_modalBusqueda').fadeOut(500);
				}, 2000);

				$('#alert_modalBusqueda').html('<span class="fa fa-info"></span>Ingrese  N° OTM a buscar !').fadeIn(500);
				$("#public_buscar_text").val('').focus();
			}
			else {
				if ($(this).val().trim().length >= 8) {
					$.get('../buscar/buscar-mi-otm.php', { q: $(this).val().trim() }, function (respuesta) {
						try {
							var json = JSON.parse(respuesta)[0];
							// console.log(json);

							if (json.success == 3) {
								mostrar_resultados_buscar(json.otm);
							}
						} catch (e) {

							console.log(respuesta);
						}
					})
				}
				else {
					mostrar_resultados_buscar($("#public_buscar_text").val().trim());
				}
			}
		}
	});

	function mostrar_resultados_buscar(buscar) {

		var text = buscar.replace(/^0+/, '');
		var buscar = text.trim().toUpperCase();
		// console.log(buscar);

		$.post('../buscar/buscar-mi-otm.php', { buscar }, function (respuesta) {

			// console.log(respuesta);

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos[0].success == true) {
					$("#resultados_busqueda").hide();
				}

				else if (datos[0].success == 1) {

					$("#resultados_busqueda").hide();
					setTimeout(function () {
						$('#alert_modalBusqueda').fadeOut(500);
					}, 2000);

					$('#alert_modalBusqueda').html('<span class="fa fa-times"></span>Error de consulta al buscar OTM !').fadeIn(500);
				}
				else if (datos[0].success == 2) {

					$("#resultados_busqueda").hide();
					setTimeout(function () {
						$('#alert_modalBusqueda').fadeOut(500);
					}, 2000);

					$('#alert_modalBusqueda').html('<span class="fa fa-info"></span>No se encontraron registros de búsqueda !').fadeIn(500);
				}
				else if (datos[0].success == 3) {

					$('#form_buscar').fadeOut(200);
					$('#logo_buscar').fadeOut(200);

					$('#public_buscar_text').val(datos[0].otm);
					$('#otmResult').text(datos[0].otm);
					$('#clienteResult').text(datos[0].nombres + " (" + datos[0].dni + ")");

					// $('#datosResult #equipo').before("fa fa-u");

					$('#equipoResult').text(datos[0].equipo);
					$('#marcaResult').text(datos[0].marca);
					$('#modeloResult').text(datos[0].modelo);
					$('#serieResult').text(datos[0].serie);
					cargar_detalle_busqueda(datos[0].otm);

					setTimeout(function () {
						$('#resultados_step').fadeIn(300);
					}, 200);

				}
				else {
					$("#resultados_busqueda").hide();
					swal({
						type: 'error', title: 'Error no identificado al realizar búsqueda !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}


	function cargar_detalle_busqueda(otm) {

		$.post('../buscar/buscar-mi-otm.php', { otm_busqueda: otm }, function (respuesta) {
			var _fs1 = '';
			var _fs2 = '';
			var _fs3 = '';
			var _fs4 = '';
			var status = '';
			var descripcion = '';
			var proceso = '';
			var procesoFin = '';

			$('#ingreso').removeClass("active");
			$('#proceso').removeClass("active");
			$('#realizado').removeClass("active");
			$('#entregado').removeClass("active");

			if (checkJSON(respuesta)) {
				// console.log(respuesta);
				var datos = JSON.parse(respuesta);

				if (datos.success == true || datos.success == 2) {

					var items = datos.tabla;
					var estadoEquipo = datos.estadoEquipo == "" ? "Desconocido" : datos.estadoEquipo;


					if (items.length > 0) {

						for (i = 0; i < items.length; i++) {
							// console.log(items[i]["estado"]);
							status = items[i]["estado"];
							descripcion = items[i]["descripcion"];

							if (status == "ENTREGADO") {

								_fs4 = crearFielset(status, descripcion, '../img/entregado.png', estadoEquipo);
								$('#ingreso').addClass("active");
								$('#proceso').addClass("active");
								$('#realizado').addClass("active");
								$('#entregado').addClass("active");

								$('#fieldset').fadeIn(600).html(_fs4);

							}
							else if (status == "REALIZADO") {

								_fs4 = crearFielset(status, descripcion, '../img/realizado.png', estadoEquipo);
								$('#ingreso').addClass("active");
								$('#proceso').addClass("active");
								$('#realizado').addClass("active");

								$('#fieldset').fadeIn(600).html(_fs4);
							}
							else {
								$('#realizado').removeClass("active");
								$('#entregado').removeClass("active");
								$('#ingreso').addClass("active");
								$('#proceso').addClass("active");

								var columnas = items.length;
								proceso = '<div class="form-card"><h2 class="fs-title">EN PROCESO</h2><div class="row justify-content-lg-around justify-content-sm-center box_proceso">';
								procesoFin = '</div></div><a class="action-button returnSearch" href="#">Volver</a>';
								if (columnas > 1) {

									_fs3 = _fs3 + `
									<div class="col-lg-5 col-md-5 col-sm-10 text-justify proceso_border"> 
		                                <h5>`+ items[i]["estado"] + `</h5>
		                                <p>`+ items[i]["descripcion"] + `</p>
		                            </div>`;
								}
								else {
									proceso = '';
									procesoFin = '';
									_fs3 = crearFielset(status, descripcion, '', estadoEquipo);
								}
								$('#ingreso').addClass("active");
								$('#proceso').addClass("active");
								$('#fieldset').fadeIn(600).html(proceso + _fs3 + procesoFin);
							}
						}
					}
					else {

						_fs1 = crearFielset('EQUIPO REGISTRADO', 'YA TENEMOS REGISTRADO LA INFORMACIÓN DE SU EQUIPO !', '../img/ingreso.png', estadoEquipo);
						$('#ingreso').addClass("active");
						$('#fieldset').fadeIn(600).html(_fs1);
					}
				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error al cargar detalle de búsqueda !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al cargar detalle de búsqueda !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				// $('#public_buscar_text').val('');
			}
			else {
				console.log(respuesta);
			}
		})
	}

	$(".estado_item").click(function () {

		var estado = $(this)[0].id;
		var _fs1 = '';
		var _fs2 = '';
		var _fs3 = '';
		var _fs4 = '';
		var entregado = '';
		var decEntregado = '';
		var realizado = '';
		var decRealizado = '';
		var proceso = '';
		var procesoFin = '';

		if ($("#" + estado).hasClass("active")) {

			$.post('../buscar/buscar-mi-otm.php', { otm_busqueda: $('#otmResult').text() }, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);
					// console.log(datos);
					if (datos.success == true || datos.success == 2) {

						var items = datos.tabla;
						var estadoEquipo = datos.estadoEquipo == "" ? "Desconocido" : datos.estadoEquipo;

						for (i = 0; i < items.length; i++) {

							status = items[i]["estado"];
							descripcion = items[i]["descripcion"];

							if (items[i]["estado"] == "ENTREGADO") {
								entregado = items[i]["estado"];
								decEntregado = items[i]["descripcion"];
							}
							else if (items[i]["estado"] == "REALIZADO") {
								realizado = items[i]["estado"];
								decRealizado = items[i]["descripcion"];
							}
							else {
								var columnas = items.length;
								proceso = '<div class="form-card"><h2 class="fs-title">EN PROCESO</h2><div class="row justify-content-lg-around justify-content-sm-center box_proceso">';
								procesoFin = '</div></div><a class="action-button returnSearch" href="#">Volver</a>';
								if (columnas > 1) {
									_fs3 = _fs3 + `
											<div class="col-lg-5 col-md-5 col-sm-10 text-justify proceso_border"> 
				                                <h5>`+ items[i]["estado"] + `</h5>
				                                <p>`+ items[i]["descripcion"] + `</p>
				                            </div>`;
								}
								else {
									proceso = '';
									procesoFin = '';
									_fs3 = crearFielset(status, descripcion, '', estadoEquipo);
								}
							}
						}

						if (estado == 'entregado') {
							_fs4 = crearFielset(entregado, decEntregado, '../img/entregado.png', estadoEquipo);
							$('#fieldset').fadeOut(200).fadeIn(400).html(_fs4);
						}
						else if (estado == 'realizado') {
							_fs3 = crearFielset(realizado, decRealizado, '../img/realizado.png', estadoEquipo);
							$('#fieldset').fadeOut(200).fadeIn(400).html(_fs3);
						}
						else if (estado == 'proceso') {
							$('#fieldset').fadeOut(200).fadeIn(400).html(proceso + _fs3 + procesoFin);
						}
						else if (estado == 'ingreso') {
							_fs1 = crearFielset('EQUIPO REGISTRADO', 'YA TENEMOS REGISTRADO LA INFORMACIÓN DE SU EQUIPO !', '../img/ingreso.png', estadoEquipo);
							$('#fieldset').fadeOut(200).fadeIn(400).html(_fs1);
						}
					}
					else if (datos.success == 1) {
						swal({
							type: 'info', title: 'Error al cargar detalle de búsqueda !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				else {
					console.log(respuesta);
				}
			})
		}
	});

	function crearFielset(titulo, descripcion, imagen, stado) {
		// console.log(stado);
		clase = "";

		if (titulo == "ENTREGADO") {
			return `
			<div class="form-card">
                <h2 class="fs-title">`+ titulo + `</h2>
                <div class="row justify-content-center">
                    <div class="col-7 col-lg-2 col-md-6 text-center">
                        <img src="`+ imagen + `" class="fit-image">
                    </div>
                    <div class="row col-12 justify-content-center text-center">
                        <p class="col-8">` + descripcion + `</p>
                    </div>
                </div>
            </div>
            <a class="action-button returnSearch" href="#">Volver</a>
            <a class="action-button-previous" id="public_btn_imprimir" href="#">Imprimir Informe</a>`;
		}
		else if (titulo == "REALIZADO") {

			if (stado == "OPERATIVO") {
				clase = "text-success"
			} else {
				clase = "text-danger"
			}

			return `
			<div class="form-card">
	           	<h2 class="fs-title">`+ titulo + `</h2> 
	           	<div class="row justify-content-center">
	           		<div class="col-7 col-lg-2 col-md-6 text-center">
                        <img src="`+ imagen + `" class="fit-image">
                    </div>
	               	<div class="row col-12 justify-content-center text-center">
	                   	<p class="col-8">`+ descripcion + `</p>
	                   	<div class="row col-8 justify-content-center">
	                   		<h5 class="">ESTADO DEL EQUIPO : </h5>
	                   		<h5 class="`+ clase + `">&nbsp;` + stado + ` <span class="fa fa-exclamation-circle"></span></h5>
	                   	</div>
	               	</div>
	            </div>
	        </div>
	        <a class="action-button returnSearch" href="#">Volver</a>`;
		}
		else {
			return `
			<div class="form-card">
	           	<h2 class="fs-title">`+ titulo + `</h2> 
	           	<div class="row justify-content-center">
	           		<div class="col-7 col-lg-2 col-md-6 text-center">
                        <img src="`+ imagen + `" class="fit-image">
                    </div>
	               	<div class="row col-12 justify-content-center text-center">
	                   	<p class="col-8">`+ descripcion + `</p>
	               	</div>
	            </div>
	        </div>
	        <a class="action-button returnSearch" href="#">Volver</a>`;
		}
	}


	/////////// FUNCIONES CLIENTE /////////////
	function paginationCliente(partida) {

		var buscar = $('#buscar_cliente_text').val().trim().toUpperCase();
		// $('#body_clientes').html('<tr><td class="text-center" colspan="4"><div class="lds-dual-ring"></div></td></tr>');

		$.post('../supportnext2021/paginacion-cliente.php', { partida, buscar }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#paginationCliente').html(datos.lista);
					$('#body_clientes').html(datos.tabla);

				}
				else {

					swal({
						type: 'error', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}

		})
	}

	function update_cliente(datos) {

		var pagina = obtenerPagina('paginationCliente');

		$.post('../supportnext2021/guardar-cliente.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {
					paginationCliente(pagina);
				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar Cliente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					paginationCliente(pagina);
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al actualizar Cliente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}

	var textGlobalCliente = '';

	$(document).on('focus', '.edit_client', function () {

		textGlobalCliente = $(this).text().trim().toUpperCase();

	})

	$(document).on('keypress', '.edit_client', function (e) {

		var columnaIndex = $(this)[0].cellIndex;

		if (columnaIndex == 2) {
			var maxLength = $(this).attr("maxlength");

			if ($(this).text().length >= maxLength) {
				e.preventDefault();
				return false;
			}
			else {

				var key = (e.keyCode ? e.keyCode : e.which);

				if (key == 8) { // backspace.
					return true;
				}
				else if (key == 32 || key == 45) { // backspace. guion
					return true;
				}
				else if (key >= 47 && key <= 57) { // is a number.
					return true;
				}
				else {
					return false;
				}
			}
		}
	})

	$(document).on('blur', '.edit_client', function () {

		var element = $(this)[0].parentElement;
		var dni = $(element).attr('dni-cliente');
		var dts = $(element).find('td');
		var text = $(this).text().trim().toUpperCase();

		const datos = {
			dni_update: dni,
			telefono_update: dts.eq(2).text().trim().toUpperCase(),
			direccion_update: dts.eq(3).text().trim().toUpperCase(),
			correo_update: dts.eq(4).text().trim()
		};

		if (textGlobalCliente !== text) {
			if (text !== "") {
				update_cliente(datos);
			}
			else {
				var pagina = obtenerPagina('paginationCliente');
				paginationCliente(pagina);
			}
		}
	})


	$(document).on('keyup', '#buscar_cliente_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		paginationCliente(1);

		return false;

	});


	$(document).on('click', '#btn_guardar_cliente', function () {

		save_cliente();

	});


	$(document).on('keyup', '#form_dni_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {

			var dni = $("#form_dni_text").val().trim();
			var inputsForm = ["#form_nombres_text", "#form_direccion_text", "#_", "#_"];

			if (dni == "") {

				swal({
					type: 'info', title: 'Ingrese el DNI / RUC del cliente !',
					showConfirmButton: false, allowOutsideClick: true
				})

			}
			else if (dni.length == 8 || dni.length == 11) {

				extraer_cliente_callback(dni, inputsForm, function (data) {

					tab_next('form_dni_text');

				})

			}
			else {
				swal({
					type: 'info', title: 'Longitud de carácteres inválidos !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}

			return false;

		}
		else {

			$("#form_nombres_text").val("");
			$("#form_nombres_text").attr("disabled", false);
			$("#form_direccion_text").val("");

		}
	});

	$(document).on('keypress', '#form_nombres_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {

			tab_next('form_nombres_text');
		}

	});


	$(document).on('keypress', '#form_telefono_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '13') {
			tab_next('form_telefono_text');
		}
	});

	$(document).on('keypress', '#form_direccion_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '13') {
			tab_next('form_direccion_text');
		}
	});


	$(document).on('keyup', '#form_correo_text', function (event) {

		var keycode = (event.keyCode ? event.keyCode : event.which);
		var correo = $(this).val().trim();

		if (keycode == 13) {

			ver_usuario(function (datos) {

				var guardar_cliente = datos.s_cliente == "true" ? true : false;

				if (guardar_cliente == true) {

					if (correo !== "") {

						if (correo.indexOf('@', 0) == -1 || correo.indexOf('.', 0) == -1) {

							swal({
								type: 'info', title: 'El correo electrónico introducido no es correcto !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
						else {

							save_cliente();

						}
					}
					else {

						save_cliente();

					}
				}
			})
		}
	})

	function validateEmail(sEmail) {
		var filter = /^[\w-.+]+@[\a-zA-Z0-9.-]+.[\a-zA-z0-9]{2,4}$/;

		if (filter.test(sEmail)) {
			return true;
		}
		else {
			return false;
		}
	}

	function save_cliente() {

		var dni = $("#form_dni_text").val().trim();
		var nombres = $("#form_nombres_text").val().trim().toUpperCase();
		var telefono = $("#form_telefono_text").val().trim();
		var direccion = $("#form_direccion_text").val().trim().toUpperCase();
		var correo = $("#form_correo_text").val().trim();

		if (dni == "") {
			swal({
				type: 'info', title: 'Ingrese el DNI ó RUC del cliente !', showConfirmButton: false,
				allowOutsideClick: true
			})
		}
		else if (dni.length < 8) {
			swal({
				type: 'info', title: 'Longitud de carácteres inválidos del DNI !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (dni.length > 8 && dni.length < 11) {
			swal({
				type: 'info', title: 'Longitud de carácteres inválidos del Nro. de Documento !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (nombres == "") {
			swal({
				type: 'info', title: 'Ingrese los nombres del cliente !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (telefono !== "" && telefono.length < 9) {
			swal({
				type: 'info', title: 'Número de teléfono / celular inválido',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (direccion == "") {
			swal({
				type: 'info', title: 'Ingrese la dirección del cliente !',
				showConfirmButton: false, allowOutsideClick: true
			});
		}
		else if (direccion.length < 4) {
			swal({
				type: 'info', title: 'La dirección del cliente es inválida !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else {
			const datos = {
				dni: dni,
				nombres: nombres,
				telefono: telefono,
				direccion: direccion,
				correo: correo
			};

			$.post('../supportnext2021/guardar-cliente.php', datos, function (respuesta) {
				// console.log(respuesta);
				try {

					if (JSON.parse(respuesta).success == "login") {
						window.location = "../next/index.php";
					}
					else if (respuesta == 0) {
						$('input[type="text"]').val('');
						$('input[type="email"]').val('');

						swal({
							type: 'success', title: 'Nuevo cliente guardado correctamente !',
							showConfirmButton: false, timer: 700
						})
					}
					else if (respuesta == 1) {
						swal({
							type: 'info', title: 'Error al guardar nuevo Cliente !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (respuesta == 2) {
						swal({
							type: 'info', title: 'Ya existe un registro con el mismo Nro. de Documento !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'error', title: 'Error no identificado al guardar nuevo Cliente !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					// cargar_tabla_clientes();
					paginationCliente(1);
				}
				catch (e) {
					swal({
						type: 'error', title: e, timer: 1000,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(e);
				}
			})
		}
	};


	$(document).on('click', '#btn_buscar_cliente', function () {

		var dni = $("#form_dni_text").val().trim();
		var inputsForm = ["#form_nombres_text", "#form_direccion_text", "#_", "#_"];

		if (dni == "") {

			swal({
				type: 'info', title: 'Ingrese el DNI / RUC del cliente !',
				showConfirmButton: false, allowOutsideClick: true
			})

		}
		else if (dni.length == 8 || dni.length == 11) {

			extraer_cliente_callback(dni, inputsForm, function (data) {

			})

		}
		else {
			swal({
				type: 'info', title: 'Longitud de carácteres inválidos !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
	})


	$(document).on('click', '.btn_eliminar_cliente', function () {

		var element = $(this)[0].parentElement.parentElement;
		var dni = $(element).attr('dni-cliente');

		swal({
			title: "Desea eliminar Cliente con N° Documento [" + dni + "]",
			text: "No podrás deshacer este paso",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {
				if (isConfirm) {

					$.post('../supportnext2021/consulta-clientes.php', { cliente_eliminar: dni }, function (respuesta) {

						if (checkJSON(respuesta)) {
							if (JSON.parse(respuesta).success == "login") {
								window.location = "../next/index.php";
							}
							else if (respuesta == 0) {
								$('input[type="text"]').val('');
								$('input[type="email"]').val('');
								swal({
									type: 'success', title: 'Cliente eliminado correctamente !',
									showConfirmButton: false, timer: 800
								})
							}
							else if (respuesta == 1) {
								swal({
									type: 'info', title: 'Error al eliminar Cliente !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 2) {
								swal({
									type: 'info', title: 'No puedes eliminar este Cliente, hace referencia a un equipo ingresado !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {
								swal({
									type: 'error', title: 'Error no identificado al eliminar Cliente !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							// cargar_tabla_clientes();
							paginationCliente(1);
						}
						else {
							console.log(respuesta);
						}
					})
				}
			});
	});


	$(document).on('click', '#btn_seleccionar_cliente', function (e) {

		var dni = $('#dni_cliente_text').val().trim();
		var inputsFormDNI = ["#nombres_cliente_text"];
		var inputsFormDNIDB = ["#nombres_cliente_text", "#direccion_cliente_text", "#telefono_cliente_text", "#correo_cliente_text"];
		var inputsFormRUC = ["#razon_social_text", "#direccion_text", "#estado_text", "#condicion_text"];
		var inputsFormRUCDB = ["#razon_social_text", "#direccion_text", "#telefono_cliente_ruc", "#correo_empresa_text"];

		if (dni == "") {
			swal({
				type: 'info', title: 'Ingrese el N° Documento del cliente !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (dni.length == 8) {

			extraer_cliente_DB_callback(dni, inputsFormDNIDB, function (dt) {

				if (dt.success !== true) {

					extraer_cliente_callback(dni, inputsFormDNI, function (data) {

						$("#form_ruc").slideUp('fast', function () {

							$("#form_dni").slideDown('fast');

						});
					})
				}
			})
		}
		else if (dni.length == 11) {

			extraer_cliente_DB_callback(dni, inputsFormRUCDB, function (dt) {

				if (dt.success !== true) {

					extraer_cliente_callback(dni, inputsFormRUC, function (data) {

						$("#form_dni").slideUp('fast', function () {

							$("#form_ruc").slideDown('fast');

						});
					})
				}
			})
		}
		else {
			swal({
				type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
				showConfirmButton: false, allowOutsideClick: true
			})

		}

		e.preventDefault();
	})


	function extraer_cliente_DB_callback(documento, input, callback) {

		input.forEach(function (element, index) { $(input[index]).val(""); });

		$.post('../supportnext2021/consulta-clientes.php', { documento }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta)[0];

				if (datos.success == true) {

					$(input[0]).attr('disabled', true);
					$(input[0]).val(datos.nombres); //NOMBRES
					$(input[1]).val(datos.direccion); //DIRECCION
					$(input[2]).val(datos.telefono); //TELEF.
					$(input[3]).val(datos.correo); //CORREO
				}
				// else {

				// 	$(input[0]).attr('disabled', false);

				// }
				callback(datos);

			}
			else {
				var datos = { success: false };
				callback(datos);
			}
		})
	}

	function extraer_cliente_callback(documento, input, callback) {

		input.forEach(function (element, index) { $(input[index]).val(""); });

		if (documento.length == 8) {

			filtrar_dni_callback(documento, function (datos) {

				if (datos.success == true) {

					$(input[0]).attr('disabled', true);
					$(input[0]).val(datos.nombre_cliente);

				}
				// else {
				// 	$(input[0]).attr('disabled', false);
				// }

				callback(datos);

			});
		}
		else {

			filtrar_ruc_callback(documento, function (datos) {

				var successfull = datos.success == false ? false : true;

				if (successfull == true) {

					datos.success = true;
					datos.nombre_cliente = datos.razonSocial;

					$(input[0]).attr('disabled', true);
					$(input[0]).val(datos.razonSocial);
					$(input[1]).val(datos.direccion);
					$(input[2]).val(datos.estado);
					$(input[3]).val(datos.condicion);

					callback(datos);

				}
				else { // 20538935973

					filtrar_ruc_callback_2(documento, function (datos) {

						var successfull2 = datos.error == undefined ? true : false;

						if (successfull2 == true) {

							datos.success = true;
							datos.nombre_cliente = datos.nombre;

							$(input[0]).attr('disabled', true);
							$(input[0]).val(datos.nombre);
							$(input[1]).val(datos.direccion);
							$(input[2]).val(datos.estado);
							$(input[3]).val(datos.condicion);

							callback(datos);

						}
						else {

							// $(input[0]).attr('disabled', false);
							var dts = { success: false };
							callback(dts);

						}
					})

				}

			})

		}
	}


	function filtrar_ruc_callback(dato, callback) {

		var url = 'https://dniruc.apisperu.com/api/v1/ruc/' + dato + '?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbWFpbCI6ImxleW5lcnZlZ2EwNDEzQGdtYWlsLmNvbSJ9.DoE6oH5Dix6-jsmzOFmAIURQ6el3fg2vFN8HlmfQOcM';

		$.get(url, function (respuesta) {

			if (checkJSON(respuesta)) {

				callback(respuesta);

			}
			else {

				var datos = { success: false };
				callback(datos);

			}
		})
	};

	function filtrar_ruc_callback_2(dato, callback) {

		$.post("../supportnext2021/consulta-ruc2.php", { ruc: dato }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				callback(datos);
			}
			else {

				var datos = { success: false };
				callback(datos);

			}
		});
	}


	function filtrar_dni_callback(dni, callback) {

		$.get('https://dniruc.apisperu.com/api/v1/dni/' + dni.trim() + '?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbWFpbCI6ImxleW5lcnZlZ2EwNDEzQGdtYWlsLmNvbSJ9.DoE6oH5Dix6-jsmzOFmAIURQ6el3fg2vFN8HlmfQOcM', function (respuesta) {

			if (checkJSON(respuesta)) {

				var successfull = respuesta.success == false ? false : true;

				if (successfull == true) {

					var nombres = respuesta.nombres;
					var apellido1 = respuesta.apellidoPaterno;
					var apellido2 = respuesta.apellidoMaterno;

					respuesta.nombre_cliente = nombres + " " + apellido1 + " " + apellido2;
					respuesta.success = true;
					callback(respuesta);
				}
				else {

					callback(respuesta);

				}
			}
			else {

				var datos = { success: false };
				callback(datos);

			}
		})
	}



	////////////////FUNCIONES INGRESOS///////////////////

	function cargar_tabla_ingresos(partida, value) {

		var slc = value == undefined ? "" : value;

		$.get('../supportnext2021/ingresos-form.php', function (html) {

			$("#datos").fadeOut('fast', function () {

				$("#datos").fadeIn('fast').html(html);

				$.post('../supportnext2021/consulta-ingresos.php', { partida }, function (respuesta) {

					if (checkJSON(respuesta)) {

						var datos = JSON.parse(respuesta);

						if (datos.success == "login") {

							window.location = "../next/index.php";

						}
						else if (datos.success == true) {

							$("#tabla_ingreso").html(datos.tabla);
							$('#paginationIngresos').html(datos.lista);
							$("#slc_estado").val(slc);
							$("#buscar_otm_text").focus();
						}
						else {

							swal({
								type: 'error', title: 'Respuesta', text: datos.mensaje,
								showConfirmButton: false, allowOutsideClick: true
							})

						}
					}
					else {
						console.log(respuesta);
					}
				})
			});
		})
	};


	$(document).on('click', '#btn-guardar-ingreso', function () {

		guardar_ingreso_equipo();

	});

	$(document).on('keypress', '#direccion_cliente_text', function (e) {

		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {

			if (campo.trim() !== '') {
				tab_next('direccion_cliente_text');
			}
		}

	});

	$(document).on('keypress', '#nombres_cliente_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				tab_next('nombres_cliente_text');
			}
		}
	});

	$(document).on('keypress', '#razon_social_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				tab_next('razon_social_text');
			}
		}
	});

	$(document).on('keypress', '#telefono_cliente_text', function (e) {

		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {

			tab_next('telefono_cliente_text');

		}
	});


	$(document).on('keypress', '#telefono_cliente_ruc', function (e) {

		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {
			if (campo.trim() !== '') {
				tab_next('telefono_cliente_ruc');
			}
		}
	});

	$(document).on('keypress', '#contacto_cliente_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				tab_next('contacto_cliente_text');
			}
		}
	});

	$(document).on('keypress', '#correo_empresa_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				if (campo.indexOf('@', 0) == -1 || campo.indexOf('.', 0) == -1) {
					swal({
						type: 'info', title: 'El correo electrónico introducido no es correcto !',
						showConfirmButton: false, allowOutsideClick: true
					})
					return false;
				}
				else {
					tab_next('correo_empresa_text');
				}
			}
			else {
				tab_next('correo_empresa_text');
			}
		}
	});

	$(document).on('keypress', '#correo_cliente_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				if (campo.indexOf('@', 0) == -1 || campo.indexOf('.', 0) == -1) {
					swal({
						type: 'info', title: 'El correo electrónico introducido no es correcto !',
						showConfirmButton: false, allowOutsideClick: true
					})
					return false;
				}
				else {
					tab_next('correo_cliente_text');
				}
			}
			else {
				tab_next('correo_cliente_text');
			}
		}
	});


	$(document).on('keypress', '#direccion_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				tab_next('direccion_text');
			}
		}
	});


	$(document).on('keypress', '#ingreso_modelo_text', function (e) {
		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {
			if (campo.trim() !== '') {
				tab_next('ingreso_modelo_text');
			}
		}
	});


	$(document).on('keypress', '#ingreso_descripcion_text', function (e) {

		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {

			if (campo.trim() !== '') {

				tab_next('ingreso_descripcion_text');

			}
		}
	});

	$(document).on('keypress', '#ingreso_falla_text', function (e) {

		var campo = $(this).val();
		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13') {

			if (campo.trim() !== '') {

				guardar_ingreso_equipo();

			}
		}
	});

	function guardar_ingreso_equipo() {

		var dni = $('#dni_cliente_text').val().trim();
		var longitud = dni.length;

		var cliente = longitud == 8 ? $('#nombres_cliente_text').val().trim().toUpperCase() : $('#razon_social_text').val().trim().toUpperCase();
		var direccion = longitud == 8 ? $('#direccion_cliente_text').val().trim().toUpperCase() : direccion = $('#direccion_text').val().trim().toUpperCase();
		var telefono = longitud == 8 ? $('#telefono_cliente_text').val().trim() : $('#telefono_cliente_ruc').val().trim();
		var correo = longitud == 8 ? $('#correo_cliente_text').val().trim() : $('#correo_empresa_text').val().trim();
		var contacto = $('#contacto_cliente_text').val().trim().toUpperCase();

		var inputsFormDNI = ["#nombres_cliente_text"];
		var inputsFormRUC = ["#razon_social_text", "#direccion_text", "#estado_text", "#condicion_text"];

		var datos = {
			dni: dni,
			contacto: contacto,
			telefono: telefono,
			correo: correo,
		}


		if (dni == "") {

			datos.cliente = "";
			datos.direccion = "";
			guardar_datos_ingreso(datos);

		}
		else if (longitud == 8 || longitud == 11) {

			if (cliente == "") {

				var inputsForm = longitud == 8 ? inputsFormDNI : inputsFormRUC;
				var formMostrar = longitud == 8 ? "#form_dni" : "#form_ruc";
				var formOcultar = longitud == 8 ? "#form_ruc" : "#form_dni";

				extraer_cliente_callback(dni, inputsForm, function (data) {

					$(formOcultar).slideUp('fast', function () {

						$(formMostrar).slideDown('fast');

					});

					if (data.success == true) {

						$(inputsForm[0]).attr('disabled', true);

						if (data.nombre_cliente == "") {

							swal({
								type: 'info', title: 'Nombres del Cliente no encontrado, intente nuevamente !',
								showConfirmButton: false, allowOutsideClick: true
							})

						}
						else if (data.direccion == "" || data.direccion == undefined || data.direccion == null) {
							swal({
								type: 'info', title: 'Ingrese la dirección del Cliente !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
						else if (telefono == "") {

							swal({
								type: 'info', title: 'Ingrese Número de Teléf.Celular del Cliente !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
						else if (telefono.length < 9) {

							swal({
								type: 'info', title: 'Ingrese Número de Teléf.Celular del Cliente válido !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
						else if (longitud == 11 && contacto == "") {
							swal({
								type: 'info', title: 'Ingrese Nombre del Contacto responsable !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
						else {

							datos.cliente = data.nombre_cliente;
							datos.direccion = data.direccion;
							guardar_datos_ingreso(datos);

						}
					}
					else {

						$(inputsForm[0]).attr('disabled', false);
						swal({
							type: 'info', title: 'Nombres del Cliente no encontrado, intente nuevamente !',
							showConfirmButton: false, allowOutsideClick: true
						})

					}
				})
			}
			else if (direccion == "") {
				swal({
					type: 'info', title: 'Ingrese la dirección del Cliente !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
			else if (telefono == "") {
				swal({
					type: 'info', title: 'Ingrese Número de Teléf.Celular del Cliente !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
			else if (telefono.length < 9) {
				swal({
					type: 'info', title: 'Ingrese Número de Teléf. Celular del Cliente válido !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
			else if (longitud == 11 && contacto == "") {
				swal({
					type: 'info', title: 'Ingrese Nombre del Contacto responsable !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
			else {

				datos.cliente = cliente;
				datos.direccion = direccion;
				guardar_datos_ingreso(datos);

			}
		}
		else {

			swal({
				type: 'info', title: 'DNI / RUC inválido !',
				showConfirmButton: false, allowOutsideClick: true
			})

		}
	}


	function guardar_datos_ingreso(datos) {

		var equipo_validar = $('#equipo_text').val().trim().toUpperCase();
		var marca_validar = $('#marca_equipo_text').val().trim().toUpperCase();
		var usuario_acceso = $("#id_usuario_entregado").val() == undefined ? "DESCONOCIDO" : $("#id_usuario_entregado").val().trim();

		var modelo = $('#ingreso_modelo_text').val().trim().toUpperCase();
		var serie = $('#ingreso_serie_text').val().trim().toUpperCase();
		var descripcion = $('#ingreso_descripcion_text').val().trim().toUpperCase();
		var falla = $('#ingreso_falla_text').val().trim().toUpperCase();

		var checkServicio = $('input:radio[name=radioServioOptions]:checked').val();

		var doc_cliente = datos.dni == "" ? "********" : datos.dni;
		var cliente = doc_cliente == "********" ? "********" : datos.cliente;
		var direccion = doc_cliente == "********" ? "" : datos.direccion;
		var telefono = doc_cliente == "********" ? "" : datos.telefono;
		var correo = doc_cliente == "********" ? "" : datos.correo;
		var contacto = doc_cliente == "********" ? "" : datos.contacto;

		var json = [];

		if (doc_cliente !== "") {

			var itemCliente = {};
			itemCliente.cliente = cliente;
			itemCliente.direccion = direccion;
			itemCliente.telefono = telefono;
			itemCliente.correo = correo;
			json.push(itemCliente);
		}

		const datosIngreso = {
			dni: doc_cliente,
			modelo: modelo,
			serie: serie,
			descripcion: descripcion,
			falla: falla,
			servicio: checkServicio,
			contacto: contacto,
			celular: telefono,
			usuario: usuario_acceso,
			jsonCliente: JSON.stringify(json)
		};

		if (equipo_validar == "") {
			swal({
				type: 'info', title: 'Primero debe ingresar el "TIPO DE EQUIPO" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (marca_validar == "") {
			swal({
				type: 'info', title: 'Primero debe ingresar la "MARCA DEL EQUIPO" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (modelo == "") {
			swal({
				type: 'info', title: 'Primero debe ingresar el "MODELO DEL EQUIPO" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (descripcion == "") {
			swal({
				type: 'info', title: 'Primero debe ingresar la "DESCRIPCION DEL EQUIPO" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (falla == "") {
			swal({
				type: 'info', title: 'Primero debe ingresar la "FALLA / SERVICIO" a realizar !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (checkServicio == undefined) {
			swal({
				type: 'info', title: 'Seleccione el Tipo de servicio "GARANTIA / CONTRATO / FACTURABLE" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (usuario_acceso == "") {
			swal({
				type: 'info', title: 'No se pudo obtener el usuario de acceso !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else {

			extraerIdEquipo(equipo_validar, true, function (equipo) {

				datosIngreso.equipo = equipo

				extraerIdMarca(marca_validar, true, function (marca) {

					datosIngreso.marca = marca
					// console.log(datosIngreso);

					if (contadorIngreso == 0) {

						contadorIngreso++;

						$.post('../supportnext2021/guardar-ingreso.php', datosIngreso, function (respuesta) {

							if (checkJSON(respuesta)) {

								var datos = JSON.parse(respuesta);
								// console.log(datos);

								if (datos.success == "login") {
									window.location = "../next/index.php";
								}
								else if (datos.success == true) {

									$("#form_ingreso :input").val("");

									swal({
										type: 'success', title: 'Nuevo Ingreso guardado correctamente !',
										showConfirmButton: false, timer: 700
									})

									setTimeout(function () {
										cargar_tabla_ingresos(1);
										window.open('../supportnext2021/imprimir-ingreso.php?otm=' + datos.otm);

									}, 750);

								}
								else if (datos.success == 1) {
									swal({
										type: 'info', title: 'Error al guardar nuevo ingreso de equipos !', showConfirmButton: false, allowOutsideClick: true
									})
								}
								else {
									swal({
										type: 'error', title: 'Error no identificado al guardar nuevo ingreso de equipos !', showConfirmButton: false, allowOutsideClick: true
									})
								}
							}
							else {
								swal({
									title: 'Error ', text: respuesta, html: true,
									showConfirmButton: false, allowOutsideClick: true
								})
								console.log(respuesta);
							}
						})
					}

				});
			});
		}
	};

	function extraerIdEquipo(equipo, guardar, callback) {

		$.post('../supportnext2021/consulta-equipo.php', { equipo: equipo, guardar: guardar }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					callback(datos.id_equipo);

				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al consultar nuevo Equipo !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {

				console.log(respuesta);
			}
		})

	};


	function extraerIdMarca(marca, guardar, callback) {

		$.post('../supportnext2021/consulta-marca.php', { marca: marca, guardar: guardar }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					callback(datos.id_marca);

				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error al consultar nueva Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al consultar nueva Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {

				console.log(respuesta);
			}
		})
	}


	$(document).on('change', '#slc_status', function () {
		$('#form_status_equipo').fadeOut(300).hide();

		var estado = $("#slc_status option:selected").text();
		$('#text_confidencial_status').attr('disabled', false);

		if (estado == 'ACCION / SOLUCION' || estado == 'ACCION/SOLUCION') {

			$('#text_descripcion_status').attr('disabled', false);
			solucion = true;

			// if (diagnosticado == true) {			
			$("input:radio").removeAttr("checked");
			if (solucionado == false) {
				$('.estado_equipo').attr('checked', false);
				$('#form_status_equipo').fadeIn(300).show();
			}
			// }
		}
		else if (estado == 'REALIZADO') {
			$('#text_descripcion_status').val('EQUIPO LISTO PARA RECOGER');
			$('#text_descripcion_status').attr('disabled', true);

			solucion = false;

		}
		else if (estado == 'ENTREGADO') {

			$('#text_descripcion_status').attr('disabled', false);
			$('#text_confidencial_status').attr('disabled', true);
			$('#text_confidencial_status').val('ENTREGADO POR EL USUARIO :  ' + $('#id_usuario_entregado').val());
			var doc = $('#text_dni_recibido').val();

			var textEntregado = doc.trim().length == 8 ? 'RECOGIDO POR :  ' + $('#text_cliente_recibido').val() : 'RECOGIDO POR :  ' + $('#text_contacto_recibido').val();
			$('#text_descripcion_status').val(textEntregado);

			$('#text_descripcion_status').attr('disabled', false);

			print_salida = true;
			solucion = false;
		}
		else {

			$('#text_descripcion_status').attr('disabled', false);

			print_salida = false;
			solucion = false;
		}
	})


	$(document).on('keypress', '#text_descripcion_status', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '13') {
			tab_next('text_descripcion_status');
		}
	});


	$(document).on('click', '#btn_guardar_detalle_status', function (e) {

		var id_status_guardar = $('#slc_status').val().trim();
		var desc = $('#text_descripcion_status').val().trim().toUpperCase();
		var info = $('#text_confidencial_status').val().trim().toUpperCase();
		var otm = $('#text_otm_recibido').val().trim();
		var falla = $('#text_falla_recibido').val().trim().toUpperCase();
		var estado = $("#slc_status option:selected").text();
		var costo_servicio = $('#text_costo').val();
		var servicio = $('#hidden_servicio_recibido').val();
		var id_usuario = $('#id_usuario_validado').val();

		costo = costo_servicio.replace(",", "");
		costo = costo_servicio.replace("S/", "");

		if (costo.trim() == "") {
			costo = "0.00";
		}

		// var esVisible = $("#form_status_equipo").is(":visible");
		// var status_equipo = $('input:radio[name=statusEquipoRadioOptions]:checked').val();
		var status_equipo = $("#slc_stado_equipo").val().trim().toUpperCase();

		if (otm.trim() == '') {
			swal({
				type: 'info', title: 'Otm no identificado vuelva a mostrar nuevamente el detalle !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (id_status_guardar == '') {
			swal({
				type: 'info', title: 'Seleccione un Status a registrar !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (desc == '') {
			swal({
				type: 'info', title: 'Primero debe ingresar la descripción del Status correspondiente !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (estado.trim() == 'ACCION / SOLUCION' && status_equipo == "") {
			swal({
				type: 'info', title: 'Seleccione como quedó Estado del Equipo "OPERATIVO / INOPERATIVO" !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else {
			var datos = {
				otm: otm,
				status: id_status_guardar,
				descripcion: desc,
				informacion: info,
				falla: falla,
				id_usuario: id_usuario
			}
			guardar_detalle_ingreso(datos, status_equipo);
		}

		e.preventDefault();

	})

	function guardar_detalle_ingreso(data, statusEquipo) {

		$.post('../supportnext2021/guardar-detalle-status.php', data, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					$('#form_status_equipo').fadeOut(100).hide();
					$('#text_descripcion_status').val('');
					$('#text_confidencial_status').val('');
					$('#slc_status').val('');
					$('#text_descripcion_status').attr('disabled', false);
					$('#btn_guardar_detalle_status').fadeIn(300).show();
					cargar_tabla_detalle_ingreso(data.otm);
					guardar_informe_servicio(data.otm, data.falla, statusEquipo);
					validar_solucion(data.otm);
					swal({
						type: 'success', title: 'Nuevo Status agregado correctamente !',
						showConfirmButton: false, timer: 800
					})
				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error de consulta al agregar nuevo Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {
					swal({
						type: 'info', title: 'No puede realizar el mismo procedimiento una vez más !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 3) {
					swal({
						type: 'info', title: 'El Área de Servicio Técnico debe realizar "DIAGNOSTICO" del Equipo correspondiente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 4) {
					swal({
						type: 'info', title: 'El Área de Servicio Técnico debe realizar "ACCION / SOLUCION" del Equipo correspondiente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 5) {
					swal({
						type: 'info', title: 'Primero debe ingresar el Status "ENTREGADO" del Equipo correspondiente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 7) {

					cargar_tabla_detalle_ingreso(data.otm);
					guardar_informe_servicio(data.otm, data.falla, statusEquipo);
					validar_solucion(data.otm);

					$('#text_descripcion_status').val('');
					$('#text_confidencial_status').val('');
					$('#slc_status').val('');
					$('#slc_status').attr('disabled', true);
					$('#btn_guardar_detalle_status').fadeOut(300).hide();
					$('#btn_guardar_repuesto').fadeOut(0).hide();
					$('#btn_agregar_repuesto').fadeOut(0).hide();
					$('#text_confidencial_status').attr('disabled', true);
					$('#text_descripcion_status').attr('disabled', true);
					$('.edit_repuestos').attr('contenteditable', false);
					$('.cant_partes').attr('disabled', true);
					$('#slc_servicio').attr('disabled', true);
					guardar_ticket_automatico();

					swal({
						type: 'success', title: 'Nuevo Status agregado correctamente !',
						showConfirmButton: false, timer: 1200
					})
					if (print_salida == true) {
						print_salida = false;
						setTimeout(function () {
							window.open('../supportnext2021/imprimir-salida.php?otm=' + data.otm);
						}, 1220);
					}
					// console.log('Equipo entregado correctamente !');
				}
				else if (datos.success == 8) {
					swal({
						type: 'info', title: 'El area de Servicio Tecnico debe ingresar Status "REALIZADO" del Equipo correspondiente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 9) {
					swal({
						type: 'info', title: 'Equipo está en espera de recoger, no puede agregar nuevo Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al guardar detalle de ingreso !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	};

	function guardar_informe_servicio(otm, falla, estadoEquipo) {

		var stausEquipoSave = estadoEquipo == undefined ? '' : estadoEquipo;

		const datos = {
			otm: otm,
			falla: falla.trim().toUpperCase(),
			estado_equipo: stausEquipoSave
		};
		// console.log(datos);
		$.post('../supportnext2021/guardar-informe-salida.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#form_status_equipo').fadeOut(300).hide();

				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error al guardar nuevo Informe de Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log('Error al guardar nuevo Informe de Servicio !');
				}
				else if (datos.success == 2) {
					swal({
						type: 'info', title: 'No hay status para generar el Informe de Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					console.log('Respuesta no identificado al guardar nuevo Informe de Servicio !')
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}


	$(document).on('click', '#btn_print_salida', function () {

		var otm = $('#text_otm_recibido').val();

		$.post('../supportnext2021/consulta-solucion.php', { otm_salida: otm }, function (respuesta) {
			console.log(respuesta);
			try {

				if (respuesta == 0) {

					window.open('../supportnext2021/imprimir-salida.php?otm=' + otm);
				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al consultar Constancia de Entrega del equipo !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					swal({
						type: 'info', title: 'Constancia de Entrega no está disponible por el momento !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 3) {
					swal({
						type: 'info', title: 'Primero debe ingresar el Status "REALIZADO" del Equipo correspondiente !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					console.log('Error no identificado al consultar constancia de entrega !')
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e, timer: 1000,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	});



	$(document).on('click', '#btn_consulta_ruc', function () {
		consultar();
	})

	function consultar() {

		var documento = '';
		var nro_documento = $("#dni_cliente_text").val();
		var usuario = '10447915125';
		var password = '985511933';
		if (nro_documento.trim().length == 8) {
			documento = 'DNI';
		}
		else if (nro_documento.trim().length == 11) {
			documento = 'RUC';
		}
		$.ajax({
			type: 'GET',
			dataType: "json",
			url: 'https://www.facturacionelectronica.us/facturacion/controller/ws_consulta_rucdni_v2.php',
			data: { documento: documento, usuario: usuario, password: password, nro_documento: nro_documento }
		})
			.done(function (data) {
				console.log(data.result);
				// $("#nruc").val(data.result.RUC);
				// $("#rsocial").val(data.result.RazonSocial);
				// $("#telf").val(data.result.Telefono);
				// $("#condicion").val(data.result.Condicion);
				// $("#social").val(data.result.NombreComercial);
				// $("#Tipo").val(data.result.Tipo);
				// $("#Inscripcion").val(data.result.Inscripcion);
				// $("#Estado").val(data.result.Estado);
				// $("#Direccion").val(data.result.Direccion);
				// $("#ActividadExterior").val(data.result.ActividadExterior);
				// $("#Oficio").val(data.result.Oficio);
			})
			.fail(function (data) {
				console.log(data);
			});
	}


	// function validar_salida(otm) {

	// 	$.post('../supportnext2021/consulta-ingresos.php', { otm }, function (respuesta) {

	// 		if (checkJSON(respuesta)) {

	// 			var datos = JSON.parse(respuesta);

	// 			if (datos.success == "login") {
	// 				window.location = "../next/index.php";
	// 			}
	// 			else if (datos.success == true) {
	// 				// $('#btn_guardar_detalle_status').prop('disabled', false);
	// 				$('#btn_guardar_detalle_status').fadeIn(300).show();
	// 				$('#slc_status').prop('disabled', false);
	// 				$('#text_descripcion_status').prop('disabled', false);
	// 				$('#text_confidencial_status').prop('disabled', false);
	// 				$('#btn_guardar_repuesto').fadeIn(0).show();
	// 				$('#btn_agregar_repuesto').fadeIn(0).show();

	// 				// $('.edit_repuestos').attr('contenteditable',true);
	// 				// $('.cant_partes').attr('disabled',false);
	// 				$('#slc_servicio').attr('disabled', false);
	// 				// console.log(datos.status);						
	// 			}
	// 			else if (datos.success == 1) {
	// 				swal({
	// 					type: 'info', title: 'Error al realizar salida del Equipo !',
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})
	// 			}
	// 			else if (datos.success == 2) {
	// 				console.log("No se encontraron registros al realizar salida del Equipo");
	// 			}
	// 			else if (datos.success == 3) {
	// 				if (datos.status == "ENTREGADO") {
	// 					$('#btn_guardar_detalle_status').fadeOut(300).hide();
	// 					$('#slc_status').prop('disabled', true);
	// 					$('#text_descripcion_status').prop('disabled', true);
	// 					$('#text_confidencial_status').prop('disabled', true);
	// 					$('#btn_guardar_repuesto').fadeOut(0).hide();
	// 					$('#btn_agregar_repuesto').fadeOut(0).hide();

	// 					// $('.edit_repuestos').attr('contenteditable',false);
	// 					// $('.cant_partes').attr('disabled',true);
	// 					$('#slc_servicio').attr('disabled', true);
	// 				}
	// 				else {
	// 					$('#btn_guardar_detalle_status').fadeIn(300).show();
	// 					$('#slc_status').prop('disabled', false);
	// 					$('#text_descripcion_status').prop('disabled', false);
	// 					$('#text_confidencial_status').prop('disabled', false);
	// 					$('#btn_guardar_repuesto').fadeIn(0).show();
	// 					$('#btn_agregar_repuesto').fadeIn(0).show();

	// 					// $('.edit_repuestos').attr('contenteditable',true);
	// 					// $('.cant_partes').attr('disabled',false);
	// 					$('#slc_servicio').attr('disabled', false);
	// 				}
	// 			}
	// 			else {
	// 				swal({
	// 					type: 'error', title: 'Error no identificado al realizar salida del Equipo !',
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})
	// 			}
	// 		}
	// 		else {
	// 			console.log(respuesta);
	// 		}
	// 	})
	// }


	// function cargar_slc_status() {

	// 	var cadena = "";
	// 	$.get('../supportnext2021/consulta-estatus.php', function (respuesta) {

	// 		try {

	// 			var datos = JSON.parse(respuesta);
	// 			cadena += `<option class="h6" value="" selected>SELECCIONAR...</option>`;

	// 			if (datos[0].success == true) {
	// 				for (i = 0; i < datos.length; i++) {
	// 					cadena += `<option class="slc_item h6" value="${datos[i]["id_status"]}">${datos[i]["status"]}</option>`;
	// 				}
	// 				$('#slc_status').html(cadena);
	// 			}
	// 			else if (datos[0].success == 2) {
	// 				cadena = `<option class="slc_item h6" value="" selected>No hay datos ...</option>`;
	// 				$('#slc_status').html(cadena);
	// 				console.log('No se encontraron registros al cargar lista de Status !');

	// 			}
	// 			else {
	// 				swal({
	// 					type: 'error', title: 'Error no identificado al cargar listado de Status !',
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})
	// 			}
	// 		}
	// 		catch (e) {
	// 			swal({
	// 				title: "Error", text: respuesta, showConfirmButton: false,
	// 				allowOutsideClick: true, html: true
	// 			})
	// 			console.log(e);
	// 		}
	// 	})
	// }


	// function cargar_tabla_detalle_ingreso(otm) {

	// 	$.post('../supportnext2021/consulta-detalle-ingreso.php', { otm }, function (respuesta) {

	// 		if (checkJSON(respuesta)) {

	// 			var datos = JSON.parse(respuesta);
	// 			var estadoEquipo = datos.estadoEquipo == null ||
	// 				datos.estadoEquipo == undefined ? "" : datos.estadoEquipo;

	// 			if (datos.success == true || datos.success == 2) {

	// 				$('#body_detalle_ingreso').html(datos.tabla);
	// 				$("#slc_stado_equipo").val(estadoEquipo);

	// 			}
	// 			else if (datos.success == false) {

	// 				swal({
	// 					type: 'error', title: 'Respuesta', text: datos.mensaje,
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})

	// 			}
	// 			else {
	// 				swal({
	// 					type: 'error', title: 'Error no identificado al cargar registros !',
	// 					showConfirmButton: false, lowOutsideClick: true
	// 				})
	// 			}
	// 		}
	// 		else {
	// 			console.log(respuesta);
	// 		}
	// 	})
	// };

	function update_detalleIngreso(datos, otm) {

		$.post('../supportnext2021/update-detalle-ingreso.php', datos, function (respuesta) {

			try {
				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {
					cargar_tabla_detalle_ingreso(otm);
				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar detalle del Ingreso !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					swal({
						type: 'info', title: 'No se encontró el Status para actualizar los datos !',
						showConfirmButton: false, allowOutsideClick: true
					})
					cargar_tabla_detalle_ingreso(otm);
				}
				else {
					swal({
						type: 'error', title: 'Error desconocido al actualizar detalle del Ingreso !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e, showConfirmButton: false,
					allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}


	var textGlobalDetalle = '';

	$(document).on('focus', '.edit_dt_ingreso', function () {

		textGlobalDetalle = $(this).text().trim().toUpperCase();

	})

	$(document).on('blur', '.edit_dt_ingreso', function () {

		var otm = $('#text_otm_recibido').val();
		var element = $(this)[0].parentElement;
		var dts = $(element).find('td');
		var text = $(this).text().trim().toUpperCase();
		var id_dt = $(element).attr('id-detalle-status');

		const datos = {
			id_dt: id_dt,
			descripcion: dts.eq(2).text().trim().toUpperCase(),
			observacion: dts.eq(3).text().trim().toUpperCase()
		};

		if (textGlobalDetalle !== text) {
			if (dts.eq(2).text().trim() !== "") {
				update_detalleIngreso(datos, otm);
			}
			else {
				cargar_tabla_detalle_ingreso(otm);
			}
		}
	})


	$(document).on('click', '.btn_eliminar_ingreso', function () {

		var element = $(this)[0].parentElement.parentElement;
		var otm = $(element).attr('otm');

		swal({
			title: "Desea anular el Ingreso [" + otm + "] Seleccionado",
			text: "No podrás  deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {
				if (isConfirm) {

					$.post('../supportnext2021/guardar-ingreso.php', { otm_eliminar: otm }, function (respuesta) {

						if (checkJSON(respuesta)) {

							var datos = JSON.parse(respuesta);

							if (datos.success == "login") {
								window.location = "../next/index.php";
							}
						}
						else {

							if (respuesta == 0) {
								swal({
									type: 'success', title: 'Ingreso eliminado correctamente !',
									showConfirmButton: false, timer: 1200
								})

								var pagina = obtenerPagina('paginationIngresos');
								cargar_tabla_ingresos(pagina);
								validar_solucion(otm);
							}
							else if (respuesta == 1) {
								swal({
									type: 'info', title: 'Error al ejecutar consulta de eliminar ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 2) {
								swal({
									type: 'info', title: 'No se encontró el rergistro al eliminar ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {

								console.log(respuesta);

								swal({
									type: 'info', title: 'Error no identificado al eliminar ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}

						}
					})
				}
			});
	})


	////////////FUNCIONES DETALLE INGRESO ///////////////
	// function cargar_detalle_ingreso(datos) {

	// 	$.get("../supportnext2021/detalle-ingreso.php", function (html) {

	// 		$("#datos").fadeOut('fast', function () {

	// 			$("#datos").fadeIn('fast').html(html);

	// 			$('#label_otm_recibido').text(datos.otm);
	// 			$('#text_otm_recibido').val(datos.otm);
	// 			$('#text_cliente_recibido').val(datos.nombres);
	// 			$('#text_dni_recibido').val(datos.dni);
	// 			$('#text_telefono_recibido').val(datos.telefono);
	// 			$('#text_fecha_recibido').val(datos.fecha);
	// 			$('#text_direccion_recibido').val(datos.direccion);
	// 			$('#text_correo_recibido').val(datos.correo);
	// 			$('#text_equipo_recibido').val(datos.equipo);
	// 			$('#text_marca_recibido').val(datos.marca);
	// 			$('#text_modelo_recibido').val(datos.modelo);
	// 			$('#text_serie_recibido').val(datos.serie);
	// 			$('#text_descripcion_recibido').val(datos.descripcion);
	// 			$('#text_falla_recibido').val(datos.falla);
	// 			$('#text_servicio_recibido').text(datos.servicio);
	// 			$('#hidden_servicio_recibido').val(datos.servicio);
	// 			$('#text_contacto_recibido').val(datos.contacto);
	// 			$('#icono_detalle_ingreso').addClass(datos.icono)

	// 			$('#nombre_cliente_imprimir').val(datos.nombres);
	// 			$('#doc_cliente_imprimir').val(datos.dni);
	// 			$('#text_usuario_recibido').text(datos.usuario);
	// 			$('#hidden_usuario_recibido').val(datos.usuario);
	// 			$('#text_costo').val(currency(datos.costo));

	// 			cargar_tabla_repuestos(datos.otm);
	// 			validar_salida(datos.otm);
	// 			cargar_tabla_detalle_ingreso(datos.otm);
	// 			validar_solucion(datos.otm);
	// 			cargar_slc_status();

	// 			ver_usuario(function (datos) {

	// 				var u_ingreso = datos.u_ingreso == "true" ? true : false;

	// 				if (u_ingreso == true) {

	// 					$('#form_ingreso_recibido input, textarea').each(function () {

	// 						if ($(this).hasClass('editar_ingreso')) {

	// 							$(this).attr('disabled', false);
	// 							autocompleteMarca();
	// 							autocompleteEquipo();
	// 						}

	// 					});
	// 				}

	// 			})

	// 		})
	// 	})
	// };


	$(document).on('keyup', '#doc_cliente_imprimir', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		var dni = $(this).val().trim();

		$("#nombre_cliente_imprimir, #direccion_cliente_imprimir, #estado_cliente_imprimir, #condicion_cliente_imprimir").val("");
		var inputsFormDB = ["#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#_", "#_"];
		var inputsForm = ["#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#estado_cliente_imprimir", "#condicion_cliente_imprimir"];

		if (keycode == 13) {

			if (dni == "" || dni == "********" || dni == "00000000" || dni == "00000000000") {

				$("#nombre_cliente_imprimir, #direccion_cliente_imprimir, #estado_cliente_imprimir, #condicion_cliente_imprimir").val("");

			}
			else if (dni.length == 8 || dni.length == 11) {

				extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

					if (dt.success !== true) {

						extraer_cliente_callback(dni, inputsForm, function (data) {

						})
					}
				})
			}
			else {
				swal({
					type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
					showConfirmButton: false, allowOutsideClick: true, timer: 1000
				})
			}
		}
	})

	$(document).on("keypress", "#detalle_dni_ruc", function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		var dni = $(this).val().trim();
		var inputsFormDB = ["#detalle_cliente", "#detalle_direccion", "#_", "#_"];
		var inputsForm = ["#detalle_cliente", "#detalle_direccion", "#_", "#_"];
		$("#detalle_cliente, #detalle_direccion, #_, #_").val("");

		if (keycode == 13) {

			if (dni.length == 8 || dni.length == 11) {

				if (dni.length > 8) {

					$('#deslizar_contacto_nota').slideDown('slow');

				}
				else {

					$('#deslizar_contacto_nota').slideUp('slow');

				}

				extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

					if (dt.success !== true) {

						extraer_cliente_callback(dni, inputsForm, function (data) {

						})
					}
				})
			}
			else {

				toastr.info("Longitud de carácteres inválidos del N° Documento !", "DNI / RUC INVÁLIDO !");
				$("#detalle_dni_ruc").focus();

			}

			e.preventDefault();
		}
	})

	$(document).on("click", "#btn_buscar_cliente_nota", function (e) {

		var dni = $("#detalle_dni_ruc").val().trim();
		var inputsFormDB = ["#detalle_cliente", "#detalle_direccion", "#_", "#_"];
		var inputsForm = ["#detalle_cliente", "#detalle_direccion", "#_", "#_"];
		$("#detalle_cliente, #detalle_direccion, #_, #_").val("");

		if (dni.length == 8 || dni.length == 11) {

			if (dni.length > 8) {

				$('#deslizar_contacto_nota').slideDown('slow');

			}
			else {

				$('#deslizar_contacto_nota').slideUp('slow');

			}

			extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

				if (dt.success !== true) {

					extraer_cliente_callback(dni, inputsForm, function (data) {

					})
				}
			})
		}
		else {
			swal({
				type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
				showConfirmButton: false, allowOutsideClick: true, timer: 1000
			})
		}

		e.preventDefault();

	})


	$(document).on("click", "#btn_buscar_cliente_cuestionario", function (e) {

		var dni = $("#dni_ruc_cliente_cu").val().trim();
		var inputsFormDB = ["#razon_social_cliente_cu", "#direccion_cuestionario", "#telefono_cliente_cu", "#_"];
		var inputsForm = ["#razon_social_cliente_cu", "#direccion_cuestionario", "#_", "#_"];
		$("#razon_social_cliente_cu, #direccion_cuestionario, #_, #_").val("");

		if (dni.length == 8 || dni.length == 11) {

			if (dni.length > 8) {

				$('#deslizar_contacto_nota').slideDown('slow');

			}
			else {

				$('#deslizar_contacto_nota').slideUp('slow');

			}

			extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

				if (dt.success !== true) {

					extraer_cliente_callback(dni, inputsForm, function (data) {

					})
				}
			})
		}
		else {

			toastr.info("Longitud de carácteres inválidos del N° Documento !", "DNI / RUC INVÁLIDO !");
			$("#dni_ruc_cliente_cu").focus();

		}

		e.preventDefault();

	})


	$(document).on('keypress', '#dni_ruc_cliente_cu', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		var dni = $(this).val().trim();
		var inputsFormDB = ["#razon_social_cliente_cu", "#direccion_cuestionario", "#telefono_cliente_cu", "#_"];
		var inputsForm = ["#razon_social_cliente_cu", "#direccion_cuestionario", "#_", "#_"];
		$("#razon_social_cliente_cu, #direccion_cuestionario, #_, #_").val("");


		if (keycode == 13) {

			if (dni.length == 8 || dni.length == 11) {

				if (dni.length > 8) {

					$('#deslizar_contacto_nota').slideDown('slow');

				}
				else {

					$('#deslizar_contacto_nota').slideUp('slow');

				}

				extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

					if (dt.success !== true) {

						extraer_cliente_callback(dni, inputsForm, function (data) {

						})
					}
				})
			}
			else {

				toastr.info("Longitud de carácteres inválidos del N° Documento !", "DNI / RUC INVÁLIDO !");
				$("#dni_ruc_cliente_cu").focus();

			}

			e.preventDefault();
		}

	})



	textGlobalIngreso = '';
	clienteGlobalIngreso = '';

	$(document).on('focus', '.editar_ingreso', function () {

		var textFocus = $(this).val().trim().toUpperCase();
		textGlobalIngreso = textFocus;
		clienteGlobalIngreso = $("#text_cliente_recibido").val().trim().toUpperCase();

	})

	$(document).on('keyup', '#text_dni_recibido', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);
		var dni = $(this).val().trim();

		if (keycode == 13) {

			var inputsForm = ["#text_cliente_recibido", "#text_direccion_recibido", "#_", "#_"];
			var inputsFormDB = ["#text_cliente_recibido", "#text_direccion_recibido", "#text_telefono_recibido", "#text_correo_recibido"];

			if (dni == "" || dni == "********" || dni == "00000000" || dni == "00000000000") {

				$("#text_cliente_recibido, #text_direccion_recibido").val("");

			}
			else if (dni.length == 8 || dni.length == 11) {

				extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

					if (dt.success == true) {

						if ($("#text_cliente_recibido").val().trim() !== "") {

							var datos = {
								otmUpdate: $('#text_otm_recibido').val(),
								dato: $("#text_dni_recibido").val().trim(),
								campo: 'DNI_RUC',
								idInput: "",
								datoOpcional: $("#text_cliente_recibido").val().trim().toUpperCase(),
								direccion: $("#text_direccion_recibido").val().trim().toUpperCase(),
								telefono: $("#text_telefono_recibido").val().trim()
							};

							// console.log(datos);	
							updateIngreso(datos);

						}
					}
					else {

						extraer_cliente_callback(dni, inputsForm, function (data) {

							if (data.success == true) {

								if ($("#text_cliente_recibido").val().trim() !== "") {

									var datos = {
										otmUpdate: $('#text_otm_recibido').val(),
										dato: $("#text_dni_recibido").val().trim(),
										campo: 'DNI_RUC',
										idInput: "",
										datoOpcional: $("#text_cliente_recibido").val().trim().toUpperCase(),
										direccion: $("#text_direccion_recibido").val().trim().toUpperCase(),
										telefono: $("#text_telefono_recibido").val().trim()
									};

									// console.log(datos);	
									updateIngreso(datos);

								}
							}

						})
					}
				})
			}
			else {
				swal({
					type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
		}
		else if (keycode == 8) {
			$("#text_cliente_recibido").val("");
		}
	})


	$(document).on('blur', '.editar_ingreso', function () {

		var textBlur = $(this).val().trim().toUpperCase();
		var id = $(this).attr('id');
		var campo = "";

		if (id == 'text_telefono_recibido') {
			campo = 'CELULAR';
			if (textBlur.length < 9) {
				swal({
					type: 'info', title: 'Longitud de carácters de teléfono incorrecto !',
					showConfirmButton: false, allowOutsideClick: true
				})
			}
		}
		else if (id == 'text_dni_recibido') {

			if ($("#text_cliente_recibido").val().trim() == "") {

				$(this).val(textGlobalIngreso);
				$("#text_cliente_recibido").val(clienteGlobalIngreso);

			}
			else {
				if ($(this).val().trim().length == 8 || $(this).val().trim().length == 11) {

				}
				else {
					$(this).val(textGlobalIngreso);
				}
			}
		}
		else if (id == 'text_contacto_recibido') {
			campo = 'CONTACTO';
		}
		else if (id == 'text_equipo_recibido') {

			extraerIdEquipo(textBlur, false, function (data) {

				var datos = {
					otmUpdate: $('#text_otm_recibido').val(),
					dato: data,
					campo: 'ID_EQUIPO',
					idInput: id,
					datoOpcional: textBlur
				};

				// console.log(datos);
				updateIngreso(datos);

			});
		}
		else if (id == 'text_marca_recibido') {

			extraerIdMarca(textBlur, false, function (data) {

				var datos = {
					otmUpdate: $('#text_otm_recibido').val(),
					dato: data,
					campo: 'ID_MARCA',
					idInput: id,
					datoOpcional: textBlur
				};

				// console.log(datos);
				updateIngreso(datos);

			});

		}
		else if (id == 'text_modelo_recibido') {
			campo = 'MODELO';
		}
		else if (id == 'text_serie_recibido') {
			campo = 'SERIE';
		}
		else if (id == 'text_descripcion_recibido') {
			campo = 'DESCRIPCION';
		}
		else if (id == 'text_falla_recibido') {
			campo = 'FALLA';
		}

		if (campo !== "") {

			var datos = {
				otmUpdate: $('#text_otm_recibido').val(),
				dato: textBlur,
				campo: campo,
				idInput: id,
				datoOpcional: textBlur,
				dni_ruc: $('#text_dni_recibido').val().trim()
			};
			// console.log(datos);
			updateIngreso(datos);

		}

	})


	function updateIngreso(datos) {

		$.post('../supportnext2021/guardar-ingreso.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var data = JSON.parse(respuesta);
				// console.log(data);

				if (data.success == "login") {

					window.location = "../next/index.php";

				}
				else if (data.success == true || data.success == 2) {

					$('#' + datos.idInput).val(data.respuesta);

				}
				else {
					console.log(data.respuesta);
				}

			}
			else {

				console.log(respuesta);
			}
		})
	}



	


	// const currency = function (number) {
	// 	return new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN', minimumFractionDigits: 2 }).format(number);
	// };

	// const decimal = function (number, decimales) {
	// 	return new Intl.NumberFormat('es-PE', { style: 'decimal', minimumFractionDigits: decimales }).format(number);
	// };

	// const formatter = new Intl.NumberFormat('es-PE', {
	// 	style: 'decimal',
	// 	minimumFractionDigits: 4,
	// 	maximumFractionDigits: 4
	// });


	$(document).on('click', '.btn_eliminar_detalle_ingreso', function () {

		var element = $(this)[0].parentElement.parentElement;
		var id = $(element).attr('id-detalle-status');
		var otm = $('#text_otm_recibido').val();
		// console.log(id);
		validar_eliminacion_detalle_status(id, otm);
	});


	function validar_eliminacion_detalle_status(id, otm) {
		// console.log(id + " : " + otm);
		swal({
			title: "¿Seguro que deseas Eliminar?",
			text: "No podrás deshacer este paso",
			type: "warning",
			showCancelButton: true,
			cancelButtonText: "Cancelar",
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		},
			function (isConfirm) {
				if (isConfirm) {

					$.post("../supportnext2021/eliminar-detalle-status.php", { id: id, otm: otm }, function (respuesta) {

						console.log(respuesta);

						try {

							var datos = JSON.parse(respuesta);
							console.log(datos[0]);

							if (datos.success == "login") {
								window.location = "../next/index.php";
							}
							else if (datos[0].success == true) {
								$('#slc_status').val('');
								$('#text_desripcion_status').val('');
								$('#text_confidencial_status').val('');
								$('#form_status_equipo').fadeOut(300).hide();
								print_salida = false;
								solucion = false;
								// estado_equipo = "";
								cargar_tabla_detalle_ingreso(otm);
								validar_salida(otm);
								cargar_tabla_repuestos(otm);
								validar_solucion(otm);
								swal({
									type: 'success', title: 'Status eliminado correctamente del Ingreso !',
									showConfirmButton: false, timer: 700
								})
							}
							else if (datos[0].success == false) {
								swal({
									type: 'info', title: 'No puedes borrar el status, elimina en orden correcto !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (datos[0].success == 1) {
								swal({
									type: 'info', title: 'Error de consulta al eliminar status del Ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (datos[0].success == 2) {
								swal({
									type: 'info', title: 'No se encontró el registro al eliminar status del Ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {
								swal({
									type: 'error', title: 'Error no identificado al eliminar status del Ingreso !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
						}
						catch (e) {
							swal({
								type: 'error', title: e,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(e);
						}
					})
				}
			});
	}


	$(document).on('click', '.btn-detalle-ingreso', function () {

		var element = $(this)[0].parentElement.parentElement;
		var otm = $(element).attr("otm");

		// $.redirectPost(
		// 	"../supportnext2021/detalle-ingreso-ot.php", {
		// 	'otm': otm,
		// },
		// 	'_blank');


		// $.post('../supportnext2021/retornar-mi-equipo.php', { otm }, function (respuesta) {
		// 	if (checkJSON(respuesta)) {

		// 		var datos = JSON.parse(respuesta);

		// 		if (datos.success == "login") {
		// 			window.location = "../next/index.php";
		// 		}
		// 		else if (datos.success == true) {

		// 			cargar_detalle_ingreso(datos);

		// 		}
		// 		else if (datos.success == 1) {
		// 			swal({
		// 				type: 'info', title: 'Error al cargar detalles de ingreso !',
		// 				showConfirmButton: false, allowOutsideClick: true
		// 			})
		// 		}
		// 		else if (datos.success == 2) {
		// 			swal({
		// 				type: 'info', title: 'No se encontraron al cargar detalles de ingreso !',
		// 				showConfirmButton: false, allowOutsideClick: true
		// 			})
		// 		}
		// 		else {
		// 			swal({
		// 				type: 'error', title: 'Error no identificado al cargar detalles de ingreso !',
		// 				showConfirmButton: false, allowOutsideClick: true
		// 			})
		// 		}
		// 	}
		// 	else {

		// 		console.log(respuesta);
		// 	}
		// })
	});

	/////////// FUNCIONES DE EQUIPO /////////////////

	$(document).on('click', '#btn_guardar_equipo', function () {

		save_equipo();

	});

	$(document).on('keypress', '#form_equipo_text', function (event) {

		var keycode = (event.keyCode ? event.keyCode : event.which);

		if (keycode == 13) {

			ver_usuario(function (datos) {

				var guardar_equipo = datos.s_equipo == "true" ? true : false;

				if (guardar_equipo == true) {

					save_equipo();

				}

			})
		}
	});

	function save_equipo() {

		var equipo = $('#form_equipo_text').val().trim().toUpperCase();
		var icono = $('#form_icono_equipo').val().trim().toUpperCase();

		if (equipo.trim() !== '') {

			$.post('../supportnext2021/guardar-equipo.php', { equipo, icono }, function (respuesta) {

				try {
					if (JSON.parse(respuesta).success == "login") {
						window.location = "../next/index.php";
					}
					else if (respuesta == 0) {
						$("#form_equipo").trigger('reset');
						swal({
							type: 'success', title: 'Nuevo equipo guardado correctamente !',
							showConfirmButton: false, timer: 700
						})
					}
					else if (respuesta == 1) {
						swal({
							type: 'info', title: 'Error al guardar nuevo equipo !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (respuesta == 2) {
						swal({
							type: 'info', title: 'Ya existe un equipo con el mismo nombre !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'error', title: 'Error no identificado al guardar nuevo equipo !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					// cargar_tabla_equipos();
					paginationEquipo(1);
				}
				catch (e) {
					swal({
						type: 'error', title: "Error", text: respuesta,
						allowOutsideClick: true, html: true, showConfirmButton: false,
					})
					console.log(respuesta);
				}
			})
		}
		else {
			swal({
				type: 'info', title: 'Ingrese el nombre del equipo a guardar!',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
	}


	function paginationEquipo(partida) {

		$.post('../supportnext2021/paginacion-equipo.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#paginationEquipo').html(datos.lista);
					$('#body_equipos').html(datos.tabla);

				}
				else {

					swal({
						type: 'info', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}

		})
		return false;
	};


	function update_equipo(datos) {

		var pagina = obtenerPagina('paginationEquipo');

		$.post('../supportnext2021/guardar-equipo.php', datos, function (respuesta) {

			try {
				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {

					paginationEquipo(pagina);

				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar Equipo !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					paginationEquipo(pagina);
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al actualizar Equipo !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					title: "Error", text: respuesta, showConfirmButton: false,
					allowOutsideClick: true, html: true
				})
				console.log(e);
			}
		})
	}

	var textGlobalEquipo = '';

	$(document).on('focus', '.edit_equipo', function () {

		textGlobalEquipo = $(this).text().trim();

	})

	$(document).on('blur', '.edit_equipo', function (e) {

		var element = $(this)[0].parentElement;
		var id_equipo = $(element).attr('id-equipo');
		var dts = $(element).find('td');
		var text = $(this).text().trim();
		var equipo = $(dts).eq(0).text().trim().toUpperCase();
		var icono = $(dts).eq(1).text().trim();

		if (textGlobalEquipo !== text) {
			if (equipo == "") {
				swal({
					type: 'info', title: "Información", text: "Nombre del Equipo no puede estar vacío !",
					showConfirmButton: false, allowOutsideClick: true, html: true
				})
				var pagina = obtenerPagina('paginationEquipo');
				paginationEquipo(pagina);
			}
			// else if (icono == "") {
			// 	var pagina = obtenerPagina('paginationEquipo');
			// 	paginationEquipo(pagina);
			// }
			else {
				const datos = {
					id_equipo_update: id_equipo,
					equipo_update: equipo,
					icono_update: icono
				};

				// console.log(datos);
				update_equipo(datos);
			}
		}
	})


	$(document).on('click', '.btn_eliminar_equipo', function () {

		var element = $(this).parents("tr");
		var id = $(element).attr('id-equipo');
		var equipo = $(element).attr('equipo');

		swal({
			title: "Desea eliminar Equipo [" + equipo + "]",
			text: "No podrás deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {
				if (isConfirm) {
					$.post('../supportnext2021/consulta-equipo.php', { id_eliminar: id }, function (respuesta) {
						// console.log(respuesta);
						try {
							if (JSON.parse(respuesta).success == "login") {
								window.location = "../next/index.php";
							}
							else if (respuesta == 0) {

								$('input[type="text"]').val('');
								swal({
									type: 'success', title: 'Equipo eliminado correctamente !',
									showConfirmButton: false, timer: 700
								})
							}
							else if (respuesta == 1) {
								swal({
									type: 'info', title: 'Error al eliminar registro de Equipo  !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 2) {
								swal({
									type: 'info', title: 'No puedes eliminar este registro, hace referencia a un equipo ingresado !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {
								swal({
									type: 'error', title: 'Error no identificado al eliminar registro de Equipo !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							// cargar_tabla_equipos();
							paginationEquipo(1);
						}
						catch (e) {
							swal({
								type: 'error', title: e,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(e);
						}
					})
				}
			});
	});


	///////////////FUNCIONES DE MARCA//////////////////////////////////////
	function paginationMarca(partida) {

		$.post('../supportnext2021/paginacion-marca.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#paginationMarca').html(datos.lista);
					$('#body_marcas').html(datos.tabla);

				}
				else {

					swal({
						type: 'info', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}
		})
	};

	$(document).on('click', '.page-link', function () {

		var tablaPagination = $(this).parents("ul").attr("id");
		var id = $(this).attr('id');

		if (tablaPagination == "paginationMarca") {
			paginationMarca(id);
		}
		else if (tablaPagination == "paginationCliente") {
			paginationCliente(id);
		}
		else if (tablaPagination == "paginationEquipo") {
			paginationEquipo(id);
		}
		else if (tablaPagination == "paginationStatus") {
			paginationStatus(id);
		}
		else if (tablaPagination == "paginationUsuario") {
			paginationUsuario(id);
		}
		else if (tablaPagination == "paginationTipoUsuario") {
			paginationTipoUsuario(id);
		}
		else if (tablaPagination == "paginationServicios") {
			paginationServicios(id);
		}
		else if (tablaPagination == "paginationComprobantes") {

			$('#tabla_body_comprobantes').html('<tr><td class="text-center" colspan="9"><div class="lds-dual-ring"></div></td></tr>')

			var datos = {
				tipo_comprobante: $('#slc_tipo_comprobante').val(),
				serie_comprobante: $('#slc_serie_comprobante').val(),
				numero_inicial: $('#text_numeracion_inicial').val().trim(),
				numero_final: $('#text_numeracion_final').val().trim(),
				paginaActual: id,
			}
			paginationComprobantes(datos);
		}
		else if (tablaPagination == "paginationDocumentacion" && $('#slc_filtrar_tipo_documento').val().trim() == '' && $('#buscar_serie_doc_text').val().trim() == '') {
			paginationDocumentacion(id);
		}
		else if (tablaPagination == "paginationDocumentacion" && $('#slc_filtrar_tipo_documento').val().trim() !== '') {
			filtrar_tipo_documento($('#slc_filtrar_tipo_documento').val().trim(), id);
		}
		else if (tablaPagination == "paginationDocumentacion" && $('#buscar_serie_doc_text').val().trim() !== '') {
			buscarDocElectronico($('#buscar_serie_doc_text').val().trim().toUpperCase(), id);
		}

		else if (tablaPagination == "paginationIngresos") {

			if ($('#slc_estado').val() == "GARANTÍA") {

				filtrar_ingresos($('#slc_estado').val(), id);
				// console.log("mostrando general " + id);
			}
			else if ($('#slc_estado').val() == "" && $('#buscar_otm_text').val().trim() == "") {

				cargar_tabla_ingresos(id);
				// console.log("mostrando general " + id);
			}
			else if ($('#slc_estado').val() == "" && $('#buscar_otm_text').val().trim().length > 0) {

				buscar_ingresos_otm($('#buscar_otm_text').val().trim().toUpperCase(), id, sonLetrasSolamente($('#buscar_otm_text').val()));
				// console.log("buscar por Nombres y ot " + id);
			}
			else if ($('#slc_estado').val() == "SERIE" && $('#buscar_otm_text').val().trim() == "") {

				cargar_tabla_ingresos(id, "SERIE");
				// console.log("mostrando general Porque serie esta vacio" + id);
			}
			else if ($('#slc_estado').val() == "SERIE" && $('#buscar_otm_text').val().trim().length > 0) {

				buscar_ingresos_otm($('#buscar_otm_text').val().trim().toUpperCase(), id, "serie");
				// console.log("buscar por Serie " + id);

			}
			else if ($('#slc_estado').val() !== "SERIE" && $('#slc_estado').val() !== "") {

				filtrar_ingresos($('#slc_estado').val(), id);
				// console.log("buscar por Estado " + id);
			}
		}

	})



	function update_marca(datos) {

		var pagina = obtenerPagina('paginationEquipo');

		$.post('../supportnext2021/guardar-marca.php', datos, function (respuesta) {

			try {
				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {

					paginationMarca(pagina);

				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					paginationMarca(pagina);
				}
				else {
					swal({
						type: 'info', title: 'Error no identificado al actualizar Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}

	var textGlobalMarca = '';

	$(document).on('focus', '.edit_marca', function () {

		textGlobalMarca = $(this).text().trim().toUpperCase();

	})

	$(document).on('blur', '.edit_marca', function () {

		var element = $(this)[0].parentElement;
		var id_marca = $(element).attr('id-marca');
		var text = $(this).text().trim().toUpperCase();

		const datos = {
			id_marca_update: id_marca,
			marca_update: text
		};

		if (textGlobalMarca !== text) {
			if (text !== "") {
				update_marca(datos);
			}
			else {
				var pagina = obtenerPagina('paginationMarca');
				paginationMarca(pagina);
			}
		}
	})


	$(document).on('keypress', '#form_marca_text', function (event) {

		var keycode = (event.keyCode ? event.keyCode : event.which);

		if (keycode == 13) {

			ver_usuario(function (datos) {

				var guardar_marca = datos.s_marca == "true" ? true : false;

				if (guardar_marca == true) {

					save_marca();

				}

			})

			return false;

		}

	});


	$(document).on('click', '#btn_guardar_marca', function () {

		save_marca();
	});

	function save_marca() {

		var marca = $('#form_marca_text').val().trim().toUpperCase();

		if (marca !== "") {

			$.post('../supportnext2021/guardar-marca.php', { marca }, function (respuesta) {

				if (respuesta == 0) {
					$('#form_marca_text').val('');
					// cargar_tabla_marca();
					paginationMarca(1);
					swal({
						type: 'success', title: 'Nueva marca guardado correctamente !',
						showConfirmButton: false, timer: 700
					})
				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al guardar nueva Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					swal({
						type: 'info', title: 'Ya existe un registro con la misma Marca !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', html: true, title: respuesta,
						showConfirmButton: false, allowOutsideClick: true
					})
				}

				paginationMarca(1);

			});

		}
		else {
			swal({
				type: 'info', title: 'Ingrese el nombre de la nueva Marca ',
				showConfirmButton: false, allowOutsideClick: true
			})

		}
	};


	$(document).on('click', '.btn_eliminar_marca', function () {

		var element = $(this).parents("tr");
		var id_eliminar = $(element).attr('id-marca');
		var marca = $(element).attr('marca');

		swal({
			title: "Desea eliminar Marca [" + marca + "]",
			text: "No podrás deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {

				if (isConfirm) {

					$.post('../supportnext2021/consulta-marca.php', { id_eliminar }, function (respuesta) {

						if (checkJSON(respuesta)) {

							var datos = JSON.parse(respuesta);

							if (datos.success == "login") {

								window.location = "../next/index.php";

							}
							else if (datos.success == true) {

								swal({
									type: 'success', title: 'Eliminado', text: datos.mensaje,
									showConfirmButton: false, timer: 1200
								})

								paginationMarca(1);
								$('input[type="text"]').val('');

							}
							else {

								swal({
									type: 'error', title: 'Error', text: datos.mensaje,
									showConfirmButton: false, allowOutsideClick: true
								})

							}
						}
						else {
							console.log(respuesta);
						}
					})
				}
			});
	});


	//////////////   FUNCIONES DE STATUS///////////////
	function paginationStatus(partida) {

		$.post('../supportnext2021/paginacion-status.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#paginationStatus').html(datos.lista);
					$('#body_status').html(datos.tabla);

				}
				else {

					swal({
						type: 'info', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}
		})
	}


	$(document).on('click', '#btn-guardar-status', function () {

		save_status();

	});

	$(document).on('keypress', '#form_status_text', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {

			ver_usuario(function (datos) {

				var guardar_status = datos.s_status == "true" ? true : false;

				if (guardar_status == true) {

					save_status();

				}
			})

			return false;
		}
	});

	function save_status() {

		var status = $('#form_status_text').val().trim().toUpperCase();

		if (status !== "") {

			$.post('../supportnext2021/guardar-status.php', { status }, function (respuesta) {

				if (respuesta == 0) {
					$('#form_status_text').val('');
					// cargar_tabla_estatus();
					paginationStatus(1);
					swal({
						type: 'success', title: 'Nuevo status guardado correctamente !',
						showConfirmButton: false, timer: 700
					})
				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al guardar nuevo Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					swal({
						type: 'info', title: 'Ya existe un registro con el mismo Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al guardar nuevo Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			})
		}
		else {
			swal({
				type: 'info', title: 'Ingrese el nuevo Status !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
	}


	function update_status(datos) {

		var pagina = obtenerPagina('paginationStatus');

		$.post('../supportnext2021/guardar-status.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {

					paginationStatus(pagina);

				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					paginationStatus(pagina);
				}
				else {
					swal({
						type: 'info', title: 'Error no identificado al actualizar Status !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}

	var textGlobalStatus = '';

	$(document).on('focus', '.edit_status', function () {

		textGlobalStatus = $(this).text().trim().toUpperCase();

	})

	$(document).on('blur', '.edit_status', function () {

		var element = $(this)[0].parentElement;
		var id_status = $(element).attr('id-status');
		var text = $(this).text().trim().toUpperCase();

		const datos = {
			id_status_update: id_status,
			status_update: text
		};

		if (textGlobalStatus !== text) {
			if (text !== "") {
				update_status(datos);
			}
			else {
				var pagina = obtenerPagina('paginationStatus');
				paginationStatus(pagina);
			}
		}
	})


	$(document).on('click', '.btn_eliminar_status', function () {

		var element = $(this).parents("tr");
		var id = $(element).attr('id-status');
		var status = $(element).attr('status');

		swal({
			title: "Desea eliminar status [" + status + "]",
			text: "No podrás deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		},
			function (isConfirm) {
				if (isConfirm) {

					$.post('../supportnext2021/consulta-estatus.php', { id_eliminar: id }, function (respuesta) {

						try {

							if (JSON.parse(respuesta).success == "login") {
								window.location = "../next/index.php";
							}
							else if (respuesta == 0) {
								// cargar_tabla_estatus();	
								paginationStatus(1);

								$('input[type="text"]').val('');
								$('#slc_status').val('')
								swal({
									type: 'success', title: 'Status Eliminado correctamente !',
									showConfirmButton: false, timer: 700
								})
							}
							else if (respuesta == 1) {
								swal({
									type: 'info', title: 'Error al ejecutar consulta de eliminar Status !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 2) {
								swal({
									type: 'info', title: 'No puedes eliminar este Status, hace referencia a los equipos ingresados !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {
								swal({
									type: 'error', title: 'Error no identificado al eliminar Status !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
						}
						catch (e) {
							swal({
								type: 'error', title: e,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(e);
						}
					})
				}
			});
	});


	//////FUNCIONES DE USUARIOS  /////////////////////
	function paginationUsuario(partida) {

		$('#body_usuarios').html('<tr><td class="text-center" colspan="5"><div class="lds-dual-ring"></div></td></tr>');

		$.post('../supportnext2021/paginacion-usuario.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					$('#paginationUsuario').html(datos.lista);
					$('#body_usuarios').html(datos.tabla);

				}
				else {

					swal({
						type: 'error', title: "Respuesta", text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}

				cargar_slc_tipo_usuarios();
			}
			else {
				console.log(respuesta);
			}
		})
	}


	function cargar_slc_tipo_usuarios() {

		$.get('../supportnext2021/consulta-tipo-usuarios.php', function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				// console.log(datos);			

				if (datos.success == true) {

					$('#slc_tipo_usuario').html(datos.options);

				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error al al cargar listado de Tipo Usuario !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {
					$('#slc_tipo_usuario').html(datos.options);
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al cargar listado de Tipo Usuario !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}



	$(document).on('click', '#btn-guardar-usuario', function () {

		save_user();

	});


	$(document).on('keypress', '#form_usuario_text', function (e) {
		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '13') {
			if ($('#form_clave_text').val().trim() !== "" || $('#slc_tipo_usuario').val().trim() !== "") {

				save_user();

			}
			else {
				tab_next('form_usuario_text');
			}
		}
	});

	$(document).on('keypress', '#form_clave_text', function (e) {
		var keycode = (e.keyCode ? e.keyCode : e.which);
		if (keycode == '13') {
			if ($('#form_usuario_text').val().trim() !== "" || $('#slc_tipo_usuario').val().trim() !== "") {

				save_user();

			}
			else {
				tab_next('form_clave_text');
			}
		}
	});


	function save_user() {

		var nombres = $('#form_nombres_usuario_text').val().trim().toUpperCase();
		var apellidos = $('#form_apellidos_usuario_text').val().trim().toUpperCase();
		var correo = $('#form_correo_usuario_text').val().trim().toUpperCase();

		var usuario = $('#form_usuario_text').val().trim().toUpperCase();
		var clave = $('#form_clave_text').val().trim();
		var tipo_usuario = $('#slc_tipo_usuario').val().trim();

		if (nombres == '') {
			swal({
				type: 'info', title: 'Ingrese el nombre del usuario !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (apellidos == '') {
			swal({
				type: 'info', title: 'Ingrese los apellidos del usuario !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (usuario == '') {
			swal({
				type: 'info', title: 'Ingrese el usuario de sesión a crear !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (clave == '') {
			swal({
				type: 'info', title: 'Ingrese la clave del usuario !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (clave.length < 6) {
			swal({
				type: 'info', title: 'La contraseña debe de contener mínimo 6 carácteres !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (tipo_usuario.trim() == "") {

			swal({
				type: 'info', title: 'Eliga el tipo de Usuario a registrar !',
				showConfirmButton: false, allowOutsideClick: true
			})

		}
		else {
			const datos = {
				nombres: nombres,
				apellidos: apellidos,
				correo: correo,
				usuario: usuario,
				clave: clave,
				tipo_usuario: tipo_usuario
			};

			$.post('../supportnext2021/guardar-usuario.php', datos, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else if (datos.success == true) {

						swal({
							type: 'success', title: 'Nuevo Usuario guardado correctamente ' + usuario.trim() + ' !',
							showConfirmButton: false, allowOutsideClick: true, timer: 700
						})

						paginationUsuario(1);
						$('input[type="text"]').val('');
						$('#form_usuarios').trigger('reset');

					}
					else if (datos.success == 1) {
						swal({
							type: 'info', title: 'Error al ejecutar consulta de guardar Usuario !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (datos.success == 2) {
						swal({
							type: 'info', title: 'Ya existe un registro con el mismo usuario',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (datos.success == 3) {
						swal({
							type: 'info', title: 'No se pudo guardar los privilegios del usuario a registrar',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'error', title: 'Error no identificado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				else {
					console.log(respuesta);
				}
			})
		}
	}


	function update_usuario(datos) {

		var pagina = obtenerPagina('paginationCliente');

		$.post('../supportnext2021/guardar-usuario.php', datos, function (respuesta) {

			//NO QUITAR TRY PORQUE DEVUELVE 0 y 1 en respuesta
			try {

				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {

					paginationUsuario(pagina);
				}
				else if (respuesta == 3) {
					swal({
						title: 'Mensaje', text: 'Usuario único "MASTER", no se puede cambiar los privilegios !',
						showConfirmButton: false, allowOutsideClick: true, html: true
					})
					paginationUsuario(pagina);
				}
				else {
					swal({
						type: 'info', title: 'Error no identificado al actualizar Usuario !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}

		})
	}

	var textGlobalUsuario = '';

	$(document).on('focus', '.edit_user', function () {

		var hijosColumn = $(this).children().length;
		textGlobalUsuario = hijosColumn > 0 ? $(this).children().val().trim() : $(this).text().trim();

	})

	$(document).on('keypress', '.edit_user', function (e) {

		var columnaIndex = $(this)[0].cellIndex;
		var key = (e.keyCode ? e.keyCode : e.which);

		if (columnaIndex == 0 || columnaIndex == 1) {

			if (key == 32) { // backspace.
				return false;
			}
			else {
				return true;
			}
		}
		else if (columnaIndex == 3) {

			if (key == 8) { // backspace.
				return true;
			}
			else if (key >= 47 && key <= 57) { // is a number.
				return true;
			}
			else {
				return false;
			}
		}
	})

	$(document).on('change', '.slc_editar_usuario', function () {

		var element = $(this).parents("tr");
		var id_usuario = $(element).attr('id-usuario');
		var id_tipo_usuario = $(this).val();
		var dts = $(element).find('td');

		const datos = {
			id_usuario_update: id_usuario,
			clave_update: dts.eq(1).children().val().trim(),
			id_tipo_usuario_update: dts.eq(2).children().val().trim(),
			estado_update: dts.eq(3).text().trim()
		};

		// console.log(datos);
		update_usuario(datos);

	})

	$(document).on('blur', '.edit_user', function () {

		var columnaIndex = $(this)[0].cellIndex;

		var element = $(this)[0].parentElement;
		var id_usuario = $(element).attr('id-usuario');
		var rowIndex = $(element)[0].rowIndex;

		var dts = $(element).find('td');
		var hijosColumn = $(this).children().length;
		var text = hijosColumn > 0 ? $(this).children().val() : $(this).text().trim().toUpperCase();

		const datos = {
			id_usuario_update: id_usuario,
			usuario_update: dts.eq(0).text().replace(/\s+/g, '').trim().toUpperCase(),
			clave_update: dts.eq(1).children().val().trim(),
			estado_update: dts.eq(3).text().trim(),
			id_tipo_usuario_update: ''
		};
		// console.log(columnaIndex + ":" +rowIndex);
		// $('table tr:eq(' + row + ') td:eq(' + col + ')');	
		// console.log(datos);

		if (text.trim() !== "") {
			if (hijosColumn > 0) {
				if (text.trim().length < 6) {
					swal({
						type: 'info', title: 'La contraseña debe de contener mínimo 6 carácteres !',
						showConfirmButton: false, timer: 800
					})
					$(this).children().focus();
				}
				else {
					if (textGlobalUsuario !== text) {
						update_usuario(datos);
					}
				}
			}
			else {
				if (textGlobalUsuario !== text) {
					update_usuario(datos);
				}
			}
		}
		else {
			var pagina = obtenerPagina('paginationUsuario');
			paginationUsuario(pagina);
		}
	})



	$(document).on('click', '.btn_eliminar_usuario', function () {

		var element = $(this)[0].parentElement.parentElement;
		var id = $(element).attr('id-usuario');

		swal({
			title: "Desea eliminar este usuario [" + id + "]",
			text: "No podrás  deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {

				if (isConfirm) {

					$.post('../supportnext2021/eliminar-usuario.php', { id }, function (respuesta) {

						if (checkJSON(respuesta)) {

							var datos = JSON.parse(respuesta);

							if (datos.success == "login") {

								window.location = "../next/index.php";

							}
							else if (datos.success == true) {

								$('.form_soporte_next input').val("");

								swal({
									type: 'success', title: "Eliminado", text: datos.mensaje,
									showConfirmButton: false, timer: 1500
								})

								paginationUsuario(1);

							}
							else {
								swal({
									type: 'error', title: "Respuesta", text: datos.mensaje,
									showConfirmButton: false, allowOutsideClick: true
								})
							}
						}
						else {
							console.log(respuesta);
						}
					})
				}
			});
	});


	///////// FUNCIONES DE TIPO USUARIO ////////////
	function paginationTipoUsuario(partida) {

		$.post('../supportnext2021/paginacion-tipo-usuario.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					$('#paginationTipoUsuario').html(datos.lista);
					$('#body_tipo_usuarios').html(datos.tabla);

				}
				else {

					swal({
						type: 'error', title: "Respuesta", text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}
		})
	}


	$(document).on('click', '#btn_guardar_tipo_usuario', function () {

		save_tipo_usuario();

	})


	function update_tipoUsuario(datos) {

		var pagina = obtenerPagina('paginationStatus');

		$.post('../supportnext2021/guardar-tipo-usuario.php', datos, function (respuesta) {
			// console.log(respuesta);
			try {

				if (JSON.parse(respuesta).success == "login") {
					window.location = "../next/index.php";
				}
				else if (respuesta == 0) {

					paginationTipoUsuario(pagina);

				}
				else if (respuesta == 1) {
					swal({
						type: 'info', title: 'Error al actualizar Tipo de Usuario !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (respuesta == 2) {
					paginationTipoUsuario(pagina);
				}
				else {
					swal({
						type: 'info', title: 'Erro no identificado al actualizar Tipo de Usuario !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}

	var textGlobalTipoUsuario = '';

	$(document).on('focus', '.edit_tipo_usuario', function () {

		textGlobalTipoUsuario = $(this).text().trim().toUpperCase();

	})

	$(document).on('keypress', '.edit_tipo_usuario', function (e) {

		var columnaIndex = $(this)[0].cellIndex;
		var key = (e.keyCode ? e.keyCode : e.which);
		// console.log(columnaIndex);

		if (columnaIndex == 1) {

			if (key == 8) { // backspace.
				return true;
			}
			else if (key >= 47 && key <= 57) { // is a number.
				return true;
			}
			else {
				return false;
			}
		}
	})

	$(document).on('blur', '.edit_tipo_usuario', function () {

		var element = $(this)[0].parentElement;
		var id_tipo_usuario = $(element).attr('id');
		var text = $(this).text().trim().toUpperCase();
		var dts = $(element).find('td');

		var tipo_usuario = dts.eq(0).text().trim().toUpperCase();
		var rango = dts.eq(1).text().trim();

		const datos = {
			id_tipo_usuario_update: id_tipo_usuario,
			tipo_usuario_update: tipo_usuario,
			rango_update: rango
		};
		// console.log(datos);

		if (textGlobalTipoUsuario !== text) {
			if (text !== "") {
				update_tipoUsuario(datos);
			}
			else {
				var pagina = obtenerPagina('paginationTipoUsuario');
				paginationTipoUsuario(pagina);
			}
		}
	})


	function save_tipo_usuario() {

		var tipo_usuario = $('#form_tipo_usuario').val();

		if (tipo_usuario.trim() !== '') {
			$.post('../supportnext2021/guardar-tipo-usuario.php', { tipo_usuario: tipo_usuario.trim().toUpperCase() }, function (respuesta) {

				try {
					if (JSON.parse(respuesta).success == "login") {
						window.location = "../next/index.php";
					}
					else if (respuesta == 0) {
						swal({
							type: 'success', title: 'Tipo de Usuario guardado correctamente !',
							showConfirmButton: false, timer: 900
						})
						paginationTipoUsuario(1);
						$('#form_tipo_usuario').val('');
					}
					else if (respuesta == 1) {
						swal({
							type: 'info', title: 'Error de consulta al guardar Tipo de Usuario !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (respuesta == 2) {
						swal({
							type: 'info', title: 'Ya existe un registro con el mismo nombre !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'info', title: 'Error no identificado al guardar Tipo de Usuario !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				catch (e) {
					swal({
						title: "Error", text: respuesta, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			})
		}
		else {
			swal({
				type: 'info', title: 'Ingrese el Tipo de Usuario a guardar !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
	}


	$(document).on('click', '.btn_eliminar_tipo_usuario', function () {
		var element = $(this)[0].parentElement.parentElement;
		var id = $(element).attr('id');

		swal({
			title: "Desea eliminar este registro [" + id + "]",
			text: "No podrás  deshacer este paso...",
			type: "info",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		}
			, function (isConfirm) {

				if (isConfirm) {

					$.post('../supportnext2021/consulta-tipo-usuarios.php', { id_eliminar: id }, function (respuesta) {

						try {

							if (JSON.parse(respuesta).success == "login") {
								window.location = "../next/index.php";
							}
							else if (respuesta == 0) {
								$('input[type="text"]').val('');
								paginationTipoUsuario(1);
								swal({
									type: 'success', title: 'Tipo de Usuario eliminado correctamente !',
									showConfirmButton: false, timer: 700
								})
							}
							else if (respuesta == 1) {
								swal({
									type: 'info', title: 'Error al ejecutar consulta de eliminar Tipo de Usuario !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 2) {
								paginationTipoUsuario(1);
								swal({
									type: 'info', title: 'Id del registro no encontrado !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else if (respuesta == 3) {
								paginationTipoUsuario(1);
								swal({
									type: 'info', title: 'Existen usuarios relacionados a este tipo de usuario !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
							else {
								swal({
									type: 'error', title: 'Error no identificado al eliminar Tipo de Usuario !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
						}
						catch (e) {
							swal({
								title: "Error", text: respuesta, html: true,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(respuesta);
						}
					})
				}
			});
	});


	$(document).on('keypress', '#form_tipo_usuario', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {

			ver_usuario(function (datos) {

				var guardar_tipo = datos.s_tipo_usuario == "true" ? true : false;

				if (guardar_tipo == true) {

					save_tipo_usuario();

				}
			})

			return false;

		}
	});



	// --------------FUNCIONES SERVICIOS ---------------------

	$(document).on('click', '#btn_guardar_servicio', function () {

		var descripcion = $('#form_descripcion_servicio').val().trim().toUpperCase();
		var costo = $('#form_precio_servicio').val().trim();
		var codigo = $('#form_codigo_servicio').val().trim().toUpperCase();
		var precio = costo.replace(/,/g, '');
		precio = precio.replace("S/", "");
		var codigo2 = generarCodigoAuto($('#form_descripcion_servicio').val().trim().toUpperCase(), 4, 1);

		var datos = {
			codigoSave: codigo,
			precio: precio.trim(),
			descripcion: descripcion,
			codigo1: randomCodigo(4, codigo),
			codigo2: codigo2,
			codigo3: randomCodigo(4, codigo2)
		}
		// console.log(datos);

		if (descripcion == "") {
			swal({
				type: 'info', title: 'Ingrese la descripcion del Servicio !',
				showConfirmButton: true, allowOutsideClick: true
			})
		}
		else if (precio == "" || precio == 0 || precio == 0.00) {
			swal({
				type: 'info', title: 'Ingrese un costo válido del Servicio !',
				showConfirmButton: true, allowOutsideClick: true
			})
		}
		else if (codigo == "") {
			swal({
				type: 'info', title: 'Ingrese el código del Servicio !',
				showConfirmButton: true, allowOutsideClick: true
			})
		}
		else {
			guardarServicio(datos, true);
		}

	})

	$(document).on('focus', '#form_precio_servicio', function () {

		var value = this.value.replace(/,/g, '');
		this.value = this.value.trim() == "" ? "0.00" : value.replace("S/", '').trim();

	})


	$(document).on('keypress', '#form_descripcion_servicio', function (e) {

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == 13) {
			if ($(this).val().trim() !== '') {
				tab_next('form_descripcion_servicio');
			}
		}
	});


	$(document).on('blur', '#form_descripcion_servicio', function () {

		var textFocus = $(this).val().trim().toUpperCase();
		var codigo = generarCodigoAuto(textFocus, 4, 0);
		$('#form_codigo_servicio').val(codigo);

		validarCodigoGenerado(codigo, function (data) {

			var existeCodigo = data;
			if (existeCodigo == true) {

				var codigo1 = randomCodigo(4, codigo);
				validarCodigoGenerado(codigo1, function (data1) {

					var existeCodigo = data1;
					if (existeCodigo == true) {

						var codigo2 = generarCodigoAuto(codigo, 4, 1);
						validarCodigoGenerado(codigo2, function (data2) {

							var existeCodigo = data2;
							if (existeCodigo == true) {

								var codigo3 = randomCodigo(4, codigo2);
								validarCodigoGenerado(codigo3, function (data3) {

									var existeCodigo = data3;
									if (existeCodigo == true) {

										$('#form_codigo_servicio').val(randomCodigo(4));

									}
									else {
										$('#form_codigo_servicio').val(codigo3);
									}
								})
							}
							else {
								$('#form_codigo_servicio').val(codigo2);
							}
						})
					}
					else {
						$('#form_codigo_servicio').val(codigo1);
					}
				})
			}
			else {
				$('#form_codigo_servicio').val(codigo);
			}
		})
	})

	function generarCodigoAuto(text, caracteres, opcion) {

		var array = new Array();
		var palabras = 0;
		var codigo = '';
		var codigo1 = '';
		var extract = '';
		var indice = 0;
		var indices = [];
		var textoComplementar = '';

		if (text.trim() !== "") {
			// remplazamos los espacios continuos con 1 solo y eliminamos los espacios al inicio y final!
			text = text.replace(/\s\s+/g, ' ');
			array = $.trim(text).split(' ');
		}

		for (var i = 0; i < array.length; i++) {
			palabras++;
			if (array[i].length > 3) {
				indice = palabras - 1;
				indices.push(indice);
				extract = extract + array[i].substring(0, 1);
				if (extract.length <= caracteres) {
					extract = extract;
				}
				else {
					extract = extract.substr(0, caracteres);
				}
			}
			if (palabras == array.length) {
				if (extract.length <= caracteres) {
					codigo1 = extract;
					var textLong = codigo1.length;

					textoComplementar = array[indice].substr(1, caracteres - extract.length);
					extract = extract + textoComplementar;

					if (indices.length <= 2) {
						var opcion2 = (array[0].substr(1, caracteres - textLong));
						codigo1 = codigo1 + reverse(opcion2);
					}
					else {
						var opcion2 = array[indice].substr(1, caracteres - textLong);
						codigo1 = codigo1 + reverse(opcion2);
					}

					codigo = extract.replace("Ñ", "N");
					codigo1 = codigo1.replace("Ñ", "N");
				}
			}
		}

		codigo1 = codigo1 == codigo ? reverse(codigo1) : codigo1;
		codigo = opcion == 0 ? codigo : codigo1;
		return codigo;
	}

	function reverse(s) {
		return s.split("").reverse().join("");
	}


	$(document).on('keypress', '.edit_servicio', function (e) {

		var columnaIndex = $(this)[0].cellIndex;
		var maxLength = $(this).attr("maxlength");

		if (columnaIndex == 2) {

			if ($(this).text().length >= maxLength) {
				e.preventDefault();
				return false;
			}
			else {
				var s = String.fromCharCode(e.charCode);
				var containsDecimalPoint = /\./.test($(this).text());
				return e.charCode === 0 || /\d/.test(s) || /\./.test(s) && !containsDecimalPoint;
			}
		}
	})

	$(document).on('focus', '.edit_servicio', function () {

		var pagina = obtenerPagina('paginationServicios');

		var element = $(this)[0].parentElement;
		var dts = $(element).find('td');
		var textFocus = $(this).text().trim().toUpperCase();

		$(this).blur(function () {
			var dts = $(element).find('td');
			var textFocused = $(this).text().trim().toUpperCase();
			var precio = dts.eq(2).text().trim();

			const datos = {
				idServicioUpdate: $(element).attr('id-servicio'),
				codigo: dts.eq(0).text().trim().toUpperCase(),
				descripcion: dts.eq(1).text().trim().toUpperCase(),
				precio: dts.eq(2).text().trim(),
			}

			if (textFocused !== "") {
				if (textFocused !== textFocus) {
					// console.log(textFocused);
					if (precio == "" || precio == 0 || precio == 0.00) {
						swal({
							type: 'info', title: 'Precio del servicio debe ser mayor que "0" !',
							showConfirmButton: false, allowOutsideClick: true
						})

						paginationServicios(pagina);
					}
					else {
						if (precio < 100000000) {
							updateServicio(datos);
						}
						else {
							swal({
								type: 'info', title: 'Precio del servicio sobrepasa el límite de carácteres permitidos [12,4] !',
								showConfirmButton: false, allowOutsideClick: true
							})
							paginationServicios(pagina);
						}
					}
				}
			}
			else {
				paginationServicios(pagina);
			}
		});
	})

	$(document).on('click', '.btn_eliminar_servicio', function () {

		var element = $(this)[0].parentElement.parentElement;
		var idServicioDelete = $(element).attr('id-servicio');

		if (idServicioDelete !== undefined || idServicioDelete !== "") {

			swal({
				title: "Desea eliminar registro seleccionado [" + idServicioDelete + "]",
				text: "No podrás  deshacer este paso...",
				type: "info",
				showCancelButton: true,
				confirmButtonColor: "#DD6B55",
				cancelButtonText: "Cancelar",
				confirmButtonText: "Aceptar",
				closeOnConfirm: false
			}
				, function (isConfirm) {
					if (isConfirm) {

						eliminarServicio(idServicioDelete);

					}
				})
		}
	})


	function guardarServicio(datos, mostrarAlerta) {

		$.post('../supportnext2021/guardar-servicio.php', datos, function (respuesta) {
			// console.log(respuesta);

			try {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {
					$('#form_descripcion_servicio').val('');
					$('#form_precio_servicio').val(currency(0.00));
					$('#form_codigo_servicio').val('');

					if (mostrarAlerta == true) {
						swal({
							type: 'success', title: 'Servicio guardado correctamente !',
							showConfirmButton: false, timer: 1000
						})
					}
					paginationServicios(1);
				}
				else if (datos.success == 1) {
					if (mostrarAlerta == true) {
						swal({
							type: 'error', title: 'Error de consulta al guardar Servicio !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					console.log("Error de consulta al guardar Servicio !");
				}
				else if (datos.success == 2) {
					if (mostrarAlerta == true) {
						swal({
							type: 'info', title: 'Ya existe un Servicio con la misma descripción !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					console.log("Ya existe un Servicio con la misma descripción !");
				}
				else if (datos.success == 3) {
					if (mostrarAlerta == true) {
						swal({
							type: 'info', title: 'Ya existe un Servicio con el mismo código !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					console.log("Ya existe un Servicio con el mismo código !");
				}
				else {
					if (mostrarAlerta == true) {
						swal({
							type: 'error', title: 'Error desconocido al guardar Servicio !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					console.log("Error desconocido al guardar Servicio !");
				}
			}
			catch (e) {

				console.log(e);
			}
		})
	}

	function eliminarServicio(idServicioDelete) {

		var pagina = obtenerPagina('paginationServicios');

		$.post('../supportnext2021/guardar-servicio.php', { idServicioDelete }, function (respuesta) {
			console.log(respuesta);

			try {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {
					swal({
						type: 'success', title: 'Servicio eliminado correctamente !',
						showConfirmButton: false, timer: 1000
					})
					paginationServicios(pagina);
				}
				else if (datos.success == 1) {
					swal({
						type: 'error', title: 'Error de consulta al eliminar Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {
					swal({
						type: 'info', title: 'No existe un Servicio con el id a eliminar !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error desconocido al eliminar Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			} catch (e) {

				console.log(e);
			}
		})
	}

	function updateServicio(datos) {

		var pagina = obtenerPagina('paginationServicios');

		$.post('../supportnext2021/guardar-servicio.php', datos, function (respuesta) {
			// console.log(respuesta);

			try {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					console.log('Servicio actualizado correctamente !');
					paginationServicios(pagina);
				}
				else if (datos.success == 1) {
					swal({
						type: 'error', title: 'Error de consulta al actualizar Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {
					swal({
						type: 'info', title: 'No existe un Servicio con el id a modificar !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 3) {
					console.log("Ya existe el mismo Servicio");
					paginationServicios(pagina);
				}
				else {
					swal({
						type: 'error', title: 'Error desconocido al actualizar Servicio !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			} catch (e) {

				console.log(e);
			}
		})
	}

	function paginationServicios(partida) {

		$.post('../supportnext2021/paginacion-servicios.php', { partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					$('#paginationServicios').html(datos.lista);
					$('#body_servicios').fadeIn('fast').html(datos.tabla);

				}
				else {

					swal({
						type: 'info', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		})
	}

	//--------------------------------------------------------------------

	function filtrar_ingresos(estado, partida) {

		$.post('../supportnext2021/consulta-ingresos.php', { estado, partida }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					$("#tabla_ingreso").html(datos.tabla);
					$('#paginationIngresos').html(datos.lista);

				}
				else {
					swal({
						type: 'error', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				console.log(respuesta);
			}
		});
	}

	$(document).on('change', '#slc_estado', function () {

		$('#buscar_otm_text').val('');

		if ($(this).val() == "") {

			cargar_tabla_ingresos(1);

		}
		else if ($(this).val() == "SERIE") {

			cargar_tabla_ingresos(1);
			setTimeout(() => {
				$("#slc_estado").val("SERIE");
			}, 500);

		}
		else {

			filtrar_ingresos($(this).val(), 1);
		}

	});

	// $(document).on('keypress','#buscar_otm_text',function(e){	
	// 	$('#slc_estado').val('');
	// 	if(e.which == 13){
	//         return false;
	//     }
	// });

	$(document).on('keyup', '#buscar_otm_text', function () {

		if ($(this).val().trim() !== "") {

			if ($("#slc_estado").val().trim().toUpperCase() == "SERIE") {

				buscar_ingresos_otm($(this).val().trim().toUpperCase(), 1, "serie");

			}
			else {

				$("#slc_estado").val("");
				buscar_ingresos_otm($(this).val().trim().toUpperCase(), 1, sonLetrasSolamente($(this).val()));

			}
		}
		else {

			var value = $("#slc_estado").val().trim().toUpperCase() == "SERIE" ? "SERIE" : "";
			cargar_tabla_ingresos(1, value);

		}

		return false;
	});


	function sonLetrasSolamente(texto) {
		var regex = /^[a-zA-Z ]+$/;
		return regex.test(texto);
	}


	$(document).on('click', '#btn_buscar_otm', function () {

		$('#slc_estado').val('');
		buscar_ingresos_otm($('#buscar_otm_text').val().trim().toUpperCase(), 1, sonLetrasSolamente($('#buscar_otm_text').val().trim()));

	});

	function buscar_ingresos_otm(buscar, partida, tipoSearch) {


		var datos = {
			buscar: buscar,
			partida: partida,
			tipoBusqueda: tipoSearch
		}

		if (buscar !== "") {

			$.post('../supportnext2021/consulta-ingresos.php', datos, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {

						window.location = "../next/index.php";

					}
					else if (datos.success == true) {

						$("#tabla_ingreso").html(datos.tabla);
						$('#paginationIngresos').html(datos.lista);

					}
					else {
						swal({
							type: 'error', title: 'Respuesta', text: datos.mensaje,
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				else {
					console.log(respuesta);
				}
			});
		}
		else {
			cargar_tabla_ingresos(1);

		}
	}


	$(document).on('click', '#btn_mostrar_todo', function () {

		cargar_tabla_ingresos(1);

	});


	$(document).on('click', '#public_btn_imprimir', function () {

		var otm = $('#otmResult').text();
		window.open('../supportnext2021/imprimir-reporte-final.php?otm=' + otm);

	})


	function print_informe_general(otm) {

		$.post('../supportnext2021/consulta-informe.php', { otm }, function (respuesta) {

			try {
				var datos = JSON.parse(respuesta);
				if (datos.success == true) {
					// setTimeout(function (){
					// var otm = window.btoa(otm);
					window.open('../supportnext2021/imprimir-reporte-final.php?otm=' + otm);
					// }, 100);
				}
				else if (datos.success == 1) {
					swal({
						type: 'info', title: 'Error de consulta al imprimir Informe !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {

					window.open('../supportnext2021/imprimir-reporte-final.php?otm=' + otm);

				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al imprimir Informe !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}


	$(document).on('click', '#btn-imprimir-ultimo', function () {

		usuario_ingresado = $('#id_usuario_entregado').val();

		if (usuario_ingresado == '') {
			swal({
				type: 'info', title: 'No se pudo obtener el nombres del Usuario  !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else {
			$.post('../supportnext2021/consulta-ingresos.php', { usuario_ingresado }, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else if (datos.success == true) {
						var otm = datos.ultimo;
						// console.log(otm);
						window.open('../supportnext2021/imprimir-ingreso.php?otm=' + otm);
					}
					else if (datos.success == 1) {
						swal({
							type: 'info', title: 'Error al ejecutar consulta de ultimo ingreso registrado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (datos.success == 2) {
						swal({
							type: 'info', title: 'No cuentas con registros ingresados para este usuario !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (datos.success == 3) {
						swal({
							type: 'info', title: 'No se encontraron ingresos con el usuario logueado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'error', title: 'Error no identificado al consultar ultimo ingreso registrado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				else {
					console.log(respuesta);
				}
			})
		}
	});

	$(document).on('click', '#btn_print_informe', function () {

		var otm = $('#text_otm_recibido').val();
		window.open('../supportnext2021/imprimir-reporte-final.php?otm=' + otm);

		// window.open('../supportnext2021/text-editor.html');
		// print_informe_general(otm);

	})

	

	// function cargar_tabla_repuestos(otm) {
	// 	$.post("../supportnext2021/consulta-repuestos.php", { otm }, function (respuesta) {

	// 		if (checkJSON(respuesta)) {

	// 			var datos = JSON.parse(respuesta);

	// 			if (datos.success == true) {

	// 				$('#filas_repuestos').html(datos.tabla);
	// 				cargar_slc_servicios();

	// 				$.post('../supportnext2021/consulta-solucion.php', { otm }, function (respuesta) {
	// 					//5 = ENTREGADO
	// 					// console.log(respuesta);

	// 					if (respuesta == 5) {

	// 						$('.edit_repuestos').attr('contenteditable', false);
	// 						$('.cant_partes').attr('disabled', true);
	// 					}
	// 				})
	// 			}
	// 			else {

	// 				swal({
	// 					type: 'info', title: 'Respuesta', text: datos.mensaje,
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})

	// 			}
	// 		}
	// 		else {
	// 			console.log(respuesta);
	// 		}

	// 	})
	// }


	function update_Partes(datos) {

		$.post("../supportnext2021/guardar-repuestos.php", datos, function (respuesta) {

			try {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					$('#text_costo').val(currency(datos.respuesta));
					cargar_tabla_repuestos($('#text_otm_recibido').val());

				}
				else if (datos.success == 3) {
					// $('#text_costo').val(currency(datos.respuesta));
					cargar_tabla_repuestos($('#text_otm_recibido').val());
					swal({
						type: 'info', title: 'El costo del servicio sobrepasa el límite de carácteres permitidos [12,4] !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == 4) {
					// $('#text_costo').val(currency(datos.respuesta));
					cargar_tabla_repuestos($('#text_otm_recibido').val());
					swal({
						type: 'info', title: 'El precio del item sobrepasa el límite de carácteres permitidos [12,4] !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'error', title: 'Error no identificado al guardar Servicio/ Accesorio cambiado !',
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	}


	var textPublicRespuesto = '';

	$(document).on('focus', '.edit_repuestos', function (e) {

		var columnBlur = e.target.parentElement.cellIndex;
		var textFocus = columnBlur == 0 ? $(this).children().eq([0]).val().trim().toUpperCase() : $(this).text().trim().toUpperCase();
		textPublicRespuesto = textFocus;

	})


	// $(document).on('keypress','#filas_repuestos td:nth-child(5)',function(e){

	// 	var maxLength = $(this).attr("maxlength");

	// 	if ($(this).text().length >= maxLength) {
	//     e.preventDefault();
	//     return false;
	//   }
	//   else{
	//     var s = String.fromCharCode(e.charCode);
	// 		var containsDecimalPoint = /\./.test($(this).text());
	// 		return e.charCode === 0 || /\d/.test(s) || /\./.test(s) && !containsDecimalPoint;
	//   }

	// })


	$(document).on("keyup", "#filas_repuestos td:nth-child(5)", function () {

		$(this).text($(this).text().replace(/[^0-9\.]+/g, ''));
		// console.log($(this).text())    

		var text = $(this).text();

		if (text !== "" && isNaN(text)) {

			text = (text.substr(0, 1).replace(/[^0-9\.\-]/, '') + text.substr(1).replace(/[^0-9\.]/, ''));
			var raVal = text.split(".")

			if (raVal.length > 2)

				text = raVal[0] + "." + raVal.slice(1).join("");

			$(this).text(text);
		}

		$(this).focusEnd();

	})

	$(document).on('blur', '#filas_repuestos td:nth-child(5)', function () {

		var text = $(this).text().trim();

		var precioDecimal = decimal(text, 2);
		precioDecimal = precioDecimal.replace(/,/g, '');

		if ($(this).text() == "" || $(this).text() == "." || $(this).text() == "-.") {
			$(this).text("0.00");
		}
		else {
			$(this).text(precioDecimal);
		}

		// $(this).text( text == "" || text == "." || text == "-."  ? "0.00" : decimal(text,2));

	})


	function numbersOnly(oToCheckField, oKeyEvent) {

		var s = String.fromCharCode(oKeyEvent.charCode);
		var containsDecimalPoint = /\./.test(oToCheckField.val());

		return oKeyEvent.charCode === 0 || /\d/.test(s) || /\./.test(s) && !containsDecimalPoint;
	}

	$(document).on('blur', '.edit_repuestos', function (e) {

		var element = $(this)[0].parentElement;
		var dts = $(element).find('td');
		var columnBlur = e.target.parentElement.cellIndex; //Column de celda
		var textBlur = columnBlur == 0 ? dts.eq(0).children().val().trim().toUpperCase() : $(this).text().trim().toUpperCase();
		var id_repuesto = $(element).attr('id');
		var tipo_servicio = $('#hidden_servicio_recibido').val().trim();

		// var precioDecimal = decimal(precio,2);
		// precioDecimal = precioDecimal.replace(/,/g, '');
		//var rowBlur = e.target.parentElement.rowIndex; //Column de celda

		// var columnBlur = $(this)[0].cellIndex;
		// console.log(textBlur);

		if (id_repuesto !== "") {

			var precio = dts.eq(4).text().trim();
			var cantidad = dts.eq(0).children([0]).val();

			if (textBlur !== textPublicRespuesto) {
				// console.log(precio);

				if (cantidad <= 0) {

					cargar_tabla_repuestos($('#text_otm_recibido').val());

				}
				// else if (columnBlur == 0) {
				// 	console.log(columnBlur);


				// }
				else {
					if (tipo_servicio == "GARANTIA" || tipo_servicio == "GARANTÍA") {

						if (precio == "" || precio == 0 || precio == 0.00) {

							precio = '0.00';
						}
						const datos = {
							id_repuesto: id_repuesto,
							otm: $('#text_otm_recibido').val(),
							cantidad: cantidad,
							serie_nueva: dts.eq(3).text().trim().toUpperCase(),
							serie_antigua: '',
							precio: precio
						};

						update_Partes(datos);
					}
					else {
						if (precio == "" || precio == 0 || precio == 0.00) {

							cargar_tabla_repuestos($('#text_otm_recibido').val());
						}
						else {
							const datos = {
								id_repuesto: id_repuesto,
								otm: $('#text_otm_recibido').val(),
								cantidad: cantidad,
								serie_nueva: dts.eq(3).text().trim().toUpperCase(),
								serie_antigua: '',
								precio: precio
							};

							update_Partes(datos);
						}
					}
				}
			}
		}
	})



	$(document).on('change', '.slc_unid_medida', function () {

		var element = $(this)[0].parentElement.parentElement
		var dts = $(element).find('td');
		var codigoText = dts.eq(6).text().trim().toUpperCase();


		if ($(this).val().toUpperCase() == 'ZZ') {

			if (codigoText == "") {

				var codigo = generarCodigoAuto($('.slc_servicio').val().trim().toUpperCase(), 4, 0);

				validarCodigoGenerado(codigo, function (data) {

					var existeCodigo = data;
					if (existeCodigo == true) {

						var codigo1 = randomCodigo(4, codigo);
						validarCodigoGenerado(codigo1, function (data1) {

							var existeCodigo = data1;
							if (existeCodigo == true) {

								var codigo2 = generarCodigoAuto(codigo, 4, 1);
								validarCodigoGenerado(codigo2, function (data2) {

									var existeCodigo = data2;
									if (existeCodigo == true) {

										var codigo3 = randomCodigo(4, codigo2);
										validarCodigoGenerado(codigo3, function (data3) {

											var existeCodigo = data3;
											if (existeCodigo == true) {

												dts.eq(5).text(randomCodigo(4));
											}
											else {
												dts.eq(5).text(codigo3);
											}
										})
									}
									else {
										dts.eq(5).text(codigo2);
									}
								})
							}
							else {
								dts.eq(5).text(codigo1);
							}
						})
					}
					else {
						dts.eq(5).text(codigo);
					}
				})
			}
		}
		else {
			dts.eq(5).text('');
		}
	})

	function validarCodigoGenerado(codigoValidar, callback) {

		$.post('../supportnext2021/guardar-servicio.php', { codigoValidar }, function (respuesta) {
			// console.log(respuesta);
			try {

				var datos = JSON.parse(respuesta);
				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else {
					callback(datos.success);
				}
			} catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}



	function randomCodigo(len, string) {

		// string = string || 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
		string = string || 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		// string = string;
		var randomString = '';
		for (var i = 0; i < len; i++) {
			var randomPoz = Math.floor(Math.random() * string.length);
			randomString += string.substring(randomPoz, randomPoz + 1);
		}
		return randomString;
	}


	$(document).on('blur', '.slc_servicio', function () {

		var servicio = $(this).val().trim().toUpperCase();

		if (servicio !== '') {
			obtenerDatosServicio(servicio, false);
		}
	})

	$(document).on('keyup', '.slc_servicio', function () {

		obtenerDatosServicio($(this).val().trim().toUpperCase(), false);

	})

	function obtenerDatosServicio(servicioIngresado, borrar) {

		$.post('../supportnext2021/guardar-servicio.php', { servicioIngresado }, function (respuesta) {
			console.log(respuesta);	
			try {

				var datos = JSON.parse(respuesta);
				var dts = $("#filas_repuestos").find("tr").last();

				if (datos.success == true) {

					$('.slc_unid_medida').val(datos.unidad_medida.trim());
					$(dts).children().eq(4).text(datos.precio);
					$(dts).children().eq(6).text(datos.codigo);
					// console.log(datos.codigo);
				}
				else if (datos.success == 1) {
					console.log('Error de consulta al obtener datos del servico !');
				}
				else if (datos.success == 2) {

					$('.slc_unid_medida').val('NIU');
					$(dts).children().eq(4).text('');
					$(dts).children().eq(6).text('');
					if (borrar == true) {
						$(dts).children().eq(4).text('');
					}

					console.log('No hay servicios con la descripción ingresada !');
				}

			} catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}

	$(document).on('click', '.btn_quitar_repuesto', function () {

		var element = $(this)[0].parentElement.parentElement;
		var id_repuesto = $(element).attr('id');
		// console.log(id_repuesto);

		if (id_repuesto == '') {

			$(this).closest("tr").remove();
			var filas = $("#tabla_repuestos tr").length;

			if (filas - 1 == 0) {

				ver_usuario(function (datos) {

					var eliminar_accesorio = datos.d_partes == "true" ? true : false;
					var editar_accesorio = datos.u_partes == "true" ? true : false;

					var editable = editar_accesorio == true ? "contenteditable" : "";
					var col_delete = eliminar_accesorio == true ?
						'<td class="align-middle p-0 px-1 m-0 col_delete_partes col_7"><a class="btn btn-danger btn-sm btn-group-sm fa fa-close btn_quitar_repuesto" href="#"></a></td>' : '';

					$(`<tr id="" class="text_sin_guardar">
					    <td class="align-middle p-0 m-0 text-center col_1"><input class="form-control text_sin_guardar cant_partes" type="number" min="1" max="100" value="1"></td>
						<td class="align-middle p-0 m-0 text-center col_3">
							<select disabled class="form-control slc_unid_medida text_sin_guardar">
								<option class="h6" value="">ELEGIR...</option>
								<option class="h6" value="NIU" selected>PRODUCTO</option>
								<option class="h6" value="ZZ">SERVICIO</option>
							</select>
						</td>
						<td class="align-middle desc_r p-0 m-0 text-left col_2">
							<select class="form-control w-100 slc_servicio"></select>
						</td>
						<td `+ editable + ` class="align-middle edit_repuestos p-0 px-1 m-0 text-uppercase text-left col_4"></td>
						<td `+ editable + ` maxlength="10" class="align-middle edit_repuestos p-0 px-1 m-0 text-right col_5"></td>
						<td class="align-middle p-0 px-1 m-0 text-right col_6"></td>
						<td class="align-middle p-0 px-1 m-0 text-uppercase text-center col_6"></td>`
						+ col_delete + `</tr>`)
						.appendTo($("#filas_repuestos"))
						.slideDown("slow", function () {
							cargar_slc_servicios();
						})

				})

			}
		}
		else {

			$.post('../supportnext2021/eliminar-repuesto.php', { id_repuesto: id_repuesto, otm: $('#text_otm_recibido').val() }, function (respuesta) {
				// console.log(respuesta);
				try {
					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else if (datos.success == true) {
						$('#text_costo').val(currency(datos.respuesta));
						cargar_tabla_repuestos($('#text_otm_recibido').val());
					}
					else if (datos.success == 1) {
						swal({
							type: 'error', title: 'Error al eliminar descripción del Servicio/ Accesorio cambiado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else {
						swal({
							type: 'error', title: 'Error desconocido al eliminar descripción del Servicio/ Accesorio cambiado !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				catch (e) {
					swal({
						type: 'error', title: e,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(e);
				}
			})
		}
	})


	$(document).on('click', '#btn_agregar_repuesto', function () {

		var dts = $("#filas_repuestos").find("tr").last();
		var childrens = $(dts).children().eq(2).children().length;
		var descripcion = childrens > 0 ? $(dts).children().eq(2).children().val().trim().toUpperCase() : $(dts).children().eq(2).text().trim().toUpperCase();
		var unidad = $(dts).children().eq(1).children().val().trim().toUpperCase();
		var precio = $(dts).children().eq(4).text().trim();
		var id_repuesto = $(dts).attr('id');
		// console.log(id_repuesto);

		if (id_repuesto == "") {
			swal({
				type: 'info', title: 'Guarde el último item agregado !',
				showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if (descripcion == "") {

			$(dts).children().eq(2).children().focus();

		}
		else if (unidad == "") {

			$(dts).children().eq(1).children().focus();

		}

		else {

			var col_delete = '';

			ver_usuario(function (datos) {

				var eliminar_accesorio = datos.d_partes == "true" ? true : false;
				var editar_accesorio = datos.u_partes == "true" ? true : false;

				var editable = editar_accesorio == true ? "contenteditable" : "";
				var col_delete = eliminar_accesorio == true ?
					'<td class="align-middle p-0 px-1 m-0 col_delete_partes col_7"><a class="btn btn-danger btn-sm btn-group-sm fa fa-close btn_quitar_repuesto" href="#"></a></td>' : '';

				$(`<tr id="" class="text_sin_guardar">
				    <td class="align-middle p-0 m-0 text-center col_1"><input class="form-control text_sin_guardar cant_partes" type="number" min="1" max="100" value="1"></td>
					<td class="align-middle p-0 m-0 text-center col_3">
						<select disabled class="form-control slc_unid_medida text_sin_guardar">
							<option class="h6" value="">ELEGIR...</option>
							<option class="h6" value="NIU" selected>PRODUCTO</option>
							<option class="h6" value="ZZ">SERVICIO</option>
						</select></td>
					<td class="align-middle desc_r p-0 m-0 text-left col_2">
						<select class="form-control w-100 slc_servicio"></select></td>
					
					<td `+ editable + ` class="align-middle edit_repuestos p-0 px-1 m-0 text-uppercase text-left col_4"></td>
					<td `+ editable + ` maxlength="10" class="align-middle edit_repuestos p-0 px-1 m-0 text-right col_5"></td>
					<td class="align-middle p-0 px-1 m-0 text-right col_6"></td>
					<td class="align-middle p-0 px-1 m-0 text-uppercase text-center col_6"></td>`
					+ col_delete + `</tr>`)
					.appendTo($("#filas_repuestos"))
					.slideDown("slow", function () {
						cargar_slc_servicios();
					})
			})

		}

	})



	$(document).on('click', '#btn_guardar_repuesto', function () {

		var dts = $("#filas_repuestos").find("tr").last();
		var id_repuesto = $(dts).attr('id');
		var tipo_servicio = $('#hidden_servicio_recibido').val().trim();
		// console.log(id_repuesto);

		if (id_repuesto == "") {

			var cantidad = $(dts).children().eq(0).children().val().trim();
			var descripcion = $(dts).children().eq(2).children().val().trim().toUpperCase();
			var unidad = $(dts).children().eq(1).children().val().trim().toUpperCase();
			var serie_nueva = $(dts).children().eq(3).text().trim().toUpperCase();
			var precio = $(dts).children().eq(4).text().trim();
			var codigo = $(dts).children().eq(6).text().trim();


			if (cantidad <= 0) {

				$(dts).children().eq(0).children().focus();

			}
			else if (descripcion == "") {

				$(dts).children().eq(2).children().focus();

			}
			else if (unidad == "") {

				$(dts).children().eq(1).children().focus();

			}
			else {

				if (tipo_servicio == "GARANTIA" || tipo_servicio == "GARANTÍA") {

					if (precio == "" || precio == 0 || precio == 0.00) {

						precio = '0.00';
					}

					const datos = {
						id_repuesto: id_repuesto,
						otm: $('#text_otm_recibido').val(),
						cantidad: cantidad,
						descripcion: descripcion,
						serie_nueva: serie_nueva,
						serie_antigua: '',
						precio: precio,
						unidad: unidad,
						codigo: codigo
					};

					update_Partes(datos);
				}
				else {
					if (precio == "" || precio == 0 || precio == 0.00) {

						$(dts).children().eq(4).focus();

					}
					else {

						const datos = {
							id_repuesto: id_repuesto,
							otm: $('#text_otm_recibido').val(),
							cantidad: cantidad,
							descripcion: descripcion,
							serie_nueva: serie_nueva,
							serie_antigua: '',
							precio: precio,
							unidad: unidad,
							codigo: codigo
						};

						update_Partes(datos);

					}
				}
			}
		}
	})


	// function validar_solucion(otm) {

	// 	$('#slc_stado_equipo').attr('disabled', false);

	// 	$.post('../supportnext2021/consulta-solucion.php', { otm }, function (respuesta) {

	// 		try {

	// 			//0 = ESTA SOLUCIONADO
	// 			//1 = ERROR DE CONSULTA
	// 			//2 = NO HAY STATUS
	// 			//3 = ESTA DIAGNOSTICADO
	// 			//4 = REALIZADO
	// 			//5 = ENTREGADO
	// 			//6 = EN VALIDACION
	// 			if (respuesta == 0) {
	// 				solucionado = true;
	// 				$('#slc_stado_equipo').attr('disabled', true);
	// 			}
	// 			else if (respuesta == 1) {
	// 				swal({
	// 					type: 'info', title: 'Error de consulta Solución !',
	// 					showConfirmButton: false, allowOutsideClick: true
	// 				})
	// 			}
	// 			else if (respuesta == 2) {
	// 				diagnosticado = false;
	// 				solucionado = false;

	// 			}
	// 			else if (respuesta == 3) {
	// 				diagnosticado = true;
	// 				solucionado = false;


	// 			}
	// 			else if (respuesta == 4) {
	// 				solucionado = true;
	// 				$('#slc_stado_equipo').attr('disabled', true);

	// 			}
	// 			else if (respuesta == 5) {
	// 				solucionado = true;
	// 				$('#slc_stado_equipo').attr('disabled', true);

	// 			}
	// 			else {
	// 				console.log('Respuesta de status solicitado no encontrado !')
	// 			}
	// 		}
	// 		catch (e) {
	// 			swal({
	// 				title: 'Error', text: respuesta, html: true,
	// 				showConfirmButton: false, allowOutsideClick: true
	// 			})
	// 			console.log(e);
	// 		}
	// 	})
	// }

	function tab_next(input) {

		var TabIndexActual = $('#' + input).attr('tabindex');
		// console.log(TabIndexActual);
		var TabIndexSiguiente = parseInt(TabIndexActual) + 1;
		var CampoSiguiente = $('[tabindex=' + TabIndexSiguiente + ']');

		if (CampoSiguiente.length > 0) {
			CampoSiguiente.focus();
			return false;
		}
		else {
			return false;
		}
	}

	$(document).on('click', '.btn_permiso_usuario', function () {


		var id_privilegio = $(this).attr('id-privilegio');
		$('#id_privilegio_text').val(id_privilegio);
		$('#id_privilegio_label').text(id_privilegio);
		limpiar_checkbox_privilegios();

		$.post("../supportnext2021/consulta-privilegios.php", { id_privilegio }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				console.log(datos)

				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {

					if (datos.registros > 0) {

						var permisos = datos.datos;

						$('#exampleModalLabel').text('[' + permisos.tipo_usuario + '] ');

						if (permisos.ver_ingreso == "true") {
							$('#check_ver_ingreso').bootstrapToggle('on');
						}

						if (permisos.ver_detalle == "true") {
							$('#check_ver_detalle').bootstrapToggle('on');
						}

						if (permisos.ver_cliente == "true") {
							$('#check_ver_cliente').bootstrapToggle('on');
						}

						if (permisos.ver_marca == "true") {
							$('#check_ver_marca').bootstrapToggle('on');
						}

						if (permisos.ver_equipo == "true") {
							$('#check_ver_equipo').bootstrapToggle('on');
						}

						if (permisos.ver_status == "true") {
							$('#check_ver_status').bootstrapToggle('on');
						}

						if (permisos.ver_usuario == "true") {
							$('#check_ver_usuario').bootstrapToggle('on');
						}

						if (permisos.ver_partes == "true") {
							$('#check_ver_partes').bootstrapToggle('on');
						}

						if (permisos.ver_tipo_usuario == "true") {
							$('#check_ver_tusuario').bootstrapToggle('on');
						}

						if (permisos.s_ingreso == "true") {
							$('#check_s_ingreso').bootstrapToggle('on');
						}

						if (permisos.s_detalle == "true") {
							$('#check_s_detalle').bootstrapToggle('on');
						}

						if (permisos.s_cliente == "true") {
							$('#check_s_cliente').bootstrapToggle('on');
						}

						if (permisos.s_marca == "true") {
							$('#check_s_marca').bootstrapToggle('on');
						}

						if (permisos.s_equipo == "true") {
							$('#check_s_equipo').bootstrapToggle('on');
						}

						if (permisos.s_status == "true") {
							$('#check_s_status').bootstrapToggle('on');
						}

						if (permisos.s_usuario == "true") {
							$('#check_s_usuario').bootstrapToggle('on');
						}

						if (permisos.s_partes == "true") {
							$('#check_s_partes').bootstrapToggle('on');
						}

						if (permisos.s_tipo_usuario == "true") {
							$('#check_s_tusuario').bootstrapToggle('on');
						}

						if (permisos.u_ingreso == "true") {
							$('#check_u_ingreso').bootstrapToggle('on');
						}

						if (permisos.u_detalle == "true") {
							$('#check_u_detalle').bootstrapToggle('on');
						}

						if (permisos.u_cliente == "true") {
							$('#check_u_cliente').bootstrapToggle('on');
						}

						if (permisos.u_marca == "true") {
							$('#check_u_marca').bootstrapToggle('on');
						}

						if (permisos.u_equipo == "true") {
							$('#check_u_equipo').bootstrapToggle('on');
						}

						if (permisos.u_status == "true") {
							$('#check_u_status').bootstrapToggle('on');
						}

						if (permisos.u_usuario == "true") {
							$('#check_u_usuario').bootstrapToggle('on');
						}

						if (permisos.u_partes == "true") {
							$('#check_u_partes').bootstrapToggle('on');
						}

						if (permisos.u_tipo_usuario == "true") {
							$('#check_u_tusuario').bootstrapToggle('on');
						}

						if (permisos.d_ingreso == "true") {

							if ($("#check_d_ingreso").attr("disabled")) {

								$("#check_d_ingreso").attr("disabled", false);
								$('#check_d_ingreso').bootstrapToggle('on');
								$("#check_d_ingreso").attr("disabled", true);

							}

							$('#check_d_ingreso').bootstrapToggle('on');
						}

						if (permisos.d_detalle == "true") {
							$('#check_d_detalle').bootstrapToggle('on');
						}

						if (permisos.d_cliente == "true") {
							$('#check_d_cliente').bootstrapToggle('on');
						}

						if (permisos.d_marca == "true") {
							$('#check_d_marca').bootstrapToggle('on');
						}

						if (permisos.d_equipo == "true") {
							$('#check_d_equipo').bootstrapToggle('on');
						}

						if (permisos.d_status == "true") {
							$('#check_d_status').bootstrapToggle('on');
						}

						if (permisos.d_usuario == "true") {
							$('#check_d_usuario').bootstrapToggle('on');
						}

						if (permisos.d_partes == "true") {
							$('#check_d_partes').bootstrapToggle('on');
						}

						if (permisos.d_tipo_usuario == "true") {
							$('#check_d_tusuario').bootstrapToggle('on');
						}

						if (permisos.ver_comprobantes == "true") {
							$('#check_ver_comprobante').bootstrapToggle('on');
						}

						if (permisos.ver_regularizar == "true") {
							$('#check_ver_regularizar').bootstrapToggle('on');
						}

						if (permisos.ver_servicios == "true") {
							$('#check_ver_servicios').bootstrapToggle('on');
						}

						if (permisos.s_servicios == "true") {
							$('#check_s_servicios').bootstrapToggle('on');
						}

						if (permisos.u_servicios == "true") {
							$('#check_u_servicios').bootstrapToggle('on');
						}

						if (permisos.d_servicios == "true") {
							$('#check_d_servicios').bootstrapToggle('on');
						}

						if (permisos.ver_cuestionario == "true") {
							$('#check_ver_cuestionario').bootstrapToggle('on');
						}

						if (permisos.ver_cotizacion == "true") {
							$('#check_ver_cotizacion').bootstrapToggle('on');
						}

					}

					$("#modal_privilegios").modal("show");

				}
				else {

					swal({
						type: 'error', title: 'Respuesta', text: datos.mensaje,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			else {
				console.log(respuesta);
			}
		})
	});

	function limpiar_checkbox_privilegios() {

		$("#tabla_privilegios").find("input[type=checkbox]").each(function () {

			$(this).bootstrapToggle('off');

		})
	}


	$(document).on('click', '#btn_save_privilegio', function () {

		recorrer_table_privilegios($('#id_privilegio_text').val().trim());

	})


	function recorrer_table_privilegios(id_usuario) {

		var json = [];
		json.push(id_usuario);

		$("#tabla_privilegios").find("input[type=checkbox]").each(function () {
			// console.log($(this).attr('id'));
			json.push($(this).is(':checked'));

		});

		// console.log(json);

		if (json.length > 0) {

			$.post("../supportnext2021/guardar-privilegios.php", { json: JSON.stringify(json), id_usuario: id_usuario }, function (respuesta) {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {

						window.location = "../next/index.php";

					}
					else if (datos.success == true) {

						swal({
							type: 'success', title: 'Registrado', text: datos.mensaje,
							showConfirmButton: false, timer: 1500
						})

						ver_usuario(function (datos) {

							// console.log(datos);

							var mostrar_clientes = datos.ver_cliente == "true" ? true : false;
							var mostrar_comprobantes = datos.ver_comprobantes == "true" ? true : false;
							var mostrar_equipo = datos.ver_equipo == "true" ? true : false;
							var mostrar_ingreso = datos.ver_ingreso == "true" ? true : false;
							var mostrar_marca = datos.ver_marca == "true" ? true : false;
							var mostrar_partes = datos.ver_partes == "true" ? true : false;
							var mostrar_regular = datos.ver_regularizar == "true" ? true : false;
							var mostrar_servicios = datos.ver_servicios == "true" ? true : false;
							var mostrar_status = datos.ver_status == "true" ? true : false;
							var mostrar_tipo = datos.ver_tipo_usuario == "true" ? true : false;
							var mostrar_usuario = datos.ver_usuario == "true" ? true : false;
							var registrar_ingreso = datos.s_ingreso == "true" ? true : false;
							var mostrar_reportes = datos.ver_comprobantes == "true" ? true : false;
							var mostrar_cuestionario = datos.ver_cuestionario == "true" ? true : false;
							var mostrar_cotizacion = datos.ver_cotizacion == "true" ? true : false;


							var resultados = [mostrar_clientes, mostrar_equipo,
								mostrar_marca, mostrar_status,
								mostrar_usuario, mostrar_tipo,
								mostrar_servicios];

							var resultadosST = [registrar_ingreso, mostrar_ingreso,
								mostrar_comprobantes, mostrar_regular,
								mostrar_reportes];

							var resultadosNU = [mostrar_cuestionario, mostrar_cotizacion];

							var administrar_bd = ["#ir_clientes_form", "#ir_equipos_form",
								"#ir_marcas_form", "#ir_status_form",
								"#ir_usuarios_form", "#ir_tipo_usuarios_form",
								"#ir_servicios_form"];

							var administrar_bd1 = ["#registrar_ingreso", "#vista_general_ingresos",
								"#doc_soporte", "#regular_comprobantes",
								"#reportes_soporte"];

							var administrar_bdNU = ["#cuestionario_next", "#ir_cuestionario_general_next"];

							$(administrar_bd1).each(function (index, el) {

								if (resultadosST[index] == true) { $(el).show(); } else { $(el).hide(); }

							});

							$(administrar_bd).each(function (index, el) {

								var item = $(el).parents(".item_features");

								if (resultados[index] == true) { $(item).show(); } else { $(item).hide(); }

							});

							$(administrar_bdNU).each(function (index, el) {

								if (resultadosNU[index] == true) { $(el).show(); } else { $(el).css("display", "none"); }
							});

							paginationTipoUsuario(1);

						})

					}
					else {

						swal({
							type: 'error', title: 'Respuesta', text: datos.mensaje,
							showConfirmButton: false, allowOutsideClick: true
						})

					}
				}
				else {
					console.log(respuesta);
				}
			})
		}
	}

	function obtenerPagina(idElement) {

		var pagina = 1;

		$('#' + idElement + ' li').each(function () {

			if ($(this).hasClass('active')) {

				pagina = $(this).text()

			}
		});

		return pagina;

	}


	function autocompletar_datos_serie(serie) {

		if (serie.trim() !== '') {
			$.post('../supportnext2021/consulta-modelo.php', { serie: serie.trim() }, function (respuesta) {

				try {
					var datos = JSON.parse(respuesta)[0];
					if (datos.success == true) {
						$("#equipo_text").val(datos.equipo);
						$("#marca_equipo_text").val(datos.marca);
						$("#ingreso_modelo_text").val(datos.modelo);
					}
					else if (datos.success == 1) {
						swal({
							type: 'info', title: 'Error al ejecutar consulta de sugerencias de Serie !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
					else if (datos.success == 2) {
						console.log("La serie no contiene datos");
					}
					else {
						swal({
							type: 'info', title: 'Error no identificado al cargar sugerencias de Serie !',
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				catch (e) {
					swal({
						type: 'error', title: e,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(e);
				}
			})
		}
		else {
			console.log("la serie está vacia");
		}
	}


	$(document).on('click', '#btn_print_ingreso', function () {
		var otm = $('#text_otm_recibido').val();
		window.open('../supportnext2021/imprimir-ingreso.php?otm=' + otm);
	})

	$(document).on('click', '.btn_quitarItem_imprimir', function () {

		var filas = $("#filas_documentos tr").length;

		if (filas > 1) {
			$(this).closest("tr").remove();
			calcular_datos();
		}
	})


	$(document).on('click', '#btn_documento_electronico', function () {

		var filas = 0;

		$("#filas_repuestos tr").each(function () {

			var idItem = $(this).attr('id');
			if (idItem !== "") {
				filas++;
			}
		})
		// console.log(filas);

		var dni_ruc = $('#text_dni_recibido').val().trim();
		var direccion = $('#text_direccion_recibido').val().trim();
		var otm = $('#text_otm_recibido').val();
		var tipo_documento = "";
		var time = horaHoy();
		var date = fechaHoy();
		$('#otm_encabezado_impresion').text("[" + otm + "]");
		$('#fecha_emision_imprimir').val(date);
		$('#hora_emision_imprimir').val(time);
		$('#estado_cliente_imprimir').val('');
		$('#condicion_cliente_imprimir').val('');

		if (dni_ruc.trim().length == 11) {
			tipo_documento = "01";
		}
		else if (dni_ruc.trim().length == 8) {
			tipo_documento = "03";
		}

		$('#slc_tipo_documento').val(tipo_documento);
		$('#tipo_doc_imprimir').text($("#slc_tipo_documento option:selected").text() + ' ELECTRÓNICA');
		var codTipoDoc = $('#slc_tipo_documento').val();
		// console.log(codTipoDoc);

		$.post('../supportnext2021/consulta-documentacion.php', { otm: otm, codTipoDocumento: codTipoDoc }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					var doc_serie = datos.serie_completa;
					var estado = datos.estado;

					$('#serie_imprimir_text').text(datos.serie_completa);
					$("#serie_imprimir").val(datos.serie_completa);

					$('#tipo_doc_imprimir').text(datos.documento + ' ELECTRÓNICA');

					$("#slc_tipo_documento").val(datos.codigo_documento);
					$("#slc_tipo_documento").attr('disabled', true);

					$("#doc_cliente_imprimir").val(datos.documento_cliente);
					$("#doc_cliente_imprimir").attr('disabled', true);

					$("#nombre_cliente_imprimir").val(datos.cliente);

					$('#direccion_cliente_imprimir').val(datos.direccion_cliente);
					$('#direccion_cliente_imprimir').attr('disabled', true);

					$("#fecha_emision_imprimir").val(datos.fecha);
					$("#hora_emision_imprimir").val(datos.hora);

					$("#btn_buscarClienteFactura").addClass('disabled');
					$("#btn_registrar_venta").addClass('disabled');
					$("#btn_imprimir_boleta").removeClass('disabled');

					$("#btn_imprimir_ticket").addClass('disabled');

					$("#exonerado_imprimir").text(datos.exonerado);
					$("#gravado_imprimir").text(datos.gravado);
					$("#importe_total_imprimir").text(datos.importe_total);
					$("#igv_imprimir").text(datos.total_igv);
					$("#otros_cargos_imprimir").text(datos.otros_cargos);

					cargar_detalle_documentacion(datos.serie_completa, 'filas_documentos');
					$("#modal_impresion").modal("show");

				}
				else if (datos.success == 2) {

					var serie_completa = datos.serie_completa;

					$.post('../supportnext2021/consulta-ingresos.php', { otm }, function (respuesta) {

						if (checkJSON(respuesta)) {

							var datos = JSON.parse(respuesta);

							if (datos.success == 3) {

								if (filas == 0) {
									swal({
										type: 'info', title: 'Sin items para generar comprobante !',
										showConfirmButton: false, allowOutsideClick: true,
									})
								}
								else {

									obtenerItemsBoleta(otm);

									$('#serie_imprimir_text').text(serie_completa);
									$("#serie_imprimir").val(serie_completa);
									$('#direccion_cliente_imprimir').val(direccion);

									$("#btn_buscarClienteFactura").removeClass('disabled');
									$("#btn_registrar_venta").removeClass('disabled');

									$(".col_delete_Factura").show();
									$("#btn_imprimir_boleta").addClass('disabled');

									$("#modal_impresion").modal("show");
								}
							}
							else {
								swal({
									type: 'info', title: 'Equipo no está "REALIZADO" para generar documento !',
									showConfirmButton: false, allowOutsideClick: true
								})
							}
						}
						else {
							swal({
								type: 'error', title: respuesta,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(respuesta);
						}
					})
				}
			}
			else {

				console.log(respuesta);

			}
		});
	})


	function extraerSerieDoc(otm, codigoDoc, callback) {

		if (otm.trim() !== '') {

			$.post('../supportnext2021/consulta-documentacion.php', { otm: otm, codTipoDocumento: codigoDoc }, function (respuesta) {

				try {

					if (checkJSON(respuesta)) {

						var datos = JSON.parse(respuesta);
						console.log(datos);

						if (datos.success == "login") {
							window.location = "../next/index.php";
						}
						if (datos.success == true) {
							//SERIE EXISTENTE
							callback(datos.serie_completa);
						}
						else if (datos.success == 2) {
							//SERIE NUEVA
							callback(datos.serie_completa);
						}
						else if (datos.success == 1) {
							swal({
								type: 'info', title: 'Error al extraer Serie de Documento !',
								showConfirmButton: false, allowOutsideClick: true
							})
						}
					}
					else {
						console.log(respuesta);
					}
				}
				catch (e) {
					swal({
						title: 'Error', text: respuesta, timer: 3000, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			})
		}
	};

	function obtenerItemsBoleta(otmItems) {

		$.post('../supportnext2021/consulta-repuestos.php', { otmItems }, function (respuesta) {
			// console.log(respuesta);
			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				// console.log(datos);
				if (datos.success == true) {
					$('#filas_documentos').html(datos.tabla);
					calcular_datos();
				}
			}
			else {

				console.log(respuesta);
			}
		})
	}


	$(document).on('click', '#btn_registrar_venta', function (e) {

		var jsonDetalle = [];
		var textLength = $('#doc_cliente_imprimir').val().trim().length;
		var codigoDocCLiente = "0";
		var otm = $('#text_otm_recibido').val().trim();
		var importeTotal = $('#importe_total_imprimir').text().trim();
		var codDocumento = $('#slc_tipo_documento').val().trim();
		var nombresCliente = $('#nombre_cliente_imprimir').val().trim().toUpperCase();
		var dir_temporal = $("#direccion_cliente_imprimir").val().trim().toUpperCase();

		var tributo = $("#slc_tipo_tributo option:selected").attr('name'); //EXO IGV
		var nombreTributo = $("#slc_tipo_tributo option:selected").attr('nameCode'); //VAT
		var codTributo = $("#slc_tipo_tributo option:selected").attr('codigo'); //1000 9997
		var abrevTributo = $("#slc_tipo_tributo").val(); //E S

		codigoDocCLiente = textLength == 8 ? "1" : "6"; //DNI: 1 - RUC: 6

		var contador = 1;
		var igv = $("#slc_tipo_tributo").val() == "E" ? 0 : '18';
		var serieCompleta = $('#serie_imprimir').val().trim();
		var serie = serieCompleta.substr(0, 4);
		var numeroComprobante = serieCompleta.substr(-8);
		// console.log(serie + "-" + numeroComprobante);

		var fecha = fechaHoy();
		var hora = horaHoy();

		var json = {
			rucEmisor: rucEmisionElectronica,
			cliente: $('#doc_cliente_imprimir').val().trim(),
			// nombresCliente : nombresCliente,
			// direccionCliente : $('#direccion_cliente_imprimir').val().trim().toUpperCase(),
			codDocumentoIdentidad: codigoDocCLiente,
			moneda: $('#slc_tipo_moneda').val(),
			codDocumento: codDocumento,
			documento: $("#slc_tipo_documento option:selected").text(),
			tipoPago: $('#slc_tipo_pago').val(),
			igv: igv,
			importeTotal: importeTotal,
			totalIgv: $('#igv_imprimir').text(),
			gravado: $('#gravado_imprimir').text(),
			exonerado: $('#exonerado_imprimir').text(),
			otrosCargos: $('#otros_cargos_imprimir').text(),
			descuentosTotal: 0,
			serieCompleta: serieCompleta,
			serie: serie,
			numeroComprobante: numeroComprobante,
			fecha: fecha + " " + hora,
			hora: hora,
			referencia: otm,
			tributo: tributo,
			nombreTributo: nombreTributo,
			codTributo: codTributo,
			abrevTributo: abrevTributo

		}


		$("#filas_documentos tr").each(function () {
			var item = {};
			var dts = $(this).find('td');
			item.item = contador;
			item.serie = serieCompleta;
			item.codigo_producto = dts.eq(0).text();
			item.cantidad = dts.eq(1).text();
			item.descripcion = dts.eq(2).text();
			item.unid_medida = dts.eq(3).children([0]).val();
			item.precio = dts.eq(4).text();
			item.importe = dts.eq(5).text();
			item.igvItem = 0; //IGV solamente del producto unitario en caso de facturar con IGV
			item.tributo = tributo;
			item.nombreTributo = nombreTributo;
			item.codTributo = codTributo;
			item.abrevTributo = 'S';  // E Exento de impuestos(impuestos no son aplicables).  S Tarifa estándar(la tarifa estándar).
			item.moneda = $('#slc_tipo_moneda').val();
			item.percent = 18;
			item.codAfectIgvProducto = '20';	//Exonerado - Operación Onerosa '21' Exonerado – Transferencia Gratuita
			item.codProducto = '01';	//Precio unitario (incluye el IGV) '02'Valor referencial unitario en operaciones no onerosas
			// importeTotal = (parseFloat(importeTotal) + parseFloat(importeItem)).toFixed(2);

			if (item.unid_medida == "") {

				setTimeout(function () {

					$('#alert_modalBoleta').fadeOut(500);

				}, 3500);

				$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Seleccione Unidad de Medida del Item').fadeIn(200);
			}
			else {

				jsonDetalle.push(item);
				contador++;
			}
		});

		json.detalle_documento = JSON.stringify(jsonDetalle);

		if (jsonDetalle.length == 0) {

			setTimeout(function () {

				$('#alert_modalBoleta').fadeOut(500);

			}, 3500);

			$('#doc_cliente_imprimir').focus();
			$('#alert_modalBoleta').html('<i class="fa fa-info"></i>No existem items para emitir Comprobante Electrónico !').fadeIn(200);

		}
		else if (importeTotal == '0' || importeTotal == '0.00') {

			setTimeout(function () {

				$('#alert_modalBoleta').fadeOut(500);

			}, 3500);

			$('#alert_modalBoleta').html('<i class="fa fa-info"></i>No puede emitir Comprobante Electrónico con valor S/. ' + importeTotal).fadeIn(200);

		}
		else if ($('#doc_cliente_imprimir').val().trim() == "" || $('#doc_cliente_imprimir').val().trim() == "********") {

			setTimeout(function () {

				$('#alert_modalBoleta').fadeOut(500);

			}, 3500);

			$('#doc_cliente_imprimir').focus();
			$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Documento del Cliente no válido').fadeIn(200);

		}
		else if (codDocumento == "01" && textLength < 11) {

			setTimeout(function () {

				$('#alert_modalBoleta').fadeOut(500);

			}, 3500);

			$('#doc_cliente_imprimir').focus();
			$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Documento del Cliente no válido para generar Factura').fadeIn(200);

		}
		else if (textLength == 8 || textLength == 11) {

			var inputsForm = ["#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#estado_cliente_imprimir", "#condicion_cliente_imprimir"];

			if (textLength == 8) {

				extraer_cliente_DB_callback($('#doc_cliente_imprimir').val().trim(), inputsForm, function (dt) {

					if (dt.success == true) {

						if (dt.direccion == "" || dt.direccion == undefined || dt.direccion == null) {
							$("#direccion_cliente_imprimir").val(dir_temporal);
						}

						if (dt.nombre_cliente == "") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#direccion_cliente_imprimir').focus();
							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Nombres del Cliente vacios !').fadeIn(200);

						}
						else if (dt.direccion == "") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#direccion_cliente_imprimir').focus();
							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Ingrese la dirección de Cliente !').fadeIn(200);

						}
						else {

							json.nombresCliente = dt.nombres;
							json.direccionCliente = dt.direccion;

							validar_pendientes_sunat(function (data) {

								if (data) {

									// console.log(json);
									guardar_documentoElectronico(json);

								}
								else {

									setTimeout(function () {

										$('#alert_modalBoleta').fadeOut(500);

									}, 3500);

									$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Existen Comprobantes Electrónicos pendientes por enviar a SUNAT, emitir Comprobantes pendientes ').fadeIn(200);

								}
							});
						}

					}
					else {

						extraer_cliente_callback($('#doc_cliente_imprimir').val().trim(), inputsForm, function (data) {

							if (data.success == true) {

								if ($("#direccion_cliente_imprimir").val().trim() == "") {
									$("#direccion_cliente_imprimir").val(dir_temporal);
								}

								if (data.nombre_cliente == "") {

									setTimeout(function () {

										$('#alert_modalBoleta').fadeOut(500);

									}, 3500);

									$('#direccion_cliente_imprimir').focus();
									$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Nombres del Cliente vacios !').fadeIn(200);

								}
								else if ($('#direccion_cliente_imprimir').val().trim() == "") {

									setTimeout(function () {

										$('#alert_modalBoleta').fadeOut(500);

									}, 3500);

									$('#direccion_cliente_imprimir').focus();
									$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Ingrese la dirección de Cliente !').fadeIn(200);

								}
								else {

									json.nombresCliente = data.nombre_cliente;
									json.direccionCliente = $('#direccion_cliente_imprimir').val().trim().toUpperCase();

									validar_pendientes_sunat(function (data) {

										if (data) {

											// console.log(json);
											guardar_documentoElectronico(json);

										}
										else {

											setTimeout(function () {

												$('#alert_modalBoleta').fadeOut(500);

											}, 3500);

											$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Existen Comprobantes Electrónicos pendientes por enviar a SUNAT, emitir Comprobantes pendientes ').fadeIn(200);

										}
									});
								}
							}
							else {

								setTimeout(function () {

									$('#alert_modalBoleta').fadeOut(500);

								}, 3500);

								$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Nombres del Cliente no encontrado, intente nuevamente').fadeIn(200);

							}
						})
					}
				})
			}
			else {

				extraer_cliente_callback($('#doc_cliente_imprimir').val().trim(), inputsForm, function (data) {

					if (data.success == true) {

						if (data.direccion == "" || data.direccion == undefined || data.direccion == null) {

							$("#direccion_cliente_imprimir").val(dir_temporal);
						}

						if (data.nombre_cliente == "") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#direccion_cliente_imprimir').focus();
							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Nombres del Cliente vacios !').fadeIn(200);

						}
						else if ($('#direccion_cliente_imprimir').val().trim() == "") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#direccion_cliente_imprimir').focus();
							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Ingrese la dirección de Cliente !').fadeIn(200);
						}
						else if (data.estado !== "ACTIVO") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>El estado del cliente se encuentra "' + data.estado + '"').fadeIn(200);
						}
						else if (data.condicion !== "HABIDO") {

							setTimeout(function () {

								$('#alert_modalBoleta').fadeOut(500);

							}, 3500);

							$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Condición del cliente se encuentra "' + data.condicion + '"').fadeIn(200);
						}
						else {

							json.nombresCliente = data.nombre_cliente;
							json.direccionCliente = $("#direccion_cliente_imprimir").val().trim().toUpperCase();

							validar_pendientes_sunat(function (data) {

								if (data) {

									// console.log(json);
									guardar_documentoElectronico(json);

								}
								else {

									setTimeout(function () {

										$('#alert_modalBoleta').fadeOut(500);

									}, 3500);

									$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Existen Comprobantes Electrónicos pendientes por enviar a SUNAT, emitir Comprobantes pendientes ').fadeIn(200);

								}
							});
						}

					}
					else {

						setTimeout(function () {

							$('#alert_modalBoleta').fadeOut(500);

						}, 3500);

						$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Nombres del Cliente no encontrado, intente nuevamente').fadeIn(200);

					}
				})

			}
		}
		else {

			setTimeout(function () {

				$('#alert_modalBoleta').fadeOut(500);

			}, 3500);

			$('#doc_cliente_imprimir').focus();
			$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Documento del Cliente no válido').fadeIn(200);

		}

		e.preventDefault();
	})


	function validar_pendientes_sunat(callback) {

		$.post('../supportnext2021/consulta-pendientes-sunat.php', function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				callback(datos.success);
				// console.log(datos.success);
			}
			else {
				swal({
					title: 'Error', text: respuesta, timer: 3000, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	}

	function guardar_documentoElectronico(json) {

		$.post('../supportnext2021/guardar-documento.php', json, function (respuesta) {

			try {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);
					// console.log(datos);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					if (datos.success == true) {

						$(".ui-menu-item").hide();

						$("#btn_buscarClienteFactura").addClass('disabled');
						$("#btn_registrar_venta").addClass('disabled');
						$("#btn_imprimir_ticket").addClass('disabled');
						$("#slc_tipo_documento").attr('disabled', true);
						$("#doc_cliente_imprimir").attr('disabled', true);
						$("#direccion_cliente_imprimir").attr('disabled', true);
						$("#btn_imprimir_boleta").removeClass('disabled');

						cargar_detalle_documentacion(datos.serie, 'filas_documentos');
						crear_xml_documento(json, null);

						setTimeout(function () {
							window.open('../supportnext2021/imprimir-ticket.php?serie=' + datos.serie);
						}, 900);

						swal({
							type: 'success', title: 'Documento registrado correctamente', timer: 800,
							showConfirmButton: false, allowOutsideClick: true
						})

					}
					else {

						$('#alert_modalBoleta').html('<i class="fa fa-info"></i>' + respuesta).fadeIn(200);
					}
				}
				else {
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, timer: 3000, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	}


	function guardar_ticket_automatico() {

		var costo = $('#text_costo').val().trim();
		var importeTotal = costo.replace(/,/g, '');
		importeTotal = importeTotal.replace("S/", "");

		var datos = {
			rucEmisor: rucEmisionElectronica,
			cliente: $('#text_dni_recibido').val().trim(),
			nombresCliente: $('#text_cliente_recibido').val().trim(),
			direccionCliente: $('#text_direccion_recibido').val().trim(),
			moneda: 'PEN',
			codDocumento: 'TV',
			documento: 'TICKET DE VENTA',
			tipoPago: $('#slc_tipo_pago').val(),
			importeTotal: importeTotal.trim(),
			referencia: $('#text_otm_recibido').val().trim()
		}
		// console.log(datos);

		$.post('../supportnext2021/guardar-ticket.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				// console.log(datos.serie);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}

			}
			else {
				console.log(respuesta)
			}
		})
	}


	$(document).on('click', '#btn_imprimir_ticket', function (e) {

		var importeTotal = $('#importe_total_imprimir').text().trim();
		// var importeTotal = costo.replace(/,/g, '');
		// importeTotal = importeTotal.replace("S/", "");

		var datos = {
			rucEmisorTV: rucEmisionElectronica,
			clienteTV: $('#doc_cliente_imprimir').val().trim(),
			nombresClienteTV: $('#nombre_cliente_imprimir').val().trim(),
			direccionClienteTV: $('#direccion_cliente_imprimir').val().trim(),
			monedaTV: 'PEN',
			codDocumentoTV: 'TV',
			documentoTV: 'TICKET DE VENTA',
			tipoPagoTV: $('#slc_tipo_pago').val(),
			importeTotalTV: importeTotal.trim(),
			referenciaTV: $('#text_otm_recibido').val().trim()
		}

		$.post('../supportnext2021/guardar-ticket.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {
					// swal.close();
					$('#alert_modalBoleta').fadeOut(0);
					window.open('../supportnext2021/imprimir-ticket.php?serie=' + datos.serie);
				}
				else if (datos.success == 2) {

					$('#alert_modalBoleta').fadeOut(0);
					window.open('../supportnext2021/imprimir-ticket.php?serie=' + datos.serie);
				}
				else {

					$('#alert_modalBoleta').html('<i class="fa fa-info"></i>Error desconocido al guardar documento electrónico !').fadeIn(0);

				}
			}
			else {
				console.log(respuesta);
			}
		})

		e.preventDefault();
	})


	function fechaHoy() {
		var dt = new Date();
		var date = dt.getFullYear() + "-" + (dt.getMonth() + 1) + "-" + dt.getDate();
		return date;
	}

	function horaHoy() {
		var dt = new Date();
		var time = dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();
		return time;
	}
	$(document).on('change', '#cantidad_imprimir', function () {
		calcular_datos();
	})

	$(document).on('change', '#slc_tipo_tributo', function () {
		calcular_datos();
	})

	$(document).on('change', '#slc_tipo_documento', function () {

		$('#tipo_doc_imprimir').text($("#slc_tipo_documento option:selected").text() + ' ELECTRÓNICA');

		extraerSerieDoc($('#text_otm_recibido').val(), $(this).val(), function (data) {
			var serie = data;
			$('#serie_imprimir_text').text(serie);
			$("#serie_imprimir").val(serie);
		});
	})

	$(document).on('click', '#btn_buscarClienteFactura', function (e) {

		var dni = $('#doc_cliente_imprimir').val().trim();
		var inputsFormDB = ["#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#_", "#_"];
		var inputsForm = ["#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#estado_cliente_imprimir", "#condicion_cliente_imprimir"];

		$("#nombre_cliente_imprimir", "#direccion_cliente_imprimir", "#estado_cliente_imprimir", "#condicion_cliente_imprimir").val('');

		if (dni == "" || dni == "********" || dni == "00000000" || dni == "00000000000") {

			$('#doc_cliente_imprimir').focus();

		}
		else if (dni.length == 8 || dni.length == 11) {

			extraer_cliente_DB_callback(dni, inputsFormDB, function (dt) {

				if (dt.success !== true) {

					extraer_cliente_callback(dni, inputsForm, function (data) {

					})
				}
			})

		}
		else {

			swal({
				type: 'info', title: 'Longitud de carácteres inválidos del N° Documento !',
				showConfirmButton: false, allowOutsideClick: true, timer: 1000
			})
		}

		e.preventDefault();
	})

	// $(document).on('keyup','#doc_cliente_imprimir',function (e){ 
	// 	if(e.key === "Backspace") { 
	// 	}
	// });


	$(document).on('click', '.btn_imprimir_documento', function () {
		var tipo_impresion = $(this).attr("data");
		var serie = $('#serie_imprimir').val();
		// console.log(serie);

		if (tipo_impresion == 'ticket') {
			window.open('../supportnext2021/imprimir-ticket.php?serie=' + serie);
		}
		else if (tipo_impresion == 'a4') {
			window.open('../supportnext2021/imprimir-documentoA4.php?serie=' + serie);
		}
	})


	function calcular_datos() {

		var cantidad = 0;
		var precioItem = (0.00);
		var importeItem = (0.00);
		var importeTotal = (0.00);

		$('#filas_documentos tr').each(function () {
			var dts = $(this).find('td');
			cantidad = dts.eq(1).text();
			precioItem = dts.eq(4).text();
			importeItem = dts.eq(5).text();
			importeTotal = (parseFloat(importeTotal) + parseFloat(importeItem)).toFixed(2);
			// console.log(importeTotal);
		});

		var tipoTributo = $("#slc_tipo_tributo").val();

		if (tipoTributo == "E") {
			$('#gravado_imprimir').text((0.00).toFixed(2));
			$('#exonerado_imprimir').text(importeTotal);
			$('#igv_imprimir').text((0.00).toFixed(2));
			$('#importe_total_imprimir').text(importeTotal);
		}
		else if (tipoTributo == "S") {
			var igv = (importeTotal * 0.18).toFixed(2);
			var gravado = (parseFloat(importeTotal) - parseFloat(igv)).toFixed(2);
			$('#gravado_imprimir').text(gravado);
			$('#exonerado_imprimir').text((0.00).toFixed(2));
			$('#igv_imprimir').text(igv);
			$('#importe_total_imprimir').text(importeTotal);
		}
	}


	function crear_xml_documento(json, enviar_file) {

		$.post('../facturacion/crear-xml-electronico.php', json, function (respuesta) {

			try {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					if (enviar_file !== null) {
						// console.log(datos.filename+'.zip');
						enviarFilenameSunat(datos.filename);
					}
					// console.log('XML Generado correctamente');
					// cargar_detalle_documentacion(json.serieCompleta,'filas_documentos');
				}
				else {
					$(".ui-menu-item").hide();
					swal({
						type: 'error', title: 'Error al generar archivo XML !',
						showConfirmButton: false, allowOutsideClick: true, timer: 800
					})
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, timer: 3000, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	}

	function cargar_detalle_documentacion(serie, idTabla) {

		$.post('../supportnext2021/detalle-documentacion.php', { serie }, function (respuesta) {

			// console.log(respuesta);

			try {

				var datos = JSON.parse(respuesta);
				// console.log(datos);

				if (datos.success == true) {

					$('#' + idTabla).html(datos.tabla);
					$(".col_delete_Factura").hide();
				}
				else if (datos.success == 2) {

					$('#' + idTabla).html(datos.tabla);
					$(".col_delete_Factura").hide();
					console.log("no hay Items de este documento");
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}


	function paginationDocumentacion(partida) {

		$.post('../supportnext2021/paginacion-documentacion.php', { partida }, function (respuesta) {

			try {
				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else {
						$('#paginationDocumentacion').html(datos.lista).fadeOut(0).fadeIn(200);
						$('#tabla_documentacion').html(datos.tabla).fadeOut(0).fadeIn(200);

					}
				}
				else {
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}


	$(document).on('click', '.btn_enviar_sunat', function () {

		var element = $(this)[0].parentElement.parentElement;
		var filename = $(element).attr('id');
		var serie_completa = filename.substr(filename.length - 13, 13);
		// console.log(filename);

		$.post('../facturacion/validar-xml.php', { filename }, function (respuesta) {

			console.log(respuesta);

			try {

				var datos = JSON.parse(respuesta);
				console.log(datos);

				if (datos.success == true) {

					swal({
						type: 'success', title: datos.Resultado, timer: 1500,
						showConfirmButton: false, allowOutsideClick: true
					})
					// cargar_tabla_documentacion();
					paginationDocumentacion(1);
				}
				else if (datos.success == 3) {

					var json = { serieCompleta: serie_completa }
					crear_xml_documento(json, true);

				}
				else {
					// cargar_tabla_documentacion();
					paginationDocumentacion(1);
				}
			}
			catch (e) {
				swal({
					title: "Error", text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	});


	function enviarFilenameSunat(filename) {

		$.post('../facturacion/validar-xml.php', { filename }, function (respuesta) {

			try {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);
					console.log(datos);

					if (datos.success == true) {

						swal({
							type: 'success', title: datos.Resultado, timer: 1500,
							showConfirmButton: false, allowOutsideClick: true
						})
						paginationDocumentacion(1);
					}
					else {
						swal({
							type: 'success', title: datos.Resultado, timer: 1500,
							showConfirmButton: false, allowOutsideClick: true
						})
						console.log(respuesta);
					}
				}
				else {
					swal({
						title: 'Respuesta', text: respuesta, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					title: "Error", text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	}


	$(document).on('click', '.btn_ticket_documentacion', function () {

		var element = $(this)[0];
		var input = $(element).attr('data');
		var serie = "";

		if (input == "0") {
			var atributo = $(this)[0].parentElement.parentElement;
			var id = $(atributo).attr('id');
			serie = id.substr(id.length - 11, 11);
			console.log(serie);
		}
		else if (input == "1") {
			var atributo = $(element)[0].parentElement.parentElement.parentElement.parentElement;
			var id = $(atributo).attr('id');
			serie = id.substr(id.length - 13, 13);
		}

		if (serie !== "" && serie.length == 13 || serie.length == 11) {
			// console.log(serie);
			window.open('../supportnext2021/imprimir-ticket.php?serie=' + serie);
		}
	});

	$(document).on('click', '.btn_a4_documentacion', function () {
		var element = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var id = $(element).attr('id');
		var serie = id.substr(id.length - 13, 13);
		// console.log(serie);

		if (serie !== "" && serie.length == 13) {
			// console.log(serie);
			window.open('../supportnext2021/imprimir-documentoA4.php?serie=' + serie);
		}
	})


	$(document).on('click', '.btn_detalle_doc', function () {

		var element = $(this)[0].parentElement.parentElement;
		var id = $(element).attr('id');
		var codigo = id.substr(12, 2);
		// console.log(id.substr(12,2));

		if (codigo == "TV") {
			serie = id.substr(id.length - 11, 11);
		}
		else {
			serie = id.substr(id.length - 13, 13);
		}

		// console.log(serie);

		$.post('../supportnext2021/consulta-documentacion.php', { serie }, function (respuesta) {

			try {
				var datos = JSON.parse(respuesta);
				// console.log(datos);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					$("#ruc_detalle").text(datos.ruc_emisor);
					$("#tipo_doc_detalle").text(datos.documento);
					$("#otm_encabezado_detalle").text("[" + datos.serie_completa + "]");
					$("#serie_detalle").text(datos.serie_completa);
					$("#doc_cliente_detalle").text(datos.documento_cliente + " - " + datos.cliente);
					$("#fecha_emision_detalle").text(datos.fecha + " - " + datos.hora);
					$("#tipo_pago_detalle").text(datos.tipo_pago);
					$("#gravado_detalle").text(datos.gravado);
					$("#exonerado_detalle").text(datos.exonerado);
					$("#igv_imprimir_detalle").text(datos.igv);
					$("#otros_cargos_detalle").text('0.00');
					$("#importe_total_detalle").text(datos.importe_total);
					$("#filename_xml").val(id);

					cargar_detalle_documentacion(serie, 'filas_documentacion');
					$("#modal_detalle_documentacion").modal("show");
				}
				else if (datos.success == 2) {
					console.log("No hay detalle del Documento Emitido...");
				}
			}
			catch (e) {
				swal({
					title: "Error", text: respuesta, html: true, timer: 3000,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	});


	$(document).on('click', '.btn_anular_sunat', function () {

		var id = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var data = $(id).attr('id');
		var serie = data.substr(data.length - 13, 13);
		var soloSerie = serie.substr(0, 4);
		var numeracion = serie.substr(5, 8);
		$('#serie_referencia').val(soloSerie);
		$('#numeracion_referencia').val(numeracion);
		$('#motivo_nota_credito').val($("#slc_nota_credito option:selected").text().toUpperCase());
		$('#modal_anular_documentacion').modal('show');
	});

	$(document).on('click', '#btn_cerrar_modal', function () {
		$('#modal_anular_documentacion').modal('hide');
	});

	$(document).on('click', '#btn_nota_credito', function () {

		var serie = $('#serie_referencia').val() + '-' + $('#numeracion_referencia').val();
		var codNotaCred = $('#slc_nota_credito').val();
		var descNotaCred = $('#motivo_nota_credito').val().toUpperCase();

		const datos = {
			serie: serie.substr(serie.length - 13, 13),
			codNotaCred: codNotaCred,
			descNotaCred: descNotaCred
		}

		if (serie.trim() == '') {
			swal({
				type: 'info', title: 'No se pudo obtener la serie por el cual se emite la Nota de Crédito !',
				showConfirmButton: false, allowOutsideClick: true, timer: 1000
			})
		}
		else if (codNotaCred.trim() == '') {
			swal({
				type: 'info', title: 'Seleccione el tipo de Nota de Crédito !',
				showConfirmButton: false, allowOutsideClick: true, timer: 1000
			})
		}
		else if (descNotaCred.trim() == '') {
			swal({
				type: 'info', title: 'Ingrese el Motivo o Sustento por el cual se emitirá la Nota de Crédito !',
				showConfirmButton: false, allowOutsideClick: true, timer: 1000
			})
		}
		else {
			// console.log(datos);
			generarNotaCredito(datos);
		}
	});

	function generarNotaCredito(datos) {

		$.post('../facturacion/crear-nota-credito.php', datos, function (respuesta) {
			// console.log(respuesta);
			try {

				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else if (datos.success == true) {
						paginationDocumentacion(1);
						swal({
							type: 'success', title: datos.mensaje, timer: 1500,
							showConfirmButton: false, allowOutsideClick: true
						})
						$('#modal_anular_documentacion').modal('hide');
					}
					else if (datos.success == 1) {
						paginationDocumentacion(1);
						swal({
							title: 'Respuesta', text: datos.mensaje, timer: 2500, html: true,
							showConfirmButton: false, allowOutsideClick: true
						})
						$('#modal_anular_documentacion').modal('hide');
					}
					else if (datos.success == 3) {
						paginationDocumentacion(1);
						swal({
							title: 'Respuesta', text: datos.mensaje, timer: 1000, html: true,
							showConfirmButton: false, allowOutsideClick: true
						})
						$('#modal_anular_documentacion').modal('hide');
					}
					else {
						swal({
							title: 'Respuesta', text: respuesta, timer: 3000, html: true,
							showConfirmButton: false, allowOutsideClick: true
						})
					}
				}
				else {
					swal({
						title: 'Respuesta', text: respuesta, timer: 3000, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})

				}
			}
			catch (e) {
				swal({
					type: 'error', title: e, allowOutsideClick: true, timer: 1000,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		});
	}


	$(document).on('click', '.btn_nota_credito', function () {

		var id = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var data = $(id).attr('id');
		var serie = data.substr(data.length - 13, 13);

		$.post('../supportnext2021/anular-documento.php', { serie }, function (respuesta) {

			try {
				var datos = JSON.parse(respuesta);
				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {
					paginationDocumentacion(1);
					swal({
						type: 'success', title: 'Documento anulado correctamente !',
						showConfirmButton: false, allowOutsideClick: true, timer: 800
					})
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	})

	$(document).on('click', '.btn_info_sunat', function () {

		var id = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var data = $(id).attr('id');

		var rucEmisor = data.substr(0, 11);
		var codDocumento = data.substr(12, 2);
		var serie = data.substr(data.length - 13, 4);
		var numeroComprobante = data.substr(data.length - 8, 8);
		var serie_completa = data.substr(data.length - 13, 13);

		var filename = data;
		// console.log(filename);

		var datos_post = {
			rucComprobante: rucEmisor,
			tipoComprobante: codDocumento,
			serieComprobante: serie,
			numeroComprobante: numeroComprobante
		}
		// console.log(datos);

		$.post('../supportnext2021/consulta-informacion-cdr.php', datos_post, function (respuesta) {

			try {

				var datos = JSON.parse(respuesta);
				// console.log(datos);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					var observaciones = datos.observaciones;
					$("#codigo_sunat").text(datos.codeStatusCdr);
					$("#mensaje_sunat").text(datos.messageStatusCdr);

					if (datos.codeStatusCdr == "0127") {
						$('#codigo_sunat').removeClass("bg-success bg-yellow");
						$('#codigo_sunat').addClass("bg-danger");

						$('#fecha_emitida_sunat').html('');
						$('#estado_comprobante').html('');
					}
					else if (datos.codeStatusCdr == "0004") {

						$('#codigo_sunat').removeClass("bg-danger bg-yellow");
						$('#codigo_sunat').addClass("bg-success");

						var fecha_html = `<label class="font-weight-bold">Fecha / Hora de proceso : </label>
							<label class="ml-2">${datos.fechaResponse + '  ' + datos.horaResponse}</label>`;

						$('#fecha_emitida_sunat').html(fecha_html);

						var estado_sunat_html = `<label class="font-weight-bold mb-0">Estado Comprobante : </label>
							<label class="ml-4">${datos.descripcion}</label>`;
						$('#estado_comprobante').html(estado_sunat_html);
					}
					else {
						$('#codigo_sunat').removeClass("bg-success bg-danger");
						$('#codigo_sunat').addClass("bg-yellow");
					}

					if (observaciones.length > 0) {

						var html = `<label class="font-weight-bold">Observaciones : </label>`;

						for (var i = 0; i < observaciones.length; i++) {
							html = html + `<li class="ml-4"><i class="fa fa-exclamation-triangle"></i>${observaciones[i]}</li>`;
						}
						$('#sunat_observaciones').html(html);
					}
					else {
						$('#sunat_observaciones').html('');
					}


					$("#modal_info_sunat").modal("show");
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	})


	$(document).on('click', '.btn_descargar_xml', function (e) {

		var id = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var fileXML = $(id).attr('id');

		$.post('../facturacion/descargar-cdr.php', { fileXML }, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					e.preventDefault();
					location.href = "../facturacion/descargar-xml.php?filenameXML=" + datos.filename;

				}
				else {
					swal({
						title: 'info', text: datos.mensaje, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
				}
			}
			else {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	})


	$(document).on('click', '#btn_enviar_correo', function (e) {

		var fileXML = $('#filename_xml').val().trim();
		var correo = $('#correo_text').val().trim();

		var data = { correo: correo, fileXML: fileXML };

		if (correo.indexOf('@', 0) == -1 || correo.indexOf('.', 0) == -1) {
			swal({
				type: "info", title: 'Correo inválido', text: "El correo electrónico introducido no es correcto.",
				html: true, showConfirmButton: true, allowOutsideClick: true
			})
			return false;
		}

		$.post('../supportnext2021/enviar-correo.php', data, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);
				// console.log(datos);

				if (datos.success == "login") {
					window.location = "../next/index.php";
				}
				else if (datos.success == true) {

					swal({
						type: 'success', title: 'Enviado', text: datos.mensaje,
						html: true, showConfirmButton: true, allowOutsideClick: true
					})
				}
				else {
					swal({
						type: 'info', title: 'Mensaje', text: datos.mensaje,
						html: true, showConfirmButton: true, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			}
			else {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: true, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})

	})

	$(document).on('click', '.btn_descargar_cdr', function (e) {

		var id = $(this)[0].parentElement.parentElement.parentElement.parentElement;
		var data = $(id).attr('id');

		var rucEmisor = data.substr(0, 11);
		var codDocumento = data.substr(12, 2);
		var serie = data.substr(data.length - 13, 4);
		var numeroComprobante = data.substr(data.length - 8, 8);
		var serie_completa = data.substr(data.length - 13, 13);

		var datos = {
			rucComprobante: rucEmisor,
			tipoComprobante: codDocumento,
			serieComprobante: serie,
			numeroComprobante: numeroComprobante
		}

		$.post('../facturacion/descargar-cdr.php', datos, function (respuesta) {

			if (checkJSON(respuesta)) {

				var datos = JSON.parse(respuesta);

				if (datos.success == true) {

					e.preventDefault();
					// location.href = "../facturacion/CDR/"+datos.filename;
					location.href = "../facturacion/descargar-xml.php?filename=" + datos.filename;
					// window.open("../facturacion/CDR/"+datos.filename);
					// window.open("../facturacion/descargar-xml.php?filename="+ datos.filename);

				}
				else if (datos.success == 2) {
					swal({
						title: 'Error', text: datos.mensaje, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else if (datos.success == "0127") {
					swal({
						title: 'Error', text: datos.mensaje, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
				}
				else {
					swal({
						title: 'Error', text: respuesta, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			}
			else {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(respuesta);
			}
		})
	})


	$(document).on('change', '#slc_tipo_comprobante', function () {
		if ($(this).val() == '01') {
			$("#slc_serie_comprobante option[value=F002]").show();
			$("#slc_serie_comprobante option[value=BC02]").hide();
			$("#slc_serie_comprobante option[value=FC02]").hide();
			$("#slc_serie_comprobante option[value=B002]").hide();
			$('#slc_serie_comprobante').val("F002");
		}
		else if ($(this).val() == '03') {
			// $("#slc_serie_comprobante option[value=B002]").removeAttr('disabled');
			$("#slc_serie_comprobante option[value=B002]").show();
			$("#slc_serie_comprobante option[value=BC02]").hide();
			$("#slc_serie_comprobante option[value=FC02]").hide();
			$("#slc_serie_comprobante option[value=F002]").hide();
			$('#slc_serie_comprobante').val("B002");
		}
		else if ($(this).val() == '07') {
			$("#slc_serie_comprobante option[value=B002]").hide();
			$("#slc_serie_comprobante option[value=F002]").hide();
			$("#slc_serie_comprobante option[value=BC02]").show();
			$("#slc_serie_comprobante option[value=FC02]").show();
			$('#slc_serie_comprobante').val("FC02");
		}
		else {
			$("#slc_serie_comprobante option[value=B002]").show();
			$("#slc_serie_comprobante option[value=F002]").show();
			$("#slc_serie_comprobante option[value=BC02]").show();
			$("#slc_serie_comprobante option[value=FC02]").show();
			$('#slc_serie_comprobante').val("");
		}
	})

	$(document).on('click', '#btn_limpiar_comprobantes', function () {

		$('.form_soporte_next').trigger('reset');
		$('#btn_validar_comprobantes').fadeOut(0).hide();
		$('#paginationComprobantes').html('');
		$('#tabla_body_comprobantes').html('<tr><td class="text-center" colspan="9">Filtrar Datos :-(</td></tr>').fadeOut(0).fadeIn(300);

	})

	$(document).on('click', '#btn_validar_comprobantes', function () {

		var tableLength = $('#tabla_comprobantes >tbody >tr').length;
		var array = [];

		if (tableLength > 0) {
			$('#tabla_body_comprobantes tr').each(function () {
				var dts = $(this).find('td');
				var serie = $(this).attr('id');
				var estadoSistema = dts.eq(3).text();
				var estadoSunat = dts.eq(6).text();

				if (estadoSistema.trim() == "") {
					if (estadoSunat.trim() == "0004") {
						// console.log(serie + ' - '+ estadoSistema +' - '+ estadoSunat);				
						array.push(serie);
					}
				}
			})
		}

		swal({
			title: 'Regularizar documentos',
			text: '¿Desea actualizar el estado de los documentos con los ubicados en SUNAT ?',
			html: false,
			showCancelButton: true,
			cancelButtonText: 'Cancelar',
			confirmButtonText: 'Aceptar',
			closeOnConfirm: false

		}, function (isConfirm) {

			if (isConfirm) {

				if (array.length > 0) {

					var datos = {
						arraySerie: JSON.stringify(array)

					}

					$.post('../supportnext2021/update-estado-comprobante-sunat.php', datos, function (respuesta) {

						try {

							var datos = JSON.parse(respuesta);
							// console.log(datos);

							if (datos.success == true) {
								swal({
									type: 'success', title: 'Estados regularizados correctamente ', text: 'Actualizados : ' + datos.registrosCorrectos + ' Fallidos : ' + datos.registrosFallidos,
									showConfirmButton: false, timer: 2000, html: true
								})

								var datos = {
									tipo_comprobante: $('#slc_tipo_comprobante').val(),
									serie_comprobante: $('#slc_serie_comprobante').val(),
									numero_inicial: $('#text_numeracion_inicial').val().trim(),
									numero_final: $('#text_numeracion_final').val().trim(),
									paginaActual: obtenerPagina('paginationComprobantes'),
								}
								// console.log(datos);
								paginationComprobantes(datos);
							}
							else {
								swal({
									type: 'error', title: 'Error', text: respuesta, html: true,
									showConfirmButton: false, allowOutsideClick: true
								})
								console.log(respuesta);
							}
						}
						catch (e) {
							swal({
								type: 'error', title: 'Error', text: respuesta, html: true,
								showConfirmButton: false, allowOutsideClick: true
							})
							console.log(respuesta);
						}
					})
				}
				else {
					swal({
						title: 'Regularizar documentos', text: 'No hay documentos para regularizar !',
						showConfirmButton: false, allowOutsideClick: true, timer: 1000
					})
				}
			}
		});
	})

	$(document).on('click', '#btn_buscar_comprobantes', function () {

		if ($('#slc_tipo_comprobante').val() == "") {
			swal({
				type: "info", title: 'Información', text: 'Seleccione el tipo de documento a validar !',
				html: true, showConfirmButton: false, allowOutsideClick: true
			})
		}
		else if ($('#slc_serie_comprobante').val() == "") {
			swal({
				type: 'info', title: '<span class="text-dark">Información</span>', text: 'Seleccione la serie del documento a validar !',
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else if ($('#text_numeracion_inicial').val().trim() == "") {
			swal({
				type: 'info', title: '<span class="text-dark">Información</span>', text: 'Ingrese el rango Inicial de documentos a validar !',
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else if ($('#text_numeracion_inicial').val().trim() <= 0) {
			swal({
				type: 'info', title: '<span class="text-dark">Información</span>', text: 'El rango Inicial de documentos a validar debe ser mayor a cero !',
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else if ($('#text_numeracion_final').val().trim() == "") {
			swal({
				type: 'info', title: '<span class="text-dark">Información</span>', text: 'Ingrese el rango Final de documentos a validar !',
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
			$('#text_numeracion_final').focus();
		}
		else if ($('#text_numeracion_final').val().trim() <= 0) {
			swal({
				type: 'info', title: '<span class="text-dark">Información</span>', text: 'El rango Final de documentos a validar debe ser mayor a cero !',
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
			$('#text_numeracion_final').focus();
		}
		else {

			$('#tabla_body_comprobantes').html('<tr><td class="text-center" colspan="9"><div class="lds-dual-ring"></div></td></tr>');

			var datos = {
				tipo_comprobante: $('#slc_tipo_comprobante').val(),
				serie_comprobante: $('#slc_serie_comprobante').val(),
				numero_inicial: $('#text_numeracion_inicial').val().trim(),
				numero_final: $('#text_numeracion_final').val().trim(),
				paginaActual: 1,
			}
			// console.log(datos);
			paginationComprobantes(datos);
		}
	})

	function paginationComprobantes(datos) {

		$.post('../supportnext2021/regular-comprobantes.php', datos, function (respuesta) {

			try {

				var datos = JSON.parse(respuesta);
				// console.log(datos);
				if (datos.success == "login") {

					window.location = "../next/index.php";

				}
				else if (datos.success == true) {
					$('#tabla_body_comprobantes').html(datos.tabla).fadeOut(0).fadeIn(300);
					$('#paginationComprobantes').html(datos.lista).fadeIn(0);
					$('#btn_validar_comprobantes').fadeIn(0).show();
				}
				else if (datos.success == 2) {
					$('#tabla_body_comprobantes').html(datos.tabla);
					$('#paginationComprobantes').html(datos.lista);
					$('#btn_validar_comprobantes').fadeOut(0).hide();
				}
				else {
					swal({
						title: 'Error', text: respuesta, html: true,
						showConfirmButton: false, allowOutsideClick: true
					})
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					title: 'Error', text: respuesta, html: true,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}

	$(document).on('change', '#slc_nota_credito', function () {
		var motivo = $("#slc_nota_credito option:selected").text();
		$('#motivo_nota_credito').val(motivo);
		// console.log(motivo);
	});

	$(document).on('change', '#slc_filtrar_tipo_documento', function () {

		$('#buscar_serie_doc_text').val('');
		var codTipoDoc = $(this).val().trim();

		if (codTipoDoc == "") {
			paginationDocumentacion(1);
		}
		else {
			filtrar_tipo_documento(codTipoDoc, 1);
		}

	});

	function filtrar_tipo_documento(codTipoDoc, partida) {

		$.post('../supportnext2021/paginacion-documentacion.php', { codTipoDoc, partida }, function (respuesta) {
			console.log(codTipoDoc);
			try {
				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else {
						$('#buscar_serie_doc_text').val('');
						$('#paginationDocumentacion').html(datos.lista).fadeOut(0).fadeIn(200);
						$('#tabla_documentacion').html(datos.tabla).fadeOut(0).fadeIn(200);

					}
				}
				else {
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}

	$(document).on('keyup', '#buscar_serie_doc_text', function () {

		$('#slc_filtrar_tipo_documento').val('');

		if ($(this).val().trim() !== "") {
			buscarDocElectronico($(this).val().trim().toUpperCase(), 1);
		}
		else {
			paginationDocumentacion(1);
		}
		return false;
	});



	$(document).on('keydown', '#buscar_serie_doc_text', function (e) {
		if (e.which == 13) {
			return false;
		}
	});



	$(document).on('click', '#btn_buscar_doc', function () {

		if ($('#buscar_serie_doc_text').val().trim() !== "") {
			buscarDocElectronico($('#buscar_serie_doc_text').val().trim().toUpperCase(), 1);
		}
	});

	$(document).on('click', '#btn_mostrar_documentacion', function () {

		$('#buscar_serie_doc_text').val('');
		$('#slc_filtrar_tipo_documento').val('');
		paginationDocumentacion(1);

	});

	function buscarDocElectronico(buscar, partida) {

		$.post('../supportnext2021/paginacion-documentacion.php', { buscar, partida }, function (respuesta) {
			// console.log(respuesta);
			try {
				if (checkJSON(respuesta)) {

					var datos = JSON.parse(respuesta);

					if (datos.success == "login") {
						window.location = "../next/index.php";
					}
					else {
						$('#paginationDocumentacion').html(datos.lista).fadeOut(0).fadeIn(200);
						$('#tabla_documentacion').html(datos.tabla).fadeOut(0).fadeIn(200);
					}
				}
				else {
					console.log(respuesta);
				}
			}
			catch (e) {
				swal({
					type: 'error', title: e,
					showConfirmButton: false, allowOutsideClick: true
				})
				console.log(e);
			}
		})
	}


	$(document).on('change', '#slc_tipo_reporte', function () {
		// console.log($(this).val());

		if ($(this).val() == "DIA") {

			$('#div_hasta').slideUp('fast');
			$("#datepicker").datepicker("option", "dateFormat", "dd-mm-yy");
			$("#datepicker").datepicker("setDate", new Date());
			$("#datepicker").focus(function () {
				$(".ui-datepicker-calendar").show();
			});

		}
		else if ($(this).val() == "RANGO") {

			$('#div_hasta').slideDown('fast');
			$("#datepicker").datepicker("option", "dateFormat", "dd-mm-yy");
			$("#datepicker").datepicker("setDate", new Date());

			$("#datepicker").focus(function () {
				$(".ui-datepicker-calendar").show();
			});
		}
		else if ($(this).val() == "MES") {

			$('#div_hasta').slideUp('fast');
			$("#datepicker").datepicker("option", "dateFormat", "MM yy");
			$("#datepicker").datepicker("setDate", new Date());

			$("#datepicker").focus(function () {

				$(".ui-datepicker-calendar").hide();
				$("#ui-datepicker-div").position({
					my: "left top",
					at: "left bottom",
					of: $(this)
				});
			});

		}
	})



	$(document).on("blur", "#datepicker", function () {

		var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
		var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
		// var mes = parseFloat(month)+1 < 10 ? '0' + (parseFloat(month) + 1) : parseFloat(month)+1;	

		// console.log(month + "-"+ year);
		// $("#datepicker").val($.datepicker.formatDate('MM yy', new Date(year, $(this).val(), 1)));

		if ($("#slc_tipo_reporte").val() == "MES") {

			var array = ["ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO", "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"];

			$("#datepicker").val(array[month] + " " + year);

		}


	});

	// $(document).on('blur', '.ui-datepicker-month',function(){

	// 	console.log($(this).val());
	// 	var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();

	// 	$("#datepicker").val($.datepicker.formatDate('MM yy', new Date(year, $(this).val(), 1)));

	// 	if ($("#slc_tipo_reporte").val() == "MES") {

	// 		var array = ["ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE"];

	// 		$("#datepicker").val(array[$(this).val()]+ " "+ year);

	// 	}
	// })


	// $(document).on('click','#btn_generar_reporte',function(){

	// 	var datos = {
	// 		fecha : $('#datepicker').val()
	// 	}
	// 	$.post('../reportes/reporte-ventas-soporte.php',datos,function(respuesta){

	// 		$('#tabla_body_reportes').html(respuesta);

	// 	})
	// });

	$(document).on('click', '#btn_exportar_ot', function () {

		$.redirectPost(
			"../reportes/excel-reporte-ot.php",
			{
				'filtro': $("#slc_estado").val().toUpperCase(),
				'search': $("#buscar_otm_text").val().trim().toUpperCase(),
			},
			'_blank');

	});


	$(document).on('click', '#btn_exportar_reporte', function () {

		var datos = {
			fecha: $('#datepicker').val()
		}
		var fecha = $('#datepicker').val();
		var fecha1 = $('#datepicker_hasta').val();
		var tipo_comprobantes = $('#slc_tipo_comprobantes_reporte').val();
		var tipo_reporte = $('#slc_tipo_reporte').val();
		var opciones = $('#slc_opciones_reporte').val();
		var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
		var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
		var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
		var mes = parseFloat(month) + 1 < 10 ? '0' + (parseFloat(month) + 1) : parseFloat(month) + 1;

		if (tipo_comprobantes == "") {

			swal({
				title: 'Información', text: "Seleccione el tipo de comprobantes a generar reporte",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})

		}
		else if (tipo_reporte == "") {

			swal({
				title: 'Información', text: "Seleccione el tipo de reporte a generar",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})

		}
		else if (opciones == "") {
			swal({
				title: 'Información', text: "Eliga una opcion de visulizar detalles del reporte",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else {

			if (tipo_reporte == "DIA" || tipo_reporte == "MES") {

				if (fecha == "") {

					swal({
						title: 'Información', text: "Seleccione la fecha del reporte a generar",
						showConfirmButton: false, allowOutsideClick: true, html: true
					})

				}
				else {

					if (tipo_reporte == "DIA") {

						$.redirectPost(
							"../reportes/imprimir-reporte-ventas-soporte.php",
							{
								'tipo_doc': tipo_comprobantes,
								'tipo': tipo_reporte, 'fecha': fecha,
								'opcion': opciones
							},
							'_blank');

					}
					else if (tipo_reporte == "MES") {

						$.redirectPost(
							"../reportes/imprimir-reporte-ventas-soporte.php",
							{
								'tipo_doc': tipo_comprobantes,
								'tipo': tipo_reporte,
								'year': year, 'mes': mes,
								'opcion': opciones
							},
							'_blank');

					}
				}
			}
			else if (tipo_reporte == "RANGO") {

				if (fecha == "" || fecha1 == "") {

					swal({
						title: 'Información', text: "Seleccione el rango de  fechas correctamente",
						showConfirmButton: false, allowOutsideClick: true, html: true
					})

				}
				else {

					$.redirectPost(
						"../reportes/imprimir-reporte-ventas-soporte.php",
						{
							'tipo_doc': tipo_comprobantes,
							'tipo': tipo_reporte,
							'fecha': fecha,
							'fecha1': fecha1,
							'opcion': opciones
						},
						'_blank');

				}
			}
		}
	});


	$(document).on('click', '#btn_exportar_reporte_excel', function () {

		var datos = {
			fecha: $('#datepicker').val()
		}
		var fecha = $('#datepicker').val();
		var fecha1 = $('#datepicker_hasta').val();
		var tipo_comprobantes = $('#slc_tipo_comprobantes_reporte').val();
		var tipo_reporte = $('#slc_tipo_reporte').val();
		var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
		var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
		var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
		var mes = parseFloat(month) + 1 < 10 ? '0' + (parseFloat(month) + 1) : parseFloat(month) + 1;
		var opciones = $('#slc_opciones_reporte').val();

		if (tipo_comprobantes == "") {

			swal({
				title: 'Información', text: "Seleccione el tipo de comprobantes a generar reporte",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})

		}
		else if (tipo_reporte == "") {

			swal({
				title: 'Información', text: "Seleccione el tipo de reporte a generar",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else if (opciones == "") {

			swal({
				title: 'Información', text: "Seleccione el tipo de visualizaciuón del reporte a generar",
				showConfirmButton: false, allowOutsideClick: true, html: true
			})
		}
		else {

			if (tipo_reporte == "DIA" || tipo_reporte == "MES") {

				if (fecha == "") {

					swal({
						title: 'Información', text: "Seleccione la fecha del reporte a generar",
						showConfirmButton: false, allowOutsideClick: true, html: true
					})

				}
				else {

					if (tipo_reporte == "DIA") {

						$.redirectPost(
							"../reportes/excel-reporte-ventas-soporte.php",
							{
								'tipo_doc': tipo_comprobantes,
								'tipo': tipo_reporte, 'fecha': fecha,
								'visualizacion': opciones
							},
							'');

					}
					else if (tipo_reporte == "MES") {

						$.redirectPost(
							"../reportes/excel-reporte-ventas-soporte.php",
							{
								'tipo_doc': tipo_comprobantes,
								'tipo': tipo_reporte,
								'year': year, 'mes': mes,
								'visualizacion': opciones
							},
							'');

					}
				}
			}
			else if (tipo_reporte == "RANGO") {

				if (fecha == "" || fecha1 == "") {

					swal({
						title: 'Información', text: "Seleccione el rango de  fechas correctamente",
						showConfirmButton: false, allowOutsideClick: true, html: true
					})

				}
				else {

					$.redirectPost(
						"../reportes/excel-reporte-ventas-soporte.php",
						{
							'tipo_doc': tipo_comprobantes,
							'tipo': tipo_reporte,
							'fecha': fecha,
							'fecha1': fecha1,
							'visualizacion': opciones
						},
						'');

				}
			}
		}
	});

});