<?php session_start();
/*
Uploadify v3.1.0
Copyright (c) 2012 Reactive Apps, Ronnie Garcia
Released under the MIT License <http://www.opensource.org/licenses/mit-license.php> 
*/

// Define a destination
$targetFolder = '/slog/files'; // Relative to the root

if (!empty($_FILES)) {
	$tempFile = $_FILES['Filedata']['tmp_name'];
	$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
	$targetFile = rtrim($targetPath,'/') . '/' . $_FILES['Filedata']['name'];
	
	// Validate the file type
	$fileTypes = array('log'); // File extensions
	$fileParts = pathinfo($_FILES['Filedata']['name']);
	
	// Logica para desencriptar archivo
	
	$rs = '';
	$fichero = file($_FILES['Filedata']['tmp_name']);
	$rows = count($fichero);
	$clave = '200302ONPE25857353GI';	
	
	for($h=0; $h<$rows; ++$h)
	{		
		$string = $fichero[$h];
				
		for($i=1; $i<strlen($string)-1; ++$i)
		{		
			$r =  substr($clave, ( ($i % strlen($clave)) ),1);	
			$rs .=  chr( ord($string[$i-1])   - ord($r) - (ord($h+1) -20));
			
			// 1 - Logica para obtener el proceso electoral desde la segunda fila del log.
			if($i == strlen($string)-2)
			{	
				if($h==1)
				{
					$proc = substr($rs,6,7);	
				}	
			}
			// fin 1
		}
		$rs.= "<br/>";
		
	}
	echo $rs.'  proceso elect: '.$proc;
		
	// Fin de la lógica para desencriptar archivo
	
	/*
	if(in_array($fileParts['extension'],$fileTypes)) {
		move_uploaded_file($tempFile,$targetFile);
		echo $targetFile;
	} else {
		echo 'Invalid file type.';
	}*/
}
?>