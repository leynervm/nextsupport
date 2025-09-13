<?php

include('../supportnext2021/conexion.php');

$consulta = "SELECT * FROM CLIENTE";
$ejecutar = pg_query($conexion,$consulta);
$numRows = pg_num_rows($ejecutar);
$numFilas = 17;
$partida = 1;
$numPaginas = ceil($numRows/$numFilas);
$lista = '';
$tabla = '';

$json = array();

if($_POST['page'] > 1){
  
  $partida = $_POST['page'];
  $limit = ($partida - 1) * $numFilas;
  
}
else{
  $limit = 0;
}

$consulta = "SELECT * FROM CLIENTE";

if($_POST['query'] != ''){
	$buscar = ($_POST['query']);
  	$consulta .= " WHERE DNI_RUC LIKE '$buscar%'";
}

$consulta .= " ORDER BY DNI_RUC ASC";
$consulta_busqueda = $consulta . " LIMIT $numFilas OFFSET $limit";

$ejecutar = pg_query($conexion,$consulta);
$total_data = pg_num_rows($ejecutar);

$ejecutar = pg_query($conexion,$consulta_busqueda);

$mostrar = $limit + $numFilas;

if (($limit + $numFilas) > $total_data) {
	$mostrar = $total_data;
}


$numPaginas = ceil($total_data/$numFilas);
$previous_link = '';
$next_link = '';
$page_link = '';
$paginaActual = $partida;

if ($numPaginas == 0) {
	$numPaginas = 1 ;
}

if($numPaginas > 7) {
  if($paginaActual < 5) {
    for($count = 1; $count <= 5; $count++) {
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
  for($count = 1; $count <= $numPaginas; $count++) {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++) {

  if($paginaActual == $page_array[$count]) {
    $page_link .= '
    <li class="page-item active">
      <span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;

    if($previous_id > 0) {
      $previous_link = '<li class="page-item"><span class="page-link" id="'.$previous_id.'"><i class="fa fa-chevron-left"></i></span></li>';
    }
    else {
      $previous_link = '
      <li class="page-item disabled">
        <span class="page-link"><i class="fa fa-chevron-left"></i></span>
      </li>
      ';
    }

    $next_id = $page_array[$count] + 1;

    if($next_id > $numPaginas) {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link"><i class="fa fa-chevron-right"></i></a>
      </li>
        ';
    }
    else {
      $next_link = '<li class="page-item"><span class="page-link" id="'.$next_id.'"><i class="fa fa-chevron-right"></i></span></li>';
    }

  }
  else {
    if($page_array[$count] == '...') {
      $page_link .= '
      <li class="page-item disabled">
          <span class="page-link">...</span>
      </li>
      ';
    }
    else {
      $page_link .= '
      <li class="page-item"><span class="page-link" id="'.$page_array[$count].'">'.$page_array[$count].'</span></li>
      ';
    }
  }
}

if($total_data > 0) {
  while($row = pg_fetch_array($ejecutar)) {
    $tabla .= '
    <tr>
      <td>'.$row[1].'</td>
      <td>'.$row[0].'</td>
      <td>'.$row[2].'</td>
      <td>'.$row[3].'</td>
    </tr>
    ';
  }
}
else {
  $tabla .= '
  <tr>
    <td colspan="4" align="center">No Data Found</td>
  </tr>
  ';
}


$lista .= $previous_link . $page_link . $next_link;


$json = array('tabla' => $tabla, 'lista' => $lista, 'mostrar' => $mostrar, 'total_rows' => $total_data);

echo json_encode($json);

?>