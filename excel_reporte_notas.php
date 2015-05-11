<?php
require_once("onpe/configuracion.php");
require_once("dao/OTROS/ExamenPostulante.class.php");


$objExamenPostulante = new ExamenPostulante();
$objExamenPostulante->setDb($db);
$objExamenPostulante->setSmarty($smarty);

$html = $objExamenPostulante->getReporteNotasExamenExcel($_GET["estado"]);
header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=reporte_notas.xls");  //File name extension was wrong
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private",false);


echo $html;