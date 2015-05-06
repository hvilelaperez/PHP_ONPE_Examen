<?php

require_once("onpe/configuracion.php");
require_once ('librerias/jpgraph/jpgraph.php');
require_once ('jpgraph/jpgraph_bar.php');
require_once("dao/OTROS/resultado.class.php");
require_once("dao/OTROS/fecha_hora.class.php");

#fecha de actualización
$objFecha = new fecha_hora();
$objFecha->setDb($db);
$objFecha->setSmarty($smarty);
$objFecha->actualizacionRev();

$objResultado = new resultado();
$objResultado->setDb($db);
$objResultado->setSmarty($smarty);

$arrayRes = $objResultado->getResultadoxAutoridadBarra();

$data =  array();
$color = array('#005EBC','#9BA4B7','#9AEB67','#FF4A26','#FDFF98','#6B7EFF','#BCE02E','#E0642E','#E0D62E','#2E97E0','#02927F','#FF005A','#002B89','#687184','#67B834','#CC1700');

//$graph->yaxis->SetTickPositions(array(0,50,100,150,200,250,300,350), array(25,75,125,175,275,325));

$data1y=array(15000);
$data2y=array(15000);
 
// Create the graph. These two calls are always required
$graph = new Graph(700,400);    
$graph->SetShadow();
$graph->img->SetMargin(40,320,20,20);
// Create the bar plots
$barra = array();
$valores = array();
//var_dump($arrayRes);
$autoridades = array();

$LetraAcento = array("Á", "É", "Í", "Ó", "Ú", "Ñ");
$LetraAcentoCodigo = array("&#xC1;", "&#xC9;", "&#xCD;", "&#xD3;", "&#xDA;", "&#xD1;");

for($i=0;$i<count($arrayRes);$i++)
{
	$valores[] = $arrayRes[$i]["VOTOS"];
	$b1plot = new BarPlot(array($arrayRes[$i]["VOTOS"]));
	$b1plot->SetFillColor($color[$i]);
	$b1plot->SetLegend(str_replace($LetraAcento,$LetraAcentoCodigo,$arrayRes[$i]["CANDIDATO"]));
	$barra[] = $b1plot;
}

$max = max($valores);
$graph->SetScale("textlin",0,$max+5*pow(10,(strlen($max)-2)));

$gbplot = new GroupBarPlot($barra);
$graph->Add($gbplot);
 
$graph->xaxis->SetTickLabels(array('VOTOS'));
$graph->yaxis->HideTicks();
$graph->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->xaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->SetLabelFormat('%d');
$graph->legend->Pos(0.01, 0.09,'right','top');
$graph->legend->SetColumns(1);
$graph->legend->SetFrameWeight(1);
$graph->SetBox(false);
$graph->graph_theme=null;

for($i=0;$i<count($arrayRes);$i++)
{
	$barra[$i]->SetColor('white');
	$barra[$i]->SetFillColor($color[$i]);
}	

//$graph->Stroke("ejm.jpg");
$graph->Stroke();

?>	