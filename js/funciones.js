var checkJSON = function (m) {
    if (typeof m == 'object') {

        try {
            m = JSON.stringify(m);
        }
        catch (err) {
            return false;
        }
    }

    if (typeof m == 'string') {

        try {
            m = JSON.parse(m);
        }
        catch (err) {
            return false;
        }
    }

    if (typeof m != 'object') {
        return false;
    }

    return true;
}


function cargar_detalle_ingreso(datos) {
    $.get("../supportnext2021/detalle-ingreso.php", function (html) {

        $("#datos").fadeOut('fast', function () {

            $("#datos").fadeIn('fast').html(html);

            $('#label_otm_recibido').text(datos.otm);
            $('#text_otm_recibido').val(datos.otm);
            $('#text_cliente_recibido').val(datos.nombres);
            $('#text_dni_recibido').val(datos.dni);
            $('#text_telefono_recibido').val(datos.telefono);
            $('#text_fecha_recibido').val(datos.fecha);
            $('#text_direccion_recibido').val(datos.direccion);
            $('#text_correo_recibido').val(datos.correo);
            $('#text_equipo_recibido').val(datos.equipo);
            $('#text_marca_recibido').val(datos.marca);
            $('#text_modelo_recibido').val(datos.modelo);
            $('#text_serie_recibido').val(datos.serie);
            $('#text_descripcion_recibido').val(datos.descripcion);
            $('#text_falla_recibido').val(datos.falla);
            $('#text_servicio_recibido').text(datos.servicio);
            $('#hidden_servicio_recibido').val(datos.servicio);
            $('#text_contacto_recibido').val(datos.contacto);
            $('#icono_detalle_ingreso').addClass(datos.icono)

            $('#nombre_cliente_imprimir').val(datos.nombres);
            $('#doc_cliente_imprimir').val(datos.dni);
            $('#text_usuario_recibido').text(datos.usuario);
            $('#hidden_usuario_recibido').val(datos.usuario);
            $('#text_costo').val(currency(datos.costo));

            cargar_tabla_repuestos(datos.otm);
            validar_salida(datos.otm);
            cargar_tabla_detalle_ingreso(datos.otm);
            validar_solucion(datos.otm);
            cargar_slc_status();

            ver_usuario(function (datos) {

                var u_ingreso = datos.u_ingreso == "true" ? true : false;

                if (u_ingreso == true) {

                    $('#form_ingreso_recibido input, textarea').each(function () {

                        if ($(this).hasClass('editar_ingreso')) {

                            $(this).attr('disabled', false);
                            autocompleteMarca();
                            autocompleteEquipo();
                        }

                    });
                }

            })

        })
    })
}


function cargar_tabla_repuestos(otm) {
    $.post("../supportnext2021/consulta-repuestos.php", { otm }, function (respuesta) {

        if (checkJSON(respuesta)) {

            var datos = JSON.parse(respuesta);

            if (datos.success == true) {

                $('#filas_repuestos').html(datos.tabla);
                cargar_slc_servicios();

                $.post('../supportnext2021/consulta-solucion.php', { otm }, function (respuesta) {
                    //5 = ENTREGADO
                    // console.log(respuesta);

                    if (respuesta == 5) {

                        $('.edit_repuestos').attr('contenteditable', false);
                        $('.cant_partes').attr('disabled', true);
                    }
                })
            }
            else {

                swal({
                    type: 'info', title: 'Respuesta', text: datos.mensaje,
                    showConfirmButton: false, allowOutsideClick: true
                })

            }
        }
        else {
            console.log(respuesta);
        }

    })
}

