{include file="include_objetos_inicio.tpl"}
<body onLoad="activarEnlaceMenu(14);">
	<div class="bg_cabecera">
    	{include file="include_html_cabecera.tpl"}
    </div>
    <div class="contenido"> 
        <div class="contCentroInteriores"> {include file="include_html_menu.tpl"}
            <div class="contPrincipal"> 
                {include file="include_html_fecha.tpl"}
                <div style="clear:both"></div>
                <div class="contInteriorResultado"><div id="imprimelo">{include file="OTROS/include_nombre_eleccion.tpl"}</div>
                <div class="wrap_contenido">
                	<div class="contLegendGenr"><span id="imprimelo2">PARTICIPACI&Oacute;N CIUDADANA DE LOS COLEGIOS  PROFESIONALES</span></div>
                    <div class="contenidoFieldset">
                        
                        <div id="imprimelo3">
                            <div style="clear:both"></div>
                            <table align="center" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td colspan="2" align="center"><div id="partCiud_contenido">
										{if $pantalla eq "Pie"}
                                            {include file='OTROS/participacion-ciudadania-detalle-html.tpl'	}
										{else if $pantalla eq "Lista"}
                                            {include file='OTROS/participacion-ciudadania-detalle-lista-html.tpl'	}
										{/if}
                    </div></td>
                </tr>
              </table>
              <div id="divDetalle"> </div>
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