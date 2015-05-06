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
<tr> <td align="center">'.html_entity_decode("RESULTADOS GENERALES ELECCIONES PRESIDENCIALES").'</td></tr> 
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
@ubigeo
*/
$_titulo_ambito="Ámbito";
$_titulo_dpto="";
$_titulo_prov="";
$_titulo_dist="";
$_ambito="";
$_dpto="";
$_prov="";
$_dist="";

	switch($_REQUEST["ambito"]){
		case "P": $_ambito="PERU";
				  $_titulo_dpto="Departamento";
				  $_titulo_prov="Provincia";
				  $_titulo_dist="Distrito";
				  $_dpto="TODOS";
				  $_prov="TODOS";
 				  $_dist="TODOS";
				  break;
		case "E": $_ambito="EXTRANJERO";
				  $_titulo_dpto="Continente";
				  $_titulo_prov="País";
				  $_titulo_dist="Ciudad";
				  $_dpto="TODOS";
				  $_prov="TODOS";
				  $_dist="TODOS";
				  break;
		default : $_ambito="TODOS";
		 	      break;
	}
	

if($_REQUEST["dpto"]!='' && $_REQUEST["dpto"]!='T'){
	$_ubi=$_REQUEST["dpto"];
	$_nivel=1;
	if($_REQUEST["prov"]!='' && $_REQUEST["prov"]!='T'){
		$_ubi=$_REQUEST["prov"];
		$_nivel=2;
		if($_REQUEST["dist"]!='' && $_REQUEST["dist"]!='T'){
			$_ubi=$_REQUEST["dist"];
			$_nivel=3;
		}
	}
}

switch($_nivel){
	case 1 : $_consultax=" T_DESC_DEP ";break;
	case 2 : $_consultax=" T_DESC_DEP,T_DESC_PROV ";break;
	case 3 : $_consultax=" T_DESC_DEP,T_DESC_PROV,T_DESC_DIST ";break;
	default: $_consultax=" T_DESC_DEP,T_DESC_PROV,T_DESC_DIST ";break;
}

	$consultax	=	"SELECT ".$_consultax." FROM CAT_UBIGEO WHERE CCODI_UBIGEO='".$_ubi."'";
	$rs			=	consultar($conexion, $consultax);		
		if($fila	=	extraer($rs)){
		  $_dpto= (!isset($fila["T_DESC_DEP"]))? 'TODOS' : $fila["T_DESC_DEP"];
		  $_prov= (!isset($fila["T_DESC_PROV"]))? 'TODOS' : $fila["T_DESC_PROV"];
		  $_dist= (!isset($fila["T_DESC_DIST"]))? 'TODOS' : $fila["T_DESC_DIST"];

			$tablax='<table border="0" align="center">
						  <tr>
							<td align="center" class="arial_contenido_negrita">'.$_titulo_ambito.'</td>
							<td align="center" class="arial_contenido_negrita" nowrap>'.$_titulo_dpto.'</td>
							<td align="center" class="arial_contenido_negrita" nowrap>'.$_titulo_prov.'</td>
							<td align="center" class="arial_contenido_negrita" nowrap>'.$_titulo_dist.'</td>
						  </tr>
						  <tr>
							<td class="arial_contenido" align="center">'.$_ambito.'</td>
							<td align="center">'.$_dpto.'</td>
							<td align="center">'.$_prov.'</td>
							<td align="center">'.$_dist.'</td>
						  </tr>
						</table>';
		}else{
			$tablax='<table border="0" align="center">
						  <tr>
							<td align="center" class="arial_contenido_negrita">'.$_titulo_ambito.'</td>
							<td align="center" class="arial_contenido_negrita" nowrap></td>
							<td align="center" class="arial_contenido_negrita" nowrap></td>
							<td align="center" class="arial_contenido_negrita" nowrap></td>
						  </tr>
						  <tr>
							<td class="arial_contenido" align="center">'.$_ambito.'</td>
							<td align="center"></td>
							<td align="center"></td>
							<td align="center"></td>
						  </tr>
						</table>';
		}

