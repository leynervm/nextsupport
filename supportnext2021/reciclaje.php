<!-- $(document).on('click','#btn-informe-salida',function(){
		
		var otm = $('#text_otm_recibido').text();

		$.post('../php/consulta-imprimir.php',{otm},function(respuesta){

			console.log(respuesta);
			var datos = JSON.parse(respuesta);
			console.log(datos[0].success);

			if (datos[0].success == true) {

				window.open('../php/imprimir-salida.php?otm=' + otm);	
			}
			else if (datos[0].success == 1) {
				swal({
					type: 'info',
					title: 'Error al consultar Constancia de Entrega !',
					showConfirmButton: false,
					allowOutsideClick: true
				})
			}
			else if (datos[0].success == 2) {
				swal({
					type: 'info',
					title: 'Informe no esta generado, primero realize la salida del equipo !',
					showConfirmButton: false,
					allowOutsideClick: true
				})
				setTimeout(function (){
					$('#slc_status').focus();
				}, 700);
			}
			else{
				swal({
					type: 'error',
					title: 'Error no identificado al consultar constancia de entrega !',
					showConfirmButton: false,
					allowOutsideClick: true
				})
			}

		}).fail(function(error){	      	
			swal({
				type: 'error',
				title: 'Error desconocido al consultar constancia de entrega !',
				showConfirmButton: false,
				allowOutsideClick: true
			})
			console.log(error);	      	 
		})		
	});
 -->



	
<!-- // echo '<span style="color: #015B01; font-size: 15pt;">Guia creada:</span>&nbsp;';
// echo '<span style="color: #B21919; font-size: 15pt;">'.$name_archivo.'.xml</span><br>';
// echo '<hr width="100%"></div>';
// echo '<a href="firmar-boleta.php">Firmar XML</a>'; -->
<!-- 
// function extraer_detalle($dato,$conexion,$ruc){
//     $consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA ='$serie'";
//     $ejecutar = pg_query($conexion,$consulta);
//     $d = array();

//     if (!$ejecutar) {
//         die();
//     }
//     else{
//         if (pg_num_rows($ejecutar) > 0) {
//             while ($datos = pg_fetch_array($ejecutar)) {
//                 $d = array(
//                     'idProducto' => $datos[0],
//                     'serie_completa' => $datos[1],
//                     'item' => $datos[2],
//                     'unidad_medida' => $datos[3],                       
//                     'descripcion' => $datos[4],
//                     'cantidad' => $datos[5],        
//                     'precio' => $datos[6],
//                     'importe_item' => $datos[7],
//                     'codPrecioUnit' => $datos[8],
//                     'codAfectIGV' => $datos[9],
//                     'igvItem,' => '0.00',
//                     'moneda,' => 'PEN'
//                 );
//             }
//             extraerInfoEmpresa($ruc,$conexion,$dato,$d);
//         }
//     }
// }

// function extraerInfoEmpresa($ruc,$conexion,$dato,$d){
//     $consulta = "SELECT * FROM INFORMACION_EMPRESA WHERE RUC ='$ruc'";
//     $ejecutar = pg_query($conexion,$consulta);
//     $empresa = array();

//     if (!$ejecutar) {
//         die();
//     }
//     else{
//         if (pg_num_rows($ejecutar) > 0) {
           
//             while ($datos = pg_fetch_array($ejecutar)) {
//                 $empresa = array(
//                     'nomRazSoc' => $datos[1],
//                     'propietario' => $datos[2],
//                     'documentoPropietario' => $datos[3],
//                     'direccion' => $datos[4],
//                     'urbanizacion' => $datos[5],
//                     'departamento' => $datos[6],
//                     'provincia' => $datos[7],
//                     'distrito' => $datos[8],
//                     'ubigeo' => $datos[9],
//                     'codigoPais' => $datos[10],
//                     'telefono' => $datos[11],
//                     'correo' => $datos[12],
//                     'sitioWeb' => $datos[13]
//                 );
//             }    
//         }
//     }
// } -->


			
			<!-- <a class="btn btn-dark text-capitalize" href="#" id="btn_print_ingreso"><i class="fa fa-print"></i>&nbsp; Orden Trabajo</a>
			<a class="btn btn-dark text-capitalize mx-3" href="#" id="btn_print_salida"><i class="fa fa-print"></i>&nbsp; Constancia Entrega </a>
			<a class="btn btn-dark text-capitalize" href="#" id="btn_print_informe"><i class="fa fa-print"></i>&nbsp; Informe Servicio</a> -->


	


<?php 
 date_default_timezone_set("America/Lima");
include("conexion.php");
$guardar_salida = false;
$validar_existencia = false;
$print = false;
$json = array();

if (isset($_POST['otm'])) {
	$otm = $_POST['otm'];
	$hora = date(" H:i:s");
	$fecha= date("Y-m-d").$hora;
	$status = $_POST["status"];
	$descripcion = $_POST["descripcion"];
	$informacion = $_POST["informacion"];
	
	$otm = trim($otm);
	$hora = trim($hora);
	$fecha = trim($fecha);
	$status = ($status);
	$descripcion = ($descripcion);
	$informacion = ($informacion);

	$consulta = "SELECT OTM,DETALLE_INGRESO.ID_STATUS,STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS = STATUS.ID_STATUS WHERE OTM = '$otm'";
	$ejecutar = pg_query($conexion,$consulta);

	if (!$ejecutar) {
		$json[]=array('success' => 1);	
	}
	else{
        if (pg_num_rows($ejecutar) > 0) {
        	while ($datos = pg_fetch_array($ejecutar)) {
        		
        		$name_status = $datos["status"];
        		if ($name_status == "DIAGNÓSTICO" || $name_status == "DIAGNOSTICO") {
        			$guardar_salida = true;
        		}
        	}
        	if ($guardar_salida == true) {
        		$consulta = "SELECT OTM,DETALLE_INGRESO.ID_STATUS,STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS = STATUS.ID_STATUS WHERE OTM = '$otm' AND DETALLE_INGRESO.ID_STATUS='$status'";

        		$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$json[]=array('success' => 1);	
				}
				else{
        		  	if (pg_num_rows($ejecutar) > 0) {
        		  		$json[]=array('success' => 2,'status'  => $name_status); //ya existe status guardado
        		  	}
        		  	else{

			       		$consulta = "INSERT INTO DETALLE_INGRESO(otm,fecha,id_status,descripcion,informacion) VALUES('$otm','$fecha','$status','$descripcion','$informacion')";
						$ejecutar = pg_query($conexion,$consulta);

						if (!$ejecutar) {
							$json[]=array('success' => 1);	
						}
						else{
							$consulta = "SELECT OTM,DETALLE_INGRESO.ID_STATUS,STATUS FROM DETALLE_INGRESO INNER JOIN STATUS ON DETALLE_INGRESO.ID_STATUS = STATUS.ID_STATUS WHERE OTM = '$otm'";
							$ejecutar = pg_query($conexion,$consulta);
							if (!$ejecutar) {
								$json[]=array('success' => 1);	
							}
							else{
								while ($datos = pg_fetch_array($ejecutar)) {
        		
					        		$name_status = $datos["status"];
					        		if ($name_status == "SALIDA") {
					        			$print = true;
					        		}
					        	}
					        	if ($print == true) {
					        		$json[]=array('success' => 4);
					        	}
					        	else{
					        		$json[]=array('success' => true);
					        	}
							}
						}
        		  	}
        		}
        	}
        	else{
        		$json[]=array('success' => 3);//NO PUEDES AGREGAR OTROS STATUS SIN AVER DIAGNOSTICADO EL EQUIPO
        	}
        }
        else{
        	$consulta = "SELECT STATUS FROM STATUS WHERE id_status = '$status'";
        	$ejecutar = pg_query($conexion,$consulta);

        	if (!$ejecutar) {
				$json[]=array('success' => 1);	
			}
			else{
				 if (pg_num_rows($ejecutar) > 0) {
				 	$datos = pg_fetch_row($ejecutar);
				 	$name_status = $datos[0];

				 	if ($name_status == "DIAGNÓSTICO" || $name_status == "DIAGNOSTICO") {
        				$consulta = "INSERT INTO DETALLE_INGRESO(otm,fecha,id_status,descripcion,informacion) VALUES('$otm','$fecha','$status','$descripcion','$informacion')";
						$ejecutar = pg_query($conexion,$consulta);

						if (!$ejecutar) {
							$json[]=array('success' => 1);	
						}
						else{
					        $json[]=array('success' => true);
					    }
        			}
        			else{
        				 $json[]=array('success' => 3,'status'  => $name_status);//PRIMERO DEBE DIAGNOSTICAR EL EQUIPO
        			}

				 }
		    }
        }

    }

    $jsonstring = json_encode($json);
	echo $jsonstring;
}

 ?>



















					<!-- var f = new Date();
					var hora = f.toLocaleTimeString();
					var options = {weekday: "long", year: "numeric", month: "long", day: "numeric"};
					var descripcion = 'Equipo ingresado el ' + f.toLocaleString("es-ES", options) + ' a horas ' + hora;	 -->

