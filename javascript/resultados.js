// JavaScript Document
//Resultados ---------------------------------------------------- resultados.js

function buscarRegiones ( tip_elec, tipoProc ) {
    if ( tip_elec != '' ) {
        getPageWeb ( '', 'ubigeo', 'getRegiones', 'regiones', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc );
        //Bloqueamos los demas combos
        window.document.getElementById ( "cdgoProv" ).value = "";
        window.document.getElementById ( "cdgoProv" ).disabled = true;
        window.document.getElementById ( "cdgoDist" ).value = "";
        window.document.getElementById ( "cdgoDist" ).disabled = true
        getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=' + tipoProc );
    }
}

function buscarDepartamentos ( tip_elec, tipoProc ) {
    if ( tip_elec != '' ) {
        getPageWeb ( '', 'ubigeo', 'getDepartamentos', 'departamentos', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc );
        //Bloqueamos los demas combos
        window.document.getElementById ( "cdgoProv" ).value = "";
        window.document.getElementById ( "cdgoProv" ).disabled = true;
        window.document.getElementById ( "cdgoDist" ).value = "";
        window.document.getElementById ( "cdgoDist" ).disabled = true
        getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=' + tipoProc );
    }
}
//function del combo region
function getProvinciasReg ( tip_elec, tipoProc, reg_id ) {
    window.document.getElementById ( "cdgoProv" ).disabled = true;
	window.document.getElementById ( "cdgoDist" ).disabled = true

	if ( reg_id != '' ) {
        getPageWeb ( '', 'ubigeo', 'getProvinciasxRegion', 'provincias', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&reg_id=' + reg_id );
		if ((reg_id == "R25001") || (reg_id=="R25025"))
		{
			//buscarProvinciaReg('', '02', 'ER');
			var prov_id = (reg_id == "R25001")?"010600":"250400";
			
			getPageWeb ( '', 'ubigeo', 'getDistritos', 'distritos', '&prov_id=' + prov_id + '&tipoElec=02&tipoProc=ER' );
			getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + prov_id + '&utipo=prov' + '&tip_elec=02&tipoProc=ER');
		}
    }
	else
	{
		$("select#cdgoProv").prop('selectedIndex', 0);
		getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '' );
	}
    
}

//function del combo colegio
function getProvinciasDepa ( tip_elec, tipoProc, col_id ) {
    if ( col_id != '' ) {
		getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&colegio=' + col_id + '&utipo=nacion' + '&tip_elec='+tip_elec+'&tipoProc='+tipoProc);
    }
	else
		getPageWeb ( '', 'resultado', 'displayTotalVotos', 'divDetalle', '&tipoProc=OTROS' );
	
}

//function del combo departamento
function getProvinciasDepa ( tip_elec, tipoProc, dep_id ) {
    if ( dep_id != '' ) {
		getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + dep_id + '&utipo=dep' + '&tip_elec='+tip_elec+'&tipoProc='+tipoProc);
        getPageWeb ( '', 'ubigeo', 'getProvincias', 'provincias', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&dep_id=' + dep_id );
    }
	else
		getPageWeb ( '', 'resultado', 'displayTotalVotos', 'divDetalle', '&tipoProc=OTROS' );
	
	window.document.getElementById ( "cdgoProv" ).value = "";
	window.document.getElementById ( "cdgoProv" ).disabled = true;
	window.document.getElementById ( "cdgoDist" ).value = "";
    window.document.getElementById ( "cdgoDist" ).disabled = true

    //getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=OTROS' );
}

//Function para combo provincia
function cargarCombosResultadosAutoridad () {
    getPageWeb ( '', 'resultado', 'getAutoridades', 'autoridades', '' );
}

//Function para combo provincia
function buscarProvincia ( ubigeo, tipoElec, tipoProc, pantalla ) {
    getPageWeb ( '', 'ubigeo', 'getDistritos', 'distritos', '&prov_id=' + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc );
    getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=' + tipoProc );

}

