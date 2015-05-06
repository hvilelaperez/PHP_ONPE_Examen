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
<tr> <td align="center">'.html_entity_decode("RESUMEN GENERAL ELECCIONES PRESIDENCIALES").'</td></tr> 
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
 <td align="center">Candidatos con Mayor Cantidad de Votos Alcanzados</td>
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
 @Tabla principal
*/
//ACA RECUPERAMOS EL NUMERO DE CANDIDATOS QUE QUEREMOS MOSTRAR
$_filtro=2;
$consulta		=	"SELECT RTRIM(LTRIM(TPARAM_VALOR)) TPARAM_VALOR FROM TAB_CATALOGO WHERE CNOM_PARAM = 'NUM_CANDIDATOS' ";
$rs				=	consultar($conexion, $consulta);		
if($fila		=	extraer($rs)){
	$_filtro=$fila["TPARAM_VALOR"];
}
require("../rep/rep_resumen_pre_con.php");
$tabla3='
<table align="center" class="borde_tabla" border="1" cellpadding="0" cellspacing="0" width="190">
<tr bgcolor="#CCCCCC">
  <td colspan="3" class="borde_celda" nowrap align="center">'.html_entity_decode("Organizaci&oacute;n Pol&iacute;tica").'</td>
  <td class="borde_celda" nowrap align="center">Votos</td>
  <td class="borde_celda" nowrap align="center">%Votos<br>Emitidos</td></tr>';
$acumula_votos=0;
$acumula_porc_votos=0;
$rs	=	consultar($conexion, $consulta1);		
$i=0;
while($fila	=	extraer($rs)){
	$_tnomb_imagen_agrupol	=	"../../../imagenes/logospp/".$fila["TNOMB_IMAGEN_AGRUPOL"];
	if(!file_exists($_tnomb_imagen_agrupol) )
		$_tnomb_imagen_agrupol	=	"../../../imagenes/site/vacio.png";
	$_tnomb_imagen_cand		=	"../../../imagenes/fotosca/".$fila["TNOMB_IMAGEN_CAND"];
	if(!file_exists($_tnomb_imagen_cand) )
		$_tnomb_imagen_cand	=	"../../../imagenes/site/vacio.png";
//AGREGAMOS LAS IMAGENES
$img = @imagecreatefrompng ($_tnomb_imagen_agrupol);
$pdf->GDImage($img,118.7,55.5+($i*13),11,11);

$img = @imagecreatefrompng ($_tnomb_imagen_cand);
$pdf->GDImage($img,(118.7+13),55.5+($i*13),11,11);

$i++;
//FIN RUTINA AGREGA IMAGENES
$acumula_votos+=$fila["VOTOS"];
$acumula_porc_votos+=$fila["PORC_VOT_EMIT"];
$tabla3.='
<tr>
  <td class="borde_celda" nowrap border="0011"><span class="arial 20 negrita">'.ucfirst(strtoupper($fila["DES_AGRUP"])).'</span></td>
  <td class="borde_celda_padding" width="30" height="13" border="0010">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" width="30" height="13" border="0010">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" nowrap align="right">'.number_format($fila["VOTOS"],0,'.',',').'</td>
  <td class="borde_celda_padding" nowrap align="right">'.number_format($fila["PORC_VOT_EMIT"],3,'.',',').' %</td>
</tr>';
} 
/*$tabla3.='<tr>
  <td class="borde_celda" nowrap border="0010"></td>
  <td class="borde_celda_padding" border="0010" width="30" height="3">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" border="0010" width="30" height="3">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" border="0010" nowrap align="right"></td>
  <td class="borde_celda_padding" border="0010" nowrap align="right"></td>
</tr>
<tr>
  <td class="borde_celda" nowrap border="0011">Total de votos válidos</td>
  <td class="borde_celda_padding" width="30" height="10" border="0010">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" width="30" height="10" border="0010">&nbsp;&nbsp;</td>
  <td class="borde_celda_padding" nowrap align="right">'.number_format($acumula_votos,0,'.',',').'</td>
  <td class="borde_celda_padding" nowrap align="right">'.number_format($acumula_porc_votos,3,'.',',').' %</td>
</tr></table>';*/
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla3);
/*
 @Fin
*/
/*
@Electores habiles
*/
$rs	=	consultar($conexion, $consulta2);		
if($fila	=	extraer($rs)){
	$_telec_habil		=	$fila["TELEC_HABIL"];
	$_tmesas_asig		=	$fila["TMESAS_ASIG"];
	$_tactas_no_obs		=	$fila["TACTAS_NO_OBS"];
	$_pactas_proc		=	$fila["PACTAS_PROC"];
	$_pactas_no_proc	=	100-$fila["PACTAS_PROC"];
	$_nelec_habil		=	$fila["NELEC_HABIL"];
}else{
	$_telec_habil		=	"";
	$_tmesas_asig		=	"";
	$_tactas_no_obs		=	"";
	$_pactas_proc		=	"";
	$_pactas_no_proc	=	"";
}

$tabla4='<table width="90%" align="left">
<tr>
<td nowrap>Total de electores hábiles de las actas contabilizadas:'.number_format($_nelec_habil,0,'.',',').'</td>
<td>&nbsp;</td>
</tr>
</table>';
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x+5,$y+5);
$pdf->SetFont('Arial','B',8);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla4);
/*
@fin
*/
/*
@Resumen del Proceso
*/
$tabla5=html_entity_decode('<table width="100" border="1" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
		<tr>
			<td class="borde_celda" align="center" colspan="2" bgcolor="#CCCCCC"><span class="arial 15 azul negrita">Resumen de Avance de C&oacute;mputo</span></td>
		</tr>
		<tr>
			<td class="borde_celda" align="right"><span class="arial 15 azul" title="Es el total de aquellos que figuran en el padrón electoral a emplearse en el proceso electoral de acuerdo a la cantidad actas contabilizadas">Total de Electores H&aacute;biles</span></td>
			<td class="borde_celda" align="right"><span class="arial 15 negrita">'.number_format($_telec_habil,0,'.',',').'</span></td>
	    </tr>
		<tr>
			<td class="borde_celda" align="right"><span class="arial 15 azul">Total de Mesas de Sufragio</span></td>
			<td class="borde_celda" align="right"><span class="arial 15 negrita">'.number_format($_tmesas_asig,0,'.',',').'</span></td>
		</tr>

		<tr>
			<td class="borde_celda" align="right"><span class="arial 15 azul">Total de Actas sin Observación</span></td>
			<td class="borde_celda" align="right"><span class="arial 15 negrita">'.number_format($_tactas_no_obs,0,'.',',').'</span></td>
		</tr>
		<tr>
			<td class="borde_celda" align="right"><span class="arial 15 azul">% de Actas Procesadas</span></td>
			<td class="borde_celda" align="right"><span class="arial 15 negrita">'.number_format($_pactas_proc,3,'.','').' %</span></td>
		</tr>
		<tr>
			<td class="borde_celda" align="right"><span class="arial 15 azul">% de Actas Por Procesar</span></td>
			<td class="borde_celda" align="right"><span class="arial 15 negrita">'.number_format($_pactas_no_proc,3,'.','').' %</span></td>
		</tr>
</table>');
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y+4);
$pdf->SetFont('Arial','B',8);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla5);
/*
@fin
*/
?>
<? 
$pdf->Output();
?>