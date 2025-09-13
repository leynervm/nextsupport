<?php

date_default_timezone_set('America/Lima');
include("../supportnext2021/conexion.php");
$json = array();

if ( isset( $_POST["categoria"] ) ) {

    $id_nota =  ($_POST["id_nota"]);
    $categoria = ($_POST["categoria"]);
    $prioridad = ($_POST["prioridad"]);
    $fecha = ($_POST["fecha"]);
    $fecha = date("Y-m-d", strtotime($fecha));
    $hora = ($_POST["hora"]);
    $descripcion = ($_POST["descripcion"]);
    $id_usuario = ($_POST["id_usuario"]);
    $notificarme_antes = ($_POST["notificarme_antes"]);
    $repetir_notificacion = ($_POST["repetir_notificacion"]);
    $mostrar_notificacion_cada = ($_POST["mostrar_notificacion_cada"]);
    $estado = ($_POST["estado"]);
    $dni_ruc = ($_POST["dni_ruc"]);
    $cliente = ($_POST["cliente"]);
    $direccion = ($_POST["direccion"]);
    $referencia = ($_POST["referencia"]);
    $telefono = ($_POST["telefono"]);
    $contacto = ($_POST["contacto"]);
    $telefono_contacto = ($_POST["telefono_contacto"]);
    $usuario_logueado = ($_POST["usuario_logueado"]);
    $responsable = ($_POST["responsable"]);
    $fecha_creacion = date("d-m-y H:i:s");
    $dateJquery = date("Y-m-d", strtotime($fecha)) . " " .$hora;

    $fecha_completa = $fecha . " ". $hora;
    $nueva_notificacion = validarDateNotificacion( $fecha_completa, $notificarme_antes , $mostrar_notificacion_cada );

    // print_r($nueva_notificacion . "\n");
    $consulta_save = "INSERT INTO NOTAS (
        categoria, prioridad, fecha, hora, descripcion, 
        dni_ruc, cliente, direccion, referencia, telefono, contacto, 
        telefono_contacto, inicio_notificacion, repetir_alerta, 
        mostrar_alerta, status, id_usuario, responsable, usuario_logueado, fecha_inicio_notificacion, fecha_creacion,observaciones, fecha_original) VALUES(
        '$categoria', '$prioridad', '$fecha_completa', '$hora', '$descripcion', 
        '$dni_ruc', '$cliente', '$direccion', '$referencia', '$telefono', '$contacto', 
        '$telefono_contacto', '$notificarme_antes', '$repetir_notificacion', 
        '$mostrar_notificacion_cada', '$estado', '$id_usuario', '$responsable',
        '$usuario_logueado', '$nueva_notificacion', '$fecha_creacion', '', '$fecha_completa')";

    $consulta_update = "UPDATE NOTAS SET 
        categoria = '$categoria', 
        prioridad = '$prioridad', fecha = '$fecha_completa', 
        hora = '$hora', descripcion = '$descripcion', 
        dni_ruc = '$dni_ruc', cliente = '$cliente', 
        direccion = '$direccion', referencia = '$referencia',
        telefono = '$telefono', contacto = '$contacto',
        telefono_contacto = '$telefono_contacto',
        inicio_notificacion = '$notificarme_antes',
        repetir_alerta = '$repetir_notificacion', 
        mostrar_alerta = '$mostrar_notificacion_cada', status = '$estado', 
        id_usuario = '$id_usuario', 
        responsable = '$responsable',
        fecha_inicio_notificacion = '$nueva_notificacion',
        fecha_creacion = '$fecha_creacion'
        WHERE ID_NOTA = '$id_nota'";

    $consulta = trim($id_nota) == "" ? $consulta_save : $consulta_update;
    $mensaje = trim($id_nota) == "" ? "Datos registrados correctamente" : "Datos actualizados correctamente";
    $title = trim($id_nota) == "" ? "Guardado" : "Actualizado";
    
    #VALIDAR FFECHA
    if ( validateDate($fecha, "Y-m-d" )) { 
        #VALIDAR FECHA PASADA
        if ( validateDateHoy( $fecha, "Y-m-d" )){
             #VALIDAR HORA
            if ( validateDate( $hora, "H:i" )) {
                #VALIDAR FECHA MAYOR
                if ( validateDateMayorHoy( $fecha, "Y-m-d" )) { 

                    if (!pg_connection_busy($conexion)) {
                        pg_send_query($conexion, $consulta);
                    }
                        
                    $resultado = pg_get_result($conexion);
                    $error = pg_result_error($resultado);
                        
                    if ( strlen($error) > 0 ) {
                            
                        $json = array ( 'success' => false, 'mensaje' => $error);
                        echo json_encode($json) ;
                        
                    }
                    else{
                            
                        $json = array('success' => true, 'mensaje' => $mensaje, 'date' => $dateJquery, 'title' => $title);
                        echo json_encode($json) ;
                            
                    }
                }
                else {
                    #VALIDAR HORA PORQUE FECHA ES HOY
                    if ( $hora > date("H:i") ) {

                        if (!pg_connection_busy($conexion)) {
                            pg_send_query($conexion, $consulta);
                        }
                        
                        $resultado = pg_get_result($conexion);
                        $error = pg_result_error($resultado);
                        
                        if ( strlen($error) > 0 ) {
                            
                            $json = array ( 'success' => false, 'mensaje' => $error);
                            echo json_encode($json) ;
                        
                        }
                        else{
                            
                            $json = array('success' => true, 'mensaje' => $mensaje, 'date' => $dateJquery, 'title' => $title);
                            echo json_encode($json) ;
                            
                        }
                        
                    }
                    else {
        
                        $json = array ( 'success' => false, 'mensaje' => "Seleccione una hora mayor a la actual");
                        echo json_encode($json) ;
        
                    }
                }
            }
            else {

                $json = array ( 'success' => false, 'mensaje' => "La hora seleccionada es inválida");
                echo json_encode($json) ;

            }
        }
        else {

            $json = array ( 'success' => false, 'mensaje' => "Seleccione una fecha superior o igual a la actual");
            echo json_encode($json) ;

        }         
    }
    else {

        $json = array ( 'success' => false, 'mensaje' => "La fecha seleccionada es inválida");
        echo json_encode($json) ;

    }
    
}
else if ( isset ($_POST["fecha_nota_postergar"])) {

    $id_nota =  ($_POST["id_nota_postergar"]);
    $fecha = ($_POST["fecha_nota_postergar"]);
    $fecha = date("Y-m-d", strtotime($fecha));
    $hora = ($_POST["hora_nota_postergar"]);
    $observaciones = ($_POST["observaciones"]);
    $fecha_completa = $fecha . " ". $hora;
    $dateJquery = date("Y-m-d", strtotime($fecha)) . " " .$hora;
    $notificarme_antes = ($_POST["notificarme_antes"]);

    $nueva_notificacion = validarDateNotificacion( $fecha_completa, $notificarme_antes , 5 );

    $consulta = "UPDATE NOTAS SET 
        FECHA = '$fecha_completa', HORA = '$hora', STATUS = 'POSTERGADO',
        FECHA_INICIO_NOTIFICACION = '$nueva_notificacion',
        OBSERVACIONES = '$observaciones' WHERE ID_NOTA = '$id_nota'";

    #VALIDAR FFECHA
    if ( validateDate($fecha, "Y-m-d" )) { 
        #VALIDAR FECHA PASADA
        if ( validateDateHoy( $fecha, "Y-m-d" )){
             #VALIDAR HORA
            if ( validateDate( $hora, "H:i" )) {
                #VALIDAR FECHA MAYOR

                if ( validateDateMayorHoy( $fecha, "Y-m-d" )) { 

                    if (!pg_connection_busy($conexion)) {
                        pg_send_query($conexion, $consulta);
                    }

                    $resultado = pg_get_result($conexion);
                    $error = pg_result_error($resultado);
                        
                    if ( strlen($error) > 0 ) {
                            
                        $json = array ( 'success' => false, 'mensaje' => $error);
                        echo json_encode($json) ;
                        
                    }
                    else{
                            
                        $json = array('success' => true, 'mensaje' => "Evento postergado correctamente", 'date' => $dateJquery );
                        echo json_encode($json) ;
                            
                    }
                }
                else {
                    #VALIDAR HORA PORQUE FECHA ES HOY
                    if ( $hora > date("H:i") ) {

                        if (!pg_connection_busy($conexion)) {
                            pg_send_query($conexion, $consulta);
                        }
                        
                        $resultado = pg_get_result($conexion);
                        $error = pg_result_error($resultado);
                        
                        if ( strlen($error) > 0 ) {
                            
                            $json = array ( 'success' => false, 'mensaje' => $error);
                            echo json_encode($json) ;
                        
                        }
                        else{
                            
                            $json = array('success' => true, 'mensaje' => "Evento postergado correctamente", 'date' => $dateJquery );
                            echo json_encode($json) ;
                            
                        }
                        
                    }
                    else {
        
                        $json = array ( 'success' => false, 'mensaje' => "Seleccione una hora mayor a la actual");
                        echo json_encode($json) ;
                    }
                }
            }
            else {

                $json = array ( 'success' => false, 'mensaje' => "La hora seleccionada es inválida");
                echo json_encode($json) ;
            }
        }
        else {

            $json = array ( 'success' => false, 'mensaje' => "Seleccione una fecha superior o igual a la actual");
            echo json_encode($json) ;
        }
    }
    else {

        $json = array ( 'success' => false, 'mensaje' => "La fecha seleccionada es inválida");
        echo json_encode($json) ;
    }
}

