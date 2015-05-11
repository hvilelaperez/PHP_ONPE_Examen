Pregunta: <input id="txtNuevaPregunta" type="text"><input type="button" value="Registrar" onclick="RegistrarPregunta()">
<br>
<div id="dvPreguntasDetalle">
	<table id="tblPreguntas" border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
	<tr bgcolor="#5677A0">  
		<td class="td-subinterio-chico "><label >Nro</label></td>
		<td class="td-subinterio-chico "><label >PREGUNTA</label></td>
		<td class="td-subinterio-chico "><label >&nbsp;</label></td>
		<td class="td-subinterio-chico "><label >&nbsp;</label></td>
	</tr>
	{assign var=nro value=1}
	{foreach key=key item=item from=$_preguntas}
		<tr>
			<td class="td-interio-Tb">{$nro}</td>
			<td class="td-interio-Tb"><input id="txtPregunta" type="text" class="txtPregunta" value="{$item.NOMBREPREGUNTA}"></td>
			<td class="td-interio-Tb"><input id="btnactualizar_{$item.IDPREREG}" type="button" class="btnactualizar" value="Actualizar"></td>
			<td class="td-interio-Tb"><input id="btneliminar_{$item.IDPREREG}" type="button" class="btneliminar" value="Eliminar"></td>
		</tr>
		{assign var=nro value=$nro+1}
	{/foreach}
	</table>
	
	<script>
		$("#txtNuevaPregunta").focus();
	
		$( ".btnactualizar" ).click(function(e) {
			e.preventDefault();
			var idpregunta = $(this).attr('id').split("_")[1];
			var pregunta = $(this).parent().parent().find(".txtPregunta").val();
			pregunta = pregunta.replace(" ","$");
			
			if (confirm("Confirmar en actualizar la pregunta.")) {
				getPageWeb ( '', 'Preguntas', 'actualizarPregunta', '', '&tipoProc=OTROS&idpregunta='+idpregunta+'&pregunta='+pregunta);
			}
		});
		
		$( ".btneliminar" ).click(function(e) {
			e.preventDefault();
			var idpregunta = $(this).attr('id').split("_")[1];
			if (confirm("Confirmar en eliminar la pregunta.")) {
				getPageWeb ( '', 'Preguntas', 'eliminarPregunta', '', '&tipoProc=OTROS&idpregunta='+idpregunta);
				getPageWeb ( '', 'Preguntas', 'getPreguntas', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
			}
		});
		
		function RegistrarPregunta() {
			if (confirm("Confirmar en registrar la pregunta.")) {
				var pregunta = $("#txtNuevaPregunta").val();
				pregunta = pregunta.replace(" ","$");
				getPageWeb ( '', 'Preguntas', 'registrarPregunta', '', '&tipoProc=OTROS&pregunta='+pregunta);
				getPageWeb ( '', 'Preguntas', 'getPreguntas', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
				$("#txtNuevaPregunta").val("");
				$("#txtNuevaPregunta").focus;
			}
		}
	</script>
</div>
</body>
</html>
