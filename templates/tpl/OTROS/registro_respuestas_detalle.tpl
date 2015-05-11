Respuesta: <input id="txtNuevaRespuesta" type="text"><br>
Orden: <input id="txtNuevaOrden" type="text"><br>
¿Es respuesta correcta?: <input id="chkNuevaRespuestaCorrecta" type="checkbox"><br>
<input type="button" value="Registrar" onclick="RegistrarRespuesta()">
<br>
	<table id="tblRespuestas" border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
	<tr bgcolor="#5677A0">  
		<td class="td-subinterio-chico "><label >Nro</label></td>
		<td class="td-subinterio-chico "><label >RESPUESTA</label></td>
		<td class="td-subinterio-chico "><label >ORDEN</label></td>
		<td class="td-subinterio-chico "><label >CORRECTA</label></td>
		<td class="td-subinterio-chico "><label >&nbsp;</label></td>
		<td class="td-subinterio-chico "><label >&nbsp;</label></td>
	</tr>
	{assign var=nro value=1}
	{foreach key=key item=item from=$_respuestas}
		<tr>
			<td class="td-interio-Tb">{$nro}</td>
			<td class="td-interio-Tb"><input id="txtRespuesta" type="text" class="txtRespuesta" value="{$item.NOMBRERESPUESTA}"></td>
			<td class="td-interio-Tb"><input id="txtOrden" type="text" class="txtOrden" value="{$item.NUMEROORDENRESPUESTA}"></td>
			<td class="td-interio-Tb"><input id="chkCorrecta" type="checkbox" class="chkCorrecta" {if $item.RESPUESTACORRECTA eq 1}checked{/if}></td>
			<td class="td-interio-Tb"><input id="btnactualizar_{$item.IDOPCREG}" type="button" class="btnactualizar" value="Actualizar"></td>
			<td class="td-interio-Tb"><input id="btneliminar_{$item.IDOPCREG}" type="button" class="btneliminar" value="Eliminar"></td>
		</tr>
		{assign var=nro value=$nro+1}
	{/foreach}
	</table>
	<input id="hdnmsg" type="hidden" >
	<script>

	
		$( ".btnactualizar" ).click(function(e) {
			e.preventDefault();

			var idpregunta = $("#cdgoPregunta").val();
			var idrespuesta = $(this).attr('id').split("_")[1];
			var numeroordenrespuesta = $(this).parent().parent().find(".txtOrden").val();
			var respuestacorrecta = ($(this).parent().parent().find(".chkCorrecta").is(':checked'))?1:0;
			var respuesta = $(this).parent().parent().find(".txtRespuesta").val();
			respuesta = respuesta.replace(" ","$");
			
			//alert($("#hdnmsg").val());
			//alert("ValidarUnaRespuestaCorrecta "+ValidarUnaRespuestaCorrecta());
			//if (ValidarUnaRespuestaCorrecta()==1) alert("si");
			//return;
			ValidarUnaRespuestaCorrecta();
			
			if (($("#hdnmsg").val()==1) && (CantidadCheckMarcados()>1))
				alert("Solo una respuesta de la pregunta es considerada correcta");
			else
			{
				if (confirm("Confirmar en actualizar la respuesta.")) {
				
					getPageWeb ( '', 'OpcionesRpta', 'actualizarRespuesta', '', '&tipoProc=OTROS&idrespuesta='+idrespuesta+'&respuesta='+respuesta+'&numeroordenrespuesta='+numeroordenrespuesta+'&respuestacorrecta='+respuestacorrecta+'&idpregunta='+idpregunta);
					getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val());
				}
			} 
		});
		
		function ValidarUnaRespuestaCorrecta() {
			var resultado = false;
			var datax =  "tipoProc=OTROS&_clase=OpcionesRpta&_accion=ValidarUnaRespuestaCorrectaxPregunta&idpregunta="+$('#cdgoPregunta').val();

			$.ajax({
				type: "POST",
				url: "ajax.php",
				cache: false,
				data: 	datax,
				async: false,
				success: function(data, textStatus) {
					if (data.split("_")[1] == "S")
					{
						//resultado = true;
						//alert("entro a true");
						$("#hdnmsg").val(1);
						//return 1;
					}
					else $("#hdnmsg").val(2);
					
				}
			});
			
				//alert(resultado);

		}
		
		function CantidadCheckMarcados() {
			var searchChecksIDs = $('input:checked').map(function(){
							return $(this).val();
							});
			return searchChecksIDs.length;
		}
		
		$( ".btneliminar" ).click(function(e) {
			e.preventDefault();
			var idrespuesta = $(this).attr('id').split("_")[1];
			if (confirm("Confirmar en eliminar la respuesta.")) {
				getPageWeb ( '', 'OpcionesRpta', 'eliminarRespuesta', '', '&tipoProc=OTROS&idrespuesta='+idrespuesta);
				$(this).parent().parent().remove();
			}
		});
		
		function RegistrarRespuesta() {
			ValidarUnaRespuestaCorrecta();
			var CantidadCheckNuevaMarcado = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;;
			if (($("#hdnmsg").val()==1) && (CantidadCheckMarcados()+(CantidadCheckNuevaMarcado)>1))
				alert("Solo una respuesta de la pregunta es considerada correcta");
			else
			{
				if (confirm("Confirmar en registrar la respuesta.")) {
					var idpregunta = $("#cdgoPregunta").val();
					var respuesta = $("#txtNuevaRespuesta").val();
					respuesta = respuesta.replace(" ","$");
					var numeroordenrespuesta = $("#txtNuevaOrden").val();
					var respuestacorrecta = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;
				
					
					getPageWeb ( '', 'OpcionesRpta', 'registrarRespuesta', '', '&tipoProc=OTROS&idpregunta='+idpregunta+'&respuesta='+respuesta+'&numeroordenrespuesta='+numeroordenrespuesta+'&respuestacorrecta='+respuestacorrecta);
					getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val());
					$("#txtNuevaRespuesta").val("");
					$("#txtNuevaRespuesta").focus;
				}
			}
		}
		
	</script>
</div>
</body>
</html>
