<?php

require_once 'UsuarioSistema.class.php';

class ExamenPostulante extends core
{

	public function GrabarExamenPostulante($params) {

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
		
		$this->getSmarty()->assign( "idpostulante",$hdnPos);
		$this->getSmarty()->assign( "lista_preguntas_postulante", $resultPreguntasPostulante);	
		$this->getSmarty()->assign( "lista_examen_postulante", $resultExamenPostulante);	
		$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
		echo $retorna;
	}

	public function TerminarExamenPostulante($params) {
	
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
		
		$sqlUpdate = "UPDATE Postulante SET CIERREEXAMEN = 1 WHERE idPosReg = ".$hdnPos;
		$this->getDb()->Execute($sqlUpdate);
		
		
		$this->getSmarty()->assign( "idpostulante",$hdnPos);
		$retorna = $this->getSmarty()->fetch( "OTROS/fin_examen.tpl", $cache_id );
		echo $retorna;
	}
	
	public function getReporteNotasExamen($params) {
	
		$sqlReporteNotasExamen =
		    "Select ExaPostulan.idposreg,PosUsuario.dni, PosUsuario.cup, PosUsuario.nombre,  
				PosUsuario.apellido, 
				sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
									  Then 0 Else 2 End) as TotalPuntos,
				case When 
						sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
						  Then 0 Else 2 End) >= 52 Then 'Aprobado' Else 'Desaprobado' End as Estado                                          
			from examenpostulante ExaPostulan
			inner join (select pgtas.idexatipo, pgtas.idprereg, Rptas.idOpcReg,
						rptas.numeroordenrespuesta, rptas.respuestacorrecta 
						from preguntas pgtas 
						inner join opcionesrpta Rptas on pgtas.idprereg=rptas.idprereg) PgtasRptas 
						on ExaPostulan.idexatipo = PgtasRptas.idexatipo and ExaPostulan.idprereg = PgtasRptas.idprereg
			inner join (select usuario.dni, usuario.cup, postulan.nombre, postulan.apellido, 
					   postulan.cierreexamen, postulan.idposreg,usuario.idusuario, 
					   postulan.idexatipo, usuario.tipousuario
						from usuario_sistema Usuario 
						inner join postulante Postulan on Postulan.idUsuario= usuario.idusuario ) PosUsuario
						on PosUsuario.idposreg = ExaPostulan.idposreg
			Where  PgtasRptas.respuestacorrecta = 1 
			Group by ExaPostulan.idposreg, PosUsuario.dni, PosUsuario.cup, PosUsuario.nombre, PosUsuario.apellido";
			
			
			$rsReporteNotasExamen = $this->getDb()->Execute($sqlReporteNotasExamen);
			while (!$rsReporteNotasExamen->EOF) {
				$resultReporteNotasExamen[ ] = $rsReporteNotasExamen->fields;
				$rsReporteNotasExamen->MoveNext();
			}
			
		$this->getSmarty()->assign("_reporte_notas_examen", $resultReporteNotasExamen );
		$retorna = $this->getSmarty()->fetch( "OTROS/reporte_notas_examen.tpl", $cache_id );
		echo $retorna;
	}

}