<select name="cdgoProv" id="cdgoProv" onchange="
        buscarProvinciaOtros(this.value, '{$tipoElec}', 'OTROS');
        /*getResultadosDistReg(this.value, '{$tipoElec}', 'OTROS', '', '');*/
        ">
    <option selected="selected" value="">TODOS</option>
    {foreach key=key item=item from=$_provincias}
        <option value="{$item.CDGO_PROV}">{$item.DESC_PROV}</option>
    {/foreach}
</select>
