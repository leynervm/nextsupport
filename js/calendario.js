$(document).ready(function(){

    clearInterval(validar_eventos);
    validar_eventos = setInterval(hay_eventos_hoy, 2000);

    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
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


    $("#mis_notas_next").click(function (e) {

        $(this).parents('.subMenu_features').toggle();
        var date = new Date();
        var month = (date.getMonth()+1);
        var year = date.getFullYear();
        var fecha = year +"-"+ month + "-" +  date.getDate();
        var segundos = date.getSeconds();
        var validar_eventos;

        $.get("../calendario/calendario.php", function ( html ) {

             $("#datos").fadeOut('fast', function () {

                $("#datos").fadeIn('fast').html(html);
                $(".right-button").click({date: date}, prev_year);
                $(".left-button").click({date: date}, next_year);

                $(".left-button-month").attr("date", date);
                $(".right-button-month").attr("date", date);

                pintar_fechas( month , year, function (data){
        
                    var day_events = data.respuesta;
                    mostrar_eventos( fecha );  
                    init_calendar( date, day_events );
                    askNotificationPermission();
                    cargar_slc_categoria_nota();
                    cargar_slc_usuarios_nota();


                    $('.marquee').marquee({
                        pauseOnHover: true,
                        duration: 10000,
                        duplicated: true
                     });
                });

                $('#fecha_nota').datepicker({
                    setDate: new Date(),
                    changeMonth: true,
                    changeYear: true,
                    showOn: "both",
                    closeText: 'Cerrar',
                    currentText: 'Hoy',
                      buttonText: "<i class='fa fa-calendar pl-2'></i>",
                    firstDay: 1,
                    minDate: 0,
                    showOn: "both",
                    showButtonPanel: true,
                    dateFormat: "dd-mm-yy",  
                    monthNames: ['ENERO', 'FEBRERO', 'MARZO',
                    'ABRIL', 'MAYO', 'JUNIO',
                    'JULIO', 'AGOSTO', 'SEPTIEMBRE',
                    'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
                    monthNamesShort: ['ENERO', 'FEBRERO', 'MARZO',
                    'ABRIL', 'MAYO', 'JUNIO',
                    'JULIO', 'AGOSTO', 'SEPTIEMBRE',
                    'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE']     
                });
    
                $("#fecha_nota").datepicker("setDate",new Date());
    
                $('#fecha_nota_postergar').datepicker({
                    setDate: new Date(),
                    changeMonth: true,
                    changeYear: true,
                    showOn: "both",
                    closeText: 'Cerrar',
                    currentText: 'Hoy',
                      buttonText: "<i class='fa fa-calendar pl-2' id='icono_btn_fecha_vista'></i>",
                    firstDay: 1,
                    minDate: 0,
                    showOn: "both",
                    showButtonPanel: true,
                    dateFormat: "dd-mm-yy",  
                    monthNames: ['ENERO', 'FEBRERO', 'MARZO',
                    'ABRIL', 'MAYO', 'JUNIO',
                    'JULIO', 'AGOSTO', 'SEPTIEMBRE',
                    'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'],
                    monthNamesShort: ['ENERO', 'FEBRERO', 'MARZO',
                    'ABRIL', 'MAYO', 'JUNIO',
                    'JULIO', 'AGOSTO', 'SEPTIEMBRE',
                    'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'] 
                });
    
                $('#hora_nota').clockpicker({
                    placement: 'bottom',
                    align: 'left',
                    autoclose: true,
                    'default': 'now',
                    // twelvehour: true,
                });

                $('#hora_nota_postergar').clockpicker({
                    placement: 'bottom',
                    align: 'left',
                    autoclose: true,
                });

            })

            // $("#datos").html(html).fadeIn('fast', function () {

            // });
        })
    })


   

    function validar_eventos() {
        validar_eventos = setInterval(hay_eventos_hoy, 2000);
    }


    function hay_eventos_hoy () {

        var date = new Date();
        var segundos = date.getSeconds();
        console.log(segundos);

        if ( segundos < 2 ) {

            var id_usuario = $("#id_usuario_validado").val().trim();

            $.post("../calendario/listar_eventos.php", { events_general_hoy : null, id_usuario }, function(rpta){

                if (checkJSON(rpta)) {

                    var datos = JSON.parse(rpta);
                    // console.log( datos);

                    if ( datos.success == true ) {

                        if ( datos.eventos_pendientes > 0) {
                        
                            comprobarEventos();
                       
                        }
                        else {
                            
                            if ( datos.eventos_minuto_anterior > 0 ) {

                                mostrar_eventos( datos.date );

                            }

                            clearInterval(validar_eventos);
    
                        }

                    }
                    else {
                        console.log(datos.mensaje);
                    }
                }
                else {
                    console.log(rpta);
                }
            })
        }

    }

    

    $(document).on('click', '#icono_btn_hora', function(e) {  
    
        e.stopPropagation();
        $('#hora_nota').focus();
        
    })
       
    $(document).on('click', '#icono_btn_hora_postergar', function(e) {  

        e.stopPropagation();
        $('#hora_nota_postergar').focus();
        
    })


    $(document).on("click", ".right-button-month", function(e) {

        var dateNext = $(this).attr("date");
        dateNext = new Date(dateNext);
        
        var year = dateNext.getFullYear();
        var month = dateNext.getMonth()+1;
        var day = dateNext.getDate();
        
        var meses = ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio",
        "Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        
        var new_mes = dateNext.getMonth()+1;
        new_mes = new_mes > 11 ? 0 : new_mes;
        $(".mes").html(meses[new_mes]);

        month = month > 11 ? 1 : parseFloat(month)+1;
        var dt = year + "-" + month + "-" + day;
        
        $(this).attr("date", new Date (dt));
        $(".left-button-month").attr("date", new Date (dt));
        var new_dt = new Date( $(this).attr("date"));

        pintar_fechas( new_dt.getMonth()+1 , year, function (data){
            
            var day_events = data.respuesta;
            init_calendar( new_dt , day_events );

        })

    })

    $(document).on("click", ".left-button-month", function(e) {

        var date = $(this).attr("date");
        date = new Date(date);
 
        var year = date.getFullYear();
        var month = date.getMonth();
        var day = date.getDate();
        
        var meses = ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio",
        "Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        
        var new_mes = date.getMonth()-1;
        new_mes = new_mes < 0 ? 11 : new_mes;
        $(".mes").html(meses[new_mes]);

        var month = month < 1 ? 12 : month;
        var dt = year + "-" + month +"-" + day;
    
        $(this).attr("date", new Date (dt));
        $(".right-button-month").attr("date", new Date (dt));
        var new_dt = new Date( $(this).attr("date"));

        pintar_fechas( new_dt.getMonth()+1 , year, function (data){
            
            var day_events = data.respuesta;
            init_calendar( new_dt , day_events );

        })
   
    })


    

    // Initialize the calendar by appending the HTML dates
    function init_calendar( date , day_events) {

        var j = 0;
        const months = ["January", "February", "March", "April", "May", "June", "July",
        "August", "September", "October", "November", "December" ];

        $(".tbody").empty();
        var calendar_days = $(".tbody");
        var month = date.getMonth();
        var year = date.getFullYear();
        var meses = ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        var day_count = days_in_month(month, year);
        var row = $("<tr class='table-row'></tr>");
        var today = date.getDate();
        $(".year").text(year);
        $(".mes").text(meses[month]);

        // Set date to 1 to find the first day of the month
        date.setDate(1);
        var first_day = date.getDay();
        // 35+firstDay is the number of date elements to be added to the dates table
        // 35 is from (7 days in a week) * (up to 5 rows of dates in a month)
        for ( var i=0; i < 35+first_day ; i++ ) {
            // Since some of the elements will be blank, 
            // need to calculate actual date from index
            var day = i-first_day+1;
            // If it is a sunday, make a new row
            if(i%7===0) {
                calendar_days.append(row);
                row = $("<tr class='table-row'></tr>");
            }
            // if current index isn't a day in this month, make it blank
            if (i < first_day || day > day_count) {

                var curr_date = $("<td class='table-date nil'>"+"</td>");
                row.append(curr_date);

            }
            else {

                var fecha = (year+"-"+(month+1)+"-"+ day);
                var curr_date = $("<td date='"+ fecha +"' class='table-date btn_date'>"+day+"</td>");
                
                if (today===day && $(".active-date").length===0) {
                    curr_date.addClass("active-date");
                }

                if ( day_events.length > 0) {
                    if ( day_events[j]["day"] == day ) {
                       
                        curr_date.addClass("event-date");

                        if ( j < day_events.length-1 ) {
                            j++;
    
                        }
                    }
                }

                // Set onClick handler for clicking a date
                // curr_date.click({month: months[month], day:day}, date_click);
                row.append(curr_date);

            }
        }
        // Append the last row and set the current year    
        calendar_days.append(row);
    
    }
    // Get the number of days in a given month/year
    function days_in_month(month, year) {

        var monthStart = new Date(year, month, 1);
        var monthEnd = new Date(year, month + 1, 1);
        return (monthEnd - monthStart) / (1000 * 60 * 60 * 24);    

    }

    $(document).on("click", ".btn_date", function(e) {

        $(".active-date").removeClass("active-date");
        $(this).addClass("active-date");
        var date =  $(this).attr("date");
        mostrar_eventos( date);

    })

    // Event handler for when a date is clicked
    function date_click(event) {

        $(".active-date").removeClass("active-date");
        $(this).addClass("active-date");

        var fecha_date_click = new Date(event.data.day + ' ' + event.data.month + ' ' + $("#label").text());
        mostrar_eventos( fecha_date_click);

    };

    // Event handler for when the year right-button is clicked
    function next_year(event) {

        var date = event.data.date; 
        var new_year = date.getFullYear()+1;
        $("year").html(new_year);
        date.setFullYear(new_year);
       
        pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
            
            var day_events = data.respuesta;
            init_calendar( date , day_events );

        })
    }

    // Event handler for when the year left-button is clicked
    function prev_year(event) {

        var date = event.data.date;
        var new_year = date.getFullYear()-1;
        $("year").html(new_year);
        date.setFullYear(new_year);

        pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
            
            var day_events = data.respuesta;
            init_calendar( date , day_events );

        })  
    }

    var checkJSON = function(m) {

        if (typeof m == 'object') {

            try{
                m = JSON.stringify(m);
            }
            catch(err) {
                return false;
            }
        }

        if (typeof m == 'string') {

            try{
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

    };

    function comprobarEventos() {

        var id_usuario = $("#id_usuario_validado").val().trim();

        $.post("../calendario/listar_eventos.php", {timestamp:null, id_usuario}, function(rpta){

            if (checkJSON(rpta)) {

                var eventos = JSON.parse(rpta);

                if ( eventos.length > 0) {

                    // console.log( eventos);
                    // console.log("HAY EVENTOS PARA AHORA LENG : " + eventos.length );
                    
                    for ( i = 0 ; i < eventos.length ; i++ ) {

                        var repetir_notif = eventos[i].repetir_alerta;
                        var titulo = eventos[i].categoria;
                        var descripcion = eventos[i].descripcion;
                        var fechaDesc = eventos[i].hora_mostrar; 

                        if ( repetir_notif!== undefined ) {

                            // console.log(repetir_notif);

                            if (Notification.permission === 'granted') {

                                for ( j = 0 ; j < repetir_notif ; j++ ) {

                                    Push.create("NEXT TECHNOLOGIES - " + titulo, {
                                        body: descripcion + " A HORAS " + fechaDesc ,
                                        icon: "../img/imagotipo.ico",
                                        onClick: function () {
                                            window.focus();
                                            this.close();
                                        }
                                    });
                                    
                                }
                            }

                            fecha_nueva_notificacion( eventos[i].id_nota );
                        }
                    }

                    mostrar_eventos( eventos[0].fecha );

                }
            }
        })
    }

    
    function pintar_fechas( mes_event, year_event, callback ) {

        var id_usuario = $("#id_usuario_validado").val().trim();

        $.post("../calendario/listar_eventos.php", {mes_event, year_event, id_usuario}, function(rpta){

            if ( checkJSON (rpta)) {

                var dts = JSON.parse(rpta);

                if (dts.success == true) {
                    
                    callback(dts);
                    
                }
                else {

                    var array = [];
                    callback({success : false, respuesta : array});
                    swal({
                        type: 'error', title: "Error de consulta",	text: dts.mensaje, 
                        showConfirmButton: false, allowOutsideClick : true
                    })
                }
            }
            else {

                var array = [];
                callback({success : false, respuesta: array});
                console.log(rpta);
            }  
        })
    }

    function mostrar_eventos( fecha ){

        var id_usuario = $("#id_usuario_validado").val().trim();

        $.post("../calendario/listar_eventos.php", { fecha, id_usuario }, function( rpta ) {

            if ( checkJSON( rpta )) {

                var datos = JSON.parse(rpta);

                if ( datos.success == true) {

                    $("#sliderv").html(datos.respuesta);
                    // $("#slider_h").html(datos.respuesta);
                    // $('#slider_h .slider_section:last').insertBefore('#slider_h .slider_section:first');
                    // $('#slider_h').css('margin-left','-'+100+'%');
                    // $('#sliderv .slider_section:last').insertBefore('#sliderv .slider_section:first');
                    // $('#sliderv').css('margin-top','-'+100+'%');
                
                }
                else{
                
                    swal({
                        type: 'error', title: "Error de consulta",	text: datos.mensaje, 
                        showConfirmButton: false, allowOutsideClick : true
                    })
                }
            }
            else {
                console.log(rpta);
            }
           
        });
    }

    $(document).on("click", ".btn_editar_nota", function(e) {

        var id_nota_retornar = $(this).attr("id");

        $.post("../calendario/editar_evento.php", {id_nota_retornar}, function( rpta ){

            if ( checkJSON (rpta) ) {

                var datos = JSON.parse( rpta );
                // console.log(datos);
                if ( datos.success == true ) {

                    $(".contenedor_nota").show();
                    $(".contenedor_vista_nota").hide();

                    $("#btn_guardar_nota").hide();
                    $("#btn_actualizar_nota").show();

                    $("#id_nota_update").val(datos.id_nota);
                    $("#slc_categoria_nota").val(datos.categoria);
                    $("#slc_prioridad_nota").val(datos.prioridad);
                    $("#fecha_nota").val(datos.fecha);
                    $("#hora_nota").val(datos.hora);
                    $("#descripcion_nota").val(datos.descripcion);
                    $("#responsable_nota").val(datos.id_usuario);
                    $("#slc_notificacion_nota").val(datos.inicio_notificacion);
                    $("#slc_notificacion_nota").change();
                    $("#repetir_notificacion_nota").val(datos.repetir_alerta);
                    $("#slc_mostrar_nota_cada").val(datos.mostrar_alerta); 
                    $("#slc_estado_nota").val(datos.status);
                    $("#detalle_descripcion").val(datos.descripcion);
                    $("#detalle_dni_ruc").val(datos.dni_ruc);
                    $("#detalle_dni_ruc").keyup();
                    $("#detalle_cliente").val(datos.cliente);
                    $("#detalle_direccion").val(datos.direccion);
                    $("#detalle_referencia").val(datos.referencia);
                    $("#detalle_telf").val(datos.telefono);
                    $("#detalle_contacto").val(datos.contacto);
                    $("#detalle_celular").val(datos.telefono_contacto);
                    
                    moverForm();
                }
            }
            else {
                console.log(rpta);
            }
        })
        
        e.preventDefault();
        
    })

    $(document).on("click", "#btn_actualizar_nota", function(e) {

        var id_nota = $("#id_nota_update").val().trim();
        var categoria = $("#slc_categoria_nota").val().trim().toUpperCase(); 
        var prioridad = $("#slc_prioridad_nota").val().trim().toUpperCase();
        var fecha = $("#fecha_nota").val().trim();
        var hora = $("#hora_nota").val().trim();
        var descripcion = $("#descripcion_nota").val().trim().toUpperCase();
        var id_usuario = $("#responsable_nota").val().trim();
        var responsable = $("#responsable_nota option:selected").attr("data") == undefined ?
                            "" : $("#responsable_nota option:selected").attr("data").trim().toUpperCase();

        var notificarme_antes = $("#slc_notificacion_nota").val().trim();
        var repetir_notificacion = $("#repetir_notificacion_nota").val().trim();
        var mostrar_notificacion_cada = $("#slc_mostrar_nota_cada").val().trim();
        var estado = $("#slc_estado_nota").val().trim().toUpperCase();
        var dni_ruc = $("#detalle_dni_ruc").val().trim();
        var cliente = $("#detalle_cliente").val().trim().toUpperCase();
        var direccion = $("#detalle_direccion").val().trim().toUpperCase();
        var referencia = $("#detalle_referencia").val().trim().toUpperCase();
        var telefono = $("#detalle_telf").val().trim();
        var contacto = $("#detalle_contacto").val().trim().toUpperCase();
        var telefono_contacto = $("#detalle_celular").val().trim();
    
        var datos = {
            id_nota: id_nota,
            categoria: categoria,
            prioridad: prioridad,
            fecha: fecha,
            hora: hora,
            descripcion: descripcion,
            id_usuario: id_usuario,
            notificarme_antes: notificarme_antes,
            repetir_notificacion: repetir_notificacion,
            mostrar_notificacion_cada: mostrar_notificacion_cada, 
            estado: estado,
            dni_ruc : dni_ruc,
            cliente : cliente,
            direccion : direccion,
            referencia : referencia,
            telefono : telefono,
            contacto : contacto,
            telefono_contacto : telefono_contacto,
            responsable : responsable,
            usuario_logueado : $("#id_usuario_validado").val().trim()
        };
    
        if ( categoria == "" ) {
        
            toastr.info("Por favor seleccione categoria de la nota","SELECCIONAR CATEGORIA NOTA !");
            $("#slc_categoria_nota").focus();
        
        }
        else if ( prioridad == "" ) {
        
            toastr.info("Por favor seleccione prioridad de la nota","SELECCIONAR PRIORIDAD NOTA !");
            $("#slc_prioridad_nota").focus();
        
        }
        else if ( fecha == "" ) {
        
            toastr.info("Por favor seleccione fecha de nota a programar","SELECCIONAR FECHA PROGRAMADA NOTA !");
            $("#fecha_nota").focus();
        
        }
        else if ( hora == "" ) {
        
            toastr.info("Por favor ingrese hora de nota a programar","INGRESAR HORA PROGRAMADA NOTA !");
            $("#hora_nota").focus();
        
        }
        else if ( descripcion == "" ) {
        
            toastr.info("Por favor ingrese descripcion de la nota","INGRESAR DESCRIPCION / ATENCION A REALIZAR NOTA !");
            $("#descripcion_nota").focus();
        
        }
        else if ( responsable == "" ) {
        
            toastr.info("Por favor seleccione responsable a cargo de la nota","SELECCIONAR RESPONSABLE ASIGNADO NOTA !");
            $("#responsable_nota").focus();
        
        }
        else if ( notificarme_antes == "" ) {
        
            toastr.info("Por favor seleccione tiempo de notificacion que recibira antes de alcanzar la fecha programada de la nota","SELECCIONAR TIEMPO DE INICIO DE NOTIFICACION NOTA !");
            $("#slc_notificacion_nota").focus();
        
        }
        else if ( repetir_notificacion == "" ) {
        
            toastr.info("Por favor seleccione cuantas veces desea repetir la notificacion de la nota","SELECCIONAR REPETICION DE NOTIFICACION NOTA !");
            $("#repetir_notificacion_nota").focus();
        
        }
        else if ( mostrar_notificacion_cada == "" ) {
        
            toastr.info("Por favor seleccione el tiempo prolongado a mostrar notificacion de la nota","SELECCIONAR MOSTRAR CADA CIERTO TIEMPO NOTIFICACION NOTA !");
            $("#slc_mostrar_nota_cada").focus();
        
        }
        else if ( estado == "" ) {
        
            toastr.info("Por favor seleccione estado de la nota","SELECCIONAR ESTADO NOTA !");
            $("#slc_estado_nota").focus();
        
        }
        else {
            
            if (  validar_datos_cliente() ) {
                
                guardar_datos_nota( datos );
            
            }
        }

        e.preventDefault();
        
    })

    $(document).on("click", "#btn_guardar_nota", function(e) {
        
        var id_nota = $("#id_nota_update").val().trim();
        var categoria = $("#slc_categoria_nota").val().trim().toUpperCase(); 
        var prioridad = $("#slc_prioridad_nota").val().trim().toUpperCase();
        var fecha = $("#fecha_nota").val().trim();
        var hora = $("#hora_nota").val().trim();
        var descripcion = $("#descripcion_nota").val().trim().toUpperCase();
        var id_usuario = $("#responsable_nota").val().trim();
        var responsable = $("#responsable_nota option:selected").attr("data") == undefined ?
                            "" : $("#responsable_nota option:selected").attr("data").trim().toUpperCase();        

        var notificarme_antes = $("#slc_notificacion_nota").val().trim();
        var repetir_notificacion = $("#repetir_notificacion_nota").val().trim();
        var mostrar_notificacion_cada = $("#slc_mostrar_nota_cada").val().trim();
        var estado = $("#slc_estado_nota").val().trim().toUpperCase();
        var dni_ruc = $("#detalle_dni_ruc").val().trim();
        var cliente = $("#detalle_cliente").val().trim().toUpperCase();
        var direccion = $("#detalle_direccion").val().trim().toUpperCase();
        var referencia = $("#detalle_referencia").val().trim().toUpperCase();
        var telefono = $("#detalle_telf").val().trim();
        var contacto = $("#detalle_contacto").val().trim().toUpperCase();
        var telefono_contacto = $("#detalle_celular").val().trim();
        
        var datos = {
            id_nota: id_nota,
            categoria: categoria,
            prioridad: prioridad,
            fecha: fecha,
            hora: hora,
            descripcion: descripcion,
            id_usuario: id_usuario,
            notificarme_antes: notificarme_antes,
            repetir_notificacion: repetir_notificacion,
            mostrar_notificacion_cada: mostrar_notificacion_cada, 
            estado: estado,
            dni_ruc : dni_ruc,
            cliente : cliente,
            direccion : direccion,
            referencia : referencia,
            telefono : telefono,
            contacto : contacto,
            telefono_contacto : telefono_contacto,
            responsable : responsable,
            usuario_logueado : $("#id_usuario_validado").val().trim()
        };
    
        if ( categoria == "" ) {
        
            toastr.info("Por favor seleccione categoria de la nota","SELECCIONAR CATEGORIA NOTA !");
            $("#slc_categoria_nota").focus();
        
        }
        else if ( prioridad == "" ) {
        
            toastr.info("Por favor seleccione prioridad de la nota","SELECCIONAR PRIORIDAD NOTA !");
            $("#slc_prioridad_nota").focus();
        
        }
        else if ( fecha == "" ) {
        
            toastr.info("Por favor seleccione fecha de nota a programar","SELECCIONAR FECHA PROGRAMADA NOTA !");
            $("#fecha_nota").focus();
        
        }
        else if ( hora == "" ) {
        
            toastr.info("Por favor ingrese hora de nota a programar","INGRESAR HORA PROGRAMADA NOTA !");
            $("#hora_nota").focus();
        
        }
        else if ( descripcion == "" ) {
        
            toastr.info("Por favor ingrese descripcion de la nota","INGRESAR DESCRIPCION / ATENCION A REALIZAR NOTA !");
            $("#descripcion_nota").focus();
        
        }
        else if ( id_usuario == "" ) {
        
            toastr.info("Por favor seleccione responsable a cargo de la nota","SELECCIONAR RESPONSABLE ASIGNADO NOTA !");
            $("#responsable_nota").focus();
        
        }
        else if ( notificarme_antes == "" ) {
        
            toastr.info("Por favor seleccione tiempo de notificacion que recibira antes de alcanzar la fecha programada de la nota","SELECCIONAR TIEMPO DE INICIO DE NOTIFICACION NOTA !");
            $("#slc_notificacion_nota").focus();
        
        }
        else if ( repetir_notificacion == "" ) {
        
            toastr.info("Por favor seleccione cuantas veces desea repetir la notificacion de la nota","SELECCIONAR REPETICION DE NOTIFICACION NOTA !");
            $("#repetir_notificacion_nota").focus();
        
        }
        else if ( mostrar_notificacion_cada == "" ) {
        
            toastr.info("Por favor seleccione el tiempo prolongado a mostrar notificacion de la nota","SELECCIONAR MOSTRAR CADA CIERTO TIEMPO NOTIFICACION NOTA !");
            $("#slc_mostrar_nota_cada").focus();
        
        }
        else if ( estado == "" ) {
        
            toastr.info("Por favor seleccione estado de la nota","SELECCIONAR ESTADO NOTA !");
            $("#slc_estado_nota").focus();
        
        }
        else {
            
            if (  validar_datos_cliente() ) {
            
                guardar_datos_nota( datos );
            
            }
        }

        e.preventDefault();

    })

    function guardar_datos_nota( datos ) {

        // console.log( datos.id_nota );
        $.post("../calendario/guardar-nota.php", datos,  function ( respuesta ){

            if ( checkJSON(respuesta ) ) {

                var dts = JSON.parse(respuesta);

                if ( dts.success == true ) {
                    
                    swal({
                        type: 'success', title: dts.title,	text: dts.mensaje, 
                        showConfirmButton: false, allowOutsideClick : true, timer: 1500
                    })

                    $("#id_nota_update").val("");
                    var date = new Date( dts.date );
                    
                    mostrar_eventos( dts.date );

                    pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
            
                        var day_events = data.respuesta;
                        init_calendar( date , day_events );
                        $(".right-button-month, .left-button-month").attr("date", date);
            
                    })

                    setTimeout( function () {

                        retornarFormPrincipal();
                        clearInterval(validar_eventos);
                        validar_eventos = setInterval(hay_eventos_hoy, 2000);

                    }, 1550);

                }
                else {

                    swal({
                        type: 'error', title: "Error de consulta",	text: dts.mensaje, 
                        showConfirmButton: false, allowOutsideClick : true
                    })

                }
            }
            else {
                console.log(respuesta);
            }
        })
    }

    function validar_datos_cliente () {

        var continar = false ;

        var dni_ruc = $("#detalle_dni_ruc").val().trim();
        var cliente = $("#detalle_cliente").val().trim().toUpperCase();
        var direccion = $("#detalle_direccion").val().trim().toUpperCase();
        var referencia = $("#detalle_referencia").val().trim().toUpperCase();
        var telefono = $("#detalle_telf").val().trim();
        var contacto = $("#detalle_contacto").val().trim().toUpperCase();
        var telefono_contacto = $("#detalle_celular").val().trim();

        if ( dni_ruc == "" ) {
        
            continar = true;
        
        }
        else if ( dni_ruc.length == 8 ||  dni_ruc.length == 11  ) {
    
            if ( cliente == "" ) {
    
                 $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_cliente').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese nombres / razón social del cliente a realizar atención","INGRESAR NOMBRE/ RAZÓN SOCIAL CLIENTE !");
                
            }
            else if ( direccion == "" ) {
    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_direccion').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese dirección del cliente","INGRESAR DIRECCIÓN CLIENTE !");
    
            }
            else if ( telefono == "" ) {
    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_telf').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese teléfono/ celular del cliente","INGRESAR TELÉFONO/ CELULAR CLIENTE !");
    
            }
            else if ( telefono.length < 9 ) {
    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_telf').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos","INGRESAR TELÉFONO/ CELULAR CLIENTE VÁLIDO !");
    
            }
            else if ( dni_ruc.length == 11 && contacto == "" ) {
    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_contacto').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese nombres del contacto del cliente","INGRESAR NOMBRES CONTACTO CLIENTE !");
        
            }
            else if ( dni_ruc.length == 11 && telefono_contacto == "" ) {
                    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_celular').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese teléfono/ celular del contacto","INGRESAR TELÉFONO/ CELULAR CONTACTO !");
    
            }
            else if ( dni_ruc.length == 11 && telefono_contacto < 9 ) {
                    
                $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                    $('#detalle_celular').focus();
                });
                $("#modal_descripcion_nota").modal("show");
    
                toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos","INGRESAR TELÉFONO/ CELULAR CONTACTO VÁLIDO !");
        
            }
            else {
    
                continar = true;

            }
        }
        else {

            $("#modal_descripcion_nota").on('shown.bs.modal', function(){
                $('#detalle_dni_ruc').focus();
            });
            $("#modal_descripcion_nota").modal("show");
            
            toastr.info("Por favor ingrese documento de cliente válido","INGRESAR DOCUMENTO CLIENTE VÁLIDO !");

        }

        return continar;
    }

    $(document).on("click", ".btn_ver_detalle", function(e) {

        var id_nota_retornar = $(this).attr("id");

        $.post("../calendario/editar_evento.php", {id_nota_retornar}, function( rpta ){

            if ( checkJSON (rpta) ) {

                var datos = JSON.parse( rpta );
                // console.log(datos);
                if ( datos.success == true ) {

                    $("#btn_guardar_nota").hide();
                    $("#btn_actualizar_nota").hide();

                    $(".contenedor_nota").hide();
                    $(".contenedor_vista_nota").show();

                    $("#id_nota_postergar").val(datos.id_nota);
                    $("#id_nota_ver").val(datos.id_nota);
                    $("#lbl_categoria").text(datos.categoria);
                    $("#lbl_fecha").text(datos.fecha_mostrar);
                    $("#lbl_hora").text(datos.hora_mostrar);
                    $("#lbl_atencion").text(datos.descripcion);
                    $("#lbl_responsable").text(datos.responsable);
                    $("#detalle_descripcion").text(datos.descripcion);

                    $("#fecha_nota_postergar").val(datos.fecha);
                    $("#hora_nota_postergar").val(datos.hora);
                    $("#slc_notificacion_nota_postergar").val(datos.inicio_notificacion);
                    
                    if ( datos.dni_ruc == "" || datos.dni_ruc == null || datos.dni_ruc == undefined ) {
                       
                        $("#lbl_cliente").parents('.input_group_vista_nota').hide();
                        $("#lbl_direccion").parents('.input_group_vista_nota').hide();
                        $("#lbl_referencia").parents('.input_group_vista_nota').hide();
                        $("#lbl_telefono").parents('.input_group_vista_nota').hide();
                        $("#lbl_contacto").parents('.input_group_vista_nota').hide();
                        $("#lbl_celular").parents('.input_group_vista_nota').hide();
                    }
                    else {
                        $("#lbl_cliente").text(datos.dni_ruc + " - " + datos.cliente);
                        $("#lbl_cliente").parents('.input_group_vista_nota').show();

                        $("#lbl_direccion").text(datos.direccion);
                        $("#lbl_direccion").parents('.input_group_vista_nota').show();

                        $("#lbl_referencia").text(datos.referencia);
                        $("#lbl_referencia").parents('.input_group_vista_nota').show();

                        $("#lbl_telefono").text(datos.telefono);
                        $("#lbl_telefono").parents('.input_group_vista_nota').show();

                        if ( datos.dni_ruc.length == 11 ) {

                            $("#lbl_contacto").text(datos.contacto);
                            $("#lbl_contacto").parents('.input_group_vista_nota').show();

                            $("#lbl_celular").text(datos.telefono_contacto);
                            $("#lbl_celular").parents('.input_group_vista_nota').show();

                        }
                        else {

                            $("#lbl_contacto").parents('.input_group_vista_nota').hide();
                            $("#lbl_celular").parents('.input_group_vista_nota').hide();

                        }
                    }
                    
                    moverForm();
                }
            }
            else {
                console.log(rpta);
            }
        })
        
        e.preventDefault();
        
    })

    $(document).on("click", "#btn_confirmar_postergar", function(){

        var fecha = $("#fecha_nota_postergar").val().trim();
        var hora = $("#hora_nota_postergar").val().trim();
        var id_nota = $("#id_nota_postergar").val().trim();
        var notificarme_antes = $("#slc_notificacion_nota_postergar").val().trim();
        var observaciones = $("#observacion_nota_postergar").val().trim().toUpperCase();
        const datos = {
            id_nota_postergar : id_nota,
            fecha_nota_postergar : fecha,
            hora_nota_postergar : hora,
            notificarme_antes : notificarme_antes,
            observaciones : observaciones
        };

        if ( id_nota == "" ) {

            toastr.info("No se pudo obtener ID de la nota a postergar","ERROR AL OBTENER ID NOTA !");
            $("#fecha_nota").focus();

        }
        else if ( fecha == "" ) {

            toastr.info("Por favor seleccione fecha de nota a postergar","SELECCIONAR FECHA POSTERGAR !");
            $("#fecha_nota").focus();

        }
        else if ( hora == "" ) {

            toastr.info("Por favor ingrese hora de nota a postergar","INGRESAR HORA POSTERGAR !");
            $("#hora_nota").focus();

        }
        else if ( notificarme_antes == "" ) {

            toastr.info("Por favor seleccione el tiempo de notificación a mostrar","SELECCIONAR TIEMPO NOTIFICACIÓN !");
            $("#slc_notificacion_nota_postergar").focus();

        }
        else {

            $.post("../calendario/guardar-nota.php", datos , function (respuesta) {

                if ( checkJSON (respuesta) ) {

                    var dts = JSON.parse( respuesta );
                    // console.log(dts);
                    if ( dts.success == true ) {
                        
                        $("#modal_postergar_nota").modal("hide");

                        swal({
                            type: 'success', title: "Postergado",	text: dts.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
                        })
    
                        $("#id_nota_update, #id_nota_postergar").val("");
                        var date = new Date( dts.date );

                        if ( $("#form_observaciones_computo").is(":visible") ) {
                            console.log("guardar_postergacion de computo");
                        }
                        
                        mostrar_eventos( dts.date );
    
                        pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
                
                            var day_events = data.respuesta;
                            init_calendar( date , day_events );
                            $(".right-button-month, .left-button-month").attr("date", date);
                
                        })
    
                        setTimeout( function () {
    
                            retornarFormPrincipal();
                            clearInterval(validar_eventos);
                            validar_eventos = setInterval(hay_eventos_hoy, 2000);
                            
    
                        }, 1550);
    
                    }
                    else {
    
                        swal({
                            type: 'error', title: "Error de consulta",	text: dts.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
                        })
    
                    }
                }
                else{
                    console.log(respuesta);
                }
            })
        }
    })



    $("#categoria_notas_next").click( function(e){
         
        $(this).parents('.subMenu_features').toggle();

        $.get("../calendario/form-categoria-notas.php", function (html) {

            $("#datos").fadeOut('fast', function() {

                $("#datos").fadeIn('fast').html(html);
                pagination_categoria_nota(1);

            })
            
        })
              
		e.preventDefault();

    })

    $(document).on("click", "#btn_guardar_cat_nota", function(e){

        var categoria_nota = $("#text_categoria_nota_form").val().trim().toUpperCase();
        var id_categoria = "";

        if ( categoria_nota == "") {

            toastr.info("Por favor ingrese nombre de la categoria","INGRESAR CATEGORIA NOTA !");
            $("#text_categoria_nota_form").focus();

        }
        else {
            $.post("../calendario/guardar-categoria-nota.php", {categoria_nota, id_categoria}, function (respuesta) {

                if ( checkJSON(respuesta)) {

                    var datos = JSON.parse(respuesta);
                    // console.log(datos);

                    if ( datos.success == true ) {

                        var pagina = obtenerPagina("paginationCategoriaNota");

                        pagination_categoria_nota(pagina);
                        swal({
                            type: 'success', title: datos.title, text: datos.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
                        })
                    }
                    else {
                         swal({
                            type: 'error', title: "", text: datos.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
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


    $(document).on("click", ".btn_edit_categoria", function(e){

        $("#body_categoria_notas > td").each(function() {
           
           $(this).attr("contentEditable", false)
            
        });     

        $(this).parents("td").find(".btn_update_categoria, .btn_cancel_categoria").css('display', 'inline-block')
        $(this).parents("tr").find("td").eq(1).attr("contentEditable", true);
        $(this).parents("tr").find("td").eq(1).focus();
        $(this).css("display", "none");
       
        e.preventDefault();

    })

    $(document).on("click", ".btn_cancel_categoria", function(e){

       
        $(this).parents("tr").find("td").eq(1).text($(this).attr("data"));
        $(this).parents("td").find(".btn_update_editable, .btn_cancel_editable").css('display', 'none');
        $(this).parents("td").find(".btn_edit_editable").css('display', 'inline-block');
        $(this).parents("tr").find("td").eq(1).attr("contentEditable", false);
        e.preventDefault();

    })

    $(document).on("click", ".btn_update_categoria", function(e){

        var id_categoria = $(this).parents("tr").attr("id");
        var categoria_nota = $(this).parents("tr").find("td").eq(1).text().trim().toUpperCase();
        
        if ( categoria_nota == "") {

            toastr.info("Por favor ingrese nombre de la categoria","INGRESAR CATEGORIA NOTA !");
            $(this).parents("tr").find("td").eq(1).focus();

        }
        else {
            $.post("../calendario/guardar-categoria-nota.php", {categoria_nota, id_categoria}, function (respuesta) {

                if ( checkJSON(respuesta)) {

                    var datos = JSON.parse(respuesta);
                    var pagina = obtenerPagina("paginationCategoriaNota");

                    if ( datos.success == true ) {

                        pagination_categoria_nota(pagina);
                        swal({
                            type: 'success', title: datos.title, text: datos.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
                        })
                    }
                    else if ( datos.success == 2 ) {

                        toastr.info("Ya existe un registro con el mismo nombre en la tabla CATEGORIA_NOTA");
                        pagination_categoria_nota(pagina);
                       // $(this).parents("tr").find("td").eq(1).attr("contentEditable", false);
                    }
                    else {
                         swal({
                            type: 'error', title: "", text: datos.mensaje, 
                            showConfirmButton: false, allowOutsideClick : true, timer: 1500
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

    
    $(document).on("click", ".btn_delete_cat_nota", function(e){

        var id_eliminar = $(this).parents("tr").attr("id");

        swal({
            title: "Desea eliminar registro seleccionado ?",
            text : "No podrás deshacer este paso ...",
            type: "info",
            showCancelButton: true, 
            confirmButtonColor: "#DD6B55",
            cancelButtonText: "Cancelar",
            confirmButtonText: "Eliminar",
            closeOnConfirm: false
        }
        ,function(result) {

            if (result) {

                $.post("../calendario/guardar-categoria-nota.php", {id_eliminar}, function (respuesta) {

                    if ( checkJSON (respuesta)) {

                        var datos = JSON.parse(respuesta);
                        var pagina = obtenerPagina("paginationCategoriaNota");

                        if ( datos.success == true ) {

                            pagination_categoria_nota(pagina);
                            swal({
                                type: 'success', title: datos.title, text: datos.mensaje, 
                                showConfirmButton: false, allowOutsideClick : true, timer: 1500
                            })
                        }
                        else {
                            swal({
                                type: 'error', title: "", text: datos.mensaje, 
                                showConfirmButton: false, allowOutsideClick : true, timer: 1500
                            })
                        }
                    }
                    else {
                        console.log(respuesta);
                    }
                })

            }
        })

        e.preventDefault();

    });


    $(document).on("click", ".btn_eliminar_nota", function(e){

        var id_nota_eliminar = $(this).attr("id");

        swal({
			title: "Desea eliminar registro seleccionado ?",
			text : "No podrás deshacer este paso ...",
			type: "info",
			showCancelButton: true,	
			confirmButtonColor: "#DD6B55",
			cancelButtonText: "Cancelar",
			confirmButtonText: "Eliminar",
			closeOnConfirm: false
		}
        ,function(result) {
            if (result) {   

                $.post("../calendario/editar_evento.php", { id_nota_eliminar }, function(rpta) {

                    if ( checkJSON(rpta)) {

                        var dts = JSON.parse(rpta);
                        // console.log(dts);

                        if ( dts.success == true ) {

                            swal({
                                type: 'success', title: "Eliminado", text: dts.mensaje, 
                                showConfirmButton: false, allowOutsideClick : true, timer: 1500
                            })
        
                            $("#id_nota_update, #id_nota_postergar").val("");
                            var date = new Date( dts.date );
                            
                            mostrar_eventos( dts.date );
        
                            pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
                    
                                var day_events = data.respuesta;
                                init_calendar( date , day_events );
                                $(".right-button-month, .left-button-month").attr("date", date);
                    
                            })
        
                            setTimeout( function () {
        
                                retornarFormPrincipal();
        
                            }, 1550);

                        }
                        else {

                            swal({
                                type: 'error', title: "Error de consulta",	text: dts.mensaje, 
                                showConfirmButton: false, allowOutsideClick : true
                            })

                        }
                    }
                    else {
                        console.log(rpta);
                    }
                })         
            }
        })
        
        e.preventDefault();
        
    })


    $(document).on("keyup", "#descripcion_nota", function (e) {

        $("#detalle_descripcion").val($(this).val().trim().toUpperCase());

    })

    $(document).on("keyup", "#detalle_descripcion", function (e) {

        $("#descripcion_nota").val($(this).val().trim().toUpperCase());

    })

    $(document).on("click", "#btn_ir_descripcion", function (e) {

        $("#modal_descripcion_nota").on('shown.bs.modal', function(){
            $('#detalle_descripcion').focus();
        });

        $("#detalle_descripcion").val( $("#descripcion_nota").val().trim().toUpperCase() );
        $("#modal_descripcion_nota").modal("show");
        e.preventDefault();

    })

    $(document).on("click", "#btn_limpiar_detalle_nota", function (e) {

        $(".contenedor_descripcion_nota input[type='text']").val("");
        e.preventDefault();

    })


    $(document).on("click", "#btn_confirmar", function(e){

        var atencion = $("#detalle_descripcion").val().trim().toUpperCase();
        var dni_ruc = $("#detalle_dni_ruc").val().trim();
        var cliente = $("#detalle_cliente").val().trim().toUpperCase();
        var telefono = $("#detalle_telf").val().trim();
        var direccion = $("#detalle_direccion").val().trim().toUpperCase();
        // var referencia = $("#detalle_referencia").val().trim().toUpperCase();
        var contacto = $("#detalle_contacto").val().trim().toUpperCase();
        var telefono_contacto = $("#detalle_celular").val().trim();

        if ( atencion == "" ) {

            toastr.info("Por favor ingrese descripcion / atención a realizar","INGRESAR DESCRIPCIÓN / ATENCIÓN NOTA !");
            $("#detalle_descripcion").focus();

        }
        else if ( dni_ruc == "" ) {

            $("#descripcion_nota").val(atencion);
            $("#modal_descripcion_nota").modal("hide");

        }
        else if ( dni_ruc.length == 8 ||  dni_ruc.length == 11 ){

            if ( cliente == "" ) {

                toastr.info("Por favor ingrese nombres / razón social del cliente a realizar atención","INGRESAR NOMBRE/ RAZÓN SOCIAL CLIENTE !");
                $('#detalle_cliente').focus();

            }
            else if ( direccion == "" ) {

                toastr.info("Por favor ingrese dirección del cliente","INGRESAR DIRECCIÓN CLIENTE !");
                $('#detalle_direccion').focus();

            }
            else if ( telefono == "" ) {

                toastr.info("Por favor ingrese teléfono/ celular del cliente","INGRESAR TELÉFONO/ CELULAR CLIENTE !");
                $('#detalle_telf').focus();

            }
            else if ( telefono.length < 9 ) {

                toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos","INGRESAR TELÉFONO/ CELULAR CLIENTE VÁLIDO !");
                $('#detalle_telf').focus();

            }
            else if ( dni_ruc.length == 11 && contacto == "" ) {

                toastr.info("Por favor ingrese nombres del contacto del cliente","INGRESAR NOMBRES CONTACTO CLIENTE !");
                $('#detalle_contacto').focus();

            }
            else if ( dni_ruc.length == 11 && telefono_contacto == "" ) {

                toastr.info("Por favor ingrese teléfono/ celular del contacto","INGRESAR TELÉFONO/ CELULAR CONTACTO !");
                $('#detalle_celular').focus();

            }
            else if ( dni_ruc.length == 11 && telefono_contacto < 9 ) {

                toastr.info("Por favor ingrese un número de teléfono/ celular que contenga un mínimo de 9 dígitos","INGRESAR TELÉFONO/ CELULAR CONTACTO VÁLIDO !");
                $('#detalle_celular').focus();

            }
            else {

                $("#descripcion_nota").val(atencion);
                $("#modal_descripcion_nota").modal("hide");
            }

        }
        else {
            toastr.info("Por favor ingrese documento de cliente válido","INGRESAR DOCUMENTO CLIENTE VÁLIDO !");
            $('#detalle_dni_ruc').focus();
        }

        e.preventDefault();
    })

    $(document).on("click", "#btn_cerrar_nota", function (e) {

        $("#id_nota_update").val("");
        retornarFormPrincipal();
        e.preventDefault();

    })


    function autoPlay(){

        interval = setInterval(function(){

            var sliders = $("#slider_h .slider_section").length;
            var size = $(window).width();
            
            if ( sliders > 1 )  {
                moverRight(); //HACER MOVER CUANDO ES MAYOR A 2
            }
            
            if ( sliders > 5 )  {
                if ( size > 768 ) {

                    moverDown(); // MOVER CUNADO ES MAYOR A 5

                }
            }

        }, 4000);
    }

    function moverRight(){

        var slider = $('#slider_h');

        slider.animate({

            marginLeft:'-'+100+'%'

        } ,700, function () {

            $('#slider_h .slider_section:first').insertAfter('#slider_h .slider_section:last');
            slider.css('margin-left','-'+0+'%');

        });
    }

    function moverDown(){

        var sliderV = $('#sliderv');
        var marginTop = $('#sliderv .slider_section:first').height(); 

        sliderV.animate({

            marginTop:'-'+marginTop+'px'

        } , 700, function () {

            $('#sliderv .slider_section:first').insertAfter('#sliderv .slider_section:last');
            sliderV.css('margin-top','-'+0+'%');

        });
    }

    $(document).on("change", "#slc_notificacion_nota", function() {

        $("#slc_mostrar_nota_cada").empty();

        if ($("#slc_notificacion_nota option:selected").text() == "15 min antes") {
            
            $("#slc_mostrar_nota_cada").append('<option value="" class="h6" selected> SELECCIONAR </option><option value="5" class="h6">5 min</option>');
        }
        else if($("#slc_notificacion_nota option:selected").text() == "30 min antes"){

            $("#slc_mostrar_nota_cada").append('<option class="h6" value="" selected> SELECCIONAR </option><option value="5" class="h6">5 min</option><option value="10" class="h6">10 min</option>');
        }
        else if($("#slc_notificacion_nota option:selected").text() == "1 hr antes" || $("#slc_notificacion_nota option:selected").text() == "2 hrs antes" || $("#slc_notificacion_nota option:selected").text() == "5 hrs antes"){
            
            $("#slc_mostrar_nota_cada").append('<option value="" class="h6" selected> SELECCIONAR </option><option class="h6" value="5">5 min </option><option value="10">10 min</option><option value="20" class="h6">20 min</option><option value="30" class="h6" >30 min</option>');
        }
    })

    $(document).on("click", "#agregar_nueva_nota", function(){

        $("#btn_guardar_nota").show();
        $("#btn_actualizar_nota").hide();
        $(".contenedor_nota :input, .contenedor_descripcion_nota :input").val("");
        $(".contenedor_nota input[type='number']").val("1");
        $("#fecha_nota").datepicker("setDate",new Date());
        $("#slc_estado_nota").val("PENDIENTE");

        // var date = new Date( "2022-04-20 11:30:00" );
        // console.log(date);
        $(".contenedor_nota").show();
        $(".contenedor_vista_nota").hide();
        moverForm();
    
    })

    $(document).on("click", "#btn_calendario_hoy", function(e){

        var date = new Date();
        var fecha = date.getFullYear() + "-" + (parseFloat(date.getMonth())+1) + "-" + date.getDate();
       
        mostrar_eventos( fecha );
        
        pintar_fechas( date.getMonth()+1 , date.getFullYear(), function (data){
                    
            var day_events = data.respuesta;
            init_calendar( date , day_events );
            $(".right-button-month, .left-button-month").attr("date", date);
                    
        })
        
        // Push.create("NEXT TECHNOLOGIES", {
        //     body: " A HORAS ",
        //     icon: "../img/imagotipo.ico",
        //     onClick: function () {
        //         window.focus();
        //         this.close();
        //     }
        // });
        
        e.preventDefault();

    })


    function moverForm(){
        
        var slider = $("#slider_notas");

        slider.animate({
            marginLeft:'-'+100+'%'
        });

    }

    function retornarFormPrincipal(){
        
        var slider = $("#slider_notas");
        slider.animate({
            marginLeft:'-'+0+'%'
        });
    }


    function askNotificationPermission() {
    
        // función para pedir permisos
        function handlePermission(permission) {
        
            // Independientemente de lo que responda el usuario, nos aseguramos de que Chrome almacene la información
            if (!('permission' in Notification)) {

                Notification.permission = permission;
            }     
        }

        // Verifiquemos si el navegador admite notificaciones
        if (!"Notification" in window) {

            console.log("Este navegador no admite notificaciones.");
        }
        else {

            if (checkNotificationPromise()) {

                Notification.requestPermission()
                .then((permission) => {
                    handlePermission(permission);
                })
            }
            else {

                Notification.requestPermission(function(permission) {
                    handlePermission(permission);
                });
            }
        }
    }

 
    // Función para verificar si el navegador admite la versión prometida de requestPermission()
    function checkNotificationPromise() {

        try {

            Notification.requestPermission().then();

        } catch(e) {

            return false;

        }

        return true;
    }

    function fecha_nueva_notificacion(  id_nota_notificacion ) {

        $.post("../calendario/editar_evento.php", { id_nota_notificacion }, function( rpta ) {

            if ( checkJSON(rpta)) {

                var datos = JSON.parse(rpta);

                // if ( datos.success == false ) {

                    // console.log( datos );
                // }

            }
            else {
                console.log(rpta);
            }
        })
    }
    

    function cargar_slc_usuarios_nota() {

        $.post("../calendario/consulta-usuario-nota.php", function (rpta) {

            if ( checkJSON ( rpta )) {

                var datos = JSON.parse(rpta);

                if ( datos.success == true ) {

                    $("#responsable_nota").html(datos.options);

                }
                else {
                    swal({
                        title: 'Error',	text: datos.mensaje, html: true,
                        showConfirmButton: false, allowOutsideClick : true
                    })
                }
            }
            else {
                console.log(rpta);
            }
        })
    }

    function pagination_categoria_nota( partida ){

        $.post("../calendario/paginacion-categoria-nota.php", {partida}, function (rpta) {

            if ( checkJSON ( rpta )) {

                var datos = JSON.parse(rpta);
                // console.log(datos);

                if ( datos.success == true ) {

                    $("#body_categoria_notas").html(datos.tabla);
                    $("#paginationCategoriaNota").html(datos.lista);

                }
                else {
                    swal({
                        title: 'Error', text: datos.mensaje,
                        showConfirmButton: false, allowOutsideClick : true
                    })
                }
            }
            else {
                console.log(rpta);
            }
        })
    }

    function cargar_slc_categoria_nota(){

        $.post("../calendario/consulta-categoria-nota.php", function (rpta) {

            if ( checkJSON ( rpta )) {

                var datos = JSON.parse(rpta);

                if ( datos.success == true ) {

                    $("#slc_categoria_nota").html(datos.options);

                }
                else {
                    swal({
                        title: 'Error',	text: datos.mensaje, html: true,
                        showConfirmButton: false, allowOutsideClick : true
                    })
                }
            }
            else {
                console.log(rpta);
            }
        })
    }

    $(document).on('click','.page-link',function(){

        var tablaPagination = $(this).parents("ul").attr("id");
        var pagina = $(this).attr('id');

        if ( tablaPagination == "paginationCategoriaNota") {

            pagination_categoria_nota(pagina);

        }        
    })

    function obtenerPagina(idElement){

        var pagina = 1;

        $('#'+ idElement +' li').each(function(){

            if ($(this).hasClass('active')) {

                pagina = $(this).text()

            }   

        })

        return pagina;
    }

});