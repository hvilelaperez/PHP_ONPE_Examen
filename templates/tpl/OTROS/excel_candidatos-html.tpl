{*include file="include_objetos_inicio.tpl"*}
<html>
<body>
			<table width="500">
				<tr><td align="center" style="font-family:arial;font-size:26px;font-weight:bold;">TOTAL DE VOTOS POR CANDIDATO</td></tr>
				<tr><td align="center" style="font-family:arial;font-size:17px;font-weight:bold;width:95%">{include file="fecha-hora.tpl"}</td></tr>
				<tr><td>&nbsp;</td></tr>
				<tr>
				  <td>
						<table width="600px" border="1" style="border-color:blue" cellspacing="0" cellpadding="0">
							<tr><td align="center" width="300" style="background-color:#446995;color:#ffffff;border-color:blue;font-family:arial;font-size:17px;font-weight:bold;">CANDIDATO</td>
								<td align="center" width="200" style="background-color:#446995;color:#ffffff;border-color:blue;font-family:arial;font-size:17px;font-weight:bold;">VOTOS</td>
							</tr>
							{foreach key=key item=item from=$_resultados}
								<tr>
									<td style="border-color:blue;font-family:arial;font-size:17px;">{$item.CANDIDATO}</td>
									<td align="center" style="border-color:blue;font-family:arial;font-size:17px;">{$item.VOTOS}</td>
								</tr>
							{/foreach}
						</table>
				  </td>
				</tr>
			</table>	  



</body>
</html>
