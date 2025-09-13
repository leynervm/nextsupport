<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="../img/imagotipo.ico" type="image/x-icon"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Next Technologies-Consultas</title>
    <link rel="stylesheet" href="../css/bootstrap_4.css">
    <link rel="stylesheet" href="../css/sweetalert.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> -->
    <link rel="stylesheet" type="text/css" href="../css/multi-step.css">

    <script type="text/javascript" src="../js/jquery-3.4.1.js"></script>
    <script type='text/javascript' src='../js/jquery.min.js'></script>
    <script type="text/javascript" src="../js/jquery.js"></script>  
    <script type="text/javascript" src="../js/sweetalert-dev.js"></script>
    <script type="text/javascript" src="../js/sweetalert.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.js"></script>
    <script type="text/javascript" src="../js/toastr.min.js"></script>
    <script type="text/javascript" src="../js/main.js"></script>
    <script type="text/javascript" src="../js/jquery-ui.js"></script>

    
 <body id="bgConsultaEquipo">
    <div class="row vh-100 m-0 align-items-center" id="resultados_general">
        <div class="container">
            <div class="px-3">
                <div class="row justify-content-center mb-3">
                    <img src="../img/logo.png" class="img-fluid" alt="Responsive image" id="logo_buscar">
                </div>
                <div class="row justify-content-center" id="form_buscar">
                    <div class="input-group input-group-sm my-2 col-md-9 col-sm-12">
                        
                        <input type="text" class="form-control text-uppercase text-next text_search_next" placeholder="buscar" id="public_buscar_text" autocomplete="off" maxlength="11" required>
                        <a class="btn_search_next" id="public_btn_buscar" href="#"><i class="fa fa-search text-light"></i></a>
                    </div>
                    <div class="col-sm-9 mt-5" id="alert_modalBusqueda"><span class="fa fa-info"></span>No se encontraron resultados</div>
                </div>
                

                <div class="row align-content-center" id="resultados_step">
                   
                    <div class="container-fluid" id="grad1">
                        <div class="row justify-content-center mt-0">
                            <div class="col-sm-12 col-md-12 px-0">
                                <div class="card bg-transparent">
                                    <h2 class="text-light" id="titleResult"><i class="fa fa-mouse-pointer mr-2"></i>Resultados de búsqueda : &nbsp;<strong id="otmResult"></strong></h2>
                                   <div class="row px-3">
                                        <div class="col-sm-12">
                                            <ul id="datosResult" class="row justify-content-center">
                                                <li class="itemResult " id="cliente"><strong id="clienteResult"></strong></li>
                                                <li class="itemResult " id="equipo"><strong id="equipoResult"></strong></li>
                                                <li class="itemResult " id="marca"><strong id="marcaResult"></strong></li>
                                                <li class="itemResult " id="modelo"><strong id="modeloResult"></strong></li>
                                                <li class="itemResult " id="serie"><strong id="serieResult"></strong></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <form id="msform">
                                                <ul id="progressbar" class="text-light">
                                                    <li class="estado_item" id="ingreso"><strong>Equipo Ingresado</strong></li>
                                                    <li class="estado_item" id="proceso"><strong>En proceso</strong></li>
                                                    <li class="estado_item " id="realizado"><strong>Realizado</strong></li>
                                                    <li class="estado_item " id="entregado"><strong>Entregado</strong></li>
                                                </ul>
                                                <fieldset id="fieldset"></fieldset>
                                                
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>             
            </div>
        </div>
    </div>
</body>

<!-- <a class="btn btn-next text-capitalize text-light mx-3" id="public_btn_volver"><i class="text-light fa fa-arrow-left"></i>&nbsp;Nueva Consulta</a>

<a class="btn btn-dark text-capitalize text-light mx-3" id="public_btn_imprimir"><i class="text-light fa fa-print"></i>&nbsp;Imprimir Informe Servicio</a>  --> 



