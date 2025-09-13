<?php

setlocale(LC_TIME, 'es_PE.UTF-8', 'esp');
date_default_timezone_set('America/Lima');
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

                $ver_detalle = $permisos->ver_detalle == "true" ? true : false;
                $guardar_detalle = $permisos->s_detalle == "true" ? true : false;

                $ver_accesorio = $permisos->ver_partes == "true" ? true : false;
                $guardar_accesorio = $permisos->s_partes == "true" ? true : false;
                $editar_accesorio = $permisos->u_partes == "true" ? true : false;
                $eliminar_accesorio = $permisos->d_partes == "true" ? true : false;

                $editar_ingreso_bd = $permisos->u_ingreso == "true" ? true : false;
                $editar_ingreso = $editar_ingreso_bd == true ? "editar_ingreso" : "";
                // print_r($permisos);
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
    $consulta = "SELECT OTM, NOMBRE_RAZON_SOCIAL, INGRESO.DNI_RUC, TELEFONO, DIRECCION, FECHA, EQUIPO.EQUIPO, MARCA.MARCA , MODELO, SERIE, DESCRIPCION, FALLA, ESTADO, SERVICIO, CONTACTO, CELULAR, CORREO,date(FECHA)AS F_INGRESO, to_char(FECHA, 'HH12:MI:SS') AS HORA,COSTO_SERVICIO,USUARIO,STATUS,ICONO FROM INGRESO INNER JOIN CLIENTE ON INGRESO.DNI_RUC = CLIENTE.DNI_RUC INNER JOIN EQUIPO ON INGRESO.ID_EQUIPO = EQUIPO.ID_EQUIPO INNER JOIN MARCA ON INGRESO.ID_MARCA = MARCA.ID_MARCA WHERE OTM = '$otm' AND ESTADO NOT IN ('ANULADO') ORDER BY OTM ASC";
    $ejecutar = pg_query($conexion, $consulta);

    if (!$ejecutar) {
        $json[] = array('success' => 1);
    } else {

        if (pg_num_rows($ejecutar) > 0) {
            $json = pg_fetch_object($ejecutar);
            // echo json_encode($json);
        }
    }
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

        <input type="hidden" id="usuario_validado" value="<?php echo $usuario_validado; ?>">
        <input type="hidden" id="id_usuario_validado" value="<?php echo $id_usuario; ?>">
        <input type="hidden" id="id_usuario_entregado" value="<?php echo $usuario; ?>">

        <img class="img-fluid navbar-brand" alt="Responsive image" src="../img/logo.png" id="imagen">
    </nav>
    <div id="principal">
        <div class="my-custom-scrollbar-principal">
            <div id="datos">
            </div>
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


<script>
    document.addEventListener('DOMContentLoaded', () => {

        let otm = "<?= $otm ?>";
        console.log(otm);

        $.post('../supportnext2021/retornar-mi-equipo.php', {
            otm: otm
        }, function(respuesta) {
            if (checkJSON(respuesta)) {

                var datos = JSON.parse(respuesta);

                if (datos.success == "login") {
                    window.location = "../next/index.php";
                } else if (datos.success == true) {

                    cargar_detalle_ingreso(datos);

                } else if (datos.success == 1) {
                    swal({
                        type: 'info',
                        title: 'Error al cargar detalles de ingreso !',
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                } else if (datos.success == 2) {
                    swal({
                        type: 'info',
                        title: 'No se encontraron al cargar detalles de ingreso !',
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                } else {
                    swal({
                        type: 'error',
                        title: 'Error no identificado al cargar detalles de ingreso !',
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                }
            } else {
                console.log(respuesta);
            }
        })
    })
</script>

</html>