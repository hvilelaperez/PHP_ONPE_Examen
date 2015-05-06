<?php

class ExamenPostulante extends core
{

	public function GrabarExamenPostulante($params) {
		$sqlUpdate = "UPDATE ExamenPostulante 
						SET idOpcReg = ".$params["IDOPCREG"]." 
						WHERE idExaPos = ".$params["IDEXAPOST"]." AND idPregReg = ".$params[""];

		$this->getDb()->Execute($sqlUpdate);
		
		echo "Examen Registrado";
	}

    public function verificarExisteImagenActa( $nroMesa, $tipo_proc ) {

        #Imagen 
        $rsImagenActa = $this->getImagenActa_InstSufragio( $nroMesa, "OTROS" ); #Imagenes de Acta Regional

        if ( !is_array( $rsImagenActa ) ) {
            $_result = 0;
        } else {
            if ( ($rsImagenActa[ "CESTADO_ACTA" ] == 'A') || ($rsImagenActa[ "CESTADO_ACTA" ] == 'B') || ($rsImagenActa[ "CESTADO_ACTA" ] == 'C') ) {
                $_result = 0;
            } else {
                $_mostrar_img_ac = false;
                $cntroCmputo = $rsImagenActa[ "CCENT_COMPU" ];
                $nmbreArchivo = $rsImagenActa[ "NMBRE_IMG" ];
                $_path_imagen_dir_ac = _PATH_IMG . "AC/" . $cntroCmputo . "/CNO/";

                $_path_imagen_dir_ao = _PATH_IMG . "AO/" . $cntroCmputo . "/CNO/"; //DIRECTORIO PARA LAS IMAGENES OBSERVADAS O ENVIADAS AL JEE

                $nmbreArchivoTmp = $nmbreArchivo;
                $nmbreArchivo = substr( $nmbreArchivo, 0, strlen( $nmbreArchivo ) - 4 );
                $nmbreArchivoAO = "AO" . substr( $nmbreArchivoTmp, 2, strlen( $nmbreArchivoTmp ) - 6 );
                //	VERIFICAMOS SI EXISTE IMAGEN EN PDF PARA EL ACTA EN ESTA ELECCION
                if ( file_exists( $_path_imagen_dir_ac . $nmbreArchivo . '.pdf' ) ) {
                    $_mostrar_img_ac = true;
                } else {
                    //  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
                    if ( file_exists( $_path_imagen_dir_ac . $nmbreArchivo . '.TIF' ) ) {
                        $_mostrar_img_ac = true;
                    } else {
                        //	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
                        $_mostrar_img_ac = false;
                    }
                }
                //	VERIFICAMOS SI EXISTE IMAGEN EN PDF PARA EL ACTA EN ESTA ELECCION
                if ( file_exists( $_path_imagen_dir_ao . $nmbreArchivoAO . '.pdf' ) ) {
                    $_mostrar_img_ao = true;
                } else {
                    //  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
                    if ( file_exists( $_path_imagen_dir_ao . $nmbreArchivoAO . '.TIF' ) ) {
                        $_mostrar_img_ao = true;
                    } else {
                        //	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
                        $_mostrar_img_ao = false;
                    }
                }

                $_result = 1;

                if ( $_mostrar_img_ac || $_mostrar_img_ao ) {
                    $_result = 2;
                }
            }
        }

       

        return $_result;
    }

    #Mostrar Actas por Ubigeo

