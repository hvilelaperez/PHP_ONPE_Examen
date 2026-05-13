<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 12:31:48
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_preguntas.tpl" */ ?>
<?php /*%%SmartyHeaderCode:142159260355538a8461ff81-83735885%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '33357ced3dbc97526d70dac0ec6b26be95e89c8a' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_preguntas.tpl',
      1 => 1431534537,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '142159260355538a8461ff81-83735885',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    '_preguntas' => 0,
    'nro' => 0,
    'item' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55538a8479190',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55538a8479190')) {function content_55538a8479190($_smarty_tpl) {?><div class="wrap_contenido">
	Pregunta: <input id="txtNuevaPregunta" type="text" maxlength="800"><button class="button1" onclick="RegistrarPregunta()">Registrar</button>
	<br>
	<div id="dvPreguntasDetalle">
		<table id="tblPreguntas" border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
		<tr bgcolor="#5677A0">  
			<td width="5%"  class="td-subinterio-chico "><label >Nro</label></td>
			<td width="65%"  class="td-subinterio-chico "><label >PREGUNTA</label></td>
			<td width="10%" class="td-subinterio-chico "><label ># RESPUESTAS</label></td>
			<td width="10%" class="td-subinterio-chico "><label >&nbsp;</label></td>
			<td width="10%" class="td-subinterio-chico "><label >&nbsp;</label></td>
		</tr>   
		<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable(1, null, 0);?>
		<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['_preguntas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
$_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value){
$_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['item']->key;
?>
			<tr>
				<td class="td-interio-Tb"><?php echo $_smarty_tpl->tpl_vars['nro']->value;?>
</td>
				<td class="td-interio-Tb"><input id="txtPregunta" type="text" class="txtPregunta" style="width:400px;" maxlength="800" value="<?php echo $_smarty_tpl->tpl_vars['item']->value['NOMBREPREGUNTA'];?>
"></td>
				<td class="td-interio-Tb"><?php echo $_smarty_tpl->tpl_vars['item']->value['CANTIDADOPCIONES'];?>
</td>
				<td class="td-interio-Tb"><button id="btnactualizar_<?php echo $_smarty_tpl->tpl_vars['item']->value['IDPREREG'];?>
" type="button" class="btnactualizar button1">Actualizar</button></td>
				<td class="td-interio-Tb"><button id="btneliminar_<?php echo $_smarty_tpl->tpl_vars['item']->value['IDPREREG'];?>
" type="button" class="btneliminar button1">Eliminar</button></td>
			</tr>
			<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable($_smarty_tpl->tpl_vars['nro']->value+1, null, 0);?>
		<?php } ?>
		</table>

		<script>
			$("#txtNuevaPregunta").focus();
		
			$( ".btnactualizar" ).click(function(e) {
				e.preventDefault();
				var idpregunta = $(this).attr('id').split("_")[1];
				var pregunta = $(this).parent().parent().find(".txtPregunta").val();
				pregunta = pregunta.replace(" ","$");
				
				if (confirm("Confirmar en actualizar la pregunta.")) {
					getPageWeb ( '', 'Preguntas', 'actualizarPregunta', '', '&tipoProc=OTROS&idpregunta='+idpregunta+'&pregunta='+pregunta);
				}
			});
			
			$( ".btneliminar" ).click(function(e) {
				e.preventDefault();
				var idpregunta = $(this).attr('id').split("_")[1];
				if (confirm("Confirmar en eliminar la pregunta.")) {
					getPageWeb ( '', 'Preguntas', 'eliminarPregunta', '', '&tipoProc=OTROS&idpregunta='+idpregunta);
					getPageWeb ( '', 'Preguntas', 'getPreguntas', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
				}
			});
			
			function RegistrarPregunta() {
				if (confirm("Confirmar en registrar la pregunta.")) {
					var pregunta = $("#txtNuevaPregunta").val();
					pregunta = pregunta.replace(" ","$");
					getPageWeb ( '', 'Preguntas', 'registrarPregunta', '', '&tipoProc=OTROS&pregunta='+pregunta);
					getPageWeb ( '', 'Preguntas', 'getPreguntas', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
					$("#txtNuevaPregunta").val("");
					$("#txtNuevaPregunta").focus;
				}
			}
		</script>
	</div>
</div>	
</body>
</html>
<?php }} ?>