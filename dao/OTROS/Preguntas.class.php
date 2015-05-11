<?php
require_once 'resumen_detalle_otros.class.php';

class Preguntas extends core {

	public function getPreguntas($params) {

		$objUsuarioSistema = new UsuarioSistema();
		if ($objUsuarioSistema->ValidarFechaHoraCierreExamen()) return;
	
		$NombreBoton = $params["NombreBoton"];
		$hdnBloquePregunta = $params["hdnBloquePregunta"];
		$hdnPos = $params["hdnPos"];
		$hdnPreg1 = $params["hdnPreg1"];
		$hdnPreg2 = $params["hdnPreg2"];
		$hdnPreg3 = $params["hdnPreg3"];
		$hdnPreg4 = $params["hdnPreg4"];
		$rbtn1 = $params["rbtn1"];
		$rbtn2 = $params["rbtn2"];
		$rbtn3 = $params["rbtn3"];
		$rbtn4 = $params["rbtn4"];
		$sqlUpdate = "UPDATE ExamenPostulante SET idOpcReg = ".$rbtn1." WHERE idPosReg = ".$hdnPos." AND idPreReg = ".$hdnPreg1;
		$this->getDb()->Execute($sqlUpdate);
		$sqlUpdate = "UPDATE ExamenPostulante SET idOpcReg = ".$rbtn2." WHERE idPosReg = ".$hdnPos." AND idPreReg = ".$hdnPreg2;
		$this->getDb()->Execute($sqlUpdate);
		$sqlUpdate = "UPDATE ExamenPostulante SET idOpcReg = ".$rbtn3." WHERE idPosReg = ".$hdnPos." AND idPreReg = ".$hdnPreg3;
		$this->getDb()->Execute($sqlUpdate);
		$sqlUpdate = "UPDATE ExamenPostulante SET idOpcReg = ".$rbtn4." WHERE idPosReg = ".$hdnPos." AND idPreReg = ".$hdnPreg4;
		$this->getDb()->Execute($sqlUpdate);

		if ($NombreBoton=="Siguiente")
		{
			if (($hdnBloquePregunta) != 13)
			{
				$indiceInicialPregunta = (($hdnBloquePregunta+1)*4)-3;
				$indiceFinalPregunta   = $indiceInicialPregunta+4;
			}
			else
			{
				//estamos en el ultimo bloque
				$indiceInicialPregunta = 59;
				$indiceFinalPregunta   = 60;
			}
			
		}
		elseif ($NombreBoton=="Anterior")
		{
			if (($hdnBloquePregunta) != 1)
			{
				$indiceInicialPregunta = (($hdnBloquePregunta-1)*4)-3;
				$indiceFinalPregunta   = $indiceInicialPregunta+4;
			}
			else
			{
				//estamos en el ultimo bloque
				$indiceInicialPregunta = 1;
				$indiceFinalPregunta   = 4;
			}
		}
		
		/*Visualizar sig/ant preguntas*/
		$sqlExamenPostulante =
			"SELECT EP.idExaPos, EP.idExaTipo, EP.idPosReg, EP.idPreReg, EP.OrdenPregunta, EP.idOpcReg,
			p.nombrepregunta, r.idopcreg, r.nombrerespuesta
			FROM ExamenPostulante EP
			INNER JOIN Preguntas P ON EP.IDPREREG = P.IDPREREG
			LEFT JOIN opcionesrpta R ON EP.IDPREREG = R.IDPREREG
			WHERE ep.idposreg = ".$hdnPos." AND ep.ordenpregunta between ".$indiceInicialPregunta." and ".$indiceFinalPregunta." 
			ORDER BY ep.ordenpregunta, r.numeroordenrespuesta";
			
			
			$rsExamenPostulante = $this->getDb()->Execute($sqlExamenPostulante);
			while (!$rsExamenPostulante->EOF) {
				$resultExamenPostulante[ ] = $rsExamenPostulante->fields;
				$rsExamenPostulante->MoveNext();
			}

		
		$sqlPreguntasPostulante =
			"SELECT EP.idExaPos, EP.idExaTipo, EP.idPosReg, EP.idPreReg, EP.OrdenPregunta, EP.idOpcReg,
			p.nombrepregunta, p.cantidadopciones 
			FROM ExamenPostulante EP
			INNER JOIN Preguntas P ON EP.IDPREREG = P.IDPREREG
			WHERE ep.idposreg = ".$hdnPos." AND ep.ordenpregunta between ".$indiceInicialPregunta." and ".$indiceFinalPregunta." 
			ORDER BY ep.ordenpregunta";
			
			$rsPreguntasPostulante = $this->getDb()->Execute($sqlPreguntasPostulante);
			while (!$rsPreguntasPostulante->EOF) {
				$resultPreguntasPostulante[ ] = $rsPreguntasPostulante->fields;
				$rsPreguntasPostulante->MoveNext();
			}
		if ($NombreBoton=="Siguiente")
			$this->getSmarty()->assign( "bloquepregunta", $hdnBloquePregunta+1);
		elseif ($NombreBoton=="Anterior")
			$this->getSmarty()->assign( "bloquepregunta", $hdnBloquePregunta-1);
		
		$fechaHoraActual = date("Y/m/d G:i:s");
		$fechaHoraCierre = _FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN;

		$this->getSmarty()->assign( "fechaHoraActual",$fechaHoraActual);
		$this->getSmarty()->assign( "fechaHoraCierre",$fechaHoraCierre);
		
		$tiemporestante = (strtotime(date("Y/m/d G:i:s")) - strtotime(_FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN))*1000;
		$this->getSmarty()->assign( "tiemporestante",$tiemporestante);
		$this->getSmarty()->assign( "idpostulante",$hdnPos);
		$this->getSmarty()->assign( "lista_preguntas_postulante", $resultPreguntasPostulante);	
		$this->getSmarty()->assign( "lista_examen_postulante", $resultExamenPostulante);	
		$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
		echo $retorna;
	}	
	
}