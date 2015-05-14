<html>
<body>
<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
<tr >  
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >DNI</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >CUP</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >GRUPO VOTACION</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >POSTULANTE</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >NOTA</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >ESTADO</label></td>
</tr>
{foreach key=key item=item from=$_reporte_notas_examen}
<tr>
	<td class="td-interio-Tb"><label > {$item.DNI} </label></td>
	<td class="td-interio-Tb"><label > {$item.CUP} </label></td>
	<td class="td-interio-Tb"><label > {$item.GRUPOVOTACION} </label></td>
	<td class="td-interio-Tb"><label > {$item.NOMBRE} {{$item.APELLIDO}} </label></td>
	<td class="td-interio-Tb"><label > {$item.TOTALPUNTOS} </label></td>
	<td class="td-interio-Tb"><label > {$item.ESTADO} </label></td>
</tr>
{/foreach}
</table>
</body>
</html>