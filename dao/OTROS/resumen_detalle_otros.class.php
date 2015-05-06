<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Resumen
 *
 * @author dcajavilca
 */
class resumen_detalle_otros {

    var $asignadas;
    var $sinobs;
    var $pendientes;
    var $habiles;
    var $votaron;
    var $total_alcaldes_consulta;
    var $total_regidores_consulta;
    var $total_alcaldes_revocados;
    var $total_regidores_revocados;
    var $con_consulta;
    var $con_revocados;
    var $procesadas;
    var $computadas;
    var $observadas;
    var $prcComp;
    var $prcObs;
    var $numDec = 2;
    var $PorcContabilizado;

    function getPrccomp() {
        $porccomputadas = 100 * $this->computadas / (($this->asignadas == 0) ? 1 : $this->asignadas);
        return number_format($porccomputadas, $this->numDec);
    }

    function getPrcobs() {
        $porcobservado = 100 * $this->observadas / (($this->asignadas == 0) ? 1 : $this->asignadas);
        return number_format($porcobservado, $this->numDec);
    }

    function getComputadas() {
        return $this->computadas;
    }

    function setComputadas($computadas) {
        $this->computadas = $computadas;
    }

    function getObservadas() {
        return $this->observadas;
    }

    function setObservadas($observadas) {
        $this->observadas = $observadas;
    }

    function getPorcProcesado() {
        $porcprocesado = 100 * $this->procesadas / (($this->asignadas == 0) ? 1 : $this->asignadas);
        return number_format($porcprocesado, $this->numDec);
    }

    function getPorcPendiente() {
        $porcPendiente = (100 - $this->getPorcProcesado());
        return number_format($porcPendiente, $this->numDec);
    }

    function setPorcContabilizado($PorcContabilizado) {
        $this->PorcContabilizado = $PorcContabilizado;
    }

    function getPorcContabilizado() {
        return $this->PorcContabilizado;
    }

    function getPorcPartCiud() {
        if ($this->habiles == "0") {
            return number_format(0, $this->numDec);
        }
        @$porcPartCiud = 100 * $this->votaron / $this->habiles;
        return number_format($porcPartCiud, $this->numDec);
    }

    function getPorcAusentismo() {
        if ($this->habiles == "0") {
            return number_format(0, $this->numDec);
        }
        @$porcAusentismo = 100 * ($this->habiles - $this->votaron) / $this->habiles;
        return number_format($porcAusentismo, $this->numDec);
    }

    function getPorcAutoridadesRev() {
        $porcAutoridadesRev = 100 * ($this->total_alcaldes_revocados + $this->total_regidores_revocados) / ((($this->total_alcaldes_consulta + $this->total_regidores_consulta) == 0) ? 1 : ($this->total_alcaldes_consulta + $this->total_regidores_consulta));
        return number_format($porcAutoridadesRev, $this->numDec);
    }

    function getPorcAutoridadesNoRev() {
        $porcAutoridadesNoRev = 100 * ($this->total_regidores_consulta + $this->total_alcaldes_consulta - $this->total_regidores_revocados - $this->total_alcaldes_revocados) / ((($this->total_alcaldes_consulta + $this->total_regidores_consulta) == 0) ? 1 : ($this->total_alcaldes_consulta + $this->total_regidores_consulta));
        return number_format($porcAutoridadesNoRev, $this->numDec);
    }

    function getPorcAlcalRev() {
        $porcAlcRev = 100 * $this->total_alcaldes_revocados / (($this->total_alcaldes_consulta == 0) ? 1 : $this->total_alcaldes_consulta);
        return number_format($porcAlcRev, $this->numDec);
    }

    function getPorcAlcalNoRev() {
        $porcAlcNoRev = 100 * ($this->total_alcaldes_consulta - $this->total_alcaldes_revocados) / (($this->total_alcaldes_consulta == 0) ? 1 : $this->total_alcaldes_consulta);
        return number_format($porcAlcNoRev, $this->numDec);
    }
    
    function getPorcSinObs() {
        return number_format( round( ($this->sinobs / $this->asignadas) * 100, 2 ), $this->numDec );
    }

    function getPorcRegidRev() {
        $porcRegRev = 100 * $this->total_regidores_revocados / (($this->total_regidores_consulta == 0) ? 1 : $this->total_regidores_consulta);
        return number_format($porcRegRev, $this->numDec);
    }

    function getPorcRegidNoRev() {
        $porcRegNoRev = 100 * ($this->total_regidores_consulta - $this->total_regidores_revocados) / (($this->total_regidores_consulta == 0) ? 1 : $this->total_regidores_consulta);
        return number_format($porcRegNoRev, $this->numDec);
    }

    function getPorcConcRev() {
        $porcConcRev = 100 * $this->con_revocados / (($this->con_consulta == 0) ? 1 : $this->con_consulta);
        return number_format($porcConcRev, $this->numDec);
    }

    function getPorcConcNoRev() {
        $porcConcNoRev = 100 * ($this->con_consulta - $this->con_revocados) / (($this->con_consulta == 0) ? 1 : $this->con_consulta);
        return number_format($porcConcNoRev, $this->numDec);
    }

    function getAsignadas() {
        return $this->asignadas;
    }

    function setAsignadas($asignadas) {
        $this->asignadas = $asignadas;
    }

    function getSinobs() {
        return $this->sinobs;
    }

    function setSinobs($sinobs) {
        $this->sinobs = $sinobs;
    }

    function getProcesadas() {
        return $this->procesadas;
    }

    function setProcesadas($procesadas) {
        $this->procesadas = $procesadas;
    }

    function getPendientes() {
        return $this->pendientes;
    }

    function setPendientes($pendientes) {
        $this->pendientes = $pendientes;
    }

    function getHabiles() {
        return $this->habiles;
    }

    function setHabiles($habiles) {
        $this->habiles = $habiles;
    }

    function getVotaron() {
        return $this->votaron;
    }

    function setVotaron($votaron) {
        $this->votaron = $votaron;
    }

    function getTotal_alcaldes_consulta() {
        return $this->total_alcaldes_consulta;
    }

    function setTotal_alcaldes_consulta($total_alcaldes_consulta) {
        $this->total_alcaldes_consulta = $total_alcaldes_consulta;
    }

    function getTotal_regidores_consulta() {
        return $this->total_regidores_consulta;
    }

    function setTotal_regidores_consulta($total_regidores_consulta) {
        $this->total_regidores_consulta = $total_regidores_consulta;
    }

    function getTotal_alcaldes_revocados() {
        return $this->total_alcaldes_revocados;
    }

    function setTotal_alcaldes_revocados($total_alcaldes_revocados) {
        $this->total_alcaldes_revocados = $total_alcaldes_revocados;
    }

    function getTotal_regidores_revocados() {
        return $this->total_regidores_revocados;
    }

    function setTotal_regidores_revocados($total_regidores_revocados) {
        $this->total_regidores_revocados = $total_regidores_revocados;
    }

    function getCon_consulta() {
        return $this->con_consulta;
    }

    function setCon_consulta($con_consulta) {
        $this->con_consulta = $con_consulta;
    }

    function getCon_revocados() {
        return $this->con_revocados;
    }

    function setCon_revocados($con_revocados) {
        $this->con_revocados = $con_revocados;
    }

}

?>
