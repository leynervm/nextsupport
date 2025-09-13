  $(document).ready(function(){

    load_data(1);

    function load_data(page, query = '') {
      $.ajax({
        url:"paginationPrueba.php",
        method:"POST",
        data:{page:page, query:query},
        success:function(respuesta) {
          var datos = JSON.parse(respuesta);
          // console.log(datos);
          $('#dynamic_content').html(datos.tabla);
          $('#pagination').html(datos.lista);
          $('#ver_registros').text('Ver ' +datos.mostrar + ' de ' + datos.total_rows + ' registros');
          
        }
      });
    }

    $(document).on('click', '.page-link', function(){

      // var page = $(this).data('page_number');
      var page = $(this).attr('id');
      // console.log($(this)[0]);
      console.log(page);
      var query = $('#search_box').val();
      load_data(page, query);

    });

    $('#search_box').keyup(function(){
      var query = $('#search_box').val();
      load_data(1, query);
    });

  });