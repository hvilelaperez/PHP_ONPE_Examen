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
						{*if $examen_iniciado eq "S"*}
							<div id="dvLogueo">
								DNI: <input id="txtDni" type=text value="adm">
								Contraseña: <input id="txtContrasena" type="password" value="1">
								CUP: <input id="txtCup" type="text" value="">
								<input type="button" value="Ingresar" onclick="Loguear()">
								<br>
								<a id="mensaje"></a>
							</div>
							<br><br>
						{*/if*}
						<div class="TextoInfoExamen">
							<input type="button" value="Verificar Información previa al Examen" onclick="javascript:popUp2 ( 'infoexamen.html' )" >
						<div>
						<div id="container">
							<h1>Falta para iniciar el Examen</h1><br />
							<p id="time2" class="time"></p>
						</div>
						{assign var=fechaHoraActual value=$fechaHoraActual|replace:" ":"T"}
						{assign var=fechaHoraActual value=$fechaHoraActual|replace:"/":"-"}
						
						<script type="text/javascript">
								$("#time2").countdown({
									htmlTemplate: "%d <span class='cd-time'>Días</span> %h <span class='cd-time'>Horas</span> %i <span class='cd-time'>mins</span> %s <span class='cd-time'>sec</span>",
									date: "{$fechaHoraInicial}",
									yearsAndMonths: true,
									
									servertime: function() { 
										var time = null; 
										time = new Date('{$fechaHoraActual}') 
										time = time.getTime();
										return time; 
									},
									hoursOnly: false,
									onComplete: function( event ) {
										$("#container").hide();
									},
									leadingZero: true
								});

						</script>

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
var datax =  "tipoProc=OTROS&_clase=UsuarioSistema&_accion=ValidarLogin&cup="+document.getElementById('txtCup').value+ 
				"&dni="+document.getElementById('txtDni').value+ 
				"&contrasena="+document.getElementById('txtContrasena').value;

$.ajax({
            type: "POST",
            url: "ajax.php",
            cache: false,
            data: 	datax,
            success: function(data, textStatus) {
			
                if ((data.split("_")[0] == "usuariologueado") && (data.split("_")[1] == "N"))
				{
					alert("Datos de usuario no válido");return;
				}
				else if ((data.split("_")[0] == "examencerrado") && (data.split("_")[1] == "S"))
				{
					alert("El examen se encuentra cerrado");return;
				}
				else if ((data.split("_")[0] == "exameniniciado") && (data.split("_")[1] == "N"))
				{
					alert("El examen no ha iniciado");return;
				}
				else if ((data.split("_")[0] == "usuarioterminoexamen_") && (data.split("_")[1] == "S"))
				{
					alert("El postulante dio por terminado el examen");return;
				}
				
				getPageWeb ( '', 'UsuarioSistema', 'Loguear', 'dvDetalle', '&tipoProc=OTROS&cup='+document.getElementById("txtCup").value+'&dni='+document.getElementById("txtDni").value+'&contrasena='+document.getElementById("txtContrasena").value);
            }
        });


}

</script>

</body>
</html>