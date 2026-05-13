<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 11:42:11
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_notas_examen.tpl" */ ?>
<?php /*%%SmartyHeaderCode:116622836755537ee348e469-41672111%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '9ee2541e3b728ccf57446ea4e582e869dc4b9c0d' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/reporte_notas_examen.tpl',
      1 => 1431461131,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '116622836755537ee348e469-41672111',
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
  'unifunc' => 'content_55537ee35d765',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55537ee35d765')) {function content_55537ee35d765($_smarty_tpl) {?><div class="wrap_contenido">
	<button id="lnkExportarExcel" class="button1" href="#">Exportar a Excel</button><br><br>
	Estado: <select name="cdgoEstado" id="cdgoEstado" onchange="buscarNotasExamen(this.value);">
		<option selected="selected" value="">SELECCIONE</option>
		<option value="APROBADO">APROBADO</option>
		<option value="DESAPROBADO">DESAPROBADO</option>
	</select>
	<br>
	<div id="dvNotasDetalle">
		<table border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="50%">
		<tr bgcolor="#5677A0">  
			<td width="5%" class="td-subinterio-chico "><label >DNI</label></td>
			<td width="5%" class="td-subinterio-chico "><label >CUP</label></td>
			<td width="40%" class="td-subinterio-chico "><label >POSTULANTE</label></td>
			<td width="15%" class="td-subinterio-chico "><label >NOTA</label></td>
			<td width="10%" class="td-subinterio-chico "><label >ESTADO</label></td>
			<td width="25%" class="td-subinterio-chico ">&nbsp;</td>	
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
		</script>
	</div>
</div>
<script>

	
	$( "#lnkExportarExcel" ).click(function(e) {
		e.preventDefault();
		location.href="excel_reporte_notas.php?estado="+$("#cdgoEstado").val();
	});
	
	function buscarNotasExamen(estado)
	{
		getPageWeb ( '', 'ExamenPostulante', 'getReporteNotasExamen', 'dvNotasDetalle', '&tipoProc=OTROS&pantalla=detalle&estado='+estado);
	}
</script>
</body>
</html>
<?php }} ?>