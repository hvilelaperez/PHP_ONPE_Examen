<?php

require_once("onpe/configuracion.php");


# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
$cache_id_agregado = "";

# Obtenemos un ID �nico por p�gina (incluso las din�micas)
$cache_id = "OTROS/Resumen-General-html.tpl";

if ( !$smarty->isCached( $cache_id ) ) {

    # Include comun dinamico (Se debe utilizar en todas las p�ginas
    require_once ("onpe/comun.php");
    include_once ("onpe/core.class.php");
    include_once ("dao/OTROS/resumen_otros.class.php");
    #enviamos la fecha y hora
    require_once("dao/OTROS/fecha_hora.class.php");

    $objFecha = new fecha_hora();
    $objFecha->setDb( $db );
    $objFecha->setSmarty( $smarty );
    $objFecha->actualizacionRev();

    $objResumen = new resumen_otros();
    $objResumen->setDb( $db );
    $objResumen->setSmarty( $smarty );
    $objResumen->getResumenRev( "" );

}

# Mostramos la plantilla
$smarty->display("OTROS/Resumen-General-html.tpl", $cache_id );
