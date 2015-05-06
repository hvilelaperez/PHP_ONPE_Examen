<?php

class UsuarioSistema extends core {


	public function Loguear($params) {
        $sql = "SELECT * FROM Usuario_Sistema WHERE Cup='".$params["cup"]."' AND Dni='".$params["dni"]."' AND PassUsuario='".$params["contrasena"]."'";
		$rsUsuario = $this->getDb()->Execute($sql);

		if ($rsUsuario->RecordCount())
		{
			$usuario[ ] = $rsUsuario->fields;
			$this->getSmarty()->assign("usuario_logueado", "S");
			
			$sqlNuevoOrden =
			"select 
			(SELECT NVL(MAX(idExaPos)+1,1) FROM ExamenPostulante) AS idExaPos,
			1 AS idExaTipo,
			(SELECT idPosReg FROM Postulante WHERE IDUsuario = '".$usuario[0]["IDUSUARIO"]."') AS idPosReg,
			idPreReg, dbms_random.value(1,100000) AS OrdenPregunta,
			0 idOpcReg
			from Preguntas P ORDER BY OrdenPregunta";
			
			
			$rsNuevoOrden = $this->getDb()->Execute($sqlNuevoOrden);
			$IDPOSREG = $rsNuevoOrden->fields['IDPOSREG'];
			$this->getDb()->Execute("delete FROM ExamenPostulante WHERE idPosReg = ".$IDPOSREG);
			
			$indiceNuevoOrden = 0;
			while (!$rsNuevoOrden->EOF) {
				$resultNuevoOrden[ ] = $rsNuevoOrden->fields;
				$rsNuevoOrden->MoveNext();

				/*$sqlRespuestasxPregunta =
				"SELECT IDOPCREG, NOMBRERESPUESTA
				FROM opcionesrpta R
				WHERE IDPREREG = ".$resultNuevoOrden[$indiceNuevoOrden]['IDPREREG']." 
				ORDER BY r.numeroordenrespuesta";
				
				$rsRespuestasxPregunta = $this->getDb()->Execute($sqlRespuestasxPregunta);*/
				
				/*while (!$rsRespuestasxPregunta->EOF) {
					$resultRespuestasxPregunta[ ] = $rsRespuestasxPregunta->fields;
					$rsRespuestasxPregunta->MoveNext();*/
					$sqlInsert = "INSERT INTO ExamenPostulante(idExaPos, idExaTipo, idPosReg, idPreReg, OrdenPregunta, idOpcReg) 
								VALUES(".$resultNuevoOrden[$indiceNuevoOrden]['IDEXAPOS'].", ".$resultNuevoOrden[$indiceNuevoOrden]['IDEXATIPO'].", ".$resultNuevoOrden[$indiceNuevoOrden]['IDPOSREG'].", ".$resultNuevoOrden[$indiceNuevoOrden]['IDPREREG'].", ".($indiceNuevoOrden+1).", ".$resultNuevoOrden[$indiceNuevoOrden]['IDOPCREG'].")";

					$this->getDb()->Execute($sqlInsert);
				/*}*/
				
				$indiceNuevoOrden++;
			}
			
			$sqlExamenPostulante =
			"SELECT EP.idExaPos, EP.idExaTipo, EP.idPosReg, EP.idPreReg, EP.OrdenPregunta, EP.idOpcReg,
			p.nombrepregunta, r.idopcreg, r.nombrerespuesta
			FROM ExamenPostulante EP
			INNER JOIN Preguntas P ON EP.IDPREREG = P.IDPREREG
			LEFT JOIN opcionesrpta R ON EP.IDPREREG = R.IDPREREG
			WHERE ep.idposreg = ".$IDPOSREG." 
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
			WHERE ep.idposreg = ".$IDPOSREG." 
			ORDER BY ep.ordenpregunta";
			
			$rsPreguntasPostulante = $this->getDb()->Execute($sqlPreguntasPostulante);
			while (!$rsPreguntasPostulante->EOF) {
				$resultPreguntasPostulante[ ] = $rsPreguntasPostulante->fields;
				$rsPreguntasPostulante->MoveNext();
			}
			
			$this->getSmarty()->assign( "lista_preguntas_postulante", $resultPreguntasPostulante);	
			$this->getSmarty()->assign( "lista_examen_postulante", $resultExamenPostulante);	
			$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
		}
		else
			$this->getSmarty()->assign("usuario_logueado", "N");

        echo $retorna;
    }
	
	public function getResumenRegPreVice($tipElec = '') {
		$_result = array( );
		$sql = "SELECT TDESC_REGION, ABOG_ASIGNADAS AS ASIGNADAS, 
				ABOG_SINOBS AS SINOBS, ABOG_PROCESADAS AS PROCESADAS, ABOG_PENDIENTES AS PENDIENTES 
				FROM RESUMEN_ABOG";
		$rs = $this->getDb()->Execute($sql);
		while (!$rs->EOF) {
			$_result[ ] = $rs->fields;
            $rs->MoveNext();
		}
		$this->getSmarty()->assign("_resumen_regional", $_result);
	}
	
}