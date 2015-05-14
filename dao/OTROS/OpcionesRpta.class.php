<?php

require_once ("Preguntas.class.php");

class OpcionesRpta extends core
{



	public function registrarRespuesta($params) {
		
		$respuesta = str_replace("$"," ",$params["respuesta"]);
		$idpregunta = $params["idpregunta"];
		$respuestacorrecta = $params["respuestacorrecta"];
		$numeroordenrespuesta = $params["numeroordenrespuesta"];
		
		$sqlInsert = "INSERT INTO OPCIONESRPTA(IDOPCREG, IDPREREG, NUMEROORDENRESPUESTA, NOMBRERESPUESTA, IDEXATIPO, ACTIVO, RESPUESTACORRECTA) 
					  select NVL(MAX(idopcreg)+1,1),".$idpregunta.",".$numeroordenrespuesta.",'".$respuesta."',1,1,".$respuestacorrecta." from OPCIONESRPTA";

		$this->getDb()->Execute($sqlInsert);
		
		$this->ActualizarCantidadOpcionesxPregunta($idpregunta);
	}

	public function ActualizarCantidadOpcionesxPregunta($idpregunta) {
		//Actualizar cantidad de opciones por pregunta
		$sqlUpdate = "UPDATE PREGUNTAS SET CANTIDADOPCIONES = (SELECT COUNT(*) FROM OPCIONESRPTA WHERE IDPREREG=".$idpregunta." AND ACTIVO=1) WHERE idPreReg = ".$idpregunta;
		$this->getDb()->Execute($sqlUpdate);
	}
	
	public function ValidarUnaRespuestaCorrectaxPregunta($params) {

		
		$sqlValidarUnaRespuestaCorrecta =
			"SELECT COUNT(*) 
			FROM OPCIONESRPTA 
			WHERE RESPUESTACORRECTA = 1 AND IDPREREG = ".$params["idpregunta"]." ";
		
		$rsValidarUnaRespuestaCorrecta = $this->getDb()->Execute($sqlValidarUnaRespuestaCorrecta);
		if ($rsValidarUnaRespuestaCorrecta->RecordCount() == 1) 
		{
			$unarespuestacorrecta = "S";
			echo "unarespuestacorrecta_".$unarespuestacorrecta;
			return;
		}
	}
	
	public function actualizarRespuesta($params) {
	
		$this->ValidarUnaRespuestaCorrectaxPregunta($params["idpregunta"]);
	
		$idpregunta = $params["idpregunta"];
		$idrespuesta = $params["idrespuesta"];
		$numeroordenrespuesta = $params["numeroordenrespuesta"];
		$respuestacorrecta = $params["respuestacorrecta"];
		$respuesta = str_replace("$"," ",$params["respuesta"]);

		// poner todos a cero respuesta correcta por pregunta
		$sqlUpdate = "UPDATE OPCIONESRPTA SET 
						RESPUESTACORRECTA = 0 
					WHERE idPreReg = ".$idpregunta;
		
		// asginar respuesta correcta
		$this->getDb()->Execute($sqlUpdate);
		
		$sqlUpdate = "UPDATE OPCIONESRPTA SET 
						NOMBRERESPUESTA = '".$respuesta."', 
						NUMEROORDENRESPUESTA = ".$numeroordenrespuesta.",
						RESPUESTACORRECTA = ".$respuestacorrecta."
					WHERE idOpcReg = ".$idrespuesta;
		
		
		$this->getDb()->Execute($sqlUpdate);
	}
	
	public function eliminarRespuesta($params) {
		$idrespuesta = $params["idrespuesta"];
				
		$sqlDelete = "DELETE FROM OPCIONESRPTA WHERE idOpcReg = ".$idrespuesta;
		$this->getDb()->Execute($sqlDelete);
		
		$idpregunta = $params["idpregunta"];
		$this->ActualizarCantidadOpcionesxPregunta($idpregunta);
	}	

	public function getRespuestasxPregunta($params) {

		
		$retorna = $this->getSmarty()->fetch( "OTROS/registro_respuestas.tpl", $cache_id );
		echo $retorna;
	}
	
	public function getRespuestasxPreguntaDetalle($params) {

		
		$idpregunta = $params["idpregunta"];
		
		
		
		//if ($idpregunta!="") {
		$sqlRespuestas =
			"SELECT IDOPCREG, IDPREREG, NUMEROORDENRESPUESTA, NOMBRERESPUESTA, IDEXATIPO, ACTIVO, RESPUESTACORRECTA 
			FROM OPCIONESRPTA ";
			if ($idpregunta!="")
				$sqlRespuestas .= "WHERE IDPREREG = ".$idpregunta." ";
			$sqlRespuestas .= "ORDER BY NUMEROORDENRESPUESTA, NOMBRERESPUESTA";
		
		$rsRespuestas = $this->getDb()->Execute($sqlRespuestas);
		while (!$rsRespuestas->EOF) {
			$resultRespuestas[ ] = $rsRespuestas->fields;
			$rsRespuestas->MoveNext();
		}
		//}
		$this->getSmarty()->assign( "_respuestas", $resultRespuestas);
				
		$retorna = $this->getSmarty()->fetch( "OTROS/registro_respuestas_detalle.tpl", $cache_id );
		echo $retorna;
	}

}

?>