<?php

session_start();
include("../supportnext2021/conexion.php");
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");

$json = array();
$id_usuario = "";
$usuario = "";
$usuario_validado = "false";

if (isset($_SESSION['usuario_next21'])) {

	$id_usuario = $_SESSION['id_usuario'];
	$usuario = $_SESSION['usuario_next21'];
	$usuario_validado = $_SESSION["usuario_validado"];

	if (time() - $_SESSION['next_time'] > $tiempo_session) {

		session_unset();
		session_destroy();
		header("Location:../next/index.php");
		die();
	} else {

		// var_dump($_SERVER["REQUEST_URI"]);
		$consulta = "SELECT * FROM USUARIO WHERE ID_USUARIO = '$id_usuario'";

		if (!pg_connection_busy($conexion)) {
			pg_send_query($conexion, $consulta);
		}

		$resultado = pg_get_result($conexion);
		$error = pg_result_error($resultado);

		if (strlen($error) > 0) {

			die($error);
		} else {

			if (pg_num_rows($resultado) > 0) {

				$_SESSION['next_time'] = time();
				$id_usuario = $_SESSION['id_usuario'];

				$obj = new privilegios();
				$permisos = $obj->obtenerPrivilegios($id_usuario);
				// print_r($permisos);

				$rango = $permisos->rango;
				$ver_ingresar_equipo = $permisos->s_ingreso == "true" ? true : false;
				$ver_buscar_ingresos = $permisos->ver_ingreso == "true" ? true : false;
				$ver_facturacion = $permisos->ver_comprobantes == "true" ? true : false;
				$ver_comprobantes = $permisos->ver_comprobantes == "true" ? true : false;
				$regular_comprobantes = $permisos->ver_regularizar == "true" ? true : false;
				$ver_reportes = $permisos->ver_comprobantes == "true" ? true : false;

				$ver_clientes = $permisos->ver_cliente == "true" ? true : false;
				$ver_equipos = $permisos->ver_equipo == "true" ? true : false;
				$ver_marcas = $permisos->ver_marca == "true" ? true : false;
				$ver_status = $permisos->ver_status == "true" ? true : false;
				$ver_usuarios = $permisos->ver_usuario == "true" ? true : false;
				$ver_tipo_user = $permisos->ver_tipo_usuario == "true" ? true : false;
				$ver_servicios = $permisos->ver_servicios == "true" ? true : false;

				$ver_cuestionario = $permisos->ver_cuestionario == "true" ? true : false;
				$ver_cotizacion = $permisos->ver_cotizacion == "true" ? true : false;
			} else {

				session_unset();
				session_destroy();
				header("Location:../next/index.php");
				die();
			}
		}
	}
} else {
	header("Location:../next/index.php");
	die();
}

