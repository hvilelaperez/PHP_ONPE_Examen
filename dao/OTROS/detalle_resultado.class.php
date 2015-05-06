<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of DetalleResultado
 *
 * @author dcajavilca
 */
class detalle_Resultado {

    //put your code here
    var $codi_ubigeo;
    var $contabiliza;
    var $cont_normal;
    var $impugnada;
    var $error_mat;
    var $sol_nulidad;
    var $ilegible;
    var $pendiente;
    var $otras_obs;
    var $sin_datos;
    var $cont_anulada;
    var $por_procesar;
    var $porc_por_procesar;
    var $a_instalar;
    var $mesas_no_inst;
    var $fusionadas;
    var $ntotal_auto;
    var $mesas_habiles;
    var $tot_ciudadanos_votaron;
    var $electores_habil;
    var $electores_habil_50;
    var $procesadas;
    var $porcProcsdas;
    var $porcAvance;
    var $computadas;
    var $observadas;
    var $mesa_por_informar;
    var $imcompleta;
    var $sin_firma;
    var $extraviada;
    var $numDec = 2;
    var $totMesas = 0;
    var $totMesa_instalada = 0;

    public function getExtraviada() {
        return $this->extraviada;
    }

    public function setExtraviada($extraviada) {
        $this->extraviada = $extraviada;
    }

    public function getIncompleta() {
        return $this->imcompleta;
    }

    public function setIncompleta($imcompleta) {
        $this->imcompleta = $imcompleta;
    }

    public function getSin_firma() {
        return $this->sin_firma;
    }

    public function setSin_firma($sin_firma) {
        $this->sin_firma = $sin_firma;
    }

    public function getTotMesa_instalada() {
        $this->totMesa_instalada = @($this->getProcesadas() - $this->getMesas_no_inst());
        return $this->totMesa_instalada;
    }

    public function getComputadas() {
        $this->computadas = $this->cont_normal + $this->impugnada + $this->cont_anulada + $this->mesas_no_inst;
        return number_format($this->computadas, $numDec);
    }

    public function getTotmesas() {
        $this->totMesas = @($this->getMesa_por_informar() + $this->getMesas_no_inst() + $_mesas_insta);
        return $this->totMesas;
    }

    public function setComputadas($computadas) {
        $this->computadas = $computadas;
    }

    public function getObservadas() {
        $this->observadas = $this->impugnada + $this->error_mat + $this->sol_nulidad + $this->otras_obs + $this->ilegible + $this->sin_datos + $this->extraviada + $this->imcompleta + $this->sin_firma;
        return number_format($this->observadas, $numDec);
    }

    public function setObservadas($observadas) {
        $this->observadas = $observadas;
    }

    public function getPorcAvance() {
        if ($this->a_instalar != 0) {
            $this->porcAvance = ($this->cont_normal + $this->impugnada + $this->cont_anulada + $this->mesas_no_inst) * 100 / ($this->a_instalar);
        } else {
            $this->porcAvance = 0;
        }

        return number_format($this->porcAvance, $this->numDec);
    }

    public function setPorcAvance($porcAvance) {
        $this->porcAvance = $porcAvance;
    }

    public function getMesa_por_informar() {
        $this->mesa_por_informar = @( $this->getPor_procesar() + $this->getExtraviada());
        return $this->mesa_por_informar;
    }

    public function getPorc_por_procesar() {
        $this->porc_por_procesar = @($this->por_procesar / ($this->por_procesar + $this->getProcesadas()) * 100);
        return round($this->porc_por_procesar, 2);
    }

    public function setPorc_por_procesar($porc_por_procesar) {
        $this->porc_por_procesar = $porc_por_procesar;
    }

    public function getProcesadas() {
        return $this->procesadas;
    }

    public function setProcesadas($procesadas) {
        $this->procesadas = $procesadas;
    }

    public function getPorcProcsdas() {
        $this->porcProcsdas = @($this->getProcesadas() / ($this->por_procesar + $this->getProcesadas())) * 100;
        return number_format($this->porcProcsdas, $this->numDec, '.', ',');
    }

