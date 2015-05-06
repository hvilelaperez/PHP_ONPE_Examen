<select name="cdgoDist" id="cdgoDist" onchange="getResultadosDistOtros('{$_provincia_padre_}', '{$tipoElec}', 'OTROS', this.value, '{$_pantalla_}');" >
    <option selected="selected" value="">TODOS</option>
    {foreach key=key item=item from=$_distritos}
        <option value="{$item.CDGO_DIST}">{$item.DESC_DIST}</option>
    {/foreach}
</select>