<select name="cdgoCand" id="cdgoCand" onchange="getResultadosCandidatoOtros(this.value);" >
<option selected="selected" value="">TODOS</option>
{foreach key=key item=item from=$_candidatos}
     <option value="{$item.CCODI_AGRUPOL}">{$item.NOMBRE}</option>
{/foreach}
</select>