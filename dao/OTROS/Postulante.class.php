<?php

require_once ("dao/OTROS/ubigeo.class.php");
require_once ("dao/OTROS/fecha_hora.class.php");
require_once ("dao/OTROS/detalle_resultado.class.php");
require_once ("dao/OTROS/actas.class.php");

class Postulante extends core
{

    public function getAutoridades() {
        $_result = array( );

        $cache_id = "candidato_combo.tpl";

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            $sql = "SELECT DISTINCT CCODI_AGRUPOL, AUTORIDAD,
				   (SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = C.CCODI_AGRUPOL AND DUA.CTIPO_ELEC = '04') AS ORDEN	
					FROM CABECERA_UBIGEO_OTROS C 
					ORDER BY ORDEN, AUTORIDAD	";

            $rs = $this->getDb()->Execute( $sql );
			$con = 0;
			
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
				$autoridad = $_result[ $con ][ "AUTORIDAD" ];
				$colegio = split("-",$autoridad);
				$_result[ $con ][ "NOMBRE" ] = trim($colegio[0]);
                $rs->MoveNext();
				$con++;
            }
            
        }

		$this->getSmarty()->assign( "_candidatos", $_result );
        $retorna = $this->getSmarty()->fetch( "OTROS/candidato_combo.tpl", $cache_id );

        echo $retorna;
    }
	
	public function getAutoridadesFormatoCadena( $params ) {

        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        
        $sql = "SELECT DISTINCT CCODI_AGRUPOL, AUTORIDAD,
				   (SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = C.CCODI_AGRUPOL AND DUA.CTIPO_ELEC = '04') AS ORDEN	
					FROM CABECERA_UBIGEO_OTROS C 
					ORDER BY ORDEN, AUTORIDAD	";

        $rs = $this->getDb()->Execute( $sql );

		$con = 0;
        while ( !$rs->EOF ) {
			$_result[ ] = $rs->fields;
			$autoridad = $_result[ $con ][ "AUTORIDAD" ];
			$colegio = split("-",$autoridad);
			$_result[ $con ][ "NOMBRE" ] = trim($colegio[0]);
            $cadena = $cadena . $rs->fields[ "CCODI_AGRUPOL" ] . "&" . $_result[ $con ][ "NOMBRE" ] . "|";
            $rs->MoveNext();
			$con++;
        }

        if ( $rs->RecordCount() > 0 )
            $cadena = substr( $cadena, 0, -1 );

        echo $cadena;
    }

    public function getColegios() {
        $_result = array( );

        $cache_id = "colegio-combo.tpl";

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            $sql = "SELECT CCODI_COLEGIO, TDESC_COLEGIO
					FROM CAT_COLEGIO_OTROS C 
					ORDER BY CCODI_COLEGIO	";

            $rs = $this->getDb()->Execute( $sql );
			
            while ( !$rs->EOF ) {
				$_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            
        }

		$this->getSmarty()->assign( "_colegios", $_result );
        $retorna = $this->getSmarty()->fetch( "OTROS/colegio-combo.tpl", $cache_id );

        echo $retorna;
    }
	
	public function getColegiosFormatoCadena( $params ) {

        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        
        $sql = "SELECT CCODI_COLEGIO, TDESC_COLEGIO
					FROM CAT_COLEGIO_OTROS C 
					ORDER BY CCODI_COLEGIO	";

        $rs = $this->getDb()->Execute( $sql );

        while ( !$rs->EOF ) {
			$cadena = $cadena . $rs->fields[ "CCODI_COLEGIO" ] . "&" . $rs->fields[ "TDESC_COLEGIO" ] . "|";
            $rs->MoveNext();
        }

        if ( $rs->RecordCount() > 0 )
            $cadena = substr( $cadena, 0, -1 );

        echo $cadena;
    }
	
	public function displayTotalVotos( $params ) {
	    #enviamos la fecha y hora
		$objFecha = new fecha_hora();
		$objFecha->setDb($this->getDb());
		$objFecha->setSmarty($this->getSmarty());
		$objFecha->actualizacionRev();

		$this->getDtlleRsltdosXColegio( '', '04', 'nacion' );
		
		$_result = array();

		$sql =  "SELECT U.CCODI_COLEGIO, U.TDESC_COLEGIO,
				NVL(SUM(U.TOTAL_VOTOS),0) as TOTAL_VOTOS,
				NVL((SELECT SUM(A.TOTAL_VOTOS) FROM RESULTADO_VOTOS_NOVALIDO_OTROS A WHERE A.CCODI_AUTO = '80' AND A.CCODI_COLEGIO = U.CCODI_COLEGIO),0) as TOTAL_BLANCOS,
				NVL((SELECT SUM(A.TOTAL_VOTOS) FROM RESULTADO_VOTOS_NOVALIDO_OTROS A WHERE A.CCODI_AUTO = '81' AND A.CCODI_COLEGIO = U.CCODI_COLEGIO),0) as TOTAL_NULOS,
				NVL((SELECT SUM(A.TOTAL_VOTOS) FROM RESULTADO_VOTOS_NOVALIDO_OTROS A WHERE A.CCODI_AUTO = '82' AND A.CCODI_COLEGIO = U.CCODI_COLEGIO),0) as TOTAL_IMPUGNADOS
				FROM CABECERA_UBIGEO_OTROS U 
				GROUP BY U.CCODI_COLEGIO, U.TDESC_COLEGIO
				ORDER BY CCODI_COLEGIO ";
				
		$rs = $this->getDb()->Execute( $sql );
		$con = 0;
		while ( !$rs->EOF ) {
			$_result[] = $rs->fields;
			$autoridad = $_result[ $con ][ "AUTORIDAD" ];
			$colegio = split("-",$autoridad);
			$_result[ $con ][ "COLEGIO" ] = trim($colegio[1]);
			$rs->MoveNext();
			$con++;
		}
		
		$this->getSmarty()->assign( "_votos_", $_result );
		$this->getSmarty()->display("OTROS/Resultados-Colegio-detalle-html.tpl", $cache_id );
	}
	
    public function displayResultado( $params ) {
	
        $colegio = $params[ "colegio" ];
		$utipo = $params[ "utipo" ];
        $nombreBusqued = $params[ "nombreBus" ];
        $_page = $params[ "page" ];
        $tip_elec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $pantalla = $params[ "pantalla" ];

        $cache_id_agregado = $colegio . "-" . $utipo . "-" . $tip_elec . "-" . $tipoProc;
        $cache_id = "Resultados-Colegio-detalle-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {
            $booReg = substr( $colegio, 2, 2 );
			$booProv = substr( $colegio, 4, 2 );
			
			/*if ( $booReg == "00" ) { #verificamos si es na departamento
				$utipo = "dep";
			}
			elseif ( $booProv == "00" ) { #verificamos si es una provincia
				$utipo = "prov";
			}*/

            #nombre de los ubigeos
            /*$objUbi = new colegio();
            $objUbi->setDb( $this->getDb() );
            $objUbi->setSmarty( $this->getSmarty() );
            $objUbi->getDescUbigeo( $colegio, $tip_elec, $utipo );*/
            #fecha de actualización
            $objFecha = new fecha_hora();
            $objFecha->setDb( $this->getDb() );
            $objFecha->setSmarty( $this->getSmarty() );
            $objFecha->actualizacionRev_colegio( $colegio, $tip_elec, $utipo );
            #VOTOS
            $arrayRes = $this->getResultadosXColegio( $colegio, $tip_elec, $utipo );
			$this->getDtlleRsltdosXColegio( $colegio, $tip_elec, $utipo ); #detalle de resultado
            $this->getResultadosVotosNoValido( $colegio, $tip_elec, $utipo );


            $this->getSmarty()->assign( "ASISTIO_NO_VOTO", $ASISTIO_NO_VOTO );
            $this->getSmarty()->assign( "_page_", $_page );
            $this->getSmarty()->assign( "_votos_", $arrayRes );
			$this->getSmarty()->assign( "_votos_orden_desc", $this->array_sort($arrayRes,"TOTAL_VOTOS",SORT_DESC) );
            $this->getSmarty()->assign( "tipoElec", $tip_elec );
            $this->getSmarty()->assign( "_nombre_busqueda", $nombreBusqued );
            $this->getSmarty()->assign( "pantalla_", $pantalla );
            $this->getSmarty()->assign( "distrito_", $colegio );
        }

		if ($pantalla == "resultados_general")
			$this->getSmarty()->display("OTROS/Resultados-General-detalle-html.tpl", $cache_id );
		else
			$this->getSmarty()->display("OTROS/Resultados-Colegio-detalle-html.tpl", $cache_id );
    }

    public function displayResultadoAutoridad( $params ) {

        $cache_id = "Resultados-Candidato-detalle-html.tpl";

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {
    
			$objFecha = new fecha_hora();
			$objFecha->setDb( $this->getDb() );
			$objFecha->setSmarty( $this->getSmarty() );
			$objFecha->actualizacionRev();
			
			$resultadoAutoridad = $this->getResultadoxAutoridad($params["cdgoAuto"]);
			
			if (count($resultadoAutoridad))
			{
				$this->getSmarty()->assign( "_agrupol",$resultadoAutoridad[0]["AGRUPOL"]);
			}
				
				//$this->getSmarty()->assign( "_candidato",$resultadoAutoridad[0]["CANDIDATO"]);
			$this->getSmarty()->assign( "_candidato",$params["cdgoAuto"]);
			$this->getSmarty()->assign( "_resultados", $resultadoAutoridad );
        }

        $this->getSmarty()->display( "OTROS/Resultados-Candidato-detalle-html.tpl", $cache_id );
    }

	public function getResultadoxAutoridad($pCandidato) {
		$_result = array();

		$sql =  "SELECT UDIST.CCODI_UBIGEO, 
				UDEP.TDESC_UBIGEO AS DEPARTAMENTO,
				UPROV.TDESC_UBIGEO AS PROVINCIA,
				UDIST.TDESC_UBIGEO AS DISTRITO,
				NVL(SUM(TOTAL_VOTOS),0) AS VOTOS,
				DECODE((SELECT SUM(TOTAL_VOTOS) FROM CABECERA_UBIGEO_OTROS ".(($pCandidato!="")?("WHERE CCODI_AGRUPOL = '".$pCandidato):"")."'),0,0,
				(NVL(ROUND((SUM(TOTAL_VOTOS)/(SELECT SUM(TOTAL_VOTOS) FROM CABECERA_UBIGEO_OTROS ".(($pCandidato!="")?("WHERE CCODI_AGRUPOL = '".$pCandidato):"")."')  )*100,3),0))) AS PORC_VOTOS
				FROM DET_UBIELEAGRUPOL_OTROS UBIELE
				LEFT JOIN CABECERA_UBIGEO_OTROS A ON A.CCODI_UBIGEO = UBIELE.CCODI_UBIGEO AND UBIELE.CCODI_AGRUPOL = A.CCODI_AGRUPOL AND  UBIELE.BESTADO_AGRUPOL = '01'
				INNER JOIN UBIGEO_DIST_OTROS UDIST ON UDIST.CCODI_UBIGEO = UBIELE.CCODI_UBIGEO
				INNER JOIN UBIGEO_PROV_OTROS UPROV ON UPROV.CCODI_UBIGEO = SUBSTR(UBIELE.CCODI_UBIGEO,1,4)|| '00'
				INNER JOIN UBIGEO_DEP_OTROS UDEP ON UDEP.CCODI_UBIGEO = SUBSTR(UBIELE.CCODI_UBIGEO,1,2)|| '0000' ";
				
		if ($pCandidato!="")
			$sql .= "WHERE UBIELE.CCODI_AGRUPOL = '".$pCandidato."' 
					 AND SUBSTR(UDIST.CCODI_UBIGEO,5,2) <> '00' ";
			
		$sql .= "GROUP BY UDIST.CCODI_UBIGEO, UDEP.TDESC_UBIGEO, UPROV.TDESC_UBIGEO, UDIST.TDESC_UBIGEO 
				ORDER BY DEPARTAMENTO, PROVINCIA, DISTRITO ";
		
		$rs = $this->getDb()->Execute( $sql );
		while ( !$rs->EOF ) {
			$_result[] = $rs->fields;
			$rs->MoveNext();
		}
		
		return $_result;
	}
	
	public function getResultadoxAutoridadBarra() {
		$_result = array();
		$sql = "SELECT C.CCODI_AGRUPOL AS CCODI_AGRUPOL, 
				AUTORIDAD, 
				NVL(SUM(A.TOTAL_VOTOS),0) AS VOTOS,
				(SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = C.CCODI_AGRUPOL AND DUA.CTIPO_ELEC = '04') AS ORDEN	
				FROM CAT_AGRUPOL_OTROS C
				LEFT JOIN CABECERA_UBIGEO_OTROS A ON A.CCODI_AGRUPOL = C.CCODI_AGRUPOL 
				WHERE C.CCODI_AGRUPOL NOT IN ('80','81','82') 
				GROUP BY C.CCODI_AGRUPOL,AUTORIDAD
				ORDER BY ORDEN, AUTORIDAD ";

		$rs = $this->getDb()->Execute( $sql );
		$con = 0;
		while ( !$rs->EOF ) {
			$_result[] = $rs->fields;
			$autoridad = $_result[ $con ][ "AUTORIDAD" ];
			$colegio = split("-",$autoridad);
			$_result[ $con ][ "CANDIDATO" ] = trim($colegio[0]);
			$rs->MoveNext();
			$con++;
		}
		
		return $_result;
	}
	
	public function getResultadoxAutoridadBarraWebMovil() {
		$_result = array();
		$sql = "SELECT C.CCODI_AGRUPOL AS CCODI_AGRUPOL, 
				AUTORIDAD, 
				NVL(SUM(A.TOTAL_VOTOS),0) AS VOTOS,
				(SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = C.CCODI_AGRUPOL AND DUA.CTIPO_ELEC = '04') AS ORDEN	
				FROM CAT_AGRUPOL_OTROS C
				LEFT JOIN CABECERA_UBIGEO_OTROS A ON A.CCODI_AGRUPOL = C.CCODI_AGRUPOL 
				WHERE C.CCODI_AGRUPOL NOT IN ('80','81','82') 
				GROUP BY C.CCODI_AGRUPOL,AUTORIDAD
				ORDER BY ORDEN, AUTORIDAD ";

		$rs = $this->getDb()->Execute( $sql );
		$con = 0;
		while ( !$rs->EOF ) {
			$_result[] = $rs->fields;
			$autoridad = $_result[ $con ][ "AUTORIDAD" ];
			$colegio = split("-",$autoridad);
			$_result[ $con ][ "CANDIDATO" ] = trim($colegio[0]);
			$rs->MoveNext();
			$con++;
		}
		
		$objFecha = new fecha_hora();
		$objFecha->setDb( $this->getDb() );
		$objFecha->setSmarty( $this->getSmarty() );
		$objFecha->actualizacionRev();
		
		$this->getSmarty()->assign( "_candidato","");
		$this->getSmarty()->assign( "_resultados", $_result);
        $this->getSmarty()->display( "OTROS/Resultados-Candidato-detalle-html.tpl", $cache_id );
		
	}
	
    #Mostrar 

    public function getResultadosXAutoridadUbigeo( $cdgoAuto, $ubigeo, $utipo ) {

        $strElec = "P";
        $sqlElec = " AND A.TELECCION = '" . $strElec . "'";
        if ( $utipo == 'prov' ) {
            $ubigeoProv = substr( $ubigeo, 0, 4 );

            $sql = "SELECT AUTORIDAD,
				 ACTAS_COMPUTADA, 
				 ROUND((ACTAS_COMPUTADA/TOTAL_MESAS)*100,3) AS PORC_AVANCE_ACTA,
				 TOTAL_VOTOS, 
				  0 AS FORMULA,
				   ORDEN FROM (
				   SELECT 
				   A.AUTORIDAD, 
				   SUM(A.ACTAS_COMPUTADA) AS ACTAS_COMPUTADA,
				   SUM(A.TOTAL_MESAS) AS TOTAL_MESAS,
					SUM(A.TOTAL_VOTOS) AS TOTAL_VOTOS, 
					  SUM(A.FORMULA) AS FORMULA , A.ORDEN FROM ( 
					  select A.AUTORIDAD as AUTORIDAD,
					   A.ACTAS_COMPUTADA as ACTAS_COMPUTADA, 
					   A.TOTAL_MESAS,
					   TO_CHAR(A.PORC_AVANCE_ACTA,'999.999') as PORC_AVANCE_ACTA,
						A.TOTAL_VOTOS as TOTAL_VOTOS, A.FORMULA as FORMULA, A.ORDEN
						from CABECERA_UBIGEO_" . ($strElec == "PV" ? "PRESIVICE" : "CONSEJERO") . "_REG A 
						where substr(A.CCODI_UBIGEO,1,4)='" . $ubigeoProv . "' " . $sqlElec . " AND 
						A.CCODI_AUTO = '" . $cdgoAuto . "' AND 
						substr(A.CCODI_UBIGEO,1,2) || '0000' <> A.CCODI_UBIGEO AND 
						 substr(A.CCODI_UBIGEO,1,4) || '00' <> A.CCODI_UBIGEO 
						order by A.CCODI_UBIGEO,A.ORDEN ) A GROUP BY A.AUTORIDAD,A.ORDEN ) F ORDER BY F.ORDEN";
        } else {

            $sql = "select
							A.AUTORIDAD as AUTORIDAD,
							A.ACTAS_COMPUTADA as ACTAS_COMPUTADA,
							TO_CHAR(A.PORC_AVANCE_ACTA,'999.999') as PORC_AVANCE_ACTA,
							A.TOTAL_VOTOS as TOTAL_VOTOS,
							A.FORMULA as FORMULA
							from CABECERA_UBIGEO_" . ($strElec == "PV" ? "PRESIVICE" : "CONSEJERO") . "_REG A
							where
							A.CCODI_AUTO = '" . $cdgoAuto . "' AND 
							A.CCODI_UBIGEO='" . $ubigeo . "'" . $sqlElec . " 
							order by A.ORDEN";
        }

        $rs = $this->getDb()->Execute( $sql );
        $con = 0;
        while ( !$rs->EOF ) {
            $_result[ $con ][ "AUTORIDAD" ] = (htmlentities( $res[ "AUTORIDAD" ] ) );
            $_result[ $con ] = $rs->fields;
            $con++;
            $rs->MoveNext();
        }

        return $_result;
    }

    public function getResultadosXColegio( $colegio, $tip_Elec = '', $utipo = '' ) {
        $strElec = "O";


        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";

		if ( $utipo == 'nacion' ) {
			$sql = "
					SELECT 
					AUTORIDAD_SUMARIZADO.CCODI_AGRUPOL, 
					AUTORIDAD_SUMARIZADO.AUTORIDAD,
					AUTORIDAD_SUMARIZADO.IMAGENAGRUPACION, 
					AUTORIDAD_SUMARIZADO.PORC_AVANCE_ACTA,
					AUTORIDAD_SUMARIZADO.ACTAS_COMPUTADA,
					AUTORIDAD_SUMARIZADO.TOTAL_MESAS, 
					AUTORIDAD_SUMARIZADO.TOTAL_VOTOS,
					AUTORIDAD_SUMARIZADO.FORMULA
					FROM
					(SELECT 
					DISTINCT CCODI_AGRUPOL, AUTORIDAD, A.CCODI_COLEGIO, 
					(SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = A.CCODI_AGRUPOL AND DUA.CTIPO_ELEC = '04') AS ORDEN  
					from CABECERA_UBIGEO_OTROS A 
					WHERE A.TELECCION = 'O' 
					ORDER BY ORDEN) AUTORIDAD_ORDENADO,
					(SELECT A.CCODI_AGRUPOL, A.AUTORIDAD, A.CCODI_COLEGIO, 
					'' AS IMAGENAGRUPACION, 
					ROUND((SUM(A.ACTAS_COMPUTADA)/SUM(A.TOTAL_MESAS))*100,3) AS PORC_AVANCE_ACTA, 
					SUM(A.ACTAS_COMPUTADA) as ACTAS_COMPUTADA, SUM(A.TOTAL_MESAS) AS TOTAL_MESAS, 
					SUM(A.TOTAL_VOTOS) as TOTAL_VOTOS, SUM(A.FORMULA) as FORMULA 
					from CABECERA_UBIGEO_OTROS A 
					WHERE A.TELECCION = 'O' 
					GROUP BY A.CCODI_AGRUPOL, A.AUTORIDAD, A.CCODI_COLEGIO ) AUTORIDAD_SUMARIZADO 
					WHERE AUTORIDAD_ORDENADO.CCODI_AGRUPOL = AUTORIDAD_SUMARIZADO.CCODI_AGRUPOL ";
			
			if ($colegio != "")
				$sql .= "AND AUTORIDAD_ORDENADO.CCODI_COLEGIO = '".$colegio."' ";
				
			$sql .= "ORDER BY AUTORIDAD_ORDENADO.ORDEN, AUTORIDAD_SUMARIZADO.AUTORIDAD";
		}
		
		$rs = $this->getDb()->Execute( $sql );
		
		if ($rs->RecordCount() == 0)
		{

			$sql = "
					SELECT DISTINCT A.CCODI_AUTO, A.AUTORIDAD, '' AS IMAGENAGRUPACION,
					(SELECT DUA.NUBIC_AGRUPOL FROM DET_UBIELEAGRUPOL_OTROS DUA WHERE DUA.CCODI_UBIGEO = '000000' AND DUA.CCODI_AGRUPOL = A.CCODI_AUTO AND DUA.CTIPO_ELEC = '04')  AS ORDEN, 
					0.00 AS PORC_AVANCE_ACTA, 
					0 as ACTAS_COMPUTADA, 0 AS TOTAL_MESAS, 
					0 as TOTAL_VOTOS, 0 as FORMULA, A.CTIPO_AGRUPOL
					from AVANCE_ACTAS_OTROS A WHERE A.CCODI_AUTO NOT IN ('80','81','82') ";
			if ( $utipo == 'nacion' ) {
				$sql .= " ORDER BY ORDEN, AUTORIDAD ";
			}

			$rs = $this->getDb()->Execute( $sql );
		}

        $con = 0;
        $total_votos = 0;
		$_cantidad_candidatos_con_votos = 0;
        while ( !$rs->EOF ) {
            /*if ( $tip_Elec == "04" ) { #distrito
                $_result[ $con ][ "AUTORIDAD" ] = $this->cambiarOrden( htmlentities( $res[ "AUTORIDAD" ] ) );
            } else {
                $_result[ $con ][ "AUTORIDAD" ] = (htmlentities( $res[ "AUTORIDAD" ] ) );
            }*/

			if ($utipo == 'nacion')
			{
				if ($rs->fields[ "TOTAL_VOTOS" ])
					$_cantidad_candidatos_con_votos++;
			}
				
            $total_votos+=$rs->fields[ "TOTAL_VOTOS" ];
            $_result[ $con ] = $rs->fields;
			
			$autoridad = $_result[ $con ][ "AUTORIDAD" ];

			$colegio = split("-",$autoridad);
			$_result[ $con ][ "CANDIDATO" ] = trim($colegio[0]);
			$_result[ $con ][ "AUTORIDAD" ] = trim($colegio[1]);

            if ( file_exists( _PATH_IMG_AGRUPACION_CNO. $_result[ $con ][ "CCODI_AUTO" ] . ".jpg" ) )
                $_result[ $con ][ "IMAGENAGRUPACION" ] = $_result[ $con ][ "CCODI_AUTO" ] . ".jpg";
            else
                $_result[ $con ][ "IMAGENAGRUPACION" ] = "onpe-chico.jpg";

            $con++;
            $rs->MoveNext();
        }
        $this->getSmarty()->assign( "_cantidad_candidatos_con_votos", $_cantidad_candidatos_con_votos );
        $this->getSmarty()->assign( "VOTOS_VALIDOS", $total_votos );
        return $_result;
    }

    public function getDtlleRsltdosXColegio( $colegio, $tip_Elec = '', $utipo = '' ) {
        $strElec = "O";
        
        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND A.TELECCION = '" . $strElec . "'";
        $objDetRes = new detalle_resultado();

		if ( $utipo == 'nacion' ) {
			$sql = "select 
					SUM(A.CONTABILIZA) AS CONTABILIZA, 
					SUM(A.CONT_NORMAL) AS CONT_NORMAL, 
					SUM(A.IMPUGNADA) AS IMPUGNADA, 
					SUM(A.ERROR_MAT) AS ERROR_MAT, 
					SUM(A.MESAS_INSTALADAS) AS MESAS_INSTALADAS, 
					SUM(A.ACTAS_PROCESADAS) AS ACTAS_PROCESADAS, 
					SUM(A.SOL_NULIDAD) AS SOL_NULIDAD, 
					SUM(A.ILEGIBLE) ILEGIBLE, 
					SUM(A.PENDIENTE) AS PENDIENTE ,
					SUM(A.OTRAS_OBS) AS OTRAS_OBS ,
					SUM(A.SIN_DATOS) AS SIN_DATOS, 
					SUM(A.CONT_ANULADA) AS CONT_ANULADA, 
					SUM(A.POR_PROCESAR) AS POR_PROCESAR, 
					SUM(A.EXTRAVIADA) AS EXTRAVIADA,
					SUM(NVL(A.INCOMPLETA,0)) AS INCOMPLETA,
					SUM(A.SIN_FIRMA) AS SIN_FIRMA,
					SUM(A.A_INSTALAR) AS A_INSTALAR, 
					SUM(A.MESAS_NO_INST) AS MESAS_NO_INST, 
					SUM(A.FUSIONADAS) AS FUSIONADAS, 
					SUM(A.MESAS_HABILES) AS MESAS_HABILES,
					SUM(A.TOT_CIUDADANOS_VOTARON) AS TOT_CIUDADANOS_VOTARON, 
					SUM(A.TOT_NELEC_HABIL_COMPU) AS ELECTORES_HABIL,
					SUM(decode(A.TOT_NELEC_HABIL_COMPU,0,0,round((A.TOT_NELEC_HABIL_COMPU/2),0))) AS ELECTORES_HABIL_50 
					from detalle_ubigeo_OTROS A
				  where A.TELECCION = 'O' ";
				  
			if ($colegio != "")
				$sql .= "AND CCODI_COLEGIO = '".$colegio."' ";
		}

        //- Total de Mesas por informar (TOT_MESAS_HABIL - TOT_ACTAS_PROCESADAS) TOT_MESA_POR_INFORMAR,
        $rs = $this->getDb()->Execute( $sql );
        $num = $rs->RecordCount();
        if ( $num > 0 ) {
            $res = $rs->FetchRow();
			if ( $utipo == "OTROS" )
                $objDetRes->setCodi_ubigeo( $ubigeoReg . "0000" );
            elseif ( $utipo == "prov" )
                $objDetRes->setCodi_ubigeo( $ubigeoProv . "00" );
            else
                $objDetRes->setCodi_ubigeo( $res[ "CCODI_UBIGEO" ] );

            $objDetRes->setProcesadas( $res[ "ACTAS_PROCESADAS" ] );
            $objDetRes->setContabiliza( $res[ "CONTABILIZA" ] );
            $objDetRes->setCont_normal( $res[ "CONT_NORMAL" ] );
            $objDetRes->setImpugnada( $res[ "IMPUGNADA" ] );
            $objDetRes->setError_mat( $res[ "ERROR_MAT" ] );
            $objDetRes->setSol_nulidad( $res[ "SOL_NULIDAD" ] );
            $objDetRes->setIlegible( $res[ "ILEGIBLE" ] );
            $objDetRes->setPendiente( $res[ "PENDIENTE" ] );
            $objDetRes->setOtras_obs( $res[ "OTRAS_OBS" ] );
            $objDetRes->setSin_datos( $res[ "SIN_DATOS" ] );
            $objDetRes->setCont_anulada( $res[ "CONT_ANULADA" ] );
            $objDetRes->setPor_procesar( $res[ "POR_PROCESAR" ] );
            $objDetRes->setA_instalar( $res[ "A_INSTALAR" ] );
            $objDetRes->setMesas_no_inst( $res[ "MESAS_NO_INST" ] );
            $objDetRes->setFusionadas( $res[ "FUSIONADAS" ] );
            $objDetRes->setMesas_habiles( $res[ "MESAS_HABILES" ] );
            $objDetRes->setIncompleta( $res[ "INCOMPLETA" ] );
            $objDetRes->setSin_firma( $res[ "SIN_FIRMA" ] );
            $objDetRes->setExtraviada( $res[ "EXTRAVIADA" ] );
            $objDetRes->setTot_ciudadanos_votaron( $res[ "TOT_CIUDADANOS_VOTARON" ] );
            $objDetRes->setElectores_habil( $res[ "ELECTORES_HABIL" ] );
            if ( $tip_Elec == '04' ) {
                $tot_50_pro = 0;
                /* ceil redondea hacia arriba */
                $tot_50_pro = ceil( $res[ "ELECTORES_HABIL" ] / 2 );
                $objDetRes->setElectores_habil_50( $tot_50_pro );
            } else {
                $objDetRes->setElectores_habil_50( $res[ "ELECTORES_HABIL_50" ] );
            }
            $mesas_instaladas = $res[ "MESAS_INSTALADAS" ];
            $IOuOT = $res[ "OTRAS_OBS" ];

            #asignamos al tpl
            $this->getSmarty()->assign( "_tot_ciudadanos_votaron_", $objDetRes->getTot_ciudadanos_votaron() );
            $this->getSmarty()->assign( "_electores_habil_", $objDetRes->getElectores_habil() );
            $this->getSmarty()->assign( "_electores_habil_50", $objDetRes->getElectores_habil_50() );
            $this->getSmarty()->assign( "_porcProcsdas", $objDetRes->getPorcProcsdas() );
            $this->getSmarty()->assign( "_procesadas", number_format( $objDetRes->getProcesadas() ) );

            $this->getSmarty()->assign( "_cont_normal_", number_format( $objDetRes->getCont_normal() ) );
            $this->getSmarty()->assign( "_impugnada_", number_format( $objDetRes->getImpugnada() ) );
            $this->getSmarty()->assign( "_error_mat_", number_format( $objDetRes->getError_mat() ) );
            $this->getSmarty()->assign( "_sol_nulidad_", number_format( $objDetRes->getSol_nulidad() ) );
            $this->getSmarty()->assign( "_con_ilegibilidad_", number_format( $objDetRes->getIlegible() ) );
            $this->getSmarty()->assign( "_incompleta_", number_format( $objDetRes->getIncompleta() ) );
            $this->getSmarty()->assign( "_sin_firmas_", number_format( $objDetRes->getSin_firma() ) );
            $this->getSmarty()->assign( "_sin_datos_", number_format( $objDetRes->getSin_datos() ) );
            $this->getSmarty()->assign( "_extraviada_", number_format( $objDetRes->getExtraviada() ) );
            $this->getSmarty()->assign( "_ileg_obs_", number_format( $IOuOT ) );
            $this->getSmarty()->assign( "_cont_anulada_", number_format( $objDetRes->getCont_anulada() ) );
            $this->getSmarty()->assign( "_mesas_por_informar", number_format( $objDetRes->getPor_procesar() ) ); #mesas por informar
            $this->getSmarty()->assign( "_mesas_no_inst", number_format( $objDetRes->getMesas_no_inst() ) );
            $this->getSmarty()->assign( "_mesas_agrupadas_", number_format( $objDetRes->getFusionadas() ) );
            $tot_mesas = number_format( $objDetRes->getA_instalar(), 0, '.', ',' );
            $this->getSmarty()->assign( "_total_mesas_", $tot_mesas );
            $this->getSmarty()->assign( "_total_mesas_instaladas_", number_format( $mesas_instaladas ) );
            $this->getSmarty()->assign( "_grupos_votacion_", number_format( $objDetRes->getMesas_habiles() ) );
            $this->getSmarty()->assign( "_actas_por_procesar", number_format( $objDetRes->getPorc_por_procesar(), 2 ) );
            $this->getSmarty()->assign( "_actas_procesar", number_format( $objDetRes->getPor_procesar() ) );
            $this->getSmarty()->assign( "_por_avance_", number_format( "" . $objDetRes->getPorcAvance() ) );
        }
        return $objDetRes;
    }

    #para validar que las actas se encuentre al 100%

    public function getDetalleActasCompInst( $ubigeo, $tip_Elec = '', $utipo = '' ) {
        $strElec = "04";
        
        $sqlElec = "";
        if ( $strElec != '' )
            $sqlElec = " AND R.ELECCION = '" . $strElec . "'";
        $sql = "SELECT  SUM(R.L_ACTAS_COMP) ACTAS_COMP, SUM(R.L_ACTAS_A_INST) ACTAS_A_INST 
				FROM RESULTADOS_OTROS_CONP_INST R 
				WHERE R.CCODI_UBIGEO LIKE '" . $ubigeo . "%'  " . $sqlElec;
        $rs = $this->getDb()->Execute( $sql );
        if ( $rs ) {
            $num = $rs->RecordCount();
            if ( $num > 0 ) {
                $res = $rs->FetchRow();
                $ac = $res[ "ACTAS_COMP" ];
                $ai = $res[ "ACTAS_A_INST" ];
                if ( $ac == $ai )
                    return "1";
                else
                    return "0";
            }
        }
        return "0";
    }

    public function getRevocados() {
        $sql = "SELECT D.UBIGEO AS UBIGEO,
                       D.DESCRIPCION AS DESCRIPCION,
                       D.PADRE AS PADRE
                FROM UBIGEO_DESCRIPCION_MUNI D
                WHERE D.UBIGEO IN (
                  SELECT T.CCODI_UBIGEO AS CCODI_UBIGEO
                  FROM AVANCE_RESULTADO_MUNI T
                  ,RESULTADOS_MUNI_CONP_INST R
                  WHERE
                  T.CCODI_UBIGEO = R.CCODI_UBIGEO AND 
                  T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
                  AND T.VOTOS_SI > T.FORMULA 
                  AND R.ELECCION = '04'
                  AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
                  AND T.TELECCION='D'
                   GROUP BY T.CCODI_UBIGEO)
				   ORDER BY D.DESCRIPCION ASC";
        $rs = $this->getDb()->Execute( $sql );
        $con = 0;
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = $rs->fields[ "DESCRIPCION" ];
            $rsXml[ $con ][ "PADRE" ] = htmlentities( $rs->fields[ "PADRE" ] );
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }
        unset( $rs );
        $sql = "
                SELECT D.UBIGEO,
                       D.DESCRIPCION,
                       D.PADRE
                FROM UBIGEO_DESCRIPCION_MUNI D,
                     (
                     SELECT D.UBIGEO AS CCODI_UBIGEO,
                       D.DESCRIPCION AS DESCRIPCION,
                       D.PADRE AS PADRE
                     FROM UBIGEO_DESCRIPCION_MUNI D
                     WHERE D.UBIGEO IN (
                                  SELECT T.CCODI_UBIGEO AS CCODI_UBIGEO
								  FROM AVANCE_RESULTADO_MUNI T
								  ,RESULTADOS_MUNI_CONP_INST R
								  WHERE
								  T.CCODI_UBIGEO = R.CCODI_UBIGEO AND 
								  T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
								  AND T.VOTOS_SI > T.FORMULA 
								  AND R.ELECCION = '04'
								  AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
								  AND T.TELECCION='D'
								   GROUP BY T.CCODI_UBIGEO
                                  )
                     ) D1
                WHERE d.ubigeo = d1.padre
                GROUP BY D.UBIGEO, D.DESCRIPCION,  D.PADRE
                ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "PADRE" ] = $rs->fields[ "PADRE" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }
        $sql = "
                SELECT D.UBIGEO,
                       D.DESCRIPCION,
                       D.PADRE
                FROM UBIGEO_DESCRIPCION_MUNI D,
                     (
                       SELECT D.UBIGEO,
                       D.DESCRIPCION,
                       D.PADRE
                       FROM UBIGEO_DESCRIPCION_MUNI D,
                             (
                             SELECT D.UBIGEO AS CCODI_UBIGEO,
                               D.DESCRIPCION AS DESCRIPCION,
                               D.PADRE AS PADRE
                             FROM UBIGEO_DESCRIPCION_MUNI D
                             WHERE D.UBIGEO IN (
                                          SELECT T.CCODI_UBIGEO AS CCODI_UBIGEO
										  FROM AVANCE_RESULTADO_MUNI T
										  ,RESULTADOS_MUNI_CONP_INST R
										  WHERE
										  T.CCODI_UBIGEO = R.CCODI_UBIGEO AND 
										  T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
										  AND T.VOTOS_SI > T.FORMULA 
										  AND R.ELECCION = '04'
										  AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
										  AND T.TELECCION='D'
										   GROUP BY T.CCODI_UBIGEO
                                          )
                             ) D1
                      WHERE d.ubigeo = d1.padre
                      GROUP BY D.UBIGEO, D.DESCRIPCION,  D.PADRE
                     ) D2
                WHERE d.ubigeo = d2.padre
                GROUP BY D.UBIGEO, D.DESCRIPCION,  D.PADRE
                ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "PADRE" ] = $rs->fields[ "PADRE" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }
        return $rsXml;
    }

    public function getRevocadosProv() {

        $sql = "SELECT D.UBIGEO AS UBIGEO,
                       D.DESCRIPCION AS DESCRIPCION,
                       D.PADRE AS PADRE
                FROM UBIGEO_DESCRIPCION_MUNI D
                WHERE D.UBIGEO IN (
                  SELECT T.CCODI_UBIGEO AS CCODI_UBIGEO
                  FROM AVANCE_RESULTADO_MUNI T
                  ,RESULTADOS_MUNI_CONP_INST R
                  WHERE
                  T.CCODI_UBIGEO = R.CCODI_UBIGEO AND 
                  T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
                  AND T.VOTOS_SI > T.FORMULA 
                  AND R.ELECCION = '04'
                  AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
                  AND T.TELECCION='P'
                   GROUP BY T.CCODI_UBIGEO) 
				   ORDER BY D.DESCRIPCION ASC";
        $rs = $this->getDb()->Execute( $sql );
        $con = 0;
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = $rs->fields[ "DESCRIPCION" ];
            $rsXml[ $con ][ "PADRE" ] = htmlentities( $rs->fields[ "PADRE" ] );
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }
        unset( $rs );
        $sql = "
                SELECT D.UBIGEO AS UBIGEO,
                       D.DESCRIPCION AS DESCRIPCION,
                       D.PADRE AS PADRE
                     FROM UBIGEO_DESCRIPCION_MUNI D
                     WHERE D.UBIGEO IN (
                                  SELECT SUBSTR(T.CCODI_UBIGEO,1,4)||'00' AS CCODI_UBIGEO
                                  FROM AVANCE_RESULTADO_MUNI T
                                  ,(SELECT SUBSTR(CCODI_UBIGEO,1,4)||'00' CCODI_UBIGEO,
                                    SUM(L_ACTAS_COMP) L_ACTAS_COMP, 
                                    SUM(L_ACTAS_A_INST) L_ACTAS_A_INST
                                    FROM RESULTADOS_MUNI_CONP_INST 
                                    WHERE ELECCION = '04' GROUP BY SUBSTR(CCODI_UBIGEO,1,4)||'00')
                                  R
                                  WHERE
                                  SUBSTR(T.CCODI_UBIGEO,1,4)||'00' = SUBSTR(R.CCODI_UBIGEO,1,4)||'00' AND 
                                  T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
                                  AND T.VOTOS_SI > T.FORMULA 
                                  AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
                                  AND T.TELECCION='P'
                                  GROUP BY SUBSTR(T.CCODI_UBIGEO,1,4)||'00'
                                  )
                ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "PADRE" ] = $rs->fields[ "PADRE" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }
        $sql = "
                SELECT D.UBIGEO,
                       D.DESCRIPCION,
                       D.PADRE
                       FROM UBIGEO_DESCRIPCION_MUNI D,
                             (
                             SELECT D.UBIGEO AS CCODI_UBIGEO,
                               D.DESCRIPCION AS DESCRIPCION,
                               D.PADRE AS PADRE
                             FROM UBIGEO_DESCRIPCION_MUNI D
                             WHERE D.UBIGEO IN (
                                            SELECT SUBSTR(T.CCODI_UBIGEO,1,4)||'00' AS CCODI_UBIGEO
                                             FROM AVANCE_RESULTADO_MUNI T
                                             ,(SELECT SUBSTR(CCODI_UBIGEO,1,4)||'00' CCODI_UBIGEO,
                                             SUM(L_ACTAS_COMP) L_ACTAS_COMP, 
                                             SUM(L_ACTAS_A_INST) L_ACTAS_A_INST
                                             FROM RESULTADOS_MUNI_CONP_INST 
                                             WHERE ELECCION = '04' GROUP BY SUBSTR(CCODI_UBIGEO,1,4)||'00')R
                                             WHERE
                                             SUBSTR(T.CCODI_UBIGEO,1,4)||'00' = SUBSTR(R.CCODI_UBIGEO,1,4)||'00' AND 
                                             T.TOTAL_VOTOS > T.ELECTORES_HABIL_50
                                             AND T.VOTOS_SI > T.FORMULA 
                                             AND R.L_ACTAS_A_INST = R.L_ACTAS_COMP
                                             AND T.TELECCION='P'
                                             GROUP BY SUBSTR(T.CCODI_UBIGEO,1,4)||'00'
                                          )
                             ) D1
                      WHERE d.ubigeo = d1.padre
                      GROUP BY D.UBIGEO, D.DESCRIPCION,  D.PADRE
                ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $rsXml[ $con ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rsXml[ $con ][ "PADRE" ] = $rs->fields[ "PADRE" ];
            $rsXml[ $con ][ "DESCRIPCION" ] = htmlentities( $rs->fields[ "DESCRIPCION" ] );
            $con++;
            $rs->MoveNext();
        }

        return $rsXml;
    }

    public function cambiarOrden( $nmbre ) {
        $result = explode( ",", $nmbre );
        $res1 = $result[ 0 ];
        $res2 = $result[ 1 ];
        $result = $res2 . " " . $res1;
        return $result;
    }

    public function getResultadosVotosNoValido( $colegio, $tipoElec, $utipo ) {
        $result = array( );
        $strtipoElec = "O";

        if ( $utipo == "nacion" ) {
			$sql = "SELECT AUTORIDAD, CCODI_AUTO, CCODI_COLEGIO,	
					SUM(ACTAS_COMPUTADA) AS ACTAS_COMPUTADA,
					SUM(TOTAL_VOTOS) AS TOTAL_VOTOS, 
					ORDEN, TELECCION 
					FROM RESULTADO_VOTOS_NOVALIDO_OTROS 
					WHERE TELECCION='O' ";
					
			if ($colegio != "")
				$sql .=	"AND CCODI_COLEGIO = '".$colegio."' ";
			
			$sql .=	"GROUP BY AUTORIDAD, CCODI_AUTO, CCODI_COLEGIO, ORDEN, TELECCION 
					ORDER BY ORDEN ";

		}
		elseif ( $utipo == "dep" ) {

            $sql = "SELECT AUTORIDAD, CCODI_AUTO, 
					SUM(ACTAS_COMPUTADA) AS ACTAS_COMPUTADA,
					SUM(PORC_AVANCE_ACTA) AS PORC_AVANCE_ACTA, 
					SUM(TOTAL_MESAS) AS TOTAL_MESAS, 
					SUM(TOTAL_VOTOS) AS TOTAL_VOTOS, 
					ORDEN, TELECCION 
					FROM RESULTADO_VOTOS_NOVALIDO_OTROS 
					WHERE TELECCION='" . $strtipoElec . "' ";

            $sql.= "AND SUBSTR(CCODI_UBIGEO,1,2) || '0000' = '" . $colegio . "' ";

            $sql.= "GROUP BY AUTORIDAD, CCODI_AUTO, ORDEN, TELECCION 
					ORDER BY ORDEN ";
        }
		elseif ( $utipo == "prov" ) {

            $sql = "SELECT AUTORIDAD, CCODI_AUTO, 
					SUM(ACTAS_COMPUTADA) AS ACTAS_COMPUTADA,
					SUM(PORC_AVANCE_ACTA) AS PORC_AVANCE_ACTA, 
					SUM(TOTAL_MESAS) AS TOTAL_MESAS, 
					SUM(TOTAL_VOTOS) AS TOTAL_VOTOS, 
					ORDEN, TELECCION 
					FROM RESULTADO_VOTOS_NOVALIDO_OTROS 
					WHERE TELECCION='" . $strtipoElec . "' ";

            $sql.= "AND SUBSTR(CCODI_UBIGEO,1,4) || '00' = '" . $colegio . "' ";

            $sql.= "GROUP BY AUTORIDAD, CCODI_AUTO, ORDEN, TELECCION 
					ORDER BY ORDEN ";
        } 
		elseif ( $utipo == "" ) {
            $sql = "SELECT AUTORIDAD, CCODI_AUTO, CCODI_UBIGEO, ACTAS_COMPUTADA,
						PORC_AVANCE_ACTA, TOTAL_MESAS, TOTAL_VOTOS, ORDEN, TELECCION 
						FROM RESULTADO_VOTOS_NOVALIDO_OTROS 
						WHERE TELECCION='" . $strtipoElec . "' ";

            $sql.= "AND CCODI_UBIGEO='" . $colegio . "' ";

            $sql.= "ORDER BY ORDEN";
        }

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
	
	public function getResultadosConsolidadoDistrito($provincia)
	{
        
		$sql.= "SELECT R.CCODI_UBIGEO, R.CCODI_AUTO, R.VOTOS, R.VTOTAL, R.NUBIC_AGRUPOL
				FROM RESULTADO_CONSOLIDADO R, UBIGEO_DEP_PROV_DIST_MUNI U 
				WHERE R.CCODI_UBIGEO = U.CDGO_UBIGEO ";
				
		if ($provincia!="")
			$sql.= "AND SUBSTR(R.CCODI_UBIGEO,1,4) || '00' = '".$provincia."' ";
		
		$sql.=	"ORDER BY U.DESC_DIST,R.NUBIC_AGRUPOL  ";

        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }

        return $_result;
    }
	
	public function getListaPartidosPoliticos($provincia)
	{
        
		/* En este proceso se el query lista para el tipo de proceso distrital pero puede cambiar
		este query para un futuro nuevo proceso */
		$sql.= "SELECT P.CCODI_UBIGEO, P.CCODI_AGRUPOL, P.TDESC_AGRUPOL, P.CTIPO_AGRUPOL, P.CESTADO_AGRUPOL, P.BPARTICIPA , P.NUBIC_AGRUPOL, '' AS IMAGENAGRUPACION, 
				(SELECT NLISTA FROM BDONPE_NEM.UBIELECCIONAGRUPOL U 
				WHERE 
				'04' = U.ELECCION
				AND   P.CCODI_UBIGEO= U.UBIGEO
				AND   P.CCODI_AGRUPOL = U.AGRUPOL) AS NLISTA
				FROM PARTIDOS_POLITICOS P
				 ";
				
		if ($provincia!="")		
				$sql.= "WHERE SUBSTR(CCODI_UBIGEO,1,4) || '00' = '".$provincia."' ";

        $rs = $this->getDb()->Execute( $sql );
		$con = 0;
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
			
            if ( file_exists( _PATH_IMG_AGRUPACION_CNO . $_result[ $con ][ "CCODI_AGRUPOL" ] . ".jpg" ) )
                $_result[ $con ][ "IMAGENAGRUPACION" ] = $_result[ $con ][ "CCODI_AGRUPOL" ] . ".jpg";
            elseif ( file_exists( _PATH_IMG_AGRUPACION_CNO . $_result[ $con ][ "NLISTA" ] . ".jpg" ) )
                $_result[ $con ][ "IMAGENAGRUPACION" ] = $_result[ $con ][ "NLISTA" ] . ".jpg";				
            else
                $_result[ $con ][ "IMAGENAGRUPACION" ] = "onpe-chico.jpg";
	
			$con++;
            $rs->MoveNext();
        }

        return $_result;
    }
	
	public function getResultadosConsolidadoDistritoxUbigeo( $params ) {

        $ubigeo = $params[ "ubigeo" ];

        $cache_id_agregado = $ubigeo;
        $cache_id = "Resultados-ConsolidadoDistrito-detalle-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

    		$objUbi = new ubigeo();
			$objUbi->setDb($this->getDb());
			$this->getSmarty()->assign("_distritos",$objUbi->getListaDistritosxProvincia($ubigeo));

			$this->getSmarty()->assign("_lista_consolidado_distrito",$this->getResultadosConsolidadoDistrito($ubigeo));
			$this->getSmarty()->assign("_lista_partidos_politicos",$this->getListaPartidosPoliticos($ubigeo));
        }

        $retorna = $this->getSmarty()->fetch("EM/Resultados-ConsolidadoDistrito-detalle-html.tpl", $cache_id );
		
		echo $retorna;
    }

}