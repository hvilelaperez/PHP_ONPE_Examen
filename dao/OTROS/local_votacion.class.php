<?php

class local_votacion {

    var $ccodi_local;
    var $ccodi_ubigeo;
    var $tnomb_local;
    var $tdire_local;

    function getCcodi_local() {
        return $this->ccodi_local;
    }

    function setCcodi_local($ccodi_local) {
        $this->ccodi_local = $ccodi_local;
    }

    function getCcodi_ubigeo() {
        return $this->ccodi_ubigeo;
    }

    function setCcodi_ubigeo($ccodi_ubigeo) {
        $this->ccodi_ubigeo = $ccodi_ubigeo;
    }

    function getTnomb_local() {
        return $this->tnomb_local;
    }

    function setTnomb_local($tnomb_local) {
        $this->tnomb_local = $tnomb_local;
    }

    function getTdire_local() {
        return $this->tdire_local;
    }

    function setTdire_local($tdire_local) {
        $this->tdire_local = $tdire_local;
    }

}

?>
