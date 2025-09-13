<?php 
session_start();
include('conexion.php');
include('class-conexion.php');
include('class-privilegio-usuario.php');

if (!(isset($_SESSION['usuario_validado']))) {
	session_destroy();
	$json[]=array('success' => "login");
	echo json_encode($json);
	die();
}
else{
	if (isset($_SESSION['usuario_next21'])) {

		$id_usuario = $_SESSION['id_usuario'];

		$obj = new privilegios();
		$permisos = $obj->obtenerPrivilegios($id_usuario);
		// print_r($permisos);

		$guardar_equipo = $permisos->s_equipo == "true" ? true : false;
		
	}
}

 ?>

<form class="col-sm-12 my-3" id="form_equipo">
	<div class="row">

		<div class="col-sm-12 col-md-12 col-lg-4 my-2 form_soporte_next">

			<h5 class="pt-2 text-center">EQUIPOS</h5>
			
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">EQUIPO</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_equipo_text" autocomplete="off">
			</div>
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">&nbsp; ICONO</div>
				</div>
				<input type="text" class="form-control" id="form_icono_equipo" autocomplete="off">
			</div>

			<div class="col-sm-12 text-center mb-1">

			<?php if ($guardar_equipo == true) : ?>

				<a class="button btn_ingreso" id="btn_guardar_equipo" href="#"><span class="fa fa-save pr-1"></span>Guardar</a>

			<?php endif; ?>

			</div>   
		</div>

		<div class="col-sm-12 col-md-12 col-lg-8 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_general_equipo">
						<thead class="bg-dark text-light">
							<tr>
								<th class="text-left px-sm-2 px-lg-5 col_1">Tipo de equipo</th>
								<th class="text-left px-sm-2 px-lg-4 col_2">Icono</th>
								<th class="col_delete_equipo col_3"></th>	
							</tr>
						</thead>
						<tbody class="bg-light" id="body_equipos">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationEquipo"></ul>
		</div>

	</div>	
</form>  	