function validateDate($date, $format = 'Y-m-d H:i:s')
{

    date_default_timezone_set('America/Lima');

    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}

function validateDateMayorHoy($date, $format = 'Y-m-d') {

    date_default_timezone_set('America/Lima');

    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) > date("Y-m-d");

}

function validateDateHoy($date, $format = 'Y-m-d') {

    date_default_timezone_set('America/Lima');


    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) >= date("Y-m-d");
 
}

function validarDateNotificacion( $fecha_completa, $notificarme_antes, $mostrar_cada ) {

    date_default_timezone_set('America/Lima');

    $opciones = $notificarme_antes / $mostrar_cada;
    $now = new DateTime( date("Y-m-d H:i"));

    if (validateDate($fecha_completa, "Y-m-d H:i" )) {

        $date = new DateTime($fecha_completa);
        $timestamp = $date-> getTimestamp();

        $nueva_alerta = $timestamp - ($notificarme_antes * 60);

        if ( $now-> getTimestamp() >= $nueva_alerta ) {

            for ( $i = 0; $i < $opciones; $i++ ) {

                $nueva_alerta = $nueva_alerta + ($mostrar_cada * 60);

                if ($nueva_alerta > $now-> getTimestamp() ) {
                    break;
                }

            }
        }
        
        return $nueva_notificacion = date('d-m-Y H:i', $nueva_alerta);

    }
    else {
        return false;
    }
}

?>