<select name="cdgoDist" id="cdgoDist" onchange="
        getPageWeb('', 'actas', 'getLocalesVotacion', 'divLocal', '&tipoElec=04&tipoProc=OTROS&ubigeo=' + this.value);
        getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=OTROS');" >
    <option  selected="selected" value="">--SELECCIONE--</option>
    {foreach key=key item=item from=$_distritos}
        <option value="{$item.CDGO_DIST}">{$item.DESC_DIST}</option>
    {/foreach}
</select>