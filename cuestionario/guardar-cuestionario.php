<?php

date_default_timezone_set("America/Lima");
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
include('../supportnext2021/conexion.php');

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}


$json = array();
$error_detalle = "";


if (isset($_POST["nota_relacionada"])) {

    $ruc_cliente = ($_POST["dni_ruc"]);
    $cliente = ($_POST["cliente"]);
    $telefono_cliente = ($_POST["telefono_cliente"]);
    $direccion = ($_POST["direccion"]);
    $referencia = ($_POST["referencia"]);
    $contacto = ($_POST["contacto"]);
    $telefono_contacto = ($_POST["telefono_contacto"]);
    $categoria = ($_POST["categoria"]);
    $fecha = date('Y-m-d H:i:s');
    $nota_relacionada = (trim($_POST["nota_relacionada"]));
    $id_tarea = (trim($_POST["id_tarea"]));
    $fileNameIMG = ($_POST["imagen"]);
    $arrayDetalle = json_decode($_POST["arrayDetalle"], true);
    $instalacion = "";
    $costo = 0;
    $ofertas = "";
    $garantia = ($_POST["garantia"]);
    $modalidad = ($_POST["modalidad"]);
    $validez = ($_POST["validez"]);

    // var_dump($arrayDetalle);
    //VALIDAMOS REGISTROS ID TAREA PARA ACTUALIZAR / GUARDAR DATOS
    // echo $id_tarea . "\n";

    if (  $id_tarea == "") {

        $consulta = "INSERT INTO CUESTIONARIO 
                (DOCUMENTO_CLIENTE, CLIENTE, TELEFONO_CLIENTE, DIRECCION, REFERENCIA, CONTACTO, TELEFONO_CONTACTO, CATEGORIA, FECHA, IMAGEN_PLANO, ESTADO, INSTALACION, COSTO, OFERTAS, GARANTIA, MODALIDAD, VALIDEZ) VALUES (
                '$ruc_cliente', '$cliente', '$telefono_cliente', '$direccion', '$referencia', '$contacto', '$telefono_contacto', '$categoria', '$fecha', '$fileNameIMG', '0','$instalacion', '$costo', '$ofertas','$garantia','$modalidad','$validez')";

        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }
                    
        $resultado = pg_get_result($conexion);   
        $error = pg_result_error($resultado);

        if  ( strlen(trim( $error )) > 0 ) {

            $json = array('success' => false, 'mensaje' => $error);
            echo json_encode($json) ;
        }
        else {

            $consulta = "SELECT MAX(ID_TAREA) FROM CUESTIONARIO";
            $resultado = pg_query($conexion, $consulta);
            $datos = pg_fetch_row($resultado);
            $id_tarea = $datos[0];
            
            if ( $id_tarea!== null) {
                if ( count($arrayDetalle) > 0 ) {

                    foreach ( $arrayDetalle as $d ) {

                        $consulta = "INSERT INTO DETALLE_CUESTIONARIO 
                        ( ID_TAREA, EQUIPO,DESCRIPCION, CANALES, RESOLUCION, LENTE, AUDIO, ALMACENAMIENTO,TAMANIO, PUERTOS,RACKEABLE, CANTIDAD, UNIDAD_MEDIDA, CODIGO_EQUIPO, MARCA, PRECIO) VALUES (
                        '$id_tarea', 
                        '". ( trim($d["equipo"])) ."',
                        '". ( trim($d["descripcion"])) ."',
                        '". ($d["canales"]) ."', 
                        '". ($d["resolucion"]) ."', 
                        '". ($d["lente"]) ."', 
                        '". ($d["audio"]) ."', 
                        '". ($d["almacenamiento"]) ."', 
                        '". ($d["tamanio"]) ."', 
                        '". ($d["puertos"]) ."', 
                        '". ($d["rackeable"]) ."', 
                        '". ($d["cantidad"]) ."', 
                        '". ($d["unidad_medida"]) ."', 
                        '". ($d["codigo_equipo"]) ."',
                        '". ($d["marca"]) ."',
                        '". ($d["precio"]) ."')";

                        if (!pg_connection_busy($conexion)) {
                            pg_send_query($conexion, $consulta);
                        }

                        $resultado = pg_get_result($conexion);
                        $errorD = pg_result_error($resultado);

                        if ( strlen ($errorD) > 0 ) {

                            $json = array ( 'success' => false, 'mensaje' => $errorD);
                            echo json_encode($json) ;
                            die();
                        }
                    }
                            
                    // if ( strlen ($errorD) == 0 ) {
                                
                    $json = array ( 'success' => true, 'mensaje' => "Datos Guardado correctamente !", 'id_tarea' => $id_tarea);
                    echo json_encode($json) ;
                    // }
                }
                else {

                    $json = array ( 'success' => true,  'mensaje' => "Datos Guardado correctamente, items vacíos !",  'id_tarea' => $id_tarea);
                    echo json_encode($json) ;
                }
            }
            else {

                $json = array ( 'success' => 1,  'mensaje' => "Datos Guardado correctamente sin items, no se pudo obtener el ID !", 'id_tarea' => $id_tarea);
                echo json_encode($json) ;
            }
        }
    }
    else {

        if ( file_exists ( "../plano_camaras/". $fileNameIMG . ".jpg") ) {
            $consulta = "UPDATE CUESTIONARIO SET
            DOCUMENTO_CLIENTE = '$ruc_cliente', CLIENTE = '$cliente',
            TELEFONO_CLIENTE = '$telefono_cliente', DIRECCION = '$direccion', 
            REFERENCIA = '$referencia', CONTACTO = '$contacto', 
            TELEFONO_CONTACTO = '$telefono_contacto', CATEGORIA = '$categoria', 
            FECHA = '$fecha', IMAGEN_PLANO = '$fileNameIMG' 
            WHERE ID_TAREA = '$id_tarea'";
        }
        else {
            $consulta = "UPDATE CUESTIONARIO SET
            DOCUMENTO_CLIENTE = '$ruc_cliente', CLIENTE = '$cliente',
            TELEFONO_CLIENTE = '$telefono_cliente', DIRECCION = '$direccion', 
            REFERENCIA = '$referencia', CONTACTO = '$contacto', 
            TELEFONO_CONTACTO = '$telefono_contacto', CATEGORIA = '$categoria', 
            FECHA = '$fecha' WHERE ID_TAREA = '$id_tarea'";
        }

        

        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }
                
        $resultado = pg_get_result($conexion);   
        $error1 = pg_result_error($resultado);

        if  ( strlen( trim( $error1 ) ) > 0 ) {

            $json = array ( 'success' => false, 'mensaje' => $error1);
            echo json_encode($json) ;
        }
        else {

            foreach ( $arrayDetalle as $d ) {
                        
                if ( trim($d["id_item"]) == "" ) {

                    $consulta = "INSERT INTO DETALLE_CUESTIONARIO 
                    ( ID_TAREA, EQUIPO,DESCRIPCION, CANALES, RESOLUCION, LENTE, AUDIO, ALMACENAMIENTO,TAMANIO, PUERTOS,RACKEABLE, CANTIDAD, UNIDAD_MEDIDA, CODIGO_EQUIPO, MARCA, PRECIO, ORDERITEM) VALUES (
                    '$id_tarea', 
                    '". ( trim($d["equipo"])) ."',
                    '". ( trim($d["descripcion"])) ."',
                    '". ($d["canales"]) ."', 
                    '". ($d["resolucion"]) ."', 
                    '". ($d["lente"]) ."', 
                    '". ($d["audio"]) ."', 
                    '". ($d["almacenamiento"]) ."', 
                    '". ($d["tamanio"]) ."', 
                    '". ($d["puertos"]) ."', 
                    '". ($d["rackeable"]) ."', 
                    '". ($d["cantidad"]) ."', 
                    '". ($d["unidad_medida"]) ."', 
                    '". ($d["codigo_equipo"]) ."', 
                    '". ($d["marca"]) ."',
                    '". ($d["precio"]) ."',
                    '". ($d["order"]) ."')";
                }
                else {

                    $consulta = "UPDATE DETALLE_CUESTIONARIO SET
                    DESCRIPCION = '". ($d["descripcion"])."', 
                    CANALES = '". ($d["canales"])."', 
                    RESOLUCION = '". ($d["resolucion"])."', 
                    LENTE = '". ($d["lente"])."',
                    AUDIO = '". ($d["audio"])."', 
                    ALMACENAMIENTO = '". ($d["almacenamiento"])."',
                    TAMANIO = '". ($d["tamanio"])."', 
                    PUERTOS = '". ($d["puertos"])."',
                    RACKEABLE = '". ($d["rackeable"])."',
                    CANTIDAD = '". ($d["cantidad"])."', 
                    UNIDAD_MEDIDA = '". ($d["unidad_medida"])."',
                    ORDERITEM = '". ($d["order"])."'
                    WHERE ID_DETALLE = '". (trim($d["id_item"])) ."'";
                    
                    // EQUIPO = '". ($d["equipo"])."'
                    
               
                }

                if (!pg_connection_busy($conexion)) {
                    pg_send_query($conexion, $consulta);
                }

                $resultado = pg_get_result($conexion);
                $error3 = pg_result_error($resultado);

                if ( strlen ($error3) > 0 ) {

                    $json = array( 'success' => false, 'mensaje' => $error3);
                    echo json_encode($json) ;
                    die();
                }
            }

            if (update_price_cotizacion($id_tarea)) {
                        
                $json = array( 'success' => true, 'mensaje' => "Datos Actualizados correctamente !", 'id_tarea' => $id_tarea);
            }
            else {

                $json = array( 'success' => true, 'mensaje' => "Datos Actualizados, algunos cambios no fueron registrados correctamente !", 'id_tarea' => $id_tarea);
            }

            echo json_encode($json) ;
            
        }
    }
}
else if  (isset($_POST["fileNameIMG"])){

    $fileName = $_POST["fileNameIMG"];
    $eliminar = $_POST["fileEmpty"];

    if  (!empty($_FILES["file"]["name"])){

        $extension = $_FILES["file"]["type"];

        if ($extension == "image/jpg" || $extension == "image/jpeg" || $extension == "image/png") {
            
            $rutaImagenOriginal = $_FILES["file"]["tmp_name"];
                
            # La abrimos como un recurso. Nota: uso imagecreatefromjpeg porque es una JPEG, si fuera
            # una PNG, usa imagecreatefrompng
            if ( $extension == "image/png") {
                $imagenOriginal = imagecreatefrompng($rutaImagenOriginal);
            }
            else{
                $imagenOriginal = imagecreatefromjpeg($rutaImagenOriginal);
            }
                
                # Y la volvemos a guardar usando imagejpeg indicando la calidad como tercer argumento
                # Lo mismo, lo hago con imagejpeg porque es JPEG, si fuera PNG ya sabes, ¿cierto?
            $rutaImagenComprimida = "../plano_camaras/". $fileName .".jpg";
            $calidad = 20; // Valor entre 0 y 100. Mayor calidad, mayor peso
            $degrees = 90;

            try {

                // print_r(getimagesize($_FILES['file']['tmp_name']));
                // $source = imagecreatefromjpeg($fileName);
                // $rotate = imagerotate($source, $degrees, 0);
                // imagejpeg($rotate, "myUpdateImage.jpeg");

                if ( imagejpeg($imagenOriginal, $rutaImagenComprimida, $calidad) ) {
                   
                    // $size = filesize($rutaImagenComprimida);
                    $json = array('success' => true, 'imagenURL' => $fileName .".jpg");
                    echo json_encode($json);
                }
                
            }
            catch (Exception $e) {

                echo "Error al crear imagen ", $e->getMessage(), "\n";

            }   
        }
        else {
            echo "Imagen no compatible";
        }
    }
    else {

        if (file_exists("../plano_camaras/". $fileName .".jpg")) {

            if ($eliminar == "true") {
                unlink("../plano_camaras/". $fileName .".jpg");
            }
            
        }

        $json = array('success' => true, 'imagenURL' => "");
        echo json_encode($json);
        
    }
}

