function beforeHideContent() {
    refrescaDivActual();
}
function getPageWeb2(frm, clase, accion, div, params) {
    var _values_send = '';
    if (document.getElementById("DivCargando2"))
        document.getElementById("DivCargando2").style.display = "inline";

    _URL_ = "ajax.php";
    _ord = Math.random() * 10000000000000000;
    if (frm != '') {
        _values_send = 'pid=' + _ord + '&' + getFormValues(frm);
    } else {
        _values_send = 'pid=' + _ord;
    }
    if ($("#" + div)) {
        $.ajax({
            type: "POST",
            url: _URL_,
            cache: false,
            data: _values_send + '&_clase=' + clase + '&_accion=' + accion + params,
            success: function(data, textStatus) {
                if (data.substr(0, 5) == '[msj]') {
                    var fin_msj = data.indexOf('[/msj]');
                    if (data.length != eval(data.indexOf('[/msj]') + 6)) {
                        $("#" + div).html(data.substr(fin_msj + 6));
                    }
                } else if (data.substr(0, 4) == '[js]') {
                    var fin_msj = data.indexOf('[/js]');
                    eval(data.substr(4, fin_msj - 4));
                    if (data.length != eval(data.indexOf('[/js]') + 5)) {
                        $("#" + div).html(data.substr(fin_msj + 5));
                    }
                } else if (data.substr(0, 4) == '[je]') {
                    var fin_msj = data.indexOf('[/je]');
                    if (data.length != eval(data.indexOf('[/je]') + 5)) {
                        $("#" + div).html(data.substr(fin_msj + 5));
                    }
                    eval(data.substr(4, fin_msj - 4));
                } else {
                    $("#" + div).html(data);
                }
                if (document.getElementById("DivCargando2"))
                    document.getElementById("DivCargando2").style.display = "none";
            }
        });
    }
}

function getPageWeb(frm, clase, accion, div, params) {
    var _values_send = '';
    if (document.getElementById("DivCargando"))
        document.getElementById("DivCargando").style.display = "inline";
    _URL_ = "ajax.php";
    _ord = Math.random() * 10000000000000000;
    if (frm != '') {
        _values_send = 'pid=' + _ord + '&' + getFormValues(frm);
    } else {
        _values_send = 'pid=' + _ord;
    }
    if ($("#" + div)) {
	
	    $.ajax({
            type: "POST",
            url: _URL_,
            cache: false,
            data: _values_send + '&_clase=' + clase + '&_accion=' + accion + params,
			error: function() { alert( "Servicio de red no disponible." );  },
            success: function(data, textStatus) {
                if (data.substr(0, 5) == '[msj]') {
                    var fin_msj = data.indexOf('[/msj]');
                    if (data.length != eval(data.indexOf('[/msj]') + 6)) {
                        $("#" + div).html(data.substr(fin_msj + 6));
                    }
                } else if (data.substr(0, 4) == '[js]') {
                    var fin_msj = data.indexOf('[/js]');
                    eval(data.substr(4, fin_msj - 4));
                    if (data.length != eval(data.indexOf('[/js]') + 5)) {
                        $("#" + div).html(data.substr(fin_msj + 5));
                    }
                } else if (data.substr(0, 4) == '[je]') {
                    var fin_msj = data.indexOf('[/je]');
                    if (data.length != eval(data.indexOf('[/je]') + 5)) {
                        $("#" + div).html(data.substr(fin_msj + 5));
                    }
                    eval(data.substr(4, fin_msj - 4));
                } else {
				    /*alert(data);*/
                    $("#" + div).html(data);
                }
                if (document.getElementById("DivCargando"))
                    document.getElementById("DivCargando").style.display = "none";
            }
        });
    }
}

/*Genera la cadena URL de los form elements*/
function getFormValues(fobj) {
    var str = "";
    var valueArr = null;
    var val = "";
    var cmd = "";
    for (var i = 0; i < fobj.elements.length; i++) {
        switch (fobj.elements[i].type) {
            case "text":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "password":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "hidden":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "textarea":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "button":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "image":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "submit":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "reset":
                str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                break;
            case "radio":
                if (fobj.elements[i].checked == true) {
                    str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";
                }
                break;
            case "select-one":
                str += fobj.elements[i].name + "=" + fobj.elements[i].options[fobj.elements[i].selectedIndex].value + "&";
                break;
            case "select-multiple":
                for (var i1 = 0; i1 < fobj.elements[i].length; i1++) {
                    if (fobj.elements[i].options[i1].selected == true) {
                        str += fobj.elements[i].name + "[]=" + fobj.elements[i].options[i1].value + "&";
                    }
                }
                break;
            case "checkbox":
                if (fobj.elements[i].checked == true) {
                    str += fobj.elements[i].name + "=" + fobj.elements[i].value + "&";
                }
                break;
        }
    }
    str = str.substr(0, (str.length - 1));
    return str;
}

