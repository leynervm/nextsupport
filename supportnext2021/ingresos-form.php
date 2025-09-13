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
		
		$ver_ingreso = $datos->ver_ingreso == "true" ? true : false;
		$delete_ingreso = $datos->d_ingreso == "true" ? true : false;
		$rango = $datos->rango ;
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


<div class="col-sm-12 px-0 my-3 py-0 form_soporte_next">
	<p class="bg-dark text-white text-center p-1 m-0 encabezado_next"><strong>Ingresos de Equipos</strong></p>
	<div class="col-sm-12 py-2">
		<div class="row justify-content-end">
			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">FILTRAR</div>
				</div>					  
				<select class="form-control" id="slc_estado">
					<option class="h6" value="" selected>VER TODOS</option>
					<option class="h6" value="PENDIENTE">PENDIENTE</option>
					<option class="h6" value="EN PROCESO">EN PROCESO</option>
					<option class="h6" value="DERIVADO">DERIVADO</option>
					<option class="h6" value="EN VALIDACION">EN VALIDACION</option>
					<option class="h6" value="REALIZADO">REALIZADO</option>
					<option class="h6" value="ENTREGADO">ENTREGADO</option>
					<option class="h6" value="GARANTÍA">GARANTÍA MARCA</option>
					<option class="h6" value="GARANTÍA TIENDA">GARANTÍA TIENDA</option>
					<option class="h6" value="SERIE">SERIE</option>
				</select>
			</div>
			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">BUSCAR</div>
				</div>
				<input type="text" class="form-control text-uppercase" placeholder="BUSCAR ..." id="buscar_otm_text" autocomplete="off" required="">
				<a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_otm" href="#"><i class="fa fa-search"></i></a>
			</div>
			<div class="col-lg-2 col-md-3 col-sm-12 text-center">
				<a class="btn btn-sm btn_ingreso_outline" id="btn_mostrar_todo" href="#">ACTUALIZAR</a>
				<a class="btn btn-sm btn_ingreso_outline" id="btn_exportar_ot" href="#">EXPORTAR EXCEL</a>

			</div>
		</div>
	</div>	
</div>

<div class="col-sm-12 my-custom-scrollbar m-0 p-0">
	<div class="table-responsive mantenimientos">
		<table class="table users table-hover table-striped texto" id="tabla_general_ingresos">
			<thead class="bg-dark align-items-center text-light">
				<tr>
					<th class="align-middle px-1 col_1">N° OT</th>
					<th class="align-middle px-3 text-left col_2">Cliente</th>
					<th class="align-middle px-1 col_3">F. Ingreso</th>
					<th class="align-middle px-3 text-left col_4">Descripcion del Equipo</th>
					<th class="align-middle px-3 text-left col_5">Falla / Servicio</th>
					<th class="align-middle px-1 col_6">Servicio </th>
					<th class="align-middle px-1 col_7">Status</th>
					<th class="align-middle px-1 col_8">Ult. Progreso</th>
					<th class="align-middle px-1 col_detalle_ingreso col_9">Detalle</th>
				<?php if ($delete_ingreso == true ) { ?>

					<th class="align-middle px-1 col_eliminar_ingreso col_10"></th>
				
				<?php } ?>
				</tr>
			</thead>
			<tbody id="tabla_ingreso" class="bg-light">
			</tbody>
		</table>
	</div>	
</div>
<ul class="pagination mouse justify-content-center m-1" id="paginationIngresos"></ul>