$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tablax);

		
/*
@fin
*/

/*
 @Tabla principal
*/
$curl	=	'';
if(isset($_REQUEST["ambito"])){
	$curl.="&ambito=".$_REQUEST["ambito"];
	switch($_REQUEST["ambito"]){
		case "P": $_filtro2=" AND COD_UBIG NOT LIKE '9%' "; break; //NO CONTAMOS LOS UBIGEOS EXTRANJEROS
		case "E": $_filtro2=" AND COD_UBIG LIKE '9%' ";break;//CONTAMOS SOLOS LOS UBIGEOS EXTRANJEROS
		default : $_filtro2=" ";break; //POR DEFECTOS TODOS
	}
}	
if(isset($_REQUEST["dpto"]) && $_REQUEST["dpto"]!=''){
	$curl.="&dpto=".$_REQUEST["dpto"];
	switch($_REQUEST["dpto"]){
		case "T": $_filtro1="";break;//TODOS LOS DPTOS Y EL CALLAO
		default : $_filtro1=substr($_REQUEST["dpto"],0,2);break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["prov"]) && $_REQUEST["prov"]!=''){
	$curl.="&prov=".$_REQUEST["prov"];
	switch($_REQUEST["prov"]){
		case "T": $_filtro1=substr($_REQUEST["dpto"],0,2);break;//TODOS LAS PROV DE UN DPTO
		default : $_filtro1=substr($_REQUEST["prov"],0,4);break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["dist"]) && $_REQUEST["dist"]!=''){
	$curl.="&dist=".$_REQUEST["dist"];
		switch($_REQUEST["dist"]){
		case "T": $_filtro1=substr($_REQUEST["prov"],0,4);break;//TODOS LOS DIST DE UNA PROV 
		default : $_filtro1=$_REQUEST["dist"];break;//SOLO EL SELECCIONADO
	}
}

require("../rep/rep_resultados_pre_con.php");