    public function displayActas( $params ) {
        $elec = $params[ "elec" ];
        $tipoElec = $params[ "tipoElec" ];
        $tipoProc = $params[ "tipoProc" ];
        $ubigeo = $params[ "ubigeo" ];
        $actasPor = $params[ "actasPor" ];

        $ubigeoLocal = $params[ "ubigeoLocal" ];
        $elec_directo = $params[ "elec_directo" ];
        $_page = $params[ "page" ];

		$local = $this->getLocalVotacionxId($actasPor);
		if (count($local))
		{
			$dirLocal = $local[0]["TDIRE_LOCAL"];
			$nomLocal = $local[0]["TNOMB_LOCAL"];
		}

        #Primero obtenemos los nombres de los ubigeos
        $vProv = substr( $ubigeo, 4, strlen( $ubigeo ) ); #verifica si es una provincia
        if ( $vProv == '00' ) {
            $utipo = 'prov';
        }
        $cache_id_agregado = $tipoElec . "-" . $tipoProc . "-" . $ubigeo . "-" . $actasPor . "-" . $_page;

        $cache_id = "OTROS/Actas-Ubigeo-detalle-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            #nombre de los ubigeos
            $objUbi = new ubigeo();
            $objUbi->setDb( $this->getDb() );
            $objUbi->setSmarty( $this->getSmarty() );
			
			/* Se toma como fijo '01' pero podria ser otro valor realmente, solo es para cargar el ubigeo
			independientemente del tipo de proceso */
			$objUbi->getDescUbigeo( $ubigeo, "", $utipo );
			/*if ($tipoElec == "")
				$objUbi->getDescUbigeo( $ubigeo, "01", $utipo );
			else
				$objUbi->getDescUbigeo( $ubigeo, $tipoElec, $utipo );*/
			
            if ( $actasPor == "0" || $actasPor == "1" ) {
                $arrayMesas = $this->getMesasXUbigeo( $ubigeo, $actasPor, $tipoElec );
            } else {
                $arrayMesas = $this->getMesasXLocalVotacion( $ubigeoLocal, $actasPor, $tipoElec, $_page );
            }
            $arrMesasPag = $arrayMesas;
            $registros = @sizeof( $arrayMesas );
            unset( $arrayMesas );
            if ( $params[ "page" ] == '' || $params[ "page" ] == 0 ) {
                $params[ "page" ] = 1;
            }

            $arrMesasData = $this->php_data_array( $arrMesasPag, $params );
            $paginas = $this->getPaginas( get_class( $this ), 'displayActas', 'divDetalle', $params, $registros );

            $arrayMesas = $arrMesasData;
            $totMesas = $registros;
            #asignamos las variables al template
            $this->getSmarty()->assign( "_page_", $params[ "page" ] );
            $this->getSmarty()->assign( "_paginas_", $paginas );
            $this->getSmarty()->assign( "tipoElec", $tipoElec );
            $this->getSmarty()->assign( "totMesas", $totMesas );
            $this->getSmarty()->assign( "ubigeo", $ubigeo );
            $this->getSmarty()->assign( "dirLocal", $dirLocal );
            $this->getSmarty()->assign( "actasPor", $actasPor );
            $this->getSmarty()->assign( "nomLocal", $nomLocal );
            $this->getSmarty()->assign( "_mesas_", $arrayMesas );
        }