function validar_salida(otm) {

    $.post('../supportnext2021/consulta-ingresos.php', { otm }, function (respuesta) {

        if (checkJSON(respuesta)) {

            var datos = JSON.parse(respuesta);

            if (datos.success == "login") {
                window.location = "../next/index.php";
            }
            else if (datos.success == true) {
                // $('#btn_guardar_detalle_status').prop('disabled', false);
                $('#btn_guardar_detalle_status').fadeIn(300).show();
                $('#slc_status').prop('disabled', false);
                $('#text_descripcion_status').prop('disabled', false);
                $('#text_confidencial_status').prop('disabled', false);
                $('#btn_guardar_repuesto').fadeIn(0).show();
                $('#btn_agregar_repuesto').fadeIn(0).show();

                // $('.edit_repuestos').attr('contenteditable',true);
                // $('.cant_partes').attr('disabled',false);
                $('#slc_servicio').attr('disabled', false);
                // console.log(datos.status);						
            }
            else if (datos.success == 1) {
                swal({
                    type: 'info', title: 'Error al realizar salida del Equipo !',
                    showConfirmButton: false, allowOutsideClick: true
                })
            }
            else if (datos.success == 2) {
                console.log("No se encontraron registros al realizar salida del Equipo");
            }
            else if (datos.success == 3) {
                if (datos.status == "ENTREGADO") {
                    $('#btn_guardar_detalle_status').fadeOut(300).hide();
                    $('#slc_status').prop('disabled', true);
                    $('#text_descripcion_status').prop('disabled', true);
                    $('#text_confidencial_status').prop('disabled', true);
                    $('#btn_guardar_repuesto').fadeOut(0).hide();
                    $('#btn_agregar_repuesto').fadeOut(0).hide();

                    // $('.edit_repuestos').attr('contenteditable',false);
                    // $('.cant_partes').attr('disabled',true);
                    $('#slc_servicio').attr('disabled', true);
                }
                else {
                    $('#btn_guardar_detalle_status').fadeIn(300).show();
                    $('#slc_status').prop('disabled', false);
                    $('#text_descripcion_status').prop('disabled', false);
                    $('#text_confidencial_status').prop('disabled', false);
                    $('#btn_guardar_repuesto').fadeIn(0).show();
                    $('#btn_agregar_repuesto').fadeIn(0).show();

                    // $('.edit_repuestos').attr('contenteditable',true);
                    // $('.cant_partes').attr('disabled',false);
                    $('#slc_servicio').attr('disabled', false);
                }
            }
            else {
                swal({
                    type: 'error', title: 'Error no identificado al realizar salida del Equipo !',
                    showConfirmButton: false, allowOutsideClick: true
                })
            }
        }
        else {
            console.log(respuesta);
        }
    })
}

function cargar_tabla_detalle_ingreso(otm) {
    $.post('../supportnext2021/consulta-detalle-ingreso.php', { otm }, function (respuesta) {

        if (checkJSON(respuesta)) {

            var datos = JSON.parse(respuesta);
            console.log(datos);
            var estadoEquipo = datos.estadoEquipo == null ||
                datos.estadoEquipo == undefined ? "" : datos.estadoEquipo;

            if (datos.success == true || datos.success == 2) {

                $('#body_detalle_ingreso').html(datos.tabla);
                $("#slc_stado_equipo").val(estadoEquipo);

            }
            else if (datos.success == false) {

                swal({
                    type: 'error', title: 'Respuesta', text: datos.mensaje,
                    showConfirmButton: false, allowOutsideClick: true
                })

            }
            else {
                swal({
                    type: 'error', title: 'Error no identificado al cargar registros !',
                    showConfirmButton: false, lowOutsideClick: true
                })
            }
        }
        else {
            console.log(respuesta);
        }
    })
}

function validar_solucion(otm) {

    $('#slc_stado_equipo').attr('disabled', false);

    $.post('../supportnext2021/consulta-solucion.php', { otm }, function (respuesta) {

        try {

            //0 = ESTA SOLUCIONADO
            //1 = ERROR DE CONSULTA
            //2 = NO HAY STATUS
            //3 = ESTA DIAGNOSTICADO
            //4 = REALIZADO
            //5 = ENTREGADO
            //6 = EN VALIDACION
            if (respuesta == 0) {
                solucionado = true;
                $('#slc_stado_equipo').attr('disabled', true);
            }
            else if (respuesta == 1) {
                swal({
                    type: 'info', title: 'Error de consulta Solución !',
                    showConfirmButton: false, allowOutsideClick: true
                })
            }
            else if (respuesta == 2) {
                diagnosticado = false;
                solucionado = false;

            }
            else if (respuesta == 3) {
                diagnosticado = true;
                solucionado = false;


            }
            else if (respuesta == 4) {
                solucionado = true;
                $('#slc_stado_equipo').attr('disabled', true);

            }
            else if (respuesta == 5) {
                solucionado = true;
                $('#slc_stado_equipo').attr('disabled', true);

            }
            else {
                console.log('Respuesta de status solicitado no encontrado !')
            }
        }
        catch (e) {
            swal({
                title: 'Error', text: respuesta, html: true,
                showConfirmButton: false, allowOutsideClick: true
            })
            console.log(e);
        }
    })
}

