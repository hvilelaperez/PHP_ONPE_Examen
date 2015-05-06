<?php

require_once ("onpe/configuracion.php");

# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
$tipoProc = $_GET["tipoProc"];
$cache_id_agregado = $_GET["tipoElec"] . "-" . $_GET["distrito"] . "-" . $tipoProc;
# Obtenemos un ID �nico por p�gina (incluso las din�micas)
$cache_id = "Resultados-Candidato-html.tpl" . $cache_id_agregado;
if (!$smarty->isCached($cache_id)) {
    # Include comun dinamico (Se debe utilizar en todas las p�ginas
    require_once("onpe/comun.php");
    include_once ("onpe/core.class.php");

    #enviamos la fecha y hora
    require_once("dao/OTROS/fecha_hora.class.php");
    $objFecha = new fecha_hora();
    $objFecha->setDb($db);
    $objFecha->setSmarty($smarty);
    $objFecha->actualizacionRev();

}

# Mostramos la plantilla
$smarty->display("OTROS/Resultados-Candidato-html.tpl", $cache_id);
