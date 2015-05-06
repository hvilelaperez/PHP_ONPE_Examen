<?php require ("../../../config/config.php"); ?>
<?php require ("../../../librerias/funciones.php"); ?>
<?php require ("../../../librerias/pdftable/mem_image.php"); ?>
<?php define('FPDF_FONTPATH','font/'); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
$glosa_ambito	=	"";
$glosa_dpto	=	"";
$glosa_prov	=	"";
$glosa_dist	=	"";
?>
<? 
/*
 @Creamos el OBJ PDF
*/
	$pdf = new MEM_IMAGE();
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
<tr> <td align="center">'.html_entity_decode("GRÁFICO DE RESULTADOS DE VOTOS VÁLIDOS, BLANCOS, NULOS E IMPUGNADOS").'</td></tr> 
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
$curl	=	'';
if(isset($_REQUEST["ambito"])){
	$curl.="&ambito=".$_REQUEST["ambito"];
	switch($_REQUEST["ambito"]){
		case "P": $_filtro2=" AND COD_UBIG NOT LIKE '9%' ";
				  $glosa_ambito="<td align='center'>Ámbito Nacional/Extranjero<br>PERU</td>";
		break; //NO CONTAMOS LOS UBIGEOS EXTRANJEROS
		case "E": $_filtro2=" AND COD_UBIG LIKE '9%' ";
				  $glosa_ambito="<td align='center'>Ámbito Nacional/Extranjero<br>EXTRANJERO</td>";
		break;//CONTAMOS SOLOS LOS UBIGEOS EXTRANJEROS
		default : $_filtro2=" ";
				  $glosa_ambito="<td align='center'>Ámbito Nacional/Extranjero<br>TODOS</td>";
		break; //POR DEFECTOS TODOS
	}
}	
if(isset($_REQUEST["dpto"]) && $_REQUEST["dpto"]!=''){
	$curl.="&dpto=".$_REQUEST["dpto"];
	switch($_REQUEST["dpto"]){
		case "T": $_filtro1="";
				if('P'==$_REQUEST["ambito"]){ $glosa_dpto="<td align='center'>Departamento/Provincia constitucional<br>TODOS</td>";}
				else { $glosa_dpto="<td align='center'>Continente<br>TODOS</td>";}
		break;//TODOS LOS DPTOS Y EL CALLAO
		default : $_filtro1=substr($_REQUEST["dpto"],0,2);
				  $consulta_ubigeo="SELECT TDESC_UBIGEO FROM CAT_UBIGEO WHERE CCODI_UBIGEO='".$_REQUEST["dpto"]."'";
				  $rs_ubigeo	=	consultar($conexion, $consulta_ubigeo);		
				  while($fila_ubigeo = extraer($rs_ubigeo)){
					if('P'==$_REQUEST["ambito"]){ $glosa_dpto="<td align='center'>Departamento/Provincia constitucional<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
					else { $glosa_dpto="<td align='center'>Continente<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
				  }
		break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["prov"]) && $_REQUEST["prov"]!=''){
	$curl.="&prov=".$_REQUEST["prov"];
	switch($_REQUEST["prov"]){
		case "T": $_filtro1=substr($_REQUEST["dpto"],0,2);
				  $glosa_prov="<td align='center'>TODOS</td>";
				  if('P'==$_REQUEST["ambito"]){ $glosa_prov="<td align='center'>Provincia<br>TODOS</td>";}
				  else { $glosa_prov="<td align='center'>País<br>TODOS</td>";}
		break;//TODOS LAS PROV DE UN DPTO
		default : $_filtro1=substr($_REQUEST["prov"],0,4);
				  $consulta_ubigeo="SELECT TDESC_UBIGEO FROM CAT_UBIGEO WHERE CCODI_UBIGEO='".$_REQUEST["prov"]."'";
				  $rs_ubigeo	=	consultar($conexion, $consulta_ubigeo);		
				  while($fila_ubigeo = extraer($rs_ubigeo)){
					if('P'==$_REQUEST["ambito"]){ $glosa_prov="<td align='center'>Provincia<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
					else { $glosa_prov="<td align='center'>País<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
				  }
		break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["dist"]) && $_REQUEST["dist"]!=''){
	$curl.="&dist=".$_REQUEST["dist"];
		switch($_REQUEST["dist"]){
		case "T": $_filtro1=substr($_REQUEST["prov"],0,4);
				  if('P'==$_REQUEST["ambito"]){ $glosa_dist="<td align='center'>Distrito<br>TODOS</td>";}
				  else { $glosa_dist="<td align='center'>Ciudad<br>TODOS</td>";}
		break;//TODOS LOS DIST DE UNA PROV 
		default : $_filtro1=$_REQUEST["dist"];
				  $consulta_ubigeo="SELECT TDESC_UBIGEO FROM CAT_UBIGEO WHERE CCODI_UBIGEO='".$_REQUEST["dist"]."'";
				  $rs_ubigeo	=	consultar($conexion, $consulta_ubigeo);		
				  while($fila_ubigeo = extraer($rs_ubigeo)){
					if('P'==$_REQUEST["ambito"]){ $glosa_dist="<td align='center'>Distrito<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
				    else { $glosa_dist="<td align='center'>Ciudad<br>".$fila_ubigeo['TDESC_UBIGEO']."</td>";}
				  }
		break;//SOLO EL SELECCIONADO
	}
}

include ("../../../librerias/libgraf/jpgraph.php");
include ("../../../librerias/libgraf/jpgraph_pie.php");
include ("../../../librerias/libgraf/jpgraph_pie3d.php");
require ("../rep/rep_resultados_bni_pre_con.php");


$tabla2a ="<table  align='center'><tr>".$glosa_ambito.$glosa_dpto.$glosa_prov.$glosa_dist."</tr></table>";
$x=$pdf->GetX();
$y=$pdf->GetY()-5;
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->htmltable($tabla2a);

$rs	=	consultar($conexion, $consulta1);		
while($fila	=	extraer($rs)){
	switch($fila["COD_AGRUP"]){
		case 80:	//VOTOS BLANCOS
				 	$_votos_blancos			=	$fila["VOTOS"];
					$_porc_votos_blancos	=	($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
					break;
		case 81: 	//VOTOS NULOS
					$_votos_nulos			=	$fila["VOTOS"];
					$_porc_votos_nulos		=	($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
					break;
		case 82: 	//VOTOS IMPUGNADOS
					$_votos_impugnados		=	$fila["VOTOS"];
					$_porc_votos_impugnados	=	($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
					break;
		default: break;
	}
$_tot_votos_validos		=	$fila["TOT_VOTOS_VALIDOS"];	
$_porc_votos_validos	=	($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["TOT_VOTOS_VALIDOS"]/$fila["TOT_VOTOS_EMIT"]);
$_tot_votos_emitidos	=	$fila["TOT_VOTOS_EMIT"];
$_porc_votos_emitidos	=	($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : 100;	
}	

if($_tot_votos_validos>0 || $_votos_blancos>0 || $_votos_nulos>0 || $_votos_impugnados>0 ){
//IMAGEN JPGRAPH
	$data = array($_tot_votos_validos,$_votos_blancos,$_votos_nulos,$_votos_impugnados);
	$graph = new PieGraph(700,340,"auto");
	$graph->SetShadow();
	$p1 = new PiePlot($data);
	$p1->SetCenter(0.37);
	$p1->SetSize(0.35);
	$p1->SetShadow();
	$p1->SetLegends(array('Válidos','Blancos','Nulos','Impugnados'));
	$p1->SetGuideLines(true,false);
	$p1->SetGuideLinesAdjust(1); 
	$p1->value->SetFont(FF_ARIAL,FS_BOLD,14);
	$p1->value->SetFormat('%01.3f%%');
	$p1->SetSliceColors(array('#007FFF','goldenrod2','#80FFFF','chartreuse1')); 
	$graph->Add($p1);
	$graph->legend->SetLayout(LEGEND_VERT);
	$graph->legend->Pos(0.70,0.025,"left","top");
	$graph->legend->SetFont(FF_ARIAL,FS_BOLD,12); 
	$img = $graph->Stroke(_IMG_HANDLER); 
	$pdf->GDImage($img,40,55,130,70);
}else{
//IMAGEN BLANCO
	$img = @imagecreatefrompng ("../../../imagenes/site/empty.png");
	$pdf->GDImage($img,40,55,130,70);
}

$tabla3='
	<table  class="borde_tabla" border="1" cellpadding="0" cellspacing="0">
      <tr bgcolor="#CCCCCC">
        <td colspan="2" class="borde_celda" align="center"><span class="azul12 negrita">Votos Validos</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Votos Blancos</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Votos Nulos</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Votos Impugnados</span></td>
        <td colspan="2" class="borde_celda" align="center"><span class="azul12 negrita">Total</span></td>
        </tr>
      <tr bgcolor="#CCCCCC">
        <td class="borde_celda" align="center"><span class="azul12 negrita">%</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">Votos</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">Votos</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">Votos</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">Votos</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">Votos</span></td>
      </tr>
      <tr>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_porc_votos_validos,3,'.',',').'%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_tot_votos_validos,0,'.',',').'</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_porc_votos_blancos,3,'.',',').'%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_votos_blancos,0,'.',',').'</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_porc_votos_nulos,3,'.',',').'%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_votos_nulos,0,'.',',').'</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_porc_votos_impugnados,3,'.',',').'%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_votos_impugnados,0,'.',',').'</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_porc_votos_emitidos,3,'.',',').'%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido">'.number_format($_tot_votos_emitidos,0,'.',',').'</span></td>
      </tr>
    </table>
';
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x+25,$y+90);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla3);
/*
 @Fin
*/
?>
<? 
$pdf->Output();
?>