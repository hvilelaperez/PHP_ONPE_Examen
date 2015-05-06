
	  <form id="frmExamen" name="frmExamen">
	    {assign var=indiceExamenPostulante value=0}
	    {assign var=indicePreguntaPostulante value=0}
		{for $bloque=1 to 12}
			
			<div id="dvBloque{$bloque}">
				{for $num=1 to 4}
						{$indicePreguntaPostulante+1}. Pregunta: {$lista_preguntas_postulante[$indicePreguntaPostulante]["NOMBREPREGUNTA"]}
						<br>
						<table>
						{for $indiceRespuesta=1 to $lista_preguntas_postulante[$indicePreguntaPostulante]["CANTIDADOPCIONES"]}
							<tr>
							  <td><input type="radio" name="rbtn{$indicePreguntaPostulante+1}" value="{$lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}"></td>
							  <td>{$lista_examen_postulante[$indiceExamenPostulante]["NOMBRERESPUESTA"]}</td>
							</tr>
							{assign var=indiceExamenPostulante value=$indiceExamenPostulante+1}
						{/for}
						{assign var=indicePreguntaPostulante value=$indicePreguntaPostulante+1}
						</table>
				{/for}
				
				{if $bloque neq 1}
				<input type="button" value="Anterior" onclick="Anterior()">
				{/if}
				<input type="button"  value="Siguiente" onclick="Siguiente()">
				<br>
				<input type="button"  value="Terminar" onclick="TerminarExamen()">
			</div>
		{/for}	  
		{*bloque faltante*}
		<div id="dvBloque13">
		{for $num=1 to 2}
				{$indicePreguntaPostulante+1}. Pregunta: {$lista_pregunta_postulante[$indicePreguntaPostulante]["NOMBREPREGUNTA"]}
				<br>
				<table>
				{for $indiceRespuesta=1 to $lista_preguntas_postulante[$indicePreguntaPostulante]["CANTIDADOPCIONES"]}
					<tr>
					  <td><input type="radio" name="rbtn13" value="rbtn{$lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}"></td>
					  <td>{$lista_examen_postulante[$indiceExamenPostulante]["NOMBRERESPUESTA"]}</td>
					</tr>
					<tr><td>&nbsp;</td></tr>
					{assign var=indiceExamenPostulante value=$indiceExamenPostulante+1}
				{/for}
				</table>
				{assign var=indicePreguntaPostulante value=$indicePreguntaPostulante+1}
		{/for}
		<input type="button"  value="Anterior" onclick="Anterior()">
		<br>
		<input type="button"  value="Terminar" onclick="TerminarExamen()">
		</div>

	  </form>

<script>

var indiceBloque = 1;
for (var i=2;i<=13;i++)
	$("#dvBloque"+i).hide();

	
function Anterior() {
  if (indiceBloque != 1)
  {
	$("#dvBloque"+indiceBloque).hide();
	indiceBloque--;
	$("#dvBloque"+indiceBloque).show();
  }
}

function Siguiente() {

  if (indiceBloque != 13)
  {
	$("#dvBloque"+indiceBloque).hide();
    indiceBloque++;
	$("#dvBloque"+indiceBloque).show();
  }
}

function TerminarExamen() {
	//alert($("#rbtn1").val) ;
	alert($("input[name='rbtn1']:checked").val());
	//alert($("#frmExamen").serialize());
	//getPageWeb ( '', 'ExamenPostulante', 'GrabarExamenPostulante', 'dvDetalle', '&tipoProc=OTROS&cup='+document.getElementById("txtCup").value+'&dni='+document.getElementById("txtDni").value+'&contrasena='+document.getElementById("txtContrasena").value);
}
</script>

</body>
      </html>