        $this->getSmarty()->display( "OTROS/Actas-Ubigeo-detalle-html.tpl", $cache_id );
    }

    #mostrar Actas por numero de Mesa
    #Mesas por ubigeo

    public function getMesasXUbigeo( $ubigeo, $tpoUbigeo, $tip_elec = '' ) {
        $arrayMsas = array( );
        $strElec = "";
        if ( $tip_elec == '03' )
            $strElec = "A";
        else if ( $tip_elec == '04' )
            $strElec = "O";

        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";


        if ( $tpoUbigeo == "0" ) {
            $ubigeo2 = substr( $ubigeo, 0, 4 ) . "%";
        } else {
            $ubigeo2 = $ubigeo;
        }

        $sql = "SELECT
    	        DISTINCT A.CNUME_MESA CNUME_MESA,'' EXISTE_IMAGEN 
    	        FROM AVANCE_ACTAS_OTROS A
                JOIN ACTA_ESTADO_OTROS AER ON (A.CCODI_UBIGEO = AER.CCODI_UBIGEO AND A.CNUME_MESA = AER.CNUME_MESA)
           	    AND A.CCODI_UBIGEO like '" . $ubigeo2 . "'" . $sqlElec;

        $rs = $this->getDb()->Execute( $sql );
        $indice = 0;
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $_result[ $indice ][ "EXISTE_IMAGEN" ] = $this->verificarExisteImagenActa( $_result[ $indice ][ "CNUME_MESA" ], "" );

            $indice++;
            $rs->MoveNext();
        }

        return $_result;
    }

    #Mesas por local de Votación

    public function getMesasXLocalVotacion( $ubigeo, $cdgoLcal, $tip_elec = '' ,$pag = 1) {
        $strElec = "";

        if ( $tip_elec == '03' )
            $strElec = "A";
        else if ( $tip_elec == '04' )
            $strElec = "O";

        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";

		$sql = "
					SELECT	DISTINCT 
					A.CNUME_MESA,'' EXISTE_IMAGEN 
					FROM AVANCE_ACTAS_OTROS A
					INNER JOIN CAB_MESA_OTROS CM ON (A.CCODI_UBIGEO = CM.CCODI_UBIGEO AND CM.CNUME_MESA = A.CNUME_MESA)
					WHERE	A.CCODI_UBIGEO = '" . $ubigeo . "'
					AND CM.CCODI_LOCAL = '" . $cdgoLcal . "'" . $sqlElec . " 
					ORDER BY A.CNUME_MESA ";

        $rs = $this->getDb()->Execute( $sql );

        $indice = 0;
		
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
			$_result[ $indice ][ "EXISTE_IMAGEN" ] = $this->verificarExisteImagenActa( $_result[ $indice ][ "CNUME_MESA" ], "" );
			
			if ( ($indice >= (($pag-1)*100)) && ($indice < ($pag*100)) )
				$_result[ $indice ][ "EXISTE_IMAGEN" ] = $this->verificarExisteImagenActa( $_result[ $indice ][ "CNUME_MESA" ], "" );

            $indice++;
            $rs->MoveNext();
        }

        return $_result;
    }

    #Mostrar Locales de Votación

    public function getLocalesVotacion( $params ) {
        $ubigeo = $params[ "ubigeo" ];
        $arrayLocales = array( );
        $tipoElec = $params[ "tipoElec" ];
        $tipoProc = $params[ "tipoProc" ];

        $cache_id_agregado = $ubigeo . "-" . $tipoElec . "-" . $tipoProc;
        $cache_id = "locales_combo.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            $sql = "";
            $sql = " SELECT * FROM cab_local_otros t
				WHERE t.ccodi_ubigeo = '" . $ubigeo . "' 
				ORDER BY TNOMB_LOCAL";
            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $tipoElec );
            $this->getSmarty()->assign( "_locales_votacion_", $_result );
        }

        $htmlText = $this->getSmarty()->fetch( "OTROS/locales_combo.tpl", $cache_id );

        echo $htmlText;
    }

	public function getLocalVotacionxId( $IdLocalVotacion ) {

          $sql = " SELECT * FROM cab_local_otros WHERE ccodi_local = '" . $IdLocalVotacion . "'";

            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }

        return $_result;
    }
	
    #Esta funcion sirve para imprimir las pestañas de Provincia y Distrito de la pantalla de actas

    public function getActaElectoralImprimePestañas( $numMsa, $tip_elec = '' ) {
        $strElec = "";
		/*if ( $tip_elec == '01' )
            $strElec = "PV";
		elseif ( $tip_elec == '02' )
            $strElec = "C";
        elseif ( $tip_elec == '03' )
            $strElec = "P";
        else if ( $tip_elec == '04' )
            $strElec = "D";*/

        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";

        $codigo_ubigeo = "";
        $sql = "
				SELECT DISTINCT A.CCODI_UBIGEO AS CCODI_UBIGEO,
				A.CNUME_MESA,A.CCOPIA_ACTA, 
				L.TNOMB_LOCAL AS NOMBRE_LOCAL, 
				L.TDIRE_LOCAL AS DIRECCION_LOCAL, L.CCODI_LOCAL,
				'OTROS' AS TIPO_PROCESO,
				1 AS ORDEN_TIPO_PROCESO
				FROM AVANCE_ACTAS_OTROS A
				INNER JOIN ACTA_ESTADO_OTROS E ON A.CCODI_UBIGEO = E.CCODI_UBIGEO AND A.CNUME_MESA = E.CNUME_MESA AND A.TELECCION = E.TELECCION
				INNER JOIN CAB_MESA_OTROS M ON A.CNUME_MESA=M.CNUME_MESA
				INNER JOIN CAB_LOCAL_OTROS L ON M.CCODI_LOCAL=L.CCODI_LOCAL
				WHERE A.CNUME_MESA='" . $numMsa . "' " . $sqlElec . " 
				order by ORDEN_TIPO_PROCESO " ;

        $rs = $this->getDb()->Execute( $sql );
        $i = 0;
        while ( !$rs->EOF ) {
            #recogemos los datos del primer ubigeo

			if ( $rs->fields[ "TIPO_PROCESO" ] == 'ABOG' )  {
                $tip_proc_arr = "ABOG";
                $nombre_elec = _NOMBRE_ELECCION_REGIONAL;
                $_titulo = "ABOGADOS";
            }
			elseif ( $rs->fields[ "TIPO_PROCESO" ] == 'OTROS' ) {
                $tip_proc_arr = "OTROS";
                $nombre_elec = _NOMBRE_ELECCION_MUNICIPAL;
                $_titulo = "OTROS";
            }

            $_ArrElecciones[ $i ][ "nombre" ] = $nombre_elec;
            $_ArrElecciones[ $i ][ "tip_proc" ] = $tip_proc_arr;

            if ( $i == 0 ) {
                $codigo_ubigeo = $rs->fields[ "CCODI_UBIGEO" ];
            }

            $i++;
            $rs->MoveNext();
        }
        $arrRows[ 0 ] = $codigo_ubigeo;
        $arrRows[ 1 ] = $_ArrElecciones;
        return $arrRows;
    }

    public function getActaElectoral( $numMsa, $tip_proc = '' ) {
        $strElec = "";
		/*if ( $tip_elec == '01' )
            $strElec = "PV";
        elseif ( $tip_elec == '02' )
            $strElec = "C";
        elseif ( $tip_elec == '03' )
            $strElec = "P";
        elseif ( $tip_elec == '04' )
            $strElec = "D";
		elseif ( $tip_elec == '' )
            $strElec = "PV";*/

        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";

        $arrRows = array( );

        $codigo_ubigeo = "";
        $sql = "SELECT DISTINCT A.CCODI_UBIGEO AS CCODI_UBIGEO,
				A.CNUME_MESA,A.CCOPIA_ACTA, A.NNUME_HABILM, ".$this->Observacion_Acta_Sql().",
				E.TOT_CIUDADANOS_VOTARON AS TOT_CIUDADANOS_VOTARON,
				L.TNOMB_LOCAL AS NOMBRE_LOCAL, 
				L.TDIRE_LOCAL AS DIRECCION_LOCAL, L.CCODI_LOCAL,
				E.CESTADO_ACTA_RES,A.TELECCION ";
		
		
		
			$sql .= "FROM AVANCE_ACTAS_OTROS A INNER JOIN ACTA_ESTADO_OTROS E ";
		
		$sql .=	"ON A.CCODI_UBIGEO = E.CCODI_UBIGEO AND A.CNUME_MESA = E.CNUME_MESA AND A.TELECCION = E.TELECCION
				INNER JOIN CAB_MESA_OTROS M ON A.CNUME_MESA=M.CNUME_MESA
				INNER JOIN CAB_LOCAL_OTROS L ON M.CCODI_LOCAL=L.CCODI_LOCAL
				WHERE A.CNUME_MESA='" . $numMsa . "' order by A.TELECCION desc";

		
        $rs = $this->getDb()->Execute( $sql );
        //$i = 0;
        while ( !$rs->EOF ) {
            #recogemos los datos del primer ubigeo

            $this->getSmarty()->assign( "_acta_elec_cod_ubigeo_", $rs->fields[ "CCODI_UBIGEO" ] );
            $this->getSmarty()->assign( "_acta_elec_num_mesa_", $rs->fields[ "CNUME_MESA" ] );
            $this->getSmarty()->assign( "_numero_copia_", $rs->fields[ "CCOPIA_ACTA" ] );
            $this->getSmarty()->assign( "_acta_elec_num_habiles_", $rs->fields[ "NNUME_HABILM" ] );
            
			/*Inicio de obtencion de estados por proceso y eleccion*/

				$sqlEstado1 = "SELECT DISTINCT ".$this->Observacion_Acta_Sql().", ESTADO FROM AVANCE_ACTAS_OTROS A WHERE CNUME_MESA = '$numMsa' and TELECCION = '".$rs->fields[ "TELECCION" ]."'";
				$rsEstado1 = $this->getDb()->Execute( $sqlEstado1 );
				while ( !$rsEstado1->EOF ) {
					$this->getSmarty()->assign( "_acta_elec_observacion_acta_1", $rsEstado1->fields[ "OBSERVACION_TXT" ] );
					$this->getSmarty()->assign( "_acta_elec_observacion_1", $rsEstado1->fields[ "OBSERVACION" ] );
					$_cestado_proc_txt_dist1 = $rsEstado1->fields[ "OBSERVACION_TXT" ];
					$rsEstado1->MoveNext();
				}

		     /*Fin de obtencion de estados por proceso y eleccion*/       
            
			$this->getSmarty()->assign( "_acta_elec_ciu_votaron_", $rs->fields[ "TOT_CIUDADANOS_VOTARON" ] );
            $this->getSmarty()->assign( "_acta_elec_nombre_local_", $rs->fields[ "NOMBRE_LOCAL" ] );
            $this->getSmarty()->assign( "_acta_elec_direccion_local_", $rs->fields[ "DIRECCION_LOCAL" ] );
            $this->getSmarty()->assign( "_acta_elec_codigo_local_", $rs->fields[ "CCODI_LOCAL" ] );
            $this->getSmarty()->assign( "_acta_elec_eleccion_", $rs->fields[ "TELECCION" ] );
            $this->getSmarty()->assign( "_acta_elec_estado_resolucion_", $rs->fields[ "CESTADO_ACTA_RES" ] );
            $this->getSmarty()->assign( "_acta_elec_estado_resolucion_", $rs->fields[ "CESTADO_ACTA_RES" ] );
            
            switch ( $_cestado_proc_txt_dist1 ) {
                case 'OBSERVADA':
                    $_desc_acta1 = "ACTA ELECTORAL PARA ENV&Iacute;O AL JEE";
                    break;
                case 'CONTABILIZADA NORMAL':
                    $_desc_acta1 = "ACTA ELECTORAL NORMAL";
                    break;
                case 'MESA NO INSTALADA':
                    $_desc_acta1 = "MESA NO INSTALADA";
                    break;
                case 'PENDIENTE':
                    $_desc_acta1 = "ACTA ELECTORAL PENDIENTE";
                    break;
                case 'CONTABILIZADA ANULADA':
                    $_desc_acta1 = "ACTA ELECTORAL ANULADA";
                    break;
            }
			

            $this->getSmarty()->assign( "_acta_elec_observacion_acta_desc_1", $_desc_acta1 );


            if ( strstr( $rs->fields[ "CESTADO_ACTA_RES" ], 'L'  ) ) {
                $this->getSmarty()->assign( "_acta_elec_ciu_votaron_2_", "#" );
            } else {
                if ( $rs->fields[ "TOT_CIUDADANOS_VOTARON" ] < 0 ) {
                    $this->getSmarty()->assign( "_acta_elec_ciu_votaron_2_", "#" );
                } else {
                    $this->getSmarty()->assign( "_acta_elec_ciu_votaron_2_", $rs->fields[ "TOT_CIUDADANOS_VOTARON" ] );
                }
            }
            $arrRows[ ] = $rs->fields;
            $rs->MoveNext();
        }

        return $arrRows;
    }

    #Votos de acta de la Revocatoria

    public function getVotos( $numMsa, $tip_elec = '' ) {

        $strElec = $tip_elec ;
        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";

        $sql = "SELECT A.CCODI_AUTO, A.CCODI_UBIGEO,A.CNUME_MESA, A.AUTORIDAD,
                A.BESTADO_AGRUPOL , A.TOTAL_VOTOS,
				A.BILEGIBLE, '' AS IMAGENAGRUPACION ,
                A.CTIPO_AGRUPOL 
				FROM AVANCE_ACTAS_OTROS A 
				WHERE 
                A.CCODI_AUTO NOT IN ('80','81','82') AND 
                A.CNUME_MESA='" . $numMsa . "'" . $sqlElec . " 
                ORDER BY A.NORDEN_CAND";

        $rs = $this->getDb()->Execute( $sql );

        $total_votos = 0;
        $con = 0;
        while ( !$rs->EOF ) {
            $result[ ] = $rs->fields;

			$autoridad = $result[ $con ][ "AUTORIDAD" ];
			$colegio = split("-",$autoridad);
			$result[ $con ][ "AUTORIDAD" ] = trim($colegio[1]);
			$result[ $con ][ "CANDIDATO" ] = trim($colegio[0]);
			//$result[ $con ][ "AUTORIDAD" ] = trim($colegio[1]); //"COLEGIOS PROFESIONALES ".substr(strtoupper($colegio[1]) ,strpos(strtoupper($colegio[1]),"PROFESIONALES")+3);
			
            $total_votos+=$rs->fields[ "TOTAL_VOTOS" ];

            if ( file_exists( _PATH_IMG_AGRUPACION_CNO . $result[ $con ][ "CCODI_AUTO" ] . ".jpg" ) )
                $result[ $con ][ "IMAGENAGRUPACION" ] = $result[ $con ][ "CCODI_AUTO" ] . ".jpg";
            else
                $result[ $con ][ "IMAGENAGRUPACION" ] = "onpe-chico.jpg";

            $rs->MoveNext();
            $con++;
        }
		
		$this->getSmarty()->assign( "VOTOS_VALIDOS_1", $total_votos );
		return $result;
    }

    #imagen de las actas

    public function getImagenActa_InstSufragio( $numMesa, $tipo_proc = '' ) {
        $strElec = "";
        $sqlElec = "";

        if ( $strElec != '' )
            $sqlElec = " AND T.TELECCION = '" . $strElec . "'";

        $sql = "SELECT T.CCODI_UBIGEO,T.CNUME_MESA,T.CCOPIA_ACTA,T.CCENT_COMPU,T.NMBRE_IMG,AE.CESTADO_ACTA ";
		
		$sql .= "FROM IMG_ACTAS_RESOLUCIONES_OTROS T 
					INNER JOIN ACTA_ESTADO_OTROS AE ";
		
				
        $sql .= "ON T.CNUME_MESA = AE.CNUME_MESA AND T.TELECCION = AE.TELECCION 
				WHERE T.CNUME_MESA = '" . $numMesa . "'";

        $rs = $this->getDb()->Execute( $sql );
        if ( !$rs->EOF ) {
            $_result = $rs->fields;
            $rs->MoveNext();
        }
        return $_result;
    }

    #Imagen de resoluciones

    public function getImagenResoluciones( $numActa, $tipo_proc = '' ,$tipoElec = '') {
        $strElec = $tipoElec;
        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND TELECCION = '" . $strElec . "'";

        $sql = "SELECT DISTINCT CCENT_COMPU, CNUME_RESOL, CPROCED_RESOL, 
					CNUME_RESOL_JNE, CESTADO_RESOL, FREG_RESOL_JNE  ";

		$sql .= "FROM IMG_RESOLUCIONES_OTROS ";
	
		$sql .= "WHERE CESTADO_RESOL <> 'E' AND CNUME_ACTA='" . $numActa . "' ".$sqlElec." ";
		$sql .= "ORDER BY CNUME_RESOL";
		
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }
        return $_result;
    }

    #funcion para limipar la capa div

    public function limpiarDiv() {
        echo "";
    }

    #Funcion que devuelve ASISTIO_NO_VOTO del voto electronico

    public function AsistioNovotoVEPElectronico( $numActa ) {
        $sql = "SELECT NVL(CASIST,0) AS ASISTION FROM TAB_TX_VEP_OTROS WHERE CNUME_ACTA = '" . $numActa . "'";
		
        $rs = $this->getDb()->Execute( $sql );
        $Asis = 0;
        if ( !$rs->EOF ) {
            $Asis = $rs->fields[ "ASISTION" ];
            $rs->MoveNext();
        }
        return $Asis;
    }
	
	#Funcion que indica si la mesa se desarrolla en voto electronico
	public function MesaParticipaVEP( $numActa ) {
        $sql = "SELECT COUNT(*) AS CANTIDAD FROM TAB_TX_VEP_OTROS VEP WHERE CNUME_ACTA = '" . $numActa . "'";
        $rs = $this->getDb()->Execute( $sql );
        $Cantidad = 0;
        if ( !$rs->EOF ) {
            $Asis = $rs->fields[ "CANTIDAD" ];
            $rs->MoveNext();
        }
        return ($Cantidad>0?"S":"N");
    }

    public function AsistioNovotoVEP($ubigeo) {
		$sql = "SELECT SUM(NVL(CASIST,0)) AS ASISTION 
				FROM TAB_TX_VEP_OTROS VEP ";
		if ($ubigeo!="")
			$sql .= "WHERE CNUME_ACTA IN (SELECT CNUME_MESA FROM CAB_MESA_OTROS WHERE CCODI_UBIGEO = '".$ubigeo."') ";

        $rs = $this->getDb()->Execute( $sql );
        $Asis = 0;
        if ( !$rs->EOF ) {
            $Asis = $rs->fields[ "ASISTION" ];
            $rs->MoveNext();
        }
        return $Asis;
    }

    #Obtener total de votos nulos, blanco e impugnados por número de acta

    public function getActasVotosNoValidosxNumeroActa( $numActa, $tip_elec = '' ) {
        $strElec = $tip_elec;
			
        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND TELECCION = '" . $strElec . "'";

        $sql = "SELECT  DISTINCT AUTORIDAD, CCODI_AUTO, CCODI_UBIGEO, 
							TOTAL_VOTOS, BILEGIBLE, 
							DECODE(CCODI_AUTO, '80', 1,
											   '81', 2,
											   '82', 3) AS ORDEN,
							TELECCION ";
		
			$sql .= "FROM AVANCE_ACTAS_OTROS ";
		
		$sql .= "WHERE 
				CCODI_AUTO IN (80,81,82)
				AND CNUME_MESA='" . $numActa . "'" . $sqlElec . " 
				ORDER BY CCODI_AUTO";

        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }

        return $_result;
    }

    #Obtener total de votos nulos, blanco e impugnados por número de ubigeo

    public function getActasVotosNoValidosxUbigeo( $numUbigeo, $tip_elec = '', $utipo ) {
        $strElec = "";
        if ( $tip_elec == '03' )
            $strElec = "A";
        else if ( $tip_elec == '04' )
            $strElec = "O";

        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND TELECCION = '" . $strElec . "'";

        $sql = "SELECT  CCODI_UBIGEO, CCODI_AUTO, AUTORIDAD, TELECCION, 
							SUM(TOTAL_VOTOS) AS TOTAL_VOTOS
				FROM AVANCE_ACTAS_MUNI
				WHERE 
				CCODI_AUTO IN (80,81,82) ";

        if ( $utipo == "prov" )
            $sql .= "AND substr(CCODI_UBIGEO,1,4) || '00' = '" . $numUbigeo . "'" . $sqlElec . " ";
        else
            $sql .= "AND CCODI_UBIGEO='" . $numUbigeo . "'" . $sqlElec . " ";

        $sql.= "GROUP BY CCODI_UBIGEO, CCODI_AUTO, AUTORIDAD, TELECCION 
				ORDER BY CCODI_AUTO ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }

        $this->getSmarty()->assign( "VOTOS_BLANCOS", $_result[ 0 ][ "TOTAL_VOTOS" ] );
        $this->getSmarty()->assign( "VOTOS_NULOS", $_result[ 1 ][ "TOTAL_VOTOS" ] );
        $this->getSmarty()->assign( "VOTOS_IMPUGNA", $_result[ 2 ][ "TOTAL_VOTOS" ] );

        return $_result;
    }
	
	public function Observacion_Acta_Sql() {
		return "DECODE(A.ESTADO,
				 '1','VOTOS IMPUGNADOS','2','SOLICITUD DE NULIDAD','3','ERROR MATERIAL',
                 '4','ILEGIBILIDAD','5','SIN DATOS (CON VACIO)',
                 '6','OTRAS OBSERVACIONES','7','CONTABILIZADAS NORMALES',
                 '8','MESA NO INSTALADA','9','EN PROCESO DE DIGITACIÓN',
                 '10','PENDIENTE',    '11','EXTRAVIADA',
                 '12','CONTABILIZADA ANULADA',
                 '13', 'INCOMPLETA',
                 '14', 'ACTA SIN FIRMAS') AS OBSERVACION,
           DECODE(A.ESTADO,
                 '1','OBSERVADA',
                 '2','OBSERVADA',
                 '3','OBSERVADA',
                 '4','OBSERVADA',
                 '5','OBSERVADA',
                 '6','OBSERVADA',
                 '7','CONTABILIZADA NORMAL',
                 '8','MESA NO INSTALADA',
                 '9','PENDIENTE',
                 '10','PENDIENTE',
                 '11','OBSERVADA',
                 '12','CONTABILIZADA ANULADA',
                 '13', 'OBSERVADA',
                 '14', 'OBSERVADA') AS OBSERVACION_TXT";
	}

}