//Function para combo region Reg
function buscarRegionReg ( ubigeo, tipoElec, tipoProc, pantalla ) {
	$("#cdgoProv").prop("disabled", true);
	$("#cdgoDist").prop("disabled", true);

	getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + ubigeo.substring(4,6) + '0000&utipo=reg' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
	getPageWeb ( '', 'ubigeo', 'getProvincias', 'provincias', '&dep_id=' + ubigeo + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc );
	$('#cdgoDist').find('option').remove().end().append('<option value="" selected="selected">TODOS</option>').val('');
	$("#cdgoDist").prop("disabled", false);


	
}

//Function para combo provincia Abog
function buscarProvinciaAbog ( ubigeo, tipoElec, tipoProc, pantalla ) {
	getPageWeb ( '', 'ubigeo', 'getDistritos', 'distritos', '&prov_id=' + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc );
    if (tipoElec == '03') {
		if (ubigeo == "")
			getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + document.getElementById("cdgoDep").value + '&utipo=dep' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
		else
			getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + ubigeo + '&utipo=prov' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
    }
}

//Function para combo provincia Otros
function buscarProvinciaOtros ( ubigeo, tipoElec, tipoProc, pantalla ) {
	getPageWeb ( '', 'ubigeo', 'getDistritos', 'distritos', '&prov_id=' + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc );
    if (tipoElec == '04') {
		if (ubigeo == "")
			getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + document.getElementById("cdgoDep").value + '&utipo=dep' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
		else
			getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + ubigeo + '&utipo=prov' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
    }
}

//Function para combo provincia Muni
function buscarProvinciaMuni ( ubigeo, tipoElec, tipoProc, pantalla ) {
    /*Corregir luego debe decir 03 y 04*/
    getPageWeb ( '', 'ubigeo', 'getDistritos', 'distritos', '&prov_id=' + ubigeo + '&tipoElec=' + tipoElec + '&tipoProc=' + tipoProc );
    if ( tipoElec == '03' ) {
        getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&ubigeo=' + ubigeo + '&utipo=prov' + '&tip_elec=' + tipoElec + '&tipoProc=' + tipoProc + '&pantalla=' + pantalla );
    } else if ( tipoElec == '04' ) {
        getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '' );
    }
}

//function para combo distritos
function getResultadosDist ( prov_ubi, tip_elec, tipoProc, dist_ubigeo, pantalla ) {
    if ( tip_elec == "06" ) {
        //
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo + '&pantalla=' + pantalla )
        } else {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=prov&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + prov_ubi )
        }
    } else {
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo )
        } else {
            getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '' );
        }
    }

}

//function para combo distritos Muni
function getResultadosDistMuni ( prov_ubi, tip_elec, tipoProc, dist_ubigeo, pantalla ) {
    /*Corregir luego debe decir 03 y 04*/
    if ( tip_elec == "03" ) {
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo + '&pantalla=' + pantalla )
        } else {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=prov&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + prov_ubi )
        }
    } else if ( tip_elec == "04" ) {
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo )
        } else {
            getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '' );
        }
    }

}

//function para combo distritos abogados
function getResultadosDistAbog( prov_ubi, tip_elec, tipoProc, dist_ubigeo, pantalla ) {
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo + '&pantalla=' + pantalla )
        } else {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=prov&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + prov_ubi )
        }
}

//function para combo distritos otros profesionales
function getResultadosDistOtros( prov_ubi, tip_elec, tipoProc, dist_ubigeo, pantalla ) {
        if ( dist_ubigeo != '' ) {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + dist_ubigeo + '&pantalla=' + pantalla )
        } else {
            getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=prov&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&ubigeo=' + prov_ubi )
        }
}

