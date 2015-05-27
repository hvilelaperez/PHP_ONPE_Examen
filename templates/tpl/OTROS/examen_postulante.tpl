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
				<h8>El examen terminará en:</h8>
				<h9><p id="time2" class="time"></p></h9>
			</div>
			{*
			{assign var=fechaHoraActual value=$fechaHoraActual|replace:" ":"T"}
			{assign var=fechaHoraActual value=$fechaHoraActual|replace:"/":"-"}
			*}
			<script type="text/javascript">
					$("#time2").countdown({
						htmlTemplate: "%d <span class='cd-time'>Días</span> %h <span class='cd-time'>Horas</span> %i <span class='cd-time'>min(s)</span> %s <span class='cd-time'>seg</span>",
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
							$("#container").hide();
								var datax =  '&tipoProc=OTROS&_clase=ExamenPostulante&_accion=TerminarExamenPostulante&NombreBoton=&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
											  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
											  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
											  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
											  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val();

								$.ajax({
											type: "POST",
											url: "ajax.php",
											cache: false,
											data: 	datax,
											async: false,
											error: function() { alert( "Servicio de red no disponible." );  },
											success: function(data, textStatus) {
												alert("El tiempo de resolver el examen se ha terminado.");
												location.href="/EXAMEN2015";
											}
										});
						},
						leadingZero: true
					});

			</script>		
		
			{if $bloquepregunta eq 13}
				{assign var=cantidadPreguntasPorBloque value=2}
			{/if}
			{for $num=1 to $cantidadPreguntasPorBloque}
					<table >
					<tr>
						  <td class="tdPreg1">
							<input  type=hidden id="hdnPreg{$num}" value="{$lista_preguntas_postulante[$indicePreguntaPostulante]["IDPREREG"]}">
							{$lista_preguntas_postulante[$indicePreguntaPostulante]["ORDENPREGUNTA"]}.  {$lista_preguntas_postulante[$indicePreguntaPostulante]["NOMBREPREGUNTA"]}
							</td>
							<br>
					</tr>
					</table>
					<table border="0" cellpadding="0" cellspacing="0">
					{for $indiceRespuesta=1 to $lista_preguntas_postulante[$indicePreguntaPostulante]["CANTIDADOPCIONES"]}
						<tr>
						  <td class="tdRespCol11" style="width: 10%;"><input type="radio" class="msg_radio{$num}" name="rbtn{$indicePreguntaPostulante+1}" value="{$lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}"
								{if $lista_preguntas_postulante[$indicePreguntaPostulante]['IDOPCREG'] eq $lista_examen_postulante[$indiceExamenPostulante]['IDOPCREG']}
									checked="checked"
								{/if}
						  ></td>
						  <td class="tdRespCol21">{$lista_examen_postulante[$indiceExamenPostulante]["NOMBRERESPUESTA"]}</td>
						</tr>
						{assign var=indiceExamenPostulante value=$indiceExamenPostulante+1}
					{/for}
					{assign var=indicePreguntaPostulante value=$indicePreguntaPostulante+1}
					</table>
			{/for}
			
			{if $bloquepregunta neq 1}
			<button id="btnAnterior" onclick="Anterior()" class="button"> &larr; Anterior </button>
			{/if}
			{if $bloquepregunta neq 13}
			<button id="btnSiguiente" onclick="Siguiente()" class="button"> Siguiente &rarr; </button>
			{/if}
			<br>
			<button onclick="TerminarExamen()" class="button"> Terminar Examen </button>
			<br>
			<h8>Página: {$bloquepregunta} de 13</h8>
		</div>
		  
<script>

var indiceBloque = {$bloquepregunta};

function Anterior() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor, debe terminar de responder las preguntas en la pantalla.");
	return;
  }
  
  document.getElementById("btnAnterior").disabled= true;
  
	var datax =  "tipoProc=OTROS&_clase=UsuarioSistema&_accion=ValidarUsuarioActivo&hdnPos="+$("#hdnPos").val();

	$.ajax({
            type: "POST",
            url: "ajax.php",
            cache: false,
            data: datax,
            async:false,
			error: function() { alert( "Servicio de red no disponible." );  },
            success: function(data, textStatus) {
                if ((data.split("_")[0] == "sessionactiva") && (data.split("_")[1] == "N"))
			   {
					alert("El sistema ha detectado duplicidad del usuario en otro terminal. ");
					location.href="/EXAMEN2015";return;
			   }
			   else
			   {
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
            }
    });


  
  document.getElementById("btnAnterior").disabled= false;

}

function Siguiente() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor, debe terminar de responder las preguntas en la pantalla.");
	return;
  }

  document.getElementById("btnSiguiente").disabled= true;
  
	var datax =  "tipoProc=OTROS&_clase=UsuarioSistema&_accion=ValidarUsuarioActivo&hdnPos="+$("#hdnPos").val();

	$.ajax({
            type: "POST",
            url: "ajax.php",
            cache: false,
            data: datax,
            async:false,
			error: function() { alert( "Servicio de red no disponible." );  },
            success: function(data, textStatus) {
               if ((data.split("_")[0] == "sessionactiva") && (data.split("_")[1] == "N"))
			   {
					alert("El sistema a detectado duplicidad del usuario en otro terminal. ");
					location.href="/EXAMEN2015";return;
			   }
			   else
			   {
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
            }
    });
  
  document.getElementById("btnSiguiente").disabled= false;

}

function TerminarExamen() {

  if (!ValidarIngresoRadioButton())
  {
	alert("Por favor, debe terminar de responder las preguntas en la pantalla.");
	return;
  }
  
  if (confirm("Desea terminar el examen")) {

		var datax =  '&tipoProc=OTROS&_clase=ExamenPostulante&_accion=TerminarExamenPostulante&NombreBoton=&hdnPos='+$("#hdnPos").val()+'&hdnBloquePregunta='+$("#hdnBloquePregunta").val()+
					  '&hdnPreg1='+$("#hdnPreg1").val()+'&rbtn1='+$("input[name='rbtn1']:checked").val()+
					  '&hdnPreg2='+$("#hdnPreg2").val()+'&rbtn2='+$("input[name='rbtn2']:checked").val()+
					  '&hdnPreg3='+$("#hdnPreg3").val()+'&rbtn3='+$("input[name='rbtn3']:checked").val()+
					  '&hdnPreg4='+$("#hdnPreg4").val()+'&rbtn4='+$("input[name='rbtn4']:checked").val();

		$.ajax({
					type: "POST",
					url: "ajax.php",
					cache: false,
					data: 	datax,
					async: false,
					error: function() { alert( "Servicio de red no disponible." );  },
					success: function(data, textStatus) {
						alert("Se agradece por su participación");
						location.href="/EXAMEN2015";
					}
				});

 
  }
  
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
