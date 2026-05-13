<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 16:43:33
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/excel_reporte_notas.tpl" */ ?>
<?php /*%%SmartyHeaderCode:11297136145553c585b5c691-66619873%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '05e49e027139c9cd65734baba79ded46d8947901' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/excel_reporte_notas.tpl',
      1 => 1431030677,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '11297136145553c585b5c691-66619873',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    '_reporte_notas_examen' => 0,
    'item' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_5553c585c5598',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_5553c585c5598')) {function content_5553c585c5598($_smarty_tpl) {?><html>
<body>
<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
<tr >  
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >DNI</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >CUP</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >POSTULANTE</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >NOTA</label></td>
	<td bgcolor="#5677A0" class="td-subinterio-chico "><label >ESTADO</label></td>
</tr>
<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['_reporte_notas_examen']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
$_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value){
$_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['item']->key;
?>
<tr>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['DNI'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['CUP'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['NOMBRE'];?>
 <?php ob_start();?><?php echo $_smarty_tpl->tpl_vars['item']->value['APELLIDO'];?>
<?php $_tmp1=ob_get_clean();?><?php echo $_tmp1;?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['TOTALPUNTOS'];?>
 </label></td>
	<td class="td-interio-Tb"><label > <?php echo $_smarty_tpl->tpl_vars['item']->value['ESTADO'];?>
 </label></td>
</tr>
<?php } ?>
</table>
</body>
</html><?php }} ?>