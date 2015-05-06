{include file="include_objetos_inicio.tpl"}
<body onLoad="activarEnlaceMenu(8);">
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
                    	<div class="contLegendGenr"><span id="imprimelo2">
							RESUMEN GENERAL DE LOS COLEGIOS PROFESIONALES 
						</span></div>
                    <div class="contenidoFieldset">
                        
                        <div id="imprimelo3">
                            {include file="fecha-hora.tpl"}
                            <div style="clear:both"></div>
                            <table align="center" cellpadding="0" cellspacing="0" width="100%">
								<tr>
                                    <td colspan="2" align="center">
									  <div id="resumenRev">
									      {include file="OTROS/Resumen-General-detalle-html.tpl"}
									  </div>
									</td>
                                </tr>
                            </table>
                            <div id="divDetalle"> </div>
                            <div> <a href="#top" class="btn-subir"><span class="ico-subir">SUBIR</span></a>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div style="clear:both"></div>
        </div>
    </div>
    <div class="bg_footer">
    {include file="include_html_pie.tpl"}
    </div>
	</body>
</html>