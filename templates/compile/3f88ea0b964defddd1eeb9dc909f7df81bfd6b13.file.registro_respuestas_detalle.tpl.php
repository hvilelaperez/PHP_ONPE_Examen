<?php /* Smarty version Smarty 3.1.0, created on 2015-05-13 12:31:51
         compiled from "/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_respuestas_detalle.tpl" */ ?>
<?php /*%%SmartyHeaderCode:29517701555538a8783f228-24883067%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '3f88ea0b964defddd1eeb9dc909f7df81bfd6b13' => 
    array (
      0 => '/opt/lampp/htdocs/EXAMEN2015/templates/tpl/OTROS/registro_respuestas_detalle.tpl',
      1 => 1431534596,
      2 => 'file',
    ),
  ),
  'nocache_hash' => '29517701555538a8783f228-24883067',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    '_respuestas' => 0,
    'nro' => 0,
    'item' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty 3.1.0',
  'unifunc' => 'content_55538a87a4da4',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_55538a87a4da4')) {function content_55538a87a4da4($_smarty_tpl) {?>	<table id="tblRespuestas" border="0" cellpadding="0" cellspacing="0" align="center" id="resulUbigeo_table" width="50%">
	<tr bgcolor="#5677A0">  
		<td width="5%" class="td-subinterio-chico "><label >Nro</label></td>
		<td width="65%" class="td-subinterio-chico "><label >RESPUESTA</label></td>
		<td width="5%" class="td-subinterio-chico "><label >ORDEN</label></td>
		<td width="5%" class="td-subinterio-chico "><label >CORRECTA</label></td>
		<td width="15%" class="td-subinterio-chico "><label >&nbsp;</label></td>
		<td width="15%" class="td-subinterio-chico "><label >&nbsp;</label></td>
	</tr>
	<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable(1, null, 0);?>
	<?php  $_smarty_tpl->tpl_vars['item'] = new Smarty_Variable;
 $_smarty_tpl->tpl_vars['key'] = new Smarty_Variable;
 $_from = $_smarty_tpl->tpl_vars['_respuestas']->value; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array');}
$_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['item']->key => $_smarty_tpl->tpl_vars['item']->value){
$_loop = true;
 $_smarty_tpl->tpl_vars['key']->value = $_smarty_tpl->tpl_vars['item']->key;
?>
		<tr>
			<td class="td-interio-Tb"><?php echo $_smarty_tpl->tpl_vars['nro']->value;?>
</td>
			<td class="td-interio-Tb"><input id="txtRespuesta" type="text" class="txtRespuesta" maxlength="100" style="width:340px;" value="<?php echo $_smarty_tpl->tpl_vars['item']->value['NOMBRERESPUESTA'];?>
"></td>
			<td class="td-interio-Tb"><input id="txtOrden" type="text" class="txtOrden" style="width:30px;" value="<?php echo $_smarty_tpl->tpl_vars['item']->value['NUMEROORDENRESPUESTA'];?>
"></td>
			<td class="td-interio-Tb"><input id="chkCorrecta" type="checkbox" class="chkCorrecta" <?php if ($_smarty_tpl->tpl_vars['item']->value['RESPUESTACORRECTA']==1){?>checked<?php }?>></td>
			<td class="td-interio-Tb"><button id="btnactualizar_<?php echo $_smarty_tpl->tpl_vars['item']->value['IDOPCREG'];?>
" class="btnactualizar button1">Actualizar</button></td>
			<td class="td-interio-Tb"><button id="btneliminar_<?php echo $_smarty_tpl->tpl_vars['item']->value['IDOPCREG'];?>
" class="btneliminar button1">Eliminar</button></td>
		</tr>
		<?php $_smarty_tpl->tpl_vars['nro'] = new Smarty_variable($_smarty_tpl->tpl_vars['nro']->value+1, null, 0);?>
	<?php } ?>
	</table>
	<input id="hdnmsg" type="hidden" >
	<script>

	
		$( ".btnactualizar" ).click(function(e) {
			e.preventDefault();

			var idpregunta = $("#cdgoPregunta").val();
			var idrespuesta = $(this).attr('id').split("_")[1];
			var numeroordenrespuesta = $(this).parent().parent().find(".txtOrden").val();
			var respuestacorrecta = ($(this).parent().parent().find(".chkCorrecta").is(':checked'))?1:0;
			var respuesta = $(this).parent().parent().find(".txtRespuesta").val();
			respuesta = respuesta.replace(" ","$");
			
			//alert($("#hdnmsg").val());
			//alert("ValidarUnaRespuestaCorrecta "+ValidarUnaRespuestaCorrecta());
			//if (ValidarUnaRespuestaCorrecta()==1) alert("si");
			//return;
			ValidarUnaRespuestaCorrecta();
			
			if (($("#hdnmsg").val()==1) && (CantidadCheckMarcados()>1))
				alert("Solo una respuesta de la pregunta es considerada correcta");
			else
			{
				if (confirm("Confirmar en actualizar la respuesta.")) {
				
					getPageWeb ( '', 'OpcionesRpta', 'actualizarRespuesta', '', '&tipoProc=OTROS&idrespuesta='+idrespuesta+'&respuesta='+respuesta+'&numeroordenrespuesta='+numeroordenrespuesta+'&respuestacorrecta='+respuestacorrecta+'&idpregunta='+idpregunta);
					getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val());
					$("#txtNuevaRespuesta").val("");
					$("#txtNuevaOrden").val("");
					$("#chkNuevaRespuestaCorrecta").attr("checked",false);
					$("#txtNuevaRespuesta").focus;
				}
			} 
		});
		
		function ValidarUnaRespuestaCorrecta() {
			var resultado = false;
			var datax =  "tipoProc=OTROS&_clase=OpcionesRpta&_accion=ValidarUnaRespuestaCorrectaxPregunta&idpregunta="+$('#cdgoPregunta').val();

			$.ajax({
				type: "POST",
				url: "ajax.php",
				cache: false,
				data: 	datax,
				async: false,
				success: function(data, textStatus) {
					if (data.split("_")[1] == "S")
					{
						//resultado = true;
						//alert("entro a true");
						$("#hdnmsg").val(1);
						//return 1;
					}
					else $("#hdnmsg").val(2);
					
				}
			});
			
				//alert(resultado);

		}
		
		function CantidadCheckMarcados() {
			var CantidadCheckNuevaMarcado = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;;
			var searchChecksIDs = $('input:checked').map(function(){
							return $(this).val();
							});
			var resultado = searchChecksIDs.length;
			if (resultado==0) 
				return resultado;
			else
				resultado=resultado-CantidadCheckNuevaMarcado;
				
			return resultado;
		}
		
		$( ".btneliminar" ).click(function(e) {
			e.preventDefault();
			var idrespuesta = $(this).attr('id').split("_")[1];
			if (confirm("Confirmar en eliminar la respuesta.")) {
				getPageWeb ( '', 'OpcionesRpta', 'eliminarRespuesta', '', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val()+'&idrespuesta='+idrespuesta);
				$(this).parent().parent().remove();
				$("#txtNuevaRespuesta").val("");
				$("#txtNuevaOrden").val("");
				$("#chkNuevaRespuestaCorrecta").attr("checked",false);
				$("#txtNuevaRespuesta").focus;
			}
		});
		
		function RegistrarRespuesta() {
		
			if ($("#cdgoPregunta").val()=="")
			{
				alert("Por favor seleccione la pregunta");
				return;
			}
			
			ValidarUnaRespuestaCorrecta();
			var CantidadCheckNuevaMarcado = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;;
			//alert($("#hdnmsg").val()+' '+(CantidadCheckMarcados()+CantidadCheckNuevaMarcado));
			//alert(CantidadCheckMarcados()+' '+CantidadCheckNuevaMarcado);
			if (($("#hdnmsg").val()==1) && ((CantidadCheckMarcados()+CantidadCheckNuevaMarcado)>1))
				alert("Solo una respuesta de la pregunta es considerada correcta");
			else
			{
				if (confirm("Confirmar en registrar la respuesta.")) {
					var idpregunta = $("#cdgoPregunta").val();
					var respuesta = $("#txtNuevaRespuesta").val();
					respuesta = respuesta.replace(" ","$");
					var numeroordenrespuesta = $("#txtNuevaOrden").val();
					var respuestacorrecta = ($("#chkNuevaRespuestaCorrecta").is(':checked'))?1:0;
				
					
					getPageWeb ( '', 'OpcionesRpta', 'registrarRespuesta', '', '&tipoProc=OTROS&idpregunta='+idpregunta+'&respuesta='+respuesta+'&numeroordenrespuesta='+numeroordenrespuesta+'&respuestacorrecta='+respuestacorrecta);
					getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPreguntaDetalle', 'dvRespuestasDetalle', '&tipoProc=OTROS&idpregunta='+$("#cdgoPregunta").val());
					$("#txtNuevaRespuesta").val("");
					$("#txtNuevaOrden").val("");
					$("#chkNuevaRespuestaCorrecta").attr("checked",false);
					$("#txtNuevaRespuesta").focus;
				}
			}
		}
		
	</script>
<?php }} ?>