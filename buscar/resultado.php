
<div class="container-fluid" id="grad1">
    <div class="row justify-content-center mt-0">
        <div class="col-sm-12 col-md-12 px-0">
            <div class="card bg-transparent">
                <h2 class="text-light" id="titleResult"><i class="fa fa-mouse-pointer mr-2"></i>Resultados de búsqueda : &nbsp;<strong id="otmResult"></strong></h2>
               <div class="row px-3">
                    <div class="col-sm-12">
                        <ul id="datosResult" class="row justify-content-center">
                            <li class="itemResult " id="cliente"><strong id="clienteResult"></strong></li>
                            <li class="itemResult " id="equipo"><strong id="equipoResult"></strong></li>
                            <li class="itemResult " id="marca"><strong id="marcaResult"></strong></li>
                            <li class="itemResult " id="modelo"><strong id="modeloResult"></strong></li>
                            <li class="itemResult " id="serie"><strong id="serieResult"></strong></li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <form id="msform">
                            <ul id="progressbar" class="text-light">
                                <li class="estado_item" id="ingreso"><strong>Equipo Ingresado</strong></li>
                                <li class="estado_item" id="proceso"><strong>En proceso</strong></li>
                                <li class="estado_item " id="realizado"><strong>Realizado</strong></li>
                                <li class="estado_item " id="entregado"><strong>Entregado</strong></li>
                            </ul>
                            <fieldset id="fieldset"></fieldset>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>

// $(document).ready(function(){

    // var current_fs, next_fs, previous_fs; //fieldsets
    // var opacity;
    // var fieldset = $('#fieldset');
    // fieldset.hide();


    // current_fs=`
    // <div class="form-card">
    //     <h2 class="fs-title">Equipo Ingresado</h2> 
    //     <div class="row justify-content-center">
    //         <div class="col-8 col-sm-8 text-center">
    //             <p>YA TENEMOS REGISTRADO LA INFORMACIÓN DE SU EQUIPO !</p>
    //         </div>
    //     </div>
    // </div>
    // <a class="action-button returnSearch" href="#">Volver</a>`;

    // fieldset.fadeIn(600).html(current_fs);


    // $(".next").click(function(){

    //     current_fs = $(this).parent();
    //     next_fs = $(this).parent().next();
    //     console.log(current_fs);
    //     console.log(next_fs);

    //     //Add Class Active
    //     $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

    //         //show the next fieldset
    //         next_fs.show();
    //         //hide the current fieldset with style
    //         current_fs.animate({opacity: 0}, {
    //             step: function(now) {
    //             // for making fielset appear animation
    //             opacity = 1 - now;

    //             current_fs.css({
    //                 'display': 'none',
    //                 'position': 'relative'
    //             });
    //             next_fs.css({
    //                 'opacity': opacity});
    //             },
    //             duration: 600
    //     });
    // });

    // $(".previous").click(function(){

    //     current_fs = $(this).parent();
    //     previous_fs = $(this).parent().prev();

    //     //Remove class active
    //     $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

    //     //show the previous fieldset
    //     previous_fs.show();

    //     //hide the current fieldset with style
    //     current_fs.animate({opacity: 0}, {
    //         step: function(now) {
    //         // for making fielset appear animation
    //         opacity = 1 - now;

    //         current_fs.css({
    //             'display': 'none',
    //             'position': 'relative'
    //         });
    //         previous_fs.css({
    //             'opacity': opacity});
    //         },
    //         duration: 600
    //     });
    // });

// });

</script>