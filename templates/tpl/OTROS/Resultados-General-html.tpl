{include file="include_objetos_inicio.tpl"}

<body onLoad="activarEnlaceMenu(9);">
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
                                	<div class="contLegendGenr"><span id="imprimelo2">RESULTADOS GENERALES DE LOS COLEGIOS PROFESIONALES</span></div>
                                  <div class="contenidoFieldset">
                                      <div id="imprimelo3">
										  <div id="DivCargando" style="display:none"><b>&nbsp;&nbsp;Loading...&nbsp;&nbsp;</b><img src="imagenes/ajax-loader.gif" align="absmiddle"></div>

										  <div id="divDetalle">

										  </div>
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
						getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=nacion' + '&tip_elec=04&tipoProc=OTROS&pantalla=resultados_general');
                  </script>
          </body>
      </html>
