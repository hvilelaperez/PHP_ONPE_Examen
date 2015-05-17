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

	public function TerminarExamenPostulante($params) {
	
		/*$objUsuarioSistema = new UsuarioSistema();
		if ($objUsuarioSistema->ValidarFechaHoraCierreExamen()) return;*/
	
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
		
		
		/*$this->getSmarty()->assign( "idpostulante",$hdnPos);
		$retorna = $this->getSmarty()->fetch( "OTROS/fin_examen.tpl", $cache_id );
		echo $retorna;*/
	}
	
	public function getReporteNotasExamen($params) {
	
		$sqlReporteNotasExamen =
		    "Select ExaPostulan.idposreg,PosUsuario.dni, PosUsuario.cup, PosUsuario.grupovotacion, PosUsuario.nombre,  
            PosUsuario.apellido, sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
                                          Then 0 Else 2 End) as TotalPuntos,
					  case When 
							sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
							  Then 0 Else 2 End) >= "._MINIMO_NOTA_APROBATORIA." Then 'Aprobado' Else 'Desaprobado' End as Estado                                          
				  from examenpostulante ExaPostulan
			inner join (select pgtas.idexatipo, pgtas.idprereg, Rptas.idOpcReg,
							   rptas.numeroordenrespuesta, rptas.respuestacorrecta 
						  from preguntas pgtas 
					inner join opcionesrpta Rptas
							on pgtas.idprereg=rptas.idprereg) PgtasRptas 
					on ExaPostulan.idexatipo = PgtasRptas.idexatipo 
					and ExaPostulan.idprereg = PgtasRptas.idprereg
			inner join (select usuario.dni, usuario.cup, usuario.grupovotacion, postulan.nombre, postulan.apellido, 
							   postulan.cierreexamen, postulan.idposreg,usuario.idusuario, 
							   postulan.idexatipo, usuario.tipousuario
						  from usuario_sistema Usuario 
					inner join postulante Postulan 
							on Postulan.idUsuario= usuario.idusuario ) PosUsuario
					on PosUsuario.idposreg = ExaPostulan.idposreg
			Where  PgtasRptas.respuestacorrecta = 1 
			Group by ExaPostulan.idposreg, PosUsuario.dni, PosUsuario.cup, PosUsuario.grupovotacion, 
					 PosUsuario.nombre, PosUsuario.apellido	";
		if ($params["estado"]=="APROBADO")
			$sqlReporteNotasExamen .= "having sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg Then 0 Else 2 End)>="._MINIMO_NOTA_APROBATORIA." ";
		elseif ($params["estado"]=="DESAPROBADO")
			$sqlReporteNotasExamen .= "having sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg Then 0 Else 2 End)<"._MINIMO_NOTA_APROBATORIA." ";
			
			$rsReporteNotasExamen = $this->getDb()->Execute($sqlReporteNotasExamen);
			while (!$rsReporteNotasExamen->EOF) {
				$resultReporteNotasExamen[ ] = $rsReporteNotasExamen->fields;
				$rsReporteNotasExamen->MoveNext();
			}
			
		$this->getSmarty()->assign("_reporte_notas_examen", $resultReporteNotasExamen );
		
		if ($params["pantalla"]=="cabecera")
			$retorna = $this->getSmarty()->fetch( "OTROS/reporte_notas_examen.tpl", $cache_id );
		elseif ($params["pantalla"]=="detalle")
			$retorna = $this->getSmarty()->fetch( "OTROS/reporte_notas_examen_detalle.tpl", $cache_id );
		echo $retorna;
	}

	public function getReporteNotasExamenExcel($estado) {
	
		$sqlReporteNotasExamen =
		    "Select ExaPostulan.idposreg,PosUsuario.dni, PosUsuario.cup, PosUsuario.grupovotacion, PosUsuario.nombre,  
            PosUsuario.apellido, sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
                                          Then 0 Else 2 End) as TotalPuntos,
					  case When 
							sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
							  Then 0 Else 2 End) >= "._MINIMO_NOTA_APROBATORIA." Then 'Aprobado' Else 'Desaprobado' End as Estado                                          
				  from examenpostulante ExaPostulan
			inner join (select pgtas.idexatipo, pgtas.idprereg, Rptas.idOpcReg,
							   rptas.numeroordenrespuesta, rptas.respuestacorrecta 
						  from preguntas pgtas 
					inner join opcionesrpta Rptas
							on pgtas.idprereg=rptas.idprereg) PgtasRptas 
					on ExaPostulan.idexatipo = PgtasRptas.idexatipo 
					and ExaPostulan.idprereg = PgtasRptas.idprereg
			inner join (select usuario.dni, usuario.cup, usuario.grupovotacion, postulan.nombre, postulan.apellido, 
							   postulan.cierreexamen, postulan.idposreg,usuario.idusuario, 
							   postulan.idexatipo, usuario.tipousuario
						  from usuario_sistema Usuario 
					inner join postulante Postulan 
							on Postulan.idUsuario= usuario.idusuario ) PosUsuario
					on PosUsuario.idposreg = ExaPostulan.idposreg
			Where  PgtasRptas.respuestacorrecta = 1 
			Group by ExaPostulan.idposreg, PosUsuario.dni, PosUsuario.cup, PosUsuario.grupovotacion, 
					 PosUsuario.nombre, PosUsuario.apellido
		";
		if ($estado=="APROBADO")
			$sqlReporteNotasExamen .= "having sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg Then 0 Else 2 End)>="._MINIMO_NOTA_APROBATORIA." ";
		elseif ($estado=="DESAPROBADO")
			$sqlReporteNotasExamen .= "having sum(Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg Then 0 Else 2 End)<"._MINIMO_NOTA_APROBATORIA." ";
			
			$rsReporteNotasExamen = $this->getDb()->Execute($sqlReporteNotasExamen);
			while (!$rsReporteNotasExamen->EOF) {
				$resultReporteNotasExamen[ ] = $rsReporteNotasExamen->fields;
				$rsReporteNotasExamen->MoveNext();
			}
			
		$this->getSmarty()->assign("_reporte_notas_examen", $resultReporteNotasExamen );
		return $this->getSmarty()->fetch( "OTROS/excel_reporte_notas.tpl", $cache_id );;
	}
	
	public function getReporteComision($params) {
	
		$sqlReporteComision =
		    "Select  ExaPostulan.idposreg, 
        PosUsuario.dni, 
        PosUsuario.cup,
        PosUsuario.Apellido,
        PosUsuario.nombre,
	PosUsuario.grupovotacion,
        /*PgtasRptas.ordenpregunta as OrdenRealPregunta,*/
        ExaPostulan.ordenpregunta as OrdenPostuPregunta, 
        PgtasRptas.NombrePregunta as TextoPregunta,
        PgtasRptas.numeroordenrespuesta as OpcionRealCorrecta,
        PgtasRptas.NombreRespuesta as TextoRespuestaCorrecta,
        nvl(( Select numeroordenrespuesta from opcionesrpta OpcRealRpta     
           where OpcRealRpta.idexatipo = ExaPostulan.idexatipo 
          and OpcRealRpta.idprereg = ExaPostulan.idprereg 
          and OpcRealRpta.idopcreg = ExaPostulan.idopcreg) ,0) as OpcionPostuMarcada, 
        nvl(( Select NombreRespuesta from opcionesrpta OpcRealRpta     
           where OpcRealRpta.idexatipo = ExaPostulan.idexatipo 
          and OpcRealRpta.idprereg = ExaPostulan.idprereg 
          and OpcRealRpta.idopcreg = ExaPostulan.idopcreg) ,' ') as TextoRespuestaPostu, 
        /*ExaPostulan.idOpcReg as IdOpcRespta_Marcada,*/
        Case When PgtasRptas.idOpcReg<>ExaPostulan.idOpcReg 
                                          Then 0 Else 2 End as TotalPuntos
      from examenpostulante ExaPostulan
		inner join Preguntas PreguntasOnpe     
				   on PreguntasOnpe.idexatipo = ExaPostulan.idexatipo 
				  and PreguntasOnpe.idprereg = ExaPostulan.idprereg 
		inner join (
					  select pgtas.idexatipo, pgtas.idprereg, Rptas.idOpcReg,
										 rptas.numeroordenrespuesta, rptas.respuestacorrecta, 
										 pgtas.ordenpregunta, pgtas.nombrepregunta, Rptas.nombrerespuesta
									from preguntas pgtas 
							  inner join opcionesrpta Rptas
									  on pgtas.idprereg=rptas.idprereg
									 and Rptas.respuestacorrecta = 1
									  ) PgtasRptas 
							  on ExaPostulan.idexatipo = PgtasRptas.idexatipo 
							  and ExaPostulan.idprereg = PgtasRptas.idprereg
		inner join (select usuario.dni, usuario.cup, usuario.grupovotacion, postulan.nombre, postulan.apellido, 
						   postulan.cierreexamen, postulan.idposreg,usuario.idusuario, 
						   postulan.idexatipo, usuario.tipousuario
					  from usuario_sistema Usuario 
				inner join postulante Postulan 
						on Postulan.idUsuario= usuario.idusuario ) PosUsuario
				on PosUsuario.idposreg = ExaPostulan.idposreg ";
			
			$idposreg = $params["idposreg"];
			if ($idposreg!="")
				$sqlReporteComision .=	"AND ExaPostulan.idposreg = ".$idposreg." ";
		
			$sqlReporteComision .=	"ORDER BY ExaPostulan.idposreg,  ExaPostulan.ordenpregunta";		
		
			$rsReporteComision = $this->getDb()->Execute($sqlReporteComision);
			while (!$rsReporteComision->EOF) {
				$resultReporteComision[ ] = $rsReporteComision->fields;
				$rsReporteComision->MoveNext();
			}
			
		$this->getSmarty()->assign("_reporte_comision", $resultReporteComision );
		$retorna = $this->getSmarty()->fetch( "OTROS/reporte_comision.tpl", $cache_id );
		echo $retorna;
	}

	
}