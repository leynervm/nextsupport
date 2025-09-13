<!DOCTYPE html>
<html>
  <head>
    <title>Live Data Search with Pagination in PHP using Ajax</title>
    <script src="../js/jquery.js"></script>
    <script src="js.js"></script>
    <link rel="stylesheet" href="../css/bootstrap_4.css">
    <link rel="stylesheet" href="../css/mis-estilos.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    
    <!-- <link rel="stylesheet" href="https://unpkg.com/placeholder-loading/dist/css/placeholder-loading.min.css"> -->
  </head>
  <body>
    <br />
    <div class="container">
      <h3 align="center">Live Data Search with Pagination in PHP PostgreSQL using Ajax</h3>
      <br />
      <div class="card">
        <div class="card-header">Dynamic Data</div>
        <div class="card-body">
          <div class="form-group">
            <input type="text" name="search_box" id="search_box" class="form-control" placeholder="Type your search query here" />
          </div>
          <div class="table-responsive" style="background : #FFF !important;">
            <!-- <label>Total Registros</label> -->
            <table class="table table-striped table-hover" style="background : #FFF !important;">
              <thead>
                <tr>
                  <th>DOCUMENTO</th>
                  <th>CLIENTE</th>
                  <th>DIRECCION</th>
                  <th>TELEFONO</th>
                </tr>
              </thead>
              <tbody id="dynamic_content">
                  
              </tbody>
            </table>
          </div>
          <div class="row col-sm-12 justify-content-center">
            <p class="px-3 text-center" id="ver_registros">Ver 8 de 129 registros</p>
            <ul class="pagination mouse text-center" id="pagination">
              
            </ul>
          </div> 
        </div>
      </div>
    </div>
  </body>
</html>