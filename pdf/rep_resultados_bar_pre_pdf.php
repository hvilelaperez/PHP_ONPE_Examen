<?php require ("../../../config/config.php"); ?>
<?php require ("../../../librerias/funciones.php"); ?>
<?php require ("../../../librerias/pdftable/mem_image.php"); ?>
<?php define('FPDF_FONTPATH','font/'); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<? 
/*
 @Creamos el OBJ PDF
*/
	$pdf = new MEM_IMAGE('portrait','mm','A3');
	$pdf->AliasNbPages();
	$pdf->AddPage();
	$pdf->SetTopMargin(23); 
/*
 @Fin
*/	
?>
<?
/*
 @Encabezado del reporte
*/ 
$tabla1='
<table border="0" align="center">
<tr> <td align="center">Elecciones Presidenciales 2011</td></tr>
<tr> <td align="center">'.html_entity_decode("GRÁFICO DE RESULTADOS ELECCIONES 2011 NACIÓN").'</td></tr> 
</table>';
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(255,255,255);
$pdf->SetTextColor(29,83,154);
$pdf->htmltable($tabla1);
/*
 @Fin	
*/
/*
 @Avance de actas contabilizadas
*/ 
$consulta	=	"SELECT  
					TO_CHAR((SELECT PACTAS_COMP FROM TAB_RESUMEN_PRE),'999.999') PACTAS_COMP,
					(SELECT TO_CHAR(FFECH_PARAM,'DD/MM/YYYY') FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA') FECHA,
					(SELECT TO_CHAR(FFECH_PARAM,'HH24:MI:SS') FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA') HORA
				FROM DUAL";
$rs			=	consultar($conexion, $consulta);		
	if($fila	=	extraer($rs)){
		$_pactas_comp	=	$fila["PACTAS_COMP"];
		$_fecha			=	$fila["FECHA"];
		$_hora			=	$fila["HORA"];
	}else{
		$_pactas_comp	=	"0";
		$_fecha			=	"--/--/----";
		$_hora			=	"--:--:--";
	}

$tabla2='
<table border="0" align="center">
<tr>
 <td align="center">Actualizado al '.number_format($_pactas_comp,3,'.',',').'% de actas contabilizadas el '.$_fecha.' a las '.$_hora.' h </td>
</tr>
<tr>
 <td>&nbsp;</td>
</tr>
<tr>
 <td align="center">&nbsp;</td>
</tr>
</table>';
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(255,255,255);
$pdf->SetTextColor(29,83,154);
$pdf->htmltable($tabla2);
/*
 @Fin	
*/
/*
 @Imagen Principal
*/
include ("../../../librerias/libgraf/jpgraph.php");
include ("../../../librerias/libgraf/jpgraph_bar.php");
include ("../../../librerias/libgraf/jpgraph_iconplot.php");
require ("../rep/rep_resultados_bar_pre_con.php");

//CALCULO EL NUMERO DE CANDIDATOS
$numero_candidatos=18;
if($numero_candidatos==0){
echo "No existe imagen a mostrar";
exit;
}
//LLENO EL ARRAY DE LAS POSICIONES SOPORTA EL LIMITE DE 25 CANDIDATOS
$_array_base_y=array(315,266,216,166,116,66,16,-34,-84,-134,-184,-234,-284,-334,-384,-434,-484,-534,-584,-634,-684,-734,-784,-834,-884);
$_array_base_x=array(396,446,497,547,597,647,697,747,797,847,897,947,997,1047,1097,1147,1197,1247,1297,1347,1397,1447,1497,1547,1597);

$_var_base_y=$_array_base_y[$numero_candidatos-1];
$_var_base_x=$_array_base_x[$numero_candidatos-1];

$graph = new Graph(690,(220+100*($numero_candidatos-1)),"auto");    
$graph->SetScale("intint");
$graph->SetShadow();
$graph->SetMarginColor('white'); 
$graph->Set90AndMargin(160,80,80,40);

$rs	=	consultar($conexion, $consulta1);
$i=0;		

while($fila	=	extraer($rs)){
	$fila["COD_AGRUP"];
	$datay[]=$fila["VOTOS"];
	$datax[]="";
	//scala de logos 50x50 * 1.02 queda de tamaño 51x51
	//scala de fotos 192x192 * 0.265625 queda de tamaño 51x51
	//vacio			 83x83   * 0.6144578313  queda del tamaño 51x51  
	//IMAGEN DE LA AGRUPACION POLITICA
	$_tnomb_imagen_agrupol	=	"../../../imagenes/logospp/".$fila["TNOMB_IMAGEN_AGRUPOL"];
	$_scala=1.02;
	if(!file_exists($_tnomb_imagen_agrupol) ){
		$_tnomb_imagen_agrupol	=	"../../../imagenes/site/vacio.png";
		$_scala=0.6144578313;
	}
	$iconp1 = new IconPlot($_tnomb_imagen_agrupol,($_var_base_y+(99.95*$i)),$_var_base_x,$_scala,100);
	$iconp1->SetAnchor( 'left', 'bottom'); 
	$graph->Add($iconp1); 
	//FIN IMAGEN AGRUPACION POLITICA
	//IMAGEN DEL CANDIDATO
	$_tnomb_imagen_cand	=	"../../../imagenes/fotosca/".$fila["TNOMB_IMAGEN_CAND"];
	$_scala=0.265625;
	if(!file_exists($_tnomb_imagen_cand) ){
		$_tnomb_imagen_cand	=	"../../../imagenes/site/vacio.png";
		$_scala=0.6144578313;
	}
	//FIN IMAGEN DEL CANDIDATO
	$iconp2 = new IconPlot($_tnomb_imagen_cand,($_var_base_y+(99.95*$i)),$_var_base_x+52,$_scala,100);
	$iconp2->SetAnchor( 'left', 'bottom'); 
	$graph->Add($iconp2); 

	$i++;
	
}
$bplot = new BarPlot($datay);
$bplot->value->SetFormat("%d");
$bplot->SetWidth(1);

$bplot->SetFillColor(array('deepskyblue4','dimgray','dodgerblue4','eggplant','forestgreen','gold3','honeydew','darkseagreen3','maroon4','turquoise3','rosybrown3','gainsboro','azure2','darkgreen','darkorange2','gold2','darkcyan','plum','pink4','oldlace','olivedrab','olivedrab1','orange3','palegreen2','orchid4')); 
$bplot->value->Show();
$graph->Add($bplot);
$graph->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->yaxis->SetLabelAngle(90);
$graph->yaxis->SetLabelFormat('%d');
$graph->yaxis->SetLabelAlign('center','bottom');
$graph->xaxis->title->SetFont(FF_FONT1,FS_BOLD);
$graph->xaxis->SetTickLabels($datax);
$graph->xaxis->SetLabelAlign('center','center');
cerrar($conexion);
$im = $graph->Stroke(_IMG_HANDLER); 
$pdf->GDImage($im,60,38,170,370);
/*
 @Fin
*/
?>
<? 
$pdf->Output();
?>