<?php
require_once("onpe/configuracion.php");
$tipoProc = $_GET["tipoProc"];
# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
$cache_id = "Actas-Numero-html.tpl";
if(!$smarty->isCached($cache_id)) {
	# Include comun dinamico (Se debe utilizar en todas las p�ginas
	require_once("onpe/comun.php");
	include_once ("onpe/core.class.php");
	#indicamos que estamos trabajando con ajax
	$smarty->assign("incl","U");
	
	#enviamos la fecha y hora
	require_once("dao/OTROS/fecha_hora.class.php");
	$objFecha = new fecha_hora();
	$objFecha->setDb($db);
	$objFecha->setSmarty($smarty);
	$objFecha->actualizacionRev();
	

}

# Mostramos la plantilla
$smarty->display("OTROS/Actas-Numero-html.tpl",$cache_id);