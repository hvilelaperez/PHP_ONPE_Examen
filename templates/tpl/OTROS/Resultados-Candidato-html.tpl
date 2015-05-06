{include file="include_objetos_inicio.tpl"}

<body onLoad="activarEnlaceMenu(11);">
              <div class="bg_cabecera">
              	{include file="include_html_cabecera.tpl"}
              </div>
                  <div class="contenido"><a name = "top"></a> 
                      <div class="contCentroInteriores"> {include file="include_html_menu.tpl"}
                          <div class="contPrincipal"> 
                              {include file="include_html_fecha.tpl"}
                              <div style="clear:both"></div>
                              <div class="contInteriorResultado"><div id="imprimelo">{include file="OTROS/include_nombre_eleccion.tpl"}</div>
                              	<div class="wrap_contenido">
                                	<div class="contLegendGenr"><span id="imprimelo2">RESULTADOS POR CANDIDATO DE LOS COLEGIOS PROFESIONALES</span></div>
                                  <div class="contenidoFieldset">
                                      
                                  <div id="imprimelo3">
								      <table>
										<tr>
										  <td width="33%"><form name="formPDF">
															<a onclick="VerReportePDF()" class="btn-subir" style="width:250px"><span>Reporte detallado en PDF</span></a>
														  </form>
										  </td>
										  <td width="34%">&nbsp;</td>
										  <td width="33%">
										  {if $_porc_avance neq "0.00"}
											<a id="btnGraficoPie" onclick="VerGraficoPie()" class="btn_ico_barra" style="width:140px"><span>Ver gráfico barras</span></a>
										  {/if}
										  </td>
										</tr>
									  </table>
                                      <table id="tblCandidato" class="contenido-resultadosTopTabla" width="70%" cellspacing="1" cellpadding="1" border="1" align="center" id="divUbicombo">
                                          <tbody>
                                              <tr>
                                                  <td width="50%" align="left" class="td-titulos-Tb" style="text-transform:none"><font >Escoja un candidato:</font></td>
                                                  <td width="50%" class="td-interio-Tb">
													  <div id="candidatos">
														  <select name="cdgoCand" id="cdgoCand" onChange="getResultadosCandidatoOtros(this.value);">
															  <option selected="selected" value="">TODOS</option>
															  {foreach key=key item=item from=$_candidatos}
																  <option value="{$item.CCODI_AGRUPOL}">{$item.NOMBRE}</option>
															  {/foreach}
														  </select>	
													  </div>
												  </td>
                                              </tr>
                                          </tbody>
                                      </table>

                                      <div id="DivCargando" style="display:none"><b>&nbsp;&nbsp;Loading...&nbsp;&nbsp;</b><img src="imagenes/ajax-loader.gif" align="absmiddle"></div>

                                      <div id="divDetalle">

                                      </div>
									  <div id="dvPie" style="clear:both">
											  <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
												  <tr>
													<td align="center" ><label class="actualizado"> ACTAS CONTABILIZADAS {$_porc_avance}%<br>
															ACTUALIZADO EL {$_fecha} A LAS {$_hora}</label></td>
												  </tr>
												  <tr>
												    <td><img src="graficoBarraCandidato-otros.jpg?tipoElec=04"></td>
												  </tr>
												  <tr>
												    <td><a onclick="RegresarCandidatos()" class="btn-subir" style="width:200px"><span>Regresar a candidatos</span></a></td>
												  </tr>
											   </table>
									  </div>
                                  </div>
                              </div>
                            </div>


                          </div>
                          <div style="clear:both"></div>
                      </div>
                  </div>
                  </div>
                  <div class="bg_footer">
                  {include file="include_html_pie.tpl"}
                  </div>
                  <script>
                        getPageWeb('', 'resultado', 'getAutoridades', 'candidatos', '&tipoProc=OTROS');
						getPageWeb ( '', 'resultado', 'getResultadoxAutoridadBarraWebMovil', 'divDetalle', '&tipoProc=OTROS');

						$("#dvPie").hide();						
						function RegresarCandidatos() {
						  $("#dvPie").hide();
						  $("#divDetalle").show();
						  $("#btnGraficoPie").show();
						  $("#tblCandidato").show();
						}

						function VerGraficoPie() {
						  $("#divDetalle").hide();
						  $("#btnGraficoPie").hide();
						  $("#tblCandidato").hide();
						  $("#dvPie").show();
						}

                  </script>
          </body>
      </html>
