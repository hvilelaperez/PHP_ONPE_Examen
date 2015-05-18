	<table id="tblRespuestas" border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="50%" style="width:740px">
	<tr bgcolor="#5677A0">  
		<td width="5%" class="td-subinterio-chico "><label >Nro</label></td>
		<td width="65%" class="td-subinterio-chico "><label >RESPUESTA</label></td>
		<td width="5%" class="td-subinterio-chico "><label >ORDEN</label></td>
		<td width="5%" class="td-subinterio-chico "><label >CORRECTA</label></td>
		<td width="15%" class="td-subinterio-chico "><label >&nbsp;</label></td>
		<td width="15%" class="td-subinterio-chico "><label >&nbsp;</label></td>
	</tr>
	{assign var=nro value=1}
	{foreach key=key item=item from=$_respuestas}
		<tr>
			<td class="td-interio-Tb">{$nro}</td>
			<td class="td-interio-Tb"><input id="txtRespuesta" type="text" class="txtRespuesta" maxlength="100" style="width:340px;" value="{$item.NOMBRERESPUESTA}"></td>
			<td class="td-interio-Tb"><input id="txtOrden" type="text" class="txtOrden camponumerico" style="width:30px;" value="{$item.NUMEROORDENRESPUESTA}"></td>
			<td class="td-interio-Tb"><input id="chkCorrecta" type="checkbox" class="chkCorrecta" {if $item.RESPUESTACORRECTA eq 1}checked{/if}></td>
			<td class="td-interio-Tb"><button id="btnactualizar_{$item.IDOPCREG}" class="btnactualizar button1">Actualizar</button></td>
			<td class="td-interio-Tb"><button id="btneliminar_{$item.IDOPCREG}" class="btneliminar button1">Eliminar</button></td>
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
			
			ValidarUnaRespuestaCorrecta();
			
			if (($("#hdnmsg").val()==1) && (CantidadCheckMarcados()>1))
			{
				alert("Solo una respuesta de la pregunta es considerada correcta");
				return;
			}
				
			if (numeroordenrespuesta=="")
			{
				alert("Por favor ingrese el orden de la respuesta");
				return;
			}
			
			if (parseInt(numeroordenrespuesta)<=0)
			{
				alert("El orden de la pregunta debe ser un valor mayor que cero");
				return;
			}
				
			if (confirm("Confirmar en actualizar la respuesta.")) {
			
				getPageWeb ( '', 'OpcionesRpta', 'actualizarRespuesta', '', '&tipoProc=OTROS&idrespuesta='+idrespuesta+'&respuesta='+respuesta+'&numeroordenrespuesta='+numeroordenrespuesta+'&respuestacorrecta='+respuestacorrecta+'&idpregunta='+idpregunta);
				getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val());
				$("#txtNuevaRespuesta").val("");
				$("#txtNuevaOrden").val("");
				$("#chkNuevaRespuestaCorrecta").attr("checked",false);
				$("#txtNuevaRespuesta").focus;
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
				error: function() { alert( "Servicio de red no disponible." );  },
				success: function(data, textStatus) {
					if (data.split("_")[1] == "S")
					{

						$("#hdnmsg").val(1);
					}
					else $("#hdnmsg").val(2);
					
				}
			});
			
				//alert(resultado);

		}
		
		function CantidadCheckMarcados() {
			var CantidadCheckNuevaMarcado = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;;
			var searchChecksIDs = $('input:checked').map(function(){
							return $(this).val();
							});
			var resultado = searchChecksIDs.length;
			if (resultado==0) 
				return resultado;
			else
				resultado=resultado-CantidadCheckNuevaMarcado;
				
			return resultado;
		}
		
		$( ".btneliminar" ).click(function(e) {
			e.preventDefault();
			var idrespuesta = $(this).attr('id').split("_")[1];
			if (confirm("Confirmar en eliminar la respuesta.")) {
				getPageWeb ( '', 'OpcionesRpta', 'eliminarRespuesta', '', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val()+'&idrespuesta='+idrespuesta);
				$(this).parent().parent().remove();
				$("#txtNuevaRespuesta").val("");
				$("#txtNuevaOrden").val("");
				$("#chkNuevaRespuestaCorrecta").attr("checked",false);
				$("#txtNuevaRespuesta").focus;
			}
		});
		
		function RegistrarRespuesta() {
		
			if ($("#cdgoPregunta").val()=="")
			{
				alert("Por favor seleccione la pregunta");
				return;
			}
			
			if ($("#txtNuevaOrden").val()=="")
			{
				alert("Por favor ingrese el orden de la respuesta");
				return;
			}
			
			if (parseInt($("#txtNuevaOrden").val())<=0)
			{
				alert("El orden de la pregunta debe ser un valor mayor que cero");
				return;
			}
			
			
			if ({$_respuestas|count}==4)
			{
				alert("Solo puede registrarse hasta 4 respuestas");
				return;
			}
			
			ValidarUnaRespuestaCorrecta();
			var CantidadCheckNuevaMarcado = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;;
			if (($("#hdnmsg").val()==1) && ((CantidadCheckMarcados()+CantidadCheckNuevaMarcado)>1))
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
					$("#txtNuevaOrden").val("");
					$("#chkNuevaRespuestaCorrecta").attr("checked",false);
					$("#txtNuevaRespuesta").focus;
				}
			}
		}

	$(".camponumerico").keydown(function (e) {
		// Allow: backspace, delete, tab, escape, enter, delete
		if ($.inArray(e.keyCode, [8, 9, 27, 13, 110, 46]) !== -1 ||
			 // Allow: Ctrl+A, Command+A
			(e.keyCode == 65 && ( e.ctrlKey === true || e.metaKey === true ) ) || 
			// Allow: Ctrl+C
			(e.keyCode == 67 && e.ctrlKey === true) || 
			// Allow: Ctrl+V
			(e.keyCode == 86 && e.ctrlKey === true) || 			
			 // Allow: home, end, left, right, down, up
			(e.keyCode >= 35 && e.keyCode <= 40)) {
				 // let it happen, don't do anything
				 return;
		}
		// Ensure that it is a number and stop the keypress
		if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
			e.preventDefault();
		}
	});
		
	</script>
