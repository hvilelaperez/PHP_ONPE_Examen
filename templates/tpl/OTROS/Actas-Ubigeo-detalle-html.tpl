<div class="contenido-resultados"> 
    <br />
    <table class="table_mesas" width="80%" cellpadding="0" cellspacing="1" border="0" align="center">
        <tr>
            <td  align="left" colspan="10" class="detalles-busqueda"> 
                <div class="contenedor-chico2">
                    {$totMesas} MESAS EN:            

                    {$nom_departamento} - {$nom_provincia} - {$nom_distrito} <br />

                    {if $actasPor neq "0" and $nomLocal neq "0"}<br />
                        NOMBRE DE LOCAL:            

                        {$nomLocal} <br />
                        DIRECCI&Oacute;N DE LOCAL:            

                        {$dirLocal} 
                    </div>
                </td>
            </tr>
        {/if}
        {if $totMesas > 0}

            <tr>
                <td class="td-subinterio-Tb" colspan="10"> MESA N&ordm;</td>
            </tr>
            {foreach key=key item=item from=$_mesas_ name=arreglo}

                {if $smarty.foreach.arreglo.first}
                    <tr><td onMouseOver="uno(this, 'cccccc');" onMouseOut="dos(this,{if $item.EXISTE_IMAGEN=='2'}'dde6ef'{elseif $item.EXISTE_IMAGEN=='1'}'fafafa'{else}'FFC64F'{/if});" onclick="verDetalleMesa('{$ubigeo}', '{$item.CNUME_MESA}', '{$tipoElec}', '', '{$_page_}')" class="{if $item.EXISTE_IMAGEN=='2'}con-imagen{elseif $item.EXISTE_IMAGEN=='1'}sinimagen{else}sinprocesar{/if}" style="cursor:pointer">{$item.CNUME_MESA}</td>
                    {elseif (($smarty.foreach.arreglo.index + 1) % 10 == 0)}
                        <td onMouseOver="uno(this, 'cccccc');" onMouseOut="dos(this,{if $item.EXISTE_IMAGEN=='2'}'dde6ef'{elseif $item.EXISTE_IMAGEN=='1'}'fafafa'{else}'FFC64F'{/if});" onclick="verDetalleMesa('{$ubigeo}', '{$item.CNUME_MESA}', '{$tipoElec}', '', '{$_page_}')" class="{if $item.EXISTE_IMAGEN=='2'}con-imagen{elseif $item.EXISTE_IMAGEN=='1'}sinimagen{else}sinprocesar{/if}" style="cursor:pointer">{$item.CNUME_MESA}</td></tr>	  
                    {elseif $smarty.foreach.arreglo.index % 10 == 0}		
                    <tr><td onMouseOver="uno(this, 'cccccc');" onMouseOut="dos(this,{if $item.EXISTE_IMAGEN=='2'}'dde6ef'{elseif $item.EXISTE_IMAGEN=='1'}'fafafa'{else}'FFC64F'{/if});" onclick="verDetalleMesa('{$ubigeo}', '{$item.CNUME_MESA}', '{$tipoElec}', '', '{$_page_}')" class="{if $item.EXISTE_IMAGEN=='2'}con-imagen{elseif $item.EXISTE_IMAGEN=='1'}sinimagen{else}sinprocesar{/if}" style="cursor:pointer">{$item.CNUME_MESA}</td>	  
                    {elseif $smarty.foreach.arreglo.last}
                        <td onMouseOver="uno(this, 'cccccc');" onMouseOut="dos(this,{if $item.EXISTE_IMAGEN=='2'}'dde6ef'{elseif $item.EXISTE_IMAGEN=='1'}'fafafa'{else}'FFC64F'{/if});" onclick="verDetalleMesa('{$ubigeo}', '{$item.CNUME_MESA}', '{$tipoElec}', '', '{$_page_}')" class="{if $item.EXISTE_IMAGEN=='2'}con-imagen{elseif $item.EXISTE_IMAGEN=='1'}sinimagen{else}sinprocesar{/if}" style="cursor:pointer">{$item.CNUME_MESA}</td></tr>	  	  
                    {else}	  
                    <td onMouseOver="uno(this, 'cccccc');" onMouseOut="dos(this,{if $item.EXISTE_IMAGEN=='2'}'dde6ef'{elseif $item.EXISTE_IMAGEN=='1'}'fafafa'{else}'FFC64F'{/if});" onclick="verDetalleMesa('{$ubigeo}', '{$item.CNUME_MESA}', '{$tipoElec}', '', '{$_page_}')" class="{if $item.EXISTE_IMAGEN=='2'}con-imagen{elseif $item.EXISTE_IMAGEN=='1'}sinimagen{else}sinprocesar{/if}" style="cursor:pointer">{$item.CNUME_MESA}</td>	  
                {/if}
            {/foreach}
            <tr>
                <td colspan="10">
                    <div id="retiralo1">
                        <table width="140" border="1" class="leyenda-actas">
                            <tr>
                                <td class="c-celeste">&nbsp;</td>
                                <td align="center" valign="middle" class="c-textos">Procesada con imagen                        		</td>
                    </tr>		
                    <tr>
                        <td class="c-gris">&nbsp;</td>
                        <td align="center" valign="middle" class="c-textos" >Procesada sin imagen</td>
                    </tr>
                    <tr>
                        <td class="c-amarillo">&nbsp;</td>
                        <td align="center" valign="middle" class="c-textos">Sin procesar</td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="10"><div class="conte-paginador"><span class="paginador-txt">Total de mesas:</span><div>{$totMesas}</div></div></td>
    </tr>  
    <tr>
        <td colspan="10"><div class="conte-paginador"><span class="paginador-txt">P&aacute;gina:</span><div class="conte-pag">{$_paginas_}</div></div></td>
    </tr>
{else}
    <tr>
        <td colspan="10" class="BR_CMPLTO_1PX_BLUE" align="center" style="padding:5px"> NO SE ENCONTRARON REGISTROS </td>
    </tr>
{/if}
</table>

</div>
