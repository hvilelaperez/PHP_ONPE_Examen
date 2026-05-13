<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 11:42:13
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_comision.tpl" */ ?>
<?php /*%%SmartyHeaderCode:205754670055537ee5044439-25648349%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fdc87f687fffd876a8137e5b35fe229463b4e695' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_comision.tpl',
      1 => 1431528773,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '205754670055537ee5044439-25648349',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    '_reporte_comision' => 0,
    'nro' => 0,
    'item' => 0,
    'SUMA_PUNTOS' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55537ee51d5f2',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55537ee51d5f2')) {function content_55537ee51d5f2($_smarty_tpl) {?><table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
<tr><td colspan="7">POSTULANTE: <?php echo $_smarty_tpl->tpl_vars['_reporte_comision']->value[0]['NOMBRE'];?>
 <?php echo $_smarty_tpl->tpl_vars['_reporte_comision']->value[0]['APELLIDO'];?>
<br>
DNI: <?php echo $_smarty_tpl->tpl_vars['_reporte_comision']->value[0]['DNI'];?>
<br>
CUP: <?php echo $_smarty_tpl->tpl_vars['_reporte_comision']->value[0]['CUP'];?>
</td></tr>
<tr><td colspan="7">&nbsp;</td></tr>
<tr bgcolor="#5677A0">  
	<td  class="td-subinterio-chico "><label >#</label></td>
	<td  class="td-subinterio-chico "><label >PREGUNTA</label></td>
	<td  class="td-subinterio-chico "><label >OPCIÓN MARCADA</label></td>
	<td  class="td-subinterio-chico "><label >RESPUESTA MARCADA</label></td>
	<td  class="td-subinterio-chico "><label >PUNTOS</label></td>
	<td  class="td-subinterio-chico "><label >OPCIÓN CORRECTA</label></td>
	<td  class="td-subinterio-chico "><label >RESPUESTA CORRECTA</label></td>
</tr>
<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable(1, null, 0);?>
<?php $_smarty_tpl->tpl_vars['SUMA_PUNTOS'] = new Smarty_variable(0, null, 0);?>
<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['_reporte_comision']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
$_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value){
$_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['item']->key;
?>
<tr>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['nro']->value;?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['TEXTOPREGUNTA'];?>
</label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['OPCIONPOSTUMARCADA'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['TEXTORESPUESTAPOSTU'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['TOTALPUNTOS'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['OPCIONREALCORRECTA'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['TEXTORESPUESTACORRECTA'];?>
 </label></td>
</tr>
	<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable($_smarty_tpl->tpl_vars['nro']->value+1, null, 0);?>
	<?php $_smarty_tpl->tpl_vars['SUMA_PUNTOS'] = new Smarty_variable($_smarty_tpl->tpl_vars['SUMA_PUNTOS']->value+$_smarty_tpl->tpl_vars['item']->value['TOTALPUNTOS'], null, 0);?>
<?php } ?>
<tr>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label > TOTAL: </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['SUMA_PUNTOS']->value;?>
 </label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
	<td class="td-interio-Tb"><label >&nbsp;</label></td>
</tr>
</table>

</body>
</html>
<?php }} ?>