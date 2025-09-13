<?php 

include("conexion.php");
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
<form class="my-3">
	<div class="col-lg-12 border p-0 border_next">
		<p class="bg-dark text-white text-center p-1 m-0 encabezado_next"><strong>Ingreso de Equipo</strong></p>
		<div class="col-sm-12">
			<div class="row justify-content-end mt-2">
				<div class="input-group input-group-sm my-1 col-lg-3 col-md-4 col-sm-12">
					<div class="input-group-prepend input_form_group_next">
						<div class="input-group-text title_form_group_next">FILTRAR</div>
					</div>					  
					<select class="form-control form_control_next_search" id="slc_estado">
						<option class="h6" value="" selected>VER TODOS</option>
						<option class="h6" value="PENDIENTE">PENDIENTE</option>
						<option class="h6" value="EN PROCESO">EN PROCESO</option>
						<option class="h6" value="REALIZADO">REALIZADO</option>
						<option class="h6" value="ENTREGADO">ENTREGADO</option>
					</select>
				</div>
				<div class="input-group input-group-sm my-1 col-lg-3 col-md-4 col-sm-12">
					<div class="input-group-prepend input_form_group_next">
						<div class="input-group-text title_form_group_next">BUSCAR</div>
					</div>
					<input type="text" class="form-control text-uppercase form_control_next_search" placeholder="BUSCAR ..." id="buscar_otm_text" autocomplete="off" required="">
					<a class="btn btn-outline-primary btn-sm btn-group-sm" id="btn_buscar_otm"><i class="fa fa-search"></i></a>
				</div>
				<div class="my-1 col-lg-1 col-md-2 col-sm-12">
					<div class="row justify-content-center">
						<a class="btn btn-primary btn-sm text-capitalize" id="btn_mostrar_todo">Mostrar Todo</a>
					</div>
				</div>
			</div>
		</div>	
	</div>
</form>

