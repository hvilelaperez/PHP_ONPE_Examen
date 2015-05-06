<?php
require_once("librerias/dompdf/dompdf_config.inc.php");
require_once("onpe/configuracion.php");
require_once("dao/OTROS/resultado.class.php");
require_once("dao/OTROS/fecha_hora.class.php");

$objFecha = new fecha_hora();
$objFecha->setDb( $db );
$objFecha->setSmarty( $smarty );
$objFecha->actualizacionRev();

$objResultado = new resultado();
$objResultado->setDb($db);
$objResultado->setSmarty($smarty);

$arrayRes = $objResultado->getResultadoxAutoridadBarra();
$smarty->assign( "_resultados", $arrayRes );


# Mostramos la plantilla
$html = $smarty->fetch("OTROS/pdf_candidatos-html.tpl", $cache_id );
//echo $html;
$dompdf = new DOMPDF(); 
$dompdf->load_html($html);
$dompdf->render();
$dompdf->stream("ResultadoCandidatos.pdf");