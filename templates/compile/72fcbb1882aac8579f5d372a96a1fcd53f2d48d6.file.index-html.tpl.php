<?php /* Smarty version Smarty 3.1.0, created on 2015-05-27 12:24:33
         compiled from "D:/xampp/htdocs/EXAMEN2015/templates/tpl\index-html.tpl" */ ?>
<?php /*%%SmartyHeaderCode:23035565fdd1eada25-99456938%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '72fcbb1882aac8579f5d372a96a1fcd53f2d48d6' => 
    array (
      0 => 'D:/xampp/htdocs/EXAMEN2015/templates/tpl\\index-html.tpl',
      1 => 1432747147,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '23035565fdd1eada25-99456938',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'fechaHoraInicial' => 0,
    'fechaHoraActual' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_5565fdd200a2a',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5565fdd200a2a')) {function content_5565fdd200a2a($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("include_objetos_inicio.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<body onLoad="activarEnlaceMenu(26);">
	<div class="bg_cabecera">
            <?php echo $_smarty_tpl->getSubTemplate ("include_html_cabecera.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

    </div>
        <div class="contenido">
        <div class="contCentroInteriores" >
            <div class="contPrincipal"> 
                <div style="clear:both"></div>
                <div class="contTitElecc">
					<div id="dvDetalle">
						    <div class="dvLogueocss">
								<div id="dvLogueo">
									<table id="tblLogueo" border="0" cellspacing="0" cellpadding="0">
									<tr>
										<td><h7>DNI:</h7></td><td><input id="txtDni" type=text value="" maxlength="8" class="camponumerico" style="width:70px"></td>
									</tr>
									<tr><td colspan="2">&nbsp;</td></tr>
									<tr>
										<td><h7>Password: </h7></td><td><input id="txtContrasena" type="password" value="" style="width:70px" maxlength="10"></td>
									</tr>
									<tr><td colspan="2">&nbsp;</td></tr>
									<tr>
										<td><h7>CUP:</h7></td><td><input id="txtCup" type="text" value="" maxlength="6" class="camponumerico" style="width:70px"></td>
									</tr>
									<tr><td colspan="2">&nbsp;</td></tr>
									<tr>
										<td><h7>Grupo de Votación: </h7></td><td><input id="txtGrupoVotacion" type="text" value="" maxlength="6" class="camponumerico" style="width:70px"></td>
									</tr>
									<tr><td colspan="2">&nbsp;</td></tr>
									</table>
									<br>
									<img id="siimage" src="librerias/securimage/securimage_show.php?sid=0.967686291619039" alt="CAPTCHA Image" align="left" /> 
									<a tabindex="-1" style="border-style: none;" href="#" title="Refrescar Imagen" onClick="document.getElementById('siimage').src = 'librerias/securimage/securimage_show.php?sid=' + Math.random(); this.blur(); return false">
									<img id="refresh" src="imagenes/refresh.png" alt="Reload Image" onClick="this.blur()" align="bottom" border="0" />
									</a>           
									<p>Refrescar</p>
									<input maxlength="8" size="9" type="text" class="input-creadenciales" id="code" name="cpt" pattern="[A-Za-z0-9ñÑ]+"	/>
									<br>
									<button onclick="Loguear()" class="button">Ingresar</button>
									<br>
									<a id="mensaje"></a>
								</div>
							</div>
							<br><br>
							
							<div class="TextoInfoExamen">
								<button onclick="javascript:popUp2 ( 'infoexamen.html' )" class="button" >Instrucciones del Examen</button>
							<div>
						<br>
						<div id="container">
							<h8 id="h8exa">El examen empezará en:</h8><br />
							<h9 id="h9exa"><p id="time1" class="time"></p></h9>
							<br></br>						
						</div>
						<script type="text/javascript">
								$("#time1").countdown({
									htmlTemplate: "%d <span class='cd-time'>Días</span> %h <span class='cd-time'>Horas</span> %i <span class='cd-time'>min(s)</span> %s <span class='cd-time'>seg</span>",
									date: "<?php echo $_smarty_tpl->tpl_vars['fechaHoraInicial']->value;?>
",
									yearsAndMonths: true,
									
									servertime: function() { 
										var time = null; 
										time = new Date('<?php echo $_smarty_tpl->tpl_vars['fechaHoraActual']->value;?>
') 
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
    <?php echo $_smarty_tpl->getSubTemplate ("include_html_pie.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>
 
    </div>
<script>

document.getElementById("txtDni").focus();

function Loguear() {

var datax =  "tipoProc=OTROS&_clase=UsuarioSistema&_accion=ValidarLogin"+
				"&cpt="+$("#code").val()+"&cup="+document.getElementById('txtCup').value+ 
				"&dni="+document.getElementById('txtDni').value+ 
				"&grupovotacion="+document.getElementById('txtGrupoVotacion').value+ 
				"&contrasena="+document.getElementById('txtContrasena').value;

$.ajax({
            type: "POST",
            url: "ajax.php",
            cache: false,
            data: 	datax,
			error: function() { alert( "Servicio de red no disponible." );  },
            success: function(data, textStatus) {
			
                if ((data.split("_")[0] == "captchaincorrecto") && (data.split("_")[1] == "S"))
				{
					alert("El Captcha ingresado es incorrecto");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "usuariologueado") && (data.split("_")[1] == "N"))
				{
					alert("Datos de usuario no válido. Revisar todos sus datos ingresados.");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "examencerrado") && (data.split("_")[1] == "S"))
				{
					alert("El examen se encuentra cerrado");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "exameniniciado") && (data.split("_")[1] == "N"))
				{
					alert("El examen no ha iniciado");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "usuarioterminoexamen") && (data.split("_")[1] == "S"))
				{
					alert("El postulante dio por terminado el examen");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "desconectausuario") && (data.split("_")[1] == "N"))
			    {
				    alert("El sistema a detectado otro usuario conectado. Se procedera a desconectar al usuario anterior. Ingrese nuevamente");reloadCaptcha();$("#txtContrasena").val("");$("#code").val("");return;
			    }

				
				getPageWeb ( '', 'UsuarioSistema', 'Loguear', 'dvDetalle', '&tipoProc=OTROS&cup='+document.getElementById("txtCup").value+'&dni='+document.getElementById("txtDni").value+'&grupovotacion='+document.getElementById("txtGrupoVotacion").value+'&contrasena='+document.getElementById("txtContrasena").value);
            }
        });


}

$(".camponumerico").keydown(function (e) {
	// Allow: backspace, delete, tab, escape, enter, delete
	if ($.inArray(e.keyCode, [8, 9, 27, 13, 110, 46]) !== -1 ||
		 // Allow: Ctrl+A, Command+A
		(e.keyCode == 65 && ( e.ctrlKey === true || e.metaKey === true ) ) || 
		// Allow: Ctrl+C
		(e.keyCode == 67 && e.ctrlKey === true) || 
		// Allow: Ctrl+V
		(e.keyCode == 86 && e.ctrlKey === true) || 			
		 // Allow: home, end, left, right, down, up
		(e.keyCode >= 35 && e.keyCode <= 40)) {
			 // let it happen, don't do anything
			 return;
	}
	// Ensure that it is a number and stop the keypress
	if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
		e.preventDefault();
	}
});
	
</script>

</body>
</html><?php }} ?>