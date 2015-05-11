<?php
require_once 'resumen_detalle_otros.class.php';

class Preguntas extends core {

	public function registrarPregunta($params) {
		
		$pregunta = str_replace("$"," ",$params["pregunta"]);
		
		$sqlInsert = "INSERT INTO PREGUNTAS(IDPREREG, ORDENPREGUNTA, NOMBREPREGUNTA, FECHAREGISTRO, IDUSUARIO, IDEXATIPO, ACTIVO, CANTIDADOPCIONES) 
					  select NVL(MAX(idprereg)+1,1),1,'".$pregunta."',SYSDATE,1,1,1,0 from PREGUNTAS";

		$this->getDb()->Execute($sqlInsert);
	}

	public function actualizarPregunta($params) {
		$idpregunta = $params["idpregunta"];
		$pregunta = str_replace("$"," ",$params["pregunta"]);
		
		$sqlUpdate = "UPDATE PREGUNTAS SET NOMBREPREGUNTA = '".$pregunta."' WHERE idPreReg = ".$idpregunta;
		$this->getDb()->Execute($sqlUpdate);
	}
	
	public function eliminarPregunta($params) {
		$idpregunta = $params["idpregunta"];
		
		$sqlDelete = "DELETE FROM PREGUNTAS WHERE idPreReg = ".$idpregunta;
		$this->getDb()->Execute($sqlDelete);
		
		$sqlDelete = "DELETE FROM OPCIONESRPTA WHERE idPreReg = ".$idpregunta;
		$this->getDb()->Execute($sqlDelete);
	}	

	public function getPreguntas($params) {

		
	
		$NombreBoton = $params["NombreBoton"];
		$hdnBloquePregunta = $params["hdnBloquePregunta"];
		$hdnPos = $params["hdnPos"];
		
		$sqlPreguntas =
			"SELECT IDPREREG, ORDENPREGUNTA, NOMBREPREGUNTA, FECHAREGISTRO, IDUSUARIO, IDEXATIPO, ACTIVO, CANTIDADOPCIONES 
			FROM Preguntas 
			ORDER BY IDPREREG";
			
		$rsPreguntas = $this->getDb()->Execute($sqlPreguntas);
		while (!$rsPreguntas->EOF) {
			$resultPreguntas[ ] = $rsPreguntas->fields;
			$rsPreguntas->MoveNext();
		}
	
		$this->getSmarty()->assign( "_preguntas", $resultPreguntas);
		
		$retorna = $this->getSmarty()->fetch( "OTROS/registro_preguntas.tpl", $cache_id );
		echo $retorna;
	}

	public function getListaPreguntas($params) {

		$sqlPreguntas =
			"SELECT IDPREREG, ORDENPREGUNTA, NOMBREPREGUNTA, FECHAREGISTRO, IDUSUARIO, IDEXATIPO, ACTIVO, CANTIDADOPCIONES 
			FROM Preguntas 
			ORDER BY IDPREREG";
			
		$rsPreguntas = $this->getDb()->Execute($sqlPreguntas);
		while (!$rsPreguntas->EOF) {
			$resultPreguntas[ ] = $rsPreguntas->fields;
			$rsPreguntas->MoveNext();
		}
	
		
		$this->getSmarty()->assign( "_preguntas", $resultPreguntas);
		$retorna = $this->getSmarty()->fetch( "OTROS/preguntas_combo.tpl", $cache_id );
		echo $retorna;
		
	}	
	
}