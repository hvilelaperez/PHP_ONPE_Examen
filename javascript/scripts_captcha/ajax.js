/*Refresca luego de cerrar un popup*/
function refrescaDivActual(){
	if(document.getElementById('masterHidden')){
		if(document.getElementById('masterHidden').value!='')
		eval(document.getElementById('masterHidden').value);
	}
	return true;
}
/*Carga ventanita*/
/*function beforeHideContent(elts, settings, callback){
	refrescaDivActual();	
	callback();
}*/
function beforeHideContent(){
	refrescaDivActual();	
	//callback();
}
function showMini(frm,clase,accion,div,params,titulo,t,l,w,h,lista){
	if(frm != ''){
		_values_send = 'pid='+_ord+'&'+getFormValues(frm);
	}else{
		_values_send = 'pid='+_ord;
	}	
		/*$.nyroModalSettings({
			bgColor: '#f1f3f5',
			blocker: false,
			windowResize: true,
			modal: false,
			width: w, 
			height: h, 
			minWidth: w, 
			minHeight: h ,
			beforeHideContent:beforeHideContent,
			ajax: {dataType : 'script'}
		});
		$.nyroModalManual({url:'popup.php'+'?'+_values_send+'&_clase='+clase+'&_accion='+accion+params});
		//$.nyroModalManual({url:'http://www.google.com.pe'});*/
		$.window({
			title: ""+titulo,
			url: 'popup.php'+'?'+_values_send+'&_clase='+clase+'&_accion='+accion+params,
			width: w, 
			height: h, 
			onClose: beforeHideContent ,
			bookmarkable: false,
			resizable:true,
			maximizable: false
		});
		return false;
}
/*Controller*/
function getPage(frm,clase,accion,div,params){
	var _values_send = '';
	if(document.getElementById("cargando"))
	document.getElementById("cargando").style.display = "inline";
	_URL_="core/controller.php";
	_ord=Math.random()*10000000000000000;	
	if(frm != ''){
		_values_send = 'pid='+_ord+'&'+getFormValues(frm);
	}else{
		_values_send = 'pid='+_ord;
	}
	if($("#"+div)){	
		$.ajax({
		   type: "POST",
		   url: _URL_,
		   cache:false,
		   data: _values_send+'&_clase='+clase+'&_accion='+accion+params,
		   success: function(data, textStatus){
				if(data.substr(0,5)=='[msj]'){
					var fin_msj = data.indexOf('[/msj]');
					if(data.length != eval(data.indexOf('[/msj]')+6)){
						$("#"+div).html(data.substr(fin_msj+6));	
					}
				}else if(data.substr(0,4)=='[js]'){
					var fin_msj = data.indexOf('[/js]');
					eval(data.substr(4,fin_msj-4));
					if(data.length != eval(data.indexOf('[/js]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
				}else if(data.substr(0,4)=='[je]'){
					var fin_msj = data.indexOf('[/je]');
					if(data.length != eval(data.indexOf('[/je]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
					eval(data.substr(4,fin_msj-4));		
				}else{
					$("#"+div).html(data);
				}
				if(document.getElementById("cargando"))
				document.getElementById("cargando").style.display = "none";				
		   }
		 });
	}
}

/*Controller*/
function getPageMenu(frm,clase,accion,div,params){
	var _values_send = '';
	if(document.getElementById("cargando"))
	document.getElementById("cargando").style.display = "inline";
	_URL_="core/controller.php";
	_ord=Math.random()*10000000000000000;	
	if(frm != ''){
		//_values_send = 'pid='+_ord+'&'+getFormValues(frm);
	}else{
		_values_send = 'pid='+_ord;
	}
	if($("#"+div)){	
		$.ajax({
		   type: "POST",
		   url: _URL_,
		   cache:false,
		   data: _values_send+'&_clase='+clase+'&_accion='+accion+params,
		   success: function(data, textStatus){
				if(data.substr(0,5)=='[msj]'){
					var fin_msj = data.indexOf('[/msj]');
					if(data.length != eval(data.indexOf('[/msj]')+6)){
						$("#"+div).html(data.substr(fin_msj+6));	
					}
				}else if(data.substr(0,4)=='[js]'){
					var fin_msj = data.indexOf('[/js]');
					eval(data.substr(4,fin_msj-4));
					if(data.length != eval(data.indexOf('[/js]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
				}else if(data.substr(0,4)=='[je]'){
					var fin_msj = data.indexOf('[/je]');
					if(data.length != eval(data.indexOf('[/je]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
					eval(data.substr(4,fin_msj-4));		
				}else{
					$("#"+div).html(data);
				}
				if(document.getElementById("cargando"))
				document.getElementById("cargando").style.display = "none";				
		   }
		 });
	}
}



function getPageWeb(frm,accion,div,params){
	var _values_send = '';
	_URL_="ajax.php";
	_ord=Math.random()*10000000000000000;	
	if(frm != ''){
		_values_send = 'pid='+_ord+'&'+getFormValues(frm);
	}else{
		_values_send = 'pid='+_ord;
	}
	if($("#"+div)){	
		$.ajax({
		   type: "POST",
		   url: _URL_,
		   cache:false,
		   data: _values_send+'&_accion='+accion+params,
		   success: function(data, textStatus){
				if(data.substr(0,5)=='[msj]'){
					var fin_msj = data.indexOf('[/msj]');
					if(data.length != eval(data.indexOf('[/msj]')+6)){
						$("#"+div).html(data.substr(fin_msj+6));	
					}
				}else if(data.substr(0,4)=='[js]'){
					var fin_msj = data.indexOf('[/js]');
					eval(data.substr(4,fin_msj-4));
					if(data.length != eval(data.indexOf('[/js]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
				}else if(data.substr(0,4)=='[je]'){
					var fin_msj = data.indexOf('[/je]');
					if(data.length != eval(data.indexOf('[/je]')+5)){
						$("#"+div).html(data.substr(fin_msj+5));	
					}
					eval(data.substr(4,fin_msj-4));		
				}else{
					$("#"+div).html(data);
				}
		   }
		 });
	}
}

/*Genera la cadena URL de los form elements*/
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

/*Eliminar un registro*/
function feliminar(frm,clase,accion,div,params){
	if (!confirm(_ELIMINA_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		getPage(frm,clase,accion,div,params);
		return true;
	}
}
/*Eliminar varios registro*/
function feliminarm(frm,clase,accion,div,params){
	if (!confirm(_ELIMINAM_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		return true;
	}
}
/*Editar un registro*/
function feditar(frm,clase,accion,div,params){
	var chk = false;
	var i = 0;
	if(typeof frm.sel_row!="undefined"){
		if(typeof frm.sel_row.value!="undefined");
				if(frm.sel_row.checked==true) chk = true;	
		else{
			while(typeof frm.sel_row[i]!="undefined"){
				if(frm.sel_row[i].checked==true) chk = true;
				i=i+1;
			}
		}
		if(!chk){
			alert(_SELECCIONE_);
			return false;
		}else{
			getPage(frm,clase,accion,div,params);
		}
	}
}
/*Show submenu*/
function showsm(menu,obj){
	document.getElementById(menu).style.display = 'inline';	
	document.getElementById('smenu_0').style.display = 'none';	
}
/*Oculta submenu */
function hidesm(obj){
	var i = 1;
	while(document.getElementById('smenu_'+i)){
		document.getElementById('smenu_'+i).style.display = 'none';
			var j = 1;
			while(document.getElementById('s'+i+'_'+j)){
					document.getElementById('s'+i+'_'+j).className  = 'btn_sub_off';
				j++;
			}
		i++;
	}
	document.getElementById('smenu_0').style.display = 'inline';
	
	var i = 0;
	while(document.getElementById('it'+i)){
		document.getElementById('it'+i).className  = 'btn_pri_off';
		i++;
	}	
	obj.className = 'btn_pri_on';
}
/*Sub menu*/
function sm(obj,i){
	var j = 1;
	while(document.getElementById('s'+i+'_'+j)){
			document.getElementById('s'+i+'_'+j).className  = 'btn_sub_off';
		j++;
	}
	obj.className  = 'btn_sub_on';
}

function ftabs(tab){
	if(tab == 'A'){
		document.getElementById('d_circuito').style.display='none';
		document.getElementById('d_control').style.display='none';
		document.getElementById('d_palestra').style.display='inline';
	}else if(tab=='P'){
		document.getElementById('d_circuito').style.display='none';
		document.getElementById('d_control').style.display='inline';
		document.getElementById('d_palestra').style.display='none';
	}else{
		document.getElementById('d_circuito').style.display='inline';
		document.getElementById('d_control').style.display='none';
		document.getElementById('d_palestra').style.display='none';
	}	
}
/*Aprobar un registro*/
function faprobar(frm,clase,accion,div,params){
	if (!confirm(_APRUEBA_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		//getPage(frm,clase,accion,div,params);
		return true;
	}
}
/*Desaprobar un registro*/
function fdesaprobar(frm,clase,accion,div,params){
	if (!confirm(_DESAPRUEBA_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		//getPage(frm,clase,accion,div,params);
		return true;
	}
}

/*Destacar*/
function fdestacar(frm,clase,accion,div,params){
	if (!confirm(_DESTACA_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		//getPage(frm,clase,accion,div,params);
		return true;
	}
}
/*no desycar un registro*/
function fndestacar(frm,clase,accion,div,params){
	if (!confirm(_NDESTACA_)){
		return false;
	}else{
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(8,accion.length); 
		accion = 'listar'+accion;
		alert(_EXITO_);
		//getPage(frm,clase,accion,div,params);
		return true;
	}
}


/*Estado*/
function festado(frm,clase,accion,div,params){
	
		getPage(frm,clase,accion,div,params);
		accion = accion.substr(6,accion.length); 
		accion = 'listar'+accion;
		//alert(_EXITO_);
		//alert(accion);
		getPage(frm,clase,accion,div,params);
		return true;
}
