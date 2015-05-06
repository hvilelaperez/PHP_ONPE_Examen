<div class="cuadro_celeste resaltar">ACTA ELECTORAL</div>
<div class="cuadro_celeste" style="display:none">DETALLE DE LA MESA N&deg; {$_nro_mesa_}</div>
<br />
<br />
<table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
    <tr>
        <td  width="35%" align="center" valign="top" class="img-detallemesa"><div class="alinear-izquierda"> 
                {if $mostrar_img_acta}
                    <table cellpadding="0" cellspacing="0" border="0" >
                        <tr>
                            <td align="center"  valign="top" ><div id="imgActa">
                            <img src="
                            {if ($_mesa_participa_vep_ eq "S")}
                            	actas/img/acta_vep.jpg
                            {else} 
                            	actas/img/acta.jpg
                            {/if}
                            " border="0"/></div></td>
                        </tr>
                        <tr>
                            <td align="center"> {if $mostrar_img_acta} <br />
                                <a  href="{$urlll}" class="linkDetalle" target="_blank">ACTA ELECTORAL</a> 

                            {/if} </td>
                    </tr>
                </table>
                {else}
                    <table cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td align="center" valign="middle">
                            <img src="
                            {if ($_mesa_participa_vep_ eq "S")}
							    actas/img/no_disponible_vep.JPG
                            {else}  
                            	actas/img/no_disponible.JPG
                             {/if} 
                            " border="0"/></td>
                        </tr>
                    </table>
                    {/if} 
                        {if $_resoluciones_|count eq '0' } <br/>
                            <span class="td-interio-Tb-det"> No hay resoluciones para el acta seleccionada </span>
                        {else} 
                            <div class="lista_resoluciones resaltar" style="width:80%;">Lista de Resoluciones </div>  
                        {/if}
                        {foreach key=key item=item from=$_resoluciones_}
                            <br/>
                            <span class="td-interio-Tb-det"> {if $item.fileExite}<a  href="{$item.Z_URL}" target="_blank"> {/if}{$item.numRes}{if $item.fileExite}</a>  {/if} | </span>
                            <span class="td-interio-Tb-det">{$item.estadoRes}</span>
                        {/foreach}
                    </div></td>

                <td width="65%" valign="top"><div class="alinear-derecha">
                        <table cellpadding="0" cellspacing="0" border="0" width="100%" class="tabla-detallemesa">
                            <tr >
                                <td class="td-subinterio-Derecho ">Mesa N&deg; </td>
                                <td class="td-interio-Tb resaltar">{$_nro_mesa_}</td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho ">N° Copia</td>
                                <td class="td-interio-Tb">{$_numero_copia_}</td>
                            </tr>
                            <tr>
                                <td align="left" colspan="2"  class="td-interioTotal"><div >INFORMACI&Oacute;N UBIGEO</div></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho "  width="50%"> DEPARTAMENTO </td>
                                <td class="td-interio-Tb"><label > {$nom_departamento} </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >PROVINCIA</td>
                                <td class="td-interio-Tb"><label > {$nom_provincia} </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >DISTRITO</td>
                                <td class="td-interio-Tb"><label > {$nom_distrito} </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho "  valign="top">LOCAL DE VOTACI&Oacute;N</td>
                                <td class="td-interio-Tb"><label > {$_acta_elec_nombre_local_} </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >DIRECCI&Oacute;N</td>
                                <td class="td-interio-Tb"><label >{$_acta_elec_direccion_local_}</label></td>
                            </tr>
                            <tr>
                                <td  colspan="2"  class="td-interioTotal"><div >INFORMACI&Oacute;N MESA</div></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >ELECTORES H&Aacute;BILES</td>
                                <td class="td-interio-Tb"><label > {$_acta_elec_num_habiles_} </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >TOTAL CIUDADANOS QUE VOTARON</td>
                                <td class="td-interio-Tb"><label > <span id="sp_a"> &nbsp;{$_acta_elec_ciu_votaron_2_}&nbsp; </span> </label></td>
                            </tr>
                            <tr >
                                <td class="td-subinterio-Derecho " >
									ESTADO DEL ACTA
								</td>
                                <td class="td-interio-Tb">
									{if $_resoluciones_|count neq '0' and ($_acta_elec_observacion_acta_1 eq 'CONTABILIZADA NORMAL' or $_acta_elec_observacion_acta_1=='CONTABILIZADA ANULADA')}
										ACTA ELECTORAL RESUELTA
									{else}
										{$_acta_elec_observacion_acta_desc_1}
									{/if}
	                            </td>
                            </tr>
                        </table>
                    </div></td>
            </tr>
        </table>
        <br />
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td class="td-interio-Tb-det" colspan="8">#  : El valor consignado en el acta presenta ilegibilidad.</td>
            </tr>
        </table>
        <div class="cuadro_celeste">INFORMACI&Oacute;N DEL ACTA ELECTORAL</div>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">

            <tr>
                <td colspan="8" ></td>
            </tr>
            <tr  >
                <td  class="td-subinterio-Tb " colspan="3"><label >CANDIDATO</label></td>

					<td class="td-subinterio-Tb "><label >Total de Votos</label></td>

            </tr>
            {assign var="nro" value=0}
            {foreach key=key item=item from=$_votos_actas_1}
			
                <tr>
                    
                    <td  class="td-interio-left" colspan="2"><label >{$item.CANDIDATO}<br> {$item.AUTORIDAD} </label></td>
                    <td class="td-interio-Tb" width="45">
                        <img src="imgs/simbolos/1.jpg" width="61" height="60" />
                    </td>
					<td 
						{if $item.BESTADO_AGRUPOL eq "01"}
							class="td-interio-Tb"
						{else}
							style="background:gray"
						{/if}
					><label >
							&nbsp;
							{if $item.BESTADO_AGRUPOL eq "01"}
								{if $item.BILEGIBLE eq "S"}
									#
								{else}
									{$item.TOTAL_VOTOS|number_format:0:'.':','} 
								{/if}
							{/if}
							&nbsp;</label>
					</td>
                </tr>
                {assign var="nro" value=$nro+1}
            {/foreach}
            <tr>
                <td colspan="3" class="td-subinterio-Tb "><label >Votos En Blanco</label></td>
				<td class="td-interio-Tb"><label >&nbsp;
													{if $VOTOS_BLANCOS_BILEGIBLE_1 eq "S"}
													  #
													{else}
														{if $VOTOS_BLANCOS_1 neq ""}
															{$VOTOS_BLANCOS_1}
														{else}
															0
														{/if}
													{/if}
												  &nbsp;</label>
				</td>
            </tr>
            <tr>
                <td colspan="3" class="td-subinterio-Tb "><label >Votos Nulos</label></td>
				<td class="td-interio-Tb"><label >&nbsp;
												  {if $VOTOS_NULOS_BILEGIBLE_1 eq "S"}
													#
												  {else}
													{if $VOTOS_NULOS_1 neq ""}
														{$VOTOS_NULOS_1}
													{else}
														0
													{/if}
												  {/if}
												   &nbsp;</label>
				</td>
            </tr>
            <tr>    	
				<td colspan="3" class="td-subinterio-Tb "><label >Votos Impugnados</label></td>
				<td class="td-interio-Tb"><label >&nbsp;
											  {if $VOTOS_IMPUGNA_BILEGIBLE_1 eq "S"}
												 #
											  {else}
												{if $VOTOS_IMPUGNA_1 neq ""}
													{$VOTOS_IMPUGNA_1}
												{else}
													0
												{/if}
											  {/if}  
											  &nbsp;</label>
				</td>
            </tr>
            <tr>    	
                <td colspan="3" class="td-subinterio-Tb "><label >TOTAL DE VOTOS EMITIDOS</label></td>
				<td class="td-interio-Tb">
					<label >&nbsp;
					{if $_acta_elec_observacion_acta_1 eq 'OBSERVADA'}  
					{else} 
					   {$VOTOS_VALIDOS_1+$VOTOS_BLANCOS_1+$VOTOS_NULOS_1+$VOTOS_IMPUGNA_1|number_format:0:'.':','} 
					{/if}&nbsp;</label>
				</td>
            </tr>
        </table>


        {*Ubigeos de Voto electronico*}
        
        {if $_ASISTIO_NO_VOTO_ > 0}
            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                <tr>
                    <td class="td-interio-Tb-det" colspan="8">Los votos blancos incluyen {$_ASISTIO_NO_VOTO_}  votos de ciudadanos que asistieron y no votaron por voto electrónico; en aplicación del artículo 23 del Reglamento.</td>
                </tr>
            </table>
        {/if}
        