//function para combo colegio otros profesionales
function getResultadosColOtros( tip_elec, tipoProc, colegio, pantalla ) {
	if (colegio!="")
        getPageWeb ( '', 'resultado', 'displayResultado', 'divDetalle', '&utipo=nacion&tip_elec=' + tip_elec + '&tipoProc=' + tipoProc + '&colegio=' + colegio + '&pantalla=' + pantalla );
	else
		getPageWeb('', 'resultado', 'displayTotalVotos', 'divDetalle', '&tipoProc=OTROS');
        
}

//function para candidatos
function getResultadosCandidato ( cdgo_candidato ) {

    if ( cdgo_candidato != "" )
		getPageWeb ( '', 'resultado', 'displayResultadoAutoridad', 'divDetalle', '&cdgoAuto=' + cdgo_candidato+'&tipoProc=ABOG');
    else
        getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=ABOG' );


}

function getResultadosCandidatoOtros ( cdgo_candidato ) {

    if ( cdgo_candidato != "" )
		getPageWeb ( '', 'resultado', 'displayResultadoAutoridad', 'divDetalle', '&cdgoAuto=' + cdgo_candidato+'&tipoProc=OTROS');
    else
        getPageWeb ( '', 'resultado', 'getResultadoxAutoridadBarraWebMovil', 'divDetalle', '&tipoProc=OTROS');


}

function getResultadosDistAuto ( cdgo_distrito ) {

    getPageWeb ( '', 'resultado', 'displayResultado2', 'divDetalle', '&tip_elec=06&ubigeo=' + cdgo_distrito + '&cdgoAuto=' + document.getElementById ( "cdgoAuto" ).value );
}

//Search buscar por nombre de ubigeo
function buscarUbigeoNombre () {
    var tipRev = document.getElementById ( "tipRev" ).value;
    var nombre = document.getElementById ( "nombreUbigeo" ).value;
    if ( tipRev != '' ) {
        if ( !isNaN ( nombre ) ) {
            alert ( "Ingrese un Nombre de Ubigeo" );
            return false;
        } else if ( nombre == 'nombre' ) {
            alert ( "Ingrese un Nombre de Ubigeo" );
            return false;
        }
        valores = "&nombre=" + nombre + "&tip_elec=" + tipRev;
        getPageWeb ( '', 'ubigeo', 'displayBuscarUbigeoPorNombre', 'divDetalle', valores );
    } else {
        alert ( "Seleccione el Tipo de Revocatoria" );
    }
}

//function para consolidado por distrito
function getConsolidadoDistrito ( prov_ubi) {
	getPageWeb ( '','resultado', 'getResultadosConsolidadoDistritoxUbigeo', 'divDetalle','&ubigeo='+prov_ubi+'&tipoProc=EM' );
}

//function del combo departamento de consolidado
function getProvinciasDepa_consolidado(tip_elec, tipoProc, dep_id) {
    if (dep_id != '') {
        getPageWeb('', 'ubigeo', 'getProvincias', 'provincias', '&tipoC=consolidado&tipoElec=' + tip_elec + '&tipoProc=' + tipoProc + '&dep_id=' + dep_id);
    }
    window.document.getElementById("cdgoProv").value = "";
    window.document.getElementById("cdgoProv").disabled = true;
    window.document.getElementById("cdgoDist").value = "";
    window.document.getElementById("cdgoDist").disabled = true;
    getPageWeb('', 'actas', 'limpiarDiv', 'divDetalle', '&tipoProc=' + tipoProc);
}

//function del combo region en la pantalla de resumen regional
function getResumenConxRegion ( tip_elec, tipoProc, regid ) {
    if ( regid != '' ) {
        getPageWeb ( '', 'resumen_reg', 'getResumenRegConxRegion', 'divDetalle', '&tipoElec=' + tip_elec + '&tipoProc=' + tipoProc + '&regid=' + regid );
    }
	else
      getPageWeb ( '', 'actas', 'limpiarDiv', 'divDetalle', '' );
}

function VerReportePDF() {
  document.formPDF.action = "pdf_candidatos-otros.php";
  document.formPDF.submit();
}