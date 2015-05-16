<div class="wrap_contenido">
	<div id="dvRespuestas">
		Pregunta: <select name="cdgoPregunta" id="cdgoPregunta" onchange="buscarRespuestasxPregunta(this.value);">
			<option selected="selected" value="">SELECCIONE</option>
			{foreach key=key item=item from=$_preguntas}
			<option value="{$item.IDPREREG}">{$item.NOMBREPREGUNTA}</option>
			{/foreach}
		</select>

	</div>
	Respuesta: <input id="txtNuevaRespuesta" maxlength="100" type="text" style="width:340px;"><br>
	Orden: <input id="txtNuevaOrden" type="text" class="camponumerico"><br>
	¿Es respuesta correcta?: <input id="chkNuevaRespuestaCorrecta" type="checkbox"><br>
	<button class="button1" onclick="RegistrarRespuesta()">Registrar</button>

	<div id="dvRespuestasDetalle">

	</div>

	<script>

		getPageWeb ( '', 'Preguntas', 'getListaPreguntas', 'dvRespuestas', '&tipoProc=OTROS');
		//getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta=');
	
		function buscarRespuestasxPregunta(idpregunta) {
			if (idpregunta!="")
			{
				$("#txtNuevaRespuesta").focus();
				getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+idpregunta);
			}
			else
				getPageWeb ( '', 'UsuarioSistema', 'limpiarDiv', 'dvRespuestasDetalle', '&tipoProc=OTROS' );
				
			$("#txtNuevaRespuesta").val("");
			$("#txtNuevaOrden").val("");
			$("#chkNuevaRespuestaCorrecta").attr("checked",false);
			$("#txtNuevaRespuesta").focus;
		}
		
		$(".camponumerico").keydown(function (e) {
        // Allow: backspace, delete, tab, escape, enter
        if ($.inArray(e.keyCode, [8, 9, 27, 13, 110]) !== -1 ||
             // Allow: Ctrl+A, Command+A
            (e.keyCode == 65 && ( e.ctrlKey === true || e.metaKey === true ) ) || 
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
</body>
</html>
