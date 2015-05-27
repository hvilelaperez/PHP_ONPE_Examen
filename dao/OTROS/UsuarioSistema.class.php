<?php
require_once ("librerias/securimage/securimage.php");
//init_set('display_errors',1)

class UsuarioSistema extends core {


	public function Loguear($params) {
		
		if ($params["dni"] == _USUARIO_ADM)
			$sql = "SELECT * 
			FROM Usuario_Sistema U
			WHERE Dni='".$params["dni"]."' AND PassUsuario='".$params["contrasena"]."'";
		else 
			$sql = "SELECT * 
			FROM Usuario_Sistema U
			LEFT JOIN Postulante P ON U.IDUSUARIO = P.IDUSUARIO 
			WHERE GRUPOVOTACION ='".$params["grupovotacion"]."' AND Cup='".$params["cup"]."' AND Dni='".$params["dni"]."' AND PassUsuario='".$params["contrasena"]."'";

			
		$rsUsuario = $this->getDb()->Execute($sql);

		/*if ($rsUsuario->RecordCount()==0)
		{
			$this->getSmarty()->assign("usuario_logueado", "N");
			$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
			echo $retorna;
			return;
		}*/
				
		/*Seccion cuando todo está conforme para realizar el flujo normal*/
		$usuario[ ] = $rsUsuario->fields;
		$this->getSmarty()->assign("usuario_logueado", "S");
		
		
		if ($usuario[0]["TIPOUSUARIO"] == 99) $this->LogueoAdministrador($params,$usuario);
		elseif ($usuario[0]["TIPOUSUARIO"] == 1) $this->LogueoPostulante($params,$usuario);

    }
	
	public function LogueoAdministrador($params,$usuario) {
		$retorna = $this->getSmarty()->fetch( "pantalla_principal_html.tpl", $cache_id );
		echo $retorna;
	}
	
