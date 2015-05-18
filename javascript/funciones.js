// JavaScript Document
function clearFormValues(fobj) {
    var str = "";
    var valueArr = null;
    var val = "";
    var cmd = "";
    for (var i = 0; i < fobj.elements.length; i++) {
        switch (fobj.elements[i].type) {
            case "text":
                fobj.elements[i].value = '';
                break;
            case "password":
                fobj.elements[i].value = '';
                break;
            case "hidden":
                fobj.elements[i].value = '';
                break;
            case "textarea":
                fobj.elements[i].value = '';
                break;
            case "button":
                fobj.elements[i].value = '';
                break;
            case "image":
                fobj.elements[i].value = '';
                break;
            case "select-one":
                fobj.elements[i].selectedIndex = 0;
                break;
            case "checkbox":
                if (fobj.elements[i].checked == true) {
                    fobj.elements[i].checked = false;
                }
                break;
        }
    }

}

function validText(myfield, e, cadena) {
    switch (cadena) {
        case 1:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz/?#$%&()=*+_-> <:,.;�����������ں";
            break;
            //TEXTO TEXTAREA 
        case 2:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;������������ ";
            break;
            //TEXTO TEXT 
        case 3:
            cadena1 = "0123456789";
            break;
            //NUMEROS ENTEROS
        case 4:
            cadena1 = "0123456789.Mm";
            break;
            //NUMERO DECIMALES
        case 5:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz._-@ ";
            break;
            //MAIL
        case 6:
            cadena1 = "0123456789 -";
            break;
            //TELEFONO
        default :
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;������������ ";
            break;
    }
    var key;
    var keychar;
    var keycadena = cadena1;
    var bobj = (window.event) ? window.event : e;
    if (bobj.type == 'blur') {
        tmp = true;
        tmp2 = true;
        fieldtext = myfield.value;
        for (i = 0; i < fieldtext.length; i++) {
            if (!((cadena1).indexOf(fieldtext.substr(i, 1)) > -1)) {
                tmp = false;
            }
            if (fieldtext.substr(i, 1) != ' ') {
                tmp2 = false;
            }
        }
        if (fieldtext.length == 0) {
            tmp2 = false;
        }
        if (tmp2) {
            myfield.focus();
            myfield.value = '';
            return '';
        }
        if (tmp) {
            return fieldtext;
        } else {
            myfield.focus();
            myfield.value = '';
            return '';
        }
    }
    if (window.event) {
        key = window.event.keyCode;
    }
    else if (e) {
        key = e.which;
    }
    else {
        return true;
    }
    keychar = String.fromCharCode(key);
    if ((key == null) || (key == 0) || (key == 8) || (key == 9) || (key == 13) || (key == 27)) {
        return true;
    } else {
        if ((keycadena).indexOf(keychar) > -1) {
            return true;
        } else {
            return false;
        }
    }
    return false;
}

function selecciona_all(obj, frm) {
    var i = 0;
    if (obj.checked) {
        while (typeof frm.sel_rowm[i] != "undefined") {
            frm.sel_rowm[i].checked = true;
            i = i + 1;
        }
    } else {
        while (typeof frm.sel_rowm[i] != "undefined") {
            frm.sel_rowm[i].checked = false;
            i = i + 1;
        }
    }
}

function selecciona_allper(obj, frm) {
    var i = 0;
    if (obj.checked) {
        while (typeof frm.idforo[i] != "undefined") {
            frm.idforo[i].checked = true;
            i = i + 1;
        }
    } else {
        while (typeof frm.idforo[i] != "undefined") {
            frm.idforo[i].checked = false;
            i = i + 1;
        }
    }
}

function uno(src, color_entrada) {
    src.bgColor = color_entrada;
    src.style.cursor = "hand";
}
function dos(src, color_default) {
    src.bgColor = color_default;
    src.style.cursor = "pointer";
}
function verLey26300(capitulo) {
    if (capitulo == 23)
        open('ley26300.php')
    else
        open('ley26300-cap25.php')
}
function activarEnlaceMenu(opcion)
{
    switch (opcion) {
			//Resumen General Abogados
        case 1:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#regeabog").addClass("linkBlanco_activo");
            break;

            //Resultado general Abogados	
        case 2:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#resgenabog").addClass("linkBlanco_activo");
            break;

            //Resultados ubigeo Abogados
        case 3:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#respvabog").addClass("linkBlanco_activo");
            break;

            //Resultados Candidatos Abogados
        case 4:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#rescandabog").addClass("linkBlanco_activo");
            break;

            //Actas por nombre Abogados
        case 5:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#actubiabog").addClass("linkBlanco_activo");
            break;

            //Actas por n�mero Abogados
        case 6:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#actnumabog").addClass("linkBlanco_activo");
            break;

            //Participaci�n Ciudadana Total Abogados
        case 7:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#pacitoabog").addClass("linkBlanco_activo");
            break;

            //Resumen General Otros Profesionales
        case 8:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#regeotro").addClass("linkBlanco_activo");
            break;

            //Resultado general Otros Profesionales
        case 9:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#resgenotro").addClass("linkBlanco_activo");
            break;

            //Resultados ubigeo Otros Profesionales	
        case 10:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#respvotro").addClass("linkBlanco_activo");
            break;

            //Resultados Candidatos Otros Profesionales
        case 11:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#rescandotro").addClass("linkBlanco_activo");
            break;

            //Actas por nombre Otros Profesionales
        case 12:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#actubiotro").addClass("linkBlanco_activo");
            break;

            //Actas por n�mero Otros Profesionales
        case 13:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#actnumotro").addClass("linkBlanco_activo");
            break;

            //Participaci�n Ciudadana Total Otros Profesionales
        case 14:
            $(".linkBlanco").removeClass("linkBlanco_activo");
            $("#pacitootro").addClass("linkBlanco_activo");
            break;

        default :
            break;
    }
}
function cambiarClase(clase_identificador, identificador, clase_estilo)
{
    $("." + clase_identificador).removeClass(clase_estilo);
    $("#" + identificador).addClass(clase_estilo);
}

