<?php 

include("../supportnext2021/conexion.php");
date_default_timezone_set("America/Lima");
session_start();
if (isset($_SESSION['usuario_next21'])) {

    $_SESSION['next_time'] = time();
   
}


$json = array();
$arrayDetalle = array();
$tabla = "";
$camaras = "";
$almacenamiento = "";
$gravador = "";
$switch = "";
$arrayCamaras = ["CÁMARA TUBO", "CÁMARA DOMO", "CÁMARA 360°", "CÁMARA PTZ"];
$arrayResolucion = ["HD", "FULL HD", "2K", "4K", "8K"];
$arrayLente = ["STANDAR","MOTORIZADO"];
$arrayAlmac = ["1 TB","2 TB","4 TB","6 TB","8 TB","10 TB","12 TB"];
$arrayNVR = ["XVR", "NVR"];
$arrayCHNVR = ["4 CH", "8 CH", "16 CH", "32 CH", "64 CH", "128 CH"];
$arrayPorts = ["5 PUERTOS", "8 PUERTOS", "16 PUERTOS", "32 PUERTOS", "48 PUERTOS"];


if (isset($_POST['id_cuestionario'])) {

    $id_cuestionario = $_POST['id_cuestionario'];

    $consulta = "SELECT * FROM CUESTIONARIO WHERE ID_TAREA = '$id_cuestionario'";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }

    $resultado = pg_get_result($conexion);    
    $error = pg_result_error( $resultado);  

    if ( strlen($error) > 0 ) {
        
        $json = array('success' => false,'mensaje' => $error);

    }
    else{

        while ( $datos = pg_fetch_object($resultado)) {

            $id_tarea  = $datos->id_tarea;
            $file = trim($datos->imagen_plano);
            $nota_relacionada =  $datos->nota_relacionada == null ? "" : $datos->nota_relacionada;
            $imagen = file_exists ( "../plano_camaras/". $file . ".jpg") ? $file : "";

            $json = array(
                'success' => true, 
                'categoria' => $datos->categoria,
                'cliente' => $datos->cliente,
                'contacto' => $datos->contacto,
                'costo' => $datos->costo,
                'direccion' => $datos->direccion,
                'documento_cliente' => $datos->documento_cliente,
                'estado' => $datos->estado,
                'fecha' => $datos->fecha,
                'garantia' => $datos->garantia,
                'id_tarea' => $datos->id_tarea,
                'imagen_plano' => $datos->imagen_plano,
                'imagen' => $imagen,
                'instalacion' => $datos->instalacion,
                'modalidad' => $datos->modalidad,
                'nota_relacionada' => $nota_relacionada,
                'ofertas' => $datos->ofertas,
                'referencia' => $datos->referencia,
                'telefono_cliente' => $datos->telefono_cliente,
                'telefono_contacto' => $datos->telefono_contacto,
                'validez' => $datos->validez
            );
        }

        $consulta = "SELECT * FROM DETALLE_CUESTIONARIO WHERE ID_TAREA = '".$id_tarea."' ORDER BY ID_DETALLE ASC";

        if (!pg_connection_busy($conexion)) {
            pg_send_query($conexion, $consulta);
        }

        $resultado = pg_get_result($conexion);    
        $error = pg_result_error( $resultado);  

        if ( strlen($error) > 0 ) {
            
            $json["arrayDetalle"] = [];
            $json["camaras"] = [];
            $json["tabla_otros"] = [];

        }
        else {

            while ( $dtl = pg_fetch_array($resultado)) {
                
                $codigo_equipo = trim($dtl["codigo_equipo"]);
    
                if ( $codigo_equipo == "OTROS" || $codigo_equipo == "PROD") {
    
                    $tabla.='
                    <tr id="'. $dtl["id_detalle"].'">
                        <td class="p-1 text-uppercase">'.$dtl["descripcion"].'</td>
                        <td contenteditable maxlength="8" class="col_3 p-1 text-center">'.$dtl["cantidad"].'</td>
                        <td class="p-0 text-center">
                                <select class="form-control slc_um_cuestionario h-100 input_sin_radius">';
                                
                    $tabla.= options_UM( $dtl["unidad_medida"] );
                                
                     $tabla.='
                        </select>
                    </td>
                    <td class="align-middle p-0 text-center"><a href="#" class="button btn_remove_material"><span class="fa fa-close"></span></a></td>
                    </tr>';
    
                }
                else if ( $codigo_equipo == "GRABA" ) {

                    $gravador.='
                    <div class="col-sm-12 px-1 item_gravador" id="'. $dtl["id_detalle"] .'">
                            <div class="row py-1">
                                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">GRABADOR&nbsp;&nbsp;&nbsp;</div>
                                    </div>					  
                                    <select class="form-control slc_grabador">
                                        <option class="h6" value="" selected>SELECCIONAR</option>';
                                        
                                        for ($a = 0 ; $a < count($arrayNVR) ; $a++) {
            
                                            if ( trim($arrayNVR[$a]) == trim($dtl["descripcion"])) {
    
                                                $gravador.='<option selected class="h6" value="'. $arrayNVR[$a].'">'. $arrayNVR[$a].'</option>';
    
                                            }
                                            else {
                                                $gravador.='<option class="h6" value="'. $arrayNVR[$a].'">'. $arrayNVR[$a].'</option>';
                                            }
                                        }
                                       
                        $gravador.='</select>
                                </div>
                                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; CH </div>
                                    </div>					  
                                    <select class="form-control">
                                        <option class="h6" data="" value="" selected>SELECCIONAR</option>';
                                        
                                        for ($a = 0 ; $a < count($arrayCHNVR) ; $a++) {
            
                                            if ( $arrayCHNVR[$a] == trim($dtl["canales"])) {
    
                                                $gravador.='<option selected class="h6" value="'. $arrayCHNVR[$a].'">'. $arrayCHNVR[$a].'</option>';
    
                                            }
                                            else {
                                                $gravador.='<option class="h6" value="'. $arrayCHNVR[$a].'">'. $arrayCHNVR[$a].'</option>';
                                            }
                                        }
                                        
                        $gravador.='</select>
                                </div>
                                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">RESOLUCION</div>
                                    </div>					  
                                    <select class="form-control">
                                        <option class="h6" value="" selected>SELECCIONAR</option>';

                                        for ($i = 0 ; $i < count($arrayResolucion) ; $i++) {
    
                                            if ( trim($arrayResolucion[$i]) == trim($dtl["resolucion"])) {
                
                                                $gravador.='<option selected class="h6" value="'. $arrayResolucion[$i].'">'. $arrayResolucion[$i].'</option>';
                
                                            }
                                            else {
                                                $gravador.='<option class="h6" value="'. $arrayResolucion[$i].'">'. $arrayResolucion[$i].'</option>';
                                            }
                                        }

                        $gravador.='</select>
                                </div>
                                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">CANTIDAD &nbsp; &nbsp;&nbsp;</div>
                                    </div>
                                    <input type="number" class="form-control" value="'. floatval($dtl["cantidad"]).'" min="1" required="">
                                </div>
                                
                                <div class="col-sm-12 mb-1">
                                    <div class="col-sm-12 text-right px-0">
                                        <a class="button btn_eliminar_next btn_eliminar_gravador" href="#"><span class="fa fa-close"></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    
                }
                else if ( $codigo_equipo == "SWCAM" ) {

                    $selected = $dtl["descripcion"] == "POE" ? "selected" : "";

                    $switch.='
                    <div class="col-sm-12 mt-2 px-1 item_switch" id="'.$dtl["id_detalle"].'">
                        <div class="row py-1">
                            <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">SWITCH &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</div>
                                </div>					  
                                <select class="form-control">
                                    <option class="h6" value="" selected>SELECCIONAR</option>
                                    <option class="h6" '.$selected.' value="POE">PoE</option>
                                </select>
                            </div>
                            <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">PUERTOS &nbsp; &nbsp; &nbsp;&nbsp;  </div>
                                </div>					  
                                <select class="form-control">
                                    <option class="h6" value="" selected>SELECCIONAR</option>';

                                    for ($i = 0 ; $i < count($arrayPorts) ; $i++) {
    
                                        if ( trim($arrayPorts[$i]) == trim($dtl["puertos"])) {
            
                                            $switch.='<option selected class="h6" value="'. $arrayPorts[$i].'">'. $arrayPorts[$i].'</option>';
            
                                        }
                                        else {
                                            $switch.='<option class="h6" value="'. $arrayPorts[$i].'">'. $arrayPorts[$i].'</option>';
                                        }
                                    }
                                
                        $switch.='</select>
                            </div>
                            <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">CANTIDAD &nbsp; &nbsp; </div>
                                </div>
                                <input type="number" class="form-control" value="'. floatval($dtl["cantidad"]).'" min="1" required="">
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 mb-1">
                                <div class="col-sm-12 text-right px-0">
                                    <a class="button btn_eliminar_next btn_eliminar_switch" href="#"><span class="fa fa-close"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>';
               
                }
                else if ( $codigo_equipo == "ALMAC") {

                    $almacenamiento.='
                <div class="col-sm-12 px-0 item_almacenamiento" id="'. $dtl["id_detalle"] .'">
                    <div class="row py-1">
                        <div class="input-group input-group-sm col-lg-4 col-md-6 col-sm-12 mb-1 group_prepend_cuestionario">
                            <div class="input-group-prepend">
                                <div class="input-group-text">ALMACENAMIENTO </div>
                            </div>                    
                            <select class="form-control">
                                <option class="h6" value="" selected>SELECCIONAR</option>';

                                for ($a = 0 ; $a < count($arrayAlmac) ; $a++) {
    
                                    if ( trim($arrayAlmac[$a]) == trim($dtl["descripcion"])) {

                                        $almacenamiento.='<option selected class="h6" value="'. $arrayAlmac[$a].'">'. $arrayAlmac[$a].'</option>';

                                    }
                                    else {
                                        $almacenamiento.='<option class="h6" value="'. $arrayAlmac[$a].'">'. $arrayAlmac[$a].'</option>';
                                    }
                                }
                                
                            $almacenamiento.='</select>
                        </div>
                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                            <div class="input-group-prepend">
                                <div class="input-group-text">CANTIDAD &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </div>
                            </div>
                            <input type="number" class="form-control" value="'. floatval($dtl["cantidad"]).'" min="1" required="">
                        </div>

                        <div class="col-lg-5 col-md-2 col-sm-12 mb-1">
                            <div class="col-sm-12 text-right px-0">
                                <a class="button btn_eliminar_next btn_eliminar_almacenamiento" href="#"><span class="fa fa-close"></span></a>
                            </div>
                        </div>

                    </div>
                </div>';

                }
                else if ( $codigo_equipo == "CAM") {
    
                    $camaras.='
                    <div class="col-sm-12 mt-1 px-0 items_camara" id="'. $dtl["id_detalle"].'">
                        <div class="row py-1">
                            <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">CÁMARA</div>
                                    </div>                    
                                    <select class="form-control">
                                        <option class="h6" value="">SELECCIONAR</option>';
                                       
                                        for ($i = 0 ; $i < count($arrayCamaras) ; $i++) {
    
                                            if ( trim($arrayCamaras[$i]) == trim($dtl["descripcion"])) {
    
                                                $camaras.='<option selected class="h6" value="'. $arrayCamaras[$i].'">'. $arrayCamaras[$i].'</option>';
    
                                            }
                                            else {
                                                $camaras.='<option class="h6" value="'. $arrayCamaras[$i].'">'. $arrayCamaras[$i].'</option>';
                                            }
                                        }
    
                    $camaras.='
                        </select>
                    </div>
    
                    <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                        <div class="input-group-prepend">
                            <div class="input-group-text">RESOLUCIÓN</div>
                        </div>                    
                        <select class="form-control">
                            <option class="h6" value="">SELECCIONAR</option>';
    
                            for ($i = 0 ; $i < count($arrayResolucion) ; $i++) {
    
                                if ( trim($arrayResolucion[$i]) == trim($dtl["resolucion"])) {
    
                                    $camaras.='<option selected class="h6" value="'. $arrayResolucion[$i].'">'. $arrayResolucion[$i].'</option>';
    
                                }
                                else {
                                    $camaras.='<option class="h6" value="'. $arrayResolucion[$i].'">'. $arrayResolucion[$i].'</option>';
                                }
                            }
                                            
                    $camaras.='
                        </select>
                    </div>
    
                    <div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                        <div class="input-group-prepend">
                            <div class="input-group-text">LENTE</div>
                        </div>                    
                        <select class="form-control">
                            <option class="h6" value="" selected>SELECCIONAR</option>';
    
                        for ($i = 0 ; $i < count($arrayLente) ; $i++) {
    
                            if ( trim($arrayLente[$i]) == trim($dtl["lente"])) {
    
                                $camaras.='<option selected class="h6" value="'. $arrayLente[$i].'">'. $arrayLente[$i].'</option>';
    
                            }
                            else {
                                $camaras.='<option class="h6" value="'. $arrayLente[$i].'">'. $arrayLente[$i].'</option>';
                            }
                        }
    
                                           
                        $camaras.='
                            </select>
                        </div>
    
                        <div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                            <div class="input-group-prepend">
                                <div class="input-group-text">AUDIO</div>
                            </div>';
                                        
                            if ( trim($dtl["audio"]) == "SI" ) {
    
                                $camaras.='<input checked type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-on="SI" data-off="NO" class="check_audio">';
                            }
                            else {
                                $camaras.='<input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-on="SI" data-off="NO" class="check_audio">';
    
                            }
    
                        $camaras.='
                        </div>
                    
                            <div class="input-group input-group-sm col-lg-2 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">CANTIDAD</div>
                                </div>
                                <input type="number" class="form-control" value="'. floatval($dtl["cantidad"]) .'" min="1" required="">
                            </div>
    
                            <div class="col-sm-12">
                                <div class="col-sm-12 text-right px-0">
                                    <a class="button btn_eliminar_next btn_eliminar_camera" href="#"><span class="fa fa-close"></span></a>
                                        </div>
                                </div>
                                        
                            </div>
                        </div>';
    
                }
                else {
                    $arrayDetalle[] = array(
                        'id_detalle' => $dtl["id_detalle"],
                        'id_tarea' => $dtl["id_tarea"],
                        'equipo' => $dtl["equipo"],
                        'descripcion' => $dtl["descripcion"],
                        'canales' => $dtl["canales"],
                        'resolucion' => $dtl["resolucion"],
                        'lente' => $dtl["lente"],
                        'audio' => $dtl["audio"],
                        'almacenamiento' => $dtl["almacenamiento"],
                        'tamanio' => $dtl["tamanio"],
                        'puertos' => $dtl["puertos"],
                        'rackeable' => $dtl["rackeable"],
                        'cantidad' => floatval($dtl["unidad_medida"]),
                        'codigo_equipo' => $dtl["codigo_equipo"]
                    );
                }
            }

            $json["arrayDetalle"] = $arrayDetalle;
            $json["camaras"] = $camaras;
            $json["almacenamientos"] = $almacenamiento;
            $json["tabla_otros"] = $tabla;
            $json["gravadores"] = $gravador;
            $json["switches"] = $switch;
            
        }
    }

    echo json_encode($json) ;

}


function options_UM( $select ) {
    
    include('../supportnext2021/conexion.php');
    $consulta = "SELECT * FROM UNIDAD_MEDIDA ORDER BY UNIDAD_MEDIDA ASC";

    if (!pg_connection_busy($conexion)) {
        pg_send_query($conexion, $consulta);
    }
                                    
    $ejecutar = pg_get_result($conexion);
    $error = pg_result_error($ejecutar);

    if ( strlen($error) > 0 ) {

        return $error;

    }
    else{
        
        $option = '<option value="">SELECCIONAR</option>';

        while ($dts = pg_fetch_array($ejecutar)) {

            if ( trim($dts["codigo_unidad"]) == trim($select) ) {
                $option.= '<option selected value="'. $dts["codigo_unidad"].'">'. $dts["unidad_medida"] .'</option>';
            }
            else {
                $option.= '<option value="'. $dts["codigo_unidad"].'">'. $dts["unidad_medida"] .'</option>';
            }
        
        }

        return $option;

    }
}