<?php

date_default_timezone_set("America/Lima");
include("../supportnext2021/conexion.php");
session_start();

if (isset($_SESSION['usuario_next21'])) {
    if (time() - $_SESSION['next_time'] < $tiempo_session) {
        $_SESSION['next_time'] = time();
        if (isset($_GET["id"])) {

            $token = '8jAXsH5BbAfpw6fxTP3YZBbnQVP02S7PB4nUxNjV';
            $id = trim($_GET["id"]);
            // Iniciar llamada a API
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.cloudflare.com/client/v4/zones/' . $id . '/dns_records',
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
        } else {
            $json = array('error' => "Error de Tokens");
            echo json_encode($json);
            die("Error de Tokens");
        }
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
<link rel="stylesheet" href="../css/sweetalert.css">

<script type="text/javascript" src="../js/jquery-3.4.1.js" defer></script>
<script type="text/javascript" src="../js/jquery.js" defer></script>
<script type="text/javascript" src="../js/sweetalert.min.js"></script>
<!-- <script type="text/javascript" src="../js/bootstrap4-toggle.min.js" defer></script> -->
<script type="text/javascript" src="../js/bootstrap.min.js" defer></script>
<script type="text/javascript" src="../js/bootstrap.js" defer></script>

<div class="container bg-light py-3 rounded">
    <!-- Modal -->
    <?php
    if ($resultado) {
        if (count($resultado->result)) {
            foreach ($resultado->result as $key) {
                if ($key->type == "A") {
    ?>
                    <div class="modal fade" data-backdrop="static" id="<?php echo $key->id; ?>" tabindex="-1" role="dialog" aria-labelledby="<?php echo $key->id; ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Editar Registro DNS</h5>
                                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true"></span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form class="form_registro_dns">
                                        <input type="hidden" name="zone_id" value="<?php echo $id; ?>">
                                        <input type="hidden" name="record_id" value="<?php echo $key->id; ?>">

                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Tipo :</span>
                                            </div>
                                            <input type="text" class="form-control" name="type" value="<?php echo $key->type; ?>" disabled readonly>
                                        </div>

                                        <div class="input-group mt-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Nombre :</span>
                                            </div>
                                            <input type="text" class="form-control" name="name" value="<?php echo $key->name; ?>" disabled readonly>
                                        </div>

                                        <div class="input-group mt-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Contenido :</span>
                                            </div>
                                            <input type="text" class="form-control numeric" name="content" value="<?php echo $key->content; ?>">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                                            <button type="submit" class="btn btn-primary edit_zone_dns">Guardar Cambios</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
    <?php
                }
            }
        }
    }
    ?>


    <form id="form_records_dns" class="table-responsive mt-3 p-3 rounded border border-warning">
        <h3 class="text-warning text-center small"><strong>REGISTROS DNS CLOUDFARE</strong></h3>
        <table class="table table-hover bg-light table-striped rounded">
            <thead>
                <tr>
                    <th class="text-center" scope="col">#</th>
                    <th class="text-center" scope="col">TIPO</th>
                    <th scope="col">NOMBRE</th>
                    <th scope="col">CONTENIDO</th>
                    <th class="text-center" scope="col">ESTADO DE PROXY</th>
                    <th class="text-center" scope="col">TTL</th>
                    <th class="text-center" scope="col">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($resultado) {
                    if (count($resultado->result)) {
                        foreach ($resultado->result as $key) {
                ?>

                            <tr>
                                <td class="text-center align-middle">
                                    <?php
                                    if ($key->type == "A") {
                                    ?>
                                        <div class="">
                                            <input type="checkbox" name="records[]" class="form-check-input" value="<?php echo $key->id; ?>" id="<?php echo $key->id; ?>">
                                            <label class="form-check-label" for="<?php echo $key->id; ?>"></label>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </td>
                                <td class="text-center align-middle">
                                    <?php
                                    echo $key->type;
                                    ?>
                                </td>
                                <td class="align-middle">
                                    <?php
                                    echo $key->name;
                                    ?>
                                </td>
                                <td class="align-middle">
                                    <?php
                                    echo $key->content;
                                    ?>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="badge bg-warning rounded-pill">
                                        <?php
                                        echo $proxied = $key->proxied == 1 ? 'Redirigido por proxy' : 'Solo DNS';
                                        ?>
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <?php
                                    echo $ttl = $key->ttl == 1 ? 'Automático' : 'Manual';
                                    ?>
                                </td>
                                <td class="text-center align-middle">
                                    <?php
                                    if ($key->type == "A") {
                                    ?>
                                        <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#<?php echo $key->id; ?>">Editar</button>
                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>

                <?php
                        }
                    }
                }
                ?>

            </tbody>
        </table>
        <button type="submit" class="btn btn-outline-primary">Editar</button>
    </form>

    <?php
    if ($resultado) {
        if (count($resultado->messages)) {
    ?>

            <h6 class="font-weight-bold mt-3">MENSAJES</h6>
            <div class="mb-3 rounded d-flex">
                <?php

                foreach ($resultado->messages as $key => $value) {
                ?>
                    <div class=" p-2 bg-light rounded">
                        <div>
                            <p class="mb-0 font-weight-bold text-uppercase">Código :</p>
                            <span class="badge badge-success text-uppercase">
                                <?php
                                echo $value->code;
                                ?>
                            </span>
                        </div>
                        <div>
                            <p class="mb-0 font-weight-bold text-uppercase">MENSAJE :</p>
                            <span class="badge badge-success text-uppercase">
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

            <h6 class="font-weight-bold mt-3">ERRORES</h6>
            <div class="mb-3 rounded d-flex">
                <?php

                foreach ($resultado->errors as $key => $value) {
                ?>
                    <div class=" p-2 bg-light rounded">
                        <div>
                            <p class="mb-0 font-weight-bold text-uppercase">Código :</p>
                            <span class="badge bg-success text-uppercase">
                                <?php
                                echo $value->code;
                                ?>
                            </span>
                        </div>
                        <div>
                            <p class="mb-0 font-weight-bold text-uppercase">MENSAJE :</p>
                            <span class="badge bg-warning rounded-pill text-uppercase">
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
        if ($resultado->result_info) {
            foreach ($resultado->result_info as $k => $m) {
        ?>

                <div class="bg-white p-2 rounded">
                    <small class="mb-0 font-weight-bold text-uppercase small ">
                        <?php
                        echo $k;
                        ?>
                        : </small>
                    <span class="badge bg-warning rounded-pill text-uppercase small">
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
<div class="modal fade" id="modal_records_dns" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_records_dns" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Actualizar Records DNS</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body">
                <form id="modal_form_records_dns">
                    <div id="div_records_dns"></div>
                    <div class="input-group mt-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Contenido :</span>
                        </div>
                        <input type="text" class="form-control numeric" name="content" id="content" placeholder="Dirección IP del registro de tipo A">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(e) {

        $(".form_registro_dns").submit(function(e) {
            e.preventDefault();

            // var inputs = $(this).find("input[type='text']");
            var inputs = $(this).find("input");
            var records = [];
            const item = {};
            let contador = 0;
            let zone_id = '';
            let record_id = '';

            for (var i = 0; i < inputs.length; i++) {
                let name = inputs[i].getAttribute("name");
                item[name] = inputs[i].value;
                contador++;
            }

            if (contador > 0) {

                var ipaddress = /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;

                if (ipaddress.test(item.content)) {
                    records.push(item);
                    swal({
                            title: "Seguro que desea actualizar los records DNS ?",
                            text: "No podrás deshacer este paso, se actualizarán todos los records seleccionados de tipo A por la nueva dirección IP ingresada.",
                            type: "info",
                            showCancelButton: true,
                            cancelButtonText: "Cancelar",
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Confirmar",
                            closeOnConfirm: false
                        },
                        function(isConfirm) {
                            if (isConfirm) {
                                updateRecords(records);
                            }
                        });
                } else {
                    swal({
                        type: "info",
                        title: "Mensaje !",
                        text: "Por favor ingrese una dirección IP válida !",
                        showConfirmButton: true,
                        allowOutsideClick: true
                    })
                }
            }
        });

        $("#form_records_dns").submit(function(e) {
            e.preventDefault();

            var inputs = $("form input[type='checkbox']");
            var records = [];

            for (var i = 0; i < inputs.length; i++) {
                var type = inputs[i].getAttribute("type");
                if (type == "checkbox") {
                    if (inputs[i].name == "records[]" && inputs[i].checked) {

                        const item = {};
                        var values = $('#' + inputs[i].value).find('form input');

                        for (var j = 0; j < values.length; j++) {
                            let name = values[j].name;
                            item[name] = values[j].value;
                        }
                        records.push(item);
                    }
                }
            }

            var cantidad = $("[name='records[]']:checked").length;

            if (cantidad > 0) {
                let html = '';
                let content = '';
                for (var i = 0; i < records.length; i++) {
                    html = html + `<span class="badge bg-warning rounded-pill m-1">${records[i].name}/ ${records[i].content}</span>`;
                    content = records[i].content;
                }

                $("#div_records_dns").html(html).fadeIn("fast");
                $("#div_records_dns").attr("data", JSON.stringify(records));
                $("#content").val(content);
                $("#modal_records_dns").modal("show");

            } else {
                swal({
                    type: "info",
                    title: "Mensaje !",
                    text: "Por favor seleccione los registros DNS !",
                    showConfirmButton: true,
                    allowOutsideClick: true
                })
            }
        })

        $("#modal_form_records_dns").submit(function(e) {
            e.preventDefault();
            var data = $("#div_records_dns").attr("data");
            try {
                var records = JSON.parse(data);
                let new_content = $(this).find("input")[0].value;
                var ipaddress = /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;

                if (ipaddress.test(new_content)) {
                    for (var i = 0; i < records.length; i++) {
                        records[i].content = new_content;
                    }
                    swal({
                            title: "Seguro que desea actualizar los records DNS ?",
                            text: "No podrás deshacer este paso, se actualizarán todos los records seleccionados de tipo A por la nueva dirección IP ingresada.",
                            type: "info",
                            showCancelButton: true,
                            cancelButtonText: "Cancelar",
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Confirmar",
                            closeOnConfirm: false
                        },
                        function(isConfirm) {
                            if (isConfirm) {
                                updateRecords(records);
                            }
                        });

                } else {
                    swal({
                        type: "info",
                        title: "Mensaje !",
                        text: "Por favor ingrese una dirección IP válida !",
                        showConfirmButton: true,
                        allowOutsideClick: true
                    })
                }

            } catch (e) {
                console.log(e.message);
            }

        })


        $('.numeric').on('input', function() {
            this.value = this.value.replace(/[^0-9,.]/g, '').replace(/,/g, '.');
        });

        const updateRecords = records => {

            $.post("update-registro-dns.php", {
                datos: JSON.stringify(records)
            }, function(response) {
                try {
                    // console.log(response);
                    var datos = JSON.parse(response);
                    if (datos.success) {
                        swal({
                            type: "success",
                            title: "Actualizado correctamente !",
                            text: "Record DNS actualizados correctamente !",
                            timer: 1000,
                            showConfirmButton: false,
                            allowOutsideClick: true
                        })
                        $("#modal_records_dns").modal("hide");
                        location.reload(true);
                    } else {
                        swal({
                            type: "error",
                            title: "Error !",
                            text: "Error al actualizar record DNS !",
                            showConfirmButton: true,
                            allowOutsideClick: true
                        })
                    }

                } catch (e) {
                    console.log(e.message);
                }
            })
        }

    });
</script>