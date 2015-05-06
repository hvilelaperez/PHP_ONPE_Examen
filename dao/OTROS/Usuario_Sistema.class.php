<?php

class UsuarioSistema extends core {


	public function Loguear($params) {
	echo 11;
        //$sql = "SELECT * FROM Usuario_Sistema WHERE Cup='".$params['cup']."' AND Dni='".$params['dni']."' AND PassUsuario='".$params['contrasena']."'";
        //$rs = $this->getDb()->Execute($sql);

		
		
		//$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
        //echo $retorna;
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