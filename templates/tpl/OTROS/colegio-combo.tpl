<select name="cdgoCol" id="cdgoCol" onChange="getResultadosColOtros( '{$tipoElec}', 'OTROS', this.value, '{$_pantalla_}')" style="font-size:11px">
    <option selected="selected" value="">TODOS</option>
    {foreach key=key item=item from=$_colegios}
		<option value="{$item.CCODI_COLEGIO}">{$item.TDESC_COLEGIO}</option>
    {/foreach}
</select>