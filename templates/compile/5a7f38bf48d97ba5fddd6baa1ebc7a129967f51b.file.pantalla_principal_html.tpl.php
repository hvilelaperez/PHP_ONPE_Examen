<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 11:42:08
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/pantalla_principal_html.tpl" */ ?>
<?php /*%%SmartyHeaderCode:131203114755537ee0085e63-69005978%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '5a7f38bf48d97ba5fddd6baa1ebc7a129967f51b' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/pantalla_principal_html.tpl',
      1 => 1431017902,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '131203114755537ee0085e63-69005978',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55537ee012296',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55537ee012296')) {function content_55537ee012296($_smarty_tpl) {?><?php echo $_smarty_tpl->getSubTemplate ("include_html_menu.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, null, null, array(), 0);?>

<div id="imprimelo">
	<div id="dvDetallePrincipal">

	</div>
</div>


<script>
	$( ".linkBlanco" ).click(function(e) {
		e.preventDefault();
		MostrarPantalla($(this).attr('id'));
	});



</script>

</body>
</html><?php }} ?>