<!-- 	<div class="modal fade" id="modal_status" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  	<div class="modal-dialog" role="document">
	    	<div class="modal-content">
	      		<div class="modal-header bg-primary text-light">
	        		<h5 class="modal-title" id="exampleModalLabel">Status del equipo en proceso</h5>
	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
	        			<span aria-hidden="true">&times;</span>
	        		</button>
	      		</div>
	      		<div class="modal-body">
	        		<form>
	          			<div class="form-group">
				        	<label for="status_ingreso_text" class="col-form-label">ESTATUS:</label>
				        	<div class="input-group" >
				        		 <input type="text" class="form-control" placeholder="" id="status_ingreso_text" autocomplete="off"> 
				        		<select class="form-control" id="slc_status" aria-label="Example select with button addon">
								    
								</select>
				        		<input type="hidden" id="status_ingreso">
								<div id="sugerencias_status" class="p-0 m-0 suggestions">									
								</div>

					        	<select class="form-control mr-2" id="slc_status">
								
								</select> -->
								<!-- <button class="btn btn-outline-primary" type="button" id="btn_agegar_nuevo_status"> &nbsp;+&nbsp;</button>
				       		</div>
				    	</div>
				    	<div class="form-group">
				        	<label for="message-text" class="col-form-label">DESCRIPCIÓN / DIAGNOSTICO:</label>
				        	<textarea class="form-control" id="text_descripcion_status"></textarea>
	          			</div>
				    	<div class="form-group">
					   		<label for="message-text" class="col-form-label">INFORMACIÓN ADICIONAL / CONFIDENCIAL:</label>
					   		<textarea class="form-control" id="text_confidencial_status"></textarea>
				    	</div>
	        		</form>
	      		</div>
	      		<div class="modal-footer">
	        		<a class="btn btn-danger fa fa-arrow-left" data-dismiss="modal"></a>
	        		<a id="btn-modal-guardar-status" class="btn btn-primary fa fa-save"></a>
	      		</div>
	    	</div>
		</div>
	</div>	 -->


<!-- 	$(document).on('click','#btn_consultar_mi_equipo',function(){
		$('#inicio').hide();
		$('#mi-equipo').hide();
		$('#mantenimientos').hide();
		$('#ingresos').hide();	
		$("#datos").html('');
		$("#paginas").load('../php/consulta-my-equipo.php');
		$("#modal_login").modal('hide');
		return false;		  
	}); -->

<!-- 	$(document).on('click','#btn_modal_login',function(){
		console.log("abrir login")

		var winSize = {
	    wheight : $(window).height(),
	    wwidth : $(window).width()
		};
		var modSize = {
			mheight : $('#modal_login').height(),
			mwidth : $('#modal_login').width()
			};
		  $('#modal_login').css({
		    'background-color' : '#ccc',
		    'padding-top' :  ((winSize.wheight - (modSize.mheight/2))/2),
		  });
		  $('#modal_login').modal({
		    backdrop: false,
		    keyboard : false
		  });

		$('#modal_login').modal('toggle')
	});

	$(document).on('click','#btn_volver_modal_inicio',function(){
		console.log("Cerrar login")
		$('#modal_login').modal('hide')
	}); -->


<!-- 	$(document).on('click','#btn_ingresar',function(){
		var usuario = $('#usuario_text').val();
		var contraseña = $('#contraseña_text').val();

		if (usuario.trim()!=='' && contraseña.trim()!=='') {
			$.post('php/validar-usuario.php',{usuario,contraseña},function(respuesta){
				var datos = JSON.parse(respuesta);
				switch (datos){
					case 1: 
						swal({
							type: 'info',
							title: 'El usuario no existe !',
							showConfirmButton: false,
							timer: 700
						})
					break;
					case 2 : 
							swal({
							type: 'info',
							title: 'La contraseña es incorrecta !',
							showConfirmButton: false,
							timer: 700
						})
					break;

					default: console.log(datos);

					var privilegio = datos.privilegio;
					console.log(privilegio);
					switch(privilegio){
						case 'administrador': 
							
							$('#inicio').show();
							$('#ingresos').show();
							$('#mantenimientos').show();
							$('#mi-equipo').show();
							$("#datos").html('');
							$("#paginas").load('../php/inicio.php');
							cargar_tabla_ingresos();
							$("#modal_inicio").modal('hide');
							$("#modal_login").modal('hide');
						break;
						case 'usuario':
							$('#ingresos').show();
							$('#inicio').hide();
							$('#mantenimientos').hide();
							$("#datos").html('');
							$("#paginas").load('../php/registrar-ingreso.php');
							// cargar_lista_equipos();
							// cargar_lista_marcas();
							$("#modal_inicio").modal('hide');
							$("#modal_login").modal('hide');
						break;

						case 'cliente':;
						break;
						case  'otro':;
						break;
					}
					break;
				}
			}).fail(function(error){	      	
				swal({
					type: 'error',
					title: 'Error desconocido !',
					showConfirmButton: false,
					timer: 700
				})	      	 
			})
		}
		else{
			swal({
				type: 'info',
				title: 'Ingrese los datos correctamente !',
				showConfirmButton: false,
				timer: 700
			})
		}
		// window.location.href = "principal.php";
		// return false;		  
	}); -->



<!-- 
	// $("#paginas").load('php/inicio.php');
	// cargar_tabla_ingresos();
	
	

	// $('#navegador').hide();
	// // $('#inicio').hide();
	// // $('#mi-equipo').hide();
	// // $('#mantenimientos').hide();
	// // $('#ingresos').hide();	
 
 ////CENTRAR MODAL INICIO /////
 
	// var winSize = {
	//     wheight : $(window).height(),
	//     wwidth : $(window).width()
	// };
	// var modSize = {
	// 	mheight : $('#modal_inicio').height(),
	// 	mwidth : $('#modal_inicio').width()
	// 	};
	//   $('#modal_inicio').css({
	//     'background-color' : '#ccc',
	//     'padding-top' :  ((winSize.wheight - (modSize.mheight/2))/2),
	//   });
	//   $('#modal_inicio').modal({
	//     backdrop: false,
	//     keyboard : false
	//   });

	// $('#modal_inicio').modal('toggle')
 -->


<!-- 

	<div class="modal fade login" id="modal_inicio" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-controls-modal="modal_login" data-backdrop="static" data-keyboard="false">
	  	<div class="modal-dialog" role="document">
	    	<div class="modal-content">
	      		<div class="modal-header bg-primary justify-content-center align-content-center">
					<div class="card">
					    <img src="../img/logo.png" class="card-img-top"alt="">
					</div>
	      		</div>
	      		<div class="modal-body bg-primary rounded-bottom">
	        		<div id="modal_form_login ">	        			
				    	<div class="col-sm-12 ">
					        <div class="container-fluid text-light text-center">
					            <p class="text-light"> Por favor! Ingrese su OTM</p>

					            <div class="row">
						            <div class="form-floating col-md-9 align-content-center justify-content-center">
										<div class="rwow form-label-group outline">
							                <input type="text" autocomplete="off" class="form-control text-light" id="buscar" placeholder="OTM" required />
							                <span class="text-light"><label for="buscar" class="text-light">OTM</label></span>
							            </div>    	
							        </div>

						            <div class="text-center align-content-center justify-content-center col-md-3">
						               <a class="text-light btn btn-outline-light col-md-8" id="btn_my_equipo" href="#"><i class="fa fa-search"></i></a>
						            </div>
					            </div>
					            
					        </div>
					        <div id="tabla-my-equipo">
					        	
					        </div>

					        <div class="text-center align-content-center justify-content-center mt-5">
					                <a class="nav-item col-md-9 text-light" id="btn_modal_login" href="#">Iniciar Sesión</a>
					            </div>

					            <ul class="row list-unstyled align-items-center justify-content-center align-content-center mb-0">
					                <li>
					                	<a href="#" class="d-block text-light px-2 pt-2 mx-1 rounded-circle " title="Facebook"><i class="fa fa-facebook-f"></i>
					                	</a>
					                </li>
					                <li>
					                	<a href="#" class="d-block text-light px-2 pt-2 mx-1 rounded-circle " title="Twitter"><i class="fa fa-twitter"></i>
					                	</a>
					                </li>
					            </ul>
					    </div>
	        		</div>
	        		
	      		</div>
	    	</div>
		</div>
	</div>



	<div class="modal fade login" id="modal_login" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-controls-modal="modal_login" data-backdrop="static" data-keyboard="false">
	  	<div class="modal-dialog" role="document">
	    	<div class="modal-content">
	      		<div class="modal-header bg-primary text-center justify-content-center align-content-center">
	        		<div class="card">
					    <img src="../img/oemlogo.bmp" class="card-img-top"alt="">
					</div>
	      		</div>
	      		<div class="modal-body bg-primary rounded-bottom">
	        		<form id="modal_form_login ">	        			
				    	<div class="col-sm-12 ">
					        <div class="container-fluid text-light text-center">
					            <p class="text-light"> Por favor! Ingrese su usuario y contraseña</p>
					            <div class="form-floating mb-3 col-lg-12 align-content-center justify-content-center">
					                <div class="form-label-group outline">
					                    <input type="text" autocomplete="off" class="form-control text-light" id="usuario_text" placeholder="Usuario" required />
					                    <span class="text-light"><label for="usuario_text" class="text-light">Usuario</label></span>
					                </div> 
					            </div>
					            <div class="form-floating mb-3 col-lg-12 align-content-center justify-content-center">
					                <div class="form-label-group outline ">
					                    <input type="password" class="form-control text-light" id="contraseña_text" placeholder="Contraseña" required />
					                    <span class="text-light"><label for="contraseña_text" class="text-light">Contraseña</label></span>
					                </div> 
					            </div>
					             
					            <div class="my-3">
					                <a class="btn btn-light col-md-4" id="btn_ingresar" href="#">Ingresar</a>
					                <a class="btn btn-outline-light col-md-4" id="btn_volver_modal_inicio" href="#">Volver</a>

					            </div>
					        </div>
					    </div>
	        		</form>
	      		</div>
	    	</div>
		</div>
	</div>

 -->



