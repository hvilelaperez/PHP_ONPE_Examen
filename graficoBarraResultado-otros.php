<?php

require_once("onpe/configuracion.php");
require_once ('librerias/jpgraph/jpgraph.php');
require_once ('librerias/jpgraph/jpgraph_bar.php');
require_once("dao/OTROS/resultado.class.php");

$objResultado = new resultado();
$objResultado->setDb($db);
$objResultado->setSmarty($smarty);

if ($_GET["ubigeo"] == "") $utipo = "nacion";
elseif (substr($_GET["ubigeo"],2,4)=="0000") $utipo = "dep";
elseif (substr($_GET["ubigeo"],4,2)=="00")   $utipo = "prov";

$color = array('#005EBC','#9BA4B7','#9AEB67','#FF4A26','#FDFF98','#6B7EFF','#BCE02E','#E0642E','#E0D62E','#2E97E0','#02927F','#FF005A','#002B89','#687184','#67B834','#CC1700');
$arrayRes = $objResultado->getResultadosXUbigeo( $_GET["ubigeo"], $_GET["tipoElec"], $utipo );

$total_votos = 0;
for($i=0;$i<count($arrayRes);$i++)	$total_votos+=$arrayRes[$i]["TOTAL_VOTOS"];

$graph = new Graph(650,450);    
$graph->SetShadow();
$graph->img->SetMargin(40,20,20,200);
$barra = array();

$LetraAcento = array("Á", "É", "Í", "Ó", "Ú", "Ñ");
$LetraAcentoCodigo = array("&#xC1;", "&#xC9;", "&#xCD;", "&#xD3;", "&#xDA;", "&#xD1;");

for($i=0;$i<count($arrayRes);$i++)
{
	$porcentaje = number_format($arrayRes[$i]["TOTAL_VOTOS"]/$total_votos*100,2);
	$b1plot = new BarPlot(array($porcentaje));
	$b1plot->SetLegend(str_replace($LetraAcento,$LetraAcentoCodigo,$arrayRes[$i]["CANDIDATO"])." ".$porcentaje."%");
	$barra[] = $b1plot;
}


$graph->SetScale("textlin",0,100);

$gbplot = new GroupBarPlot($barra);
$graph->Add($gbplot);
 
$graph->xaxis->SetTickLabels(array('PORCENTAJE DE VOTOS'));
$graph->yaxis->HideTicks();
$graph->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->xaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->SetLabelFormat('%d');

$graph->legend->Pos(0.3, 0.99,'left','bottom');
$graph->legend->SetColumns(1);
$graph->legend->SetFrameWeight(1);
$graph->SetBox(false);
$graph->graph_theme=null;
for($i=0;$i<count($arrayRes);$i++)
{
	$barra[$i]->value->SetFormat('%01.2f%%');
	$barra[$i]->SetWidth(40);
	$barra[$i]->SetColor('white');
	$barra[$i]->SetFillColor($color[$i]);

	$barra[$i]->value->Show();
}

$graph->Stroke();

?>	