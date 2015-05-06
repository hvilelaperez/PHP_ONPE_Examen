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
        <td  align="center">
            {if ($_part_total_porc_ eq '0') and ($_total_ausente_por eq '0')}
                <br><a style="font-weight:bold">INFORMACI&Oacute;N PENDIENTE</a><br><br>
            {else}
                <img src="imagen.jpg?_tot_participacion={$_part_total_porc_}&_tot_ausentismo={$_total_ausente_por}" />
            {/if}

        </td>
    </tr>    
    <tr>
        <td align="center">
            <table cellpadding="0" class="tablaparticipacion" cellspacing="0" width="80%">
                <tr bgcolor="#5677A0">
                    <td colspan="2" class="td-titulos-Tb " >
                        PARTICIPACI&Oacute;N
                    </td>
                    <td colspan="2" class="td-titulos-Tb ">
                        AUSENTISMO
                    </td>
                    <td class="td-titulos-Tb">&nbsp;</td>
                </tr>
                <tr bgcolor="#5677A0">
                    <td align="center" class="td-subinterio-Tb ">Total Asistentes</td>
                    <td align="center" class="td-subinterio-Tb ">% Total Asistentes</label></td>
                    <td align="center" class="td-subinterio-Tb ">Total Ausentes</td>
                    <td align="center" class="td-subinterio-Tb ">% Total Ausentes</td>
                    <td class="td-subinterio-Tb ">ELECTORES H&Aacute;BILES</td>
                </tr>
                <tr>
                    <td align="center" class="td-interioTotal">{$_part_total_}</td>
                    <td align="center" class="td-interioTotal">{$_part_total_porc_}%</td>
                    <td align="center" class="td-interioTotal">{$_total_ausente_}</td>
                    <td align="center" class="td-interioTotal">{$_total_ausente_por}%</td>
                    <td align="center" class="td-interioTotal">{$_total_habiles}</td>
                </tr>
				<tr>
					<td align="right" 
							{if $tipoCobertura eq "Total" && $ubigeo eq "Todos"}
							colspan="5"
							{else}
							colspan="4"
							{/if}
					>
						{if $tipoCobertura eq "Total" && $ubigeo eq "Todos"}
						{* Seccion cuando se entra a la pantalla de participacion ciudadana*}
							<a class="observacion1" href="participacion-ciudadana-OTROS-Nacional-Todos-Lista.html">Consulta de participación detallado</a>
						{else}
							{if $ubigeo eq "Todos"}
								<a class="observacion1" href="participacion-ciudadana-OTROS-Nacional-{$ubigeo}-Lista.html">Detalle</a>
							{elseif $ubigeo|substr:4:2 neq "00"}
								&nbsp;
							{else}
								<a class="observacion1" href="participacion-ciudadana-OTROS-Nacional-{$ubigeo}-Lista.html">Detalle</a>
							{/if}
						{/if}
					</td>
					{if $tipoCobertura neq "Total"}
					<td align="right">
						<a class="btn-Regresar" onclick="history.go(-1);">Regresar</a>
					</td>
					{/if}
				</tr>
            </table>
        </td>
    </tr>
</table>