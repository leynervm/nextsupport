$(document).ready(function() {
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": false,
        "positionClass": "toast-top-center",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "4000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }

    function cargar_cliente_nota(id_nota_retornar, callback) {
        $.post("../calendario/editar_evento.php", {
            id_nota_retornar
        }, function(rpta) {
            if (checkJSON(rpta)) {
                var datos = JSON.parse(rpta);
                callback(datos);
                // console.log(datos);
            } else {
                console.log(rpta);
            }
        })
    }
    const currency = function(number) {
        return new Intl.NumberFormat('es-PE', {
            style: 'currency',
            currency: 'PEN',
            minimumFractionDigits: 2
        }).format(number);
    };
    $("#cuestionario_next").click(function(e) {

        $(this).parents('.subMenu_features').toggle();

        $.get("../cuestionario/cuestionario.php", function(html) {
            
            $("#datos").fadeOut('fast', function() {

                $("#datos").fadeIn('fast').html(html);
                $("#id_nota_referencia").attr("data", "");
                cargarUnidadMedida('.slc_um_cuestionario');
                autocompleteMaterialesAccesorios('.slc_material_cuestionario');
                $(".check_audio").bootstrapToggle("off");
                $("#check_switch_rackeable").bootstrapToggle("off");
                $("#btn_cerrar_cuestionario, #btn_volver_form_calendario").hide();
            })
        })

        e.preventDefault();
    })

    $("#ir_materiales_cuestionario").click(function(e) {
        $(this).parents('.subMenu_features').toggle();
        $.get("../cuestionario/form-materiales-accesorios.php", function(html) {
            $("#datos").fadeOut('fast', function() {
                $("#datos").fadeIn('fast').html(html);
                pagination_tabla_materiales(1);
            })
        })
        e.preventDefault();
    })
    $("#ir_cuestionario_general_next").click(function(e) {
        $(this).parents('.subMenu_features').toggle();
        $.get("../cuestionario/cuestionario-general-form.php", function(html) {
            $("#datos").fadeOut('fast', function() {
                $("#datos").fadeIn('fast').html(html);
                pagination_tabla_cuestionario(1);
            })
        })
        e.preventDefault();
    })
    $(document).on("click", ".btn_detalle_cuestionario", function(e) {
        
        var id_cuestionario = $(this).parents("tr").attr("id");
        var id_usuario = $("#id_usuario_validado").val().trim();

        $.get("../cuestionario/detalle-cuestionario-form.php", function(html) {
            
            $("#datos").fadeOut('fast', function() {
                
                $("#datos").fadeIn('fast').html(html);
                
                $.post("../cuestionario/consulta-detalle-cuestionario.php", { id_cuestionario, id_usuario }, function(respuesta) {

                    if (checkJSON(respuesta)) {

                        var datos = JSON.parse(respuesta);
                        // console.log(datos)

                        if (datos.success == true) {

                            if (checkJSON(datos.datos)) {

                                var dt = datos.datos;
                                $("#lbl_ruc_cu").text(dt.documento_cliente);
                                $("#lbl_razonsocial_cu").text(dt.cliente);
                                $("#lbl_telefono_cu").text(dt.telefono_cliente);
                                $("#lbl_direccion_cu").text(dt.direccion);
                                $("#lbl_referencia_cu").text(dt.referencia);
                                $("#lbl_contacto_cu").text(dt.contacto);
                                $("#lbl_telefoncontacto_cu").text(dt.telefono_contacto);
                                $("#lbl_categoria_cu").text(dt.categoria);
                                $("#lbl_fecha_cu").text(dt.fecha_registro);
                                $("#lbl_id_nota").text(dt.nota_relacionada == null ? "-" : dt.nota_relacionada);
                                $("#id_cuestionario_bd").val(dt.id_tarea);
                                $("#id_cuestionario_cotizar").val(dt.id_tarea);
                                var costo = dt.costo == null ? "0" : dt.costo;
                                var garantia = dt.garantia == null ? `- 01 AÑOS EQUIPOS (POR DEFECTOS DE FABRICACIÓN)
- 02 MESES (ASISTENCIA TÉCNICA)` : dt.garantia;
                                var validez = dt.validez == null ? "* PROFORMA VÁLIDA POR 10 DÍAS" : dt.validez;
                                var modalidad = dt.modalidad == null ? "Contado" : dt.modalidad;
                                $("#text_instalacion_cotizacion").val(dt.instalacion);
                                $("#text_total_cotizacion").val(currency(costo.replace(/[^0-9.]+/g, '')));
                                $("#text_ofertas_cotizacion").val(dt.ofertas);
                                $("#slc_modalidad_cotizacion").val(modalidad);
                                $("#text_garantia_cotizacion").val(garantia);
                                $("#text_validez_cotizacion").val(validez);
                            } 
                            else {
                                console.log(datos.datos);
                            }
                            // console.log(datos.rango);
                            
                            $("#body_detalle_cuestionario").html(datos.tabla);
                        } 
                        else {
                            swal({
                                type: 'error', title: "Mensaje",
                                text: datos.mensaje, showConfirmButton: false,
                                allowOutsideClick: true
                            })
                        }
                    } 
                    else {
                        console.log(respuesta);
                    }
                })
            })
        })
        e.preventDefault();
    })
    $.fn.focusEnd = function() {
        $(this).focus();
        var tmp = $('<span />').appendTo($(this)),
            node = tmp.get(0),
            range = null,
            sel = null;
        if (document.selection) {
            range = document.body.createTextRange();
            range.moveToElementText(node);
            range.select();
        } else if (window.getSelection) {
            range = document.createRange();
            range.selectNode(node);
            sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
        }
        tmp.remove();
        return this;
    }
    $(document).on("keyup", "#body_materiales_cuestionario td:nth-child(2)", function() {
        // var text = $(this).text().trim();
        // $(this).text( text.replace(/[^0-9]+/g,''));
        // $(this).focusEnd();
        $(this).text($(this).text().replace(/[^0-9\.]+/g, ''));
        var text = $(this).text();
        if (text !== "" && isNaN(text)) {
            text = (text.substr(0, 1).replace(/[^0-9\.\-]/, '') + text.substr(1).replace(/[^0-9\.]/, ''));
            var raVal = text.split(".")
            if (raVal.length > 2) text = raVal[0] + "." + raVal.slice(1).join("");
            $(this).text(text);
        }
        $(this).focusEnd();
    })
    $(document).on('blur', '#body_materiales_cuestionario td:nth-child(2)', function() {
        var text = $(this).text().trim();
        $(this).text(text == "" || text == "." || text == "-." ? "0" : text);
    })
    $(document).on("click", "#btn_buscar_cuestionario", function(e) {
        var buscar = $("#buscar_cuestionario_text").val().trim().toUpperCase();
        if (buscar == "") {} else {
            const datos = {
                partida: 1,
                buscar: buscar
            }
            $("#slc_estado_cuestionario").val("");
            filtrar_busquedas_cuestionario(datos);
        }
        e.preventDefault();
    })
    $(document).on("keyup", "#buscar_cuestionario_text", function(e) {
        var buscar = $(this).val().trim().toUpperCase();
        if (buscar == "") {
            pagination_tabla_cuestionario(1);
        } else {
            const datos = {
                partida: 1,
                buscar: buscar
            }
            $("#slc_estado_cuestionario").val("");
            filtrar_busquedas_cuestionario(datos);
        }
    })
    $(document).on("change", "#slc_estado_cuestionario", function() {
        if ($(this).val().trim() == "") {
            pagination_tabla_cuestionario(1);
        } else {
            const datos = {
                partida: 1,
                estado: $(this).val().trim()
            }
            $("#buscar_cuestionario_text").val("");
            filtrar_busquedas_cuestionario(datos);
        }
    })
    $(document).on("click", "#btn_mostrar_tabla_cuestionario", function(e) {
        $(".form_soporte_next :input").val("");
        pagination_tabla_cuestionario(1);
        e.preventDefault();
    })

    $(document).on('click', '.page-link', function() {

        var tablaPagination = $(this).parents("ul").attr("id");
        var pagina = $(this).attr('id');

        if (tablaPagination == "paginationCuestionario") {

            pagination_tabla_cuestionario(pagina);
        } 
        else if (tablaPagination == "paginationAccesoriosCuestionario") {
            pagination_tabla_materiales(pagina);
        }
    })

    function filtrar_busquedas_cuestionario(datos) {
        $.post('../cuestionario/paginacion-cuestionario.php', datos, function(respuesta) {
            if (checkJSON(respuesta)) {
                var dts = JSON.parse(respuesta);
                if (dts.success == true) {
                    
                    $("#paginationCuestionario").html(dts.lista);
                    $("#tabla_body_cuestionario").html(dts.tabla);
                } else {
                    swal({
                        type: 'error', title: "Error", text: dts.mensaje,
                        showConfirmButton: false, allowOutsideClick: true
                    })
                }
            } else {
                console.log(respuesta);
            }
        })
    }

    $(document).on("click", ".btn_editar_cuestionario", function(e) {

        var id_cuestionario = $(this).parents("tr").attr("id");
        // console.log(id_cuestionario);

        $.get("../cuestionario/cuestionario.php", function(html) {
            
            $("#datos").fadeOut('fast', function() {

                $("#datos").fadeIn('fast').html(html);
                $("#id_nota_referencia").attr("data", "");
                cargarUnidadMedida('.slc_um_cuestionario');
                autocompleteMaterialesAccesorios('.slc_material_cuestionario');
                $(".check_audio").bootstrapToggle("off");
                $("#check_switch_rackeable").bootstrapToggle("off");
                $("#btn_cerrar_cuestionario, #btn_volver_form_calendario").hide();

                $.post("../cuestionario/update-cuestionario.php", {id_cuestionario} , function( respuesta ) {

                    if (checkJSON(respuesta)) {

                        var datos = JSON.parse(respuesta);
                        // console.log(datos);

                        if (datos.success == false) {
                            swal({
                                type: 'error', title: "Error", text: datos.mensaje,
                                allowOutsideClick: true
                            })
                        }

                        $("#id_cuestionario").val(datos.id_tarea);
                        $("#dni_ruc_cliente_cu").val(datos.documento_cliente);
                        $('#dni_ruc_cliente_cu').keyup();
                        $("#razon_social_cliente_cu").val(datos.cliente);
                        $("#direccion_cuestionario").val(datos.direccion);
                        $("#referencia_cuestionario").val(datos.referencia);
                        $("#telefono_cliente_cu").val(datos.telefono_cliente);
                        $("#contacto_cuestionario").val(datos.contacto);
                        $('#telefono_contacto_cu').val(datos.telefono_contacto);


                        $("#id_nota_referencia").text(datos.nota_relacionada);
                        $('#id_nota_referencia').attr("data", datos.nota_relacionada);
                        $("#icono_desplegar_switch").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                        $("#icono_desplegar_router").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                        $("#icono_desplegar_gabinete").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                        $('#slc_categoria_cuestionario').val(datos.categoria);
                        $('#slc_categoria_cuestionario').change();
                        $('#btn_cargar_imagen').attr("data", datos.imagen);

                        if (datos.tabla_otros !== "") {
                            $('#body_materiales_cuestionario').html(datos.tabla_otros);
                        }
                        
                        if (datos.almacenamientos !== "") {
                            $('#form_items_alamacenamiento').html(datos.almacenamientos);
                        }

                        if (datos.gravadores !== "") {
                            $('#items_gravador').html(datos.gravadores);
                        }

                        if (datos.switches !== "") {
                            $('#items_switch').html(datos.switches);
                        }

                        if (datos.camaras !== "") {
                            $('#form_tipo_camara').html(datos.camaras);
                            $('.check_audio').bootstrapToggle({
                                height: 'min-height: calc(1.5em + 0.5rem + 2px)'
                            });
                        }

                        
                        if (datos.arrayDetalle.length > 0) {
                            // console.log(datos.arrayDetalle);
                            var array = datos.arrayDetalle;

                            for (var i = 0; i < array.length; i++) {

                                var codigo_equipo = array[i]["codigo_equipo"];
                               
                                if (codigo_equipo.trim() == "SWRED") {
                                    var state_rack = array[i]["rackeable"] == "SI" ? "on" : "off";
                                    $('#slc_switch_otros').val(array[i]["descripcion"]);
                                    $('#slc_switch_otros').attr("data", array[i]["id_detalle"]);
                                    $('#slc_switch_puertos').val(array[i]["puertos"]);
                                    // $('#slc_switch_rackeable').val();
                                    $('#check_switch_rackeable').bootstrapToggle(state_rack);
                                    $('#cantidad_switch_otros').val(array[i]["cantidad"]);
                                    $("#switch_desplegable").slideDown("slow");
                                    // $("#icono_desplegar_switch").addClass("fa fa-times text-danger desplegable_activo");
                                    $("#icono_desplegar_switch").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                }
                                if (codigo_equipo.trim() == "ROUTE") {
                                    $('#slc_router_otros').val(array[i]["descripcion"]);
                                    $('#slc_router_otros').attr("data", array[i]["id_detalle"]);
                                    $('#cantidad_router_otros').val(array[i]["cantidad"]);
                                    $("#router_desplegable").slideDown("slow");
                                    // $("#icono_desplegar_router").addClass("fa fa-times text-danger desplegable_activo");
                                    $("#icono_desplegar_router").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                }
                                if (codigo_equipo.trim() == "GABIN") {
                                    $('#slc_gabinete_otros').val(array[i]["descripcion"]);
                                    $('#slc_gabinete_otros').attr("data", array[i]["id_detalle"]);
                                    $('#slc_tamanio_gabinete').val(array[i]["tamanio"]);
                                    $('#cantidad_gabinete_otros').val(array[i]["cantidad"]);
                                    $(" #gabinete_desplegable").slideDown("slow");
                                    // $("#icono_desplegar_gabinete").addClass("fa fa-times text-danger desplegable_activo");
                                    $("#icono_desplegar_gabinete").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                }
                                if (codigo_equipo.trim() == "COMPU") {
                                    $('#observaciones_computo').val(array[i]["descripcion"]);
                                    $('#observaciones_computo').attr("data", array[i]["id_detalle"]);
                                }
                                if (codigo_equipo.trim() == "MOBRA") {
                                    $('#mano_obra_text').val(array[i]["descripcion"]);
                                    $('#mano_obra_text').attr("data", array[i]["id_detalle"]);
                                }
                            }
                        }

                        if (datos.imagen.trim() !== "") {
                            var urlIMG = "../plano_camaras/" + datos.imagen + ".jpg";
                            // console.log(urlIMG);
                            $('#texto_validacion_imagen').text('');
                            $('#div_imagen_plano > img').remove();
                            $('#div_imagen_plano').html('<img src="' + urlIMG + '" class="img-fluid img_rounded" id="imagen_plano"/>').fadeIn(300);
                        }

                    }
                    else {
                        console.log(respuesta);
                    }
                })

            })
        })

    })


    $(document).on("click", "#btn_asistir_nota", function(e) {

        var id_nota = $("#id_nota_ver").val().trim();
        // console.log(id_nota);

        $.get("../cuestionario/cuestionario.php", function(html) {
            
            $(".contenido_nota").fadeOut('fast', function() {

                $("#datos").fadeIn('fast').html(html).fadeIn("slow");;
                $("#id_nota_referencia").attr("data", "");
                cargarUnidadMedida('.slc_um_cuestionario');
                autocompleteMaterialesAccesorios('.slc_material_cuestionario');
                $(".check_audio").bootstrapToggle("off");
                $("#check_switch_rackeable").bootstrapToggle("off");
                $("#btn_cerrar_cuestionario, #btn_volver_form_calendario").hide();

                cargar_cliente_nota(id_nota, function(dts) {
                   
                    if (dts.success == true) {
                        // console.log(dts);
                        verificarDatosExistentes(dts.id_nota, function(dt) {
                            // console.log(dt);
                            if (dt.success == true) {
                                $("#id_cuestionario").val(dt.id_tarea);
                                $("#id_nota_referencia").text(dt.nota_relacionada);
                                $('#id_nota_referencia').attr("data", dt.nota_relacionada);
                                $("#icono_desplegar_switch").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                                $("#icono_desplegar_router").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                                $("#icono_desplegar_gabinete").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                                $('#slc_categoria_cuestionario').val(dt.categoria);
                                $('#slc_categoria_cuestionario').change();
                                $('#dni_ruc_cliente_cu').val(dt.documento_cliente.trim());
                                $('#dni_ruc_cliente_cu').keyup();
                                $('#razon_social_cliente_cu').val(dt.cliente);
                                $('#telefono_cliente_cu').val(dt.telefono_cliente);
                                $('#direccion_cuestionario').val(dt.direccion);
                                $('#referencia_cuestionario').val(dt.referencia);
                                $('#contacto_cuestionario').val(dt.contacto);
                                $('#telefono_contacto_cu').val(dt.telefono_contacto);
                                $('#btn_cargar_imagen').attr("data", dt.imagen);
                                
                                // console.log(dt);

                                if (dt.tabla_otros !== "") {
                                    $('#body_materiales_cuestionario').html(dt.tabla_otros);
                                }

                                if (dt.almacenamientos !== "") {
                                    $('#form_items_alamacenamiento').html(dt.almacenamientos);
                                }

                                if (dt.gravadores !== "") {
                                    $('#items_gravador').html(dt.gravadores);
                                }
        
                                if (dt.switches !== "") {
                                    $('#items_switch').html(dt.switches);
                                }

                                if (dt.camaras !== "") {
                                    $('#form_tipo_camara').html(dt.camaras);
                                    $('.check_audio').bootstrapToggle({
                                        height: 'min-height: calc(1.5em + 0.5rem + 2px)'
                                    });
                                }

                                if (dt.arrayDetalle.length > 0) {
                                    // console.log(dt.arrayDetalle);
                                    var array = dt.arrayDetalle;
                                    for (var i = 0; i < array.length; i++) {
                                        var codigo_equipo = array[i]["codigo_equipo"];
                                        if (codigo_equipo.trim() == "GRABA") {
                                            $('#slc_grabador').val(array[i]["descripcion"]);
                                            $('#slc_canales_gravador').val(array[i]["canales"]);
                                            $('#slc_grabador').attr("data", array[i]["id_detalle"]);
                                            $('#slc_resolucion_grabador').val(array[i]["resolucion"]);
                                            $('#cantidad_gravador').val(array[i]["cantidad"]);
                                        }
                                        if (codigo_equipo.trim() == "SWCAM") {
                                            $('#slc_switch_camara').val(array[i]["descripcion"]);
                                            $('#slc_switch_camara').attr("data", array[i]["id_detalle"]);
                                            $('#slc_puertos_switch_camara').val(array[i]["puertos"]);
                                            $('#cantidad_switch_camara').val(array[i]["cantidad"]);
                                        }
                                        if (codigo_equipo.trim() == "SWRED") {
                                            var state_rack = array[i]["rackeable"] == "SI" ? "on" : "off";
                                            $('#slc_switch_otros').val(array[i]["descripcion"]);
                                            $('#slc_switch_otros').attr("data", array[i]["id_detalle"]);
                                            $('#slc_switch_puertos').val(array[i]["puertos"]);
                                            // $('#slc_switch_rackeable').val();
                                            $('#check_switch_rackeable').bootstrapToggle(state_rack);
                                            $('#cantidad_switch_otros').val(array[i]["cantidad"]);
                                            $("#switch_desplegable").slideDown("slow");
                                            // $("#icono_desplegar_switch").addClass("fa fa-times text-danger desplegable_activo");
                                            $("#icono_desplegar_switch").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                        }
                                        if (codigo_equipo.trim() == "ROUTE") {
                                            $('#slc_router_otros').val(array[i]["descripcion"]);
                                            $('#slc_router_otros').attr("data", array[i]["id_detalle"]);
                                            $('#cantidad_router_otros').val(array[i]["cantidad"]);
                                            $("#router_desplegable").slideDown("slow");
                                            // $("#icono_desplegar_router").addClass("fa fa-times text-danger desplegable_activo");
                                            $("#icono_desplegar_router").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                        }
                                        if (codigo_equipo.trim() == "GABIN") {
                                            $('#slc_gabinete_otros').val(array[i]["descripcion"]);
                                            $('#slc_gabinete_otros').attr("data", array[i]["id_detalle"]);
                                            $('#slc_tamanio_gabinete').val(array[i]["tamanio"]);
                                            $('#cantidad_gabinete_otros').val(array[i]["cantidad"]);
                                            $(" #gabinete_desplegable").slideDown("slow");
                                            // $("#icono_desplegar_gabinete").addClass("fa fa-times text-danger desplegable_activo");
                                            $("#icono_desplegar_gabinete").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                                        }
                                        if (codigo_equipo.trim() == "COMPU") {
                                            $('#observaciones_computo').val(array[i]["descripcion"]);
                                            $('#observaciones_computo').attr("data", array[i]["id_detalle"]);
                                        }
                                        if (codigo_equipo.trim() == "MOBRA") {
                                            $('#mano_obra_text').val(array[i]["descripcion"]);
                                            $('#mano_obra_text').attr("data", array[i]["id_detalle"]);
                                        }
                                    }
                                }

                                if (dt.imagen.trim() !== "") {
                                    var urlIMG = "../plano_camaras/" + dt.imagen + ".jpg";
                                    // console.log(urlIMG);
                                    $('#texto_validacion_imagen').text('');
                                    $('#div_imagen_plano > img').remove();
                                    $('#div_imagen_plano').html('<img src="' + urlIMG + '" class="img-fluid img_rounded" id="imagen_plano"/>').fadeIn(300);
                                }

                            } 
                            else if (dt.success == 2) {
                                $("#id_cuestionario").val("");
                                $("#dni_ruc_cliente_cu").val(dts.dni_ruc);
                                $("#dni_ruc_cliente_cu").keyup();
                                $("#razon_social_cliente_cu").val(dts.cliente);
                                $("#telefono_cliente_cu").val(dts.telefono);
                                $("#direccion_cuestionario").val(dts.direccion);
                                $("#referencia_cuestionario").val(dts.referencia);
                                $("#contacto_cuestionario").val(dts.contacto);
                                $("#telefono_contacto_cu").val(dts.telefono_contacto);
                                $("#id_nota_referencia").text(dts.id_nota);
                                $("#id_nota_referencia").attr("data", dts.id_nota);
                                $("#check_switch_rackeable").bootstrapToggle("off");
                                $(".check_audio").bootstrapToggle("off");
                            } 
                            else if (dt.success == false) {
                                swal({
                                    type: 'error', title: "Error", text: dts.mensaje,
                                    showConfirmButton: false, allowOutsideClick: true
                                })
                            }
                        })
                    }
                })

            })
        })

        // $.get("../cuestionario/cuestionario.php", function(respuesta) {
            
        //     $(".contenido_nota").fadeOut("fast", function() {

        //         $("#main_cuestionario").html(respuesta).fadeIn("slow");
        //         $(".check_audio").bootstrapToggle("off");
        //         $("#check_switch_rackeable").bootstrapToggle("off");
        //         cargarUnidadMedida('.slc_um_cuestionario');
        //         autocompleteMaterialesAccesorios('.slc_material_cuestionario');
        //         cargar_cliente_nota(id_nota, function(dts) {
                   
        //             if (dts.success == true) {
        //                 // console.log(dts);
        //                 verificarDatosExistentes(dts.id_nota, function(dt) {
        //                     console.log(dt);
        //                     if (dt.success == true) {
        //                         $("#id_cuestionario").val(dt.id_tarea);
        //                         $("#id_nota_referencia").text(dt.nota_relacionada);
        //                         $('#id_nota_referencia').attr("data", dt.nota_relacionada);
        //                         $("#icono_desplegar_switch").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        //                         $("#icono_desplegar_router").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        //                         $("#icono_desplegar_gabinete").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        //                         $('#slc_categoria_cuestionario').val(dt.categoria);
        //                         $('#slc_categoria_cuestionario').change();
        //                         $('#dni_ruc_cliente_cu').val(dt.documento_cliente.trim());
        //                         $('#dni_ruc_cliente_cu').keyup();
        //                         $('#razon_social_cliente_cu').val(dt.cliente);
        //                         $('#telefono_cliente_cu').val(dt.telefono_cliente);
        //                         $('#direccion_cuestionario').val(dt.direccion);
        //                         $('#referencia_cuestionario').val(dt.referencia);
        //                         $('#contacto_cuestionario').val(dt.contacto);
        //                         $('#telefono_contacto_cu').val(dt.telefono_contacto);
        //                         $('#btn_cargar_imagen').attr("data", dt.imagen);
                                
        //                         // console.log(dt);

        //                         if (dt.tabla_otros !== "") {
        //                             $('#body_materiales_cuestionario').html(dt.tabla_otros);
        //                         }

        //                         if (dt.almacenamientos !== "") {
        //                             $('#form_items_alamacenamiento').html(dt.almacenamientos);
        //                         }

        //                         if (dt.gravadores !== "") {
        //                             $('#items_gravador').html(dt.gravadores);
        //                         }
        
        //                         if (dt.switches !== "") {
        //                             $('#items_switch').html(dt.switches);
        //                         }

        //                         if (dt.camaras !== "") {
        //                             $('#form_tipo_camara').html(dt.camaras);
        //                             $('.check_audio').bootstrapToggle({
        //                                 height: 'min-height: calc(1.5em + 0.5rem + 2px)'
        //                             });
        //                         }

        //                         if (dt.arrayDetalle.length > 0) {
        //                             // console.log(dt.arrayDetalle);
        //                             var array = dt.arrayDetalle;
        //                             for (var i = 0; i < array.length; i++) {
        //                                 var codigo_equipo = array[i]["codigo_equipo"];
        //                                 if (codigo_equipo.trim() == "GRABA") {
        //                                     $('#slc_grabador').val(array[i]["descripcion"]);
        //                                     $('#slc_canales_gravador').val(array[i]["canales"]);
        //                                     $('#slc_grabador').attr("data", array[i]["id_detalle"]);
        //                                     $('#slc_resolucion_grabador').val(array[i]["resolucion"]);
        //                                     $('#cantidad_gravador').val(array[i]["cantidad"]);
        //                                 }
        //                                 if (codigo_equipo.trim() == "SWCAM") {
        //                                     $('#slc_switch_camara').val(array[i]["descripcion"]);
        //                                     $('#slc_switch_camara').attr("data", array[i]["id_detalle"]);
        //                                     $('#slc_puertos_switch_camara').val(array[i]["puertos"]);
        //                                     $('#cantidad_switch_camara').val(array[i]["cantidad"]);
        //                                 }
        //                                 if (codigo_equipo.trim() == "SWRED") {
        //                                     var state_rack = array[i]["rackeable"] == "SI" ? "on" : "off";
        //                                     $('#slc_switch_otros').val(array[i]["descripcion"]);
        //                                     $('#slc_switch_otros').attr("data", array[i]["id_detalle"]);
        //                                     $('#slc_switch_puertos').val(array[i]["puertos"]);
        //                                     // $('#slc_switch_rackeable').val();
        //                                     $('#check_switch_rackeable').bootstrapToggle(state_rack);
        //                                     $('#cantidad_switch_otros').val(array[i]["cantidad"]);
        //                                     $("#switch_desplegable").slideDown("slow");
        //                                     // $("#icono_desplegar_switch").addClass("fa fa-times text-danger desplegable_activo");
        //                                     $("#icono_desplegar_switch").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        //                                 }
        //                                 if (codigo_equipo.trim() == "ROUTE") {
        //                                     $('#slc_router_otros').val(array[i]["descripcion"]);
        //                                     $('#slc_router_otros').attr("data", array[i]["id_detalle"]);
        //                                     $('#cantidad_router_otros').val(array[i]["cantidad"]);
        //                                     $("#router_desplegable").slideDown("slow");
        //                                     // $("#icono_desplegar_router").addClass("fa fa-times text-danger desplegable_activo");
        //                                     $("#icono_desplegar_router").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        //                                 }
        //                                 if (codigo_equipo.trim() == "GABIN") {
        //                                     $('#slc_gabinete_otros').val(array[i]["descripcion"]);
        //                                     $('#slc_gabinete_otros').attr("data", array[i]["id_detalle"]);
        //                                     $('#slc_tamanio_gabinete').val(array[i]["tamanio"]);
        //                                     $('#cantidad_gabinete_otros').val(array[i]["cantidad"]);
        //                                     $(" #gabinete_desplegable").slideDown("slow");
        //                                     // $("#icono_desplegar_gabinete").addClass("fa fa-times text-danger desplegable_activo");
        //                                     $("#icono_desplegar_gabinete").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        //                                 }
        //                                 if (codigo_equipo.trim() == "COMPU") {
        //                                     $('#observaciones_computo').val(array[i]["descripcion"]);
        //                                     $('#observaciones_computo').attr("data", array[i]["id_detalle"]);
        //                                 }
        //                                 if (codigo_equipo.trim() == "MOBRA") {
        //                                     $('#mano_obra_text').val(array[i]["descripcion"]);
        //                                     $('#mano_obra_text').attr("data", array[i]["id_detalle"]);
        //                                 }
        //                             }
        //                         }

        //                         if (dt.imagen.trim() !== "") {
        //                             var urlIMG = "../plano_camaras/" + dt.imagen + ".jpg";
        //                             // console.log(urlIMG);
        //                             $('#texto_validacion_imagen').text('');
        //                             $('#div_imagen_plano > img').remove();
        //                             $('#div_imagen_plano').html('<img src="' + urlIMG + '" class="img-fluid img_rounded" id="imagen_plano"/>').fadeIn(300);
        //                         }

        //                     } 
        //                     else if (dt.success == 2) {
        //                         $("#id_cuestionario").val("");
        //                         $("#dni_ruc_cliente_cu").val(dts.dni_ruc);
        //                         $("#dni_ruc_cliente_cu").keyup();
        //                         $("#razon_social_cliente_cu").val(dts.cliente);
        //                         $("#telefono_cliente_cu").val(dts.telefono);
        //                         $("#direccion_cuestionario").val(dts.direccion);
        //                         $("#referencia_cuestionario").val(dts.referencia);
        //                         $("#contacto_cuestionario").val(dts.contacto);
        //                         $("#telefono_contacto_cu").val(dts.telefono_contacto);
        //                         $("#id_nota_referencia").text(dts.id_nota);
        //                         $("#id_nota_referencia").attr("data", dts.id_nota);
        //                         $("#check_switch_rackeable").bootstrapToggle("off");
        //                         $(".check_audio").bootstrapToggle("off");
        //                     } 
        //                     else if (dt.success == false) {
        //                         swal({
        //                             type: 'error', title: "Error", text: dts.mensaje,
        //                             showConfirmButton: false, allowOutsideClick: true
        //                         })
        //                     }
        //                 })
        //             }
        //         })
        //     });
        // })

        e.preventDefault();

    })


    $(document).on("click", "#btn_volver_form_calendario, #btn_cerrar_cuestionario", function(e) {
        $("#main_cuestionario").fadeOut("fast", function() {
            $(this).html("");
            $(".contenido_nota").fadeIn("slow");
        })
        e.preventDefault();
    })

    $(document).on("change", "#slc_categoria_cuestionario", function() {

        var value = $(this).val().trim().toUpperCase();
        var itemSelected = this.selectedIndex;
        $('#div_imagen_plano > img').remove();
        $('#btn_cargar_imagen').attr('data', '');
        $('#btn_cargar_imagen').val(null);
        $('#texto_validacion_imagen').text('No seleccionó ningún archivo');
        $('#div_imagen_plano').html('<img src="" class="img-fluid img_rounded" id="imagen_plano"/>').fadeIn(300);
        
        if (itemSelected > 0) {
            // $('#form_otros_cuestionario select').val('');
            // $('#form_otros_cuestionario input').val('1');
            if (itemSelected == 1) {
                $('#form_otros_cuestionario select, #observaciones_computo').val('');
                $('#form_otros_cuestionario input').val('1');
                $("#form_observaciones_computo, #form_otros_cuestionario, #switch_desplegable, #router_desplegable, #gabinete_desplegable").slideUp("slow");
                $("#form_gravador_cuestionario, #form_switch_cuestionario, #form_almacenamiento_cuestionario, #form_general_camara, #form_mano_obra").slideDown("slow");
                $("#form_plano_cuestionario").fadeIn(300);
                $("#form_tabla_materiales").slideDown("solw");
            } else if (itemSelected == 2) {

                $("#form_observaciones_computo").slideUp("solw");

                if ($('#slc_switch_otros').val().trim() == "") {
                    $("#check_switch_rackeable").bootstrapToggle("off");
                    $("#switch_desplegable").slideUp("slow");
                    $("#icono_desplegar_switch").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                }
                if ($('#slc_router_otros').val().trim() == "") {
                    $("#router_desplegable").slideUp("slow");
                    $("#icono_desplegar_router").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                }
                if ($('#slc_gabinete_otros').val().trim() == "") {
                    $("#gabinete_desplegable").slideUp("slow");
                    $("#icono_desplegar_gabinete").removeClass("fa-times text-danger").addClass("fa-angle-double-down");
                }
                $("#form_tabla_materiales").slideDown("solw");
                $("#observaciones_computo").val("");
                // $("#switch_desplegable, #router_desplegable, #gabinete_desplegable").slideUp("slow");
                $("#form_gravador_cuestionario,#form_switch_cuestionario, #form_almacenamiento_cuestionario, #form_general_camara, #form_otros_cuestionario, #form_mano_obra").slideDown("slow");
                $("#form_plano_cuestionario").fadeIn(300);
            }
             else if (itemSelected == 3) {
                $('#form_gravador_cuestionario select,  #form_almacenamiento_cuestionario select, #form_general_camara select, #observaciones_computo, #form_mano_obra').val('');
                $('#form_gravador_cuestionario input, #form_almacenamiento_cuestionario input, #form_general_camara input').val('1');
                $("#form_gravador_cuestionario,#form_switch_cuestionario, #form_observaciones_computo, #form_almacenamiento_cuestionario, #form_general_camara, #form_mano_obra").slideUp("slow");
                $("#form_otros_cuestionario, #switch_desplegable, #router_desplegable, #gabinete_desplegable").slideDown("slow");
                $("#form_tabla_materiales").slideDown("solw");
                // $("#icono_desplegar_switch, #icono_desplegar_router, #icono_desplegar_gabinete").addClass("desplegable_activo");
                $("#icono_desplegar_switch, #icono_desplegar_router, #icono_desplegar_gabinete").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                $("#form_plano_cuestionario").fadeOut(300);
            } 
            else if (itemSelected == 6) {
                $("#check_switch_rackeable").bootstrapToggle("off");
                $("#form_observaciones_computo").slideDown("solw");
                $('#form_otros_cuestionario select, #form_gravador_cuestionario select, #form_almacenamiento_cuestionario select, #form_general_camara select, #form_mano_obra').val('');
                $('#form_otros_cuestionario input, #form_gravador_cuestionario input, #form_almacenamiento_cuestionario input, #form_general_camara input').val('1');
                $("#form_gravador_cuestionario, #form_almacenamiento_cuestionario, #form_general_camara, #form_mano_obra").slideUp("slow");
                $("#form_otros_cuestionario, #form_switch_cuestionario, #switch_desplegable, #router_desplegable, #gabinete_desplegable").slideUp("slow");
                $("#icono_desplegar_switch, #icono_desplegar_router, #icono_desplegar_gabinete").removeClass("fa-angle-double-down").addClass("fa-times text-danger");
                $("#form_plano_cuestionario").fadeOut(300);
                $("#form_tabla_materiales").slideUp("solw");
            } 
            else {
                $('#form_otros_cuestionario select, #form_gravador_cuestionario select, #form_almacenamiento_cuestionario select, #form_general_camara select, #observaciones_computo, #form_mano_obra').val('');
                $('#form_otros_cuestionario input, #form_gravador_cuestionario input, #form_almacenamiento_cuestionario input, #form_general_camara input').val('1');
                $("#form_tabla_materiales").slideDown("solw");
                $("#form_gravador_cuestionario,#form_switch_cuestionario, #form_observaciones_computo, #form_almacenamiento_cuestionario, #form_general_camara, #form_otros_cuestionario, #form_mano_obra").slideUp("slow");
                $("#form_plano_cuestionario").fadeOut(300);
            }
        } 
        else {
            $('#form_especificaciones_equipos select, #observaciones_computo').val('');
            $('#form_especificaciones_equipos input').val('1');
            $("#form_gravador_cuestionario, #form_switch_cuestionario, #form_observaciones_computo, #form_tabla_materiales, #form_almacenamiento_cuestionario, #form_general_camara, #form_otros_cuestionario").slideUp("slow");
            $("#form_plano_cuestionario").fadeOut(300);
        }
    });
    
    $(document).on('keyup', '#dni_ruc_cliente_cu', function() {
        if ($(this).val().trim().length < 11) {
            $('#contacto_cuestionario').val("");
            $('#telefono_contacto_cu').val("");
            $(".form_group_contact").slideUp("fast");
        } 
        else {
            $(".form_group_contact").slideDown("fast");
        }
    })

    $(document).on("click", "#icono_desplegar_switch", function() {
        $('#switch_desplegable select').val('');
        $('#switch_desplegable input').val('1');
        $('#check_switch_rackeable').bootstrapToggle('off');
        var id_item = $('#slc_switch_otros').attr("data") == undefined ? "" : $('#slc_switch_otros').attr("data");
        // console.log(id_item);
        // eliminar_item_detalle( id_item.trim() );
        $("#switch_desplegable").slideToggle("slow");
        // $(this).toggleClass("desplegable_activo");
        if ($(this).hasClass("fa-angle-double-down")) {
            $(this).removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        } else {
            $(this).removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        }
        if (id_item.trim() !== "") {
            eliminar_item_detalle(id_item);
            $('#slc_switch_otros').attr("data", "");
        }
    });
    $(document).on("click", "#icono_desplegar_router", function() {
        $('#router_desplegable select').val('');
        $('#router_desplegable input').val('1');
        var id_item = $('#slc_router_otros').attr("data") == undefined ? "" : $('#slc_router_otros').attr("data");
        // console.log(id_item);
        $("#router_desplegable").slideToggle("slow");
        // $(this).toggleClass("desplegable_activo");
        if ($(this).hasClass("fa-angle-double-down")) {
            $(this).removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        } else {
            $(this).removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        }
        if (id_item.trim() !== "") {
            eliminar_item_detalle(id_item);
            $('#slc_router_otros').attr("data", "");
        }
    });

    $(document).on("click", "#icono_desplegar_gabinete", function() {
        $('#gabinete_desplegable select').val('');
        $('#gabinete_desplegable input').val('1');
        var id_item = $('#slc_gabinete_otros').attr("data") == undefined ? "" : $('#slc_gabinete_otros').attr("data");
        // console.log(id_item);
        $("#gabinete_desplegable").slideToggle("slow");
        // $(this).toggleClass("desplegable_activo");
        if ($(this).hasClass("fa-angle-double-down")) {
            $(this).removeClass("fa-angle-double-down").addClass("fa-times text-danger");
        } else {
            $(this).removeClass("fa-times text-danger").addClass("fa-angle-double-down");
        }
        if (id_item.trim() !== "") {
            eliminar_item_detalle(id_item);
            $('#slc_gabinete_otros').attr("data", "");
        }
    });

    $(document).on('click', '#btn_recorrer_gravador', function(e) {

        var datos_detalle = ["equipo", "descripcion", "canales", "resolucion", "lente", "audio", "almacenamiento", "tamanio", "puertos", "rackeable", "cantidad", "unidad_medida", "codigo_equipo", "id_item", "marca", "precio"];
        var arrayDetalle = [];

        $("#items_gravador .item_gravador").each(function() {
                
           var inputSW = $(this).find(':input');
           var itemGravador = {};
           
           var id_item = $(this).attr("id") == undefined ? "" : $(this).attr("id");
        //    console.log(id_item);
           var gravador = $(inputSW).eq(0).val().trim().toUpperCase();
           var canales = $(inputSW).eq(1).val().trim();
           var resolucion = $(inputSW).eq(2).val().trim();
           var cantidad = $(inputSW).eq(3).val().trim();
        
            itemGravador[datos_detalle[0]] = "GRABADOR"; // EQUIPO
            itemGravador[datos_detalle[1]] = gravador; // DESCRIPCION
            itemGravador[datos_detalle[2]] = canales; // CANALES
            itemGravador[datos_detalle[3]] = resolucion; // RESOLUCION
            itemGravador[datos_detalle[4]] = ""; // LENTE
            itemGravador[datos_detalle[5]] = ""; // AUDIO
            itemGravador[datos_detalle[6]] = ""; // ALMACENAMIENTO
            itemGravador[datos_detalle[7]] = ""; // TAMANIO
            itemGravador[datos_detalle[8]] = ""; // PUERTO
            itemGravador[datos_detalle[9]] = ""; // RACKEABLE
            itemGravador[datos_detalle[10]] = cantidad; // CANTIDAD
            itemGravador[datos_detalle[11]] = "NIU"; // UN. MEDIDA
            itemGravador[datos_detalle[12]] = "GRABA"; // COD. EQUIPO
            itemGravador[datos_detalle[13]] = id_item; // ID. EQUIPO
            itemGravador[datos_detalle[14]] = "Dahua"; // MARCA
            itemGravador[datos_detalle[15]] = 0; // PRECIO

            if ( gravador!== "" && canales!== "" &&  resolucion!== "" && cantidad >= 1 ) {
                arrayDetalle.push(itemGravador);
            }
            else if ( gravador!== "" || canales!== "" ||  resolucion!== "" ) {

                if (gravador == "") {
 
                    toastr.info("Por favor seleccione el tipo de grabador", "SELECCIONAR GRAVADOR !");
                    $(inputSW).eq(0).focus();
         
                }
                else if (canales == "") {
        
                    toastr.info("Por favor seleccionar la cantidad de canales del gravador", "SELECCIONAR CANALES !");
                    $(inputSW).eq(1).focus();
         
                }
                else {

                    toastr.info("Por favor seleccionar la resolución del gravador", "SELECCIONAR RESOLUCIÓN !");
                    $(inputSW).eq(2).focus();
                }
            }
                
        });


        $("#items_switch .item_switch").each(function() {
                
            var inputSW = $(this).find(':input');
            var itemSwitch = {};
            
            var id_item = $(this).attr("id") == undefined ? "" : $(this).attr("id");
            // console.log(id_item);
            var switch_camara = $(inputSW).eq(0).val().trim().toUpperCase();
            var puertos = $(inputSW).eq(1).val().trim().toUpperCase();
            var cantidad = $(inputSW).eq(2).val().trim();
         
            itemSwitch[datos_detalle[0]] = "SWITCH CÁMARA"; // EQUIPO
            itemSwitch[datos_detalle[1]] = switch_camara; // DESCRIPCION
            itemSwitch[datos_detalle[2]] = ""; // CANALES
            itemSwitch[datos_detalle[3]] = ""; // RESOLUCION
            itemSwitch[datos_detalle[4]] = ""; // LENTE
            itemSwitch[datos_detalle[5]] = ""; // AUDIO
            itemSwitch[datos_detalle[6]] = ""; // ALMACENAMIENTO
            itemSwitch[datos_detalle[7]] = ""; // TAMANIO
            itemSwitch[datos_detalle[8]] = puertos; // PUERTO
            itemSwitch[datos_detalle[9]] = ""; // RACKEABLE
            itemSwitch[datos_detalle[10]] = cantidad; // CANTIDAD
            itemSwitch[datos_detalle[11]] = "NIU"; // UN. MEDIDA
            itemSwitch[datos_detalle[12]] = "SWCAM"; // COD. EQUIPO
            itemSwitch[datos_detalle[13]] = id_item; // ID. EQUIPO
            itemSwitch[datos_detalle[14]] = "Dahua"; // MARCA
            itemSwitch[datos_detalle[15]] = 0; // PRECIO

            if ( switch_camara!== "" && puertos!== "" &&  cantidad >= 1 ) {
                arrayDetalle.push(itemSwitch);
            }
            else if ( switch_camara!== "" || puertos!== "" ) {

                if (switch_camara == "") {
 
                    toastr.info("Por favor seleccione el tipo de switch", "SELECCIONAR SWITCH !");
                    $(inputSW).eq(0).focus();
                }
                else {
        
                    toastr.info("Por favor seleccionar la cantidad de puertos del switch", "SELECCIONAR PUERTOS SWITCH !");
                    $(inputSW).eq(1).focus();
                }
            }
        });

        console.log(arrayDetalle);

    })

    $(document).on('click', '#btn_add_gravador', function(e) {

        var cadena = `
        <div style="display:none;" class="col-sm-12 px-1 item_gravador">
            <div class="row py-1">
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">GRABADOR&nbsp;&nbsp;&nbsp;</div>
                    </div>					  
                    <select class="form-control">
                        <option class="h6" value="" selected>SELECCIONAR</option>
                        <option class="h6" value="XVR">XVR</option>
                        <option class="h6" value="NVR">NVR</option>
                    </select>
                </div>
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; CH </div>
                    </div>					  
                    <select class="form-control">
                        <option class="h6" data="" value="" selected>SELECCIONAR</option>
                        <option class="h6" data="4" value="4 CH">4 CH</option>
                        <option class="h6" data="8" value="8 CH">8 CH</option>
                        <option class="h6" data="16" value="16 CH">16 CH</option>
                        <option class="h6" data="32" value="32 CH">32 CH</option>
                        <option class="h6" data="64" value="64 CH">64 CH</option>
                        <option class="h6" data="128" value="128 CH">128 CH</option>
                    </select>
                </div>
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">RESOLUCION</div>
                    </div>					  
                    <select class="form-control">
                        <option class="h6" value="" selected>SELECCIONAR</option>
                        <option class="h6" value="HD">HD</option>
                        <option class="h6" value="FULL HD">FULL HD</option>
                        <option class="h6" value="2K">2K</option>
                        <option class="h6" value="4K">4K</option>
                        <option class="h6" value="8K">8K</option>
                    </select>
                </div>
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">CANTIDAD &nbsp; &nbsp;&nbsp;</div>
                    </div>
                    <input type="number" class="form-control" value="1" min="1" required="">
                </div>
                <div class="col-sm-12 mb-1">
                    <div class="col-sm-12 text-right px-0">
                        <a class="button btn_eliminar_next btn_eliminar_gravador" href="#"><span class="fa fa-close"></span></a>
                    </div>
                </div>
            </div>
        </div>`;

        var dts = $("#items_gravador .item_gravador").last();
        var inputSW = $(dts).find(':input');

        var gravador = $(inputSW).eq(0).val().trim().toUpperCase();
        var canales = $(inputSW).eq(1).val().trim().toUpperCase();
        // var cant_canales = $(inputSW).eq(1).find('option:selected').attr("data");
        var resolucion = $(inputSW).eq(2).val().trim().toUpperCase();
        var cantidad = $(inputSW).eq(3).val().trim().toUpperCase();
           
        if (gravador == "") {
 
            toastr.info("Por favor seleccione el tipo de grabador", "SELECCIONAR GRAVADOR !");
            $(inputSW).eq(0).focus();
 
        }
        else if (canales == "") {

            toastr.info("Por favor seleccionar la cantidad de canales del gravador", "SELECCIONAR CANALES !");
            $(inputSW).eq(1).focus();
 
        }
        else if (resolucion == "") {

            toastr.info("Por favor seleccionar la resolución del gravador", "SELECCIONAR RESOLUCIÓN !");
            $(inputSW).eq(2).focus();
 
        }
        else if (cantidad < 1) {

            toastr.info("Por favor ingrese una cantidad válida de grabador", "INGRESAR CANTIDAD !");
            $(inputSW).eq(3).focus();
        }
        else {

            $(cadena).appendTo($("#items_gravador")).slideDown("slow");
        }

        e.preventDefault();

    })

    $(document).on('click', '#btn_add_switch', function(e) {

        var cadena = `
        <div style="display:none;" class="col-sm-12 mt-2 px-1 item_switch">
            <div class="row py-1">
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">SWITCH &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</div>
                    </div>					  
                    <select class="form-control">
                        <option class="h6" value="" selected>SELECCIONAR</option>
                        <option class="h6" value="POE">PoE</option>
                    </select>
                </div>
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">PUERTOS &nbsp; &nbsp; &nbsp;&nbsp;  </div>
                    </div>					  
                    <select class="form-control">
                        <option class="h6" value="" selected>SELECCIONAR</option>
                        <option class="h6" value="5 PUERTOS">5 PUERTOS</option>
                        <option class="h6" value="8 PUERTOS">8 PUERTOS</option>
                        <option class="h6" value="16 PUERTOS">16 PUERTOS</option>
                        <option class="h6" value="32 PUERTOS">32 PUERTOS</option>
                        <option class="h6" value="48 PUERTOS">48 PUERTOS</option>
                    </select>
                </div>
                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                    <div class="input-group-prepend">
                        <div class="input-group-text">CANTIDAD &nbsp; &nbsp; </div>
                    </div>
                    <input type="number" class="form-control" value="1" min="1" required="">
                </div>
                <div class="col-lg-3 col-md-12 col-sm-12 mb-1">
                    <div class="col-sm-12 text-right px-0">
                        <a class="button btn_eliminar_next btn_eliminar_switch" href="#"><span class="fa fa-close"></span></a>
                    </div>
                </div>
            </div>
        </div>`;

        var dts = $("#items_switch .item_switch").last();
        var inputSW = $(dts).find(':input');

        var switch_camara = $(inputSW).eq(0).val().trim().toUpperCase();
        var puertos = $(inputSW).eq(1).val().trim().toUpperCase();
        var cantidad = $(inputSW).eq(2).val().trim();
           
        if (switch_camara == "") {
 
            toastr.info("Por favor seleccione el tipo de switch", "SELECCIONAR SWITCH !");
            $(inputSW).eq(0).focus();
 
        }
        else if (puertos == "") {

            toastr.info("Por favor seleccionar la cantidad de puertos del switch", "SELECCIONAR PUERTOS SWITCH !");
            $(inputSW).eq(1).focus();
 
        }
        else if (cantidad < 1) {

            toastr.info("Por favor ingrese una cantidad válida de switch", "INGRESAR CANTIDAD SWITCH !");
            $(inputSW).eq(2).focus();
        }
        else {

            $(cadena).appendTo($("#items_switch")).slideDown("slow");
        }

        e.preventDefault();

    })

    $(document).on("click", ".btn_eliminar_switch", function(e) {

        var items = $('#items_switch .item_switch').length;
        var id_item = $(this).parents('.item_switch').attr("id") == undefined 
                    ? "" : $(this).parents('.item_switch').attr("id");

        if (items > 1) {

            $(this).parents('.item_switch').slideUp("slow", function() {
                $(this).remove();
            });
        } 
        else {

            $(this).parents('.item_switch').find('select').val('');
            $(this).parents('.item_switch').find(' input').val('1');
        }

        if ( id_item.trim()!== '' ) {

            eliminar_item_detalle(id_item.trim());
        }

        e.preventDefault();

    });

    $(document).on("click", ".btn_eliminar_gravador", function(e) {

        var items = $('#items_gravador .item_gravador').length;
        var id_item = $(this).parents('.item_gravador').attr("id") == undefined 
                    ? "" : $(this).parents('.item_gravador').attr("id");

        if (items > 1) {

            $(this).parents('.item_gravador').slideUp("slow", function() {
                $(this).remove();
            });
        } 
        else {

            $(this).parents('.item_gravador').find('select').val('');
            $(this).parents('.item_gravador').find(' input').val('1');
        }

        if ( id_item.trim()!== '' ) {

            eliminar_item_detalle(id_item.trim());
        }

        e.preventDefault();

    });


    $(document).on('click', '#btn_add_almacenamiento', function(e) {

        // console.log($('#form_tipo_camara .items_camara').length);
        var dts = $("#form_items_alamacenamiento .item_almacenamiento").last();
        var input = $(dts).find(':input');
        var almacenamiento = $(input).eq(0).val().trim().toUpperCase();
        var cantidad = $(input).eq(1).val().trim();

        if (almacenamiento == "") {

            toastr.info("Por favor seleccione la capacidad de almacenamiento", "SELECCIONAR ALMACENAMIENTO !");
            $(input).eq(0).focus();

        } 
        else if (cantidad < 1) {

            toastr.info("Por favor ingrese una cantidad válida de almacenamiento", "INGRESAR CANTIDAD !");
            $(input).eq(1).focus();

        }
         else {
            $(`<div style="display: none;" class="col-sm-12 px-0 item_almacenamiento">
                <div class="row py-1">
                    <div class="input-group input-group-sm col-lg-4 col-md-6 col-sm-12 mb-1 group_prepend_cuestionario">
                        <div class="input-group-prepend">
                            <div class="input-group-text">ALMACENAMIENTO </div>
                        </div>                    
                        <select class="form-control" id="slc_almacenamiento" data="">
                            <option class="h6" value="" selected>SELECCIONAR</option>
                            <option class="h6" value="1 TB">1 TB</option>
                            <option class="h6" value="2 TB">2 TB</option>
                            <option class="h6" value="4 TB">4 TB</option>
                            <option class="h6" value="6 TB">6 TB</option>
                            <option class="h6" value="8 TB">8 TB</option>
                            <option class="h6" value="10 TB">10 TB</option>
                            <option class="h6" value="12 TB">12 TB</option>
                        </select>
                    </div>
                    <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                        <div class="input-group-prepend">
                            <div class="input-group-text">CANTIDAD &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </div>
                        </div>
                        <input type="number" class="form-control" id="cantidad_almacenamiento" value="1" min="1" required="">
                    </div>

                    <div class="col-sm-12 col-md-12 col-lg-7">
                        <div class="col-sm-12 text-right px-0">
                            <a class="button btn_eliminar_next btn_eliminar_almacenamiento" href="#"><span class="fa fa-close"></span></a>
                        </div>
                    </div>

                </div>
            </div>`).appendTo($("#form_items_alamacenamiento")).slideDown("slow");
        }

        e.preventDefault();

    });


    $(document).on("click", ".btn_eliminar_almacenamiento", function(e) {

        var items = $('#form_items_alamacenamiento .item_almacenamiento').length;
        var id_item = $(this).parents('.item_almacenamiento').attr("id") == undefined 
                    ? "" : $(this).parents('.item_almacenamiento').attr("id");
        console.log(id_item);

        if (items > 1) {

            $(this).parents('.item_almacenamiento').slideUp("slow", function() {
                $(this).remove();
            });

        } 
        else {
            $('#form_items_alamacenamiento .item_almacenamiento select').val('');
            $('#form_items_alamacenamiento .item_almacenamiento input').val('1');
        }

        eliminar_item_detalle(id_item.trim());
        e.preventDefault();

    });


    $(document).on('click', '#btn_add_camera', function(e) {
        // console.log($('#form_tipo_camara .items_camara').length);
        var dts = $("#form_tipo_camara .items_camara").last();
        var input = $(dts).find(':input');
        var camara = $(input).eq(0).val().trim().toUpperCase();
        var resolucion = $(input).eq(1).val().trim().toUpperCase();
        var lente = $(input).eq(2).val().trim().toUpperCase();
        var checked = $(input).eq(3).is(':checked');
        // var audio = checked == true ? "SI" : "NO";
        var cantidad = $(input).eq(4).val().trim();
        if (camara == "") {
            toastr.info("Por favor seleccione el Tipo de Cámara", "SELECCIONAR TIPO CÁMARA !");
            $(input).eq(0).focus();
        } else if (resolucion == "") {
            toastr.info("Por favor seleccione la Resolución de Cámara", "SELECCIONAR RESOLUCIÓN CÁMARA !");
            $(input).eq(1).focus();
        } else if (lente == "") {
            toastr.info("Por favor seleccione el Lente de Cámara", "SELECCIONAR LENTE CÁMARA !");
            $(input).eq(2).focus();
        } else if (cantidad < 1) {
            toastr.info("Por favor ingrese una cantidad válida de Cámara", "INGRESAR CANTIDAD CÁMARA !");
            $(input).eq(4).focus();
        } else {
            $(`<div style="display: none;" class="col-sm-12 mt-1 px-0 items_camara" id="">
					<div class="row py-1">
						
						<div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
							<div class="input-group-prepend">
								<div class="input-group-text">CÁMARA</div>
							</div>					  
							<select class="form-control">
								<option class="h6" value="" selected>SELECCIONAR</option>
								<option class="h6" value="CÁMARA TUBO">CÁMARA TUBO</option>
								<option class="h6" value="CÁMARA DOMO">CÁMARA DOMO</option>
								<option class="h6" value="CÁMARA 360°">CÁMARA 360°</option>
								<option class="h6" value="CÁMARA PTZ">CÁMARA PTZ</option>
							</select>
						</div>

						<div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
							<div class="input-group-prepend">
								<div class="input-group-text">RESOLUCIÓN</div>
							</div>					  
							<select class="form-control">
								<option class="h6" value="" selected>SELECCIONAR</option>
								<option class="h6" value="HD">HD</option>
								<option class="h6" value="FULL HD">FULL HD</option>
								<option class="h6" value="2K">2K</option>
								<option class="h6" value="4K">4K</option>
								<option class="h6" value="8K">8K</option>
							</select>
						</div>

						<div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
							<div class="input-group-prepend">
								<div class="input-group-text">LENTE</div>
							</div>					  
							<select class="form-control">
								<option class="h6" value="" selected>SELECCIONAR</option>
								<option class="h6" value="STANDAR">STANDAR</option>
								<option class="h6" value="MOTORIZADO">MOTORIZADO</option>
							</select>
						</div>

						<div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
							<div class="input-group-prepend">
								<div class="input-group-text">AUDIO</div>
							</div>					  
							<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-on="SI" data-off="NO" class="check_audio">
						</div>
				
						<div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
							<div class="input-group-prepend">
								<div class="input-group-text">CANTIDAD</div>
							</div>
							<input type="number" class="form-control" value="1" min="1" required="">
						</div>

						<div class="col-sm-12">
							<div class="col-sm-12 text-right px-0">
								<a class="button btn_eliminar_next btn_eliminar_camera" href="#"><span class="fa fa-close"></span></a>
							</div>
						</div>
									
				   </div>
				</div>`).appendTo($("#form_tipo_camara")).slideDown("slow");
            $('.check_audio').bootstrapToggle({
                height: 'min-height: calc(1.5em + 0.5rem + 2px)'
            });
        }
        e.preventDefault();
    })

    $(document).on("click", ".btn_eliminar_camera", function(e) {

        var items = $('#form_tipo_camara .items_camara').length;
        var id_item = $(this).parents('.items_camara').attr("id") == undefined ? "" : $(this).parents('.items_camara').attr("id");
        console.log(id_item);
        //VERIFICAMOS QUE SI EXISTE UN ITEM DE CAMARA SOLO LIMPIAMOS SINO QUITAMOS EL FORM
        if (items > 1) {
            $(this).parents('.items_camara').slideUp("slow", function() {
                // $(nav1).html('');
                $(this).remove();
            });
        } 
        else {
            $('#form_tipo_camara .items_camara select').val('');
            $('#form_tipo_camara .items_camara input').val('1');
            $('.check_audio').bootstrapToggle('off');
        }

        eliminar_item_detalle(id_item.trim());
        e.preventDefault();

    });

    function eliminar_item_detalle(id_item_eliminar) {

        if (id_item_eliminar !== "") {

            $.post('../cuestionario/consulta-datos-nota.php', {id_item_eliminar }, function(respuesta) {
                
                if (checkJSON(respuesta)) {

                    var dts = JSON.parse(respuesta);
                    console.log(dts.mensaje);

                    if (dts.success == false || dts.success == 2) {
                        swal({
                            type: 'error', title: "Error", text: dts.mensaje,
                            showConfirmButton: false, allowOutsideClick: true
                        })
                    }
                } 
                else {
                    swal({
                        type: 'error', title: "Error", text: respuesta,
                        showConfirmButton: false, allowOutsideClick: true
                    })
                    console.log(respuesta);
                }
            })
        }
    }


    const generateRandomString = (num) => {
        const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result1 = Math.random().toString(36).substring(0, num);
        return result1;
    }

    $(document).on('click', '#btn_guardar_cuestionario', function(e) {

        var datos_cliente = ["dni_ruc", "cliente", "direccion", "telefono_cliente", "referencia", "contacto", "telefono_contacto"];
        var datos_detalle = ["equipo", "descripcion", "canales", "resolucion", "lente", "audio", "almacenamiento", "tamanio", "puertos", "rackeable", "cantidad", "unidad_medida", "codigo_equipo", "id_item", "marca", "precio", "order"];
        var categoria = $('#slc_categoria_cuestionario').val().trim().toUpperCase();
        var categoriaItem = $("#slc_categoria_cuestionario option:selected").index();
        var mano_obra = $('#mano_obra_text').val().trim().toUpperCase();
       
        var switch_otros = $('#slc_switch_otros').val().trim().toUpperCase();
        var puertos_switch_otros = $('#slc_switch_puertos').val().trim().toUpperCase();
        // var rackeable_switch_otros = $('#slc_switch_rackeable').val().trim().toUpperCase();
        var state_rackeable = $('#check_switch_rackeable').is(':checked');
        var rackeable_switch_otros = state_rackeable == true ? "SI" : "NO";
        var cantidad_switch_otros = $('#cantidad_switch_otros').val().trim().toUpperCase();
        var router = $('#slc_router_otros').val().trim().toUpperCase();
        var cantidad_router = $('#cantidad_router_otros').val().trim().toUpperCase();
        var gabinete = $('#slc_gabinete_otros').val().trim().toUpperCase();
        var tamanio_gabinete = $('#slc_tamanio_gabinete').val().trim().toUpperCase();
        var cantidad_gabinete = $('#cantidad_gabinete_otros').val().trim();
        var descripcion = $('#observaciones_computo').val().trim().toUpperCase();
        var id_nota_referencia = $('#id_nota_referencia').attr("data") == undefined || $('#id_nota_referencia').attr("data") == "" ? "" : parseFloat($('#id_nota_referencia').attr("data"));
        var id_tarea = $("#id_cuestionario").val();
        var filenameIMG = id_nota_referencia == "" ? "PLANO" + new Date().valueOf() : "PLANO" + $('#id_nota_referencia').attr("data");
        var imgRecuperada = $('#btn_cargar_imagen').attr("data") == undefined ? "" : $('#btn_cargar_imagen').attr("data");
        // console.log(id_nota);
        // console.log(filenameIMG);
        // console.log(imgRecuperada);
        var datos = {};
        var itemManoObra = {};
        var arrayDetalle = [];
        var itemSwitch = {};
        var itemRouter = {};
        var itemGabinete = {};
        var itemComputo = {};
        // var id_item = $('#slc_almacenamiento').attr("data");

        var i = 0;

	    $('#form_cliente_cuestionario input').each(function() {
	        datos[datos_cliente[i]] = $(this).val().trim().toUpperCase();
	        i++;
	    })

	    datos.categoria = categoria;

        if (categoriaItem == 1 || categoriaItem == 2) {

        	var id_item_mano_obra = $('#mano_obra_text').attr("data") == undefined ? "" : $('#mano_obra_text').attr("data");
	        itemManoObra[datos_detalle[0]] = "MANO DE OBRA"; // EQUIPO
	        itemManoObra[datos_detalle[1]] = mano_obra; // DESCRIPCION
	        itemManoObra[datos_detalle[2]] = ""; // CANALES
	        itemManoObra[datos_detalle[3]] = ""; // RESOLUCION
	        itemManoObra[datos_detalle[4]] = ""; // LENTE
	        itemManoObra[datos_detalle[5]] = ""; // AUDIO
	        itemManoObra[datos_detalle[6]] = ""; // ALMACENAMIENTO
	        itemManoObra[datos_detalle[7]] = ""; // TAMANIO
	        itemManoObra[datos_detalle[8]] = ""; // PUERTO
	        itemManoObra[datos_detalle[9]] = ""; // RACKEABLE
	        itemManoObra[datos_detalle[10]] = "1"; // CANTIDAD
	        itemManoObra[datos_detalle[11]] = "NIU"; // UN. MEDIDA
	        itemManoObra[datos_detalle[12]] = "MOBRA"; // COD. EQUIPO
	        itemManoObra[datos_detalle[13]] = id_item_mano_obra; // ID. EQUIPO
	        itemManoObra[datos_detalle[14]] = ""; // MARCA
            itemManoObra[datos_detalle[15]] = 0; // PRECIO
            itemManoObra[datos_detalle[16]] = 5; // ORDER
	        arrayDetalle.push(itemManoObra);
       
            $("#items_gravador .item_gravador").each(function() {
                
                var inputSW = $(this).find(':input');
                var itemGravador = {};
                
                var id_item = $(this).attr("id") == undefined ? "" : $(this).attr("id");
                var gravador = $(inputSW).eq(0).val().trim().toUpperCase();
                var canales = $(inputSW).eq(1).val().trim();
                var resolucion = $(inputSW).eq(2).val().trim();
                var cantidad = $(inputSW).eq(3).val().trim();
             
                itemGravador[datos_detalle[0]] = "GRABADOR"; // EQUIPO
                itemGravador[datos_detalle[1]] = gravador; // DESCRIPCION
                itemGravador[datos_detalle[2]] = canales; // CANALES
                itemGravador[datos_detalle[3]] = resolucion; // RESOLUCION
                itemGravador[datos_detalle[4]] = ""; // LENTE
                itemGravador[datos_detalle[5]] = ""; // AUDIO
                itemGravador[datos_detalle[6]] = ""; // ALMACENAMIENTO
                itemGravador[datos_detalle[7]] = ""; // TAMANIO
                itemGravador[datos_detalle[8]] = ""; // PUERTO
                itemGravador[datos_detalle[9]] = ""; // RACKEABLE
                itemGravador[datos_detalle[10]] = cantidad; // CANTIDAD
                itemGravador[datos_detalle[11]] = "NIU"; // UN. MEDIDA
                itemGravador[datos_detalle[12]] = "GRABA"; // COD. EQUIPO
                itemGravador[datos_detalle[13]] = id_item; // ID. EQUIPO
                itemGravador[datos_detalle[14]] = "Dahua"; // MARCA
                itemGravador[datos_detalle[15]] = 0; // PRECIO
                itemGravador[datos_detalle[16]] = 1; // ORDER
     
                if ( gravador!== "" && canales!== "" &&  resolucion!== "" && cantidad >= 1 ) {
                    arrayDetalle.push(itemGravador);
                }
            });
     
            $("#items_switch .item_switch").each(function() {
                        
                var inputSW = $(this).find(':input');
                var itemSwitch = {};
                
                var id_item = $(this).attr("id") == undefined ? "" : $(this).attr("id");
                var switch_camara = $(inputSW).eq(0).val().trim().toUpperCase();
                var puertos = $(inputSW).eq(1).val().trim().toUpperCase();
                var cantidad = $(inputSW).eq(2).val().trim();
            
                itemSwitch[datos_detalle[0]] = "SWITCH CÁMARA"; // EQUIPO
                itemSwitch[datos_detalle[1]] = switch_camara; // DESCRIPCION
                itemSwitch[datos_detalle[2]] = ""; // CANALES
                itemSwitch[datos_detalle[3]] = ""; // RESOLUCION
                itemSwitch[datos_detalle[4]] = ""; // LENTE
                itemSwitch[datos_detalle[5]] = ""; // AUDIO
                itemSwitch[datos_detalle[6]] = ""; // ALMACENAMIENTO
                itemSwitch[datos_detalle[7]] = ""; // TAMANIO
                itemSwitch[datos_detalle[8]] = puertos; // PUERTO
                itemSwitch[datos_detalle[9]] = ""; // RACKEABLE
                itemSwitch[datos_detalle[10]] = cantidad; // CANTIDAD
                itemSwitch[datos_detalle[11]] = "NIU"; // UN. MEDIDA
                itemSwitch[datos_detalle[12]] = "SWCAM"; // COD. EQUIPO
                itemSwitch[datos_detalle[13]] = id_item; // ID. EQUIPO
                itemSwitch[datos_detalle[14]] = "Dahua"; // MARCA
                itemSwitch[datos_detalle[15]] = 0; // PRECIO
                itemSwitch[datos_detalle[16]] = 2; // ORDER
    
                if ( switch_camara!== "" && puertos!== "" &&  cantidad >= 1 ) {
                    arrayDetalle.push(itemSwitch);
                }
            });
            

            if (validaritemsVaciosAlmacenamiento()) {

                $("#form_items_alamacenamiento .item_almacenamiento").each(function() {
                    // console.log($(this).attr("id"));
                    var itemAlmacenamiento = {};
                    var input = $(this).find(':input');
                    var id_item_almac = $(this).attr("id") == undefined ? "" : $(this).attr("id");
                    // console.log(id_item_cam);
                    var almacenamiento = $(input).eq(0).val().trim().toUpperCase();
                    var cantidad_almacenamiento = $(input).eq(1).val().trim();
                
                    itemAlmacenamiento[datos_detalle[0]] = "ALMACENAMIENTO"; // EQUIPO
                    itemAlmacenamiento[datos_detalle[1]] = almacenamiento; // DESCRIPCION
                    itemAlmacenamiento[datos_detalle[2]] = ""; // CANALES
                    itemAlmacenamiento[datos_detalle[3]] = ""; // RESOLUCION
                    itemAlmacenamiento[datos_detalle[4]] = ""; // LENTE
                    itemAlmacenamiento[datos_detalle[5]] = ""; // AUDIO
                    itemAlmacenamiento[datos_detalle[6]] = almacenamiento; // ALMACENAMIENTO
                    itemAlmacenamiento[datos_detalle[7]] = ""; // TAMANIO
                    itemAlmacenamiento[datos_detalle[8]] = ""; // PUERTO
                    itemAlmacenamiento[datos_detalle[9]] = ""; // RACKEABLE
                    itemAlmacenamiento[datos_detalle[10]] = cantidad_almacenamiento; // CANTIDAD
                    itemAlmacenamiento[datos_detalle[11]] = "NIU"; // UN. MEDIDA
                    itemAlmacenamiento[datos_detalle[12]] = "ALMAC"; // COD. EQUIPO
                    itemAlmacenamiento[datos_detalle[13]] = id_item_almac; // ID. EQUIPO
                    itemAlmacenamiento[datos_detalle[14]] = ""; // MARCA
                    itemAlmacenamiento[datos_detalle[15]] = 0; // PRECIO
                    itemAlmacenamiento[datos_detalle[16]] = 3; // ORDER
                    arrayDetalle.push(itemAlmacenamiento);
                    
                });          
            }

            $("#form_tipo_camara .items_camara").each(function() {

                var itemCamara = {};
                var input = $(this).find(':input');
                var id_item_cam = $(this).attr("id") == undefined ? "" : $(this).attr("id");
                var descripcion = $(input).eq(0).val().trim().toUpperCase();
                var resolucion = $(input).eq(1).val().trim().toUpperCase();
                var lente = $(input).eq(2).val().trim().toUpperCase();
                var state_audio = $(input).eq(3).is(':checked');
                var cantidad = $(input).eq(4).val().trim();
                var audio = state_audio == true ? "SI" : "NO";
                itemCamara[datos_detalle[0]] = "CÁMARA"; // EQUIPO
                itemCamara[datos_detalle[1]] = descripcion; // DESCRIPCION
                itemCamara[datos_detalle[2]] = ""; // CANALES
                itemCamara[datos_detalle[3]] = resolucion; // RESOLUCION
                itemCamara[datos_detalle[4]] = lente; // LENTE
                itemCamara[datos_detalle[5]] = audio; // AUDIO
                itemCamara[datos_detalle[6]] = ""; // ALMACENAMIENTO
                itemCamara[datos_detalle[7]] = ""; // TAMANIO
                itemCamara[datos_detalle[8]] = ""; // PUERTO
                itemCamara[datos_detalle[9]] = ""; // RACKEABLE
                itemCamara[datos_detalle[10]] = cantidad; // CANTIDAD
                itemCamara[datos_detalle[11]] = "NIU"; // UN. MEDIDA
                itemCamara[datos_detalle[12]] = "CAM"; // COD. EQUIPO
                itemCamara[datos_detalle[13]] = id_item_cam; // ID. EQUIPO
                itemCamara[datos_detalle[14]] = "Dahua"; // MARCA
                itemCamara[datos_detalle[15]] = 0; // PRECIO
                itemCamara[datos_detalle[16]] = 4; // ORDER

                if ( descripcion!== "" && resolucion!== "" && lente!== ""  &&  cantidad >= 1 ) {
                    arrayDetalle.push(itemCamara);
                }
	        });
	        
	    }

	    if (categoriaItem == 2 || categoriaItem == 3) {

	        if (switch_otros == '') {} 
            else if (puertos_switch_otros == '') {}
	        // else if ( rackeable_switch_otros == '' ) {
	        // }
	        else if (cantidad_switch_otros < 1) {} 
            else {
	            var id_item_swr = $('#slc_switch_otros').attr("data") == undefined ? "" : $('#slc_switch_otros').attr("data");
	            // console.log(id_item_swr);
	            itemSwitch[datos_detalle[0]] = "SWITCH REDES"; // EQUIPO
	            itemSwitch[datos_detalle[1]] = switch_otros; // DESCRIPCION
	            itemSwitch[datos_detalle[2]] = ""; // CANALES
	            itemSwitch[datos_detalle[3]] = ""; // RESOLUCION
	            itemSwitch[datos_detalle[4]] = ""; // LENTE
	            itemSwitch[datos_detalle[5]] = ""; // AUDIO
	            itemSwitch[datos_detalle[6]] = ""; // ALMACENAMIENTO
	            itemSwitch[datos_detalle[7]] = ""; // TAMANIO
	            itemSwitch[datos_detalle[8]] = puertos_switch_otros; // PUERTO
	            itemSwitch[datos_detalle[9]] = rackeable_switch_otros; // RACKEABLE
	            itemSwitch[datos_detalle[10]] = cantidad_switch_otros; // CANTIDAD
	            itemSwitch[datos_detalle[11]] = "NIU"; // UN. MEDIDA
	            itemSwitch[datos_detalle[12]] = "SWRED"; // COD. EQUIPO
	            itemSwitch[datos_detalle[13]] = id_item_swr; // ID. EQUIPO
	            itemSwitch[datos_detalle[14]] = ""; // MARCA
                itemSwitch[datos_detalle[15]] = 0; // PRECIO
                itemSwitch[datos_detalle[16]] = 6; // ORDER
	            arrayDetalle.push(itemSwitch);
	        }

	        if (router == '') {} 
            else if (cantidad_router < 1) {} 
            else {
	            var id_item_router = $('#slc_router_otros').attr("data") == undefined ? "" : $('#slc_router_otros').attr("data");
	            // console.log(id_item_router);
	            itemRouter[datos_detalle[0]] = "ROUTER"; // EQUIPO
	            itemRouter[datos_detalle[1]] = router; // DESCRIPCION
	            itemRouter[datos_detalle[2]] = ""; // CANALES
	            itemRouter[datos_detalle[3]] = ""; // RESOLUCION
	            itemRouter[datos_detalle[4]] = ""; // LENTE
	            itemRouter[datos_detalle[5]] = ""; // AUDIO
	            itemRouter[datos_detalle[6]] = ""; // ALMACENAMIENTO
	            itemRouter[datos_detalle[7]] = ""; // TAMANIO
	            itemRouter[datos_detalle[8]] = ""; // PUERTO
	            itemRouter[datos_detalle[9]] = ""; // RACKEABLE
	            itemRouter[datos_detalle[10]] = cantidad_router; // CANTIDAD
	            itemRouter[datos_detalle[11]] = "NIU"; // UN. MEDIDA
	            itemRouter[datos_detalle[12]] = "ROUTE"; // COD. EQUIPO
	            itemRouter[datos_detalle[13]] = id_item_router; // ID. EQUIPO
	            itemRouter[datos_detalle[14]] = ""; // MARCA
                itemRouter[datos_detalle[15]] = 0; // PRECIO
                itemRouter[datos_detalle[16]] = 7; // ORDER
	            arrayDetalle.push(itemRouter);
	        }

	        if (gabinete == '') {} 
            else if (tamanio_gabinete == '') {} 
            else if (cantidad_gabinete < 1) {} 
            else {
	            var id_item_gabin = $('#slc_gabinete_otros').attr("data") == undefined ? "" : $('#slc_gabinete_otros').attr("data");
	            itemGabinete[datos_detalle[0]] = "GABINETE"; // EQUIPO
	            itemGabinete[datos_detalle[1]] = gabinete; // DESCRIPCION
	            itemGabinete[datos_detalle[2]] = ""; // CANALES
	            itemGabinete[datos_detalle[3]] = ""; // RESOLUCION
	            itemGabinete[datos_detalle[4]] = ""; // LENTE
	            itemGabinete[datos_detalle[5]] = ""; // AUDIO
	            itemGabinete[datos_detalle[6]] = ""; // ALMACENAMIENTO
	            itemGabinete[datos_detalle[7]] = tamanio_gabinete; // TAMANIO
	            itemGabinete[datos_detalle[8]] = ""; // PUERTO
	            itemGabinete[datos_detalle[9]] = ""; // RACKEABLE
	            itemGabinete[datos_detalle[10]] = cantidad_gabinete; // CANTIDAD
	            itemGabinete[datos_detalle[11]] = "NIU"; // UN. MEDIDA
	            itemGabinete[datos_detalle[12]] = "GABIN"; // COD. EQUIPO
	            itemGabinete[datos_detalle[13]] = id_item_gabin; // ID. EQUIPO
	            itemGabinete[datos_detalle[14]] = ""; // MARCA
                itemGabinete[datos_detalle[15]] = 0; // PRECIO
                itemGabinete[datos_detalle[16]] = 8; // ORDER
	            arrayDetalle.push(itemGabinete);
	        }
	    }

        if (categoriaItem == 6) {
        
	        if (descripcion == "") {} 
            else {
	            var id_item_computo = $('#observaciones_computo').attr("data") == undefined ? "" : $('#observaciones_computo').attr("data");
	            itemComputo[datos_detalle[0]] = "COMPUTO"; // EQUIPO
	            itemComputo[datos_detalle[1]] = descripcion; // DESCRIPCION
	            itemComputo[datos_detalle[2]] = ""; // CANALES
	            itemComputo[datos_detalle[3]] = ""; // RESOLUCION
	            itemComputo[datos_detalle[4]] = ""; // LENTE
	            itemComputo[datos_detalle[5]] = ""; // AUDIO
	            itemComputo[datos_detalle[6]] = ""; // ALMACENAMIENTO
	            itemComputo[datos_detalle[7]] = ""; // TAMANIO
	            itemComputo[datos_detalle[8]] = ""; // PUERTO
	            itemComputo[datos_detalle[9]] = ""; // RACKEABLE
	            itemComputo[datos_detalle[10]] = "1"; // CANTIDAD
	            itemComputo[datos_detalle[11]] = ""; // UN. MEDIDA
	            itemComputo[datos_detalle[12]] = "COMPU"; // COD. EQUIPO
	            itemComputo[datos_detalle[13]] = id_item_computo; // ID. EQUIPO
	            itemComputo[datos_detalle[14]] = ""; // MARCA
                itemComputo[datos_detalle[15]] = 0; // PRECIO
                itemComputo[datos_detalle[16]] = 9; // ORDER
	            arrayDetalle.push(itemComputo);
	        }
	    }

        // console.log(validarItemsVaciosMateriales());

        if (validarItemsVaciosMateriales()) {
            $("#body_materiales_cuestionario tr").each(function() {
                var input = $(this).find('td');
                var itemMateriales = {};
                var id_item_access = $(this).attr("id") == undefined ? "" : $(this).attr("id");
                var equipo = "MATERIALES/ACCESORIOS";
                var descripcion = $(input).eq(0).children().length > 0 ? $(input).eq(0).children(0).val().trim().toUpperCase() : $(input).eq(0).text().trim().toUpperCase();
                var cantidad = $(input).eq(1).text().trim();
                var unidad_medida = $(input).eq(2).children(0).val().trim().toUpperCase();
                
                var precio = $(this).attr("precio") == undefined || $(this).attr("precio") == "" 
                                ? 0 : $(this).attr("precio");

                // console.log(precio);

                if (equipo !== "" && descripcion !== "" && cantidad > 0 && unidad_medida !== "") {
                    itemMateriales[datos_detalle[0]] = equipo; // EQUIPO
                    itemMateriales[datos_detalle[1]] = descripcion; // DESCRIPCION
                    itemMateriales[datos_detalle[2]] = ""; // CANALES
                    itemMateriales[datos_detalle[3]] = ""; // RESOLUCION
                    itemMateriales[datos_detalle[4]] = ""; // LENTE
                    itemMateriales[datos_detalle[5]] = ""; // AUDIO
                    itemMateriales[datos_detalle[6]] = ""; // ALMACENAMIENTO
                    itemMateriales[datos_detalle[7]] = ""; // TAMANIO
                    itemMateriales[datos_detalle[8]] = ""; // PUERTO
                    itemMateriales[datos_detalle[9]] = ""; // RACKEABLE
                    itemMateriales[datos_detalle[10]] = cantidad; // CANTIDAD
                    itemMateriales[datos_detalle[11]] = unidad_medida; // UN. MEDIDA
                    itemMateriales[datos_detalle[12]] = "OTROS"; // COD. EQUIPO
                    itemMateriales[datos_detalle[13]] = id_item_access; // ID. EQUIPO
                    itemMateriales[datos_detalle[14]] = ""; // MARCA
                    itemMateriales[datos_detalle[15]] = precio; // PRECIO
                    itemMateriales[datos_detalle[16]] = 10; // ORDER
                    arrayDetalle.push(itemMateriales);
                }
            })
        }

        // datos.itemMateriales = arrayMateriales;
        datos.arrayDetalle = JSON.stringify(arrayDetalle);
        datos.nota_relacionada = id_nota_referencia;
        datos.id_tarea = id_tarea;
        datos.imagen = filenameIMG;
        datos.validez = "* PROFORMA VÁLIDA POR 10 DÍAS";
        datos.modalidad = "Contado";
        datos.garantia = `- 01 AÑOS EQUIPOS (POR DEFECTOS DE FABRICACIÓN)
- 02 MESES (ASISTENCIA TÉCNICA)`;

        // console.log(datos);
        // console.log(arrayDetalle);

        // console.log(imgRecuperada);
        // console.log(arrayDetalle);
        // console.log(datos[datos_cliente[0]].trim());
        // console.log(datos[datos_cliente[1]].trim());
        // console.log(datos[datos_cliente[2]].trim());
        // console.log(datos[datos_cliente[3]].trim());
        // console.log(datos[datos_cliente[4]].trim());
        // console.log(datos[datos_cliente[5]].trim());
        // console.log(datos[datos_cliente[6]].trim());
        if (datos[datos_cliente[0]].trim() == "") {
            toastr.info("Por favor ingrese documento del Cliente", "INGRESAR DOCUMENTO CLIENTE !");
            $('#dni_ruc_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[0]].trim().length < 8 || datos[datos_cliente[0]].trim().length > 11) {
            toastr.info("Por favor ingrese documento de Cliente válido", "INGRESAR DOCUMENTO CLIENTE VÁLIDO !");
            $('#dni_ruc_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[0]].trim().length > 8 && datos[datos_cliente[0]].trim().length < 11) {
            toastr.info("Por favor ingrese documento de Cliente válido", "INGRESAR DOCUMENTO CLIENTE VÁLIDO !");
            $('#dni_ruc_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[1]].trim() == "") {
            toastr.info("Por favor ingrese nombre/ razón social del Cliente", "INGRESAR NOMBRE/ RAZÓN SOCIAL CLIENTE !");
            $('#razon_social_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[2]].trim() == "") {
            toastr.info("Por favor ingrese dirección del Cliente", "INGRESAR DIRECCIÓN CLIENTE !");
            $('#direccion_cuestionario').focus();
        } 
        else if (datos[datos_cliente[3]].trim() == "") {
            toastr.info("Por favor ingrese teléfono/ celular del Cliente", "INGRESAR TELÉFONO/ CELULAR CLIENTE !");
            $('#telefono_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[3]].trim().length < 9) {
            toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos", "INGRESAR TELÉFONO/ CELULAR CLIENTE VÁLIDO !");
            $('#telefono_cliente_cu').focus();
        } 
        else if (datos[datos_cliente[0]].trim().length == 11 && datos[datos_cliente[5]].trim() == "") {
            toastr.info("Por favor ingrese nombres del contacto del Cliente", "INGRESAR NOMBRES CONTACTO CLIENTE !");
            $('#contacto_cuestionario').focus();
        } 
        else if (datos[datos_cliente[0]].trim().length == 11 && datos[datos_cliente[6]].trim() == "") {
            toastr.info("Por favor ingrese teléfono/ celular del contacto", "INGRESAR TELÉFONO/ CELULAR CONTACTO !");
            $('#telefono_contacto_cu').focus();
        } 
        else if (datos[datos_cliente[0]].trim().length == 11 && datos[datos_cliente[6]].trim().length < 9) {
            toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos", "INGRESAR TELÉFONO/ CELULAR CONTACTO VÁLIDO !");
            $('#telefono_contacto_cu').focus();
        } 
        else if (categoriaItem == 0) { // NO HAY CATEGORIA SELECCIONADA
            toastr.info("Por favor seleccione un tipo de Categoría", "SELECCIONAR TIPO CATEGORIA !");
            $('#slc_categoria_cuestionario').focus();
            // return false;
            // toastr["warning"]("Seleccione una Categoria ", "Validar Datos !");
        } 
        else if (categoriaItem == 1 || categoriaItem == 2) { //CAMARAS
            // if (jQuery.isEmptyObject(itemGravador) == true) {
            //     if (gravador == "") {
            //         toastr.info("Por favor seleccione un tipo de Grabador", "SELECCIONAR TIPO GRABADOR !");
            //         $('#slc_grabador').focus();
            //     } 
            //     else if (canales_grabador == "") {
            //         toastr.info("Por favor seleccione la cantidad de Canales del Grabador", "SELECCIONAR CHANNELS GRABADOR !");
            //         $('#slc_canales_gravador').focus();
            //     } 
            //     else if (resolucion_grabador == "") {
            //         toastr.info("Por favor seleccione la Resolución del Grabador", "SELECCIONAR RESOLUCIÓN GRABADOR !");
            //         $('#slc_resolucion_grabador').focus();
            //     } 
            //     else if (cantidad_grabador < 1) {
            //         toastr.info("Por favor ingrese una cantidad válida del Grabador", "INGRESAR CANTIDAD GRABADOR !");
            //         $('#cantidad_gravador').focus();
            //     }
            // } 
            // else if (gravador == "NVR" && canales_gravador_validar >= 32 && jQuery.isEmptyObject(itemSwitchCamara) == true) {
            //     if (switch_camara == "") {
            //         toastr.info("Por favor seleccione el tipo de Switch para las cámaras", "SELECCIONAR TIPO SWITCH !");
            //         $('#slc_switch_camara').focus();
            //     } 
            //     else if (puertos_switch_camara == "") {
            //         toastr.info("Por favor seleccione la cantidad de puertos del Switch", "SELECCIONAR PUERTOS SWITCH !");
            //         $('#slc_puertos_switch_camara').focus();
            //     } 
            //     else if (cantidad_switch_camara < 1) {
            //         toastr.info("Por favor ingrese una cantidad válida del Switch", "INGRESAR CANTIDAD SWITCH !");
            //         $('#cantidad_switch_camara').focus();
            //     }
            // } 
            // else if (jQuery.isEmptyObject(itemAlmacenamiento) == true) {
            //     if (almacenamiento == "") {
            //         toastr.info("Por favor seleccione la capadidad de Almacenamiento", "SELECCIONAR ALMACENAMIENTO !");
            //         $('#slc_almacenamiento').focus();
            //     } 
            //     else if (cantidad_almacenamiento < 1) {
            //         toastr.info("Por favor ingrese una cantidad válida del Almacenamiento", "INGRESAR CANTIDAD ALMACENAMIENTO !");
            //         $('#cantidad_almacenamiento').focus();
            //     }
            // } 
            // else 
            if (validaritemsVaciosGravador() == false) {

                $("#items_gravador .item_gravador").each(function() {
                
                    var inputSW = $(this).find(':input');
                    var gravador = $(inputSW).eq(0).val().trim().toUpperCase();
                    var canales = $(inputSW).eq(1).val().trim();
                    var resolucion = $(inputSW).eq(2).val().trim();
                    var cantidad = $(inputSW).eq(3).val().trim();
                 
                    if (gravador == "") {
 
                        toastr.info("Por favor seleccione el tipo de grabador", "SELECCIONAR GRAVADOR !");
                        $(inputSW).eq(0).focus();
                    }
                    else if (canales == "") {
            
                        toastr.info("Por favor seleccionar la cantidad de canales del gravador", "SELECCIONAR CANALES !");
                        $(inputSW).eq(1).focus();
                    }
                    else if (resolucion == "") {
            
                        toastr.info("Por favor seleccionar la resolución del gravador", "SELECCIONAR RESOLUCIÓN !");
                        $(inputSW).eq(2).focus();
                    }
                    else if (cantidad < 1) {
            
                        toastr.info("Por favor ingrese una cantidad válida de grabador", "INGRESAR CANTIDAD !");
                        $(inputSW).eq(3).focus();
                    }
                });

            }
            else if (validaritemsVaciosSwitch() == false) {
                
                $("#items_switch .item_switch").each(function() {
                    
                    var inputSW = $(this).find(':input');
                    var switch_camara = $(inputSW).eq(0).val().trim().toUpperCase();
                    var puertos = $(inputSW).eq(1).val().trim().toUpperCase();
                    var cantidad = $(inputSW).eq(2).val().trim();
                
                    if (switch_camara == "") {
 
                        toastr.info("Por favor seleccione el tipo de switch", "SELECCIONAR SWITCH !");
                        $(inputSW).eq(0).focus();
                    }
                    else if (puertos == "") {
            
                        toastr.info("Por favor seleccionar la cantidad de puertos del switch", "SELECCIONAR PUERTOS SWITCH !");
                        $(inputSW).eq(1).focus();
                    }
                    else if (cantidad < 1) {
            
                        toastr.info("Por favor ingrese una cantidad válida de switch", "INGRESAR CANTIDAD SWITCH !");
                        $(inputSW).eq(2).focus();
                    }
                });

            } 
            else if (validaritemsVaciosCamaras() == false) {

                $("#form_tipo_camara .items_camara").each(function() {
	                var input = $(this).find(':input');
	                var descripcion = $(input).eq(0).val().trim().toUpperCase();
	                var resolucion = $(input).eq(1).val().trim().toUpperCase();
	                var lente = $(input).eq(2).val().trim().toUpperCase();
	                var cantidad = $(input).eq(4).val().trim();

                    if (descripcion == "") {

                        toastr.info("Por favor seleccione el Tipo de Cámara", "SELECCIONAR TIPO CÁMARA !");
                        $(input).eq(0).focus();
                    } 
                    else if (resolucion == "") {

                        toastr.info("Por favor seleccione la Resolución de Cámara", "SELECCIONAR RESOLUCIÓN CÁMARA !");
                        $(input).eq(1).focus();
                    } 
                    else if (lente == "") {

                        toastr.info("Por favor seleccione el Lente de Cámara", "SELECCIONAR LENTE CÁMARA !");
                        $(input).eq(2).focus();
                    } 
                    else if (cantidad < 1) {

                        toastr.info("Por favor ingrese una cantidad válida de Cámara", "INGRESAR CANTIDAD CÁMARA !");
                        $(input).eq(4).focus();
                    }
	                
	            });

            }
            else  if (mano_obra == "") {
                toastr.info("Por favor ingrese descripción de mano de obra a realizar", "INGRESAR DESCRIPCIÓN MANO DE OBRA !");
                $("#mano_obra_text").focus();
            } 
            else if (switch_otros !== '' && jQuery.isEmptyObject(itemSwitch) == true) {
                validarToastrSwitchRedes();
            } 
            else if (router !== '' && jQuery.isEmptyObject(itemRouter) == true) {
                validarToastrRouter();
            } 
            else if (gabinete !== '' && jQuery.isEmptyObject(itemGabinete) == true) {
                validarToastrGabinete();
            } 
            else if (validarItemsVaciosMateriales() == false) {
                validarToastrMateriales();
            } 
            // else if ($('#btn_cargar_imagen').val() == '' && imgRecuperada.trim() == '') {
            //     toastr.info("Por favor seleccione la imagen del plano de ubicación de las cámaras", "SELECCIONAR IMAGEN DE PLANO UBICACION CÁMARAS !");
            // }
            else {
                
            	// console.log(datos);
                // console.log(arrayDetalle);
            	var img_vacia = $("#imagen_plano").attr("src") == "" ? true : false;
            	// console.log(filenameIMG);

                var formData = new FormData();
                var files = $('#btn_cargar_imagen')[0].files[0];
                formData.append('fileNameIMG', filenameIMG);
                formData.append('file', files);
                formData.append('fileEmpty', img_vacia);
                $.ajax({
                    url: '../cuestionario/guardar-cuestionario.php',
                    type: 'post',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(respuesta) {
                        if (checkJSON(respuesta)) {
                            var dts = JSON.parse(respuesta);
                            // console.log(dts);

                            if (dts.imagenURL!== "") {
                            	
                            	var urlIMG = '../plano_camaras/' + dts.imagenURL;
                            	// console.log(urlIMG);
                            	$('#btn_cargar_imagen').attr('data', '');
	                            $('#div_imagen_plano > img').remove();
	                            $('#div_imagen_plano').html('<img src="' + urlIMG + '" class="img-fluid img_rounded" id="imagen_plano"/>').fadeIn(300);
	                            // $("#imagen_plano").attr("src", urlIMG);
                            }
                            
                            
                            // console.log(datos);
                            guardarDatos(datos);
                        } else {
                            console.log(respuesta);
                        }
                    }
                });
            }
        } else if (categoriaItem == 3) { // REDES


            if (switch_otros == "" && puertos_switch_otros == "" && 
                router == "" && gabinete == "" && tamanio_gabinete == "" ) {
                toastr.info("No puede registrar datos vacíos, por favor seleccione datos", "SELECCIONAR DATOS DE REDES !");
            }
            else{
                
                if (switch_otros !== '' && jQuery.isEmptyObject(itemSwitch) == true) {
                    validarToastrSwitchRedes();
                }
                else if (router !== '' && jQuery.isEmptyObject(itemRouter) == true) {
                    validarToastrRouter();
                } 
                else if (gabinete !== '' && jQuery.isEmptyObject(itemGabinete) == true) {
                    validarToastrGabinete();
                } 
                else if (validarItemsVaciosMateriales() == false) {
                    validarToastrMateriales();
                } 
                else {
                    guardarDatos(datos);
                }



                // if (validarToastrSwitchRedes()) {
                //     if (validarToastrRouter()) {
                //         if (validarToastrGabinete()) {
                //             if (validarToastrMateriales()) {

                //                 guardarDatos(datos);

                //             }
                //         }
                //     }
                // }
            }
        } else if (categoriaItem == 6) { // COMPUTO
            if (descripcion == "") {
                toastr.info("Por favor ingrese la descripción del cuestionario", "INGRESAR DESCRIPCION CUESTIONARIO !");
                $("#observaciones_computo").focus();
            } else {
                guardarDatos(datos);
            }
        } else {
            if (validarToastrMateriales()) {
                guardarDatos(datos);
            }
        }
        e.preventDefault();
        return false;
    });

    function guardarDatos(datos) {
        $.post('../cuestionario/guardar-cuestionario.php', datos, function(respuesta) {
            
            if (checkJSON(respuesta)) {

                var dts = JSON.parse(respuesta);
                
                if (dts.success == true) {

                    var id_cuestionario = dts.id_tarea;

                    // console.log(dts);
                    swal({
                        type: 'success', title: "Guardado", text: dts.mensaje,
                        showConfirmButton: false, allowOutsideClick: true,
                        timer: 1200
                    })
                   
                    $("#form_cliente_cuestionario .form-control").val("");

                    setTimeout(function() {

                        var id_usuario = $("#id_usuario_validado").val().trim();

                        $.get("../cuestionario/detalle-cuestionario-form.php", function(html) {
                            
                            $("#datos").fadeOut('fast', function() {
                                
                                $("#datos").fadeIn('fast').html(html);
                                
                                $.post("../cuestionario/consulta-detalle-cuestionario.php", { id_cuestionario, id_usuario }, function(respuesta) {

                                    if (checkJSON(respuesta)) {

                                        var datos = JSON.parse(respuesta);
                                        // console.log(datos)

                                        if (datos.success == true) {

                                            if (checkJSON(datos.datos)) {

                                                var dt = datos.datos;
                                                $("#lbl_ruc_cu").text(dt.documento_cliente);
                                                $("#lbl_razonsocial_cu").text(dt.cliente);
                                                $("#lbl_telefono_cu").text(dt.telefono_cliente);
                                                $("#lbl_direccion_cu").text(dt.direccion);
                                                $("#lbl_referencia_cu").text(dt.referencia);
                                                $("#lbl_contacto_cu").text(dt.contacto);
                                                $("#lbl_telefoncontacto_cu").text(dt.telefono_contacto);
                                                $("#lbl_categoria_cu").text(dt.categoria);
                                                $("#lbl_fecha_cu").text(dt.fecha_registro);
                                                $("#lbl_id_nota").text(dt.nota_relacionada == null ? "-" : dt.nota_relacionada);
                                                $("#id_cuestionario_bd").val(dt.id_tarea);
                                                $("#id_cuestionario_cotizar").val(dt.id_tarea);
                                                var costo = dt.costo == null ? "0" : dt.costo;
                                                var garantia = dt.garantia == null ? `- 01 AÑOS EQUIPOS (POR DEFECTOS DE FABRICACIÓN)
                - 02 MESES (ASISTENCIA TÉCNICA)` : dt.garantia;
                                                var validez = dt.validez == null ? "* PROFORMA VÁLIDA POR 10 DÍAS" : dt.validez;
                                                var modalidad = dt.modalidad == null ? "Contado" : dt.modalidad;
                                                $("#text_instalacion_cotizacion").val(dt.instalacion);
                                                $("#text_total_cotizacion").val(currency(costo.replace(/[^0-9.]+/g, '')));
                                                $("#text_ofertas_cotizacion").val(dt.ofertas);
                                                $("#slc_modalidad_cotizacion").val(modalidad);
                                                $("#text_garantia_cotizacion").val(garantia);
                                                $("#text_validez_cotizacion").val(validez);
                                            } 
                                            else {
                                                console.log(datos.datos);
                                            }
                                            // console.log(datos.rango);
                                            
                                            $("#body_detalle_cuestionario").html(datos.tabla);
                                        } 
                                        else {
                                            swal({
                                                type: 'error', title: "Mensaje",
                                                text: datos.mensaje, showConfirmButton: false,
                                                allowOutsideClick: true
                                            })
                                        }
                                    } 
                                    else {
                                        console.log(respuesta);
                                    }
                                })
                            })
                        })


                        // $.get("../cuestionario/cuestionario-general-form.php", function(html) {
                        //     $("#datos").fadeOut('fast', function() {
                        //         $("#datos").fadeIn('fast').html(html);
                        //         pagination_tabla_cuestionario(1);
                        //     })
                        // })
                        
                        // if ($("#main_cuestionario").is(":visible")) {
                        //     $("#main_cuestionario").fadeOut("fast", function() {
                        //         $(this).html("");
                        //         $(".contenido_nota").fadeIn("slow");
                        //     })
                        // } 
                        // else {
                        //     $.get("../cuestionario/cuestionario.php", function(html) {
                        //         $("#datos").fadeOut('fast', function() {
                        //             $("#datos").fadeIn('fast').html(html);
                        //             $("#id_nota_referencia").attr("data", "");
                        //             cargarUnidadMedida('.slc_um_cuestionario');
                        //             autocompleteMaterialesAccesorios('.slc_material_cuestionario');
                        //             $(".check_audio").bootstrapToggle("off");
                        //             $("#check_switch_rackeable").bootstrapToggle("off");
                        //             $("#btn_cerrar_cuestionario, #btn_volver_form_calendario").hide();
                        //         })
                        //     })
                        // }
                        // $.redirectPost('../cuestionario/imprimir-toma-pedido.php', {
                        //     'id_tarea': dts.id_tarea
                        // }, '_blank');
                    }, 1250);
                } 
                else if (dts.success == false) {
                    swal({
                        type: 'error', title: "Error", text: dts.mensaje,
                        showConfirmButton: true, allowOutsideClick: true
                    })
                } 
                else if (dts.success == 1) {
                    swal({
                        type: 'success', title: "Guardado", text: dts.mensaje,
                        showConfirmButton: true, allowOutsideClick: true
                    })
                }
            } 
            else {
                console.log(respuesta);
            }
        })
    }
    // jquery extend function
    $.extend({
        redirectPost: function(location, args, target) {
            var form = '';
            $.each(args, function(key, value) {
                // value = value.split('"').join('\"');
                // value = typeof value === 'string' ? value.split('"').join('\"') : '';
                value = typeof value === 'string' ? value.split('"').join('\"') : value;
                form += '<input type="hidden" name="' + key + '" value="' + value + '">';
            });
            $('<form action="' + location + '" target="' + target + '" method="POST">' + form + '</form>').appendTo($(document.body)).submit();
        }
    });

    function validaritemsVaciosAlmacenamiento() {

        var respuesta = true;

        $("#form_items_alamacenamiento :input").each(function() {

            var value = $(this).val().trim();

            if ($(this).attr('type') == "number") {

                if (value < 1) {
                    respuesta = false;
                }
            } 
            else {
                if (value == "") {
                    respuesta = false;
                    
                }
            }
        })

        return respuesta;
    }

    function validaritemsVaciosGravador() {
        
        var respuesta = true;

        $("#items_gravador .item_gravador").each(function() {
                
            var inputSW = $(this).find(':input');
            var gravador = $(inputSW).eq(0).val().trim().toUpperCase();
            var canales = $(inputSW).eq(1).val().trim();
            var resolucion = $(inputSW).eq(2).val().trim();
            var cantidad = $(inputSW).eq(3).val().trim();
 
            if ( gravador!== "" && canales!== "" &&  resolucion!== "" && cantidad >= 1 ) {
                
            }
            else if ( gravador == "" && canales == "" &&  resolucion == "" ) {
                
            }
            else {
                respuesta = false;
            }
        });

        return respuesta;
    }

    function validaritemsVaciosSwitch() {  

        var respuesta = true;

        $("#items_switch .item_switch").each(function() {
                    
            var inputSW = $(this).find(':input');
            var switch_camara = $(inputSW).eq(0).val().trim().toUpperCase();
            var puertos = $(inputSW).eq(1).val().trim().toUpperCase();
            var cantidad = $(inputSW).eq(2).val().trim();
        
            if ( switch_camara!== "" && puertos!== "" &&  cantidad >= 1 ) {
                
            }
            else if ( switch_camara == "" && puertos == "" ) {
                
            }
            else {
                respuesta = false;
            }
        });

        return respuesta;
    }

    function validaritemsVaciosCamaras() {

        var respuesta = true;

        $("#form_tipo_camara .items_camara").each(function() {
            var input = $(this).find(':input');
            var descripcion = $(input).eq(0).val().trim().toUpperCase();
            var resolucion = $(input).eq(1).val().trim().toUpperCase();
            var lente = $(input).eq(2).val().trim().toUpperCase();
            var cantidad = $(input).eq(4).val().trim();

            if ( descripcion!== "" && resolucion!== "" && lente!== ""  &&  cantidad >= 1 ) {
                
            }
            else if ( descripcion == "" && resolucion == "" && lente == "" ) {
                
            }
            else {
                respuesta = false;
            }
            
        });
     
        return respuesta;
    }

    function validarItemsVaciosMateriales() {
        var condicion = true;
        $("#body_materiales_cuestionario tr").each(function() {
            var dts = $(this).find('td');
            var descripcion = $(dts).eq(0).children().length > 0 ? $(dts).eq(0).children(0).val().trim() : $(dts).eq(0).text().trim();
            var cantidad = $(dts).eq(1).text().trim();
            var unidad_medida = $(dts).eq(2).children(0).val().trim();
            if (descripcion == "" || parseFloat(cantidad) <= 0 || unidad_medida == "") {
                if (descripcion == "" && unidad_medida == "") {} else {
                    condicion = false;
                }
            }
        })
        return condicion;
    }

    function validarToastrMateriales() {
        if (validarItemsVaciosMateriales() == false) {
            $("#body_materiales_cuestionario tr").each(function() {
                var input = $(this).find('td');
                var descripcion = $(input).eq(0).children().length > 0 ? $(input).eq(0).children(0).val().trim() : $(input).eq(0).text().trim();
                var cantidad = $(input).eq(1).text().trim();
                var unidad_medida = $(input).eq(2).children(0).val().trim();
                if (descripcion == '') {
                    toastr.info("Por favor seleccione un producto/accesorio de la lista", "SELECCIONAR EQUIPO / ACCESORIO DE LISTA !");
                    $(input).eq(0).children(0).focus();
                } else if (parseFloat(cantidad) <= 0) {
                    toastr.info("Por favor ingrese una cantidad válida del Producto/ Material/ Accesorio en la tabla Materiales/ Accesorios", "INGRESAR CANTIDAD DE EQUIPO/ MATERIAL/ ACCESORIO !");
                    $(input).eq(1).focus();
                } else if (unidad_medida == '') {
                    toastr.info("Por favor seleccione unidad de medida del Producto/ Material/ Accesorio en la tabla Materiales/ Accesorios", "SELECCIONAR UNIDAD MEDIDA DE EQUIPO/ MATERIAL/ ACCESORIO !");
                    $(input).eq(2).children(0).focus();
                }
            })
            return false;
        } else {
            return true;
        }
    }

    function validarToastrSwitchRedes() {
        if ($('#slc_switch_otros').val().trim() == "") {
            toastr.info("Por favor seleccione tipo de Switch de Redes", "SELECCIONAR TIPO SWITCH REDES !");
            $('#slc_switch_otros').focus();
            return false;
        } else if ($('#slc_switch_puertos').val().trim() == "") {
            toastr.info("Por favor seleccione cantidad de Puertos del Switch de Redes", "SELECCIONAR PUERTOS SWITCH REDES !");
            $('#slc_switch_puertos').focus();
            return false;
        }
        // else if ( $('#slc_switch_rackeable').val().trim() == "" ) {
        // 	toastr.info("Por favor seleccione la opción Rackeable del Switch de Redes","SELECCIONAR RACKEABLE SWITCH REDES !");
        // 	$('#slc_switch_rackeable').focus();
        // 	return false;
        // }
        else if ($('#cantidad_switch_otros').val() < 1) {
            toastr.info("Por favor ingrese una cantidad válida del Switch de Redes", "INGRESAR CANTIDAD SWITCH REDES !");
            $('#cantidad_switch_otros').focus();
            return false;
        } else {
            return true;
        }
    }

    function validarToastrRouter() {
        if ($('#slc_router_otros').val().trim() == "") {
            toastr.info("Por favor seleccione el tipo de Router", "SELECCIONAR TIPO ROUTER !");
            $('#slc_router_otros').focus();
            return false;
        } else if ($('#cantidad_router_otros').val().trim() < 1) {
            toastr.info("Por favor ingrese una cantidad válida de Router", "INGRESAR CANTIDAD ROUTER !");
            $('#cantidad_router_otros').focus();
            return false;
        } else {
            return true;
        }
    }

    function validarToastrGabinete() {
        if ($('#slc_gabinete_otros').val().trim() == "") {
            toastr.info("Por favor seleccione el Tipo de Gabinete", "SELECCIONAR TIPO GABINETE !");
            $('#slc_gabinete_otros').focus();
            return false;
        } else if ($('#slc_tamanio_gabinete').val().trim() == "") {
            toastr.info("Por favor seleccione el Tamaño del Gabinete", "SELECCIONAR TAMAÑO GABINETE !");
            $('#slc_tamanio_gabinete').focus();
            return false;
        } else if ($('#cantidad_gabinete_otros').val().trim() < 1) {
            toastr.info("Por favor ingrese una cantidad válida del Gabinete", "INGRESAR CANTIDAD GABINETE !");
            $('#cantidad_gabinete_otros').focus();
            return false;
        } else {
            return true;
        }
    }
    $(document).on("change", "#btn_cargar_imagen", function() {
        // console.log(this.files.length);
        if (this.files.length > 0) {
            if (validarExtension(this)) {
                if (validarPeso(this)) {
                    $('#texto_validacion_imagen').text('');
                    filePreview(this);
                }
            }
        } else {
            this.value = "";
            $('#div_imagen_plano > img').remove();
            $('#texto_validacion_imagen').text('No seleccionó ningún archivo');
            $('#div_imagen_plano').html('<img src="" class="img-fluid img_rounded" id="imagen_plano"/>');
        }
    });

    function validarExtension(img) {
        var extensionesValidas = ".png, .jpeg, .jpg";
        var ruta = img.value;
        var extension = ruta.substring(ruta.lastIndexOf('.') + 1).toLowerCase();
        var extensionValida = extensionesValidas.indexOf(extension);
        if (extensionValida < 0) {
            img.value = "";
            $('#div_imagen_plano > img').remove();
            $('#texto_validacion_imagen').text('La extensión no es válida,su fichero tiene el tipo de extensión: .' + extension);
            $('#div_imagen_plano').html('<img src="" class="img-fluid img_rounded" id="imagen_plano"/>');
            return false;
        } else {
            $('#texto_validacion_imagen').text('');
            return true;
        }
    }

    function validarPeso(img) {
        if (img.files && img.files[0]) {
            var pesoPermitido = 41943040; //40MB
            // var pesoFichero = img.files[0].size/1024;
            var pesoFichero = img.files[0].size;
            // console.log(img.files[0].size);
            if (pesoFichero > pesoPermitido) {
                img.value = "";
                $('#div_imagen_plano > img').remove();
                $('#div_imagen_plano').html('<img src="" class="img-fluid img_rounded" id="imagen_plano"/>');
                $('#texto_validacion_imagen').text('El peso máximo permitido del fichero es: ' + pesoPermitido + ' KBs Su fichero tiene: ' + pesoFichero + ' KBs');
                return false;
            } else {
                $('#texto_validacion_imagen').text('');
                return true;
            }
        }
    }

    function filePreview(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.readAsDataURL(input.files[0]);
            reader.onload = function(e) {
                $('#div_imagen_plano > img').remove();
                $('#div_imagen_plano').html('<img src="' + e.target.result + '" class="img-fluid img_rounded" id="imagen_plano"/>');
            }
        }
    }

    function validarMaterialBD(validar_equipo, callbak) {
        $.post("../cuestionario/consulta-materiales-accesorios.php", {
            validar_equipo
        }, function(data, textStatus, xhr) {
            if (checkJSON(data)) {
                var datos = JSON.parse(data);
                if (datos.success == true) {
                    callbak(datos);
                } else {
                    callbak({
                        success: false
                    });
                }
            } else {
                callbak({
                    success: false
                });
                console.log(data);
            }
        });
    }

    function cargarUnidadMedida(select) {
        $.post('../cuestionario/consulta-unidad-medida.php', function(respuesta) {
            if (checkJSON(respuesta)) {
                var dts = JSON.parse(respuesta);
                // console.log(dts);
                if (dts.success == true) {
                    $(select).html(dts.data);
                } else {
                    swal({
                        type: 'error',
                        title: "Error",
                        text: dts.mensaje,
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                }
            }
        })
    }
    // $(document).on('keyup', '.slc_material_cuestionario', function (e) {
    // 	var value = $(this).val();
    // 	console.log(value);
    // })
    $(document).on('click', '#btn_nuevo_accesorio', function(e) {
        var dts = $("#body_materiales_cuestionario tr").last();
        var input = $(dts).find('td');
        var contentEditable = $(input).eq(0);
        // console.log($(input).eq(0).children().length);
        var equipo = $(input).eq(0).children().length > 0 ? $(input).eq(0).children(0).val().trim().toUpperCase() : $(input).eq(0).text().trim().toUpperCase();
        // var descripcion = $(input).eq(1).text().trim().toUpperCase();
        var cantidad = $(input).eq(1).text().trim();
        var unidad_medida = $(input).eq(2).children(0).val().trim().toUpperCase();
        if (equipo == "") {
            toastr.info("Por favor ingrese nombre del Producto/ Material/ Accesorio a registrar", "INGRESAR NOMBRE DE EQUIPO/ MATERIAL/ ACCESORIO !");
            $(input).eq(0).children(0).focus();
        }
        // else if ( descripcion == "" ) {
        // 	toastr.info("Por favor ingrese descripción del Producto/ Material/ Accesorio a registrar","INGRESAR DESCRIPCIÓN DE EQUIPO/ MATERIAL/ ACCESORIO !");
        // 	$(input).eq(1).focus();
        // }
        else if (cantidad <= 0) {
            toastr.info("Por favor ingrese una cantidad válida del Producto/ Material/ Accesorio a registrar", "INGRESAR CANTIDAD DE EQUIPO/ MATERIAL/ ACCESORIO !");
            $(input).eq(1).focus();
        } else if (unidad_medida == "") {
            toastr.info("Por favor seleccione unidad de medida del Producto/ Material/ Accesorio a registrar", "SELECCIONAR UNIDAD MEDIDA DE EQUIPO/ MATERIAL/ ACCESORIO !");
            $(input).eq(2).children(0).focus();
        } else {
            validarMaterialBD(equipo, function(data) {
                // console.log(data);
                if (data.success == true) {
                    contentEditable.text(equipo);
                    $("#body_materiales_cuestionario").append(`
							<tr>
		                        <td class="p-0 px-1 align-middle">
		                            <select class="form-control slc_material_cuestionario input_sin_radius" id=""></select>
		                        </td>
		                        <td contenteditable maxlength="8" class=" p-1 text-center">1</td>
		                        <td class="p-0 text-center">
		                            <select class="form-control slc_um_cuestionario h-100 input_sin_radius"></select>
		                        </td>
		                        <td class="align-middle p-0 text-center"><a href="#" class="button btn_remove_material"><span class="fa fa-close"></span></a></td>
		                    </tr>`);
                    $('.slc_um_cuestionario').each(function() {
                        if ($(this).val() == null || $(this).val().trim() == "") {
                            cargarUnidadMedida(this);
                        }
                    })
                    $('.slc_material_cuestionario').each(function() {
                        if ($(this).val() == null || $(this).val().trim() == "") {
                            autocompleteMaterialesAccesorios(this);
                        }
                    })
                } else {
                    toastr.info("Producto a registrar no existe, por favor seleccione un producto/accesorio de la lista", "SELECCIONAR EQUIPO / ACCESORIO DE LISTA !");
                    contentEditable.children(0).focus();
                }
            })
        }
        e.preventDefault();
    })
    $(document).on('click', '.btn_remove_material', function(e) {

        var items_materiales = $("#body_materiales_cuestionario tr").length;
        var id_item = $(this).parents('tr').attr("id") == undefined ? "" : $(this).parents('tr').attr("id");
        console.log(id_item);
        
        if (items_materiales > 1) {
            $(this).closest("tr").remove();
        } 
        else {
            $(this).closest("tr").remove();
            $("#body_materiales_cuestionario").append(`<tr>
		                <td class="p-0 px-1 align-middle">
		                     <select class="form-control slc_material_cuestionario input_sin_radius" id=""></select>
		                </td>
		                <td contenteditable maxlength="8" class=" p-1 text-center">1</td>
		                <td class="p-0 text-center">
		                    <select class="form-control slc_um_cuestionario h-100 input_sin_radius"></select>
		                </td>
		                <td class="align-middle p-0 text-center"><a href="#" class="button btn_remove_material"><span class="fa fa-close"></span></a></td>
		            </tr>`);
            autocompleteMaterialesAccesorios('.slc_material_cuestionario');
            cargarUnidadMedida('.slc_um_cuestionario');
        }
        if (id_item.trim() !== "") {
            eliminar_item_detalle(id_item);
        }
        e.preventDefault();
    })

    $(document).on('click', '#btn_postergar_asistencia_cu', function() {
        
        var observaciones = $("#observaciones_computo").val().trim().toUpperCase();
        $("#observaciones_computo").css("background", "#FFF");
        if (observaciones == "") {
            toastr.info("Por favor ingrese justificación de postergación de la Asistencia", "INGRESAR JUSTIFICACIÓN DE POSTERGACIÓN !");
            $("#observaciones_computo").focus();
            $("#observaciones_computo").css("background", "#E8F0FE");
        } else {
            $("#modal_postergar_nota").modal("show");
        }
    })

    $(document).on('click', '#btn_guardar_accesorio', function() {
        var items_materiales = $("#body_materiales_cuestionario tr").length;
        console.log(items_materiales)
    })

    $(document).on('click', '#btn_imprimir_cuestionario', function() {
        var id_nota = $('#id_nota_referencia').attr("data");
        if (id_nota == undefined || id_nota == "") {
            swal({
                type: 'info',
                title: "Información",
                text: "No hay Datos para imprimir !",
                showConfirmButton: false,
                allowOutsideClick: true
            })
        } else {
            verificarDatosExistentes(id_nota, function(dt) {
                if (dt.success == true) {
                    $.redirectPost('../cuestionario/imprimir-toma-pedido.php', {
                        'id_tarea': dt.id_tarea
                    }, '_blank');
                } else if (dt.success == 2) {
                    swal({
                        type: 'info',
                        title: "Información",
                        text: "No hay Datos para imprimir !",
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                } else if (dt.success == false) {
                    swal({
                        type: 'error',
                        title: "Error",
                        text: dt.mensaje,
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                }
            })
        }
    })
    $(document).on('click', '#btn_inicio_cuestionario', function() {
        var pagina = obtenerPagina("paginationCuestionario");
        $.get("../cuestionario/cuestionario-general-form.php", function(html) {
            $("#datos").fadeOut('fast', function() {
                $("#datos").fadeIn('fast').html(html);
                pagination_tabla_cuestionario(pagina);
            })
        })
    })
    $(document).on('click', '#btn_imprimir_cuestionario_form', function() {
        var id_cuestionario_print = $('#id_cuestionario_bd').val().trim();
        if (id_cuestionario_print == undefined || id_cuestionario_print == "") {
            swal({
                type: 'info',
                title: "Información",
                text: "No hay Datos para imprimir !",
                showConfirmButton: false,
                allowOutsideClick: true
            })
        } else {
            $.post("../cuestionario/consulta-detalle-cuestionario.php", {
                id_cuestionario_print
            }, function(respuesta) {
                if (checkJSON(respuesta)) {
                    var dt = JSON.parse(respuesta);
                    // console.log(dt);
                    if (dt.success == true) {
                        $.redirectPost('../cuestionario/imprimir-toma-pedido.php', {
                            'id_tarea': dt.datos.id_tarea
                        }, '_blank');
                    } else {
                        swal({
                            type: 'error',
                            title: "Error",
                            text: dt.mensaje,
                            showConfirmButton: false,
                            allowOutsideClick: true
                        })
                    }
                } else {
                    console.log(respuesta);
                }
            })
        }
    })

    $(document).on('click', '#btn_guardar_material_cu', function(e) {

        var nombre_material = "MATERIALES/ACCESORIOS";
        var descripcion = $('#text_descripcion_material_form').val().trim().toUpperCase();
        var precio = $('#text_precio_material_form').val().trim() == "" ? 0 : $('#text_precio_material_form').val().trim();
        
        const datos = {
            nombre_material: nombre_material,
            descripcion: descripcion,
            id_material: "",
            precio:precio
        };

        if (descripcion == "") {

            toastr.info("Por favor ingrese descripción del Producto/ Material/ Accesorio a registrar", "INGRESAR DESCRIPCIÓN DE EQUIPO/ MATERIAL/ ACCESORIO !");
            $("#text_descripcion_material_form").focus();

        } 
        else {

            $.post("../cuestionario/guardar-material-cuestionario.php", datos, function(respuesta) {
                
                if (checkJSON(respuesta)) {

                    var datos = JSON.parse(respuesta);

                    if (datos.success == true) {

                        $('#text_descripcion_material_form').val("");
                        var pagina = obtenerPagina("paginationAccesoriosCuestionario");
                        pagination_tabla_materiales(pagina);
                        
                        swal({
                            type: 'success', title: datos.title, text: datos.mensaje,
                            showConfirmButton: false, allowOutsideClick: true,
                            timer: 1500
                        })
                    }
                    else if (datos.success == 2) {
                        swal({
                            type: 'info', title: datos.mensaje,
                            text: datos.mensaje, showConfirmButton: false,
                            allowOutsideClick: true
                        })
                    }
                    else {
                        swal({
                            type: 'error', title: datos.mensaje,
                            text: datos.mensaje, showConfirmButton: false,
                            allowOutsideClick: true
                        })
                    }
                } 
                else {
                    console.log(respuesta);
                }
            })
        }
        e.preventDefault();
    })

    $(document).on("click", ".btn_eliminar_cuestionario", function(e) {
        var id_eliminar = $(this).parents("tr").attr("id");
        swal({
            title: "Desea eliminar el registro Seleccionado",
            text: "No podrás  deshacer este paso...",
            type: "info",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            cancelButtonText: "Cancelar",
            confirmButtonText: "Aceptar",
            closeOnConfirm: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.post('../cuestionario/consulta-detalle-cuestionario.php', {
                    id_eliminar
                }, function(respuesta) {
                    if (checkJSON(respuesta)) {
                        var datos = JSON.parse(respuesta);
                        var pagina = obtenerPagina("paginationCuestionario");
                        if (datos.success == true) {
                            swal({
                                type: 'success',
                                title: "Eliminado",
                                text: datos.mensaje,
                                showConfirmButton: false,
                                allowOutsideClick: true,
                                timer: 1500
                            })
                            pagination_tabla_cuestionario(pagina);
                        } else {
                            swal({
                                type: 'error',
                                title: "Mensaje",
                                text: datos.mensaje,
                                showConfirmButton: false,
                                allowOutsideClick: true,
                                timer: 1500
                            })
                        }
                    } else {
                        console.log(respuesta);
                    }
                })
            }
        })
        e.preventDefault();
    })
    $(document).on("click", ".btn_eliminar_dt_cuestionario", function(e) {
        var id_eliminar_dt = $(this).parents("tr").attr("id");
        var id_cuestionario = $("#id_cuestionario_bd").val().trim();
        swal({
            title: "Desea eliminar el registro Seleccionado",
            text: "No podrás  deshacer este paso...",
            type: "info",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            cancelButtonText: "Cancelar",
            confirmButtonText: "Aceptar",
            closeOnConfirm: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.post('../cuestionario/consulta-detalle-cuestionario.php', {
                    id_eliminar_dt
                }, function(respuesta) {
                    if (checkJSON(respuesta)) {
                        var datos = JSON.parse(respuesta);
                        if (datos.success == true) {
                            swal({
                                type: 'success',
                                title: "Eliminado",
                                text: datos.mensaje,
                                showConfirmButton: false,
                                allowOutsideClick: true,
                                timer: 1500
                            })
                            var id_usuario = $("#id_usuario_validado").val().trim();
                            $.post("../cuestionario/consulta-detalle-cuestionario.php", {
                                id_cuestionario,
                                id_usuario
                            }, function(respuesta) {
                                if (checkJSON(respuesta)) {
                                    var datos = JSON.parse(respuesta);
                                    if (datos.success == true) {
                                        $("#body_detalle_cuestionario").html(datos.tabla);
                                    } else {
                                        swal({
                                            type: 'error',
                                            title: "Mensaje",
                                            text: datos.mensaje,
                                            showConfirmButton: false,
                                            allowOutsideClick: true
                                        })
                                    }
                                } else {
                                    console.log(respuesta);
                                }
                            })
                        } else {
                            swal({
                                type: 'error',
                                title: "Mensaje",
                                text: datos.mensaje,
                                showConfirmButton: false,
                                allowOutsideClick: true,
                                timer: 1500
                            })
                        }
                    } else {
                        console.log(respuesta);
                    }
                })
            }
        })
        e.preventDefault();
    })

    $(document).on("click", ".btn_edit_material_cu", function(e) {
       
        $(this).parents("td").find(".btn_update_editable, .btn_cancel_editable").css('display', 'inline-block')
        $(this).parents("tr").find("td").eq(0).attr("contentEditable", true);
        $(this).parents("tr").find("td").eq(1).attr("contentEditable", true);
        $(this).parents("tr").find("td").eq(0).focus();
        $(this).css("display", "none");
        e.preventDefault();

    })

    $(document).on("click", ".btn_cancel_material_cu", function(e) {
       
        $(this).parents("tr").find("td").eq(0).text($(this).attr("data1"));
        $(this).parents("tr").find("td").eq(1).text($(this).attr("data2"));
        $(this).parents("td").find(".btn_update_editable, .btn_cancel_editable").css('display', 'none');
        $(this).parents("td").find(".btn_edit_editable").css('display', 'inline-block');
        $(this).parents("tr").find("td").eq(0).attr("contentEditable", false);
        $(this).parents("tr").find("td").eq(1).attr("contentEditable", false);
        e.preventDefault();

    })

    $(document).on("click", ".btn_update_material_cu", function(e) {
        
        var id_material = $(this).parents("tr").attr("id");
        var descripcion = $(this).parents("tr").find("td").eq(0).text().trim().toUpperCase();
        var precio = $(this).parents("tr").find("td").eq(1).text().trim().toUpperCase();
        
        const datos = {
            id_material: id_material,
            nombre_material: "MATERIALES/ACCESORIOS",
            descripcion: descripcion,
            precio : precio
        };

        // console.log(id_material)
        if (descripcion == "") {

            toastr.info("Por favor ingrese descripción del material y/o accesorio", "INGRESAR DESCRIPCIÓN MATERIAL / ACCESORIO !");
            $(this).parents("tr").find("td").eq(0).focus();

        }
        else {
            
            $.post("../cuestionario/guardar-material-cuestionario.php", datos, function(respuesta) {
                
                if (checkJSON(respuesta)) {
                    
                    var pagina = obtenerPagina("paginationAccesoriosCuestionario");
                    var datos = JSON.parse(respuesta);
                    // console.log(datos);

                    if (datos.success == true) {

                        pagination_tabla_materiales(pagina);

                        swal({
                            type: 'success', title: datos.title, text: datos.mensaje,
                            showConfirmButton: false, allowOutsideClick: true,                            timer: 1500
                        })
                    } 
                    else if (datos.success == 2) {

                        toastr.info("Ya existe un registro con el mismo nombre en la tabla CATEGORIA_NOTA");
                        pagination_tabla_materiales(pagina);
                        // $(this).parents("tr").find("td").eq(1).attr("contentEditable", false);
                    } 
                    else {
                        swal({
                            type: 'error', title: "Error", text: datos.mensaje, 
                            showConfirmButton: false, allowOutsideClick: true
                        })
                    }
                } 
                else {
                    console.log(respuesta);
                }
            })
        }
        e.preventDefault();
    })


    $(document).on("keyup", "#body_accesorios_cuestionario td:nth-child(2)", function(){

        $(this).text( $(this).text().replace(/[^0-9\.]+/g, ''));
        // console.log($(this).text())    

        var text = $(this).text();

        if ( text !== "" && isNaN(text)){

            text = (text.substr(0,1).replace(/[^0-9\.\-]/, '') + text.substr(1).replace(/[^0-9\.]/, ''));
            var raVal = text.split(".")

            if ( raVal.length > 2 )

                text = raVal[0] + "." + raVal.slice(1).join("");

            $(this).text(text);
        }

        $(this).focusEnd();

    })

    $(document).on('blur', '#body_accesorios_cuestionario td:nth-child(2)',function(){

        var text = $(this).text().trim();
        $(this).text( text == "" || text == "." || text == "-."  ? "0.00" : decimal(text,2));

    })

    const decimal = function(number,decimales){
        return new Intl.NumberFormat('es-PE', {style: 'decimal', minimumFractionDigits: decimales}).format(number);
    };

    $(document).on("click", ".btn_eliminar_material_cu", function(e) {
        var id_eliminar = $(this).parents("tr").attr("id");
        // console.log(id_material);
        swal({
            title: "Desea eliminar registro seleccionado ?",
            text: "No podrás deshacer este paso ...",
            type: "info",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            cancelButtonText: "Cancelar",
            confirmButtonText: "Eliminar",
            closeOnConfirm: false
        }, function(result) {
            if (result) {
                $.post("../cuestionario/guardar-material-cuestionario.php", {
                    id_eliminar
                }, function(respuesta) {
                    if (checkJSON(respuesta)) {
                        var datos = JSON.parse(respuesta);
                        if (datos.success == true) {
                            var pagina = obtenerPagina("paginationAccesoriosCuestionario");
                            pagination_tabla_materiales(pagina);
                            swal({
                                type: 'success', title: "Eliminado", text: datos.mensaje,
                                showConfirmButton: false, allowOutsideClick: true,
                                timer: 1200
                            })
                        } else {
                            swal({
                                type: 'error', title: "", text: datos.mensaje,
                                showConfirmButton: false, allowOutsideClick: true
                            })
                        }
                    } else {
                        console.log(respuesta);
                    }
                })
            }
        })
        e.preventDefault();
    })


    $(document).on('blur', '.detalle_item_cu', function() {

        var data = $(this).attr("data");
        var id = $(this).parents('tr').attr("id");
        var value = $(this).val().trim();
        var colum =  $(this).attr("columName");

        // var demo = { id_item: id, value: value, colum : colum };
        // console.log(demo);

        if (value!== data) {

            if (id == undefined || id == "") {
                console.log('No hay Id item');
            } 
            else {

                var datos = { id_item: id, value: value, colum : colum };

                $.post('../cuestionario/precio-item-cuestionario.php', datos, function(result) {
                    
                    if (checkJSON(result)) {

                        var dts = JSON.parse(result);
                        // console.log(dts);
                        
                        if (dts.success == true) {
                           
                            var id_usuario = $("#id_usuario_validado").val().trim();
                            var id_cuestionario = dts.id_cuestionario;
                            
                            if (id_cuestionario !== "") {
                                
                                $.post("../cuestionario/consulta-detalle-cuestionario.php", { id_cuestionario, id_usuario }, function(respuesta) {

                                    if (checkJSON(respuesta)) {
                                        
                                        var datos = JSON.parse(respuesta);
                                        
                                        if (datos.success == true) {

                                            $("#body_detalle_cuestionario").html(datos.tabla);
                                       
                                        } 
                                        else {
                                            swal({
                                                type: 'error', title: "Mensaje",                                                text: datos.mensaje,
                                                showConfirmButton: false, allowOutsideClick: true
                                            })
                                        }
                                    } 
                                    else {
                                        console.log(respuesta);
                                    }
                                })
                            }
                        } 
                        else {
                            swal({
                                type: 'info', title: "Respuesta", text: datos.mensaje, 
                                showConfirmButton: true, allowOutsideClick: true
                            })
                        }
                    } 
                    else {
                        console.log(result)
                    }
                })
            }
        }
    })


    $(document).on('click', '.btn_to_producto_dt', function() {

        var id_detalle = $(this).parents('tr').attr("id");

        if (id_detalle!== "") {

            update_type_equipo_cuestionario("PRODUCTOS", "PROD", id_detalle );
        }
    })

    $(document).on('click', '.btn_to_accesorio_dt', function() {

        var id_detalle = $(this).parents('tr').attr("id");
        
        if (id_detalle!== "") {

            update_type_equipo_cuestionario("MATERIALES/ACCESORIOS", "OTROS", id_detalle );
        }
    })

    function update_type_equipo_cuestionario(equipo, codigo_update, id_detalle) {

        $.post('../cuestionario/precio-item-cuestionario.php', { equipo, codigo_update, id_detalle }, function(result) {
                    
            if (checkJSON(result)) {

                var dts = JSON.parse(result);
                                        
                if (dts.success == true) {
                       
                    var id_usuario = $("#id_usuario_validado").val().trim();
                    var id_cuestionario = dts.id_cuestionario;
                        
                    if (id_cuestionario !== "") {
                            
                        $.post("../cuestionario/consulta-detalle-cuestionario.php", { id_cuestionario, id_usuario }, function(respuesta) {

                            if (checkJSON(respuesta)) {
                                    
                                var datos = JSON.parse(respuesta);
                                // console.log(datos);
                                    
                                if (datos.success == true) {

                                    $("#body_detalle_cuestionario").html(datos.tabla);
                                   
                                } 
                                else {
                                    swal({
                                        type: 'error', title: "Mensaje",                                                text: datos.mensaje,
                                        showConfirmButton: false, allowOutsideClick: true
                                    })
                                }
                            } 
                            else {
                                console.log(respuesta);
                            }
                        })
                    }
                } 
                else {
                    swal({
                        type: 'info', title: "Respuesta", text: datos.mensaje, 
                        showConfirmButton: true, allowOutsideClick: true
                    })
                }
            } 
            else {
                 console.log(result)
            }
        })
    }


    $(document).on("click", "#btn_confirmar_cotizacion", function(e) {
        // var instalacion = $("#text_instalacion_cotizacion").val().trim().toUpperCase();
        // var costoStr = $("#text_total_cotizacion").val().trim();
        var ofertas = $("#text_ofertas_cotizacion").val().trim().toUpperCase();
        var modalidad = $("#slc_modalidad_cotizacion").val().trim();
        var garantia = $("#text_garantia_cotizacion").val().trim().toUpperCase();
        var validez = $("#text_validez_cotizacion").val().trim().toUpperCase();

        var id_cuestionario = $("#id_cuestionario_cotizar").val().trim();
        // var costo = costoStr.replace(/,/g, '');
        // var costoDecimal = costo.replace("S/", "").trim();
        const datos = {
            id_cuestionario: id_cuestionario,
            ofertas: ofertas,
            modalidad: modalidad,
            garantia: garantia,
            validez: validez,
            estado: 'REALIZADO'
        }
        $.post("../cuestionario/cotizar-cuestionario.php", datos, function(respuesta) {
            
            if (checkJSON(respuesta)) {

                var datos = JSON.parse(respuesta);

                if (datos.success == true) {

                        $("#contenedor_postergar_nota :input").val("");
                        $("#modal_cotizar_cuestionario").modal("hide");
                        
                        swal({
                            type: 'success', title: "Datos registrados correctamente",
                            text: datos.mensaje, showConfirmButton: false,
                            allowOutsideClick: true, timer: 1500
                        })

                        setTimeout(function() {

                            $.redirectPost('../cuestionario/imprimir-toma-pedido.php', {
                                'id_tarea': id_cuestionario
                            }, '_blank');
                        }, 1250)
                    } 
                    else {

                        $("#modal_cotizar_cuestionario").modal("hide");
                        
                        swal({
                            type: 'error', title: "Error",
                            text: datos.mensaje, showConfirmButton: false, allowOutsideClick: true
                        })
                    }
                } 
                else {
                    console.log(respuesta);
                }
            })
        // }
        e.preventDefault();
    })

    function verificarDatosExistentes(id_nota, callbak) {
        $.post('../cuestionario/consulta-datos-nota.php', {id_nota}, function(respuesta) {
            if (checkJSON(respuesta)) {
                // console.log(respuesta);
                var dts = JSON.parse(respuesta);
                // console.log(dts);
                callbak(dts);
            } else {
                console.log(respuesta);
            }
        })
    }
    var checkJSON = function(m) {
        if (typeof m == 'object') {
            try {
                m = JSON.stringify(m);
            } catch (err) {
                return false;
            }
        }
        if (typeof m == 'string') {
            try {
                m = JSON.parse(m);
            } catch (err) {
                return false;
            }
        }
        if (typeof m != 'object') {
            return false;
        }
        return true;
    };

    function obtenerPagina(idElement) {
        var pagina = 1;
        $('#' + idElement + ' li').each(function() {
            if ($(this).hasClass('active')) {
                pagina = $(this).text()
            }
        })
        return pagina;
    }

    function pagination_tabla_materiales(partida) {
        $.post('../cuestionario/consulta-materiales-accesorios.php', {
            partida
        }, function(respuesta) {
            if (checkJSON(respuesta)) {
                var dts = JSON.parse(respuesta);
                if (dts.success == true) {
                    // console.log(dts);
                    $("#body_accesorios_cuestionario").html(dts.tabla);
                    $("#paginationAccesoriosCuestionario").html(dts.lista);
                } else {
                    swal({
                        type: 'error',
                        title: "Error",
                        text: dts.mensaje,
                        showConfirmButton: false,
                        allowOutsideClick: true
                    })
                }
            } else {
                console.log(respuesta);
            }
        })
    }

    function pagination_tabla_cuestionario(partida) {

        $.post('../cuestionario/paginacion-cuestionario.php', { partida }, function(respuesta) {
            
            if (checkJSON(respuesta)) {

                var dts = JSON.parse(respuesta);

                if (dts.success == true) {
                    $("#paginationCuestionario").html(dts.lista);
                    $("#tabla_body_cuestionario").html(dts.tabla);
                } 
                else {
                    swal({
                        type: 'error', title: "Error",
                        text: dts.mensaje, showConfirmButton: false,
                        allowOutsideClick: true
                    })
                }
            } 
            else {
                console.log(respuesta);
            }
        })
    }
    $(document).on("blur", ".slc_material_cuestionario", function() {
        
        if ($(this).val().trim() == "") {
            $(this).parents("tr").find("td").eq(1).text("");
            $(this).parents("tr").attr("precio", "");
        }
        // console.log($(this).parents("tr"));
    })

    function autocompleteMaterialesAccesorios(select) {
        
        $.post('../cuestionario/consulta-materiales-accesorios.php', { autocomplete: true }, function(respuesta) {
            
            if (checkJSON(respuesta)) {

                var dts = JSON.parse(respuesta);

                if (dts.success == true) {
                    // console.log(dts);
                    $(select).html(dts.options);
                    $(select).editableSelect({
                        effects: 'slide'
                    }).on('select.editable-select', function(e, li) {
                        $(this).val(li.attr("value"));
                        // console.log(li.attr("precio"));
                        li.parents('tr').attr("precio", li.attr("precio"));
                        // $(this).attr("validate", true);
                        // console.log($(this).val())
                        // li.parents('tr').find('td').eq(1).text(li.attr("data"));
                    });
                } 
                else {
                    swal({
                        type: 'error', title: "Error", text: dts.mensaje, 
                        showConfirmButton: false, allowOutsideClick: true
                    })
                }
            } 
            else {
                console.log(respuesta);
            }
        })
    }
})