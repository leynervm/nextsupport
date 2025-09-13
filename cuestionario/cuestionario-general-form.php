<?php

include("../supportnext2021/conexion.php");
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");
session_start();


if (isset($_SESSION['usuario_next21'])) {

	$_SESSION['next_time'] = time();
	$id_usuario = $_SESSION['id_usuario'];

	$obj = new privilegios();
	$datos = $obj->obtenerPrivilegios($id_usuario);
	// print_r($datos);
	$rango = $datos->rango;
	$cotizar = $datos->ver_cotizacion == "true" ? true : false;
	// print_r($rango);

}

?>


<div class="col-sm-12 px-0 my-3 py-0 form_soporte_next">
	<p class="bg-dark text-white text-center p-1 m-0 encabezado_next"><strong>Información a cotizar</strong></p>
	<div class="col-sm-12 py-2">
		<div class="row justify-content-end">

			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">FILTRAR</div>
				</div>					  
				<select class="form-control" id="slc_estado_cuestionario">
					<option class="h6" value="" selected>VER TODOS</option>
					<option class="h6" value="0">PENDIENTE</option>
					<option class="h6" value="REALIZADO">REALIZADO</option>
				</select>
			</div>

			<div class="input-group input-group-sm mb-1 col-lg-3 col-md-4 col-sm-12 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">BUSCAR</div>
				</div>
				<input type="text" class="form-control text-uppercase" placeholder="BUSCAR ..." id="buscar_cuestionario_text" autocomplete="off" required="">
				<a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_cuestionario" href="#"><i class="fa fa-search"></i></a>
			</div>
			<div class="col-lg-2 col-md-3 col-sm-12 text-center">
				<a class="btn btn-sm btn_ingreso_outline" id="btn_mostrar_tabla_cuestionario" href="#">ACTUALIZAR</a>
			</div>
		</div>
	</div>	
</div>

<div class="col-sm-12 my-custom-scrollbar m-0 p-0">
	<div class="table-responsive mantenimientos">
		<table class="table users table-hover table-striped texto" id="tabla_general_cuestionario">
			<thead class="text-light">
				<tr>
					<th class="align-middle px-1">ID</th>
					<th class="align-middle px-3">CLIENTE</th>
					<th class="align-middle px-1">DIRECCION</th>
					<th class="align-middle px-1">CATEGORIA</th>
					<th class="align-middle px-1">FECHA</th>
					<th class="align-middle px-1">COSTO</th>
					<th class="align-middle px-1">ESTADO</th>
					<th class="align-middle px-1">DETALLE</th>

					<?php if ( $cotizar) : ?>
						<th class="align-middle px-1">OPCIONES</th>
					<?php endif; 
					if ( $rango < 1) : ?>
						<th class="align-middle px-1">ELIMINAR</th>
					<?php endif; ?>
				</tr>
			</thead>
			<tbody id="tabla_body_cuestionario" class="bg-light">
			</tbody>
		</table>
	</div>
</div>
<ul class="pagination mouse justify-content-center m-1" id="paginationCuestionario"></ul>

