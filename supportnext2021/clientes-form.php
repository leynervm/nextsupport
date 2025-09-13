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

		$guardar_cliente = $permisos->s_cliente == "true" ? true : false;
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

		<div class="col-sm-12 col-md-12 col-lg-4 my-2 mt-5 form_soporte_next" id="form_clientes">

			<h5 class="pt-2 text-center">CLIENTES</h5>
					
			<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; DNI / RUC </div>
				</div>
				<input type="text" class="form-control" id="form_dni_text" autocomplete="off" maxlength="11" tabindex="1">
				<a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_cliente" href="#"><i class="fa fa-search"></i></a>
			</div>

			<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">&nbsp; &nbsp;    &nbsp; &nbsp; &nbsp; &nbsp;CLIENTE</div>
				</div>
				<input type="text" autocomplete="off" class="form-control text-uppercase" id="form_nombres_text" maxlength="500" tabindex="2">			  	 	
			</div>

			<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp;&nbsp;  DIRECCIÓN</div>
				</div>
				<input type="text" class="form-control text-uppercase"id="form_direccion_text" autocomplete="off" maxlength="255" tabindex="4"> 
			</div>

			<div class="input-group input-group-sm mb-1 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">  &nbsp;&nbsp;TELEF. / CEL.</div>
				</div>
				<input type="text" class="form-control" id="form_telefono_text" autocomplete="off" maxlength="45" tabindex="3"> 
			</div>
						
			<div class="input-group mb-1 input-group-sm mb-1 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; CORREO</div>
				</div>
				<input type="email" class="form-control" id="form_correo_text" required maxlength="255" autocomplete="off" tabindex="5">
			</div>
			
			<div class="col-sm-12 mb-1 text-center">

			<?php if ($guardar_cliente == true) : ?>

				<a class="button btn_ingreso" id="btn_guardar_cliente" href="#"><i class="fa fa-save pr-1"></i>Guardar</a>

			<?php endif; ?>

			</div>			
		</div>

		<div class="col-sm-12 col-md-12 col-lg-8 my-2 px-sm-0 px-md-0 px-lg-3 px-0">

			<div class="input-group input-group-sm col-sm-12 col-md-6 col-lg-6 my-2 ml-auto form_group_ingreso">
				<div class="input-group-prepend">
					<div class="input-group-text">BUSCAR</div>
				</div>
				<input type="text" class="form-control text-uppercase"  id="buscar_cliente_text" placeholder="Buscar ..." autocomplete="off">
				<a class="btn btn-primary btn-sm btn-group-sm btn_border_none_sm" id="btn_buscar_cliente_form" href="#"><i class="fa fa-search"></i></a>
			</div>
			
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_clientes">
						<thead class="bg-dark text-light">
							<tr>
								<th class="col_1">DNI / RUC</th>
								<th class="col_2">Cliente</th>
								<th class="col_3">Teléfono</th>
								<th class="col_4">Dirección</th>
								<th class="col_5">Correo</th>
								<th class="col_delete_cliente col_6"></th>
							</tr>
						</thead>
						<tbody class="bg-light" id="body_clientes">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationCliente"></ul>
		</div>
	</div>
</form>
