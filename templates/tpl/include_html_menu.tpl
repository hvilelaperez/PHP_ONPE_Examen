<div class="menuIzq">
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
</script>