<?php
require_once("onpe/configuracion.php");
require_once("onpe/comun.php");
require_once ("onpe/core.class.php");
if($_POST){

	require_once("dao/".$_POST["tipoProc"]."/".$_POST["_clase"].".class.php"); 

	$obj = new $_POST["_clase"]($_POST);
	$obj->setDb($db);
	$obj->setSmarty($smarty);
	if(method_exists($obj,$_POST["_accion"])){
		$obj->$_POST["_accion"]($_POST);
	}
}