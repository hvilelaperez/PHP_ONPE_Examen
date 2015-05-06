<select name="cdgoProv" id="cdgoProv" onchange="buscarProvincia_actas(this.value, '{$tipoElec}', 'OTROS')">
    <option selected="selected" value="">--SELECCIONE--</option>
    {foreach key=key item=item from=$_provincias}
        <option value="{$item.CDGO_PROV}">{$item.DESC_PROV}</option>
    {/foreach}
</select>