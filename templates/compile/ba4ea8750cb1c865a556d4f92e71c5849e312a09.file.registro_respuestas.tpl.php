<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 12:31:49
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_respuestas.tpl" */ ?>
<?php /*%%SmartyHeaderCode:70751900255538a85b88ec6-36196084%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'ba4ea8750cb1c865a556d4f92e71c5849e312a09' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_respuestas.tpl',
      1 => 1431534581,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '70751900255538a85b88ec6-36196084',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    '_preguntas' => 0,
    'item' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55538a85c7bc1',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55538a85c7bc1')) {function content_55538a85c7bc1($_smarty_tpl) {?><div class="wrap_contenido">
	<div id="dvRespuestas">
		Pregunta: <select name="cdgoPregunta" id="cdgoPregunta" onchange="buscarRespuestasxPregunta(this.value);">
			<option selected="selected" value="">SELECCIONE</option>
			<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['_preguntas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
$_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value){
$_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['item']->key;
?>
			<option value="<?php echo $_smarty_tpl->tpl_vars['item']->value['IDPREREG'];?>
"><?php echo $_smarty_tpl->tpl_vars['item']->value['NOMBREPREGUNTA'];?>
</option>
			<?php } ?>
		</select>

	</div>
	Respuesta: <input id="txtNuevaRespuesta" maxlength="100" type="text" style="width:340px;"><br>
	Orden: <input id="txtNuevaOrden" type="text"><br>
	¿Es respuesta correcta?: <input id="chkNuevaRespuestaCorrecta" type="checkbox"><br>
	<button class="button1" onclick="RegistrarRespuesta()">Registrar</button>

	<div id="dvRespuestasDetalle">

	</div>

	<script>

		getPageWeb ( '', 'Preguntas', 'getListaPreguntas', 'dvRespuestas', '&tipoProc=OTROS');
		//getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta=');
	
		function buscarRespuestasxPregunta(idpregunta) {
			if (idpregunta!="")
			{
				$("#txtNuevaRespuesta").focus();
				getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+idpregunta);
			}
			else
				getPageWeb ( '', 'UsuarioSistema', 'limpiarDiv', 'dvRespuestasDetalle', '&tipoProc=OTROS' );
				
			$("#txtNuevaRespuesta").val("");
			$("#txtNuevaOrden").val("");
			$("#chkNuevaRespuestaCorrecta").attr("checked",false);
			$("#txtNuevaRespuesta").focus;
		}
	
	</script>
</body>
</html>
<?php }} ?>