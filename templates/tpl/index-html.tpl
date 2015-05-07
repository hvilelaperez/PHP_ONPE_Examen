{include file="include_objetos_inicio.tpl"}
<body onLoad="activarEnlaceMenu(26);">
	<div class="bg_cabecera">
            {include file="include_html_cabecera.tpl"}
    </div>
        <div class="contenido">
        <div class="contCentroInteriores" >
            <div class="contPrincipal"> 
                {include file="include_html_fecha.tpl"} 
                <div style="clear:both"></div>
                <div class="contTitElecc">
					<div id="dvDetalle">
						DNI: <input id="txtDni" type=text value="">
						Contraseña: <input id="txtContrasena" type="password" value="">
						CUP: <input id="txtCup" type="text" value="">
						<input type="button" value="Ingresar" onclick="Loguear()">
						<br><br>
						<div class="TextoInfoExamen">
							<input type="button" value="Verificar Información previa al Examen" onclick="javascript:popUp2 ( 'infoexamen.html' )" >
						<div>
					</div>
				</div>
                    <div class="datosOnpe">Copyright © Oficina Nacional de Procesos Electorales - ONPE<br />
                        Jr. Washington 1894, Cercado de Lima  <br />  Central telefónica: 417 - 0630  |  Correo electrónico: informes@onpe.gob.pe<br />
                        Horario de atención: Lunes a Viernes de 08:30 - 16:30 h </div>
                </div>
            </div>
            <div style="clear:both"></div>
        </div>
    </div>
    <div class="bg_footer">
    {include file="include_html_pie.tpl"} 
    </div>
<script>
function Loguear() {
	getPageWeb ( '', 'UsuarioSistema', 'Loguear', 'dvDetalle', '&tipoProc=OTROS&cup='+document.getElementById("txtCup").value+'&dni='+document.getElementById("txtDni").value+'&contrasena='+document.getElementById("txtContrasena").value);
}
</script>

</body>
</html>