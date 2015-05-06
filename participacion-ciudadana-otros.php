<?php

require_once("onpe/configuracion.php");

$ubigeo = $_GET["ubigeo"];
$tipoCobertura = $_GET["tipoCobertura"];
$pantalla = $_GET["pantalla"];
$tipoElec = "";

# Obtenemos un ID �nico por p�gina (incluso las din�micas)
$cache_id = "participacion-ciudadania-html.tpl" . $ubigeo."-".$tipoCobertura."-".$pantalla;
# Si el cache caduco nos conectamos a la bd y/o generamos el contenido dinamico
if (!$smarty->isCached('participacion-ciudadania-html.tpl')) {
    # Include comun dinamico (Se debe utilizar en todas las p�ginas
    require_once("onpe/comun.php");
    include_once("onpe/core.class.php");

    /*if ($tipoProc == "Total") {
        require_once ("dao/CPR/fecha_hora.class.php");
        require_once ("dao/participacion_ciudadana.class.php");
        require_once ("dao/CPR/participacion_ciudadana_detalle.class.php");
    } else {
        require_once ("dao/" . $tipoProc . "/fecha_hora.class.php");
        require_once ("dao/" . $tipoProc . "/participacion_ciudadana.class.php");
        require_once ("dao/" . $tipoProc . "/participacion_ciudadana_detalle.class.php");
    }*/
	require_once ("dao/OTROS/fecha_hora.class.php");
  require_once ("dao/OTROS/participacion_ciudadana.class.php");
	require_once ("dao/OTROS/ubigeo.class.php");
    #fecha de actualizaci�n
    $objFecha = new fecha_hora();
    $objFecha->setDb($db);
    $objFecha->setSmarty($smarty);
	$objFecha->actualizacionRev();
	
    $objParticipacion_Ciudadana = new participacion_ciudadana();
    $objParticipacion_Ciudadana->setDb($db);
    $objParticipacion_Ciudadana->setSmarty($smarty);
	
	if ((substr($ubigeo,0,2) == "01") || (substr($ubigeo,0,2) == "25"))
		$tipoElec = "02";
	else
		$tipoElec = "01";
	
	if ($ubigeo <> "Todos")
	{
		$objUbigeo = new ubigeo();
		$objUbigeo->setDb($db);
		$objUbigeo->setSmarty($smarty);
		
		if (substr($ubigeo,0,2) <> "00")
		{
			$departamento = $objUbigeo->getDepartamento(substr($ubigeo,0,2)."0000",$tipoElec);
			if (count($departamento))
				$smarty->assign("departamento", $departamento[0]["DESC_DEP"] );
			else
				$smarty->assign("departamento", "" );
		}
		else
			$smarty->assign("departamento", "" );
		
		if (substr($ubigeo,2,2) <> "00")
		{
			$provincia    = $objUbigeo->getProvincia(substr($ubigeo,0,4)."00",$tipoElec);
			if (count($provincia))
				$smarty->assign("provincia", $provincia[0]["DESC_PROV"] );
			else
				$smarty->assign("provincia", "" );
		}
		else
			$smarty->assign("provincia", "" );
		
		if (substr($ubigeo,4,2) <> "00")
		{
			$distrito     = $objUbigeo->getDistrito($ubigeo,$tipoElec);
			if (count($distrito))
				$smarty->assign("distrito", $distrito[0]["DESC_DIST"] );
			else
				$smarty->assign("distrito", "" );
		}
		else
			$smarty->assign("distrito", "" );
			
	}
	else
	{
		$smarty->assign("departamento", "" );
		$smarty->assign("provincia", "" );
		$smarty->assign("distrito", "" );
	}
	
	if ($pantalla == "Pie")
	{
		if ($tipoCobertura == "Nacional")
			$objParticipacion_Ciudadana->getPartCiud($tipoCobertura,$ubigeo);
		elseif ($tipoCobertura == "Extranjero")
			$objParticipacion_Ciudadana->getPartCiud($tipoCobertura,$ubigeo);
		elseif ($tipoCobertura == "Total")
			$objParticipacion_Ciudadana->getPartCiud($tipoCobertura,"");
	}
	elseif ($pantalla == "Lista")
	{
		if ($tipoCobertura == "Nacional")
			$objParticipacion_Ciudadana->getPartCiudDetalle($tipoCobertura,$ubigeo);
		elseif ($tipoCobertura == "Extranjero")
			$objParticipacion_Ciudadana->getPartCiudDetalle($tipoCobertura,$ubigeo);
		elseif ($tipoCobertura == "Total")
			$objParticipacion_Ciudadana->getPartCiudDetalle($tipoCobertura,"");
	}
    
}
$smarty->assign("ubigeo", $ubigeo );
$smarty->assign("tipoCobertura", $tipoCobertura );
$smarty->assign("pantalla", $pantalla );
$smarty->display("OTROS/participacion-ciudadania-html.tpl", $cache_id);
# Mostramos la plantilla