<!--  	$(document).on('click','#btn-salida',function(){
		var otm = $('#text_otm_recibido').html();
		// swal("Información","Esta a punto de dar salida al equipo con OT N°: "+otm +"  !","info");
		swal({
			title: "Esta a punto de dar salida al equipo con OT N°: "+otm +"  !",
			type: "info",
			showCancelButton: true,	
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Aceptar",
			closeOnConfirm: false
		},function(isConfirm){
			if (isConfirm){
				
				$.post("../php/salida-equipo.php",{otm:otm},function(respuesta){
					// console.log(otm);
					console.log(respuesta);
					if (respuesta == 0) {
						swal({
							type: 'info',
							title: 'Se realizó correctamente la salida del equipo!',
							showConfirmButton: false,
							timer: 700
						})
						window.open('../php/imprimir-salida.php?otm='+otm);
					}
					else if (respuesta == 1) {
						swal({
							type: 'info',
							title: 'Error al ejecutar consulta !',
							showConfirmButton: false,
							timer: 700
						})	
					}
					else if (respuesta == 2) {
						swal({
							type: 'info',
							title: 'No se encontró el registro !',
							showConfirmButton: false,
							timer: 700
						})
					}
					else if (respuesta == 3) {
						swal({
							type: 'info',
							title: 'Ya se ha registrado la salida del equipo !',
							showConfirmButton: false,
							timer: 700
						})
					}				
					else{
						swal({
							type: 'error',
							title: 'Error no identificado !',
							showConfirmButton: false,
							timer:700
						})
					}
					
				}).fail(function(error){	      	
			      	swal({
						type: 'error',
						title: 'Error desconocido !',
						showConfirmButton: false,
						timer: 700
					})
					console.log(error);	      
			    })
			}
		});
	}); -->



<!-- 	/// VALIDO POR 7 DIAS Y SE REQUIERE PAGO//
	function filtrar_ruc2(dato){
		$.ajax({
		    type: "POST",
		    url: "https://api.migo.pe/api/v1/ruc",
		    data: {
		      token: "X13UA0nOTMHZpY8mnQ1sUuVwZUPg3VepRlIiVbEVrfRlInPaaZZrm2gDBvG1",
		      ruc: dato,
		    },
		    success: function (respuesta) {
		      console.log(respuesta);

		      	if (cliente_guardar == ""){
					cliente_guardar = respuesta.nombre_o_razon_social;
				}
		    	if ($('#razon_social_text').val()=='') {
					$('#razon_social_text').val(respuesta.nombre_o_razon_social);
				}
				if ($('#direccion_text').val()=='') {
					$('#direccion_text').val(respuesta.direccion);
				}
				if ($('#estado_text').val()=='') {
					$('#estado_text').val(respuesta.estado_del_contribuyente);
				}
				if ($('#condicion_text').val()=='') {
					$('#condicion_text').val(respuesta.condicion_de_domicilio);
				}
				if ($('#distrito_text').val()=='') {
					$('#distrito_text').val(respuesta.distrito);
				}
				if ($('#provincia_text').val()=='') {
					$('#provincia_text').val(respuesta.provincia);
				}
				if ($('#departamento_text').val()=='') {
					$('#departamento_text').val(respuesta.departamento);
				}
				if ($('#ubigeo_text').val()=='') {
					$('#ubigeo_text').val(respuesta.ubigeo);
				}
		    },
		    error: function (error) {
		    	swal({
					type: 'info',
					title: 'No se encontraron registros del RUC !',
					showConfirmButton: false,
					timer: 700
				})
		      	console.log(error.statusText);
		    },
		  });
	}; -->


	
<!-- 	// $(document).on('change','#slc_status',function (){
	// 	var estado = $("#slc_status option:selected").text();

	// 	if (estado=='SALIDA') {			
	// 		swal("Información","Si selecciona esta opción se dará salida al equipo !","info");		
	// 		}
	// 		console.log(estado);		
	// });

	// $(document).on('dblclick','.id-item',function(){
	//  	var element = $(this)[0].parentElement.parentElement;
	//  	var dni = $(element).attr("dni-cliente");

	//  	$.post("php/retornar-cliente.php",{dni},function(respuesta){
	 		
	//  		const datos = JSON.parse(respuesta);
	//  		// console.log(datos);
	//  		$("#nombres_cliente_text").val(datos.nombres);
	//  		$("#dni_cliente_text").val(datos.dni);
	//  		$("#telefono_cliente_text").val(datos.telefono);
	//  		$("#direccion_cliente_text").val(datos.direccion);
	//  		$("#modal_clientes").modal('hide');
	//  	})
	 	
	//  });
	//  
	//  
	//  	function cargar_tabla_modal_equipos(){
	// 	$.ajax({
	// 		url : "php/consulta-equipo.php",
	// 		method : "GET" ,
	// 		success : function(respuesta){

	// 			var datos = JSON.parse(respuesta);
 //                var cadena="";
	// 			for( i = 0 ; i<datos.length ; i++){
	// 				cadena+=`<tr><td>${datos[i]["equipo"]}</td></tr>`;             
 //                	}
	// 				$("#tabla_modal_equipos").html(cadena);
	// 				// console.log(cadena);
	// 		}
	// 	});

	// }; -->







<!-- 	$pdf->SetDrawColor(94,94,94);
		$pdf->SetFillColor(94,94,94);
		$pdf->Image('../img/fondo-banner.jpg',0,148,210);	

		$pdf->SetLineWidth(.3);

		$pdf->Rect(10, 178, 190, 16, 'D');
	    $pdf->Rect(10, 194, 190, 60, 'D');

	    $pdf->SetTextColor(255);
		$pdf->SetFont('Coolvetica','',14);
	    $pdf->SetXY(0,148 + 5);
	    $pdf->Cell(210,5,utf8_decode('CONSTANCIA DE ENTREGA'),0,1,'C',false);

	    $pdf->SetFont('Coolvetica','',12);
	    $pdf->SetXY(100,148 + 12);
	    $pdf->MultiCell(20,5,utf8_decode('OTM ' .$otm),0,'C', 0, 1, '' ,'', false);	 

	    $pdf->SetTextColor(0);
	    $pdf->SetFont('Arial','I',7);
	    $pdf->SetXY(170,288);
		$pdf->Cell(30,5,utf8_decode($fecha_salida),0,0,'C',false);


		$pdf->SetFont('Arial','',8);
		$pdf->SetXY(15,178);
		$pdf->Cell(15,5,utf8_decode('Cliente : '),0,0,'R',false);
		$pdf->SetXY(115,178);
		$pdf->Cell(15,5,utf8_decode('N° Documento : '),0,0,'R',false);
		$pdf->SetXY(15,182);
		$pdf->Cell(15,5,utf8_decode('Correo : '),0,0,'R',false);
		$pdf->SetXY(115,182);
		$pdf->Cell(15,5,utf8_decode('Teléf / Cel : '),0,0,'R',false);
		$pdf->SetXY(15,186);
		$pdf->Cell(15,5,utf8_decode('Dirección : '),0,0,'R',false);
		$pdf->SetXY(115,186);
		$pdf->Cell(15,5,utf8_decode($titulo_contacto),0,0,'R',false);

		$pdf->SetFont('Arial','BI',7);
		$pdf->SetXY(30,178);
		$pdf->Cell(70,5,utf8_decode(trim($cliente)),0,0,'L',false);
		$pdf->SetXY(130,178);
		$pdf->Cell(75,5,utf8_decode(trim($ruc_dni)),0,0,'L',false);
		$pdf->SetXY(30,182);
		$pdf->Cell(70,5,utf8_decode(trim($correo)),0,0,'L',false);
		$pdf->SetXY(130,182);
		$pdf->Cell(75,5,utf8_decode(trim($telefono)),0,0,'L',false);
		$pdf->SetXY(30,187);
		$pdf->MultiCell(70,3,utf8_decode(trim($direccion)),0,'L', 0, 2, '' ,'', false);
		$pdf->SetXY(130,186);
		$pdf->Cell(75,5,utf8_decode(trim($contacto)),0,0,'L',false);


		$pdf->SetFont('Arial','B',8);
		$pdf->SetXY(15,196);
		$pdf->Cell(20,4,utf8_decode('Equipo :'),0,0,'R');	
		$pdf->SetFont('Arial','',8);	
		$pdf->SetXY(80,196);
		$pdf->Cell(12,4,utf8_decode('Marca :'),0,0,'L');		
		$pdf->SetXY(122,196);
		$pdf->Cell(12,4,utf8_decode('Modelo :'),0,0,'L');
		$pdf->SetXY(160,196);
		$pdf->Cell(10,4,utf8_decode('Serie :'),0,0,'R');

		$pdf->SetFont('Arial','BI',8);
		$pdf->SetXY(40,196);
		$pdf->Cell(40,4,utf8_decode($equipo),1,0,'L');
		$pdf->SetXY(92,196);
		$pdf->Cell(30,4,utf8_decode($marca),1,0,'L');
		$pdf->SetXY(135,196);
		$pdf->Cell(25,4,utf8_decode($modelo),1,0,'L');
		$pdf->SetXY(170,196);
		$pdf->Cell(25,4,utf8_decode($serie),1,0,'L');
		
		$pdf->SetFont('Arial','I',8);
		$pdf->SetXY(155,174);
		$pdf->Cell(15,4,utf8_decode('Servicio : '),0,0,'L');
		$pdf->SetFont('Arial','BI',8);
		$pdf->Cell(30,4,utf8_decode($servicio),1,0,'L');

		$pdf->SetFont('Arial','I',8);
		$pdf->SetXY(100,174);
		$pdf->Cell(18,4,utf8_decode('F. Ingreso : '),0,0,'L');

		$pdf->SetFont('Arial','BI',8);
		$pdf->Cell(30,4,utf8_decode($fecha),1,0,'L');


		$pdf->SetXY(15,203);
		$pdf->SetFont('Arial','B',8);
		$pdf->Cell(20,15,utf8_decode('Diagnóstico :'),0,0,'R',false);
		$pdf->SetFont('Arial','',7);
		$pdf->SetTextColor(0);
		$pdf->Rect(40, 201, 155, 23, 'D');
		$pdf->SetXY(40,202);
		$pdf->MultiCell(155,3,utf8_decode($falla . "\n" .$diagnostico),0,'L', 0, 2, '' ,'', false);

		$pdf->SetXY(15,233);
		$pdf->SetFont('Arial','B',8);
		$pdf->MultiCell(20,4,utf8_decode('Reparación / Servicio :'),0,'R', 0, 1, '' ,'', false);
		$pdf->SetFont('Arial','',7);
		$pdf->SetTextColor(0);
		$pdf->Rect(40, 225, 155, 25, 'D');
		$pdf->SetXY(40,226);
		$pdf->MultiCell(155,3,utf8_decode($solucion),0,'J', 0, 1, '' ,'', false);

		$pdf->SetXY(40,246.5);
		$pdf->SetFont('Arial','',7);
		$pdf->Cell(30,4,utf8_decode('EQUIPO OPERATIVO'),0,0,'L',false);

		$pdf->SetFont('Arial','I',7);
		$pdf->SetXY(40,250);
		$pdf->Cell(155,3,utf8_decode('"SE DA LA CONFORMIDAD DE LO ENTREGADO POR PARTE DEL CLIENTE"'),0,0,'C',false);

		$pdf->SetFont('Arial','B',7);
		$pdf->SetXY(10,254);
	 	$pdf->MultiCell(190,4,utf8_decode($footer),0,'C', 0, 2, '' ,'', false);

		$pdf->SetLineWidth(.3);

	 	$pdf->Line(30,265,90,265);
	 	$pdf->Line(130,265,190,265);

	 	$pdf->SetFont('Arial','B',7);
	 	$pdf->SetXY(30,265);
	 	$pdf->Cell(60,5,utf8_decode('FIRMA TECNICO RESPONSABLE'),0,0,'C');
	 	
	 	$pdf->SetXY(145,265);
	 	$pdf->Cell(30,5,utf8_decode('FIRMA CLIENTE'),0,0,'C');
	 	
		$pdf->SetLineWidth(.1);
		$pdf->Image('../img/reporte-footer.png',0,273,210); -->



