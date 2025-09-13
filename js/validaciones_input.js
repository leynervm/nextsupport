$(document).ready(function(){
	
	// 20101128777

	function isNumberKey(e) {
	    // debugger;
	    var charCode = (e.which) ? e.which : event.keyCode;
	    if (charCode == 46 && e.srcElement.value.split('.').length>1) {
	        return false;
	    }
	    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
	        return false;
	    return true;
	}

	function letrasDireccion(e){
		key = e.keyCode || e.which;
		tecla = String.fromCharCode(key).toLowerCase();
		letras = " áéíóúabcdefghijklmnñopqrstuvwxyz0123456789#*-:,°/ ";
		especiales = [8];

		tecla_especial = false
		for(var i in especiales){
		    if(key == especiales[i]){
		  	tecla_especial = true;
		  break;
		    } 
		}
		console.log(key);
		 
		if(letras.indexOf(tecla)==-1 && !tecla_especial)
		return false;
	}

	

	function soloLetras(e){
		key = e.keyCode || e.which;
		tecla = String.fromCharCode(key).toLowerCase();
		letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
		especiales = [8];

		tecla_especial = false
		for(var i in especiales){
		    if(key == especiales[i]){
		  	tecla_especial = true;
		  break;
		    } 
		}
		console.log(key);
		 
		if(letras.indexOf(tecla)==-1 && !tecla_especial)
		return false;
	};

	function soloNumeros(e){
	    var key = e.charCode;
	    // console.log(key);
	    return key >= 48 && key <= 57 || key==13;
	};

	function soloNumerosTelefono(e){

		var key = (e.keyCode ? e.keyCode : e.which);

		if (key == 8) { // backspace.
			return key;
		}
		else if(key == 13) { // enter.
			return key;
		}
	    else if(key == 32 || key == 45) { // backspace. guion
			return key;
		}
		else if(key>=47 && key<=57) { // is a number.
			return key;
		}
		else{ 
			return false;
		}
	}

	function tab_next(input, e){

		var TabIndexActual = $(input).attr('tabindex');
		var TabIndexSiguiente = parseInt(TabIndexActual) + 1;
		var CampoSiguiente = $('[tabindex='+TabIndexSiguiente+']');

		var keycode = (e.keyCode ? e.keyCode : e.which);

		if (keycode == '13'){

			if(CampoSiguiente.length > 0){

				CampoSiguiente.focus();
				return false;
			}
			else{
				return false;
			}
		}
	}

	const currency = function(number){
		return new Intl.NumberFormat('es-PE', {style: 'currency',currency: 'PEN', minimumFractionDigits: 2}).format(number);
	};
	
	const decimal = function(number,decimales){
		return new Intl.NumberFormat('es-PE', {style: 'decimal', minimumFractionDigits: decimales}).format(number);
	};

	const formatter = new Intl.NumberFormat('es-PE', {
		style: 'decimal',
		minimumFractionDigits: 4,
		maximumFractionDigits: 4
	});

	$(document).on('keypress','#razon_social_cliente_cu',function (e) {

		if ( $(this).val().trim().length > 0 ) {
			tab_next(this, e);
		}

	});

	$(document).on('keyup','#direccion_cuestionario',function () {

		this.value = this.value.replace(/[^a-zA-Z_0-9ñÑáéíóúÁÉÍÓÚ#/,.°\s-]/g, '');
		// tab_next(this, e);
		
	});

	$(document).on('keyup','#referencia_cuestionario',function () {

		this.value = this.value.replace(/[^a-zA-Z_0-9ñÑáéíóúÁÉÍÓÚ#/,.°\s-]/g, '');
	
	});

	$(document).on('keyup','#contacto_cuestionario',function () {

		this.value = this.value.replace(/[^a-zA-ZñÑáéíóúÁÉÍÓÚ\s-]/g, '');

	});


	$(document).on('keyup', '#telefono_cliente_cu', function () { 

	    this.value = this.value.replace(/[^0-9]+/g, '');
	    this.value = this.value.replace(/\s/g, '').trim();	    
 //      	this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

	});

	$(document).on('keyup','#telefono_contacto_cu', function (e){

		this.value = this.value.replace(/[^0-9]+/g, '');
		this.value = this.value.replace(/\s/g, '').trim();
    
      	// this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

	});


	$(document).on('keyup','#dni_ruc_cliente_cu', function (){
	
		this.value = this.value.replace(/[^0-9]+/g,'');
		
	});


	$(document).on('keyup', '#form_precio_servicio',function(){
		
		this.value = this.value.replace(/[^0-9\.]+/g, '');	    

		var val = $(this).val();

	    if ( val !== "" && isNaN(val)){

	        val = (val.substr(0,1).replace(/[^0-9\.\-]/, '') + val.substr(1).replace(/[^0-9\.]/, ''));
	        var raVal = val.split(".")

	        if ( raVal.length > 2 )

	            val = raVal[0] + "." + raVal.slice(1).join("");

	        $(this).val(val);
	    }
	})


	$(document).on('blur', '#form_precio_servicio',function(){

		// this.value = this.value.replace(/[^0-9.]+/g,'');
		this.value = this.value.trim() == "." || this.value.trim() == "-."  ? "0.00" : currency(this.value.replace(/[^0-9.]+/g,''));

	})

	$(document).on('keyup', '#text_total_cotizacion',function(){
		
		this.value = this.value.replace(/[^0-9\.]+/g, '');	    

		var val = $(this).val();

	    if ( val !== "" && isNaN(val)){

	        val = (val.substr(0,1).replace(/[^0-9\.\-]/, '') + val.substr(1).replace(/[^0-9\.]/, ''));
	        var raVal = val.split(".")

	        if ( raVal.length > 2 )

	            val = raVal[0] + "." + raVal.slice(1).join("");

	        $(this).val(val);
	    }
	})

	$(document).on('focus', '#text_total_cotizacion',function(){

		var precio = this.value.replace(/,/g, '');
		this.value = precio.replace("S/", "").trim();

	})

	$(document).on('blur', '#text_total_cotizacion',function(){

		// this.value = this.value.replace(/[^0-9.]+/g,'');
		this.value = this.value.trim() == "." || this.value.trim() == "-."  ? "0.00" : currency(this.value.replace(/[^0-9.]+/g,''));

	})


	$(document).on('keypress','#tabla_general_materiales .col_3',function(e){

		var columnaIndex = $(this)[0].cellIndex;
		var maxLength = $(this).attr("maxlength");
		
		if (columnaIndex == 2) {

			if ($(this).text().length >= maxLength) {
	            e.preventDefault();
	            return false;
	        }
	        else{
	        	var s = String.fromCharCode(e.charCode);
			    var containsDecimalPoint = /\./.test($(this).text());
			    return e.charCode === 0 || /\d/.test(s) || /\./.test(s) && !containsDecimalPoint;
			
			}
		}   
	})


	    function soloNumeros(e){

        var key = (e.keyCode ? e.keyCode : e.which);

        if(key == 8) { 
            return key;
        }
        else if(key>=47 && key<=57) { 
            return key;
        }
        else{ 
            return false;
        }
    }


    $(document).on('keyup','#detalle_telf', function (){

		this.value = this.value.replace(/[^0-9]+/g, '');	    
      	this.value = this.value.replace(/\s/g, '').trim();

      	// this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

    });


    $(document).on('keyup','#detalle_celular', function (){

		this.value = this.value.replace(/[^0-9]+/g, '');
		this.value = this.value.replace(/\s/g, '').trim();

      	// this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

    });

    function soloNumerosRepetir(e){
        
        var key = (e.keyCode ? e.keyCode : e.which);
        
        if(key == 8) { 
            return key;
        }
        else if(key>=49 && key<=53) { 
            return key;
        }else{
            return false;
        }
    }

    $(document).on('keypress','#repetir_notificacion_nota', function (e){

        if (!soloNumerosRepetir(e)){
            e.preventDefault();
        }
        if (this.value.length >= 1) {
            
            this.value = this.value.slice(1, 1);

        }
    });

    function soloHora(e){

        var key = (e.keyCode ? e.keyCode : e.which);

        if(key == 8) { 
            return key;
        }
        else if(key>=47 && key<=58) { 
            return key;
        }
        else{ 
            return false;
        }
    }

    $(document).on('keypress','#hora_nota', function (e){

        if (!soloHora(e)){
            e.preventDefault();
        }
    })

});