	public function LogueoPostulante($params,$usuario) {
		/*if ($this->ValidarFechaHoraCierreExamen()) return;
		if ($this->ValidarPostulanteTerminoExamen($usuario[0]["IDUSUARIO"])) return;
		if (!$this->ValidarExamenIniciado()) return;*/
		
		//validar si ya existe un orden para el postulante ingresado
		$sqlValidarExamenPostulante = "SELECT *  
									  FROM ExamenPostulante EP 
									  INNER JOIN Postulante P ON EP.IdPosReg = P.IdPosReg
									  WHERE P.IDUSUARIO = ".$usuario[0]["IDUSUARIO"];
					  
		$rsValidarExamenPostulante = $this->getDb()->Execute($sqlValidarExamenPostulante);
		
		if (!$rsValidarExamenPostulante->RecordCount())
		{
			$sqlNuevoOrden =
			"select 
			(SELECT NVL(MAX(idExaPos)+1,1) FROM ExamenPostulante) AS idExaPos,
			1 AS idExaTipo,
			(SELECT idPosReg FROM Postulante WHERE IDUsuario = '".$usuario[0]["IDUSUARIO"]."') AS idPosReg,
			idPreReg, dbms_random.value(1,100000) AS OrdenPregunta,
			0 idOpcReg
			from Preguntas P ORDER BY OrdenPregunta";
			
			$rsNuevoOrden = $this->getDb()->Execute($sqlNuevoOrden);
			$IDPOSREG = $rsNuevoOrden->fields['IDPOSREG'];
							
			$indiceNuevoOrden = 0;
			while (!$rsNuevoOrden->EOF) {
				$resultNuevoOrden[ ] = $rsNuevoOrden->fields;
				$rsNuevoOrden->MoveNext();

					$sqlInsert = "INSERT INTO ExamenPostulante(idExaTipo, idPosReg, idPreReg, OrdenPregunta, idOpcReg) 
								VALUES(".$resultNuevoOrden[$indiceNuevoOrden]['IDEXATIPO'].", ".$resultNuevoOrden[$indiceNuevoOrden]['IDPOSREG'].", ".$resultNuevoOrden[$indiceNuevoOrden]['IDPREREG'].", ".($indiceNuevoOrden+1).", ".$resultNuevoOrden[$indiceNuevoOrden]['IDOPCREG'].")";

					$this->getDb()->Execute($sqlInsert);

				
				$indiceNuevoOrden++;
			}
		}
		
		$sqlExamenPostulante =
		"SELECT EP.idExaPos, EP.idExaTipo, EP.idPosReg, EP.idPreReg, EP.OrdenPregunta, EP.idOpcReg,
		p.nombrepregunta, r.idopcreg, r.nombrerespuesta
		FROM ExamenPostulante EP
		INNER JOIN Preguntas P ON EP.IDPREREG = P.IDPREREG
		LEFT JOIN opcionesrpta R ON EP.IDPREREG = R.IDPREREG
		WHERE ep.idposreg = ".$usuario[0]["IDPOSREG"]." 
		ORDER BY ep.ordenpregunta, r.numeroordenrespuesta";
		
		$rsExamenPostulante = $this->getDb()->Execute($sqlExamenPostulante);
		while (!$rsExamenPostulante->EOF) {
			$resultExamenPostulante[ ] = $rsExamenPostulante->fields;
			$rsExamenPostulante->MoveNext();
		}

		$sqlPreguntasPostulante =
		"SELECT EP.idExaPos, EP.idExaTipo, EP.idPosReg, EP.idPreReg, EP.OrdenPregunta, EP.idOpcReg,
		p.nombrepregunta, p.cantidadopciones 
		FROM ExamenPostulante EP
		INNER JOIN Preguntas P ON EP.IDPREREG = P.IDPREREG
		WHERE ep.idposreg = ".$usuario[0]["IDPOSREG"]." 
		ORDER BY ep.ordenpregunta";
		
		$rsPreguntasPostulante = $this->getDb()->Execute($sqlPreguntasPostulante);
		while (!$rsPreguntasPostulante->EOF) {
			$resultPreguntasPostulante[ ] = $rsPreguntasPostulante->fields;
			$rsPreguntasPostulante->MoveNext();
		}
		
		/*$tiemporestante = date('s',strtotime(_FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN) - strtotime(date("Y/m/d G:i:s"))));
		$this->getSmarty()->assign( "tiemporestante",$tiemporestante);*/
		
		$fechaHoraActual = date("Y/m/d G:i:s");
		$fechaHoraCierre = _FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN;

		$this->getSmarty()->assign( "fechaHoraActual",$fechaHoraActual);
		$this->getSmarty()->assign( "fechaHoraCierre",$fechaHoraCierre);
		
		$this->getSmarty()->assign( "idpostulante",$usuario[0]["IDPOSREG"]);
		$this->getSmarty()->assign( "bloquepregunta",1);  // inicial
		$this->getSmarty()->assign( "lista_preguntas_postulante", $resultPreguntasPostulante);	
		$this->getSmarty()->assign( "lista_examen_postulante", $resultExamenPostulante);	
		$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
		echo $retorna;
	}
	
	public function ValidarFechaHoraCierreExamen() {
		$dFechaHoraServidor = strtotime(date("Y/m/d G:i:s"));
		$dfechaLimiteHoraExamen   = strtotime(_FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN);

		if($dFechaHoraServidor >= $dfechaLimiteHoraExamen)
		{
			$this->getSmarty()->assign( "examen_cerrado", "S");
			$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
			echo $retorna;
			return true;
		}
		return false;
	}

	public function ValidarExamenIniciado() {
		$dFechaHoraServidor = strtotime(date("Y/m/d G:i:s"));
		$dfechaHoraInicioExamen   = strtotime(_FECHA_INICIO_EXAMEN." "._HORA_INICIO_EXAMEN);

		if($dfechaHoraInicioExamen >= $dFechaHoraServidor)
		{
			$this->getSmarty()->assign( "examen_iniciado", "N");
			$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
			echo $retorna;
			return false;
		}
		return true;
	}
	
