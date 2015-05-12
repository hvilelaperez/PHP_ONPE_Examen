//Funcion para refrescar el código captcha en la interfaz de ingreso al sistema
function reloadCaptcha()
{
	$('#siimage').attr("src",'librerias/securimage/securimage_show.php?sid=' + Math.random());
}

//Funcion detectar digitación de tecla "Enter" en la interfaz de ingreso al sistema
function ingresar(e)
{ 
	var whichCode = (window.Event) ? e.which : e.keyCode; 
	if (whichCode == 13)
	{
		javascript:getPage(document.formulario,'actionTAB_USUARIO','loginUsuario','pagina','');
	} 
}
// Detectar binario para habilitacion de opción de subir archivo
function detectar(bin)
{
	if(bin==1)
		$('#file_upload').hide();
}