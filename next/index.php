<?php

// error_reporting(0);
include("../supportnext2021/conexion.php");
session_start();

if (isset($_SESSION['usuario_next21'])) {
    $usuario = $_SESSION['usuario_next21'];
    $usuario_validado = $_SESSION["usuario_validado"];
    // $id_sesion = $_SESSION['id_sesion'];

    if ($usuario_validado == "true") {

        if (time() - $_SESSION['next_time'] < $tiempo_session) {
            $_SESSION['next_time'] = time();
            header("Location:principal.php");  
        }    
    }
}

 ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="../img/imagotipo.ico" type="image/x-icon"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Iniciar Sesión - Next Technologies</title>
    <link rel="stylesheet" href="../css/bootstrap_4.css">
    <link rel="stylesheet" href="../css/bootstrap4-toggle.min.css">
    <link rel="stylesheet" href="../css/sweetalert.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/calendario.css">
    <link rel="stylesheet" href="../css/mis-estilos.css">
    
    
    <script type="text/javascript" src="../js/jquery-3.4.1.js"></script>
    <script type="text/javascript" src="../js/jquery.js"></script>
    <script type="text/javascript" src="../js/sweetalert-dev.js"></script>
    <script type="text/javascript" src="../js/sweetalert.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap4-toggle.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/push.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.js"></script>
    <script type="text/javascript" src="../js/toastr.min.js"></script>
    <script type="text/javascript" src="../js/main.js"></script>
    <script type="text/javascript" src="../js/jquery-ui.js"></script>
    <script type="text/javascript" src="../js/validaciones.js"></script>

</head>
<body>
<script>

    function validar_usuario(){

        var usuario = $('#usuario_text').val().trim();
        var clave = $('#contraseña_text').val().trim();

        var datos = {
            usuario_next : usuario,
            clave_next : clave
        }

        if (usuario == "") {
            setTimeout(function (){
                $('#alert_login').fadeOut(300);
            }, 2000);
            $('#alert_login').html('<i class="fa fa-info"></i>Ingrese Usuario').fadeIn(300);
            $('#usuario_text').focus();
        }
        else if (clave == "") {
           setTimeout(function (){
                $('#alert_login').fadeOut(300);
            }, 2000);
            $('#alert_login').html('<i class="fa fa-info"></i>Ingrese Contraseña').fadeIn(300);
            $('#contraseña_text').focus();
        }
        else{
            $.post('validar-usuario.php',datos,function(respuesta){

                try {
                    console.log(respuesta);
                    var datos = JSON.parse(respuesta);
                    
                    
                    if (datos.success == true) {
                       document.location.href='principal.php';
                    }
                    else if (datos.success == 1) {
                        setTimeout(function (){
                            $('#alert_login').fadeOut(300);
                        }, 3000);
                        $('#alert_login').html('<i class="fa fa-info"></i>Error de consulta').fadeIn(300);
                    }
                    else if (datos.success == 2) {
                        setTimeout(function (){
                            $('#alert_login').fadeOut(300);
                        }, 2000);
                        $('#alert_login').html('<i class="fa fa-info"></i>Usuario no registrado').fadeIn(300);
                        $('#usuario_text').focus();
                    }
                    else if (datos.success == 3) {
                        setTimeout(function (){
                            $('#alert_login').fadeOut(300);
                        }, 2000);
                        $('#alert_login').html('<i class="fa fa-info"></i>Contraseña incorrecta').fadeIn(300);
                        $('#contraseña_text').focus();
                    }
                    else {
                        setTimeout(function (){
                            $('#alert_login').fadeOut(300);
                        }, 3000);
                        $('#alert_login').html('<i class="fa fa-info"></i>Error desconocido de login').fadeIn(300);
                    }
                }
                catch(e) {
                    console.log(e);
                }
            })
        }
    }

    $(document).on('keypress','#usuario_text',function(e){
        var keycode = (e.keyCode ? e.keyCode : e.which);
        if(keycode == '13'){
            if ($('#contraseña_text').val().trim()!== "") {
                validar_usuario();
            }
            else{
                $('#contraseña_text').focus();
            }
        }
        if(keycode == '32'){
            return false;
        }
    })

    $(document).on('keypress','#contraseña_text',function(e){
        var keycode = (e.keyCode ? e.keyCode : e.which);
        if(keycode == '13'){
            if ($('#usuario_text').val().trim()!== "") {
                validar_usuario();
            }
            else{
                $('#usuario_text').focus();
            }
        }
        if(keycode == '32'){
            return false;
        }
    })

</script>

<div class="contenedor_login">
    <div class="fondo_acceso_denegado">
        <div class="img_login">
            <img src="../img/logo.png" class="img-fluid" alt="Responsive image">
        </div>
        <div class="text-center">
            <a data-toggle="modal" data-target="#modal_login" href="#" class="button btn_sesion">Iniciar Sesión</a>
        </div>
    </div>
</div>

<div class="modal fade in" id="modal_login" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-light" id="exampleModalLabel">Iniciar Sesión</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button id="btn_cerrar_alerta">
            </div>
             <div class="modal-body rounded-bottom pt-0 mt-0" id="modal_login_body">
                <form action="validar-usuario.php" method="POST" enctype="multipart/form-data">                      
                    <div class="container-fluid text-next text-center">
                        <div id="imagen-logo" class="m-0 p-0">
                            <img src="../img/login.png" class="img-fluid" alt="Responsive image">
                        </div>

                        <p class="text-next mb-3"> Ingresar usuario y contraseña</p>

                        <div class="form-floating text-next">
                            <div class="form-group">
                                <input type="text" class="form-control text-center" id="usuario_text" placeholder="Usuario" required name="usuario_next" />
                            </div> 
                        </div>
                        
                        <div class="form-floating text-next">
                            <div class="form-group mb-0">
                                <input type="password" class="form-control text-center" id="contraseña_text" placeholder="Contraseña" name="clave_next" required />
                            </div> 
                        </div> 

                        <div id="body_alertLogin">
                            <div id="alert_login">
                                <i class="fa fa-info"></i>Contraseña Incorrecta
                            </div>
                        </div>

                        <div class="text-center">
                            <!-- <input type="submit" value="Ingresar" class="btn btn-next text-capitalize" id="btn_ingresar"> -->
                            <a href="#" class="button btn_login" onclick="validar_usuario();">Ingresar</a>
                            <!-- <a class="btn btn-outline-next py-1 text-capitalize" href="#" onclick="cerrar_modal();">Cerrar</a> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>