<!-- 
			// $(document).on('click','#btn_abrir_visulizador',function (){
	// 	$("#select_igv").val('0');
	// 	calcular_datos();
	// 	var otm = $('#text_otm_recibido').text();
	// 	$('#otm_encabezado_impresion').text("["+otm+"]");
	// 	// console.log(otm);
	// 	$.post('../supportnext2021/consulta-documentacion.php',{otm:otm,tipo_doc:"ticket"},function(respuesta){
	// 		var datos = JSON.parse(respuesta);
	// 		console.log(datos);
	// 		$('#tipo_doc_imprimir').text(datos.tipo);
	// 		$('#serie_imprimir').text(datos.serie +"-"+datos.numero);
	// 		if (datos.tipo == "TICKET DE VENTA") {
	// 			$('#select_igv').attr("disabled",true);
	// 		}
	// 		else{
	// 			$('#select_igv').attr("disabled",false);
	// 		}
	// 		$("#modal_impresion").modal("show");

	// 	});
	// }) -->



<!-- 	function cargar_tabla_marca(){
		$.ajax({
			url : "../supportnext2021/consulta-marca.php",
			method : "GET" ,
			success : function(respuesta){

				var cadena ="";
				cadena+=`<div class="align-items-center align-content-center justify-content-center text-center">
							<div class="col-sm-12">
							  <div class="row">
							    <div class="container-fluid m-0 p-0 border">
							        <div class="table-responsive">
							          <table class="table table-hover table-striped texto">
							            <thead class="bg-dark text-light">
											<tr>
												<th class="col-sm-10">Marca</th>
												<th class="col_delete_marca"></th>
											</tr>
											</thead>
								<tbody class ="bg-light" id="body_marcas">`;
								$("#tabla_marcas").html(cadena);

				var datos = JSON.parse(respuesta);
				console.log(datos[0].success);

				if (datos[0].success == true) {

					for( i = 0 ; i<datos.length ; i++){
					cadena+=`
							<tr marca="${datos[i]["marca"]}" id-marca="${datos[i]["id_marca"]}">			
								<td contenteditable id="id_marca${datos[i]["id_marca"]}" class="align-middle py-2 m-0 px-1 text-justify edit_marca">${datos[i]["marca"]}</td>
								<td class="align-middle p-1 m-0 col_delete_marca"><a class="ml-1 btn btn-danger btn-sm btn-group-sm fa fa-times btn-eliminar-marca"></a></td>
							</tr>`;             
	            			}
	            			cadena+=`</tbody>
									</table>  
					        	   </div>
					   	 		</div>
					  		</div>
					  	</div>
					</div>`;
					
					$("#tabla_marcas").fadeIn(300).html(cadena);
					
					if (delete_marcas == "false") {
						$(".col_delete_marca").hide();
					}

					if (actualizar_marcas == "false") {
						$('#body_marcas td').each(function(){		
					        $('#'+$(this).attr('id')).prop('contenteditable', false);
					    });
					}				
				}
				else if (datos[0].success == 1) {
					swal({
						type: 'info',	title: 'Error al cargar registros de Marca !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
				else if (datos[0].success == 2) {
					console.log("No hay marcas");
				}
				else{
					swal({
						type: 'error',	title: 'Error no identificado al cargar registros de Marca !',
						showConfirmButton: false,	allowOutsideClick: true
					})	
				}
			},
			error: function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar registros de Marca !',
					showConfirmButton: false,	allowOutsideClick: true
				})
			}
		});
	}; -->





