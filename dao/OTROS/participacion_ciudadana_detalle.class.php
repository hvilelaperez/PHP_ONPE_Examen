<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of ParticipacionCiudadana
 *
 * @author dcajavilca
 */
class participacion_ciudadana_detalle extends core {

    var $part_total;
    var $tot_habiles;
    var $ause_total;
    var $porc_part_total;
    var $porc_ause_total;
    var $numDec = 2;

    function setPart_total($part_total) {
        $this->part_total = $part_total;
    }

    function getPart_total() {
        return $this->part_total;
    }

    function setTot_habiles($tot_habiles) {
        $this->tot_habiles = $tot_habiles;
    }

    function getTot_habiles() {
        return $this->tot_habiles;
    }

    function getAuse_total() {
        $this->ause_total = $this->tot_habiles - $this->part_total;
        return $this->ause_total;
    }

    function getPorc_part_total() {
        $this->tot_habiles == null;
        if ($this->tot_habiles == 0 || $this->tot_habiles == null) {
            return number_format(0, $this->numDec);
        }
        $this->porc_part_total = ($this->part_total / $this->tot_habiles) * 100;
        return number_format($this->porc_part_total, $this->numDec);
    }

    function getPorc_ause_total() {
        $this->ause_total = $this->tot_habiles - $this->part_total;
        $this->porc_ause_total = @($this->ause_total / $this->tot_habiles) * 100;
        return number_format($this->porc_ause_total, $this->numDec);
    }

    function getParticipacionCiudadanaDistrito($filtro) {
        $_result = array();

        $sql = "SELECT CCODI_UBIGEO, TDESC_UBIGEO, TOT_CIUDADANOS_VOTARON, TOT_ELECTORES_HABILES,
				TOT_ELECTORES_HABILES-TOT_CIUDADANOS_VOTARON AS TOT_CIUDADANOS_AUSENTES,
			    ROUND(TOT_CIUDADANOS_VOTARON/TOT_ELECTORES_HABILES*100,2) AS PORCENTAJE_CIUDADANOS_VOTARON,
			    ROUND(((TOT_ELECTORES_HABILES-TOT_CIUDADANOS_VOTARON)/TOT_ELECTORES_HABILES*100),2) AS 
				PORCENTAJE_CIUDADANOS_AUSENTES
				FROM PART_CIUD_DISTRITO ";

        if (!empty($filtro))
            $sql.= "WHERE CCODI_UBIGEO = '" . $filtro . "' ";

        $sql.= "ORDER BY TDESC_UBIGEO ";

        $rs = $this->getDb()->Execute($sql);
        if (!$rs->EOF) {
            $rs = $this->getDb()->Execute($sql);
            while (!$rs->EOF) {
                $_result[] = $rs->fields;
                $rs->MoveNext();
            }

            // La validacion es para participacion ciudadana distrito.tpl
            if (!empty($filtro)) {
                $totalAsistentesPorcentaje = $_result[0]["PORCENTAJE_CIUDADANOS_VOTARON"];
                $totalAusentePorcentaje = $_result[0]["PORCENTAJE_CIUDADANOS_AUSENTES"];
                $dist_votaron = $_result[0]["TOT_CIUDADANOS_VOTARON"];
                $this->getSmarty()->assign("_desc_ubigeo", $_result[0]["TDESC_UBIGEO"]);
                $this->getSmarty()->assign("_part_total_porc_", $totalAsistentesPorcentaje);
                $this->getSmarty()->assign("_total_ausente_por", $totalAusentePorcentaje);
                $this->getSmarty()->assign("_dist_votaron", $dist_votaron);
            }
            else
                $this->getSmarty()->assign("_participacion_ciudadana_distrito", $_result);
        }
    }

}

?>
