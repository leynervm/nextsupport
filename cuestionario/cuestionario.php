<style>
    .toggle.android { 
        border-radius: 0px;
    }

    .toggle.android .toggle-handle {
        border-radius: 0px;
    }

    .slow .toggle-group {
        transition: left 0.7s; 
        -webkit-transition: left 0.7s; 
    }

    .toggle.android {
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }

    .toggle.btn {  
        border-bottom: 0 ;
        min-height: calc(1.5em + 0.5rem + 2px);
    }

</style>

<div class="col-sm-12 px-0 ">

    <input type="hidden" id="id_cuestionario">
	<p class="text-center p-1 mx-0 title_cuestionario pt-3"><strong>CUESTIONARIO DEL SERVICIO</strong></p>

    <div class="col-sm-12 px-1">
        <div class="col-sm-12 border_next mt-3 px-0">

            <p class="text-white text-center p-1 px-0 mx-0 encabezado_next mb-2"><span class="fa fa-list-alt pr-1"></span> Información del cliente</p>
            <p class="text-white" id="text_tarea_referencia">
                <span id="lbl_id_nota_cu">NOTA : </span>
                <span id="id_nota_referencia" data=""></span>
            </p>
                
            <div class="col-sm-12 px-1">
                <div class="col-sm-12 px-1" id="form_cliente_cuestionario">
                    <div class="col-sm-12 px-1">
                        <div class="row">
                        
                            <div class="input-group input-group-sm col-lg-4 col-md-12 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><span class="fa fa-user pr-1"></span> DNI / RUC &nbsp;&nbsp; </div>
                                </div>
                                <input type="text" class="form-control text-uppercase" placeholder="DNI / RUC ..." id="dni_ruc_cliente_cu" pattern="[0-9]+" autocomplete="off" maxlength="11" tabindex="1">

                                <a class="btn btn-primary btn-sm btn_border_none_sm btn-group-sm" id="btn_buscar_cliente_cuestionario" href="#"><i class="fa fa-search"></i></a>

                                <!-- <input type="text" class="form-control text-uppercase ml-lg-1 ml-md-1 col-sm-12" placeholder="CLIENTE ..." id="razon_social_cliente_cu" autocomplete="off" required="" tabindex="2"> -->
                            </div>

                             <div class="input-group input-group-sm col-lg-8 col-md-12 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><span class="fa fa-user pr-1"></span> CLIENTE  &nbsp; &nbsp; &nbsp; </div>
                                </div>
                                
                                <input type="text" class="form-control text-uppercase col-sm-12" placeholder="CLIENTE ..." id="razon_social_cliente_cu" autocomplete="off" required="" tabindex="2">
                            </div>

                            <div class="input-group input-group-sm mb-1 col-lg-8 col-md-7 col-sm-12 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><span class="fa fa-map-marker pr-1"></span> DIRECCION &nbsp; </div>
                                </div>
                                <input type="text" class="form-control text-uppercase" placeholder="DIRECCION ..." id="direccion_cuestionario" autocomplete="off" required="" tabindex="4">
                            </div>

                            <div class="input-group input-group-sm col-lg-4 col-md-5 col-sm-12 mb-1 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><span class="fa fa-phone pr-1"></span> TELEF./ CEL. </div>
                                </div>
                                <input type="text" class="form-control text-uppercase" placeholder="TELEF./ CEL CLIENTE ..." id="telefono_cliente_cu" tabindex="3" maxlength="9" onkeyup="this.value = this.value.replace(/[^0-9]+/g, '');this.value = this.value.replace(/\s/g, '').trim();">
                            </div>

                            <div class="input-group input-group-sm mb-1 col-lg-12 col-md-12 col-sm-12 group_prepend_cuestionario">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><span class="fa fa-level-up pr-1"></span> REFERENCIA </div>
                                </div>
                                <input type="text" class="form-control text-uppercase" placeholder="REFERENCIA ..." id="referencia_cuestionario" autocomplete="off" required="" tabindex="5">
                            </div>
            
                            <div class="col-sm-12 form_group_contact">
                                <div class="row">
                                    <div class="input-group input-group-sm col-lg-8 col-md-7 col-sm-12 mb-1 group_prepend_cuestionario">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><span class="fa fa-user-plus pr-1"></span> CONTACTO </div>
                                        </div>
                                        <input type="text" class="form-control text-uppercase" placeholder="CONTACTO ..." id="contacto_cuestionario" autocomplete="off" required="" tabindex="6">
                                    </div>
                        
                                    <div class="input-group input-group-sm col-lg-4 col-md-5 col-sm-12 mb-1 group_prepend_cuestionario">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><span class="fa fa-phone pr-1"></span> CEL. CONT. &nbsp; </div>
                                        </div>
                                        <input type="text" class="form-control text-uppercase" placeholder="TELEF./ CEL. CONTACTO ..." id="telefono_contacto_cu" autocomplete="off" required="" tabindex="7" maxlength="9" onkeyup="this.value = this.value.replace(/[^0-9]+/g, '');this.value = this.value.replace(/\s/g, '').trim();">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>	
        </div>

        <div class="col-sm-12 border_next mt-3 px-0 pb-1" id="form_especificaciones_equipos">
            <p class="text-white text-center p-1 px-0 mx-0 encabezado_next mb-2"><span class="fa fa-info-circle pr-1"></span> Especificaciones de los equipos</p>
                
            <div class="col-sm-12 px-1">
                <div class="col-sm-12 px-1">
                    <div class="input-group input-group-sm mb-1 col-lg-4 col-md-6 col-sm-12 px-1 group_prepend_cuestionario">
                        <div class="input-group-prepend">
                            <div class="input-group-text">CATEGORIA &nbsp; &nbsp; </div>
                        </div>					  
                        <select class="form-control " id="slc_categoria_cuestionario" tabindex="8">
                            <option class="h6" value="" selected>SELECCIONAR</option>
                            <option class="h6" value="CAMARAS DE SEGURIDAD">CAMARAS DE SEGURIDAD</option>
                            <option class="h6" value="CAMARAS DE SEGURIDAD Y REDES">CAMARAS DE SEGURIDAD Y REDES</option>
                            <option class="h6" value="REDES">REDES</option>
                            <option class="h6" value="ELECTRICIDAD">ELECTRICIDAD</option>
                            <option class="h6" value="AIRE ACONDICIONADO">AIRE ACONDICIONADO</option>
                            <option class="h6" value="COMPUTO">COMPUTO</option>
                        </select>
                    </div>

                    <div class="col-sm-12 px-1">
                        <hr style="background: #10556A; height: 1.5px;" class="mt-1 mb-3">
                    </div>

                    <div class="col-sm-12 px-1" id="form_observaciones_computo">
                        <div class="input-group input-group-sm mb-1  group_prepend_cuestionario">
                            <div class="input-group-prepend">
                                <div class="input-group-text">DESCRIPCIÓN&nbsp;</div>
                            </div>					  
                            <textarea class="form-control text-uppercase" id="observaciones_computo" rows="2" data=""></textarea>
                        </div>
                    </div>
                </div>
                    
                <div class="col-sm-12 mt-3 px-1 border_next" id="form_gravador_cuestionario">
                    <div class="col-sm-12 px-0 mt-1" id="items_gravador">
                        <div class="col-sm-12 px-1 item_gravador">
                            <div class="row py-1">
                                <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">GRABADOR&nbsp;&nbsp;&nbsp;</div>
                                    </div>					  
                                    <select class="form-control slc_grabador">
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
                                        <option class="h6" value="" selected>SELECCIONAR</option>
                                        <option class="h6" value="4 CH">4 CH</option>
                                        <option class="h6" value="8 CH">8 CH</option>
                                        <option class="h6" value="16 CH">16 CH</option>
                                        <option class="h6" value="32 CH">32 CH</option>
                                        <option class="h6" value="64 CH">64 CH</option>
                                        <option class="h6" value="128 CH">128 CH</option>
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
                        </div>
                    </div>

                    <div class="col-sm-12 text-center mb-1 px-1">
                        <hr style="background: #10556A; height: 1px;" class="mt-1 mb-2">
                        <a class="button button_add" id="btn_add_gravador" href="#"><span class="fa fa-plus"></span></a>
                        <!-- <a class="button button_add" id="btn_recorrer_gravador" href="#"><span class="fa fa-refresh"></span></a> -->
                    </div>

                </div>

                <!-- ITEM SWITCH -->

                <div class="col-sm-12 mt-3 px-1 border_next" id="form_switch_cuestionario">
                    <div class="col-sm-12 px-0 mt-1" id="items_switch">
                        <div class="col-sm-12 mt-2 px-1 item_switch">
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
                        </div>
                    </div>
                    <div class="col-sm-12 text-center mb-1 px-1">
                        <hr style="background: #10556A; height: 1px;" class="mt-1 mb-2">
                        <a class="button button_add" id="btn_add_switch" href="#"><span class="fa fa-plus"></span></a>
                    </div>
                </div>

                <div class="col-sm-12 border_next mt-3 px-1" id="form_almacenamiento_cuestionario">

                    <div id="form_items_alamacenamiento">
                        <div class="col-sm-12 px-0 item_almacenamiento">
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
                                <div class="col-lg-5 col-md-2 col-sm-12 mb-1">
                                    <div class="col-sm-12 text-right px-0">
                                        <a class="button btn_eliminar_next btn_eliminar_almacenamiento" href="#"><span class="fa fa-close"></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 text-center mb-1 px-1">
                        <hr style="background: #10556A; height: 1px;" class="mt-1 mb-2">
                        <a class="button button_add" id="btn_add_almacenamiento" href="#"><span class="fa fa-plus"></span></a>
                        <!-- <a class="button button_add" id="btn_recorrer_almacenamiento" href="#"><span class="fa fa-refresh"></span></a> -->
                    </div>

                </div>

                    <div class="col-sm-12 border_next mt-3 px-0" id="form_general_camara">
                        <p class="text-white text-center p-1 px-0 mx-0 encabezado_next mb-2"><span class="fa fa-video-camera pr-1"></span> Tipo de Cámara</p>
                        
                        <div class="col-sm-12 px-1" id="form_tipo_camara">

                            <div class="col-sm-12 mt-1 px-0 items_camara" id="">
                                <div class="row py-1">

                                    <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">CÁMARA</span></div>
                                            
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
                                                <div class="input-group-text">LENTE &nbsp; &nbsp; </div>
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
                            </div>

                        </div>

                        <div class="col-sm-12 text-center mb-1 px-1">
                            <div class="col-sm-12 px-0 items_camara">
                                <hr style="background: #10556A; height: 1px;" class="mt-1 mb-2">
                                <a class="button button_add" id="btn_add_camera" href="#"><span class="fa fa-plus"></span></a>
                                <!-- <a class="btn btn-primary fa fa-refresh" href="#" id="btn_recorrer_form"></a> -->
                            </div>
                        </div>
                                        
                    </div>

                    <div class="col-sm-12 mt-2 px-0" id="form_mano_obra">
                        <div class="col-sm-12 px-0 border_next py-1">
                
                            <div class="input-group input-group-sm col-sm-12 mb-1 group_prepend_cuestionario px-1">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">MANO DE OBRA</div>
                                </div>

                                <textarea data="" class="form-control text-uppercase" id="mano_obra_text" rows="3" required></textarea>
                                        
                            </div>
                                    
                        </div>
                    </div>


                    <div class="col-sm-12 border_next mt-3 px-0" id="form_otros_cuestionario">
                        <p class="text-white text-center p-1 px-0 mx-0 encabezado_next mb-2"><span class="fa fa-plus pr-1"></span> Otros</p>
                        
                        <div class="col-sm-12 px-1">
                            <div class="col-sm-12 mt-1 px-0 desplegable">
                                <div class="header_desplegable_cuestionario">
                                    <span>SWITCH</span>
                                    <span class="fa fa-angle-double-down icono_desplegar" id="icono_desplegar_switch"></span>
                                </div>
                                <div class="col-sm-12 px-0 body_desplegable" id="switch_desplegable">
                                    <div class="row py-1">
                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">SWITCH &nbsp; &nbsp; &nbsp; &nbsp; </div>
                                            </div>					  
                                            <select class="form-control" id="slc_switch_otros">
                                                <option class="h6" value="" selected>SELECCIONAR</option>
                                                <option class="h6" value="10/100">10/100</option>
                                                <option class="h6" value="GIGABIT">GIGABIT</option>
                                                <option class="h6" value="10/100 POE">10/100 PoE</option>
                                                <option class="h6" value="GIGABIT POE">GIGABIT PoE</option>
                                            </select>
                                        </div>

                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">PUERTOS &nbsp;&nbsp; &nbsp;</div>
                                            </div>					  
                                            <select class="form-control" id="slc_switch_puertos">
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
                                                <div class="input-group-text">RACKEABLE</div>
                                            </div>
                                            
                                            <input type="checkbox" data-toggle="toggle" data-style="android" data-onstyle="primary" data-on="SI" data-off="NO" id="check_switch_rackeable">
                                        </div>
                    
                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">CANTIDAD &nbsp; </div>
                                            </div>
                                            <input type="number" class="form-control" id="cantidad_switch_otros" value="1" min="1" required="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 px-1">
                            <div class="col-sm-12 mt-1 px-0 desplegable">
                                <div class="header_desplegable_cuestionario">
                                    <span class="title_header_desplegable">ROUTER</span>
                                    <span class="fa fa-angle-double-down icono_desplegar" id="icono_desplegar_router"></span>
                                </div>
                                
                                <div class="col-sm-12 px-0 body_desplegable" id="router_desplegable">
                                    <div class="row py-1">

                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">ROUTER &nbsp; &nbsp;&nbsp;</div>
                                            </div>					  
                                            <select class="form-control" id="slc_router_otros">
                                                <option class="h6" value="" selected>SELECCIONAR</option>
                                                <option class="h6" value="COMERCIAL">COMERCIAL</option>
                                                <option class="h6" value="EMPRESARIAL">EMPRESARIAL</option>
                                            </select>
                                        </div>
                    
                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">CANTIDAD</div>
                                            </div>
                                            <input type="number" class="form-control" id="cantidad_router_otros" value="1" min="1" required="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            
                        <div class="col-sm-12 px-1 mb-2">
                            <div class="col-sm-12 mt-1 px-0 desplegable">
                                <div class="header_desplegable_cuestionario">
                                    <span>GABINETE</span>
                                    <span class="fa fa-angle-double-down icono_desplegar" id="icono_desplegar_gabinete"></span>
                                </div>

                                <div class="col-sm-12 px-0 body_desplegable" id="gabinete_desplegable">
                                    <div class="row py-1">

                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">GABINETE &nbsp; </div>
                                            </div>					  
                                            <select class="form-control" id="slc_gabinete_otros">
                                                <option class="h6" value="" selected>SELECCIONAR</option>
                                                <option class="h6" value="PARED">PARED</option>
                                                <option class="h6" value="PISO">PISO</option>
                                            </select>
                                        </div>

                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">TAMAÑO &nbsp; &nbsp; </div>
                                            </div>					  
                                            <select class="form-control" id="slc_tamanio_gabinete">
                                                <option class="h6" value="" selected>SELECCIONAR</option>
                                                <option class="h6" value="4 RU">4 RU</option>
                                                <option class="h6" value="6 RU">6 RU</option>
                                                <option class="h6" value="9 RU">9 RU</option>
                                                <option class="h6" value="12 RU">12 RU</option>
                                                <option class="h6" value="18 RU">18 RU</option>
                                                <option class="h6" value="27 RU">27 RU</option>
                                                <option class="h6" value="42 RU">42 RU</option>
                                            </select>
                                        </div>
                    
                                        <div class="input-group input-group-sm col-lg-3 col-md-4 col-sm-12 mb-1 group_prepend_cuestionario">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">CANTIDAD</div>
                                            </div>
                                            <input type="number" class="form-control" id="cantidad_gabinete_otros" value="1" min="1" required="">
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                    </div>

                </div>	
            </div>

            <div class="col-sm-12 border_next mt-3 px-0" id="form_tabla_materiales">
                <p class="text-white text-center p-1 px-0 mx-0 encabezado_next mb-2"><span class="fa fa-wrench pr-1"></span> Materiales y Accesorios</p>
                
                <div class="col-sm-12 px-1">
                    <div class="container-fluid mb-2 px-1">
                        <div class="table-responsive mantenimientos">

                            <table class="table users table-hover table-striped texto" id="tabla_materiales_cuestionario">
                                <thead>
                                    <tr>
                                        <th class="">PRODUCTO</th>
                                        <!-- <th class="">DESCRIPCION</th> -->
                                        <th class="">CANTIDAD</th>
                                        <th class="">UNID. MEDIDA</th>
                                        <th class=""></th>
                                    </tr>
                                </thead>
                                <tbody id="body_materiales_cuestionario">
                                    <tr>
                                        <td class="p-0 px-1 align-middle">
                                            <select class="form-control slc_material_cuestionario input_sin_radius" id=""></select>
                                        </td>
                                        <!-- <td contenteditable class="align-middle p-0 px-1 text-uppercase"></td> -->
                                        <td contenteditable maxlength="8" class=" align-middle p-0 px-1 text-center">1</td>
                                        <td class="p-0">
                                            <select class="form-control slc_um_cuestionario input_sin_radius"></select>
                                        </td>
                                        <td class="align-middle p-0"><a href="#" class="button btn_remove_material"><span class="fa fa-close"></span></a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="col-sm-12 text-center mb-1">
                        <a class="button button_add" href="#" id="btn_nuevo_accesorio"><span class="fa fa-plus"></span></a>
                        <!-- <a class="btn btn-primary fa fa-save" href="#" id="btn_guardar_accesorio"></a> -->
                    </div>
                </div>

            </div>

            <div class="col-sm-12 border_next mt-3 px-0" id="form_plano_cuestionario">
                <p class="text-white text-sm-left text-md-center text-lg-center p-2 px-0 mx-0 encabezado_next mb-1"><span class="fa fa-picture-o pr-1"></span> Plano de ubicación</p>
                <div class="text-center img_rounded" id="div_imagen_plano">
                    <img class="img-fluid img_rounded" src="" alt="" id="imagen_plano">
                </div>

                <label for="btn_cargar_imagen" class="custom-file-upload">
                    <i class="fa fa-upload pr-1"></i> Adjuntar Imagen
                </label>
                <input id="btn_cargar_imagen" accept="image/png, .jpeg, .jpg" type="file"/>
                <p class="text-center text-light" id="texto_validacion_imagen">No seleccionó ningún archivo</p>

                <!-- <input class="btn btn-light" type="file" id="btn_cargar_imagen" value="Adjuntar Imagen"> Adjuntar Imagen <i class="fa fa-upload pl-1"></i></a> -->
            </div>

        <div class="col-sm-12 text-center p-2">
				<a class="button btn_confirmar" href="#" id="btn_guardar_cuestionario"><span class="fa fa-save pr-1"></span> Registrar Asistencia</a>
				<a class="button btn_imprimir_cu" href="#" id="btn_imprimir_cuestionario"><span class="fa fa-print pr-1"></span> Print </a>
                <a class="button btn_cancelar_nota" href="#" id="btn_volver_form_calendario"><span class="fa fa-home pr-1"></span> Volver </a>
        </div>

    </div>
    <a class="" id="btn_cerrar_cuestionario" href="#" ><span class="fa fa-times"></span></a>
</div>




