<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 17:47:58
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/index-html.tpl" */ ?>
<?php /*%%SmartyHeaderCode:109341546155537ecb344608-10096267%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '48f3e123f68d37fbb6736fe6f8e23d8e32bf63b0' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/index-html.tpl',
      1 => 1431557584,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '109341546155537ecb344608-10096267',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55537ecb51a07',
  'variables' => 
  array (
    'fechaHoraActual' => 0,
    'fechaHoraInicial' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55537ecb51a07')) {function content_55537ecb51a07($_smarty_tpl) {?><?php if (!is_callable('smarty_modifier_replace')) include '/opt/lampp/htdocs/EXAMEN2015/librerias/smarty/libs/plugins/modifier.replace.php';
?><?php echo $_smarty_tpl->getSubTemplate ("include_objetos_inicio.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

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
									<h7>DNI: </h7><input id="txtDni" type=text value="" maxlength="8"><br>
									<h7>Contraseña: </h7><input id="txtContrasena" type="password" value=""><br>
									<h7>CUP: </h7><input id="txtCup" type="text" value=""><br>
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
							<h8>El examen empezará en:</h8><br />
							<h9><p id="time2" class="time"></p></h9>
							<br></br>						</div>
						<?php $_smarty_tpl->tpl_vars['fechaHoraActual'] = new Smarty_variable(smarty_modifier_replace($_smarty_tpl->tpl_vars['fechaHoraActual']->value," ","T"), null, 0);?>
						<?php $_smarty_tpl->tpl_vars['fechaHoraActual'] = new Smarty_variable(smarty_modifier_replace($_smarty_tpl->tpl_vars['fechaHoraActual']->value,"/","-"), null, 0);?>
						
						<script type="text/javascript">
								$("#time2").countdown({
									htmlTemplate: "%d <span class='cd-time'>Días</span> %h <span class='cd-time'>Horas</span> %i <span class='cd-time'>mins</span> %s <span class='cd-time'>sec</span>",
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

$("#txtDni").focus();

function Loguear() {

var datax =  "tipoProc=OTROS&_clase=UsuarioSistema&_accion=ValidarLogin"+
				"&cpt="+$("#code").val()+"&cup="+document.getElementById('txtCup').value+ 
				"&dni="+document.getElementById('txtDni').value+ 
				"&contrasena="+document.getElementById('txtContrasena').value;

$.ajax({
            type: "POST",
            url: "ajax.php",
            cache: false,
            data: 	datax,
            success: function(data, textStatus) {
			
                if ((data.split("_")[0] == "captchaincorrecto") && (data.split("_")[1] == "S"))
				{
					alert("El Captcha ingresado es incorrecto");reloadCaptcha();$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "usuariologueado") && (data.split("_")[1] == "N"))
				{
					alert("Datos de usuario no válido");reloadCaptcha();$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "examencerrado") && (data.split("_")[1] == "S"))
				{
					alert("El examen se encuentra cerrado");reloadCaptcha();$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "exameniniciado") && (data.split("_")[1] == "N"))
				{
					alert("El examen no ha iniciado");reloadCaptcha();$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "usuarioterminoexamen") && (data.split("_")[1] == "S"))
				{
					alert("El postulante dio por terminado el examen");reloadCaptcha();$("#code").val("");return;
				}
				else if ((data.split("_")[0] == "desconectausuario") && (data.split("_")[1] == "N"))
			    {
				    alert("El sistema a detectado otro usuario conectado. Se procedera a desconectar al usuario anterior. Ingrese nuevamente");reloadCaptcha();$("#code").val("");return;
			    }

				
				getPageWeb ( '', 'UsuarioSistema', 'Loguear', 'dvDetalle', '&tipoProc=OTROS&cup='+document.getElementById("txtCup").value+'&dni='+document.getElementById("txtDni").value+'&contrasena='+document.getElementById("txtContrasena").value);
            }
        });


}

</script>

</body>
</html><?php }} ?>