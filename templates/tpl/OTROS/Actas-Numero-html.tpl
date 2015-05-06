{include file="include_objetos_inicio.tpl"}
<body onLoad="activarEnlaceMenu(13);">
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
                	<div class="contLegendGenr"><span id="imprimelo2">VER ACTA DE LOS COLEGIOS PROFESIONALES</span></div>
                    <div class="contenidoFieldset">
                        
                        <div id="imprimelo3">
                            {include file="fecha-hora.tpl"}		  
                            <div style="clear:both"></div>
                            <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                <tbody><tr>
                                        <td align="center">
                                            <form id="myform" name="myform" action="javascript:actas_bscarPrNmroMesaAbog(document.getElementById('myform'));">
                                                <table width="70%" cellspacing="0" cellpadding="0" border="0" align="center" id="divUbicombo">
                                                    <tbody><tr>
                                                            <td align="center" class="td-titulos-Tb"colspan="2">
                                                                <label>INGRESE EL NÚMERO DE ACTA </label>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="right" valign="middle" style="display:none">
                                                            </td>

                                                            <td width="100%" align="left"  class="td-interio-Tb">
																<div class="separacion_10px" >
																	<span id="spanNroMesa"><input type="text" maxlength="6" onKeyPress="return validText(this, event, 4)"  name="nroMesa" id="nroMesa" ></span>
                                                                    <input type="submit" class="btn_buscar" value="Buscar">
																</div>
															</td>
                                                        </tr> 
                                                    </tbody>
                                                </table>
                                                <input type="hidden" value="rev" name="elec">
                                                <input type="hidden" value="dist" name="tipoElec">
                                                <input type="hidden" value="EM" name="tipoProc">
                                            </form>
                                        </td>
                                    </tr>
                                    <tr>
                                    </tr>
                                </tbody></table>
                            <div id="DivCargando" style="display:none"><b>&nbsp;&nbsp;Loading...&nbsp;&nbsp;</b><img src="imagenes/ajax-loader.gif" align="absmiddle"></div> 
                        </div>
                    </div>
                    </div>
                    <div id="imprimelo4">
                        <div id="divDetalle">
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