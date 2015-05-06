<br/>
<div style="clear:both"></div>

<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
	<tr>
		<td align="center" ><label class="actualizado"> ACTAS CONTABILIZADAS {$_porc_avance}%<br>
				ACTUALIZADO EL {$_fecha} A LAS {$_hora}</label></td>
	</tr>
</table>
<div id="dvResultadosOrden">
{if $_candidato eq ""}
	<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
	<tr bgcolor="#5677A0">
		<td align="center"  class="td-subinterio-chico "><label ><b>CANDIDATO</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>VOTOS</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>% VOTOS</b></label></td>
	</tr>
	{assign var="TOTAL_VOTOS" value=0}
	{foreach key=key item=item from=$_resultados}
		{assign var="TOTAL_VOTOS" value=$TOTAL_VOTOS+$item.VOTOS}
	{/foreach}
	{foreach key=key item=item from=$_resultados}
		{assign var="TOTAL_VOTOS_PORCENTAJE" value=$item.VOTOS/$TOTAL_VOTOS*100}
		<tr>
			<td class="td-interio-Tb">{$item.CANDIDATO}</td>
			<td class="td-interio-Tb">{$item.VOTOS}</td>
			<td class="td-interio-Tb">{$TOTAL_VOTOS_PORCENTAJE|string_format:"%.2f"}</td>
		</tr>
	{/foreach}
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="6" align="right" style="font-weight:bold;
								padding-bottom:10px;text-transform: uppercase;">TOTAL VOTOS OBTENIDOS: {$TOTAL_VOTOS}</td>
		</tr>
	</table>
{else}
	
	<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">

	<tr bgcolor="#5677A0">
		<td align="center"  class="td-subinterio-chico "><label ><b>Nro</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>DEPARTAMENTO</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>PROVINCIA</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>DISTRITO</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>TOTAL</b></label></td>
		<td align="center"  class="td-subinterio-chico "><label ><b>% VOTOS</b></label></td>
	</tr>
	
	{assign var="TOTAL_VOTOS" value=0}
	{assign var="nro" value=1} 
	{foreach key=key item=item from=$_resultados}
		<tr>
			<td class="td-interio-Tb"><label > {$nro} </label></td> 
			<td class="td-interio-Tb"><label > {$item.DEPARTAMENTO} </label></td> 
			<td class="td-interio-Tb"><label > {$item.PROVINCIA} </label></td> 
			<td class="td-interio-Tb"><label > {$item.DISTRITO} </label></td> 
			<td class="td-interio-Tb"><label >{$item.VOTOS|number_format:0:'.':','}</label></td> 
			<td class="td-interio-Tb"><label >{$item.PORC_VOTOS|string_format:"%.2f"}</label></td> 
		</tr>
		{assign var="nro" value=$nro+1}
		{assign var="TOTAL_VOTOS" value=$TOTAL_VOTOS+$item.VOTOS}
	{/foreach}
		<tr>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="6" align="right" style="font-weight:bold;
								padding-bottom:10px;text-transform: uppercase;">TOTAL VOTOS OBTENIDOS: {$TOTAL_VOTOS}</td>
		</tr>
		</table>

	
{/if}
	<a href="#top" class="btn-subir"><span class="ico-subir">Subir</span></a>
	
</div>

<script>

$("#dvResultadosCompleto").hide();
var pantalla = 1;

function VerListadoCompleto() {
  pantalla = 2;
  $("#dvResultadosOrden").hide();
  $("#dvResultadosCompleto").show();
}

function VerListadoParcial() {
  pantalla = 1;
  $("#dvResultadosCompleto").hide();
  $("#dvResultadosOrden").show();
}


</script>
