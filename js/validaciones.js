$(document).ready(function(){
	// console.log("Leyendo validaciones");
	
	function limpiar_form_ruc(){
		$('#razon_social_text').val('');
		// $('#fecha_actividad_text').val('');
		$('#nombre_comercial_text').val('');
		// $('#fecha_inscripcion_text').val('');
		$('#direccion_text').val('');
		$('#estado_text').val('');
		$('#condicion_text').val('');
		$('#ubigeo_text').val('');
		$('#departamento_text').val('');
		$('#provincia_text').val('');
		$('#distrito_text').val('');
	};
	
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
	};

	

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
		// console.log(key);
		 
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

		if(key == 8) { // backspace.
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



	$(document).on('keypress','#nombres_cliente_text',function (e) {
		 return soloLetras(event);  
	});

	$(document).on('keypress','#doc_cliente_imprimir', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#dni_cliente_text', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#detalle_dni_ruc', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#text_dni_recibido', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#telefono_cliente_text', function (e){
		if (!soloNumerosTelefono(e)){
	  		e.preventDefault();
	  	}
	});


	$(document).on('keypress','#form_nombres_text',function (e) {
		return soloLetras(event);  
	});

	$(document).on('keypress','#form_dni_text', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#form_telefono_text', function (e){
		if (!soloNumerosTelefono(e)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#telefono_cliente_ruc', function (e){
		if (!soloNumerosTelefono(e)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#ruc_text', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#text_costo', function (e){
		if (!isNumberKey(event)){
	  	e.preventDefault();
	  }
	});

	$(document).on('keypress', '#text_telefono_recibido', function(e){
		if (!soloNumerosTelefono(e)){
	  		e.preventDefault();
	  	}
	})

	$(document).on('keypress','#text_numeracion_inicial', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#text_numeracion_final', function (e){
		if (!soloNumeros(event)){
	  		e.preventDefault();
	  	}
	});

	$(document).on('keypress','#form_usuario_text', function (e){
		
		var key = (e.keyCode ? e.keyCode : e.which);
		
		if ( key == 32 ) {

			return false;
		}
		
	});

	$(document).on('keyup blur','#form_usuario_text', function (){
		
		this.value = this.value.replace(/\s+/g, '').trim();
		
	});

	$(document).on('keypress','#text_usuario_edit_form', function (e){
		
		var key = (e.keyCode ? e.keyCode : e.which);
		
		if ( key == 32 ) {

			return false;
		}
		
	});


	$(document).on('keyup blur','#text_usuario_edit_form', function (){
	
		this.value = this.value
        // Borrar todos los espacios
        .replace(/\s+/g, '')

        // Borrar espacio al final
        .trim();

	});

	$(document).on('keyup blur','#dni_cliente_text', function (){
		
		this.value = this.value.replace(/\s+/g, '').trim();
		var val = this.value;

	    if ( val !== "" && isNaN(val)){

	        val = val.replace(/[^0-9]+/g, '');
	        $(this).val(val);
	    }

	});


	$(document).on('keyup blur','#form_dni_text', function (){
	
		this.value = this.value.replace(/\s+/g, '').trim();
		var val = this.value;

	    if ( val !== "" && isNaN(val)){

	        val = val.replace(/[^0-9]+/g, '');
	        
	        $(this).val(val);
	    }

	});


	$(document).on('keyup blur','#telefono_cliente_text', function (e){
        
        this.value = this.value.replace(/[^0-9]+/g, '');	    
      	this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

    });

    $(document).on('keyup blur',' #telefono_cliente_ruc', function (){
        
        this.value = this.value.replace(/[^0-9]+/g, '');	    
      	this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

    });

    $(document).on('keyup blur','#form_telefono_text', function (){
       	
       	this.value = this.value.replace(/[^0-9]+/g, '');	    
      	this.value = this.value.replace(/\s/g, '').replace(/([0-9]{3})/g, '$1 ').trim();

    });



});