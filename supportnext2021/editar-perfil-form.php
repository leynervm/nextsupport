<?php 

session_start();
if (!(isset($_SESSION['usuario_validado']))) {
	session_destroy();
	$json["success"] = "login";
	echo json_encode($json);
	die();
}

 ?>

<div class="col-sm-12 my-3">
	<div class="col-sm-12 col-md-12 col-lg-6 my-2 mx-auto form_soporte_next form_usuario_next">
			
		<form id="form_cambiar_clave" autocomplete="off">

			<div class="contenedor_img_profile">
				<div class=" img_profile_user_edit">
					<img src="../img/forma-de-usuario.svg" class="" alt="">
				</div>
				<label for="btn_editar_imagen_user" class="custom_file_user">
	                 <span class="fa fa-edit"></span>
	             </label>
	            <input id="btn_editar_imagen_user" disabled accept="image/png, .jpeg, .jpg" type="file"/>
                <p class="text-center" id="texto_validacion_user">Esta función aún no está disponible.</p>
			</div>
			
			<div class="subtitle_user_form_edit mb3 mt-5 mb-0 text-left">
				<h5 class="text-next">ESTADO</h5>
			</div>

			<div class="status_usuario_form">
				<span class="punto_online"></span>
				<span id="estado_user_edit" class="estado_user_edit">Activo</span>
			</div>

			<div class="subtitle_user_form_edit mb-3 mt-5 mb-0 text-left">
				<h5 class="text-next">PERFIL</h5>
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-user pr-1"></span>&nbsp;Nombres
					</div>
				</div>
				<input id="text_nombres_edit_form" type="text" Class="form-control text-uppercase" autocomplete="off" name="nombres" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');" onblur="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-user pr-1"></span> Apellidos
					</div>
				</div>
				<input id="text_apellidos_edit_form" type="text" Class="form-control text-uppercase" autocomplete="off" name="apellidos" onkeyup="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');" onblur="this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');">
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-envelope pr-1"></span> &nbsp;&nbsp;  Correo
					</div>
				</div>
				<input id="text_correo_edit_form" type="text" Class="form-control" autocomplete="off" name="correo">
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-sliders pr-1"></span> Privilegio
					</div>
				</div>
				<input id="text_tipo_usuario_edit_form" type="text" Class="form-control disabled readonly" autocomplete="off" disabled readonly name="apellidos">
			</div>

			<div class="subtitle_user_form_edit mb-3 mt-5 mb-0 text-left">
				<h5 class="text-next">ACCESO A LA CUENTA</h5>
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-user pr-1"></span>ID Usuario
					</div>
				</div>
				<input id="text_usuario_edit_form" type="text" Class="form-control text-uppercase" autocomplete="off" name="usuario">
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-code pr-1"></span>ID Sesión
					</div>
				</div>
				<input id="text_id_sesion_edit_form" type="text" Class="form-control disabled readonly" autocomplete="off" disabled readonly name="id_sesion">
			</div>

			<div class="subtitle_user_form_edit mb-3 mt-5 mb-0 text-left">
				<h5 class="text-next">CAMBIAR CONTRASEÑA</h5>
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-key pr-1"></span> &nbsp;Contraseña actual
					</div>
				</div>
				<input type="password" id="text_clave_principal" Class="form-control" autocomplete="new-password">
				<a id="show_password" class="btn btn_ingreso_outline mx-1" href="#"><span class="fa fa-eye icon_contraseña"></span></a>
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-key pr-1"></span> &nbsp;Nueva contraseña
					</div>
				</div>
				<input type="password" class="form-control" id="text_clave_cambiar1" name="password_nueva" autocomplete="nope" maxlength="25" name=""/>
				<a id="show_password1" class="btn btn_ingreso_outline mx-1" href="#"><span class="fa fa-eye icon_contraseña1"></span></a>
			</div>

			<div class="input-group mb-3">
				<div class="input-group-prepend">
					<div class="input-group-text">
						<span class="fa fa-key pr-1"></span>Repetir contraseña
					</div>
				</div>
				<input type="password" class="form-control" id="text_clave_cambiar2" autocomplete="nope" maxlength="25"/>
				<a id="show_password2" class="btn btn_ingreso_outline mx-1" href="#"><span class="fa fa-eye icon_contraseña2"></span></a>

			</div>


			<div id="body_alertUsuario">
				<div id="alert_modalUsuario"></div>
			</div>                

        </form>
                  

		<div class="col-sm-12 text-center mb-1">
			
			<a class="button btn_ingreso" id="btn_cerrar_perfil" href="#"><i class="fa fa-close pr-1"></i>CERRAR</a>	
			<a class="button btn_ingreso" id="btn_update_password" href="#"><i class="fa fa-save pr-1"></i>ACTUALIZAR</a>
		</div>   
	</div>
</div>  	
