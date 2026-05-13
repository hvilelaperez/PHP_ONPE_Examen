Pregunta: 
<select name="cdgoPregunta" id="cdgoPregunta" style="font-size:12px" onchange="buscarRespuestasxPregunta(this.value);">
    <option selected="selected" value="">SELECCIONE</option>
	{foreach key=key item=item from=$_preguntas}
    <option value="{$item.IDPREREG}">{$item.NOMBREPREGUNTA}</option>
	{/foreach}
</select>