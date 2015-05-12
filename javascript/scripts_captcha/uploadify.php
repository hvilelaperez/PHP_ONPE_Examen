<?php session_start();
chdir('../');

require 'config/config.php';
require 'core/include.php';
ini_set('display_errors',1);
/*
Uploadify v3.1.0
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
Released under the MIT License <http://www.opensource.org/licenses/mit-license.php> 
*/

// Define a destination
$targetFolder = '/' . _sysb_folder . 'files/sorteo_normal'; // Relative to the root
//$targerFolder = _sysb_path_archivo; 
 //$targetPath = $_SERVER['DOCUMENT_ROOT'] . $_REQUEST['folder'] . '/';
 //echo $_SERVER['DOCUMENT_ROOT'];

/*if(isset($_SESSION))
	print_r($_SESSION);*/

/*echo $_SESSION['id_usuario'] . '<br/>';
echo $_SESSION['nom_usuario'] . '<br/>';
echo $_SESSION['odpe_usuario'] . '<br/>'; */
//echo $_POST['usr'];die();
 
if (!empty($_FILES))
{
	$tempFile = $_FILES['Filedata']['tmp_name'];
	$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
	$targetFile = rtrim($targetPath,'/') . '/' . $_FILES['Filedata']['name'];
	
	// Validate the file type
	$fileTypes = array('log'); // File extensions
	$fileParts = pathinfo($_FILES['Filedata']['name']);
			
	if(!in_array($fileParts['extension'],$fileTypes))
	{
		$error =  true;
		$merror = 'Tipo de Archivo Inválido';		
		echo '0';
		die();
		//echo $targetFile;
	}
	
	// Logica para desencriptar archivo
	
	$rs = '';
	$bolos = '';
		
	$fichero = file($_FILES['Filedata']['tmp_name']);
	$rows = count($fichero);
	$clave = '200302ONPE25857353GI';	
	
	for($h=0; $h<$rows; ++$h)
	{		
		$string = $fichero[$h];
		//echo strlen($string).'<br/>';		
		for($i=1; $i<strlen($string)-1; ++$i)
		{		
			$r =  substr($clave, ( ($i % strlen($clave)) ),1);	
			$rs .=  chr( ord($string[$i-1])   - ord($r) - (ord($h+1) -20));
			//$valorlinea .= $rs;
			// 1 - Logica para obtener el proceso electoral, tipo de archivo y bolos desde la segunda fila del log.
			
			
			// fin 1
		}
		/*if($h == $rows - 1 )
			$valorlinea = '';*/
		//$rs.= "<br/>";
		//echo "<br/>".$rs;
		//echo "<br/>";
	}
	//echo $tipoa.'  proceso elect: '.$proc . ' , BOLOS: ' . $bolos;
	//echo $rs.'<br/>';
	// Fin de la lógica para desencriptar archivo
	
	
	// VALIDACIONES DE ARCHIVO
	$error = false;
	/*echo '<br/>'.substr($rs,2,4).'<br/>'.substr($rs,8,4) . '<br/>'.substr($rs,16,4) . '<br/>'.substr($rs,24,4). '<br/>'.substr($rs,36,4) . '<br/>'.substr($rs,48,4) . '<br/>'.substr($rs,60,4) . '<br/>'.substr($rs,72,4) . '<br/>'.substr($rs,84,4) . '<br/>'.substr($rs,96,4);*/
	
	// Validando el Key igual para todas las filas de texto que contiene el archivo
	$keys = array(substr($rs,2,4),substr($rs,8,4),substr($rs,16,4),substr($rs,24,4),substr($rs,36,4),substr($rs,48,4),substr($rs,60,4),substr($rs,72,4),substr($rs,84,4),substr($rs,96,4));
	
	for($x=0; $x<10; ++$x)
	{
		if($x !=9)
		{
			if($keys[$x] != $keys[$x+1] ) 
			{
				$error = true;
				$merror = 'Archivo dañado';
			}
		}
	}
					
	// Capturar Proceso Electoral
	$nproc = substr($rs,12,2);
	// Capturar Tipo Archivo
	$tipoa = substr($rs,21,1);
	// Capturar Odpe
	$cododpe = substr($rs,28,6);
	// Capturar Usuario 
	$idusuario = $_POST['usr'];
	
	$bolos.= substr($rs,44,2) . ',';
	$bolos.= substr($rs,56,2) . ',';
	$bolos.= substr($rs,68,2) . ',';
	$bolos.= substr($rs,80,2) . ',';
	$bolos.= substr($rs,92,2) . ',';
	$bolos.= substr($rs,104,2);
	// Validaciones reemplazar por funciones oracle
	// BOLOS <= 25
	
	// Validando tipo de archivo
	if($tipoa != '1')
	{
		$error = true;
		$merror = '2';	
	}
	// Obteniendo datos de proceso electoral
	
	$sqlp =  'SELECT C_DESCRIPCION,N_PROC_ELEC_PK FROM MAE_PROCESO_ELECTORAL '; 
    $sqlp.=  'WHERE C_PROC_ELEC LIKE \''. $nproc .'\'';
		
	$res = $db->getAll($sqlp);	
	$nomproceso =  $res[0]['C_DESCRIPCION'];
	$idproceso = $res[0]['N_PROC_ELEC_PK'];
					
	/*if($idproceso == '')
	{
		$error = true;
		$merror = 'Archivo dañado proceso...';	
	}*/
	
	// Validando odpe
	$sqlo = 'SELECT * FROM MAE_ODPE WHERE C_ODPE LIKE \''.$cododpe.'\'';
	
	$res_odpe = $db->getAll($sqlo);
	$idodpe = $res_odpe[0]['N_ODPE_PK'];
	$nomodpe = $res_odpe[0]['C_DESCRIPCION'];
	 	
	if($idodpe == '')
	{
		$error = true;
		$merror = 'Archivo dañado p odpe';			
	}
	// Validando idusuario
	if(!is_numeric($_POST['usr']))
	{
		echo 'Error Fatal Usuario incorrecto';
		die();	
	}
	// Validando relaciones usuario odpe y proceso electoral
	$val_1 = 'SELECT PKG_ARCHIVO.FN_VALIDAR_PROCESO_E('. $idusuario .',\''.$nproc .'\') AS EXIST FROM DUAL';
	$res_val1 = $db->getAll($val_1);
	
	if($res_val1[0]['EXIST'] !=1 )
	{
		$error = true;
		$merror  = 'Proceso	electoral incorrecto';
	}
	
	$val_2 = 'SELECT PKG_ARCHIVO.FN_VALIDAR_USUARIO_ODPE('. $idusuario .',\''.$cododpe .'\') AS EXIST FROM DUAL';
	$res_val2 = $db->getAll($val_2);
	
	if($res_val2[0]['EXIST'] !=1 )
	{
		$error = true;
		$merror  = 'Proceso	electoral incorrecto';
	}
	
	// Validando si ya se subió el archivo anteriormente
	$val_3 = 'SELECT COUNT(*) REGISTRO FROM TAB_ARCHIVO WHERE ';
	$val_3.= 'N_PROC_ELEC_PK = ' . $idproceso .' AND N_TIPO_ARCHIVO_PK = ' . $tipoa;
	$val_3.= ' AND N_ODPE_PK = '.$idodpe;
	$res_val3 = $db->getAll($val_3);
	//echo $val_3.'<br/>';
	//echo 'valor: '.$res_val3[0]['REGISTRO'];
	
	if($res_val3[0]['REGISTRO'] > 0)
	{
		$error = true;
		$merror = 'EL archivo ya ha sido subido';	
	}
	
	if(!$error)
	{
		// Subir Archivo
		move_uploaded_file($tempFile,$targetFile);
		
		// Imprimiendo cadena con datos desencriptados
		$chain = $nomproceso . '!';
		$chain .= $nomodpe . '!';
		$chain .= $bolos . '!';	
						
		$isql = 'CALL PKG_ARCHIVO.INSERTAR_DATA_ARCHIVO';
		$isql .="('".$_FILES['Filedata']['name']."','". $targetFolder ."',$tipoa,$idproceso,$idodpe,$idusuario,'$bolos')";
		//echo $isql;				
		$db->execute($isql);
		
		echo $chain;
		
	}else{		
			echo $merror;
		 }
}
?>