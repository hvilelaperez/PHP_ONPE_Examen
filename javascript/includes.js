// JavaScript Document
function onpe_fecha() {
    var d = new Date();
    var diasemana = new Array(7);
    diasemana[0] = "Domingo";
    diasemana[1] = "Lunes";
    diasemana[2] = "Martes";
    diasemana[3] = "Mi&eacute;rcoles";
    diasemana[4] = "Jueves";
    diasemana[5] = "Viernes";
    diasemana[6] = "S&aacute;bado";
    var nombremes = new Array(12);
    nombremes[0] = "enero";
    nombremes[1] = "febrero";
    nombremes[2] = "marzo";
    nombremes[3] = "abril";
    nombremes[4] = "mayo";
    nombremes[5] = "junio";
    nombremes[6] = "julio";
    nombremes[7] = "agosto";
    nombremes[8] = "setiembre";
    nombremes[9] = "octubre";
    nombremes[10] = "noviembre";
    nombremes[11] = "diciembre";
    document.write(diasemana[d.getDay()]);
    document.write(', ' + d.getDate());
    document.write(' de ');
    document.write(nombremes[d.getMonth()]);
    document.write(' de ');
    document.write(d.getFullYear());
}

function validar() {
    if (document.formulario.cnume_acta.value == '') {
        alert("Ingrese un número de acta válido");
        return false;
    }
    if (document.formulario.cnume_acta.value.length != 6) {
        alert("Ingrese un número de acta válido");
        return false;
    }
    document.formulario.submit();
}

function cadena_valida(myfield, e, cadena) {
    switch (cadena) {
        //CARACTERES VALIDOS	
        case 1:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz\/?#$%&()=*+}{[]_-> <:,.;ñÑáéíóúÁÉÍÓÚº";
            break;
            //CARACTERES SOLO TEXTO SIN NUMEROS
        case 2:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZabcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ ";
            break;
            //NUMEROS ENTEROS SIN DECIMALES
        case 3:
            cadena1 = "0123456789";
            break;
            //NUMEROS DECIMALES
        case 4:
            cadena1 = "0123456789.";
            break;
            //CARACTERES PARA CORREO ELECTRONICO
        case 5:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz._-@ ";
            break;
            //TELEFONO
        case 6:
            cadena1 = "0123456789 -";
            break;
            //CARACTERES DE USUARIO Y CONTRASEÑA VALIDOS
        case 7:
            cadena1 = "ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz";
            break;
    }

    var key;
    var keychar;
    var keycadena = cadena1;
    if (window.event)
        key = window.event.keyCode;
    else if (e)
        key = e.which;
    else
        return true;
    keychar = String.fromCharCode(key);

    if ((key == null) || (key == 0) || (key == 8) || (key == 9) || (key == 13) || (key == 27))
        return true;
    else
    if (((keycadena).indexOf(keychar) > -1))
        return true;

    return false;
}

function evtSubmit() {
    if (typeof document.formulario2.local != "undefined" && typeof document.formulario2.local != "T")
        document.formulario2.local.focus();
    document.formulario2.submit();
}

function popUp(URL) {
    day = new Date();
    id = day.getTime();
    eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=0,resizable=1,width=800,height=600,left = 112,top = 84');");
}

