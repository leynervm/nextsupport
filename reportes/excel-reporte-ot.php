<style type="text/css">
    table tr {
        text-align: general;
        vertical-align: top;

    }

    .xl65 {
        mso-style-parent: style0;
        mso-number-format: "\@";
    }
</style>

<?php

session_start();
setlocale(LC_TIME, 'es_ES.UTF-8');
setlocale(LC_TIME, 'spanish');
date_default_timezone_set("America/Lima");
include('../supportnext2021/conexion.php');
include("../supportnext2021/class-conexion.php");
include("../supportnext2021/class-privilegio-usuario.php");

$obj = new privilegios();
$filename = "REPORTE OT ";

if (isset($_POST['filtro'])) {

    $filtro = ($_POST['filtro']);
    $search = ($_POST['search']);

    $filename .= $filtro;
    $consulta = "SELECT * FROM INGRESO WHERE ESTADO NOT IN ('ANULADO')";

    if ($filtro == "PENDIENTE" || $filtro == "EN PROCESO" || $filtro == "EN VALIDACION" || $filtro == "DERIVADO" || $filtro == "REALIZADO" || $filtro == "ENTREGADO") {
        $consulta .= " AND STATUS = '$filtro'";
    } else if ($filtro == "GARANTÍA" || $filtro == "GARANTÍA TIENDA") {
        $consulta .= " AND SERVICIO = '$filtro'";
    } else if ($filtro == "SERIE") {
        if (trim($search !== "")) {
            $filename .= " SERIE " . $search;
            $consulta .= " AND SERIE LIKE '$search%'";
        }
    } else {
    }

    $ejecutar = pg_query($conexion, $consulta);

    $salida =
        '<table border="1" bordercolor="#2f75b5">
			<thead>
				<th bgcolor="#b4c6e7">OT</th>
                <th bgcolor="#b4c6e7">FECHA INGRESO</th>
                <th bgcolor="#b4c6e7">CLIENTE</th>
                <th bgcolor="#b4c6e7">EQUIPO</th>
                <th bgcolor="#b4c6e7">MARCA</th>
                <th bgcolor="#b4c6e7">TIPO SERVICIO</th>
                <th bgcolor="#b4c6e7">FALLA / SERVICIO</th>
				<th bgcolor="#b4c6e7">STATUS</th>
                <th bgcolor="#b4c6e7">FECHA SALIDA</th>
                <th bgcolor="#b4c6e7">USUARIO SALIDA</th>
				<th bgcolor="#b4c6e7">COSTO</th>
		    </thead>';

    if (pg_num_rows($ejecutar) > 0) {

        foreach (pg_fetch_all($ejecutar) as $d) {

            $equipo = "";
            $marca = "";
            $cliente = "";

            if ($d["id_equipo"] !== null) {
                $equipo = $obj->equipo($d["id_equipo"])->equipo;
            }
            if ($d["id_marca"] !== null) {
                $marca = $obj->marca($d["id_marca"])->marca;
            }
            if ($d["dni_ruc"] !== null) {
                $cliente = $obj->cliente($d["dni_ruc"])->nombre_razon_social;
            }

            $fecha_salida = "";
            $usuario_salida = "";
            $detalle = $obj->detalle_ingreso($d["otm"]);

            if ($detalle) {
                foreach ($detalle as $dt) {

                    $status = $obj->status($dt["id_status"])->status;
                    if ($status == "ENTREGADO") {
                        $fecha_salida = date("d/m/Y", strtotime($dt["fecha"]));
                        $usuario_salida = ($dt["informacion"]);
                        $usuario_salida = str_replace("ENTREGADO POR EL USUARIO : ", "", $usuario_salida);
                    }
                }
            }

            $salida .= '
			<tr>
                <td class="xl65" align="center">' . $d["otm"] . '</td>
                <td align="center">' . date("d/m/Y", strtotime($d["fecha"])) . '</td>
                <td align="left">' . (str_replace('"', "", $cliente)) . '</td>
                <td align="center">' . $equipo . '</td>
                <td align="center">' . $marca . '</td>
                <td align="center">' . ($d["servicio"]) . '</td>
                <td align="justify">' . (trim($d["falla"])) . '</td>
                <td align="center">' . $d["status"] . '</td>
                <td align="center">' . $fecha_salida . '</td>
                <td align="center">' . $usuario_salida . '</td>
                <td align="center">' . number_format($d["costo_servicio"], 2, '.', '') . '</td>
			</tr>';
        }
    }

    $salida .= '</table>';

    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=" . $filename . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    echo $salida;
}

?>