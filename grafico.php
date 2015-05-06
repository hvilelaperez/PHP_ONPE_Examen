<?php

require_once("onpe/configuracion.php");
require_once ('librerias/jpgraph/jpgraph.php');
require_once ('librerias/jpgraph/jpgraph_pie.php');
require_once ('librerias/jpgraph/jpgraph_pie3d.php');
$_tot_participacion = $_GET["_tot_participacion"];
$_tot_ausentismo = $_GET["_tot_ausentismo"];
if ($_tot_participacion == 0 && $_tot_ausentismo == 0) {
    exit;
}
$data = array($_tot_participacion, $_tot_ausentismo);
$graph = new PieGraph(650, 390, "auto");
$graph->SetShadow();
$theme_class = new VividTheme;
$graph->SetTheme($theme_class);
$p1 = new PiePlot3D($data);
$p1->SetCenter(0.5, 0.4);
$p1->SetSize(0.5);
$p1->SetShadow();
$p1->SetLegends(array('Participaci&#xF3;n', 'Ausentismo'));
$p1->value->SetFont(FF_ARIAL, FS_BOLD, 13);
$p1->value->SetFormat('%01.2f%%');
$p1->SetHeight(20);
$p1->ExplodeAll(5);
$p1->SetShadow();

$p1->SetSliceColors(array('#1E90FF', '#2E8B57', '#ADFF2F', '#DC143C', '#BA55D3'));
$graph->legend->SetFont(FF_ARIAL, FS_BOLD, 13);
$graph->legend->Pos(0.3, 0.83);
$graph->legend->SetFillColor("white@1.0");
$graph->Add($p1);
//@unlink("imagen1.jpg");
$graph->Stroke();
?>	