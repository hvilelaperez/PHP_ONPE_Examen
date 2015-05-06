<div class="menuIzq">
    <div class="contBtnMenu">
        <ul>
            <li class="lineas"><a class="linea_inicio" id="inicio" href="index.html"><img class="ico_inicio" src="imgs/ico_home.png" /> INICIO </a></li>
				<li id="liER" class="lineas">
					<a class="linea_inicio" onclick="AbrirContraerMenu('OTROS')" style="text-align:left; background:#dcdfe6; float:left; padding-left:18px; width:214px; line-height:16px;padding-bottom:5px; padding-top:7px; border-bottom: 1px solid #f8f9fa;">Otros Profesionales<span class="ico_desplegar"> <img id="imgER" class="" src="imgs/arriba.gif" width="11" height="6" alt="&lt;" /></span></a>
					<ul id="ulOTROS">
						<li class="lineas"><a class="linkBlanco" id="regeotro"    href="Resumen-General-OTROS.html">Resumen General</a></li>
						{*<li class="lineas"><a class="linkBlanco" id="resgenotro"  href="Resultados-General-OTROS.html">Resultados Generales</a></li>*}
						<li class="lineas"><a class="linkBlanco" id="respvotro"   href="Resultados-Colegio-OTROS.html">Resultados por Colegio Profesional</a></li>
						<li class="lineas"><a class="linkBlanco" id="rescandotro" href="Resultados-Candidato-OTROS.html">Resultados por Candidato</a></li>
						<li class="lineas"><a class="linkBlanco" id="actubiotro"  href="Actas-por-Ubigeo-OTROS.html">Actas por Ubigeo</a></li>
						<li class="lineas"><a class="linkBlanco" id="actnumotro"  href="Actas-por-numero-OTROS.html">Actas por Número </a></li>
						<li class="lineas"><a class="linkBlanco" id="pacitootro"  href="Participacion-ciudadana-OTROS-Total-Todos-Pie.html" >Participación Ciudadana</a></li>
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