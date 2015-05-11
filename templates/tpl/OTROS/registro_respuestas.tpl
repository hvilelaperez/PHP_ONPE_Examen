<div id="dvRespuestas">
Pregunta: <select name="cdgoPregunta" id="cdgoPregunta" onchange="buscarRespuestasxPregunta(this.value);">
    <option selected="selected" value="">SELECCIONE</option>
	{foreach key=key item=item from=$_preguntas}
    <option value="{$item.IDPREREG}">{$item.NOMBREPREGUNTA}</option>
	{/foreach}
</select>
</div>
<br>
<div id="dvRespuestasDetalle">
</div>
	<script>

		getPageWeb ( '', 'Preguntas', 'getListaPreguntas', 'dvRespuestas', '&tipoProc=OTROS');
		//getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta=');
	
		function buscarRespuestasxPregunta(idpregunta) {
			$("#txtNuevaRespuesta").focus();
			getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+idpregunta);
		}
	
	</script>
</body>
</html>