function popUp2(URL) {
    day = new Date();
    id = day.getTime();
    eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=790,height=600,left = 112,top = 84');");
}
function printDiv() {

    var NuevoComboColegio = "";
    var NuevoComboDistrito = "";
    var NuevoComboAutoridad = "";
    var NuevoActaUbigeo = "";
    var UbigeoDepartamento = "";
    var UbigeoProvincia = "";
    var UbigeoDistrito = "";
    var Autoridad = "";
    var ActaUbigeo = "";
	var NroMesa = "";

    // Todos los Retiralos se colocan como invicible incialmente.
    if (document.getElementById("retiralo1"))
        document.getElementById("retiralo1").style.display = "none";

    if (document.getElementById("divRegresar"))
        document.getElementById("divRegresar").style.display = "none";

	var printContents = "";
		
    if (document.getElementById("imprimelo"))
        printContents += document.getElementById("imprimelo").innerHTML;

    if (document.getElementById("imprimelo2"))
        printContents += document.getElementById("imprimelo2").innerHTML;

    if (document.getElementById("imprimelo3"))
        printContents += document.getElementById("imprimelo3").innerHTML;		
	
    if (document.getElementById("imprimelo4"))
        printContents += document.getElementById("imprimelo4").innerHTML;

    var originalContents = document.body.innerHTML;

	if (document.getElementById("cdgoCol"))
    {
        Colegio = document.getElementById('cdgoCol').value;
        NuevoComboColegio = "<option selected='selected' value='" + document.getElementById('cdgoCol').value + "'>" + document.getElementById('cdgoCol').options[document.getElementById('cdgoCol').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoCol").html(), NuevoComboColegio);
    }
	
	if (document.getElementById("cdgoReg"))
    {
        UbigeoRegion = document.getElementById('cdgoReg').value;
        NuevoComboRegion = "<option selected='selected' value='" + document.getElementById('cdgoReg').value + "'>" + document.getElementById('cdgoReg').options[document.getElementById('cdgoReg').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoReg").html(), NuevoComboRegion);
    }
	
    if (document.getElementById("cdgoDep"))
    {
        UbigeoDepartamento = document.getElementById('cdgoDep').value;
        NuevoComboDepartamento = "<option selected='selected' value='" + document.getElementById('cdgoDep').value + "'>" + document.getElementById('cdgoDep').options[document.getElementById('cdgoDep').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoDep").html(), NuevoComboDepartamento);
    }
	
    if (document.getElementById("cdgoProv"))
    {
        UbigeoProvincia = document.getElementById('cdgoProv').value;
        NuevoComboProvincia = "<option selected='selected' value='" + document.getElementById('cdgoProv').value + "'>" + document.getElementById('cdgoProv').options[document.getElementById('cdgoProv').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoProv").html(), NuevoComboProvincia);
    }	

    if (document.getElementById("cdgoDist"))
    {
        UbigeoDistrito = document.getElementById('cdgoDist').value;
        NuevoComboDistrito = "<option selected='selected' value='" + document.getElementById('cdgoDist').value + "'>" + document.getElementById('cdgoDist').options[document.getElementById('cdgoDist').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoDist").html(), NuevoComboDistrito);
    }

    if (document.getElementById("cdgoAuto"))
    {
        Autoridad = document.getElementById('cdgoAuto').value;
        NuevoComboAutoridad = "<option selected='selected' value='" + document.getElementById('cdgoAuto').value + "'>" + document.getElementById('cdgoAuto').options[document.getElementById('cdgoAuto').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#cdgoAuto").html(), NuevoComboAutoridad);
    }

    if (document.getElementById("actas_ubigeo"))
    {
        ActaUbigeo = document.getElementById('actas_ubigeo').value;
        NuevoComboActaUbigeo = "<option selected='selected' value='" + document.getElementById('actas_ubigeo').value + "'>" + document.getElementById('actas_ubigeo').options[document.getElementById('actas_ubigeo').selectedIndex].text + "</option>";
        printContents = printContents.replace($("#actas_ubigeo").html(), NuevoComboActaUbigeo);
    }
	
	if (document.getElementById("nroMesa"))
    {
		NroMesa = $("#nroMesa").val(); 
		NuevoTextNroMesa = "<input type=text value = '"+$("#nroMesa").val() +"'>";
		printContents = printContents.replace($("#spanNroMesa").html(), NuevoTextNroMesa);
    }

    document.body.innerHTML = printContents;

    window.focus();

    window.print();

    document.body.innerHTML = originalContents;

    if (document.getElementById("retiralo1"))
        document.getElementById("retiralo1").style.display = "";

	if (document.getElementById("cdgoCol"))
        document.getElementById("cdgoCol").value = Colegio;
		
	if (document.getElementById("cdgoReg"))
        document.getElementById("cdgoReg").value = UbigeoRegion;
		
    if (document.getElementById("cdgoDep"))
        document.getElementById("cdgoDep").value = UbigeoDepartamento;

    if (document.getElementById("cdgoProv"))
        document.getElementById("cdgoProv").value = UbigeoProvincia;
				
    if (document.getElementById("cdgoDist"))
        document.getElementById("cdgoDist").value = UbigeoDistrito;

    if (document.getElementById("cdgoAuto"))
        document.getElementById("cdgoAuto").value = Autoridad;

    if (document.getElementById("actas_ubigeo"))
        document.getElementById("actas_ubigeo").value = ActaUbigeo;
		
	if (document.getElementById("nroMesa"))
        document.getElementById("nroMesa").value = NroMesa;

    if (document.getElementById("divUbicombo"))
        document.getElementById("divUbicombo").style.display = "";

    if (document.getElementById("divRegresar"))
        document.getElementById("divRegresar").style.display = "";
		
	

}

function MostrarPantalla(id) {
	if (id=="regeotro")
		getPageWeb ( '', 'ExamenPostulante', 'getReporteNotasExamen', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera&estado=');
	else if (id=="resabogen")
		getPageWeb ( '', 'Preguntas', 'getPreguntas', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
	else if (id=="actubiem")
		getPageWeb ( '', 'OpcionesRpta', 'getRespuestasxPregunta', 'dvDetallePrincipal', '&tipoProc=OTROS&pantalla=cabecera');
	
}