function cargar_slc_status() {

    var cadena = "";
    $.get('../supportnext2021/consulta-estatus.php', function (respuesta) {

        try {

            var datos = JSON.parse(respuesta);
            cadena += `<option class="h6" value="" selected>SELECCIONAR...</option>`;

            if (datos[0].success == true) {
                for (i = 0; i < datos.length; i++) {
                    cadena += `<option class="slc_item h6" value="${datos[i]["id_status"]}">${datos[i]["status"]}</option>`;
                }
                $('#slc_status').html(cadena);
            }
            else if (datos[0].success == 2) {
                cadena = `<option class="slc_item h6" value="" selected>No hay datos ...</option>`;
                $('#slc_status').html(cadena);
                console.log('No se encontraron registros al cargar lista de Status !');

            }
            else {
                swal({
                    type: 'error', title: 'Error no identificado al cargar listado de Status !',
                    showConfirmButton: false, allowOutsideClick: true
                })
            }
        }
        catch (e) {
            swal({
                title: "Error", text: respuesta, showConfirmButton: false,
                allowOutsideClick: true, html: true
            })
            console.log(e);
        }
    })
}

const currency = function (number) {
    return new Intl.NumberFormat('es-PE', { style: 'currency', currency: 'PEN', minimumFractionDigits: 2 }).format(number);
}

const decimal = function (number, decimales) {
    return new Intl.NumberFormat('es-PE', { style: 'decimal', minimumFractionDigits: decimales }).format(number);
}

const formatter = new Intl.NumberFormat('es-PE', {
    style: 'decimal',
    minimumFractionDigits: 4,
    maximumFractionDigits: 4
})

function ver_usuario(data) {

    var usuario_validado = $('#usuario_validado').val().trim();

    if (usuario_validado == undefined) {

        data({ success: false });
    }
    else {

        if (usuario_validado == "true") {

            $.post('../supportnext2021/validar-privilegios.php', function (respuesta) {

                if (checkJSON(respuesta)) {

                    var datos = JSON.parse(respuesta);

                    if (datos.success == "login") {

                        window.location = "../next/index.php";

                    }
                    else if (datos.success == true) {

                        datos.datos.success = true;
                        data(datos.datos);

                    }
                }
                else {
                    data({ success: false });
                    console.log(respuesta);
                }
            })
        }
        else {

            const datos = { usuario: "si" }

            $.post('../supportnext2021/usuario-admin.php', datos, function (respuesta) {
                try {

                } catch (e) {
                    swal({
                        title: "Error", text: respuesta, timer: 2000, html: true,
                        showConfirmButton: false, allowOutsideClick: true
                    })
                    console.log(respuesta);
                }
            })
        }
    }
}

function autocompleteMarca() {

    $("#text_marca_recibido").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: '../supportnext2021/consulta-marca.php',
                dataType: 'json',
                data: { q: request.term.trim().toUpperCase() },
                success: function (data) {
                    // console.log(data);
                    if (data[0].success == 2) {
                        $(".ui-menu-item").hide();
                        console.log("No hay Marcas");
                    }
                    else if (data[0].success == 1) {
                        $(".ui-menu-item").hide();
                        console.log("Error al cargar Marcas");
                    }
                    else {
                        response(data);
                    }
                }
            });
        },
        minLength: 1
    })
}


function autocompleteEquipo() {
    $("#text_equipo_recibido").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: '../supportnext2021/consulta-equipo.php',
                dataType: 'json',
                data: { q: request.term.trim().toUpperCase() },
                success: function (data) {
                    // console.log(data);
                    if (data[0].success == 2) {
                        $(".ui-menu-item").hide();
                        console.log("No hay Equipos");
                    }
                    else if (data[0].success == 1) {
                        $(".ui-menu-item").hide();
                        console.log("Error al cargar Equipos");
                    }
                    else {
                        response(data);
                    }
                }
            });
        },
        minLength: 1
    })
    // .keydown(function(e){
    // 	if (e.keyCode === 13){
    // 		tab_next('equipo_text'); 	
    // 	}
    // });				   
}

function cargar_slc_servicios() {
    $.post('../supportnext2021/consulta-slc-servicios.php', function (respuesta) {
        // console.log(respuesta);	
        $(".slc_servicio").html(respuesta);
        $(".slc_servicio").editableSelect({ effects: 'slide' });

    })
}