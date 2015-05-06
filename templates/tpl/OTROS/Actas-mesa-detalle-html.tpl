<div class="contenido-resultados"> 
    {if $_existe_mesa_ neq ''}
        {if $_boopornumero neq '1'}
            <div id="divRegresar">
                <a class="btn-regresar" href="javascript:void(0)" onClick="actas_porUbigeo_verActsPr('', '{$tipoeElec}', '', '{$_page_}')">Regresar</a>
            </div>
        {/if}
        <div style="clear:both"></div>
        <div id="DivCargando2" style="display:none"><b>&nbsp;&nbsp;Loading...&nbsp;&nbsp;</b><img src="imagenes/ajax-loader.gif" align="absmiddle"></div> 
        <div id="detMesa">
            {include file='OTROS/Actas-mesa-detalle-resultados-html.tpl'}
        </div>
    {else}
        <table align="center">
            <tr>
                <td class="BR_CMPLTO_1PX_BLUE" style="padding:8px">
                    <label class="REV_TIPO_SUB_TIT_12px_red">
                        EL N&Uacute;MERO DE MESA QUE HA INGRESADO NO EXISTE            
                    </label>
                </td>
            </tr>
        </table>
    {/if}
</div>