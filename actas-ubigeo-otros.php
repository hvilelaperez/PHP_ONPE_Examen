<?php
require_once("onpe/configuracion.php");
$tipoProc = $_GET["tipoProc"];	
$cache_id = "Actas-Ubigeo-html.tpl";
# Si el cache caduc� nos conectamos a la bd y/o generamos el contenido din�mico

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

# Definimos el tiempo de duraci�n del cache
# Obtenemos un ID �nico por p�gina (incluso las din�micas)
# Mostramos la plantilla
//$smarty->display($tipoProc."/Actas-Ubigeo-html.tpl",$cache_id);
$smarty->display("OTROS/Actas-Ubigeo-html.tpl",$cache_id);