function extraerId_Cuestionario () {

    include('../supportnext2021/conexion.php');
    $consulta = "SELECT MAX(ID_TAREA) FROM CUESTIONARIO";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
    
    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen( $error) > 0) {
        return false;
    }
    else {

        $data = pg_fetch_row($resultado);
        $id_tarea = $data[0];

        return $id_tarea;
    }
}

// function validar_si_existe ( $nota_relacionada) {

//     include('../supportnext2021/conexion.php');  
//     $consulta = "SELECT * FROM CUESTIONARIO WHERE NOTA_RELACIONADA = '$nota_relacionada'";
    
//     if (!pg_connection_busy($conexion)) {
//         pg_send_query($conexion, $consulta);
//     }

//     $resultado = pg_get_result($conexion);
//     $error = pg_result_error($resultado);

//     if ( strlen( $error) > 0) {

//         return $error;
//         die ( $error );
//     }
//     else {

//         if ( pg_num_rows( $resultado) > 0 ) {

//             return true;

//         }
//         else {

//             return false; 

//         }
//     }
// }

function update_price_cotizacion ($id) {

    include("../supportnext2021/conexion.php");
    date_default_timezone_set("America/Lima");
    $total_cotizacion = 0;

    $consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA = '$id'";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen($error) > 0 ) {
            
        return $error;
    }
    else {

        while($datos = pg_fetch_object($resultado)) {

            $precio = $datos->precio == null ? 0 : $datos->precio;
            $cantidad = $datos->cantidad == null ? 1 : $datos->cantidad;

            $importe = $precio * $cantidad;

            $total_cotizacion = ($total_cotizacion + $importe);

        }

        $consulta = "UPDATE CUESTIONARIO SET COSTO = '$total_cotizacion' WHERE ID_TAREA = '$id'";

        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }

        $resultado = pg_get_result($conexion);
        $error = pg_result_error($resultado);

        if ( strlen($error) > 0 ) {
                
            return $error;
        }
        else {
            return true;
        }

    }
}


?>