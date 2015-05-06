<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td align="center" class="td-titulos-Tb">
            ACTAS CONTABILIZADAS
        </td>
    </tr>
    <tr>
        <td>&nbsp;
        </td>
    </tr>
    <tr>
        <td class="actualizado">
            Actualizado el
            {$_fecha} a las
            {$_hora} h
        </td>
    </tr>
	{if $ubigeo neq "Todos"}
	<tr>
        <td align="center" class="td-titulos-Tb">
			{if $departamento neq ""}Región:{$departamento}{/if}
			{if $provincia neq ""} > Provincia:{$provincia}{/if}
			{if $distrito neq ""} > Distrito:{$distrito}{/if}
        </td>
    </tr>
	{/if}
    <tr>
        <td align="center">
            <table cellpadding="0" class="tablaparticipacion" cellspacing="0" width="80%">
                <tr bgcolor="#5677A0">
					<td colspan="1" class="td-titulos-Tb " >&nbsp;</td>
                    <td colspan="2" class="td-titulos-Tb " >
                        PARTICIPACI&Oacute;N
                    </td>
                    <td colspan="2" class="td-titulos-Tb ">
                        AUSENTISMO
                    </td>
                    <td colspan="2" class="td-titulos-Tb">&nbsp;</td>
                </tr>
                <tr bgcolor="#5677A0">
					<td align="center" class="td-subinterio-Tb ">
						{if $ubigeo eq "Todos"}
							DEPARTAMENTO
						{else if $ubigeo|substr:2:4 eq "0000"}
							PROVINCIA
						{else if $ubigeo|substr:4:2 eq "00"}
							DISTRITO
						{/if}
					</td>
					
                    <td align="center" class="td-subinterio-Tb ">Total Asistentes</td>
                    <td align="center" class="td-subinterio-Tb ">% Total Asistentes</label></td>
                    <td align="center" class="td-subinterio-Tb ">Total Ausentes</td>
                    <td align="center" class="td-subinterio-Tb ">% Total Ausentes</td>
                    <td class="td-subinterio-Tb ">ELECTORES H&Aacute;BILES</td>
                </tr>
				{assign var="SUMA_ELECTORES_HABILES" value=0}
				{assign var="SUMA_PARTICIPACION" value=0}
				{foreach key=key item=item from=$_resultado}
                <tr>
					<td align="center" class="td-interio-Tb">
						{assign var="Auxiliar_Ubigeo" value=""}
						{if $ubigeo eq "Todos"}
							{$item.DEPARTAMENTO}
							{assign var="Auxiliar_Ubigeo" value=$item.UBIGEO_DEPARTAMENTO}
						{else if $ubigeo|substr:2:4 eq "0000"}
							{$item.PROVINCIA}
							{assign var="Auxiliar_Ubigeo" value=$item.UBIGEO_PROVINCIA}
						{else if $ubigeo|substr:4:2 eq "00"}
							{$item.DISTRITO}
							{assign var="Auxiliar_Ubigeo" value=$item.UBIGEO_DISTRITO}
						{/if}
					</td>
					{if $item.TOT_ELECTORES_HABILES eq "0"}
						{assign var="TOTAL_PARTICIPACION_PORCENTAJE" value=0}
						{assign var="TOTAL_AUSENTISMO_PORCENTAJE" value=0}
					{else}
						{assign var="TOTAL_PARTICIPACION_PORCENTAJE" value=$item.TOT_CIUDADANOS_VOTARON/$item.TOT_ELECTORES_HABILES*100}
						{assign var="TOTAL_AUSENTISMO_PORCENTAJE" value=($item.TOT_ELECTORES_HABILES-$item.TOT_CIUDADANOS_VOTARON)/$item.TOT_ELECTORES_HABILES*100}
					{/if}
                    <td align="center" class="td-interio-Tb">{$item.TOT_CIUDADANOS_VOTARON|number_format:0:'.':','}</td>
                    <td align="center" class="td-interio-Tb">{$TOTAL_PARTICIPACION_PORCENTAJE|string_format:"%.2f"}%</td>
                    <td align="center" class="td-interio-Tb">{($item.TOT_ELECTORES_HABILES-$item.TOT_CIUDADANOS_VOTARON)|number_format:0:'.':','}</td>
                    <td align="center" class="td-interio-Tb">{$TOTAL_AUSENTISMO_PORCENTAJE|string_format:"%.2f"}%</td>
                    <td align="center" class="td-interio-Tb">{$item.TOT_ELECTORES_HABILES|number_format:0:'.':','}</td>
					
					{assign var="SUMA_ELECTORES_HABILES" value=$SUMA_ELECTORES_HABILES+$item.TOT_ELECTORES_HABILES}
					{assign var="SUMA_PARTICIPACION" value=$SUMA_PARTICIPACION+$item.TOT_CIUDADANOS_VOTARON}
                </tr>
				{/foreach}
				<tr>
					<td align="center" class="td-interioTotal">
						TOTALES
					</td>
					{if $SUMA_ELECTORES_HABILES eq "0"}
						{assign var="SUMA_PARTICIPACION_PORCENTAJE" value=0}
						{assign var="SUMA_AUSENTISMO_PORCENTAJE" value=0}
					{else}
						{assign var="SUMA_PARTICIPACION_PORCENTAJE" value=$SUMA_PARTICIPACION/$SUMA_ELECTORES_HABILES*100}
						{assign var="SUMA_AUSENTISMO_PORCENTAJE" value=($SUMA_ELECTORES_HABILES-$SUMA_PARTICIPACION)/$SUMA_ELECTORES_HABILES*100}
					{/if}
                    <td align="center" class="td-interioTotal">{$SUMA_PARTICIPACION|number_format:0:'.':','}</td>
                    <td align="center" class="td-interioTotal">{$SUMA_PARTICIPACION_PORCENTAJE|string_format:"%.2f"}%</td>
                    <td align="center" class="td-interioTotal">{($SUMA_ELECTORES_HABILES-$SUMA_PARTICIPACION)|number_format:0:'.':','}</td>
                    <td align="center" class="td-interioTotal">{$SUMA_AUSENTISMO_PORCENTAJE|string_format:"%.2f"}%</td>
                    <td align="center" class="td-interioTotal">{$SUMA_ELECTORES_HABILES|number_format:0:'.':','}</td>
                </tr>
				<tr>
					<td align="right" colspan="7">
						<a class="btn-Regresar" onclick="history.go(-1);">Regresar</a>
					</td>
				</tr>
            </table>
        </td>
    </tr>
</table>