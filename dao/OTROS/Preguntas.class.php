<?php
require_once 'resumen_detalle_otros.class.php';

class Preguntas extends core {

    public function getResumenRev($tipElec = '') {
        $sql = "SELECT * FROM RESUMEN_OTROS";
        

        $rs = $this->getDb()->Execute($sql);
				$objResumen = new resumen_detalle_otros();
        $objResumenDetalle_Otros = new resumen_detalle_otros();
		
        if (!$rs->EOF) {
            $otros_tot_asignadas = @($rs->fields['OTROS_ASIGNADAS']);
			$this->getSmarty()->assign("_otros_asignadas", number_format($otros_tot_asignadas));
			
            #actas sin observacion
            $otros_total_sin_observacion = @($rs->fields['OTROS_SINOBS']);
            $this->getSmarty()->assign("_otros_sin_observadas", number_format($otros_total_sin_observacion));

								if ( $otros_tot_asignadas == 0) {
									$this->getSmarty()->assign("_otros_por_sin_observadas",number_format(round(0.00,2),2));
								}
								else
								{
									$this->getSmarty()->assign("_otros_por_sin_observadas", number_format(round(($otros_total_sin_observacion / $otros_tot_asignadas) * 100, 2), 2));
								 }
								
								if ( $otros_tot_asignadas == 0) {
									$objResumenDetalle_Otros->setPorcContabilizado(number_format(round(0.00,2),2));
								}
								 else
								{
									$objResumenDetalle_Otros->setPorcContabilizado(number_format(round(($otros_total_sin_observacion / $otros_tot_asignadas) * 100, 2), 2));
								}

            $otros_tot_procesadas = @($rs->fields['OTROS_PROCESADAS']);
            $this->getSmarty()->assign("_otros_procesadas", number_format($otros_tot_procesadas));
            #total_pendientes
            $otros_total_pendientes = @($rs->fields['OTROS_PENDIENTES']);
            $this->getSmarty()->assign("_otros_pendientes", number_format($otros_total_pendientes));
            $objResumenDetalle_Otros->setAsignadas($otros_tot_asignadas);
			
            $objResumenDetalle_Otros->setSinobs($otros_total_sin_observacion);
			#total procesadas
            $otros_total_procesadas = @($rs->fields['OTROS_PROCESADAS']);
			
            $objResumenDetalle_Otros->setProcesadas($otros_total_procesadas);
			$objResumenDetalle_Otros->setPendientes($otros_total_pendientes);
			
            #Total de habiles
            $otros_totHabiles = @($rs->fields['OTROS_HABILES']);
			$objResumenDetalle_Otros->setHabiles($otros_totHabiles);
			#Total Votaron
            $otros_totVotaron = @($rs->fields['OTROS_VOTARON']);
			$objResumenDetalle_Otros->setVotaron($otros_totVotaron);
			
			$this->getSmarty()->assign("_otros_habiles", number_format($objResumenDetalle_Otros->getHabiles()));
			$this->getSmarty()->assign("_otros_votaron", number_format($objResumenDetalle_Otros->getVotaron()));
			$this->getSmarty()->assign("_otros_porc_participacion_ciudadana", $objResumenDetalle_Otros->getPorcPartCiud());
			$this->getSmarty()->assign("_otros_porc_ausentismo_", $objResumenDetalle_Otros->getPorcAusentismo());
			
			$sql = "SELECT * FROM RESUMEN_OTROS_TOTAL";
			$rsParticipacionOtrosTotal = $this->getDb()->Execute($sql);
			
            #Total de habiles
            $totHabiles = @($rsParticipacionOtrosTotal->fields['TOT_ELECTORES_HABILES']);
            $objResumen->setHabiles($totHabiles);
            #Total Votaron
            $totVotaron = @($rsParticipacionOtrosTotal->fields['TOT_CIUDADANOS_VOTARON']);
            $objResumen->setVotaron($totVotaron);
            
        }
        unset($rs);
					
        $sql = "SELECT A1.ACTAS_COMPUTADAS,
                       A1.PORC AS PORC_COMPU,
                       A2.ACTAS_OBSERVADAS,
                       A2.PORC As PORC_OBSER
               FROM (SELECT SUM(DU.CONT_NORMAL + DU.IMPUGNADA + DU.CONT_ANULADA +
                    DU.MESAS_NO_INST) AS ACTAS_COMPUTADAS,
                    SUM(MESAS_HABILES) AS MESAS_HABILES,
                    TO_CHAR(ROUND((SUM(DU.CONT_NORMAL + DU.IMPUGNADA +
                                  DU.CONT_ANULADA + DU.MESAS_NO_INST) /
                             SUM(MESAS_HABILES)) * 100, 2),'999.99') AS PORC
                FROM DETALLE_UBIGEO_OTROS DU WHERE TELECCION='%s') A1,
                (SELECT SUM(DU.ERROR_MAT + DU.ILEGIBLE + DU.Otras_Obs + DU.Sin_Datos + DU.INCOMPLETA + DU.SIN_FIRMA +  DU.IMPUGNADA +  DU.SOL_NULIDAD  +  DU.EXTRAVIADA ) AS ACTAS_OBSERVADAS,
               SUM(MESAS_HABILES) AS MESAS_HABILES,
               TO_CHAR(ROUND((SUM(DU.ERROR_MAT + DU.ILEGIBLE + DU.Otras_Obs + DU.Sin_Datos + DU.INCOMPLETA + DU.SIN_FIRMA + DU.IMPUGNADA +  DU.SOL_NULIDAD +  DU.EXTRAVIADA ) /
                             SUM(MESAS_HABILES)) * 100, 2),'999.99') AS PORC
          FROM DETALLE_UBIGEO_OTROS DU WHERE DU.TELECCION = '%s') A2";

		$filElec = "O";
		$sqlPV = sprintf($sql,$filElec,$filElec);
		$rs = $this->getDb()->Execute($sqlPV);
		if (!$rs->EOF) {
            $objResumenDetalle_Otros->setComputadas($rs->fields['ACTAS_COMPUTADAS']);
			$objResumenDetalle_Otros->setObservadas($rs->fields['ACTAS_OBSERVADAS']);
			
        }
		unset($rs);
		
        
        #smarty
        /* Se aplica number_format en esta parte debido hay que especificarlo explicitamente al smarty */
		$this->getSmarty()->assign("_otros_observadas", number_format($objResumenDetalle_Otros->getObservadas()));
		$this->getSmarty()->assign("_otros_por_procesadas", $objResumenDetalle_Otros->getPorcProcesado());
		$this->getSmarty()->assign("_otros_por_pendiente", number_format($objResumenDetalle_Otros->getPorcPendiente(), 2));
        $this->getSmarty()->assign("_habiles", number_format($objResumen->getHabiles()));
        $this->getSmarty()->assign("_votaron", number_format($objResumen->getVotaron()));
        $this->getSmarty()->assign("_porc_participacion_ciudadana", $objResumen->getPorcPartCiud());
        $this->getSmarty()->assign("_porc_ausentismo_", $objResumen->getPorcAusentismo());
        
		$this->getSmarty()->assign("_otros_por_observadas", $objResumenDetalle_Otros->getPrcobs());

        
        return $objResumen;
    }
	
	public function getResumenRegPreVice($tipElec = '') {
		$_result = array( );
		$sql = "SELECT TDESC_REGION, OTROS_ASIGNADAS AS ASIGNADAS, 
				OTROS_SINOBS AS SINOBS, OTROS_PROCESADAS AS PROCESADAS, OTROS_PENDIENTES AS PENDIENTES 
				FROM RESUMEN_OTROS";
		$rs = $this->getDb()->Execute($sql);
		while (!$rs->EOF) {
			$_result[ ] = $rs->fields;
            $rs->MoveNext();
		}
		$this->getSmarty()->assign("_resumen_regional", $_result);
	}
	
}