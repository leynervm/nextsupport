
<form class="col-sm-12 mt-3">
	<div class="row">
		<div class="col-sm-12 col-md-12 col-lg-5 my-2 form_cuestionario_next">

			<h5 class="title_form_notas">MATERIALES Y/O ACCESORIOS</h5>

			<!-- <div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">MATERIAL/ACCESORIO</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="text_nombre_material_form" autocomplete="off"> 
			</div> -->

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">DESCRIPCIÓN</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="text_descripcion_material_form" autocomplete="off"> 
			</div>

			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">PRECIO</div>
				</div>
				<input type="number" class="form-control" id="text_precio_material_form" min="0" value="0"> 
			</div>

			<a class="button btn_notas" id="btn_guardar_material_cu" href="#"><span class="fa fa-save pr-1"></span>GUARDAR</a>

		</div>
	
		<div class="col-sm-12 col-md-12 col-lg-7 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_accesorios_cuestionario">
						<thead class="bg-dark text-light">
							<tr>
								<th class="">DESCRIPCION</th>
								<th class="">PRECIO</th>
								<th class=""></th>
								<th class=""></th>
							</tr>
						</thead>
						<tbody class ="bg-light" id="body_accesorios_cuestionario">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationAccesoriosCuestionario"></ul>
		</div>
	</div>
</form>
