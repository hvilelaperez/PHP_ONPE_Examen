<?php

require_once("onpe/configuracion.php");

$tipoProc = $_GET["tipoProc"];
$tipoElec = $_GET["tipoElec"];

# Obtenemos un ID �nico por p�gina (incluso las din�micas)
$cache_id = "participacion-ciudadania-html.tpl" . $tipoElec . "-" . $tipoProc;
# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
if (!$smarty->isCached('participacion-ciudadania-html.tpl')) {
    # Include comun dinamico (Se debe utilizar en todas las p�ginas
    require_once("onpe/comun.php");
    include_once("onpe/core.class.php");

    require_once ("dao/" . $tipoProc . "/fecha_hora.class.php");
    require_once ("dao/" . $tipoProc . "/participacion_ciudadana.class.php");
    require_once ("dao/" . $tipoProc . "/participacion_ciudadana_detalle.class.php");
    #fecha de actualizaci�n
    $objFecha = new fecha_hora();
    $objFecha->setDb($db);
    $objFecha->setSmarty($smarty);
    $objPart = new participacion_ciudadana();
    $objPart->setDb($db);
    $objPart->setSmarty($smarty);
    $objFecha->actualizacionRev();

    $objPart->getPartCiudRev("TOT");
    $smarty->assign("tipoElec", $tipoElec);
}

# Mostramos la plantilla
$smarty->display($tipoProc . "/participacion-ciudadania-html.tpl", $cache_id);