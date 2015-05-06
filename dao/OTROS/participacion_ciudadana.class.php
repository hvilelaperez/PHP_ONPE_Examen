<?php
require_once 'participacion_ciudadana_detalle.class.php';

class participacion_ciudadana extends core {
    #Participacion ciudadana de revocatorias

    public function getPartCiud($tipoCobertura = '',$ubigeo = '') {
        $objPartCiud = new participacion_ciudadana_detalle();

		if ($tipoCobertura == "Total")
			$sql = "SELECT  SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
							SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
					FROM PARTI_UBIGEO_NACIONAL_OTROS";
        elseif ($tipoCobertura == "Nacional")
		{
			if ($ubigeo == "Todos")
				$sql = "SELECT  SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
						FROM PARTI_UBIGEO_NACIONAL_OTROS ";			
			elseif (substr($ubigeo,2,4) == "0000")
				$sql = "SELECT  UBIGEO_DEPARTAMENTO,  
								SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
						FROM PARTI_UBIGEO_NACIONAL_OTROS 
						WHERE UBIGEO_DEPARTAMENTO = '$ubigeo' 
						GROUP BY UBIGEO_DEPARTAMENTO ";
			elseif (substr($ubigeo,4,2) == "00")
				$sql = "SELECT  UBIGEO_DEPARTAMENTO, UBIGEO_PROVINCIA, 
								SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
						FROM PARTI_UBIGEO_NACIONAL_OTROS 
						WHERE UBIGEO_PROVINCIA = '$ubigeo' 
						GROUP BY UBIGEO_DEPARTAMENTO, UBIGEO_PROVINCIA ";
			elseif (substr($ubigeo,4,2) <> "00")
				$sql = "SELECT * FROM PARTI_UBIGEO_NACIONAL_OTROS WHERE UBIGEO_DISTRITO = '$ubigeo'";
		}
		elseif ($tipoCobertura == "Extranjero")
		{
			$sql = "SELECT * FROM PARTI_UBIGEO_EXTRANJERO_MUNI ";
		}
		
		
        $rs = $this->getDb()->Execute($sql);
        $dist_votaron = 0;
        $dist_habiles = 0;
        if (!$rs->EOF) {

			$dist_votaron = @($rs->fields['TOT_CIUDADANOS_VOTARON']);
            $dist_habiles = @($rs->fields['TOT_ELECTORES_HABILES']);
            
            $objPartCiud->setPart_total($dist_votaron);
            $objPartCiud->setTot_habiles($dist_habiles);
        }
        $totalAsistentes = $dist_votaron;
        $totalAusente = $objPartCiud->getAuse_total();
        $total_habiles = $objPartCiud->getTot_habiles();
        
        #asignamos al smarty
        $this->getSmarty()->assign("_part_total_", number_format($totalAsistentes));
        $this->getSmarty()->assign("_part_total_porc_", $objPartCiud->getPorc_part_total());
        $this->getSmarty()->assign("_total_ausente_", number_format($totalAusente));
        $this->getSmarty()->assign("_total_ausente_por", $objPartCiud->getPorc_ause_total());
        $this->getSmarty()->assign("_dist_votaron", $dist_votaron);
        $this->getSmarty()->assign("_dist_habiles", $dist_habiles);
        $this->getSmarty()->assign("_total_habiles", number_format($total_habiles));

    }
	
	// Sirve para mostrar el listado de detalle de ubigeo por ubigeo padre
	public function getPartCiudDetalle($tipoCobertura = '',$ubigeo = '') {
		$_resultado = array();
		if ($tipoCobertura == "Nacional")
		{
			if ($ubigeo == "Todos")
				$sql = "SELECT  UBIGEO_DEPARTAMENTO, DEPARTAMENTO,  
								SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
						FROM PARTI_UBIGEO_NACIONAL_OTROS 
						GROUP BY UBIGEO_DEPARTAMENTO, DEPARTAMENTO
						ORDER BY DEPARTAMENTO ";
			elseif (substr($ubigeo,2,4) == "0000")
				$sql = "SELECT  UBIGEO_PROVINCIA, PROVINCIA, 
								SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES 
						FROM PARTI_UBIGEO_NACIONAL_OTROS 
						WHERE UBIGEO_DEPARTAMENTO = '$ubigeo' 
						GROUP BY UBIGEO_PROVINCIA, PROVINCIA
						ORDER BY PROVINCIA ";
			elseif (substr($ubigeo,4,2) == "00")
				$sql = "SELECT UBIGEO_DISTRITO, DISTRITO, 
								SUM(TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
								SUM(TOT_ELECTORES_HABILES) AS TOT_ELECTORES_HABILES  
						FROM PARTI_UBIGEO_NACIONAL_OTROS 
						WHERE UBIGEO_PROVINCIA = '$ubigeo' 
						GROUP BY UBIGEO_DISTRITO, DISTRITO 
						ORDER BY DISTRITO ";
		}
		elseif ($tipoCobertura == "Extranjero")
		{
			$sql = "SELECT * FROM PARTI_UBIGEO_EXTRANJERO_REG ";
		}
        
        $rs = $this->getDb()->Execute($sql);
        while (!$rs->EOF) {
			$_resultado[] = $rs->fields;
			$rs->MoveNext();
        }
        
        
        #asignamos al smarty
		$this->getSmarty()->assign("_resultado", $_resultado);
		$this->getSmarty()->assign("_ubigeo", $_ubigeo);
        
	}

}

?>