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

		$guardar_usuario = $datos->s_usuario == "true" ? true : false;
		$editar_usuario = $datos->u_usuario == "true" ? true : false;
		$eliminar_usuario = $datos->d_usuario == "true" ? true : false;
		$rango = $datos->rango;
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

<form class="col-sm-12 my-3" id="form_usuarios">
	<div class="row">

		<div class="col-sm-12 col-md-12 col-lg-4 my-2 form_soporte_next">

			<h5 class="pt-2 text-center">USUARIOS</h5>
			
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">  &nbsp; NOMBRES </div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_nombres_usuario_text" autocomplete="off" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');" onblur="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
			</div>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> APELLIDOS </div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_apellidos_usuario_text" autocomplete="off" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');" onblur="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
			</div>
	
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">  &nbsp; &nbsp;&nbsp; CORREO </div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_correo_usuario_text" autocomplete="off">
			</div>

			</br>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">  &nbsp; &nbsp; USUARIO </div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_usuario_text" autocomplete="off">
			</div>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; CLAVE </div>
				</div>
				<input type="text" class="form-control" id="form_clave_text" autocomplete="off" tabindex="2"> 
			</div>

					
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">PRIVILEGIO</div>
				</div>
				<select class="form-control" id="slc_tipo_usuario" tabindex="3">
					<option value="" selected>ELEGIR</option>
				</select>
			</div>
					
			<div class="text-center mb-1">

			<?php if ( $guardar_usuario == true ) : ?>

				<a class="button btn_ingreso" href="#" id="btn-guardar-usuario"><i class="fa fa-save pr-1"></i>Guardar</a>

			<?php endif; ?>

			</div>				
		</div>

		<div class="col-sm-12 col-md-12 col-lg-8 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_general_usuario">
						<thead class="bg-dark text-light">
							<tr>
								<th class="text-center px-sm-1 px-lg-3 col_1">Usuario</th>
								<th class="col_2">Clave</th>
								<th class="text-center col_3">Tipo de Usuario</th>
								<th class="text-center col_4">Estado</th>
								<th class="text-center ">Nombres</th>	
								<th class="text-center ">Apellidos</th>
								<th class="text-center ">Correo</th>		
								<th class="col_delete_usuarios col_5"></th>	
							</tr>
						</thead>
						<tbody class="bg-light" id="body_usuarios">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationUsuario"></ul>
		</div>

	</div>
</form>
