
<form class="col-sm-12 mt-3">
	<div class="row">
		<div class="col-sm-12 col-md-12 col-lg-5 my-2 form_cuestionario_next">

			<h5 class="title_form_notas">CATEGORIA NOTAS</h5>
			<div class="input-group input-group-sm mb-1 group_prepend_notas">
				<div class="input-group-prepend">
					<div class="input-group-text">CATEGORIA</div>
				</div>
				<input type="text" class="form-control text-uppercase" id="text_categoria_nota_form" autocomplete="off" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');"> 
			</div>

			<a class="button btn_notas" id="btn_guardar_cat_nota" href="#"><span class="fa fa-save pr-1"></span>GUARDAR</a>
			
		</div>
	
		<div class="col-sm-12 col-md-12 col-lg-7 my-2 px-sm-0 px-md-0 px-lg-3 px-0">
			<div class="col-sm-12 my-custom-scrollbar p-0">
				<div class="table-responsive mantenimientos">
					<table class="table table-hover table-striped texto" id="tabla_categoria_nota">
						<thead class="bg-dark text-light">
							<tr>
								<th class="col_1 px-lg-5 px-sm-2">ID</th>
								<th class="col_1 px-lg-5 px-sm-2">CATEGORIA</th>
								<th class="col_delete_marca col_2"></th>
								<th class="col_delete_marca col_2"></th>
							</tr>
						</thead>
						<tbody class ="bg-light" id="body_categoria_notas">
						</tbody>
					</table>  
				</div>
			</div>
			<ul class="pagination mouse justify-content-center m-1" id="paginationCategoriaNota"></ul>
		</div>
	</div>
</form>
