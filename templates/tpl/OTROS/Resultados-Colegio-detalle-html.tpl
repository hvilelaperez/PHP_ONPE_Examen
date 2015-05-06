<br/>

{if $distrito_ eq ""}
	<div style="clear:both"></div>
	<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
		<tr>
			<td align="center"><div style="text-align:center; font-weight:bold;
									padding-bottom:10px;">ACTAS PROCESADAS {$_porcProcsdas}%</div></td> 
		</tr>        
		<tr>
			<td align="center" ><label class="actualizado"> ACTAS CONTABILIZADAS {$_porc_avance}%<br>
					ACTUALIZADO EL {$_fecha} A LAS {$_hora} </label></td>
		</tr>
	</table>
	<div id="dvResultadosGeneral">
		<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
		{*<tr>  
			<td rowspan="1" align="center"  class="td-subinterio-chico " colspan="3"><label >DEPARTAMENTO</label></td>
			<td  class="td-subinterio-chico" colspan="7"><label >VOTOS</label></td>
		</tr>*}
		<tr bgcolor="#5677A0">
			<td align="center"  class="td-subinterio-chico "><label ><b>COLEGIO<br>PROFESIONAL</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>VOTOS<br>VÁLIDOS</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>VOTOS<br>EN BLANCO</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>VOTOS<br>NULOS</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>VOTOS<br>EMITIDOS</b></label></td>
			{*<td align="center"  class="td-subinterio-chico "><label ><b>% VOTOS<br>EMITIDOS</b></label></td>*}
		</tr>
		{foreach item=item from=$_votos_}
		{assign var="VOTOS_EMITIDOS" value=$item.TOTAL_VOTOS+$item.TOTAL_BLANCOS+$item.TOTAL_NULOS+$item.TOTAL_IMPUGNADOS}
		<tr>
			<td style="text-align:center" class="td-interio-Tb"><label >{$item.TDESC_COLEGIO}</label></td>
			<td class="td-interio-Tb"><label> {$item.TOTAL_VOTOS|number_format:0:'.':','} </label></td> 
			<td class="td-interio-Tb"><label> {$item.TOTAL_BLANCOS|number_format:0:'.':','} </label></td> 
			<td class="td-interio-Tb"><label> {$item.TOTAL_NULOS|number_format:0:'.':','} </label></td> 
			<td class="td-interio-Tb"><label>{$VOTOS_EMITIDOS|number_format:0:'.':','}</label></td> 
			{*
			{if $VOTOS_EMITIDOS eq "0"}
				<td class="td-interio-Tb"><label>0.00</label></td> 
			{else}
				{assign var="TOTAL_VOTOS_PORCENTAJE" value=$item.TOTAL_VOTOS/$VOTOS_EMITIDOS*100}
				<td class="td-interio-Tb"><label>{$TOTAL_VOTOS_PORCENTAJE|string_format:"%.2f"}</label></td> 
			{/if}
			*}
		</tr>
		{/foreach}
		</table>
	</div>
{else}
	<div style="clear:both"></div>
	<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
		<tr>
			<td align="center"><div style="text-align:center; font-weight:bold;
									padding-bottom:10px;">ACTAS PROCESADAS {$_porcProcsdas}%</div></td> 
		</tr>        
		<tr>
			<td align="center" ><label class="actualizado"> ACTAS CONTABILIZADAS {$_porc_avance}%<br>
					ACTUALIZADO EL {$_fecha_ubi} A LAS {$_hora_ubi} </label></td>
		</tr>
	</table>
	<div id="dvBarra" style="clear:both">
		<table>
		<tr>
		  <td><img src="graficoBarraResultado-otros.jpg?ubigeo={$distrito_}&tipoElec=04"></td>
		</tr>
		<tr>
		  <td><a onclick="RegresarCandidatos()" class="observacion1" style="width:200px"><span>Regresar a candidatos</span></a></td>
		</tr>
		</table>
	</div>


	<div id="dvResultadosCompleto">
			<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
				<tr>  
					<td rowspan="2" align="center"  class="td-subinterio-chico " colspan="3"><label >CANDIDATO</label></td>
					<td  class="td-subinterio-chico " colspan="7"><label >VOTOS</label></td>
		</tr>
		<tr bgcolor="#5677A0">
			<td align="center"  class="td-subinterio-chico "><label ><b>TOTAL</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>% VOTOS VALIDOS</b></label></td>
			<td align="center"  class="td-subinterio-chico "><label ><b>% VOTOS EMITIDOS</b></label></td>
		</tr>
		{assign var="nro" value=1}  
		{assign var="VOTOS_EMITIDOS" value=$VOTOS_VALIDOS+$VOTOS_BLANCOS+$VOTOS_NULOS+$VOTOS_IMPUGNA}
		{foreach key=key item=item from=$_votos_}
			<tr>
				<td colspan="2" class="td-interio-Tb" width="45">
					<img src="imgs/simbolos/1.jpg" width="61" height="60"/>
				</td>
				{*<td class="td-interio-Tb" width="45">
					<img src="imgs/candidatos/{$item.IMAGENAGRUPACION}" width="61" height="60"/>
				</td>*}
				<td style="text-align:left" class="td-interio-Tb"><label >{$item.CANDIDATO}<br/>{$item.AUTORIDAD}</label></td>
				<td class="td-interio-Tb"><label > {$item.TOTAL_VOTOS|number_format:0:'.':','} </label></td> 
				{if $VOTOS_VALIDOS eq "0"}
					<td class="td-interio-Tb"><label >0.00</label></td> 
					<td class="td-interio-Tb"><label >0.00</label></td> 
				{else}
					{assign var="TOTAL_VOTOS_PORCENTAJE" value=$item.TOTAL_VOTOS/$VOTOS_VALIDOS*100}
					{assign var="TOTAL_VOTOS_PORCENTAJE2" value=$item.TOTAL_VOTOS/$VOTOS_EMITIDOS*100}
					<td class="td-interio-Tb"><label > {$TOTAL_VOTOS_PORCENTAJE|string_format:"%.2f"} </label></td>
					<td class="td-interio-Tb"><label > {$TOTAL_VOTOS_PORCENTAJE2|string_format:"%.2f"} </label></td>
				{/if}
			</tr>
			{assign var="nro" value=$nro+1}
		{/foreach}
			<tr><td colspan="4">&nbsp;</td></tr>
			<tr>
				<td align="center"  class="td-subinterio-chico " colspan="3"><label > TOTAL DE VOTOS VÁLIDOS</label></td>
				<td class="td-interio-Tb" colspan="1"><label > {$VOTOS_VALIDOS|number_format:0:'.':','} </label></td>
				{if $VOTOS_VALIDOS eq "0"}
					<td class="td-interio-Tb" colspan="1"><label >0.00</label></td>
				{else}
					<td class="td-interio-Tb" colspan="1"><label >100.00</label></td>
				{/if}
				{if $VOTOS_EMITIDOS eq "0"}
					<td class="td-interio-Tb" colspan="1"><label >0.00</label></td>
				{else}
					<td class="td-interio-Tb" colspan="1"><label > {($VOTOS_VALIDOS/$VOTOS_EMITIDOS*100)|string_format:"%.2f"} </label></td>
				{/if}	
			</tr>  
			<tr>
				<td align="center"  class="td-subinterio-chico " colspan="3"><label >VOTOS EN BLANCO</label></td>
				<td class="td-interio-Tb" colspan="1"><label > {$VOTOS_BLANCOS|number_format:0:'.':','} </label></td>
				<td class="td-interio-Tb" colspan="1"><label > &nbsp; </label></td>
				{if $VOTOS_EMITIDOS eq "0"}
					<td class="td-interio-Tb" colspan="1"><label >0.00</label></td>
				{else}
					<td class="td-interio-Tb" colspan="1"><label > {($VOTOS_BLANCOS/$VOTOS_EMITIDOS*100)|string_format:"%.2f"} </label></td>
				{/if}
			</tr>
			<tr>
				<td align="center"  class="td-subinterio-chico " colspan="3"><label>VOTOS NULOS</label></td>
				<td class="td-interio-Tb" colspan="1"><label > {$VOTOS_NULOS|number_format:0:'.':','} </label></td>
				<td class="td-interio-Tb" colspan="1"><label > &nbsp; </label></td>
				{if $VOTOS_EMITIDOS eq "0"}
					<td class="td-interio-Tb" colspan="1"><label >0.00</label></td>
				{else}
					<td class="td-interio-Tb" colspan="1"><label > {($VOTOS_NULOS/$VOTOS_EMITIDOS*100)|string_format:"%.2f"} </label></td>
				{/if}
			</tr>
			{*<tr>
			<td align="center"  class="td-subinterio-chico " colspan="2"><label >IMPUGNADOS</label></td> 
			<td class="td-interio-Tb" colspan="1"><label > {$VOTOS_IMPUGNA|number_format:0:'.':','} </label>
			</td>
			</tr>*}
			<tr>
				<td align="center"  class="td-subinterio-chico " colspan="3"><label > TOTAL DE VOTOS EMITIDOS</label></td>
				<td class="td-interio-Tb" colspan="1"><label >
						{assign var="VOTOS_EMITIDOS" value=$VOTOS_VALIDOS+$VOTOS_BLANCOS+$VOTOS_NULOS+$VOTOS_IMPUGNA} {$VOTOS_EMITIDOS|number_format:0:'.':','} </label></td>
				<td class="td-interio-Tb" colspan="1"><label > &nbsp; </label></td>	
				<td class="td-interio-Tb" colspan="1"><label >
				{if $VOTOS_EMITIDOS eq "0"}
					0.00
				{else}
					100.00
				{/if}
				</label></td>	
			</tr>

			</table>

			<table border="0" cellpadding="0" cellspacing="0" align="center"  width="90%">

				<tr>
					<td align="left" colspan="7">
						<div class="contenedor-icourna"><label >Ciudadanos que Votaron (CV):</label>
							<label > {$_tot_ciudadanos_votaron_}</label><br />

							<label >Electores   H&aacute;biles (EH):</label>
							<label > {$_electores_habil_}</label><br />
							<label >Estos datos corresponden a las actas contabilizadas</label>	  
						</div></td>
				</tr>
			</table>

			{*Ubigeo referente a voto electronico*}
			{*if $ASISTIO_NO_VOTO > 0*}
			{*
				<tr>
					<td style="padding:5px" colspan="7">
						<label style="font-family:Arial;font-size:12px;">
							<br><br>Los votos blancos incluyen {$ASISTIO_NO_VOTO}  votos de ciudadanos que asistieron y no votaron por voto electrónico; en aplicación del artículo 23 del Reglamento<br><br>
						</label>
					</td> 
				</tr>
			*}
			{*/if*}
			<tr>
				<td colspan="7" align="center">

					<table cellpadding="0" cellspacing="0" border="0" width="60%">
						<tr>
							<td  class="td-subinterio-chico " colspan="2"><label >ACTAS</label></td>
						</tr>
						<tr bgcolor="#5677A0">
							<td  class="td-subinterio-chico "><label >ACTAS PROCESADAS {$_porcProcsdas}% (*)</label></td>
							<td  class="td-subinterio-chico "><label >{$_procesadas}</label></td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Contabilizadas Normales (A)</label></td>
							<td class="td-interio-Tb"><label >{$_cont_normal_}</label></td>
						</tr>
						<tr bgcolor="#5677A0">
							<td  class="td-subinterio-chico " colspan="2"><label >ACTAS ENVIADAS AL JEE</label> <img onclick="javascript:popUp2 ( 'info.html' )" src="imgs/info.png" class="info"></td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Con Votos Impugnados</label></td>
							<td class="td-interio-Tb"><label >{$_impugnada_}</label></td>
						</tr>
						<tr>
							<td class="td-interio-left"><label >Con Error Material</label></td>
							<td class="td-interio-Tb"><label >{$_error_mat_} </label></td>
						</tr>
						<tr>
							<td class="td-interio-left">Con Ilegibilidad </td>
							<td class="td-interio-Tb">{$_con_ilegibilidad_}</td>
						</tr>
						<tr>
							<td class="td-interio-left">Incompleta </td>
							<td class="td-interio-Tb">{$_incompleta_}</td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Con Solicitud de Nulidad</label></td>
							<td class="td-interio-Tb"><label >{$_sol_nulidad_}</label></td>
						</tr>
						<tr>
							<td class="td-interio-left">Acta sin datos </td>
							<td class="td-interio-Tb">{$_sin_datos_}</td>
						</tr>
						<tr>
							<td class="td-interio-left">Acta Extraviada </td>
							<td class="td-interio-Tb">{$_extraviada_}</td>
						</tr>
						<tr>
							<td class="td-interio-left">Acta sin firmas </td>
							<td class="td-interio-Tb">{$_sin_firmas_}</td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Con m&aacute;s de un tipo de Observaci&oacute;n</label></td>
							<td class="td-interio-Tb"><label >{$_ileg_obs_}</label></td>
						</tr>
						<tr bgcolor="#5677A0">
							<td  class="td-subinterio-chico " colspan="2"><label >ANULADAS POR RESOLUCI&Oacute;N</label></td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Contabilizadas Anuladas  (K)</label></td>
							<td class="td-interio-Tb"><label >{$_cont_anulada_}</label></td>
						</tr>
						<tr>
							<td class="td-interio-left"><label > Actas de Mesas No Instaladas (L)</label></td>
							<td class="td-interio-Tb"><label >{$_mesas_no_inst}</label></td>
						</tr>
						<tr bgcolor="#5677A0">
							<td  class="td-subinterio-chico "><label >ACTAS POR PROCESAR ({$_actas_por_procesar}%)</label></td>
							<td  class="td-subinterio-chico "><label > {$_actas_procesar} </label></td>
						</tr>
					</table>
					<div class="contenedor-chico">
						<table cellpadding="0" cellspacing="0" border="0" width="30%">
							<tr bgcolor="#5677A0">
								<td  class="td-subinterio-chico "><label >Mesas a Instalar</label></td>
								<td  class="td-subinterio-chico "><label >{$_total_mesas_}</label></td>
							</tr>
							<tr>
								<td class="td-interio-left">Mesas Instaladas (M)</td>
								<td class="td-interio-Tb">{$_total_mesas_instaladas_}</td>
							</tr>
							<tr>
								<td class="td-interio-left">
									Mesas No Instaladas (N)</td>
								<td class="td-interio-Tb"><label >{$_mesas_no_inst}</label></td>
							</tr>
							<tr>
								<td class="td-interio-left">Mesas Por Informar (O)</td>
								<td class="td-interio-Tb">{$_mesas_por_informar}</td>
							</tr>
							<tr bgcolor="#5677A0">
								<td  class="td-subinterio-chico " colspan="2"><label >Información Referencial </label></td>
							</tr>
							<tr>
								<td class="td-interio-left"> Mesas Agrupadas</td>
								<td class="td-interio-Tb"><label >{$_mesas_agrupadas_}</label></td>
							</tr>
							<tr>
								<td class="td-interio-left"><label >Grupos de Votación </label></td>
								<td class="td-interio-Tb"><label >{$_grupos_votacion_} </label></td>
							</tr>
						</table>
					</div>
					<div class="contenedor-chico">
						<table>
							<tbody>
								<tr>
									<td class="arial_contenido" rowspan="2">% de Actas contabilizadas</td>
									<td nowrap="" class="arial_contenido" rowspan="2"><div align="center">=</div></td>
									<td valign="bottom" nowrap="" style="border-bottom-style:solid; border-bottom-width:1px; border-bottom-color:#000000" class="arial_contenido"><div align="center" class="arial_contenido_negrita">A+K+L </div></td>
								</tr>
								<tr>
									<td valign="top" nowrap="" class="arial_contenido"><div align="center" class="arial_contenido_negrita">M+N+O </div></td>
								</tr>
							</tbody>
						</table>
					</div>
					<div style="clear:both; height:10px;"> </div>
					<div align="left" style="text-align:left">
						<div class="td-interio-Tb-det" style="padding-bottom:5px; text-align:left" align="left"> *&nbsp; Actas Procesadas: Todas aquellas actas que ingresaron al CC y pasaron por la 1&deg; y 2&deg; digitaci&oacute;n. </div>
					</div>

				</td>
			</tr>
			</table>
		
		<table>
			<tr>
				<td>
					<a href="#top" class="btn-subir"><span class="ico-subir ico-separacion">Subir</span></a>

					  {if $_porc_avance neq "0.00"}
						{*<a id="btnGraficoBarra" onclick="VerGraficoBarra()" class="btn_ico_barra ico-separacion">Ver gráfico barras</a>*}
					  {/if}
				</td>
			</tr>
		</table>
	</div>
	<script>
	$("#dvBarra").hide();

	var pantalla = 1;
	function RegresarCandidatos() {
	  $("#dvBarra").hide();
	  $("#dvResultadosCompleto").show();
	  $("#btnGraficoBarra").show();
	}

	function VerGraficoBarra() {
	  $("#dvResultadosCompleto").hide();
	  $("#btnGraficoBarra").hide();
	  $("#dvBarra").show();
	}

	</script>

{/if}