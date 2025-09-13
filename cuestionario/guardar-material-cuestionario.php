<?php 

include("../supportnext2021/conexion.php");

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}

$json = array();


if ( isset($_POST["nombre_material"])) {

    $equipo = (trim($_POST["nombre_material"]));
    $descripcion = (trim($_POST["descripcion"]));
    $precio = (trim($_POST["precio"]));
    // $descripcion = remove_chr($descripcion);
    $id = (trim($_POST["id_material"]));

    $consultaSave = "SELECT * FROM DETALLE_CUESTIONARIO WHERE DESCRIPCION = '$descripcion' AND ID_TAREA IS NULL";

   $consultaUpdate = "SELECT * FROM DETALLE_CUESTIONARIO WHERE DESCRIPCION = '$descripcion' AND ID_TAREA IS NULL AND ID_DETALLE NOT IN ('$id')";

    $consulta = $id == "" ? $consultaSave : $consultaUpdate;

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen(trim($error)) > 0 ) {

        $json = array('success' => false, 'mensaje' => $error);
    }
    else {

        if ( pg_num_rows ($resultado) > 0 ) {

            $json = array('success' => 2, 'mensaje' => 'Ya existe un registro con el mismo nombre');

        }
        else {

            $guardar = "INSERT INTO DETALLE_CUESTIONARIO 
                ( EQUIPO,DESCRIPCION, CANALES, RESOLUCION, LENTE,
                AUDIO, ALMACENAMIENTO,TAMANIO, PUERTOS,RACKEABLE,
                CANTIDAD, UNIDAD_MEDIDA, CODIGO_EQUIPO, PRECIO) VALUES (
                 '$equipo', '$descripcion', '', '', '', '', '', '', '', '', '1', 'NIU', 'ACC', '$precio')";

            $actualizar = "UPDATE DETALLE_CUESTIONARIO SET DESCRIPCION = '$descripcion', PRECIO = '$precio' WHERE ID_DETALLE = '$id'";

            $consulta = $id == "" ? $guardar : $actualizar;
            $title = $id == "" ? "Guardado" : "Actualizado";
            $mensaje = $id == "" ? "Datos registrados correctamente" : 
                                    "Datos actualizados correctamente";

           
            if (!pg_connection_busy($conexion)) {
                pg_send_query($conexion, $consulta);
            }

            $resultado = pg_get_result($conexion);
            $errorS = pg_result_error($resultado);

            if ( strlen(trim($errorS)) > 0 ) {

                $json = array('success' => false, 'mensaje' => $errorS);
            }
            else {

                $json = array('success' => true, 'title' => $title, 'mensaje' => $mensaje);
            }
        }
    }
     
    echo json_encode($json);
}
else if ( isset($_POST["id_eliminar"])) {

    $id = (trim($_POST["id_eliminar"]));

    $consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);
    $error = pg_result_error($resultado);

    if ( strlen(trim($error)) > 0 ) {

        $json = array('success' => false, 'mensaje' => $error);
    }
    else {

        if ( pg_num_rows ($resultado) > 0 ) {

            $consulta = "DELETE FROM DETALLE_CUESTIONARIO WHERE ID_DETALLE = '$id'";

            if (!pg_connection_busy($conexion)) {
                pg_send_query($conexion, $consulta);
            }

            $resultado = pg_get_result($conexion);
            $errorD = pg_result_error($resultado);

            if ( strlen(trim($errorD)) > 0 ) {

                $json = array('success' => false, 'mensaje' => $errorD);
            }
            else {

                $json = array('success' => true, 'mensaje' => 'Registro eliminado correctamente');
            }
        }
        else {

            $json = array('success' => false, 'mensaje' => 'No existe un registro con el ID: ' . $id);
        }
    }

    echo json_encode($json);
    
}

function remove_chr($str)
{
    $result = str_replace(array("''", "'"), '"', $str);
    return $result;
}

 ?>