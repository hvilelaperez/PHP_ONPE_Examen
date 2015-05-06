<select name="cdgoDep" id="cdgoDep" onChange="getProvinciasDepa_acta('{$tipoElec}', 'OTROS', this.value);">
    <option selected="selected" value="">--SELECCIONE--</option>

    {foreach key=key item=item from=$_departamentos}
        <option value="{$item.CDGO_DEP}">{$item.DESC_DEP}</option>
    {/foreach}

</select>