	public function ValidarPostulanteTerminoExamen($usuario) {
		$sqlValidarPostulanteTermino = "SELECT *  
									  FROM Postulante P 
									  INNER JOIN USUARIO_SISTEMA U ON U.IdUsuario = P.IdUsuario
									  WHERE P.CIERREEXAMEN=1 AND P.IDUSUARIO = ".$usuario;
			

		$rsValidarPostulanteTermino = $this->getDb()->Execute($sqlValidarPostulanteTermino);
		
		if ($rsValidarPostulanteTermino->RecordCount())
		{
			$this->getSmarty()->assign( "usuario_termino_examen", "S");
			$retorna = $this->getSmarty()->fetch( "OTROS/examen_postulante.tpl", $cache_id );
			echo $retorna;
			return true;
		}
		return false;
	}
	
	
	public function ValidarLogin($params) {

	   $captcha = $params['cpt'];
                                                                              
	   $securimage = new Securimage();
	   if ($securimage->check($captcha) == false)
	   {              
			$captcha_incorrecto = "S";
			echo "captchaincorrecto_".$captcha_incorrecto;
			return;
	   }
	
		if ($params["dni"] == _USUARIO_ADM)
			$sql = "SELECT * 
			FROM Usuario_Sistema U
			WHERE Dni='".$params["dni"]."' AND PassUsuario='".$params["contrasena"]."'";
		else 
			$sql = "SELECT * 
			FROM Usuario_Sistema U
			LEFT JOIN Postulante P ON U.IDUSUARIO = P.IDUSUARIO 
			WHERE GRUPOVOTACION='".$params["grupovotacion"]."' AND Cup='".$params["cup"]."' AND Dni='".$params["dni"]."' AND PassUsuario='".$params["contrasena"]."'";
			
		
		$rsUsuario = $this->getDb()->Execute($sql);
		$usuario[] = $rsUsuario->fields;

		if ($rsUsuario->RecordCount()==0)
		{
			$usuario_logueado = "N";
			echo "usuariologueado_".$usuario_logueado;
			return;
		}

		//Validacion para usuario disntinto de administrado
		if ($params["dni"]!=_USUARIO_ADM)
		{
			//ValidarFechaHoraCierreExamen
			$dFechaHoraServidor = strtotime(date("Y/m/d G:i:s"));
			$dfechaLimiteHoraExamen   = strtotime(_FECHA_LIMITE_EXAMEN." "._HORA_LIMITE_EXAMEN);

			if($dFechaHoraServidor >= $dfechaLimiteHoraExamen)
			{
				$examen_cerrado = "S";
				echo "examencerrado_".$examen_cerrado;
				return;
			}
		}
		
		//Validacion para usuario disntinto de administrado
		if ($params["dni"]!=_USUARIO_ADM)
		{
			//ValidarExamenIniciado
			$dFechaHoraServidor = strtotime(date("Y/m/d G:i:s"));
			$dfechaHoraInicioExamen   = strtotime(_FECHA_INICIO_EXAMEN." "._HORA_INICIO_EXAMEN);

			if($dfechaHoraInicioExamen >= $dFechaHoraServidor)
			{
				$examen_iniciado = "N";
				echo "exameniniciado_".$examen_iniciado;
				return;
			}
		}
		
		//ValidarPostulanteTerminoExamen
		$sqlValidarPostulanteTermino = "SELECT *  
									  FROM Postulante P 
									  INNER JOIN USUARIO_SISTEMA U ON U.IdUsuario = P.IdUsuario
									  WHERE P.CIERREEXAMEN=1 AND P.IDUSUARIO = ".$usuario[0]["IDUSUARIO"];

		$rsValidarPostulanteTermino = $this->getDb()->Execute($sqlValidarPostulanteTermino);
		
		if ($rsValidarPostulanteTermino->RecordCount())
		{
			$usuario_termino_examen = "S";
			echo "usuarioterminoexamen_".$usuario_termino_examen;
			return;
		}
		
		// Se valida conexiones si es diferente de adm
		if ($params["dni"] != _USUARIO_ADM)
			$this->ValidarUsuarioBaseDatos($params, $usuario);
		
	}

