<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 11:42:08
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/include_html_menu.tpl" */ ?>
<?php /*%%SmartyHeaderCode:213427609855537ee012eba9-53136335%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    'fa920025d328378fa94c1adcd69c7394b8be90a7' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/include_html_menu.tpl',
      1 => 1431360928,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '213427609855537ee012eba9-53136335',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55537ee01787b',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55537ee01787b')) {function content_55537ee01787b($_smarty_tpl) {?><div class="menuIzq">
    <div class="contBtnMenu">
        <ul>
				<li id="liER" class="lineas">
					<a class="linea_inicio" onclick="AbrirContraerMenu('OTROS')" style="text-align:left; background:#dcdfe6; float:left; padding-left:18px; width:214px; line-height:16px;padding-bottom:5px; padding-top:7px; border-bottom: 1px solid #f8f9fa;">Reporte<span class="ico_desplegar"> <img id="imgER" class="" src="imgs/arriba.gif" width="11" height="6" alt="&lt;" /></span></a>
					<ul id="ulOTROS">
						<li class="lineas"><a class="linkBlanco" id="regeotro" href="#">Reporte de notas</a></li>
						<li class="lineas"><a class="linkBlanco" id="resabogen" href="#">Registro de Preguntas</a></li>
						<li class="lineas"><a class="linkBlanco" id="actubiem" href="#">Registro de Respuestas</a></li>
					</ul>
				</li>
			</li>
        </ul>  
    </div>
</div>
<script>

    function AbrirContraerMenu(pLIId)
    {

            if ($("#ul" + pLIId).is(':visible'))
			{
                $("#ul" + pLIId).hide();
				$("#img" + pLIId).attr('src','imgs/abajo.gif');
			}
            else
			{
                $("#ul" + pLIId).show();
				$("#img" + pLIId).attr('src','imgs/arriba.gif');
			}
        }
</script><?php }} ?>