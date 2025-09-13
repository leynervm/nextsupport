<?php

date_default_timezone_set("America/Lima");
include("../supportnext2021/conexion.php");
session_start();

if (isset($_SESSION['usuario_next21'])) {
    if (time() - $_SESSION['next_time'] < $tiempo_session) {
        $_SESSION['next_time'] = time();


        $token = '8jAXsH5BbAfpw6fxTP3YZBbnQVP02S7PB4nUxNjV';
        // Iniciar llamada a API
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.cloudflare.com/client/v4/user/tokens/verify',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $resultado = json_decode($response);


        $curlZones = curl_init();
        curl_setopt_array($curlZones, array(
            CURLOPT_URL => 'https://api.cloudflare.com/client/v4/zones',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token
            ),
        ));

        $responseZones = curl_exec($curlZones);
        curl_close($curlZones);
        $resultadoZones = json_decode($responseZones);
        // print_r	($resultadoZones);

        function saber_navegador()
        {

            if (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== false)
                return 'Navegador: Internet explorer';
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Trident') !== false)
                return 'Navegador:  Internet explorer';
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox') !== false)
                return 'Navegador:  Mozilla Firefox';
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome') !== false)
                return 'Navegador: Google Chrome';
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mini') !== false)
                return "Navegador: Opera Mini";
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Opera') !== false)
                return "Navegador: Opera";
            elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Safari') !== false)
                return "Navegador:  Safari";
            else
                return 'Other';
        }

        $navegador = saber_navegador();
        $ip_local = getHostByName(php_uname('n'));
        $ip_publica = file_get_contents('http://checkip.amazonaws.com/');
    } else {
        session_unset();
        session_destroy();
        $json = array('error' => "login Expired");
        echo json_encode($json);
        die();
    }
} else {
    $json = array('error' => "login Required");
    echo json_encode($json);
    die();
}

?>

<link rel="shortcut icon" href="../img/imagotipo.ico" type="image/x-icon" />
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Administrar Token Cloudfare - Next Technologies</title>
<!-- <link rel="stylesheet" href="../css/bootstrap_4.css"> -->
<link rel="stylesheet" href="../css/bootswatch.css">
<style>
    .link_dns:hover {
        background: #eef7eb !important;
    }

    .container {
        position: relative;
        height: 100vh;
    }

    .container .row {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }
</style>