	public function ValidarUsuarioBaseDatos($params, $usuario)
   {
      
      
      /* Validar la session del usuario de forma manual
      // Primero se debe verificar si el usuario tiene el archivo tmponpe2015.xml para verificar 
      // el numero de conexion que tuvo en su momento */
      
      //$rutatmp = sys_get_temp_dir();
      //var_dump(split("=",$_SERVER["HTTP_COOKIE"]));exit;
      
      $arrcookie = split("=", $_SERVER["HTTP_COOKIE"]);
      $ses_id    = $arrcookie[1];
      
      //echo 'Archivo ' .$ses_id ." ".  $rutatmp."tmponpe2015.xml";
      // Ahora se debera buscar en la base de datos, si no lo encuentra se debera desactivar todos los registros        
      $sqlUsuarioSession = "Select idusuario, sessiononpe 
                                                        from Usuario_Conecta 
                                                        where idusuario = " . $usuario[0]["IDUSUARIO"] . " 
                                                        and activo = 1
                                                        and sessiononpe = '" . $ses_id . "'";
      
      //echo $sqlUsuarioSession;    
      
      $rsUsuarioSession = $this->getDb()->Execute($sqlUsuarioSession);
      
      // Pregunta si la variable tiene valor que todo del archivo de la maquina del usuario
      
      if ($rsUsuarioSession->RecordCount() == 0) {
        
         $sqlUsuarioActivo = "Select count(*) as CntConexiones, idusuario
                                                from Usuario_Conecta where idusuario = " . $usuario[0]["IDUSUARIO"] . " and activo = 1 group by idusuario";
         $rsUsuarioActivo  = $this->getDb()->Execute($sqlUsuarioActivo);
        
         if ($rsUsuarioActivo->RecordCount()) {
            
            // Solo se debe cambiar el campo de activo
            $sqlUpdate = "Update Usuario_Conecta set activo = 0 where idusuario = " . $usuario[0]["IDUSUARIO"] . " ";
            $this->getDb()->Execute($sqlUpdate);
            
            $Desconecta_Usuario = "N";
            echo "desconectausuario_" . $Desconecta_Usuario;
            return;

            
         } else {
            //No existe la session, eliminar todo
            //$sqlDelete = "Delete Usuario_Conecta where idusuario = ".$usuario[0]["IDUSUARIO"]." ";
            //$this->getDb()->Execute($sqlDelete);
            
            // Solo se debe cambiar el campo de activo
            $sqlUpdate = "Update Usuario_Conecta set activo = 0 where idusuario = " . $usuario[0]["IDUSUARIO"] . " ";
            $this->getDb()->Execute($sqlUpdate);
            
            // Se procede a crear una nueva session
            $ses_id    = session_id();
            $sqlInsert = "INSERT INTO Usuario_Conecta (idusuario, fecharegistro, conexion, sessiononpe) 
                                    VALUES('" . $usuario[0]["IDUSUARIO"] . "',systimestamp,1,'" . $ses_id . "')";
            $this->getDb()->Execute($sqlInsert);
            
            $Desconecta_Usuario = "S";
            echo "desconectausuario_" . $Desconecta_Usuario;
            return;
         }
        
      }
      
      else {
         $Desconecta_Usuario = "S";
         echo "desconectausuario_" . $Desconecta_Usuario;
         return;
        
      }
      
   }

   
   public function ValidarUsuarioActivo($params)
   {
	  $hdnPos = $params["hdnPos"];
      $arrcookie = split("=", $_SERVER["HTTP_COOKIE"]);
      $ses_id    = $arrcookie[1];

      $sqlPostulante = "SELECT IDUSUARIO FROM POSTULANTE WHERE IDPOSREG = ".$hdnPos." ";
      $rsPostulante  = $this->getDb()->Execute($sqlPostulante);
      $postulante[ ] = $rsPostulante->fields;
      
      //echo 'Archivo ' .$ses_id ." ".  $rutatmp."tmponpe2015.xml";
      // Ahora se debera buscar en la base de datos, si no lo encuentra se debera desactivar todos los registros        
      $sqlUsuarioSession = "Select idusuario, sessiononpe from Usuario_Conecta where activo = 1 and sessiononpe = '".$ses_id."' and idusuario = " . $postulante[0]["IDUSUARIO"] . " ";
      //echo $sqlUsuarioSession;    
      $rsUsuarioSession  = $this->getDb()->Execute($sqlUsuarioSession);
      
      // Pregunta si la variable tiene valor que todo del archivo de la maquina del usuario
      
      if ($rsUsuarioSession->RecordCount() == 0) {
         $Session_Activa = "N";
         echo "sessionactiva_" . $Session_Activa;
         return;
      }
   }

	
	public function limpiarDiv() {
        echo "";
    }	
	
}