    public function setPorcProcsdas($porcProcsdas) {
        $this->porcProcsdas = $porcProcsdas;
    }

    public function getCodi_ubigeo() {
        return $this->codi_ubigeo;
    }

    public function setCodi_ubigeo($codi_ubigeo) {
        $this->codi_ubigeo = $codi_ubigeo;
    }

    public function getContabiliza() {
        return $this->contabiliza;
    }

    public function setContabiliza($contabiliza) {
        $this->contabiliza = $contabiliza;
    }

    public function getCont_normal() {
        return $this->cont_normal;
    }

    public function setCont_normal($cont_normal) {
        $this->cont_normal = $cont_normal;
    }

    public function getImpugnada() {
        return $this->impugnada;
    }

    public function setImpugnada($impugnada) {
        $this->impugnada = $impugnada;
    }

    public function getError_mat() {
        return $this->error_mat;
    }

    public function setError_mat($error_mat) {
        $this->error_mat = $error_mat;
    }

    public function getSol_nulidad() {
        return $this->sol_nulidad;
    }

    public function setSol_nulidad($sol_nulidad) {
        $this->sol_nulidad = $sol_nulidad;
    }

    public function getIlegible() {
        return $this->ilegible;
    }

    public function setIlegible($ilegible) {
        $this->ilegible = $ilegible;
    }

    public function getPendiente() {
        return $this->pendiente;
    }

    public function setPendiente($pendiente) {
        $this->pendiente = $pendiente;
    }

    public function getOtras_obs() {
        return $this->otras_obs;
    }

    public function setOtras_obs($otras_obs) {
        $this->otras_obs = $otras_obs;
    }

    public function getSin_datos() {
        return $this->sin_datos;
    }

    public function setSin_datos($sin_datos) {
        $this->sin_datos = $sin_datos;
    }

    public function getCont_anulada() {
        return $this->cont_anulada;
    }

    public function setCont_anulada($cont_anulada) {
        $this->cont_anulada = $cont_anulada;
    }

    public function getPor_procesar() {
        return $this->por_procesar;
    }

    public function setPor_procesar($por_procesar) {
        $this->por_procesar = $por_procesar;
    }

    public function getA_instalar() {
        return $this->a_instalar;
    }

    public function setA_instalar($a_instalar) {
        $this->a_instalar = $a_instalar;
    }

    public function getMesas_no_inst() {
        return $this->mesas_no_inst;
    }

    public function setMesas_no_inst($mesas_no_inst) {
        $this->mesas_no_inst = $mesas_no_inst;
    }

    public function getFusionadas() {
        return $this->fusionadas;
    }

    public function setFusionadas($fusionadas) {
        $this->fusionadas = $fusionadas;
    }

    public function getNtotal_auto() {
        return $this->ntotal_auto;
    }

    public function setNtotal_auto($ntotal_auto) {
        $this->ntotal_auto = $ntotal_auto;
    }

    public function getMesas_habiles() {
        return $this->mesas_habiles;
    }

    public function setMesas_habiles($mesas_habiles) {
        $this->mesas_habiles = $mesas_habiles;
    }

    public function getTot_ciudadanos_votaron() {
        return number_format($this->tot_ciudadanos_votaron, 0, '.', ',');
    }

    public function setTot_ciudadanos_votaron($tot_ciudadanos_votaron) {
        $this->tot_ciudadanos_votaron = $tot_ciudadanos_votaron;
    }

    public function getElectores_habil() {
        return number_format($this->electores_habil, 0, '.', ',');
    }

    public function setElectores_habil($electores_habil) {
        $this->electores_habil = $electores_habil;
    }

    public function getElectores_habil_50() {
        return number_format($this->electores_habil_50, 0, '.', ',');
    }

    public function setElectores_habil_50($electores_habil_50) {
        $this->electores_habil_50 = $electores_habil_50;
    }

}

?>
