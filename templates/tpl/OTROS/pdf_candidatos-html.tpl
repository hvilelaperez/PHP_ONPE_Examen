{*include file="include_objetos_inicio.tpl"*}
<html>
<body>
			<table width="500">
				<tr>
					<td>
						<table width="600px" border="0" style="border-color:blue" cellspacing="0" cellpadding="0">
						<tr>
							<td width="5%" ><img width="100px" height="63px" src="imgs/logoOnpe.png"></td>
							<td align="center" style="font-family:arial;font-size:17px;font-weight:bold;">ELECCI&Oacute;N DE LOS CONSEJEROS DEL CONSEJO NACIONAL DE LA MAGISTRATURA, TITULARES Y SUPLENTES, POR LOS MIEMBROS DE LOS COLEGIOS PROFESIONALES DEL PA&Iacute;S, DISTINTOS DE LOS COLEGIOS DE ABOGADOS,<br>PARA EL PERÍODO 2015-2020</td>
						</tr>
						</table>
					</td>
				</tr>
				<tr><td>&nbsp;</td></tr>
				<tr><td>&nbsp;</td></tr>
				<tr><td align="center" style="font-family:arial;font-size:17px;font-weight:bold;">TOTAL DE VOTOS POR CANDIDATO</td></tr>
				<tr><td align="center" style="font-family:arial;font-size:14px;font-weight:bold;width:95%">{include file="fecha-hora.tpl"}</td></tr>
				<tr><td>&nbsp;</td></tr>
				<tr>
				  <td>
						<table width="600px" border="1" style="border-color:blue" cellspacing="0" cellpadding="0">
							<tr><td align="center" width="300" style="background-color:#446995;color:#ffffff;border-color:blue;font-family:arial;font-size:14px;font-weight:bold;">CANDIDATO</td>
								<td align="center" width="200" style="background-color:#446995;color:#ffffff;border-color:blue;font-family:arial;font-size:14px;font-weight:bold;">VOTOS</td>
							</tr>
							{foreach key=key item=item from=$_resultados}
								<tr>
									<td style="border-color:blue;font-family:arial;font-size:14px;">{$item.CANDIDATO}</td>
									<td align="center" style="border-color:blue;font-family:arial;font-size:17px;">{$item.VOTOS}</td>
								</tr>
							{/foreach}
						</table>
				  </td>
				</tr>
			</table>	  



</body>
</html>
