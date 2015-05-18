<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%" style="width:740px">
<tr><td colspan="7">POSTULANTE: {$_reporte_comision[0].NOMBRE} {$_reporte_comision[0].APELLIDO}<br>
DNI: {$_reporte_comision[0].DNI}<br>
CUP: {$_reporte_comision[0].CUP}<br>
GRUPO VOTACION: {$_reporte_comision[0].GRUPOVOTACION}</td></tr>
<tr><td colspan="7">&nbsp;</td></tr>
<tr bgcolor="#5677A0">  
	<td  class="td-subinterio-chico "><label >#</label></td>
	<td  class="td-subinterio-chico "><label >PREGUNTA</label></td>
	<td  class="td-subinterio-chico "><label >OPCIÓNMARCADA</label></td>
	<td  class="td-subinterio-chico "><label >RESPUESTA MARCADA</label></td>
	<td  class="td-subinterio-chico "><label >PUNTOS</label></td>
	<td  class="td-subinterio-chico "><label >OPCIÓN CORRECTA</label></td>
	<td  class="td-subinterio-chico "><label >RESPUESTA CORRECTA</label></td>
</tr>
{assign var=nro value=1}
{assign var=SUMA_PUNTOS value=0}
{foreach key=key item=item from=$_reporte_comision}
<tr>
	<td class="td-interio-Tb"><label > {$nro} </label></td>
	<td class="td-interio-Tb"><label > {$item.TEXTOPREGUNTA}</label></td>
	<td class="td-interio-Tb"><label > {$item.OPCIONPOSTUMARCADA} </label></td>
	<td class="td-interio-Tb"><label > {$item.TEXTORESPUESTAPOSTU} </label></td>
	<td class="td-interio-Tb"><label > {$item.TOTALPUNTOS} </label></td>
	<td class="td-interio-Tb"><label > {$item.OPCIONREALCORRECTA} </label></td>
	<td class="td-interio-Tb"><label > {$item.TEXTORESPUESTACORRECTA} </label></td>
</tr>
	{assign var=nro value=$nro+1}
	{assign var=SUMA_PUNTOS value=$SUMA_PUNTOS+$item.TOTALPUNTOS}
{/foreach}
<tr>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label > TOTAL: </label></td>
	<td class="td-interio-Tb"><label > {$SUMA_PUNTOS} </label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
</tr>
</table>

</body>
</html>
