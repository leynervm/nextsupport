<?php 

include("../supportnext2021/conexion.php");

session_start();
if (isset($_SESSION['id_usuario'])) {

    $_SESSION['next_time'] = time();
    
}

$json = array();
$option = "";
$tabla = "";
$numFilas = 18;
$lista = '';
$tabla = '';
$previous_link = '';
$next_link = '';
$page_link = '';

$consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA IS NULL AND CODIGO_EQUIPO = 'ACC' ORDER BY DESCRIPCION ASC";

if (!pg_connection_busy($conexion)) {
    pg_send_query($conexion, $consulta);
}

$resultado = pg_get_result($conexion);
$error = pg_result_error($resultado);

if ( strlen(trim($error)) > 0 ) {

    $json = array('success' => false, 'mensaje' => $error);
}
else {

    if ( isset($_POST["autocomplete"])) {

        while ($datos = pg_fetch_array($resultado)){
           
            $option.="<option precio='". $datos["precio"]."' data='".remove_chr($datos["equipo"])."' value='". remove_chr($datos["descripcion"]) ."'>".remove_chr($datos["descripcion"])."</option>";
        }

        $json = array('success' => true, 'options' => $option);
        echo json_encode($json);

    }
    else if ( isset($_POST["validar_equipo"])) {

        $equipo = ( trim( $_POST["validar_equipo"] ));

        $consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE DESCRIPCION = '$equipo' AND ID_TAREA IS NULL AND CODIGO_EQUIPO = 'ACC' ORDER BY DESCRIPCION ASC";

        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }

        $resultado = pg_get_result($conexion);
        $error = pg_result_error($resultado);

         if ( strlen($error) > 0 ) {

            $json = array('success' => false, 'mensaje' => $error);
        }
        else {

            if ( pg_num_rows($resultado) > 0 ) {

                $json = array('success' => true, 'mensaje' => "se encontraron " . pg_num_rows($resultado) . " Resultados");
            }
            else {

                $json = array('success' => false, 'mensaje' => "no existe");
            }
        }

        echo json_encode($json);
        
    }
    else {

        $paginaActual = isset($_POST['partida']) ? $_POST['partida'] : 1;
        $numRows = pg_num_rows($resultado);
        $numPaginas = ceil($numRows/$numFilas);

        if ($paginaActual > 1) {
            $limit = $numFilas * ($paginaActual - 1);
        }
        else{
            $limit = 0;
        }

        $mostrar = $numFilas +  $limit;

        if (($limit + $numFilas) > $numRows) {
            $mostrar = $numRows;
        }


        if ($numPaginas == 0) {
            $numPaginas = 1 ;
        }

        if ($numPaginas > 7) {
            if ($paginaActual < 5) {

                for ($count = 1; $count <= 5; $count++) {
                    $page_array[] = $count;
                }

                $page_array[] = '...';
                $page_array[] = $numPaginas;
            }
            else {
                $end_limit = $numPaginas - 5;

                if($paginaActual > $end_limit) {
                    $page_array[] = 1;
                    $page_array[] = '...';
                    for($count = $end_limit; $count <= $numPaginas; $count++) {
                        $page_array[] = $count;
                    }
                }
                else {
                    $page_array[] = 1;
                    $page_array[] = '...';

                    for($count = $paginaActual - 1; $count <= $paginaActual + 1; $count++) {
                        $page_array[] = $count;
                    }
                    $page_array[] = '...';
                    $page_array[] = $numPaginas;
                }
            }
        }
        else {
            for ( $count = 1; $count <= $numPaginas; $count++) {
                $page_array[] = $count;
            }
        }

        for ( $count = 0; $count < count($page_array); $count++) {

            if ($paginaActual == $page_array[$count]) {
                $page_link .= '
                <li class="page-item active"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';

                $previous_id = $page_array[$count] - 1;

                if ($previous_id > 0) {
                    $previous_link = '<li class="page-item"><span class="page-link" id="'.$previous_id.'"><i class="fa fa-chevron-left"></i></span></li>';
                }
                else {
                    $previous_link = '<li class="page-item disabled"><span class="page-link"><i class="fa fa-chevron-left"></i></span>
                  </li>';
                }

                $next_id = $page_array[$count] + 1;

                if ($next_id > $numPaginas) {
                    $next_link = '<li class="page-item disabled"><a class="page-link"><i class="fa fa-chevron-right"></i></a>
                  </li>';
                }
                else {
                    $next_link = '<li class="page-item"><span class="page-link" id="'.$next_id.'"><i class="fa fa-chevron-right"></i></span></li>';
                }
            }
            else {
                if ($page_array[$count] == '...') {
                    $page_link .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
                else {
                    $page_link .= '<li class="page-item"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>';
                }
            }
        }

        $lista .= $previous_link . $page_link . $next_link;

        $consulta = $consulta. " LIMIT '$numFilas' OFFSET '$limit'";
        
        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }

        $resultado = pg_get_result($conexion);
        $errorP = pg_result_error($resultado);

        if ( strlen($errorP) > 0 ) {
            
            $json = array('success' => false, 'mensaje' => $errorP);
            echo json_encode($json) ;
        }
        else {

            while ($datos = pg_fetch_array($resultado)){
            
                $precio = $datos["precio"] == null ? 0 : $datos["precio"];
                $tabla.="
                <tr id='". $datos[0] ."'>
                    <td class='align-middle p-1 text-uppercase'>".remove_chr($datos["descripcion"])."</td>
                    <td class='align-middle p-1 text-uppercase'>".$precio."</td>
                    <td class='align-middle p-1'>
                        <a href='#' class='button btn_edit_editable btn_edit_material_cu'><span class='fa fa-edit'></span></a>
                        <a href='#' class='button btn_update_editable btn_update_material_cu'><span class='fa fa-check'></span></a>
                        <a href='#' data1='".remove_chr($datos["descripcion"])."' data2='".$precio."' class='button btn_cancel_editable btn_cancel_material_cu'><span class='fa fa-ban'></span></a>
                    </td>
                    <td class='align-middle p-1'><a href='#' class='button btn_eliminar_next btn_eliminar_material_cu'><span class='fa fa-trash'></span></a></td>
                </tr>";
            }

            $json = array('success' => true, 'tabla' => $tabla, 'lista' => $lista);
            echo json_encode($json);
        }
    }
}


function remove_chr($str)
{
    $result = str_replace(array("''", "'"), '"', $str);
    return $result;
}



 ?>