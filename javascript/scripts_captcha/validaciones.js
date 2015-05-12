// JavaScript Document
function cambioc()
{
	var valor = $("#cont").val();
	var valort = $("input[name='p_two']").val();
	
	var RegExPattern = /^([a-zA-Z0-9]{6,8})$/;
	
    // Validaciones
	if(valor.length < 6)
	{
		alert("La contraseña debe tener como mínimo 6 caracteres");
		return false;
	}
	
	if(valor.length > 8)
	{
		alert("La contraseña no debe exceder a 8 caracteres");
		return false;
	}
	if(!(valor === valort))
	{
		
		alert("Las contraseñas no coinciden");
		return false;
	}
    // --
	
	if ((valor.match(RegExPattern)) && (valor!=''))
	{		
		$.ajax({
			
			type: 'POST',
			url: 'cclave_Realizada.php',
			data: 'p1='+valor+'&p2='+valort,			
			success: function(data)
			{
				$("#ccont").css("text-align","center");
				$("#ccont").html(data);
			}
		});
		
	}else{
			alert('Sólo se permite letras y números en contraseña');
        	campo.focus();
			return false;
	}
}

$("#ccont").keypress(function(e){

	var esIE=(document.all);
	var esNS=(document.layers);
	tecla=(esIE) ? event.keyCode : e.which;
	if(tecla==13)
	{
		cambioc();
  	}
});

function reloadCaptcha()
{
	$('#siimage').attr("src",'librerias/securimage/securimage_show.php?sid=' + Math.random());
} 

function funcionValidaIngUSR(){
	
	var user = $('#usr').val();
	var pwd = $('#pwd').val();
	var cod = $('#code').val();
	
	if(user==0){
		alert("Ingrese Usuario");
		$('#usr').focus();
		return false;	
	}
	if(pwd==0){
		alert("Ingrese Contrase\u00f1a:");
		$('#pwd').focus();
		return false;	
	}
	
	/*if(cod.length == 0 || cod.length  < 4)
	{
		alert("Ingrese Codigo de la Imagen");
		$('#code').focus();
		return false;
	}
	
	var valueimg = $("#siimage").attr("src");
	var vimg = valueimg.split('=');
	console.log(vimg[1]);
	*/
	//securimage_show.php?sid=0.21043073599788797
	/*
	$.ajax({
		type: 'GET',
		url: 'securimage_show.php?
		data: $
	});*/
	$.ajax({
		
		type: 'POST',
		url: 'login.php',
		data: 'usr='+user+'&pwd='+pwd+'&cpt='+cod,
		beforeSend: function(){
		 	$("#xicon").html('<img id="ximg" style="margin-right:45px" src="../js/images/ajax-loader.gif" />');
		},
		statusCode:
		{ 404: function(){ alert('Page not found');},
		  500: function(){ alert('PHP Error');} },
		
		success: function(data){
						
			$("#xicon").html('');
			$(".contenido").html(data);
			reloadCaptcha();
			//window.location(data);
			
		}
	});//*/
	//document.frm_usr.submit();		
}

function funcionRegistrar() {
	
	funcionAgregar(1);
	//return false;
	
	}
function funcionConsultar() {
	
	var odpe = $('#odpe').val();
	
	if(odpe == '')
	{
		alert('Seleccionar Odpe');
		return false;
			
	}else{		
			funcionAjax('div_ajax','model/reportes/reporte_MMCredDetalle.php?odpe='+odpe,'');
		 }
	}
function funcionConsultarLocal() {
	
	var odpe = $('#odpe').val();
	if(odpe == '')
	{
		alert('Seleccionar Odpe');
		return false;
			
	}else{		
			funcionAjax('div_ajax','model/reportes/reporte_LocalMMDetalle.php?odpe='+odpe,'');
		}
	}
function funcionConsultarMM() {
	
	funcionAjax('div_ajax','model/reportes/reporte_DistritoMMDetalle.php?odpe='+$('#odpe').val(),'');
	
	}
