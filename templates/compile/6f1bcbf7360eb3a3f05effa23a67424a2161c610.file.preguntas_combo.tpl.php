<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 12:31:49
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/preguntas_combo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:39970948055538a85ef8f63-52362131%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '6f1bcbf7360eb3a3f05effa23a67424a2161c610' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/preguntas_combo.tpl',
      1 => 1431464574,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '39970948055538a85ef8f63-52362131',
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
  'unifunc' => 'content_55538a860603a',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55538a860603a')) {function content_55538a860603a($_smarty_tpl) {?>Pregunta: 
<select name="cdgoPregunta" id="cdgoPregunta" style="font-size:12px" onchange="buscarRespuestasxPregunta(this.value);">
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
</select><?php }} ?>