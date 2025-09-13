<?php 

include("conexion.php");
include("class-conexion.php");
include("class-privilegio-usuario.php");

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
    	$id_usuario = $_SESSION['id_usuario'];

		$obj = new privilegios();
		$datos = $obj->obtenerPrivilegios($id_usuario);
		// print_r($datos);

		$guardar_tipo = $datos->s_tipo_usuario == "true" ? true : false;
		$editar_tipo = $datos->u_tipo_usuario == "true" ? true : false;
		$eliminar_tipo = $datos->d_tipo_usuario == "true" ? true : false;
		$rango = $datos->rango;
		$disabled = $rango > 0 ? "disabled" : "";
		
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

<style>
	
	.toggle.android { 
		border-radius: 0px;
		margin: 2px;
	}

	.toggle.android .toggle-handle {
		border-radius: 0px;
		margin: 1px;
	}

	.slow  .toggle-group {
		transition: left 0.7s; 
		-webkit-transition: left 0.7s; 
		margin: 2px;
	}

</style>

<form class="col-sm-12 my-3">
	<div class="row">

		<div class="col-sm-12 col-md-12 col-lg-4 my-2 form_soporte_next">

			<h5 class="pt-2 text-center">TIPO DE USUARIOS</h5>
					
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> TIPO USUARIO</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_tipo_usuario" autocomplete="off" required tabindex="1" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
			</div>						
			<div class="text-center mb-1">

			<?php if ($guardar_tipo == true ) : ?>

				<a class="button btn_ingreso" href="#" id="btn_guardar_tipo_usuario"><i class="fa fa-save pr-1"></i>Guardar</a>

			<?php endif ?>

			</div>	
		</div>

		<div class="col-sm-12 col-md-12 col-lg-8 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_general_tipo_usuarios">
						<thead class="bg-dark text-light">
							<tr>
								<th class="text-left px-sm-1 px-lg-5 col_1">Tipo de Usuario</th>

							<?php if ($rango == 0 ): ?>

								<th class="text-center px-1 col_2">Prioridad</th>

							<?php endif; ?>
								
							<?php if ($editar_tipo == true): ?>
									
								<th class="text-center px-sm-1 col_3">Permisos</th>

							<?php endif; ?>

								<th class="col_4"></th>
								
							</tr>
						</thead>
						<tbody class ="bg-light" id="body_tipo_usuarios">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationTipoUsuario"></ul>	
		</div>

	</div>
</form>

<div class="modal fade in" id="modal_privilegios" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
	    <div class="modal-content">
	      	<div class="modal-header bg-dark">
	        	<h5 class="modal-title text-light pr-1" ><span id="exampleModalLabel"></span></h5>
	        	<h5 class="modal-title text-light" >
	        		<span id="id_privilegio_label"></span>
	        		<input type="hidden" id="id_privilegio_text">
	        	</h5>
	        	<button type="button" class="close cerrar_modal_privilegios" data-dismiss="modal" aria-label="Close">
	        		<span aria-hidden="true">&times;</span>
	        	</button>
	      	</div>
	      	
	      	<div class="col-sm-12 mt-2" id="contenedor_privilegios">
			<div class="table-responsive m-0 p-0">
				<table class="table table-hover table-striped m-0 p-0 texto" id="tabla_privilegios">
					<thead class="text-light">
						<tr>
							<th class="p-1 m-0 text-center">TABLAS/OPCIONES</th>
							<th class="p-1 m-0 text-center">MOSTRAR</th>
							<th class="p-1 m-0 text-center">GUARDAR</th>
							<th class="p-1 m-0 text-center">ACTUALIZAR</th>
							<th class="p-1 m-0 text-center">ELIMINAR</th>
						</tr>
					</thead>
					<tbody id="body_permisos" class="bg-light">
						<tr>
							<td class="align-middle text-left">INGRESOS</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_ingreso">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_ingreso">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_ingreso"></td>
							<td class="p-0 m-0 align-middle text-center">

								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" id="check_d_ingreso" <?php echo $disabled; ?>>

							</td>
							
						</tr>
						<tr>
							<td class="align-middle text-left">DETALLE INGRESO</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_detalle">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_detalle">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_detalle">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_detalle">
							</td>
							
						</tr>
						<tr>
							<td class="align-middle text-left">CLIENTE</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_cliente">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_cliente">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_cliente">
							</td>
								<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_cliente">
							</td>
						
						</tr>
						<tr>
							<td class="align-middle text-left">EQUIPO</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_equipo">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_equipo">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_equipo">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_equipo">
							</td>
						</tr>
						<tr>
							<td class="align-middle text-left">MARCA</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_marca">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_marca">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_marca">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_marca">
							</td>
							
						</tr>
						<tr>
							<td class="align-middle text-left">STATUS</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_status">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_status">
							</td>
							<td class="p-0 m-0 align-middle text-center" text-center>
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_status">
							</td>
							<td class="p-0 m-0 align-middle text-center" text-center>
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_status">
							</td>
						</tr>
						<tr>
							<td class="align-middle text-left">USUARIO</td>
								<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_usuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_usuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_usuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_usuario">
							</td>
						</tr>
						<tr>
							<td class="align-middle text-left">TIPO USUARIO</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_tusuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_tusuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_tusuario">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_tusuario">
							</td>
						</tr>
						<tr>
							<td class="align-middle text-left">ACCESORIO/REPUESTOS</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_partes">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_partes">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_partes">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_partes">
							</td>
						</tr>
						<tr>
							<td class="align-middle text-left">SERVICIOS</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_servicios">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_s_servicios">
							</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_u_servicios"></td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_d_servicios">
							</td>
						</tr>

						<tr>
							<td class="align-middle text-left">MOSTRAR COMPROBANTES</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_comprobante">
							</td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
						</tr>

						<tr>
							<td class="align-middle text-left">REGULAR COMPROBANTES</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_regularizar">
							</td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
						</tr>

						<tr>
							<td class="align-middle text-left">CUESTIONARIO COTIZACIÓN</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_cuestionario">
							</td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
						</tr>

						<tr>
							<td class="align-middle text-left">COTIZAR INFORMACIÓN</td>
							<td class="p-0 m-0 align-middle text-center">
								<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-size="sm" class="" id="check_ver_cotizacion">
							</td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
							<td class="p-0 m-0 align-middle text-center"></td>
						</tr>

					</tbody>
				</table>
	      	</div>
	      	</div>
	      	
	      	<div class="modal-footer mt-2 py-0 col-sm-12">
	      		<div class="row justify-content-center">
	      			<a href="#" class="btn btn-secondary text-capitalize btn_border_none mx-1 cerrar_modal_privilegios" data-dismiss="modal"><i class="fa fa-times"></i> &nbsp;Cerrar</a>
	        		<a href="#" class="btn btn-primary text-capitalize btn_border_none" id="btn_save_privilegio"><i class="fa fa-save"></i>&nbsp; Guardar</a>
	      		</div>
	      	</div>
	    </div>
	</div>
</div> 
