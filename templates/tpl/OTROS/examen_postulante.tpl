{if $examen_cerrado eq "S"}
Se ha cerrado el examen
{elseif $usuario_logueado eq "N"}
Datos de usuario no válido
<input type="button" value="Regresar" onclick="location.href='/EXAMEN2015/'">
{elseif $usuario_termino_examen eq "S"}
Postulante dió por terminado el examen.
<input type="button" value="Regresar" onclick="location.href='/EXAMEN2015/'">
{elseif $examen_iniciado eq "N"}
El examen no ha iniciado.
<input type="button" value="Regresar" onclick="location.href='/EXAMEN2015/'">
{else}
	<input type=hidden id="hdnBloquePregunta" value={$bloquepregunta}>
	<input type=hidden id="hdnPos" value={$idpostulante}>
	{assign var=indiceExamenPostulante value=0}
	{assign var=indicePreguntaPostulante value=0}
	{assign var=cantidadPreguntasPorBloque value=4}
		
		<div id="dvBloque{$bloquepregunta}">
			<div id="container">
				<h1>Falta para iniciar el Examen</h1><br />
				<p id="time3" class="time"></p>
			</div>
			{assign var=fechaHoraActual value=$fechaHoraActual|replace:" ":"T"}
			{assign var=fechaHoraActual value=$fechaHoraActual|replace:"/":"-"}
			
			<script type="text/javascript">
					$("#time3").countdown({
						htmlTemplate: "%d <span class='cd-time'>Días</span> %h <span class='cd-time'>Horas</span> %i <span class='cd-time'>mins</span> %s <span class='cd-time'>sec</span>",
						date: "{$fechaHoraCierre}",
						yearsAndMonths: true,
						
						servertime: function() { 
							var time = null; 
							time = new Date('{$fechaHoraActual}');
							//time = new Date();
							time = time.getTime();
							return time; 
						},
						hoursOnly: false,
						onComplete: function( event ) {
							//$("#container").hide();
							getPageWeb ( '', 'ExamenPostulante', 'TerminarExamenPostulante', 'dvDetalle', 
							  '&tipoProc=OTROS&NombreBoton=&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
							  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
							  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
							  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
							  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val());
						},
						leadingZero: true
					});

			</script>		
		
			{if $bloquepregunta eq 13}
				{assign var=cantidadPreguntasPorBloque value=2}
			{/if}
			{for $num=1 to $cantidadPreguntasPorBloque}
					<input type=hidden id="hdnPreg{$num}" value="{$lista_preguntas_postulante[$indicePreguntaPostulante]["IDPREREG"]}">
					{$lista_preguntas_postulante[$indicePreguntaPostulante]["ORDENPREGUNTA"]}. Pregunta: {$lista_preguntas_postulante[$indicePreguntaPostulante]["NOMBREPREGUNTA"]}
					<br>
					<table>
					{for $indiceRespuesta=1 to $lista_preguntas_postulante[$indicePreguntaPostulante]["CANTIDADOPCIONES"]}
						<tr>
						  <td><input type="radio" class="msg_radio{$num}" name="rbtn{$indicePreguntaPostulante+1}" value="{$lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}"
								{if $lista_preguntas_postulante[$indicePreguntaPostulante]['IDOPCREG'] eq $lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}
									checked="checked"
								{/if}
						  ></td>
						  <td>{$lista_examen_postulante[$indiceExamenPostulante]["NOMBRERESPUESTA"]}</td>
						</tr>
						{assign var=indiceExamenPostulante value=$indiceExamenPostulante+1}
					{/for}
					{assign var=indicePreguntaPostulante value=$indicePreguntaPostulante+1}
					</table>
			{/for}
			
			{if $bloquepregunta neq 1}
			<input type="button" value="Anterior" onclick="Anterior()">
			{/if}
			{if $bloquepregunta neq 13}
			<input type="button"  value="Siguiente" onclick="Siguiente()">
			{/if}
			<br>
			<input type="button"  value="Terminar" onclick="TerminarExamen()">
			<br>
			<h3>Página: {$bloquepregunta}</h3>
		</div>
		  
<script>

var indiceBloque = {$bloquepregunta};
//var tiempoRestante = 300000; //{$tiemporestante*1000};

/*setTimeout(
	function()
	{ 
		getPageWeb ( '', 'ExamenPostulante', 'TerminarExamenPostulante', 'dvDetalle', 
		  '&tipoProc=OTROS&NombreBoton=&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
		  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
		  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
		  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
		  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val());
	}
, tiempoRestante);*/

function Anterior() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor responder las preguntas en la pantalla.");
	return;
  }

  if (indiceBloque != 1)
  {

	getPageWeb ( '', 'ExamenPostulante', 'GrabarExamenPostulante', 'dvDetalle', 
	  '&tipoProc=OTROS&NombreBoton=Anterior&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
	  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
	  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
	  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
	  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val());
	
	indiceBloque--;
  }
}

function Siguiente() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor responder las preguntas en la pantalla.");
	return;
  }

  if (indiceBloque != 13)
  {
	getPageWeb ( '', 'ExamenPostulante', 'GrabarExamenPostulante', 'dvDetalle', 
	  '&tipoProc=OTROS&NombreBoton=Siguiente&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
	  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
	  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
	  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
	  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val());
	
    indiceBloque++;

  }
}

function TerminarExamen() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor responder las preguntas en la pantalla.");
	return;
  }

   getPageWeb ( '', 'ExamenPostulante', 'TerminarExamenPostulante', 'dvDetalle', 
  '&tipoProc=OTROS&NombreBoton=&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val());

}

function ValidarIngresoRadioButton()
{
	var radios1 = $(".msg_radio1");
	var checked1 = '';
	for (var i = 0; i < radios1.length; i++) {
		if (radios1[i].checked)  checked1 = 'checked';
	}
	
	var radios2 = $(".msg_radio2");
	var checked2 = '';
	for (var i = 0; i < radios2.length; i++) {
		if (radios2[i].checked)  checked2 = 'checked';
	}
	
	if (indiceBloque!=13)
	{
		var radios3 = $(".msg_radio3");
		var checked3 = '';
		for (var i = 0; i < radios3.length; i++) {
			if (radios3[i].checked)  checked3 = 'checked';
		}
		
		var radios4 = $(".msg_radio4");
		var checked4 = '';
		for (var i = 0; i < radios4.length; i++) {
			if (radios4[i].checked)  checked4 = 'checked';
		}
		if ((checked1!='') && (checked2!='') && (checked3!='') && (checked4!=''))
			return true;
		else
			return false;
	}
	else
	{
		if ((checked1!='') && (checked2!=''))
			return true;
		else
			return false;
	}
	

}
</script>
{/if}
</body>
      </html>
