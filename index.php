<?php

error_reporting(0);
// $pagina = "";
if (isset($_GET['pag'])) {

    $pg = $_GET['pag'];

    // if ($pg!=="" || $pg!== undefined) {

    if ($pg == "inicio") {

        $pagina = "tienda/inicio.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    }
    // elseif ($pg == "ubicanos") {

    //     $pagina = "tienda/productos.php";
    //     $slider = 'tienda/slider.php';
    //     $footer = "tienda/footer.php";
    // }
    // elseif ($pg == "login") {

    //     $pagina = "https://next.mytienda.net/tienda/#!/66";
    //     $slider = 'tienda/slider.php';
    //     $footer = "tienda/footer.php";
    // }
    elseif ($pg == "seguridad") {

        $pagina = "tienda/seguridad-electronica.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } elseif ($pg == "informatica") {

        $pagina = "tienda/informatica.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } else if ($pg == "redes") {

        $pagina = "tienda/redes-telecomunicaciones.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } elseif ($pg == "electricidad") {

        $pagina = "tienda/electricidad-acondicionado.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } elseif ($pg == "quienes") {

        $pagina = "tienda/quienes-somos.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } elseif ($pg == "politicas") {

        $pagina = "tienda/politicas.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } elseif ($pg == "servicio") {

        $pagina = "tienda/servicio-cliente.php";
        $slider = 'tienda/slider.php';
        $footer = "tienda/footer.php";
    } else {

        $pagina = "tienda/404.php";
    }
} else {

    $pagina = "tienda/inicio.php";
    $slider = 'tienda/slider.php';
    $footer = "tienda/footer.php";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Next</title>
    <link rel="shortcut icon" href="img/imagotipo.ico" type="image/x-icon" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/tienda.css">
</head>

<body>
    <header class="header">
        <img src="img/logo.png" class="logo_header" title="Next Technologies">
        <!-- <span class="fa fa-bars icon_menu" id="btn_menu"></span> -->
        <input type="checkbox" id="btn_menu">
        <label for="btn_menu" class="fa fa-bars icon_menu"></label>

        <!-- <div class="contenedor_header">          -->
        <nav class="nav" id="nav">

            <!-- <img src="img/logo.png" class="logo_header"> -->

            <ul class="menu">

                <li class="menu_item">
                    <a class="menu_link " href="/next_old">Inicio<span class="fa fa-home"></span></a>
                </li>
                <li class="menu_item">
                    <a class="menu_link" href="https://next.mytienda.net/tienda/#!/">Productos<span class="fa fa-shopping-bag"></span></a>
                </li>
                <li class="menu_item">
                    <a class="menu_link" href="https://next.mytienda.net/tienda/#!/9999">Ofertas<span class="fa fa-tag"></span></a>
                </li>

                <li class="menu_item submenu">
                    <a class="menu_link" href="#">Soporte Técnico<span class="fa fa-chevron-down"></span></a>
                    <ul class="menu_list">
                        <li class="list_item">
                            <a class="list_link" href="buscar/index.php" target="_blank"><span class="fa fa-search"></span>Consulta estado de tu Equipo</a>
                        </li>
                        <li class="list_item">
                            <a class="list_link" href="?pag=informatica#data_principal"><span class="fa fa-laptop"></span>Informática</a>
                        </li>
                        <li class="list_item">
                            <a class="list_link" href="?pag=seguridad#data_principal"><span class="fa fa-lock"></span>Seguridad Electrónica</a>
                        </li>
                        <li class="list_item">
                            <a class="list_link" href="?pag=redes#data_principal"><span class="fa fa-wifi"></span>Redes y Telecomunicaciones</a>
                        </li>
                        <li class="list_item">
                            <a class="list_link" href="?pag=electricidad#data_principal"><span class="fa fa-plug"></span>Electricidad y Aire Acondicionado</a>
                        </li>

                    </ul>
                </li>

                <li class="menu_item">
                    <a class="menu_link" href="https://next.mytienda.net/tienda/#!/contacto">ubicanos<span class="fa fa-map-marker"></span></a>
                </li>

                <li class="menu_item ">
                    <a class="menu_link" href="https://next.mytienda.net/tienda/#!/login">Iniciar Sesión<span class="fa fa-sign-in"></span></a>
                </li>


            </ul>
        </nav>
        <!-- </div>    -->
    </header>

    <div class="contenedor_slider">
        <?php include($slider); ?>
    </div>
    <div class="contenedor" id="data_principal">
        <?php include($pagina); ?>
    </div>


    <?php include($footer); ?>


</body>

</html>
<!-- <div id="myModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="img01" src="img/ofertas 15 500 x 500.jpg">

    <div id="caption"></div>
</div> -->
<script src="js/jquery-3.4.1.js"></script>
<script src="js/tienda.js"></script>