<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 14:38:28
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_notas_examen_detalle.tpl" */ ?>
<?php /*%%SmartyHeaderCode:89198126255538a8c33d7c7-99008379%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '8507e09c32990a53190000c022a20e1838086e5e' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_notas_examen_detalle.tpl',
      1 => 1431539766,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '89198126255538a8c33d7c7-99008379',
  'function' => 
  array (
  ),
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55538a8c44e47',
  'variables' => 
  array (
    '_reporte_notas_examen' => 0,
    'item' => 0,
  ),
  'has_nocache_code' => false,
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55538a8c44e47')) {function content_55538a8c44e47($_smarty_tpl) {?>	<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="90%">
	<tr bgcolor="#5677A0">  
		<td class="td-subinterio-chico "><label >DNI</label></td>
		<td class="td-subinterio-chico "><label >CUP</label></td>
		<td class="td-subinterio-chico "><label >POSTULANTE</label></td>
		<td class="td-subinterio-chico "><label >NOTA</label></td>
		<td class="td-subinterio-chico "><label >ESTADO</label></td>
		<td class="td-subinterio-chico ">&nbsp;</td>	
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
		<td class="td-interio-Tb"><label ><button id="<?php echo $_smarty_tpl->tpl_vars['item']->value['IDPOSREG'];?>
" class="lnkDetalle button1" href="#">Detalle</button></label></td>
	</tr>
	<?php } ?>
	</table>
	
	<script>

	$( ".lnkDetalle" ).click(function(e) {
		e.preventDefault();
		getPageWeb ( '', 'ExamenPostulante', 'getReporteComision', 'dvDetallePrincipal', '&tipoProc=OTROS&idposreg='+$(this).attr('id'));
	});
	</script><?php }} ?>