$otm = null;
if (isset($_GET['otm'])) {
	$otm = $_GET['otm'];
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Next Technologies - Administrar Sistema</title>
	<link rel="shortcut icon" href="../img/imagotipo.ico" type="image/x-icon" />
	<link rel="stylesheet" href="../css/bootstrap_4.css">
	<link rel="stylesheet" href="../css/jquery-editable-select.min.css">
	<link rel="stylesheet" href="../css/bootstrap4-toggle.min.css">
	<link rel="stylesheet" href="../css/sweetalert.css">
	<link rel="stylesheet" href="../css/font-awesome.min.css">
	<link rel="stylesheet" href="../css/jquery-ui.css">
	<link rel="stylesheet" href="../css/bootstrap-clockpicker.css">
	<link rel="stylesheet" href="../css/toastr.min.css">
	<link rel="stylesheet" href="../css/mis-estilos.css">
	<link rel="stylesheet" href="../css/next.css">
	<link rel="stylesheet" href="../css/calendario.css">
	<link rel="stylesheet" href="../css/cuestionario.css">
	<link rel="stylesheet" href="../css/tablas.css">
	<link rel="stylesheet" href="../css/fontello.css">

	<script type="text/javascript" src="../js/jquery-3.4.1.js"></script>
	<script type="text/javascript" src="../js/jquery.js"></script>
	<script type="text/javascript" src="../js/sweetalert-dev.js"></script>
	<script type="text/javascript" src="../js/sweetalert.min.js"></script>
	<script type="text/javascript" src="../js/popper.js"></script>
	<script type="text/javascript" src="../js/bootstrap4-toggle.min.js"></script>
	<script type="text/javascript" src="../js/bootstrap.min.js"></script>
	<script type="text/javascript" src="../js/bootstrap.js"></script>
	<script type="text/javascript" src="../js/jquery-editable-select.min.js"></script>
	<script type="text/javascript" src="../js/jquery-ui.js"></script>
	<script type="text/javascript" src="../js/toastr.min.js"></script>
	<script type="text/javascript" src="../js/jquery.marquee.min.js"></script>
	<script type="text/javascript" src="../js/bootstrap-clockpicker.min.js"></script>
	<script type="text/javascript" src="../js/push.min.js"></script>

	<script type="text/javascript" src="../js/funciones.js"></script>
	<script type="text/javascript" src="../js/main.js"></script>
	<script type="text/javascript" src="../js/calendario.js"></script>
	<script type="text/javascript" src="../js/cuestionario.js"></script>
	<script type="text/javascript" src="../js/validaciones.js"></script>
	<script type="text/javascript" src="../js/validaciones_input.js"></script>

</head>

<body id="fondo-admin" ondragstart="return false">
	<!-- oncontextmenu="return false" -->

	<nav class="navbar navbar-expand-lg navbar-dark navbar_next">
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<img class="img-fluid navbar-brand" alt="Responsive image" src="../img/logo.png" id="imagen">

		<div class="collapse navbar-collapse" id="navbarTogglerDemo03">
			<ul class="navbar-nav mr-auto">
				<li class="list_item" id="list_utilidades">
					<a href="#" class="item_link"><span class="icon icon-windows"></span>UTILIDADES</a>

					<div class="subMenu_features">

						<h5 class="title_feature">AGENDA NEXT</h5>

						<div class="subMenuFeature_lista">
							<ul class="lista_features justify-content-start">

								<li class="li item_features" id="mis_notas_next">
									<a href="#" class="item_link_features"><span class="icon icon-list-add"></span>MIS NOTAS</a>
								</li>

								<?php if ($ver_cotizacion == true) : ?>

									<li class="li item_features" id="ir_cuestionario_general_next">
										<a href="#" class="item_link_features"><span class="icon icon-wallet"></span>COTIZAR INFORMACIÓN</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_cuestionario == true) : ?>

									<li class="li item_features" id="cuestionario_next">
										<a href="#" class="item_link_features"><span class="icon icon-th-list"></span>CUESTIONARIO COTIZACIÓN</a>
									</li>

								<?php endif; ?>

							</ul>
						</div>


						<?php if ($rango == "0" || $rango == 0 || $rango == "1" || $rango == 1) : ?>
							<h5 class="title_feature">ADMINISTRAR BASE DATOS - NOTAS NEXT</h5>

							<div class="subMenuFeature_lista">
								<ul class="lista_features justify-content-start">

									<li class="li item_features">
										<a href="#" class="item_link_features" id="categoria_notas_next"><span class="icon icon-book"></span>CATEGORIA NOTAS</a>
									</li>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_materiales_cuestionario"><span class="icon icon-plug"></span>MATERIALES Y ACCESORIOS</a>
									</li>

								</ul>
							</div>

						<?php endif; ?>

					</div>
				</li>

				<li class="list_item" id="list_soporte_tecnico">
					<a href="#" class="item_link"><span class="icon icon-cog"></span>SOPORTE TÉCNICO</a>

					<div class="subMenu_features">

						<h5 class="title_feature">SOPORTE TÉCNICO</h5>

						<div class="subMenuFeature_lista">
							<ul class="lista_features">

								<?php if ($ver_ingresar_equipo == true) : ?>

									<li class="li item_features" id="registrar_ingreso">
										<a href="#" class="item_link_features"><span class="icon icon-list-add"></span>INGRESO DE EQUIPO</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_buscar_ingresos == true) : ?>

									<li class="li item_features" id="vista_general_ingresos">
										<a href="#" class="item_link_features"><span class="icon icon-clipboard"></span>BUSCAR INGRESOS</a>
									</li>

								<?php endif; ?>

								<!-- <li class="li item_features" id="mantenimientos">
							<a href="#" class="item_link_features"><span class="icon icon-database"></span>GESTIONAR DATOS</a>
						</li>
 -->
								<?php if ($ver_comprobantes == true) : ?>

									<li class="li item_features" id="doc_soporte">
										<a href="#" class="item_link_features"><span class="icon icon-note"></span>FACTURACIÓN ELECTRÓNICA</a>
									</li>

								<?php endif; ?>

								<?php if ($regular_comprobantes == true) : ?>

									<li class="li item_features" id="regular_comprobantes">
										<a href="#" class="item_link_features"><span class="icon icon-check"></span>REGULAR COMPROBANTES</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_reportes == true) : ?>

									<li class="li item_features" id="reportes_soporte">
										<a href="#" class="item_link_features"><span class="icon icon-chart-bar"></span>REPORTES SOPORTE TECNICO</a>
									</li>

								<?php endif ?>

							</ul>
						</div>

						<h5 class="title_feature">ADMINISTRAR BASE DATOS - SOPORTE TÉCNICO</h5>

						<div class="subMenuFeature_lista">
							<ul class="lista_features">

								<?php if ($ver_clientes == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_clientes_form"><span class="icon icon-id-badge"></span>CLIENTES</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_equipos == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_equipos_form"><span class="icon icon-laptop"></span>EQUIPOS</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_marcas == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_marcas_form"><span class="icon icon-tags"></span>MARCAS</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_status == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_status_form"><span class="icon icon-th-list"></span>STATUS</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_usuarios == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_usuarios_form"><span class="icon icon-user-plus"></span>USUARIOS</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_tipo_user == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_tipo_usuarios_form"><span class="icon icon-group-circled"></span>TIPO USUARIOS</a>
									</li>

								<?php endif; ?>

								<?php if ($ver_servicios == true) : ?>

									<li class="li item_features">
										<a href="#" class="item_link_features" id="ir_servicios_form"><span class="icon icon-cog-alt"></span>SERVICIOS</a>
									</li>

								<?php endif; ?>

							</ul>
						</div>

					</div>
				</li>

				<li class="list_item push" id="list_perfil"><a href="#" class="item_link"><span class="icon icon-user"></span>PERFIL <span class="circle_notification"></span></a>

					<div class="alert_mensaje">
						<span class="fa fa-caret-up icon"></span>
						<span class="messsage_notificacion">Completar datos del Perfil</span>
					</div>

					<div class="subMenu_section">
						<ul class="lista_section">
							<li class="li item_section profile_item" disabled>
								<input type="hidden" id="usuario_validado" value="<?php echo $usuario_validado; ?>">
								<input type="hidden" id="id_usuario_validado" value="<?php echo $id_usuario; ?>">
								<input type="hidden" id="id_usuario_entregado" value="<?php echo $usuario; ?>">
								<a href="#" class="item_link_section" disabled id="nombre_usuario"><?php echo $usuario; ?></a>
							</li>
							<li class="li item_section">
								<a href="#" class="item_link_section" id="ir_editar_perfil"><span class="icon icon-vcard"></span>Editar Perfil <span class="circle_notification"></span></a>
							</li>
							<li class="li item_section">
								<a href="../supportnext2021/cerrar_session.php" class="item_link_section"><span class="icon icon-off"></span>Salir</a>
							</li>
						</ul>
					</div>
				</li>
			</ul>
		</div>
	</nav>
	<div id="principal">
		<div class="my-custom-scrollbar-principal">
			<div id="datos"></div>
		</div>
	</div>

	<span class="version_sistema"> &copy; NEXT TECHNOLOGIES EIRL 2012 - v3.0.0</span>

	<div class="modal fade in" id="modal_postergar_nota" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog modal-dialog-centered modal-md" role="document">
			<div class="modal-content">

				<div class="modal-header bg_header_modal_notas">
					<h5 class="modal-title text-light">Notas Next </h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<div class="contenedor_postergar_nota col-sm-12">

						<h3 class="titulo_descripcion_nota">Postergar Fecha de Asistencia</h3>
						<input type="hidden" id="id_nota_postergar">

						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<span class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-calendar pr-1"></span> FECHA POSTERGAR </span>
							</span>
							<input type="text" id="fecha_nota_postergar" tabindex="1" class="form-control" readonly required autocomplete="off">
						</div>

						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<span class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-clock-o pr-1"></span>HORA POSTERGAR&nbsp;</span>
							</span>
							<input class="hora form-control" id="hora_nota_postergar" tabindex="1" type="text" readonly autocomplete="off" required>
							<span class="fa fa-clock-o pl-2 icono_btn_hora" id="icono_btn_hora_postergar"></span>
						</div>

						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<div class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-bell-o pr-1"></span> NOTIFICARME &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span>
							</div>
							<select class="form-control" id="slc_notificacion_nota_postergar">
								<option class="h6" value="" selected>SELECCIONAR</option>
								<option class="h6" value="15">15 min antes</option>
								<option class="h6" value="30">30 min antes</option>
								<option class="h6" value="60">1 hr antes</option>
								<option class="h6" value="120">2 hrs antes</option>
								<option class="h6" value="300">5 hrs antes</option>
							</select>
							<span class="fa fa-bell pl-2 icono_btn_hora" id="icono_btn_notificacion_postergar"></span>

						</div>

						<div class="input-group input-group-sm mb-1 group_prepend_notas">
							<span class="input-group-prepend">
								<span class="input-group-text"><span class="fa fa-info-circle pr-1"></span> OBSERVACIONES &nbsp;&nbsp; &nbsp; </span>
							</span>
							<input type="text" id="observacion_nota_postergar" tabindex="3" class="form-control text-uppercase" autocomplete="off">

							<span class="fa fa-info-circle pl-2 icono_btn_hora" id="icono_btn_notificacion_postergar"></span>

						</div>

						<div class="col-sm-12 text-center p-2">
							<a class="button btn_confirmar" href="#" id="btn_confirmar_postergar"><span class="fa fa-check-circle pr-1"></span> Confirmar Fecha </a>
							<a class="button btn_cancelar_nota" href="#" id="btn_limpiar_postergar" data-dismiss="modal"><span class="fa fa-trash pr-1"></span> Cancelar </a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>


<?php if (!empty($otm)) : ?>
	<script>
		
	</script>
<?php endif; ?>

</html>