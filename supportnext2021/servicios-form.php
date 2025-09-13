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
		$permisos = $obj->obtenerPrivilegios($id_usuario);
		// print_r($permisos);

		$guardar_servicio = $permisos->s_servicios == "true" ? true : false;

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


<form class="col-sm-12 my-3">
	<div class="row">

		<div class="col-sm-12 col-md-12 col-lg-4 my-2 form_soporte_next">

			<h5 class="pt-2 text-center">SERVICIOS</h5>
			
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">DESCRIPCION</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="form_descripcion_servicio" autocomplete="off" tabindex="1">
			</div>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; PRECIO</div>
				</div>
				<input type="text" class="form-control" placeholder="S/. 0.00" id="form_precio_servicio" autocomplete="off" tabindex="2" maxlength="10"> 
			</div>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; CODIGO</div>
				</div>
				<input type="text" class="form-control text-uppercase" maxlength="4" id="form_codigo_servicio" autocomplete="off" tabindex="3">
			</div>
	
			<div class="text-center mb-1">

			<?php if ($guardar_servicio == true) :	?>

				<a class="button btn_ingreso" id="btn_guardar_servicio" tabindex="4" href="#"><span class="fa fa-save pr-1"></span>Guardar</a>

			<?php endif; ?>

			</div>
		</div>

		<div class="col-sm-12 col-md-12 col-lg-8 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="col-sm-12 table-responsive mantenimientos m-0 p-0">
					<table class="table table-hover table-striped texto" id="t_servicio">
						<thead class="text-light">
							<tr>
								<th class="text-center">Código</th>
								<th class="text-center">Servicio</th>
								<th class="text-center">Precio</th>
								<th class="col_delete_servicios"></th>	
							</tr>
						</thead>
						<tbody class="bg-light" id="body_servicios">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationServicios"></ul>
		</div>
		
	</div>
</form>