function funcionAgregar(id) {
	

funcionAjax('div_letra','model/credenciales/registro.php?id='+id+'&dni='+$('#dni').val()+'&odpe='+$('#odpe').val()+'&cod_usuario='+$('#cod_usuario').val(),'');

$('#dni').val('');
$('#dni').focus();
 
}

function funcionRegistrar() {
   
  // for(i=0;i<arreglo.length;i++) alert(arreglo[i]);
}


function funcionValidaMovimientoFiltro(){

	if($('#cmbUbigeo').val()==0){
		alert("Seleccione Ubigeo");
		$('#cmbUbigeo').focus();
		return false;
	
	}
		funcionAjax('div_movimiento','mant_movimientos.php',document.frm_movimiento);
};


<!-- Valida ingreso de caracteres segun parametros -->
function validText(myfield,e,cadena){
	switch(cadena){
		case 1: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz/?#$%&()=*+_-> <:,.;ñÑáéíóúÁÉÍÓÚº";break;
		//TEXTO TEXTAREA 
		case 2: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ ";break;
		//TEXTO TEXT 
		case 3: cadena1="0123456789";break;
		//NUMEROS ENTEROS
		case 4: cadena1="0123456789.";break;
		//NUMERO DECIMALES
		case 5: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz._-@ ";break;
		//MAIL
		case 6: cadena1="0123456789 -";break;
		//NOMBRE FILE
		case 7: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz-_";break;
		//TELEFONO
		case 8: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz";break;
		//TEXT Y NUMEROS ENTEROS
		case 9: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ- ";break;
        //TEXT con -
		default : cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ ";break;
	}
	var key;
	var keychar;
	var keycadena=cadena1;
	var bobj = (window.event)?window.event:e;
	if (bobj.type=='blur'){
		tmp= true; tmp2=true;
		fieldtext=myfield.value;
		for(i=0;i<fieldtext.length;i++){ 
			if (!((cadena1).indexOf(fieldtext.substr(i,1)) > -1)){ 
				tmp= false;
			}
			if(fieldtext.substr(i,1)!=' '){
				tmp2=false;
			}
		}
		if(fieldtext.length==0){ tmp2=false; }
		if (tmp2){ myfield.focus(); myfield.value=''; return '';}
		if (tmp){ return fieldtext;} else { myfield.focus(); myfield.value=''; return '';}
	}
	if (window.event){
		key = window.event.keyCode; }
	else if (e){
		key = e.which; }
	else{ 
		return true; }
	keychar = String.fromCharCode(key); 
	if ((key==null) || (key==0) || (key==2) || (key==8) || (key==9) || (key==13) || (key==27) ){
		if (key==13){
			funcionAgregar(1);
			}
		return true;	
	  
		
		
	} else {
		if ((keycadena).indexOf(keychar) > -1){ 
		return true;
		} else { return false; }
	}
	return false;
}


