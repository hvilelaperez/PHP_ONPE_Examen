{if $_locales_votacion_ neq ''}
    <select name="actas_ubigeo" id="actas_ubigeo" onchange="actas_porUbigeo_verActsPr(this.value, '', '', 1)" >
        <option value="-1?-1" selected="selected">--SELECCIONE--</option>
        {foreach key=key item=item from=$_locales_votacion_}
            <option value="{$item.CCODI_LOCAL}?{$item.CCODI_UBIGEO}">{$item.TNOMB_LOCAL}</option>
        {/foreach}
    </select>
{else}
    <b> &nbsp;&nbsp;No Existen Locales </b> 
{/if}