<?php

require_once("onpe/configuracion.php");
# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
if (!$smarty->isCached('index-html.tpl')) {
    # Include comun dinamico (Se debe utilizar en todas las p�ginas
    require_once("onpe/comun.php");
}

# Definimos el tiempo de duraci�n del cache
$smarty->cache_lifetime = _CACHE_LIFETIME;
# Obtenemos un ID �nico por p�gina (incluso las din�micas)
$cache_id = "index-html.tpl";
$smarty->assign("cache_id", $cache_id);
# Mostramos la plantilla
$smarty->display("index-html.tpl", $cache_id);