function validText2(myfield,e,cadena){
	switch(cadena){
		case 1: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz/?#$%&()=*+_-> <:,.;ñÑáéíóúÁÉÍÓÚº";break;
		//TEXTO TEXTAREA 
		case 2: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ ";break;
		//TEXTO TEXT 
		case 3: cadena1="0123456789";break;
		//NUMEROS ENTEROS
		case 4: cadena1="0123456789.";break;
		//NUMERO DECIMALES
		case 5: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz._-@ ";break;
		//MAIL
		case 6: cadena1="0123456789 -";break;
		//NOMBRE FILE
		case 7: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz-_";break;
		//TELEFONO
		case 8: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz";break;
		//TEXT Y NUMEROS ENTEROS
		case 9: cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ- ";break;
        //TEXT con -
		default : cadena1="ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz,.;ñÑáéíóúÁÉÍÓÚ ";break;
	}
	var key;
	var keychar;
	var keycadena=cadena1;
	var bobj = (window.event)?window.event:e;
	if (bobj.type=='blur'){
		tmp= true; tmp2=true;
		fieldtext=myfield.value;
		for(i=0;i<fieldtext.length;i++){ 
			if (!((cadena1).indexOf(fieldtext.substr(i,1)) > -1)){ 
				tmp= false;
			}
			if(fieldtext.substr(i,1)!=' '){
				tmp2=false;
			}
		}
		if(fieldtext.length==0){ tmp2=false; }
		if (tmp2){ myfield.focus(); myfield.value=''; return '';}
		if (tmp){ return fieldtext;} else { myfield.focus(); myfield.value=''; return '';}
	}
	if (window.event){
		key = window.event.keyCode; }
	else if (e){
		key = e.which; }
	else{ 
		return true; }
	keychar = String.fromCharCode(key); 
	if ((key==null) || (key==0) || (key==8) || (key==9) || (key==13) || (key==27) ){
		if (key==13){
			funcionValidaIngUSR();
			}
		return true;
	} else {
		if ((keycadena).indexOf(keychar) > -1){ 
		return true;
		} else { return false; }
	}
	return false;
}



function getFormValues(fobj){ 
   var str = ""; 
   var valueArr = null; 
   var val = ""; 
   var cmd = ""; 
  
   for(var i = 0;i < fobj.elements.length;i++){ 
       switch(fobj.elements[i].type){ 
           case "text":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break; 
           case "password":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break;				
           case "hidden":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break; 
           case "textarea":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break; 
           case "button":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break; 
           case "image":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break;
           case "submit":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break;
           case "reset":str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";break;				
           case "radio":if(fobj.elements[i].checked == true){str += fobj.elements[i].name + "=" + escape(fobj.elements[i].value) + "&";}break;				
           case "select-one":str += fobj.elements[i].name + "=" + fobj.elements[i].options[fobj.elements[i].selectedIndex].value + "&";break;
           case "select-multiple":
				for(var i1 = 0;i1 < fobj.elements[i].length;i1++){ 
					if(fobj.elements[i].options[i1].selected == true){str += fobj.elements[i].name + "[]=" + fobj.elements[i].options[i1].value + "&";}
				}
                break;				
		   case "checkbox":
					if(fobj.elements[i].checked == true){str += fobj.elements[i].name + "=" + fobj.elements[i].value + "&";}break;		
       } 
   } 
   str = str.substr(0,(str.length - 1)); 
   return str; 
}

//Ajax
function funcionAjax(destino,pagina,form){
	var rnd = Math.ceil((Math.random() * 12345678) * (Math.random() * 569438));
	//var dataf=''; alert(destino+'-'+pagina+'-'+form);
	if(form!='')
	var dataf = getFormValues(form);// alert('1');
		$.ajax({
	   type: "POST",
	  url: pagina,
	  // url: pagina+"?pid="+rnd,
	   cache:false,
	   data: dataf,	
	   
	   success: function(data, textStatus){ 
			if(data.substr(0,5)=='[msj]'){
			//alert('2');
					var fin_msj = data.indexOf('[/msj]');
					if(data.length != eval(data.indexOf('[/msj]')+6)){
						$("#"+destino).html(data.substr(fin_msj+6));	
					}
				}else if(data.substr(0,4)=='[js]'){
				//alert('3');
					var fin_msj = data.indexOf('[/js]');
					eval(data.substr(4,fin_msj-4));
					if(data.length != eval(data.indexOf('[/js]')+5)){
						$("#"+destino).html(data.substr(fin_msj+5));	
					}
				}else if(data.substr(0,4)=='[je]'){
			//	alert('4');
					var fin_msj = data.indexOf('[/je]');
					if(data.length != eval(data.indexOf('[/je]')+5)){
						$("#"+destino).html(data.substr(fin_msj+5));	
					}
					eval(data.substr(4,fin_msj-4));		
				}else{
			//	alert(data);
					$("#"+destino).html(data);
				}
	   }
	});
}

