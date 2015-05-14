<div class="wrap_contenido">
	<button id="lnkExportarExcel" class="button1" href="#">Exportar a Excel</button><br><br>
	Estado: <select name="cdgoEstado" id="cdgoEstado" onchange="buscarNotasExamen(this.value);">
		<option selected="selected" value="">SELECCIONE</option>
		<option value="APROBADO">APROBADO</option>
		<option value="DESAPROBADO">DESAPROBADO</option>
	</select>
	<br>
	<div id="dvNotasDetalle">
		<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="50%">
		<tr bgcolor="#5677A0">  
			<td width="5%" class="td-subinterio-chico "><label >DNI</label></td>
			<td width="5%" class="td-subinterio-chico "><label >CUP</label></td>
			<td width="5%" class="td-subinterio-chico "><label >GRUPO VOTACION</label></td>
			<td width="40%" class="td-subinterio-chico "><label >POSTULANTE</label></td>
			<td width="15%" class="td-subinterio-chico "><label >NOTA</label></td>
			<td width="10%" class="td-subinterio-chico "><label >ESTADO</label></td>
			<td width="25%" class="td-subinterio-chico ">&nbsp;</td>	
		</tr>
		{foreach key=key item=item from=$_reporte_notas_examen}
		<tr>
			<td class="td-interio-Tb"><label > {$item.DNI} </label></td>
			<td class="td-interio-Tb"><label > {$item.CUP} </label></td>
			<td class="td-interio-Tb"><label > {$item.GRUPOVOTACION} </label></td>
			<td class="td-interio-Tb"><label > {$item.NOMBRE} {{$item.APELLIDO}} </label></td>
			<td class="td-interio-Tb"><label > {$item.TOTALPUNTOS} </label></td>
			<td class="td-interio-Tb"><label > {$item.ESTADO} </label></td>
			<td class="td-interio-Tb"><label ><button id="{$item.IDPOSREG}" class="lnkDetalle button1" href="#">Detalle</button></label></td>
		</tr>
		{/foreach}
		</table>
		
		<script>
			$( ".lnkDetalle" ).click(function(e) {
				e.preventDefault();
				getPageWeb ( '', 'ExamenPostulante', 'getReporteComision', 'dvDetallePrincipal', '&tipoProc=OTROS&idposreg='+$(this).attr('id'));
			});
		</script>
	</div>
</div>
<script>

	
	$( "#lnkExportarExcel" ).click(function(e) {
		e.preventDefault();
		location.href="excel_reporte_notas.php?estado="+$("#cdgoEstado").val();
	});
	
	function buscarNotasExamen(estado)
	{
		getPageWeb ( '', 'ExamenPostulante', 'getReporteNotasExamen', 'dvNotasDetalle', '&tipoProc=OTROS&pantalla=detalle&estado='+estado);
	}
</script>
</body>
</html>
