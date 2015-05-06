{include file="include_objetos_inicio.tpl"}

<body onLoad="activarEnlaceMenu(10);">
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
                                	<div class="contLegendGenr"><span id="imprimelo2">RESULTADOS DE LOS COLEGIOS PROFESIONALES</span></div>
                                  <div class="contenidoFieldset">
                                      
                                  <div id="imprimelo3">
                                      <table class="contenido-resultadosTopTabla" width="70%" cellspacing="1" cellpadding="1" border="1" align="center" id="divUbicombo">
                                          <tbody>
                                              <tr>
                                                  <td width="100%" align="left" class="td-titulos-Tb"><font >Colegio Profesional:</font></td>
                                              </tr>
                                              <tr>
                                                  <td align="left" class="td-interio-Tb">
                                                      <div id="colegios">
														  <select name="cdgoCol" id="cdgoCol" onChange="getProvinciasReg('{$tipoElec}', 'OTROS', this.value);">
															  <option selected="selected" value="">TODOS</option>
															  {foreach key=key item=item from=$_colegios}
																  <option value="{$item.CDGO_COL}">{$item.DESC_COL}</option>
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
                        getPageWeb('', 'resultado', 'getColegios', 'colegios', '&tip_elec={$tipoElec}&tipoProc=OTROS&pantalla={$pantalla_}');
						getPageWeb('', 'resultado', 'displayTotalVotos', 'divDetalle', '&tipoProc=OTROS');
                  </script>
          </body>
      </html>