<div class="container">
    <div class="d-flex flex-wrap w-100 mx-auto justify-content-around align-items-start">
        <div style="max-width: 600px;" class="col-sm-12 col-lg-8 bg-light p-3 mt-3 rounded border border-warning">
            <h3 class="text-warning text-center small"><strong>ZONAS DNS CLOUDFARE</strong></h3>

            <?php
            if ($resultadoZones) {
                if (count($resultadoZones->result)) {
                    foreach ($resultadoZones->result as $key) {
            ?>

                        <a href="registros-dns-cloudfare.php?id=<?php echo $key->id; ?>" class="border border-success p-2 rounded bg-white text-decoration-none d-block mb-1 link_dns">
                            <p class="w-100 mb-0 font-weight-normal text-success d-inline-flex justify-content-between">
                                <?php
                                echo $key->name;
                                ?>
                                <span class="badge bg-success rounded-pill">
                                    <?php
                                    echo $key->status;
                                    ?>
                                </span>
                            </p>

                            <div class="my-1 rounded d-flex justify-content-end flex-wrap" style="gap:3px">
                                <?php
                                if ($key->permissions) {
                                    foreach ($key->permissions as $k => $m) {
                                ?>
                                        <span class="badge bg-light rounded-pill">
                                            <?php
                                            echo $m;
                                            ?>
                                        </span>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </a>

            <?php
                    }
                }
            }
            ?>

            <?php
            if ($resultadoZones) {
                if (count($resultadoZones->messages)) {
            ?>

                    <h6 class="font-weight-bold my-1">MENSAJES</h6>
                    <div class="mb-1 rounded d-flex">
                        <?php

                        foreach ($resultadoZones->messages as $key => $value) {
                        ?>
                            <div class=" p-1 bg-light rounded">
                                <div>
                                    <p class="mb-0 font-weight-bold text-uppercase">Código :</p>
                                    <span class="badge bg-success text-uppercase rounded-pill">
                                        <?php
                                        echo $value->code;
                                        ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="mb-0 font-weight-bold text-uppercase">MENSAJE :</p>
                                    <span class="badge bg-success text-uppercase rounded-pill">
                                        <?php
                                        echo $value->message;
                                        ?>
                                    </span>
                                </div>
                            </div>
                        <?php
                        }

                        ?>
                    </div>

            <?php
                }
            }
            ?>

            <?php
            if ($resultadoZones) {
                if (count($resultadoZones->errors)) {
            ?>

                    <h6 class="font-weight-bold my-1">ERRORES</h6>
                    <div class="mb-1 rounded d-flex">
                        <?php

                        foreach ($resultadoZones->errors as $key => $value) {
                        ?>
                            <div class=" p-2 bg-light rounded">
                                <div>
                                    <p class="mb-0 font-weight-bold text-uppercase">Código :</p>
                                    <span class="badge bg-success text-uppercase rounded-pill">
                                        <?php
                                        echo $value->code;
                                        ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="mb-0 font-weight-bold text-uppercase">MENSAJE :</p>
                                    <span class="badge bg-success text-uppercase rounded-pill">
                                        <?php
                                        echo $value->message;
                                        ?>
                                    </span>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
            <?php
                }
            }
            ?>

            <h6 class="font-weight-bold mt-5 small"><strong>INFORMACION DEL RESULTADO</strong></h6>
            <div class="mb-3 rounded d-flex flex-row flex-wrap" style="gap: 5px;">
                <?php
                if ($resultadoZones->result_info) {
                    foreach ($resultadoZones->result_info as $k => $m) {
                ?>

                        <div class="bg-white p-2 rounded">
                            <small class="mb-0 font-weight-bold text-uppercase small ">
                                <?php
                                echo $k;
                                ?>
                                : </small>
                            <span class="badge bg-warning text-uppercase rounded-pill">
                                <?php
                                echo $m;
                                ?>
                            </span>
                        </div>
                <?php
                    }
                }
                ?>
            </div>

        </div>
        <div style="max-width: 600px;" class="col-sm-12 col-12 col-lg-4 bg-light p-3 mt-3 rounded border border-warning">
            <h3 class="text-warning text-center small"><strong>TOKEN CLOUDFARE</strong></h3>
            <div class="p-1 bg-white rounded d-block w-100">
                <div>
                    <small class="mb-0 font-weight-bold text-uppercase small">ID Token :</small>
                    <span class="badge bg-success rounded-pill">
                        <?php
                        if ($resultado->result) {
                            echo ($resultado->result->id);
                        }
                        ?>
                    </span>
                </div>
                <div class="mt-1">
                    <small class="mb-0 font-weight-bold text-uppercase small">Estado Token :</small>
                    <span class="badge bg-success rounded-pill text-uppercase">
                        <?php
                        if ($resultado->result) {
                            echo ($resultado->result->status);
                        }
                        ?>
                    </span>
                </div>
            </div>

            <?php
            if ($resultado) {
                if (count($resultado->messages)) {
            ?>

                    <h6 class="font-weight-bold my-1 small"><strong>MENSAJES</strong></h6>
                    <div class="mb-1 rounded d-flex">
                        <?php
                        foreach ($resultado->messages as $key => $value) {
                        ?>
                            <div class="p-1 bg-white rounded d-block w-100">
                                <div>
                                    <small class="mb-0 font-weight-bold text-uppercase small">Código :</small>
                                    <span class="badge bg-success rounded-pill">
                                        <?php
                                        echo $value->code;
                                        ?>
                                    </span>
                                </div>
                                <div>
                                    <small class="mb-0 font-weight-bold small text-uppercase">MENSAJE :</small>
                                    <span class="badge bg-success rounded-pill">
                                        <?php
                                        echo $value->message;
                                        ?>
                                    </span>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
            <?php
                }
            }
            ?>


            <?php
            if ($resultado) {
                if (count($resultado->errors)) {
            ?>
                    <h6 class="font-weight-bold my-1 small"><strong>ERRORES</strong></h6>
                    <div class="mb-1 rounded d-flex">
                        <?php
                        foreach ($resultado->errors as $key => $value) {
                        ?>
                            <div class="p-1 bg-white rounded d-block w-100">
                                <div>
                                    <small class="mb-0 font-weight-bold text-uppercase small">Código :</small>
                                    <span class="badge bg-success text-uppercase">
                                        <?php
                                        echo $value->code;
                                        ?>
                                    </span>
                                </div>
                                <div>
                                    <small class="mb-0 font-weight-bold text-uppercase small">MENSAJE :</small>
                                    <span class="badge bg-success text-uppercase">
                                        <?php
                                        echo $value->message;
                                        ?>
                                    </span>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
            <?php
                }
            }
            ?>

            <h6 class="font-weight-bold my-1 mt-3 small"><strong>INFORMACIÓN DEL NAVEGADOR</strong></h6>
            <div class="p-1 bg-white rounded d-block w-100">
                <div>
                    <small class="small">
                        <?php
                        echo $navegador;
                        ?>
                    </small>
                </div>
                <div class="mt-1">
                    <small class="mb-0 font-weight-bold text-uppercase small">IP Local :</small>
                    <span class="badge bg-light rounded-pill text-uppercase">
                        <?php
                        echo $ip_local;
                        ?>
                    </span>
                </div>
                <div class="mt-1">
                    <small class="mb-0 font-weight-bold text-uppercase small">IP Pública :</small>
                    <span class="badge bg-light rounded-pill text-uppercase">
                        <?php
                        echo $ip_publica;
                        ?>
                    </span>
                </div>
            </div>


        </div>
    </div>
</div>