<!-- 	function cargar_tabla_clientes(){
		$.ajax({
			url : "../supportnext2021/consulta-clientes.php",
			method : "GET" ,
			success : function(respuesta){

				var cadena = "";
				var datos = JSON.parse(respuesta);
				console.log(datos[0].success);

				if (datos[0].success == true) {

					for( i = 0 ; i < datos.length ; i++){
		                cadena+=`
		                		<tr dni-cliente="${datos[i]["dni"]}">
		                           	<td id="dni${datos[i]["dni"]}" class="py-2 m-0 px-1 align-middle edit_client ${datos[i]["dni"]} text-justify">${datos[i]["dni"]}</td>
		                           	<td id="nombres${datos[i]["dni"]}" class="py-2 m-0 px-1 align-middle edit_client ${datos[i]["dni"]} text-justify">${datos[i]["nombres"]}</td>
		                           	<td contenteditable id="telef${datos[i]["dni"]}" class="py-2 m-0 px-1 align-middle edit_client ${datos[i]["dni"]} text-justify">${datos[i]["telefono"]}</td>
		                           	<td contenteditable id="dir${datos[i]["dni"]}" class="py-2 m-0 px-1 align-middle edit_client ${datos[i]["dni"]} text-justify">${datos[i]["direccion"]}</td>
		                           	<td contenteditable id="email${datos[i]["dni"]}" class="py-2 m-0 px-1 align-middle edit_client ${datos[i]["dni"]} text-justify">${datos[i]["correo"]}</td>
		                           	<td class="align-middle p-1 m-0 col_delete_cliente"><a class="btn btn-danger btn-sm btn-group-sm fa fa-times btn-eliminar-cliente"></a></td>
		                        </tr>`;
		               			}
			            		cadena+=`
			            				</tbody>
										</table>  
						        	</div>
						    	</div>
						  	</div>
						  </div>
						</div>`;

					// $("#body_clientes").fadeIn(300).html(cadena);
					
					if (delete_clientes == "false") {
						$('.col_delete_cliente').hide();
					}
					
					if (actualizar_clientes == "false") {
						$('#body_clientes td').each(function(){		
					        $('#'+$(this).attr('id')).prop('contenteditable', false);
					    });
					}
				}
				else if (datos[0].success == 1) {
					swal({
						type: 'info',	title: 'Error al cargar registros de Clientes !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
				else if (datos[0].success == 2) {
					console.log("No hay clientes");	
				}
				else{
					swal({	type: 'error',	title: 'Error no identificado al cargar registros de Clientes !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
			},
			error: function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar registros de Clientes !',
					showConfirmButton: false,	allowOutsideClick: true
				})
				console.log(error);
			}
		});
	}; -->

	
<!-- <div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_ingreso"> Orden Trabajo &nbsp; <i class="fa fa-print"></i></a>
							</div>

							<div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_salida"> Constancia Entrega  &nbsp; <i class="fa fa-print"></i></a>
							</div>

							<div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_informe"> Informe Servicio  &nbsp; <i class="fa fa-print"></i></a>
							</div>

							<div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_factura"> Factura  &nbsp; <i class="fa fa-print"></i></a>
							</div>

							<div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_boleta"> Boleta  &nbsp; <i class="fa fa-print"></i></a>
							</div>

							<div class="col-sm-12 m-2">
								<a class="btn btn-next text-capitalize col-sm-5" href="#" id="btn_print_ticket"> Ticket  &nbsp; <i class="fa fa-print"></i></a>
							</div> -->



							<!-- <div class="dropdown-submenu">
				      	<a  class="dropdown-item text-dark" tabindex="-1" href="#">Factura</a>
				        <ul class="dropdown-menu">
				          	<a class="dropdown-item text-dark" href="#">Factura</a>
							<a class="dropdown-item text-dark" href="#">Factura A4</a>
				        </ul>
				      </div>
				      <div class="dropdown-submenu">
				      	<a  class="dropdown-item text-dark" tabindex="-1" href="#">Boleta</a>
				        <ul class="dropdown-menu">
				          	<a class="dropdown-item text-dark" href="#">Boleta</a>
							<a class="dropdown-item text-dark" href="#">Boleta A4</a>
				        </ul>
				      </div> -->



<!-- 
				      	function cargar_tabla_equipos(){
			$.ajax({
				url : "../supportnext2021/consulta-equipo.php",
				method : "GET" ,
				success : function(respuesta){
					var cadena="";
					var datos = JSON.parse(respuesta);
					console.log(datos[0].success);

					if (datos[0].success == true) {

						for( i = 0 ; i<datos.length ; i++){
							cadena+=`
							<tr id-equipo="${datos[i]["id_equipo"]}" equipo="${datos[i]["equipo"]}">
								<td contenteditable id="id_equipo${datos[i]["id_equipo"]}" class="align-middle py-2 m-0 px-1 text-justify edit_equipo">${datos[i]["equipo"]}</td>
								<td class="align-middle p-1 m-0 col_delete_equipo"><a class="ml-1 btn btn-danger fa fa-times btn-eliminar-equipo btn-sm btn-group-sm"></a></td>
							</tr>`;             
		                }

						$("#body_equipos").html(cadena);
						
					if (delete_equipos == "false") {
							$(".col_delete_equipo").hide();
					}
					if (actualizar_equipos == "false") {
						$('#body_equipos td').each(function(){		
							$('#'+$(this).attr('id')).prop('contenteditable', false);
						});
					}					
				}
				else if (datos[0].success == 1) {
					swal({
						type: 'info',	title: 'Error al cargar registros de Equipo !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
				else if (datos[0].success == 2) {
					console.log("No hay Equipos");
				}
				else{
					swal({
						type: 'error',	title: 'Error no identificado al cargar registros de Equipo !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
			},
			error: function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar registros de Equipo !',
					showConfirmButton: false,	allowOutsideClick: true
				})
		    }
		});
	}; -->

<!-- 		function cargar_tabla_estatus(){
		$.ajax({
			url : "../supportnext2021/consulta-estatus.php",
			method : "GET" ,
			success : function(respuesta){
				var cadena = "";
				// console.log(respuesta);
				var datos = JSON.parse(respuesta);
				console.log(datos[0].success);

                if (datos[0].success == true) {
                	for( i = 0 ; i<datos.length ; i++){
						cadena+=`
								<tr status="${datos[i]["status"]}" id-status="${datos[i]["id_status"]}">
									<td contenteditable id="status${datos[i]["id_status"]}" class="align-middle py-2 m-0 px-1 text-justify edit_status">${datos[i]["status"]}</td>
									<td class="align-middle p-1 m-0 col_delete_status"><a class="ml-1 btn btn-danger fa fa-times btn-sm btn-group-sm btn-eliminar-status"></a></td>
								</tr>`;             
	                	}
		            	
					$("#body_status").fadeIn(300).html(cadena);
					
					if (save_estatus == "false") {
						$("#btn-guardar-status").hide();
					}
					if (delete_status == "false") {
						$(".col_delete_status").hide();
					}
					if (actualizar_status == "false") {
						$('#body_status td').each(function(){		
					        $('#'+$(this).attr('id')).prop('contenteditable', false);
					    });
					}
					$("#datos").html('');
					
                }
                else if (datos[0].success == 1) {
                	swal({
						type: 'info',	title: 'Error al cargar registros de Status !',
						showConfirmButton: false,	allowOutsideClick : true
					})
                }
                else if (datos[0].success == 2) {
                	console.log("No hay status");
                }
                else if (datos[0].success == "login") {
                	window.location="../next/index.php";
                }
                else{
                	swal({
						type: 'error',	title: 'Error no identificado al cargar registros de Status !',
						showConfirmButton: false,	allowOutsideClick : true
					})	
                }
			},
			error: function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar registros de Status !',
					showConfirmButton: false,	allowOutsideClick : true
				})
			}
		});
	}; -->

<!-- 
function cargar_tabla_usuarios(){

		$.ajax({
			url : '../supportnext2021/consulta-usuarios.php',
			method : "GET",
			success : function(respuesta){
				// console.log(respuesta);
				var cadena="";		
				var datos = JSON.parse(respuesta);
				console.log(datos[0].success);

				if (datos[0].success == true) {
					for (i = 0; i < datos.length; i++) {
							cadena+=
							`<tr id-usuario="${datos[i]["id_usuario"]}" usuario="${datos[i]["usuario"]}">
								<td id="usuario${datos[i]["id_usuario"]}" class="text-justify align-middle p-1 m-0 edit_user">${datos[i]["usuario"]}</td>
								<td contenteditable id="clave${datos[i]["id_usuario"]}" class="text-justify align-middle p-1 m-0 edit_user">${datos[i]["clave"]}</td>
								<td id="priv${datos[i]["id_usuario"]}" class="text-justify align-middle p-1 m-0 edit_user"><select class="form-control slc_editar_usuario" disabled data="${datos[i]["id_privilegio"]}" id="slc_edit${datos[i]["id_usuario"]}"></select></td>
								<td contenteditable id="est${datos[i]["id_usuario"]}" class="text-center align-middle p-1 m-0 edit_user">${datos[i]["estado"]}</td>
								<td class="align-middle p-1 m-0 col_ver_privilegios"><a class="btn-sm btn-group-sm btn btn-warning fa fa-key btn-permiso-usuario"></a></td>
								<td class="align-middle p-1 m-0 col_delete_usuarios"><a class="btn-sm btn-group-sm btn btn-danger fa fa-times btn-eliminar-usuario"></a></td>
							</tr>`;
					}
						
					// <td id="priv${datos[i]["id_usuario"]}" class="text-justify align-middle p-1 m-0 edit_user">${datos[i]["privilegio"]}</td>
					$("#body_usuarios").fadeIn(300).html(cadena);

					if (mostrar_privilegios!== "ADMINISTRADOR") {
						$('.col_ver_privilegios').hide();
					}

					if (actualizar_usuarios == "false") {
						$('#body_usuarios td').each(function(){		
				           	// console.log($(this).attr('id'));
				           	$('#'+$(this).attr('id')).prop('contenteditable', false);
				        }); 
					}

					if (mostrar_usuarios == "false") {
						$('#slc_tipo_usuario').prop('disabled', true);
					}
					console.log(save_usuarios);

					if (save_usuarios == "false") {
						$("#btn-guardar-usuario").hide();
					}
					else{
						$("#btn-guardar-usuario").show();
					}

					if (delete_usuarios == "false") {
						$('.col_delete_usuarios').hide();
					}
					else{
						$('.col_delete_usuarios').show();						
					}
					cargar_slc_tipo_usuarios();	
					$("#datos").html('');

					// 	$('#body_usuarios tr').each(function(){
					// 		var dts = $(this).find('td');
					// 		var element = $(this)[0];			
					// 		var clave = dts.eq(1).attr('id');
					// 		var estado = dts.eq(3).attr('id');
					// 		// console.log(clave + estado);
					// 		// $('#'+$(this).attr('id')).prop('contenteditable', true);
					//        });		
						
					}
					else if (datos[0].success == 1) {
						swal({
							type: 'info',	title: 'Error al ejecutar consulta al cargar tabla Usuarios !',
							showConfirmButton: false,	allowOutsideClick: true
						})	
					}
					else if (datos[0].success == 2) {	
						console.log("No hay usuarios");						
					}
					else if (datos[0].success == "login") {	
						console.log("Ir al inicio Login");
						// window.location="../next/index.php";						
					}
					else{
						swal({
							type: 'error',	title: 'Error no identificado al cargar tabla Usuarios !',
							showConfirmButton: false,	allowOutsideClick: true
						})
					}		
			},
			error: function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar tabla Usuarios !',
					showConfirmButton: false,	allowOutsideClick: true
				})
				console.log(error);
			}
		});
	}; -->



