{include file="include_objetos_inicio.tpl"}
<body onLoad="activarEnlaceMenu(12);">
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
                	<div class="contLegendGenr">VER ACTA DE LOS COLEGIOS DE PROFESIONALES</div>
                    <div class="contenidoFieldset" id="imprimelo2">
                        

                        {include file="fecha-hora.tpl"}		  
                        <div style="clear:both"></div>
                        <table width="70%" cellspacing="0" cellpadding="0" border="0" align="center" id="divUbicombo">
                            <tbody>
                                <tr>
                                    <td width="30%" align="left" class="td-titulos-Tb"><font >Departamento:</font></td>
                                    <td width="35%" class="td-titulos-Tb"><font >Provincia:</font></td>
                                    <td width="35%" class="td-titulos-Tb"><font >Distrito:</font></td>

                                </tr>
                                <tr>
                                    <td align="left"  class="td-interio-Tb"><div id="departamentos"> 

                                        </div></td>
                                    <td align="left" class="td-interio-Tb" ><div id="provincias">
                                    		<select id="cdgoProv" name="cdgoProv" 
                                                    onchange="getResultadosDistMuni('140100', '{$tipoElec}', 'EM', this.value, '{$pantalla_}');">
                                                <option selected="selected" value="">SELECCIONE</option>
                                            </select>                                        </div></td>
                                    <td align="left" class="td-interio-Tb"><div id="distritos">
                                            <select id="cdgoDist" name="cdgoDist" onChange="getPageWeb('', 'actas', 'getLocalesVotacion', 'divLocal', '&tipoElec=03&ubigeo=' + this.value);">
                                                <option selected="selected" value="">--SELECCIONE--</option>
                                            </select>
                                        </div></td>

                                </tr>
                                <tr height="15px">
                                    <td colspan="3">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" align="left" class="td-titulos-Tb" >
                                        <div style="float:left"><strong>Locales &nbsp; &nbsp; &nbsp; </strong></div>
                                        <div id="divLocal">
                                            <select disabled="disabled"  id="actas_ubigeo" name="actas_ubigeo">
                                                <option selected="selected" value="-1?-1">--SELECCIONE--</option>
                                            </select>
                                        </div>                </td>
                                </tr>
                            </tbody>
                        </table>

                        <div id="DivCargando" style="display:none"><b>&nbsp;&nbsp;Loading...&nbsp;&nbsp;</b><img src="imagenes/ajax-loader.gif" align="absmiddle"></div>
                    </div>
                   </div>
                    <div id="imprimelo3">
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
    <script type="text/javascript">
    $(document).ready(function() {
		//getResultadosDistMuni('140100', '{$tipoElec}', 'EM', '', '{$pantalla_}');
		//getPageWeb('','ubigeo','getDistritos','distritos','&tipoProc=EM&tipoC=acta&prov_id=140100&tip_elec=03');
		getPageWeb('', 'ubigeo', 'getDepartamentos', 'departamentos', '&tipoC=acta&tipoProc=OTROS');

    })
    </script>

</body>
</html>