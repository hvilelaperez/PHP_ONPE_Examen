// JavaScript Document

function buscarDepartamentos_actas(tip_elec) {
    if (tip_elec != '') {
        getPageWeb('', 'ubigeo', 'getDepartamentos', 'departamentos', '&tip_elec=' + tip_elec + '&tipoC=acta');
        window.document.getElementById("cdgoProv").value = "";
        window.document.getElementById("cdgoProv").disabled = true;
        window.document.getElementById("cdgoDist").value = "";
        window.document.getElementById("cdgoDist").disabled = true
        window.document.getElementById("actas_ubigeo").value = "-1?-1";
        window.document.getElementById("actas_ubigeo").disabled = true
        getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '');
    }
}

//function del combo departamento de actas
function getProvinciasDepa_acta(tip_elec, tipoProc, dep_id) {
    if (dep_id != '') {
        getPageWeb('', 'ubigeo', 'getProvincias', 'provincias', '&tipoC=acta&tipoElec=' + tip_elec + '&tipoProc=' + tipoProc + '&dep_id=' + dep_id);
    }
    window.document.getElementById("cdgoProv").value = "";
    window.document.getElementById("cdgoProv").disabled = true;	
    window.document.getElementById("cdgoDist").value = "";
    window.document.getElementById("cdgoDist").disabled = true;
    window.document.getElementById("actas_ubigeo").value = "-1?-1";
    window.document.getElementById("actas_ubigeo").disabled = true;
    getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=OTROS');
}

function buscarProvincia_actas(ubigeo, tipoElec, tipoProc) {
    //if(ubigeo != ''){
    getPageWeb('', 'ubigeo', 'getDistritos', 'distritos', '&tipoC=acta&prov_id=' + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc);
    //}
    window.document.getElementById("actas_ubigeo").value = "-1?-1";
    window.document.getElementById("actas_ubigeo").disabled = true
    getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=OTROS');
}
function actas_porUbigeo_verActsPr(form, tipoElec, tipoProc, page) {
    ubigeoProv = document.getElementById("cdgoProv").value;
    ubigeoDis = document.getElementById("cdgoDist").value;
    ubigeo = ubigeoDis;
    ArrayValue = (document.getElementById("actas_ubigeo").value).split("?");
    if (ubigeoDis == '' && ubigeoProv != '') {
        ubigeo = ubigeoProv;
    }
    actasPor = ArrayValue[0];
    /*dirLocal = ArrayValue[1];
    nomLocal = ArrayValue[2];*/
    ubigeoLocal = ArrayValue[1];
    if (actasPor == "-1") {
        getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=OTROS');

    } else {
        // Tipo de elección provincial
        //valores = "&ubigeo=" + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc;
		valores = "&ubigeo=" + ubigeo;
        valores += "&actasPor=" + actasPor; // + "&dirLocal=" + dirLocal + "&nomLocal=" + nomLocal;
        valores += "&ubigeoLocal=" + ubigeoLocal + '&tipoProc=OTROS&page=' + page;
        getPageWeb('', 'actas', 'displayActas', 'divDetalle', valores);
    }
}

function verDetalleMesa(ubigeo, nroMesa, tipoElec, tipoProc, page) {
    parametros = "&ubigeo=" + ubigeo + "&nroMesa=" + nroMesa + '&tipoElec=' + tipoElec + '&tipoProceso=' + tipoProc + '&tipoProc=OTROS&page=' + page + '&pornumero=1';
    getPageWeb('', 'mesas', 'displayMesas', 'divDetalle', parametros)
}

//busqueda por mesa
function actas_bscarPrNmroMesa(form) {
    nroMesa = form["nroMesa"].value;
    tipoElec = form["tipRev"].value;
    tipoProc = form["tipoProc"].value;
    if (nroMesa == "") {
        alert("Ingrese un número de acta");
        return;
    }
    if (isNaN(nroMesa)) {
        alert("Ingrese un número de acta válido");
        return;
    }
    if (nroMesa.length < 6) {
        alert("No es un número de acta válido");
        return;
    }
    parametros = "&nroMesa=" + nroMesa + "&pornumero=1&boopornumero=1&tipoElec=" + tipoElec + "&tipoProc=" + tipoProc;
    getPageWeb('', 'mesas', 'displayMesas', 'divDetalle', parametros);
}

//busqueda por mesa par NEM
function actas_bscarPrNmroMesaAbog(form) {
    nroMesa = form["nroMesa"].value;
    tipoProc = form["tipoProc"].value;
    if (nroMesa == "") {
        alert("Ingrese un número de acta");
        return;
    }
    if (isNaN(nroMesa)) {
        alert("Ingrese un número de acta válido");
        return;
    }
    if (nroMesa.length < 6) {
        alert("No es un número de acta válido");
        return;
    }
    parametros = "&nroMesa=" + nroMesa + "&pornumero=1&boopornumero=1&tipoProc=OTROS";
    getPageWeb('', 'mesas', 'displayMesas', 'divDetalle', parametros);
}