<!-- 
	function cargar_tabla_tipo_usuario(){
			var cadena= "";
			$.get('../supportnext2021/consulta-tipo-usuarios.php',function(respuesta){
				// console.log(respuesta);
				var datos = JSON.parse(respuesta);
				console.log(datos[0].success);

				if (datos[0].success == true) {
					for( i = 0 ; i<datos.length ; i++){
						cadena+=`
						<tr id="${datos[i]["id_tipo_usuario"]}">			
							<td contenteditable id="id_tpu${datos[i]["id_tipo_usuario"]}" class="align-middle py-2 m-0 px-1 text-justify edit_tipo_usuario">${datos[i]["privilegio"]}</td>
							<td class="align-middle p-1 m-0 col_delete_tipo_usuario"><a class="ml-1 btn btn-danger btn-sm btn-group-sm fa fa-times btn-eliminar-tipo-usuario"></a></td>
						</tr>`;             
	            	}
	            	
	            	$("#body_tipo_usuarios").fadeIn(300).html(cadena);
	            	
	            	if (actualizar_t_usuarios == "false") {
	            		$('#body_tipo_usuarios td').each(function(){		
					        $(this).prop('contenteditable', false);
					    });
	            	}
	            	if (delete_t_usuarios == "false") {
	            		$('.col_delete_tipo_usuario').hide();
	            	}
				}
				else if (datos[0].success == 1) {
					swal({
						type: 'info',	title: 'Error al cargar Tipos de Usuario !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
				else if (datos[0].success == 2) {
					console.log("No hay marcas");
				}
				else{
					swal({
						type: 'error',	title: 'Error no identificado al cargar Tipos de Usuario !',
						showConfirmButton: false,	allowOutsideClick: true
					})	
				}
			}).fail(function (error) {
				swal({
					type: 'error',	title: 'Error desconocido al cargar Tipos de Usuario !',
					showConfirmButton: false,	allowOutsideClick: true
				})
			})
	}; -->
<!-- 
		function cargar_tabla_documentacion(){
		
		var cadena = "";	
		$.post('../supportnext2021/consulta-documentacion.php',function(respuesta){

			var datos = JSON.parse(respuesta);
			console.log(datos[0].success);
			if (datos[0].success == true) {

				for (i = 0; i < datos.length;i++){

					cadena+=`
					<tr id="${datos[i]["ruc_emisor"] + "-" + datos[i]["codigo_documento"]+"-"+ datos[i]["serie_completa"]}">
						<td class="align-middle p-0 px-1 py-2">${datos[i]["serie_completa"]}</td>
						<td class="align-middle p-0 px-1 py-2 text-justify">${datos[i]["documento"]}</td>
						<td class="align-middle p-0 px-1 py-2">${datos[i]["fecha"]}</td>
						<td class="align-middle p-0 px-1 py-2">${datos[i]["documento_cliente"]}</td>
						<td class="align-middle p-0 px-1 py-2 text-justify">${datos[i]["cliente"]}</td>
						<td class="align-middle p-0 px-1 py-2 text-right">${currency(datos[i]["gravado"])}</td>
						<td class="align-middle p-0 px-1 py-2 text-right">${currency(datos[i]["exonerado"])}</td>
						<td class="align-middle p-0 px-1 py-2 text-right">${currency(datos[i]["total_igv"])}</td>
						<td class="align-middle p-0 px-1 py-2 text-right">${currency(datos[i]["importe_total"])}</td>`;
						
						if ((datos[i]["estado"]).trim() == "0" && (datos[i]["documento"]!=="TICKET DE VENTA")) {
							cadena+=`<td class="align-middle p-0 px-1 py-0"><a class="btn_enviar_sunat btn btn-primary disabled btn-sm text-capitalize">Enviado</a></td>
							<td class="align-middle p-0 px-1 py-1"><a class="badge bg-success status_ingreso">Aceptado</a></td>`;
						}
						else if (datos[i]["documento"]!=="TICKET DE VENTA"){
							cadena+=`<td class="align-middle p-0 px-1 py-0"><a class="btn_enviar_sunat btn btn-primary btn-sm text-capitalize">Enviar</a></td>
							<td class="align-middle p-0 px-1 py-2"><a class="badge bg-danger status_ingreso">No Enviado</a></td>`;
						}
						else{
							cadena+=`<td class="align-middle p-0 px-1 py-2"></td>
							<td class="align-middle p-0 px-1 py-1"></td>`;
						}

						if (datos[i]["documento"]=="TICKET DE VENTA") {
							cadena+=`
								<td class="align-middle p-0 px-1 py-1"><a class="btn_detalle_doc text-capitalize fa fa-plus px-1 font-weight-bold" href="#">&nbsp;Ver</a></td>
								<td class="align-middle p-0 px-1 py-1">							
									<a class="btn btn-dark btn_ticket_documentacion" data="0" href="#"><i class="fa fa-print px-1"></i></a>
								</td>`;
						}
						else{
							cadena+=`
								<td class="align-middle p-0 px-1 py-1"><a class="btn_detalle_doc text-capitalize fa fa-plus px-1 font-weight-bold" href="#">&nbsp;Ver</a></td>
								<td class="align-middle p-0 px-1 py-1">							
									<div class="btn-group" id="menu_opciones">
									  	<a class="btn btn-dark text-capitalize dropdown-toggle dropdown-toggle-split"data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									  	<i class="fa fa-print"></i>
									  	<span class="sr-only">Toggle Dropdown</span>&nbsp; &nbsp;</a>
									  	<div class="dropdown-menu">
									    	<a class="dropdown-item text-dark btn_ticket_documentacion" data="1" href="#">Ticket</a>
									   		<a class="dropdown-item text-dark btn_a4_documentacion" data="a4" href="#">A4</a>
									</div>
								</div>							
							</td>`;
						}
						
					cadena+=`</tr>`;
				}
					
				$("#tabla_documentacion").fadeIn(300).html(cadena);			
					
			}
			else if (datos[0].success == 1) {
				swal({
					type: 'info',	title: 'Error al ejecutar consulta al buscar datos !',
					showConfirmButton: false,	allowOutsideClick : true
				})
			}
			else if (datos[0].success == 2) {				
				console.log("No se encontraron registros al buscar datos");				
			}
			else{
				swal({
					type: 'error',	title: 'Error no identificado al buscar datos !',
					showConfirmButton: false,	allowOutsideClick : true
				})		
			}
		}).fail(function(error){	      	
			swal({
				type: 'error',	title: 'Error desconocido al buscar datos !',
				showConfirmButton: false,	allowOutsideClick : true
			})    	 
		})					
	} -->



<!-- 
		function filtrar_otm(otm){
		$.post('../supportnext2021/retornar-ingreso.php',{buscar_otm:otm.trim()},function(respuesta){
	   		var datos = JSON.parse(respuesta);
	   		console.log(datos[0].success);
	    	if (datos[0].success == true) {
	    		var datos = JSON.parse(respuesta);
		    	console.log(datos[0].success);
		    	var otm = datos[0].otm;
		    	var nombres = datos[0].nombres;
		    	var dni = datos[0].dni;
		    	var telefono = datos[0].telefono;
		    	var fecha = datos[0].fecha;
		    	var direccion = datos[0].direccion;
		    	var equipo = datos[0].equipo;
		    	var marca = datos[0].marca;
		    	var modelo = datos[0].modelo;
		    	var serie = datos[0].serie;
				var descripcion = datos[0].descripcion;
		    	var falla = datos[0].falla;
		    	var estado = datos[0].estado;
		    	var servicio = datos[0].servicio;
				var contacto = datos[0].contacto;
				var costo = datos[0].costo;

		    	cargar_detalle_ingreso(otm,nombres,dni,telefono,fecha,direccion,correo,equipo,marca,modelo,serie,descripcion,falla,estado,servicio,contacto,costo,0);
		    	cargar_tabla_detalle_ingreso(otm.trim());
		    	validar_salida(otm.trim());
				cargar_slc_status();
	    	}
	    	else if (datos[0].success == 1) {			
				swal({
					type: 'info',	title: 'Error al buscar equipo ingresado !',
					showConfirmButton: false,	allowOutsideClick : true
				})	
			}
			else if (datos[0].success == 2) {
				swal({
					type: 'info',	title: 'No se encontraron registros del equipo ingresado !',
					showConfirmButton: false,	allowOutsideClick : true
				})
			}
			else{
				swal({
					type: 'error',	title: 'Error no identificado al buscar equipo ingresado!',
					showConfirmButton: false,	allowOutsideClick : true
				})
			}    	
	    })	
	} -->

	<!-- 	//////////////////////////BUSCAR MY EQUIPO    //////////////////////
	$(document).on('click','#btn_my_equipo',function(){
		var otm = $('#buscar').val();

		if (otm.trim()!==''){ 
			$.post('../supportnext2021/retornar-ingreso.php',{otm:otm.trim()},function(respuesta){
		    	console.log(respuesta);

		    	if (respuesta == 1) {			
					swal({
						type: 'info',
						title: 'No se encontraron registros !',
						showConfirmButton: false,
						allowOutsideClick : true
					})
				}
				else{
					var datos = JSON.parse(respuesta);
			    	console.log(datos);
			    	var otm = datos.otm;
			    	var nombres = datos.nombres;
			    	var dni = datos.dni;
			    	var telefono = datos.telefono;
			    	var fecha = datos.fecha;
			    	var direccion = datos.direccion;
			    	var equipo = datos.equipo;
			    	var marca = datos.marca;
			    	var modelo = datos.modelo;
			    	var serie = datos.serie;
					var descripcion = datos.descripcion;
			    	var falla = datos.falla;
			    	var estado = datos.estado;
					var servicio = datos.servicio;
			    	var correo = datos.correo;
					var contacto = datos.contacto;
					var costo = datos.costo;

			    	$('#inicio').hide();
					$('#mantenimientos').hide();
					$('#ingresos').hide();
					$('#mi-equipo').hide();		
					$("#datos").html('');	
			    	$("#modal_inicio").modal('hide');
			    	
			    	cargar_detalle_ingreso(otm.trim(),nombres.trim(),dni.trim(),telefono.trim(),fecha.trim(),direccion.trim(),correo.trim(),equipo.trim(),marca.trim(),modelo.trim(),serie.trim(),descripcion.trim(),falla.trim(),estado,servicio,contacto,costo,1);
			    	cargar_tabla_detalle_ingreso(otm.trim());
			    	// $().attr("disabled");			  					 
				}

		    }).fail(function(error){	      	
				swal({
					type: 'error',	title: 'Error desconocido !',
					showConfirmButton: false,	allowOutsideClick : true
				})	      	 
			})
		}
		else{
			swal({
				type: 'info',	title: 'Ingrese el texto a buscar !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
	}) -->


<!-- 	// if ($tipo_documento == "TICKET DE VENTA") {
						
					// 	$consulta = "SELECT MAX(NUMERO_COMPROBANTE) FROM DOCUMENTACION_SOPORTE WHERE DOCUMENTO = '$tipo_documento'";
					// 	$serie = "T002";

					// 	$ejecutar = pg_query($conexion,$consulta);

					// 	if (!$ejecutar) {
					// 		$json =array('success' => 1);
					// 		die();
					// 	}
					// 	else{
					// 		if (pg_num_rows($ejecutar)>0) {
					// 			$data = pg_fetch_row($ejecutar);				
					// 			$numeracion = "A".$data[0];
					// 			$numeracion++;
					// 			$numeracion = substr($numeracion, 1,8);
					// 			$numeracion = trim($numeracion);
					// 			$serie = $data[1];
					// 		}
					// 		else{
					// 			$numeracion = "00000001";
					// 			$serie = "T002";
					// 		}
					// 	}
					// }
					// else if ($tipo_documento == "FACTURA") {
						
					// 	$consulta = "SELECT MAX(NUMERO_COMPROBANTE),SERIE FROM DOCUMENTACION_SOPORTE WHERE DOCUMENTO = '$tipo_documento' GROUP BY SERIE";
					// 	$serie = "F002";

					// 	$ejecutar = pg_query($conexion,$consulta);

					// 	if (!$ejecutar) {
					// 		$json =array('success' => 1);
					// 		die();
					// 	}
					// 	else{
					// 		if (pg_num_rows($ejecutar)>0) {
					// 			$data = pg_fetch_row($ejecutar);				
					// 			$numeracion = "A".$data[0];
					// 			$numeracion++;
					// 			$numeracion = substr($numeracion, 1,8);
					// 			$numeracion = trim($numeracion);
					// 			$serie = $data[1];
					// 		}
					// 		else{
					// 			$numeracion = "00000001";
					// 			$serie = "F002";
					// 		}						
					// 	}					
					// }
					// else if ($tipo_documento == "BOLETA") {
						
					// 	$consulta = "SELECT MAX(NUMERO_COMPROBANTE),SERIE FROM DOCUMENTACION_SOPORTE WHERE DOCUMENTO = '$tipo_documento' GROUP BY SERIE";
					// 	$serie = "B002";

					// 	$ejecutar = pg_query($conexion,$consulta);

					// 	if (!$ejecutar) {
					// 		$json =array('success' => 1);
					// 		die();
					// 	}
					// 	else{
					// 		if (pg_num_rows($ejecutar)>0) {
					// 			$data = pg_fetch_row($ejecutar);				
					// 			$numeracion = "A".$data[0];
					// 			$numeracion++;
					// 			$numeracion = substr($numeracion, 1,8);
					// 			$numeracion = trim($numeracion);
					// 			$serie = $data[1];
					// 		}
					// 		else{
					// 			$numeracion = "00000001";
					// 			$serie = "B002";
					// 		}						
					// 	}					
					// } -->



<!-- 
					function extraer_diagnostico(otm,falla){

		$.post('../supportnext2021/consulta-solucion.php',{otm_diagnostico:otm},function(respuesta){
			
			try{
				var datos = JSON.parse(respuesta);
				
				if (datos.success == true) {
					var diagnostico = datos[0].diagnostico;
					var solucion = datos[0].solucion;

					guardar_informe_servicio(otm,falla,diagnostico,solucion,'');
					console.log("Diagnostico : " + diagnostico);
					console.log("Solucion : " + solucion);
					solucion = false;
				}
				else if (datos.success == 1) {
					swal({
						type: 'info',title: 'Error al ejecutar consulta de extraer diagnóstico !',
						showConfirmButton: false,allowOutsideClick: true
					})
				}
				else if (datos.success == 2) {
					solucion = false;
					console.log('No se encontraron registros del diagnóstico del equipo !');
				}
				else{
					swal({
						type: 'error',title: 'Error no identificado al extraer diagnóstico !',
						showConfirmButton: false,allowOutsideClick: true
					})
				}
			}
			catch (e){
				swal({ 
					type: 'error',	title: e, timer:1000,
					showConfirmButton: false,	allowOutsideClick : true
				})
				console.log(e);
			}
		})
	} -->

	<!-- 	function validar_diagnostico(otm){
		
		$.post('../supportnext2021/consulta-diagnostico.php',{otm},function(respuesta){
	    	
	    	try{
	    		var datos = JSON.parse(respuesta);
		    	// console.log(datos[0]);

		    	var falla = datos[0].falla;
		    	var diagnostico = datos[0].diagnostico;
		    	var solucion = datos[0].solucion;

		    	if (datos[0].success == true) {
		    		//TRUE NOS DEVUELVE CUANDO YA EWXISTE REGISTRADO EL INFORME 
		    		//NOS DEVUELVE LOS DATOS DE DIAGNOSTICO Y FALLA Y LO 
		    		
		    	}
		    	else if (datos[0].success == 1) {
		    		swal({
						type: 'info',	title: 'Error al consultar registro de Informe !',
						showConfirmButton: false,	allowOutsideClick : true
					})
		    	}
		    	else if (datos[0].success == 2) {
		    		//NO HAY DETALLES DE STATUS GUARDADOS 
		    		swal({
						type: 'info',	title: 'No se ha encontrado ningún Status del Equipo correspondiente !',
						showConfirmButton: false,	allowOutsideClick : true
					})
		    	}
		    	else if (datos[0].success == 3) {
		    		swal({
						type: 'info',	title: 'Primero debe realizar el Status "DIAGNOSTICO" del Equipo correspondiente !',
						showConfirmButton: false,	allowOutsideClick : true
					})
		    	}
	    	}
	    	catch(e){
				swal({
					type: 'error',	title: e,
					showConfirmButton: false,	allowOutsideClick : true
				})
				console.log(e);
			} 	
	    })  
	} -->


<!-- 	// function save_informe_general(otm,falla,diagnostico,solucion,observaciones){

	//  	$.post('../supportnext2021/consulta-imprimir.php',{otm},function(respuesta){

	// 		var datos = JSON.parse(respuesta);
	// 		console.log(datos[0].success);

	// 		if (datos[0].success == true) {

	// 			guardar_informe_general(otm,falla,diagnostico,solucion,observaciones,status_servicio,status_equipo);
					
	// 		}
	// 		else if (datos[0].success == 1) {
	// 			swal({
	// 				type: 'info',	title: 'Error al consultar Informe !',
	// 				showConfirmButton: false,	allowOutsideClick : true
	// 			})
	// 		}
	// 		else if (datos[0].success == 2) {

	// 			if (otm.trim() == '' ) {
	// 				swal({
	// 					type: 'info',itle: 'No se podido obtener el otm del informe !',
	// 					showConfirmButton: false,allowOutsideClick : true
	// 				})
	// 			}
	// 			else if (falla.trim() == '' ) {
	// 				swal({
	// 					type: 'info',title: 'Primero debe realizar la falla presentada del Equipo correspondiente !',
	// 					showConfirmButton: false,allowOutsideClick : true
	// 				})
	// 			}
	// 			else if (diagnostico.trim() == '' ) {
	// 				swal({
	// 					type: 'info',	title: 'Primero debe realizar el Status "DIAGNOSTICO" del Equipo correspondiente !',
	// 					showConfirmButton: false,	allowOutsideClick : true
	// 				})
	// 			}
	// 			else if (status_servicio == '' ) {
	// 				swal({
	// 					type: 'info',	title: 'Primero debe realizar el Status de servicio del Equipo correspondiente !',
	// 					showConfirmButton: false,	allowOutsideClick : true
	// 				})
	// 			}
	// 			else if (status_equipo == '' ) {
	// 				swal({
	// 					type: 'info',	title: 'Seleccione como quedó el estado del Equipo "OPERATIVO / INOPERATIVO" !',
	// 					showConfirmButton: false,	allowOutsideClick : true
	// 				})
	// 			}
	// 			else{
	// 				guardar_informe_servicio(otm,falla.trim().toUpperCase(),diagnostico.trim().toUpperCase(),solucion.trim().toUpperCase(),observaciones.trim().toUpperCase());
	// 				swal({
	// 					type: 'success',title: 'Informe generado correctamente !',
	// 					showConfirmButton: false,timer : 700
	// 				})
	// 				console.log('Informe generado correctamente !');
	// 			}	
	// 		}
	// 		else{
	// 			swal({
	// 				type: 'error',	title: 'Error no identificado al consultar Informe !',
	// 				showConfirmButton: false,	allowOutsideClick : true
	// 			})
	// 		}

	// 	}).fail(function(error){	      	
	// 		swal({
	// 			type: 'error',	title: 'Error desconocido al consultar Informe !',
	// 			showConfirmButton: false,	allowOutsideClick : true
	// 		})
	// 		console.log(error);	      	 
	// 	})
	// } -->


<!-- function guardar_informe_general(otm,falla,diagnostico,solucion,observaciones,status_servicio,status_equipo){
		
		if (otm.trim() == '' ) {
			swal({
				type: 'info',	title: 'No se podido obtener el otm del informe !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
		else if (falla.trim() == '' ) {
			swal({
				type: 'info',	title: 'Primero debe realizar la falla ingresada del Equipo correspondiente !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
		else if (diagnostico.trim() == '' ) {
			swal({
				type: 'info',	title: 'Primero debe realizar el Status "DIAGNOSTICO" del Equipo correspondiente !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
		else if (status_servicio == '' ) {
			swal({
				type: 'info',	title: 'Primero debe realizar el Status de servicio del Equipo correspondiente !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
		else if (status_equipo == '' ) {
			swal({
				type: 'info',	title: 'Seleccione como quedó Estado del Equipo "OPERATIVO / INOPERATIVO" !',
				showConfirmButton: false,	allowOutsideClick : true
			})
		}
		else{

			const datos = {
				otm : otm,
				falla : falla.trim().toUpperCase(),
				diagnostico : diagnostico.trim().toUpperCase(),
				solucion : solucion.trim().toUpperCase(),
				observaciones : observaciones.trim().toUpperCase(),
				status_servicio : status_servicio.trim().toUpperCase(),
				status_equipo : status_equipo.trim().toUpperCase()
			}

			$.post('../supportnext2021/update-informe.php',datos,function(respuesta){

				console.log(respuesta);
				if (respuesta == 0) {
					// $('.status_servicio').attr('checked', false);
					// $('.status_equipo').attr('checked', false);
					
					swal({
						type: 'success',title: 'Informe general realizado correctamente !',
						showConfirmButton: false,	timer : 700
					})		
				}
				else if(respuesta == 1){
					swal({
						type: 'info',	title: 'Error al guardar nuevo Informe !',
						showConfirmButton: false,	allowOutsideClick : true
					})	
				}
				else if(respuesta == 2){
					swal({
						type: 'info',	title: 'No se encontró informe con N° OTM : '+ otm + ' !',
						showConfirmButton: false,	allowOutsideClick : true
					})	
				}
				else{
					swal({
						type: 'error',	title: 'Error no identificado al guardar nuevo Informe !',
						showConfirmButton: false,	allowOutsideClick : true
					})
				}

			}).fail(function(error){	      	
				swal({
					type: 'error',	title: 'Error desconocido al guardar nuevo Informe !',
					showConfirmButton: false,	allowOutsideClick : true
				})
				console.log(error);	      	 
			})		
		}
	} -->




	<div class="contenedor">
        <div class="row">
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div> 
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div>
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div>
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div>
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div>
            <div class="card_general">
                <img src="img/300x400.png" alt="" class="card_img_producto">
                <div class="informacion">
                    <h1>Laptop</h1>
                    <p class="fecha">Fecha Salida : 09/11/2021</p>
                </div>
                <div class="precio">
                    <div class="box_precio">
                        <span class="precio1"><strike>S/. 35.00</strike></span>
                        <span class="precio2"><b>S/. 30.00</b></span>
                    </div>
                    <span class="shopping"><i class="fa fa-cart-plus"></i></span>
                </div>
            </div>
        </div>
    </div>


<!-- 
    else{
				
				$consulta = "UPDATE USUARIO SET CLAVE = '$clave', ID_PRIVILEGIO = '$privilegio', ESTADO = '$estado' WHERE ID_USUARIO = '$id_usuario'";
				$ejecutar = pg_query($conexion,$consulta);
				
				if (!$ejecutar) {
					$error = 1;
				}
				else{
					$consulta = "SELECT ID_USUARIO,PRIVILEGIO FROM USUARIO INNER JOIN TIPO_USUARIO ON USUARIO.ID_PRIVILEGIO = TIPO_USUARIO.ID_TIPO_USUARIO WHERE PRIVILEGIO = 'MASTER'";
					$ejecutar = pg_query($conexion,$consulta);
					
					if (!$ejecutar) {
						$error = 1;
					}
					else{
						if (pg_num_rows($ejecutar)==1) {
							$datos = pg_fetch_row($ejecutar);
							$id_usuario = $datos[0];

							$consulta = "UPDATE PRIVILEGIO SET VER_INGRESO = 'true',S_INGRESO='true',U_INGRESO='true',D_INGRESO='true', VER_DETALLE='true',S_DETALLE='true',U_DETALLE='true',D_DETALLE='true',VER_CLIENTE='true',S_CLIENTE='true',U_CLIENTE='true',D_CLIENTE='true',VER_MARCA='true',S_MARCA='true',U_MARCA='true',D_MARCA='true',VER_EQUIPO='true',S_EQUIPO='true',U_EQUIPO='true',D_EQUIPO='true',VER_STATUS='true',S_STATUS='true',U_STATUS='true',D_STATUS='true',VER_USUARIO='true',S_USUARIO='true',U_USUARIO='true',D_USUARIO='true',VER_PARTES='true',S_PARTES='true',U_PARTES='true',D_PARTES='true',VER_TIPO_USUARIO='true',S_TIPO_USUARIO='true',U_TIPO_USUARIO='true',D_TIPO_USUARIO='true' WHERE ID_USUARIO = '$id_usuario'";

							$ejecutar = pg_query($conexion,$consulta);

							if (!$ejecutar) {
								$error = 1;
							}
						}
					}
				}
			} -->




<!-- 
				function update_Partes(datos){

		$.post("../supportnext2021/guardar-repuestos.php", {json: JSON.stringify(json)}, function(respuesta){ 		
				
			try{
				if (respuesta == 0) {

					cargar_tabla_repuestos($('#text_otm_recibido').text());

				}
				else if (respuesta == 1) {
					swal({
						type: 'error',title: 'Error al guardar nuevo Accesorio cambiado !',
						showConfirmButton: false,allowOutsideClick: true
					})
				}
				else if (respuesta == 3) {
						cargar_tabla_repuestos($('#text_otm_recibido').text());
				}
				else{
					swal({
						type: 'error',title: 'Error no identificado al guardar Accesorio cambiado !',
						showConfirmButton: false,allowOutsideClick: true
					})
				}
			}
			catch(e){
				swal({
					type: 'error',	title: e,
					showConfirmButton: false,	allowOutsideClick : true
				})
				console.log(e);
			}
		})
	}
-->
<!-- 	 
session_start();
if (!(isset($_SESSION['usuario_validado']))) {
	session_destroy();
	$json[]=array('success' => "login");
	$jsonstring = json_encode($json);
	echo $jsonstring;
	die();
}


include("conexion.php");
$error = 0;

if (isset($_POST["json"])) {
	$array = json_decode($_POST['json'],true);
	$cantidad ="";
	$descripcion ="";
	$serie_new = "";
	$serie_old ="";
	$id_repuesto ="";
		 
	// echo $array[0]["id_repuesto"];

	for ($i=0; $i < count($array) ; $i++) {
		$id_repuesto =  $array[$i]["id_repuesto"];
		$otm =  $array[$i]["otm"];
		$cantidad =  $array[$i]["cantidad"]; 
		$descripcion =  $array[$i]["descripcion"];
		$serie_new =  $array[$i]["serie_nueva"];
		$serie_old =  $array[$i]["serie_antigua"];
		
		if ($id_repuesto == '') {

			$consulta = "INSERT INTO REPUESTO (OTM, CANTIDAD, DESCRIPCION, SERIE_NEW, SERIE_OLD) VALUES ('$otm','$cantidad','$descripcion','$serie_new','$serie_old')";
				$ejecutar = pg_query($conexion,$consulta);

				if (!$ejecutar) {
					$error = 1;
				}
		}
		else{
			$consulta = "SELECT * FROM REPUESTO WHERE ID_REPUESTO = '$id_repuesto'";
			$ejecutar = pg_query($conexion,$consulta);

			if (!$ejecutar) {
				$error = 1;
			}
			else{
				if (pg_num_rows($ejecutar)>0) {
					$consulta = "UPDATE REPUESTO SET CANTIDAD = '$cantidad', DESCRIPCION ='$descripcion', SERIE_NEW='$serie_new', SERIE_OLD ='$serie_old' WHERE ID_REPUESTO = '$id_repuesto'";
					$ejecutar = pg_query($conexion,$consulta);

					if (!$ejecutar) {
						$error = 1;
					}
					else{
						$error = 3;
					}
				}
				else{
					$consulta = "INSERT INTO REPUESTO (OTM, CANTIDAD, DESCRIPCION, SERIE_NEW, SERIE_OLD) VALUES ('$otm','$cantidad', '$descripcion', '$serie_new', '$serie_new', '$serie_old')";
					$ejecutar = pg_query($conexion,$consulta);

					if (!$ejecutar) {
						$error = 1;
					}
				}
			}
		}	
	}
	echo $error;
}


 // $consulta = "SELECT * FROM DETALLE_DOC_SOPORTE WHERE SERIE_COMPLETA = '$serieCompleta'";
                            // $ejecutar = pg_query($conexion,$consulta);

                            // if (!$ejecutar) {
                            //     $json = array('succes'=> 1);
                            // }
                            // else{

                            //     $arrayId = array();

                            //     if (pg_num_rows($ejecutar) > 0) {
                            //         while ($datos = pg_fetch_array($ejecutar)) {
                            //             $arrayId[] = array(
                            //                 'id' => $datos[0]
                            //             );
                            //         }
                                    
                                    // $i = 0;
                                    // foreach ($detalle_documento as $detalle){
                                    //     $detalleDoc[] = array(
                                    //         'idProducto' => $arrayId[$i]["id"],
                                    //         'item' => $detalle["item"],
                                    //         'serie' => $detalle["serie"],
                                    //         'cantidad' => $detalle["cantidad"],
                                    //         'descripcion' => $detalle["descripcion"],
                                    //         'unid_medida' => $detalle["unid_medida"],
                                    //         'precio' => $detalle["precio"],
                                    //         'importe' => $detalle["importe"],
                                    //         'igvItem' => $detalle["igvItem"],
                                    //         'abrevTipoTributo' => $detalle["abrevTipoTributo"],
                                    //         'nameCodTributo' => $detalle["nameCodTributo"],
                                    //         'nameTributo' => $detalle["nameTributo"],
                                    //         'codTipoTributo' => $detalle["codTipoTributo"],
                                    //         'moneda' => $detalle["moneda"],
                                    //         'percent' => $detalle["percent"],
                                    //         'codAfectIgvProducto' => $detalle["codAfectIgvProducto"],
                                    //         'codProducto' => $detalle["codProducto"]
                                    //         ); 
                                    //     $i++;
                                    // }
                                    
                                    // var_dump ($detalleDoc);
                            //         crear_xml($empresa,$cabecera,$detalleDoc,$json);
                                                               
                            //     }
                            // }








	function cargar_slc_tipo_usuarios(){

		$.get('../supportnext2021/consulta-tipo-usuarios.php',function(respuesta){
			
			try{

				var datos = JSON.parse(respuesta);
				var cadena = "";
				cadena+= `<option value="" selected></option>`;
				cadena1 = ``;

				if (datos[0].success == true) {
					for (i = 0 ; i < datos.length ; i++) {
						cadena+= `<option class="slc_item h6" value="${datos[i]["id_tipo_usuario"]}">${datos[i]["tipo_usuario"]}</option>`;
						// cadena1+= `<option class="slc_item h6" value="${datos[i]["id_tipo_usuario"]}">${datos[i]["privilegio"]}</option>`;
					}
					$('#slc_tipo_usuario').html(cadena);
					// $('.slc_editar_usuario').html(cadena1);
					// console.log(cadena1);
					// recorrer_select_privilegios();

				}
				else if (datos[0].success == 1) {
					swal({
						type: 'info',	title: 'Error al al cargar listado de Tipo Usuario !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
				else if (datos[0].success == 2) {
					cadena = `<option class="slc_item" value="" selected>No hay datos...</option>`;
					$('#slc_tipo_usuario').html(cadena);
					$('.slc_editar_usuario').html(cadena);

					// 	title: 'No se encontraron registros al cargar listado de Status!',			
				}
				else{
					swal({
						type: 'error',	title: 'Error no identificado al cargar listado de Tipo Usuario !',
						showConfirmButton: false,	allowOutsideClick: true
					})
				}
			}
			catch (e){
				swal({ 
					title: "Error", text : respuesta, html : true,
					showConfirmButton: false,	allowOutsideClick : true
				})
				console.log(respuesta);
			}
		})
	}

	function recorrer_select_privilegios(){
        
        $('#body_usuarios tr').each(function(){		
			var dts = $(this).find('td');
			var id_select = dts.eq(2).children([0]).attr('id');
			var seleccionar = dts.eq(2).children([0]).attr('data');
			
			$('#'+ id_select+ ' option[value="'+ seleccionar +'"]').attr("selected", true);
			
			// if (actualizar_usuarios == "true") {
			// 	$('#'+ id_select).prop("disabled", false);
			// }
        });
	}




$('#body_usuarios tr').each(function(){

						var dts = $(this).find('td');
						var inputs = $(dts).find('input')[0];
						var select = $(dts).find('select')[0];
						console.log(select);
						$(inputs).attr('disabled',true);
						$(select).attr('disabled',true);
						
			        });












			        


 -->