$tabla3=html_entity_decode('
<table align="center" class="borde_tabla" width="190" border="1">
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" align="center" nowrap>Organizaci&oacute;n Pol&iacute;tica</td>
  <td class="borde_celda" align="center" nowrap>Votos</td>
  <td class="borde_celda" align="center" nowrap>%Votos<br>V&aacute;lidos</td>
  <td class="borde_celda" align="center" nowrap>%Votos<br>Emitidos</td>
</tr>');

$rs	=	consultar($conexion, $consulta1);		
$i=0;
$j=1;
while($fila	=	extraer($rs)){
   if($fila["COD_AGRUP"]!='80' && $fila["COD_AGRUP"]!='81' && $fila["COD_AGRUP"]!='82' ){
   //REGISTROS DE CANDIDATOS
	 $_tnomb_imagen_agrupol	=	"../../../imagenes/logospp/".$fila["TNOMB_IMAGEN_AGRUPOL"];
	 if(!file_exists($_tnomb_imagen_agrupol) )
		 $_tnomb_imagen_agrupol	=	"../../../imagenes/site/vacio.png";
	 $_tnomb_imagen_cand		=	"../../../imagenes/fotosca/".$fila["TNOMB_IMAGEN_CAND"];
	 if(!file_exists($_tnomb_imagen_cand) )
		 $_tnomb_imagen_cand	=	"../../../imagenes/site/vacio.png";
$i++;
//FIN RUTINA AGREGA IMAGENES
$tabla3.='
<tr>
  <td align="left" nowrap>'.ucfirst(strtoupper($fila["DES_AGRUP"])).'</td>
  <td align="right" nowrap>'.number_format($fila["VOTOS"],0,'.',',').'  </td>
  <td align="right" nowrap>'.number_format($fila["PORC_VOT_EMIT"],3,'.',',').' %  </td>
  <td align="right" nowrap>'.number_format($fila["PORC_VOT_VALID"],3,'.',',').' %  </td>
</tr>';
	
	}else{
	//CALCULAMOS LA VOTACION DE VOTOS BLANCOS, NULOS E IMPUGNADOS
	$_tot_votos_validos		=	$fila["TOT_VOTOS_VALIDOS"];
	$_porc_tot1_vot_valid	=	$fila["PORC_TOT1_VOT_VALID"];
	$_porc_tot1_vot_emit	=	$fila["PORC_TOT1_VOT_EMIT"];
	$_tot_votos_emit		=	$fila["TOT_VOTOS_EMIT"];
	$_porc_tot2_vot_emit	=	$fila["PORC_TOT2_VOT_EMIT"];
	$_electores_habiles		=	$fila["ELECTORES_HABILES"];
	//DATOS DE LA GLOSA INFERIOR
	$_actas_procesadas		=	$fila["ACTAS_PROCESADAS"];
	$_actas_contab_normales	=	$fila["CONTAB_NORMAL"];
	$_actas_contab_impug	=	$fila["CONTAB_IMPUGNADA"];
	$_actas_error_material	=	$fila["ERROR_MATERIAL"];
	$_actas_solicitud_nul	=	$fila["SOLIC_NULIDAD"];
	$_actas_otras_obs		=	$fila["OTRAS_OBS"];
	$_actas_conta_anuladas	=	$fila["CONTAB_ANULADAS"];
	$_actas_mesa_no_insta	=	$fila["MESAS_NO_INST"];
	$_mesas_insta			=	$fila["MESAS_INSTALADAS"];
	$_mesas_no_insta		=	$fila["MESAS_NO_INST"];
	$_mesas_por_informar	=	$fila["POR_PROCESAR"];
	$_mesas					=	$fila["A_INSTALAR"];
	$_mesas_fusionadas		=	$fila["FUSIONADAS"];
	$_mesas_habiles			=	$fila["MESAS_HABILES"];
	
	$_porc_procesadas		=	($fila["A_INSTALAR"] == 0) ? 0 : (100*$fila["ACTAS_PROCESADAS"]/$fila["A_INSTALAR"]);
	$_porc_por_procesar		=	($fila["A_INSTALAR"] == 0) ? 0 : (100*$fila["POR_PROCESAR"]/$fila["A_INSTALAR"]);
	//FIN DATOS DE LA GLOSA INFERIOR
		//VOTOS BLANCOS
		if($fila["COD_AGRUP"]=='80'){
			$_tot_votos_blancos		=$fila["VOTOS"];
			$_tot_votos_blancos_porc=($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
		}
		//FIN VOTOS BLANCOS
		//VOTOS NULOS
		if($fila["COD_AGRUP"]=='81'){
			$_tot_votos_nulos		=$fila["VOTOS"];
			$_tot_votos_nulos_porc	=($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
		}
		//FIN VOTOS NULOS
		//VOTOS IMPUGNADOS
		if($fila["COD_AGRUP"]=='82'){
			$_tot_votos_impug		=$fila["VOTOS"];
			$_tot_votos_impug_porc	=($fila["TOT_VOTOS_EMIT"] == 0) ? 0 : (100*$fila["VOTOS"]/$fila["TOT_VOTOS_EMIT"]);
		}
		//FIN VOTOS IMPUGNADOS
	//FIN CALCULAMOS
	}
	//FIN REGISTRO DE CANDIDATOS
} 
$tabla3.=html_entity_decode('
<tr bgcolor="#cccccc" height="6">
  <td align="left" nowrap>Total de Votos V&aacute;lidos</td>
  <td align="right" nowrap>'.number_format($_tot_votos_validos,0,'.',',').'  </td>
  <td align="right" nowrap>'.number_format($_porc_tot1_vot_valid,3,'.',',').' %  </td>
  <td align="right" nowrap>'.number_format($_porc_tot1_vot_emit,3,'.',',').' %  </td>
</tr>
<tr>
  <td class="borde_celda" nowrap height="6">Votos Blancos</td>
  <td class="borde_celda" align="right" nowrap>'.number_format($_tot_votos_blancos,0,'.',',').'  </td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" align="right" nowrap>'.number_format($_tot_votos_blancos_porc,3,'.',',').' % </td>
</tr>
<tr>
  <td class="borde_celda" nowrap height="6"><span class="arial 16 negrita">Votos Nulos</span></td>
  <td class="borde_celda" align="right" nowrap><div align="right"><span class="arial 16 negrita">'.number_format($_tot_votos_nulos,0,'.',',').'</span></div></td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" align="right" nowrap><div align="right"><span class="arial 16 negrita">'.number_format($_tot_votos_nulos_porc,3,'.',',').' % </span></div></td>
</tr>
<tr>
  <td class="borde_celda" nowrap height="6"><span class="arial 16 negrita">Votos Impugandos</span></td>
  <td class="borde_celda" nowrap align="right"><div align="right"><span class="arial 16 negrita">'.number_format($_tot_votos_impug,0,'.',',').'</span></div></td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" nowrap align="right"><div align="right"><span class="arial 16 negrita">'.number_format($_tot_votos_impug_porc,3,'.',',').' % </span></div></td>
</tr>
<tr bgcolor="#cccccc">
  <td bgcolor="#cccccc" class="borde_celda" nowrap height="6"><span class="arial 16 negrita azul">Total de Votos Emitidos</span></td>
  <td class="borde_celda" align="right" nowrap><div align="right"><span class="arial 16 negrita azul">'.number_format($_tot_votos_emit,0,'.',',').'</span></div></td>
  <td class="borde_celda" nowrap><div align="right"></div></td>
  <td class="borde_celda" align="right" nowrap><div align="right"><span class="arial 16 negrita azul">'.number_format($_porc_tot2_vot_emit,3,'.',',').' % </span></div></td>
</tr>
</table>');
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y+10);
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
$tabla4='<table width="90%" align="left">
<tr><td align="left">
Total de electores Hábiles de las actas contabilizadas: '.number_format($_electores_habiles,0,'.',',').'
</td></tr>
</table>';
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y+2);
$pdf->SetFont('Arial','B',8);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla4);
/*
@fin
*/
/*
@Glosa de detalle
*/
$tabla5="
<table border='0'>
	<tr>
	  <td border='0100' width='1'></td>
	  <td border='1001' width='3'></td>
	  <td border='1000' width='3'></td>
	  <td border='1000' width='60'></td>
	  <td border='1000' width='25'></td>
	  <td border='1000' width='1'></td>
	  <td border='1001' width='1'></td>
	  <td border='1000' width='1'></td>
	  <td border='1000' width='35'></td>
	  <td border='1000' width='5'></td>
	  <td border='1000' width='20'></td>
	  <td border='1000' width='20'></td>
	  <td border='1100' width='1'></td>
    </tr>
    <tr>
      <td border='0100' width='1'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000' colspan='2'>Actas Procesadas * (".number_format($_porc_procesadas,3,'.',',')." % ) </td>
	  <td border='0000' align='right'>".number_format($_actas_procesadas,0,'.',',')."</div></td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000' colspan='2'>Mesas</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas,0,'.',',')."</td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100' width='1'></td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'></td>
	  <td border='0000'>&nbsp;Actas sin Observación(A)</td>
	  <td border='0000' align='right'>".number_format($_actas_contab_normales,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'>  Mesas Instaladas(H)</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas_insta,0,'.',',')."</td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100' width='1'></td>
	  <td border='0000' align='center'></td>
	  <td border='0000' colspan='2' align='center'></td>
	  <td border='0000'></td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'>Mesas No Instaladas(I)</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas_no_insta,0,'.',',')."</td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100' width='1'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000' colspan='2'>&nbsp;&nbsp;&nbsp;&nbsp;Actas Observadas </td>
	  <td border='0000'></td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'>Mesas por Informar(J)</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas_por_informar,0,'.',',')." </td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100' width='1'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Con Votos Impugnados(B)</td>
	  <td border='0000' align='right'>".number_format($_actas_contab_impug,0,'.',',')." </td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100' width='1'></td>
      <td border='0000' align='center'>&nbsp;</td>
	  <td border='0000' align='center'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Con Error Material </td>
	  <td border='0000' align='right'>".number_format($_actas_error_material,0,'.',',')." </td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000' colspan='2'>Información Referencial</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0100'></td>
	</tr>
    <tr>
      <td border='0100' width='1'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Con Solicitud de Nulidad </td>
	  <td border='0000' align='right'>".number_format($_actas_solicitud_nul,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'>Mesas Fusionadas</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas_fusionadas,0,'.',',')."</td>
	  <td border='0100'></td>
	</tr>
	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Con Ilegibilidad u otras Observaciones </td>
	  <td border='0000' align='right'>".number_format($_actas_otras_obs,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'>Mesas Hábiles</td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='right'>".number_format($_mesas_habiles,0,'.',',')."</td>
	  <td border='0100'></td>
	</tr>

	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000' colspan='2'>&nbsp;&nbsp;&nbsp;&nbsp;Anuladas por Resolucion</td>
	  <td border='0000'></td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0100'></td>
  </tr>
	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Anuladas(F)</td>
	  <td border='0000' align='right'>".number_format($_actas_conta_anuladas,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0100'></td>
  </tr>
	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;&nbsp;Actas de Mesas No Instaladas(G)</td>
	  <td border='0000' align='right'>".number_format($_actas_mesa_no_insta,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='1000'></td>
	  <td border='1000'></td>
	  <td border='1000'></td>
	  <td border='1000'></td>
	  <td border='1000'></td>
	  <td border='1000'></td>
	  <td border='1100'></td>
  </tr>
	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'>&nbsp;</td>
	  <td border='0000'></td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='0000' align='center'>% de Actas</td>
	  <td border='0000' rowspan='2' align='center'>=</td>
	  <td border='0000' align='center'>A + B + F+ G</td>
	  <td border='0000'></td>
	  <td border='0100'></td>
  </tr>
	<tr>
	  <td border='0100'></td>
      <td border='0000'>&nbsp;</td>
	  <td border='0000' colspan='2'>Actas por Procesar (".number_format($_porc_por_procesar,3,'.',',')." % ) </td>
	  <td border='0000' align='right'>".number_format($_mesas_por_informar,0,'.',',')."</td>
	  <td border='0100' width='1'></td>
	  <td border='0000'></td>
	  <td border='0000'></td>
	  <td border='1000' align='center'>contabilizadas**</td>
	  <td border='1000' align='center'>H+I+J</td>
	  <td border='0000'></td>
	  <td border='0100'></td>
  </tr>
	<tr>
	  <td border='0100'></td>
      <td border='0010'>&nbsp;</td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0110' width='1'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0010'></td>
	  <td border='0110'></td>
	</tr>
</table>";
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y);
$pdf->SetFont('Arial','B',8);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla5);
/*
@fin
*/
/*
@Leyenda al final
*/
$tabla6=html_entity_decode('
<table align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td class="arial_contenido">* &nbsp;&nbsp;&nbsp;&nbsp;Actas Procesadas: Todas aquellas actas que ingresaron al C.C. Y pasaron por la digitaci&oacute;n y verificaci&oacute;n. </td>
  </tr>
  <tr>
    <td class="arial_contenido">** &nbsp;&nbsp;Actas contabilizadas: Todas aquellas actas cuyos votos han sido contabilizados. </td>
  </tr>
</table>');
$x=$pdf->GetX();
$y=$pdf->GetY();
$pdf->SetXY($x,$y+2);
$pdf->SetFont('Arial','B',7);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->SetDrawColor(29,83,154);
$pdf->htmltable($tabla6);
/*
@fin
*/
?>
<? 
$pdf->Output();
?>