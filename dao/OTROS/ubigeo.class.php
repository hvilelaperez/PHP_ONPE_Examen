<?php

class ubigeo extends core
{

    var $ubigeo;
    var $dscDep;
    var $dscProv;
    var $dscDist;
    var $dscDepProvDist;
    var $tipoRevo;
    var $dscpcion;
    var $pdre;
    var $cdgoDep;
    var $cdgoProv;
    var $cdgoDist;
    var $cdgoPdre;

    function getCdgodep() {
        return $this->cdgoDep;
    }

    public function displayBuscarUbigeoPorNombre( $params ) {

        $filtroTipoElec = $params[ "tip_elec" ];
        $nombre = $params[ "nombre" ];
        $cache_id_agregado = $filtroTipoElec . "-" . $nombre;

        $cache_id = "Resultados-Ubigeo-Nombre-detalle-html.tpl" . $cache_id_agregado;
        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            $arrayResult = array( );
            $arrResult = $this->getArrayDistProvRev( $params );
            $registros = (sizeof( $arrResult ));
            $arrUbiPag = $arrResult;
            unset( $arrResult );
            if ( $params[ "page" ] == '' || $params[ "page" ] == 0 ) {
                $params[ "page" ] = 1;
            }

            $arrUbiData = $this->php_data_array( $arrUbiPag, $params );
            $paginas = $this->getPaginas( get_class( $this ), 'displayBuscarUbigeoPorNombre', 'divDetalle', $params, $registros );

            $arrResult = $arrUbiData;

            $totMesas = $registros;
            $nnombre = trim( $params[ "nombre" ] );
            $tip_elec = $params[ "tip_elec" ];
            $this->getSmarty()->assign( "_page_", $params[ "page" ] );
            $this->getSmarty()->assign( "_paginas_", $paginas );
            $this->getSmarty()->assign( "_nnombre_", $nnombre );
            $this->getSmarty()->assign( "tipoElec", $tip_elec );
            $this->getSmarty()->assign( "_total_r_", $registros );
            $this->getSmarty()->assign( "_resultados_ubigeo_", $arrResult );
        }
        $this->getSmarty()->display( "Resultados-Ubigeo-Nombre-detalle-html.tpl", $cache_id );
    }

    #descripcion de Ubigeos	

    public function getDescUbigeo( $pUbigeo, $tipoElec = '', $utipo = '' ) {
        $_result = array( );
        $strtipoele = "";
        if ( $tipoElec != "" )
            $sqlElec = " AND CTIPO_ELEC = '" . $tipoElec . "'";
        if ( $utipo == 'prov' )
            $pUbigeo = substr( $pUbigeo, 0, 4 );

        $sql = "SELECT CDGO_UBIGEO, DESC_DIST, 
						DESC_PROV, DESC_DEP 
				FROM UBIGEO_DEP_PROV_DIST_OTROS ";
			
        $sql .= "WHERE CDGO_UBIGEO LIKE '" . $pUbigeo . "%'" . $sqlElec;

        $rs = $this->getDb()->Execute( $sql );
        
        if ( !$rs->EOF ) {
            $this->setUbigeo( $res[ "CDGO_UBIGEO" ] );
            $this->setDscDep( htmlentities( $rs->fields[ "DESC_DEP" ] ) );
            $this->setDscProv( htmlentities( $rs->fields[ "DESC_PROV" ] ) );
            $this->setDscDist( htmlentities( $rs->fields[ "DESC_DIST" ] ) );
            $this->getSmarty()->assign( "cod_ubigeo", $rs->fields[ "CDGO_UBIGEO" ] );
            $this->getSmarty()->assign( "nom_departamento", htmlentities( $rs->fields[ "DESC_DEP" ] ) );

            $this->getSmarty()->assign( "nom_provincia", ($rs->fields[ "DESC_PROV" ] ) );
            if ( $utipo != 'prov' )
                $this->getSmarty()->assign( "nom_distrito", ($rs->fields[ "DESC_DIST" ] ) );
            else
                $this->getSmarty()->assign( "nom_distrito", " Todos " );
        }
    }

	public function getRegionesGeneral( $params ) {
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $tipoProc . "-" . $tipoC . "-" . $filtroTipoElec;

        if ( $tipoC == 'acta' )
            $cache_id = "region-actas-combo-html.tpl" . $cache_id_agregado;
        elseif ( $tipoC == 'acta' )
            $cache_id = "region-consolidado-combo-html.tpl" . $cache_id_agregado;			
		elseif ( $tipoC == 'resumenconsejeroregion' )
			$cache_id = "region-resumen-combo-html.tpl" . $cache_id_agregado;
		else
            $cache_id = "regionGeneral-combo-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            if ( $tipoC != 'acta' ) {
                if ( $filtroTipoElec != '' )
                    $sqlfiltroTipoElec = " WHERE UR.CTIPO_ELEC='" . $filtroTipoElec . "'";
            }
            $sql = "SELECT DISTINCT UR.CCODI_REGION AS CDGO_REG,
							   UR.TDESC_REGION AS DESC_REG,
							   UR.TUBIC_PADRE AS CDGO_PADRE 
					FROM UBIGEO_REG UR " . $sqlfiltroTipoElec . " ORDER BY 2";

            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_regiones", $_result );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/region-actas-combo-html.tpl", $cache_id );
		elseif ( $tipoC == 'consolidado' )
			$retorna = $this->getSmarty()->fetch( $tipoProc . "/region-consolidado-combo-html.tpl", $cache_id );
		elseif ( $tipoC == 'resumenconsejeroregion' )
			$retorna = $this->getSmarty()->fetch( $tipoProc . "/region-resumen-combo-html.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/regionGeneral-combo-html.tpl", $cache_id );

        echo $retorna;
    }


	public function getRegiones( $params ) {
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $tipoProc . "-" . $tipoC . "-" . $filtroTipoElec;

        if ( $tipoC == 'acta' )
            $cache_id = "region-actas-combo-html.tpl" . $cache_id_agregado;
        elseif ( $tipoC == 'acta' )
            $cache_id = "region-consolidado-combo-html.tpl" . $cache_id_agregado;			
		elseif ( $tipoC == 'resumenconsejeroregion' )
			$cache_id = "region-resumen-combo-html.tpl" . $cache_id_agregado;
		else
            $cache_id = "region-combo-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            if ( $tipoC != 'acta' ) {
                if ( $filtroTipoElec != '' )
                    $sqlfiltroTipoElec = " WHERE UR.CTIPO_ELEC='" . $filtroTipoElec . "'";
            }
            $sql = "SELECT DISTINCT UR.CCODI_REGION AS CDGO_REG,
							   UR.TDESC_REGION AS DESC_REG,
							   UR.TUBIC_PADRE AS CDGO_PADRE 
					FROM UBIGEO_REG UR " . $sqlfiltroTipoElec . " ORDER BY 2";

            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_regiones", $_result );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/region-actas-combo-html.tpl", $cache_id );
		elseif ( $tipoC == 'consolidado' )
			$retorna = $this->getSmarty()->fetch( $tipoProc . "/region-consolidado-combo-html.tpl", $cache_id );
		elseif ( $tipoC == 'resumenconsejeroregion' )
			$retorna = $this->getSmarty()->fetch( $tipoProc . "/region-resumen-combo-html.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/region-combo-html.tpl", $cache_id );

        echo $retorna;
    }
	
	public function getProvinciasxRegion( $params ) {
        $cdgoPdre = $params[ "reg_id" ];
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $cdgoPdre . "-" . $filtroTipoElec . "-" . $tipoProc . "-" . $tipoC;

        if ( $tipoC == 'acta' )
            $cache_id = "provincia_actas_combo.tpl" . $cache_id_agregado;
        elseif ( $tipoC == 'consolidado' )
            $cache_id = "provincia_consolidado_combo.tpl" . $cache_id_agregado;		
        else
            $cache_id = "provincia_combo.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            if ( $tipoC != 'acta' ) {
                if ( $filtroTipoElec != "" )
                    $sqlfiltroTipoElec = " AND UP.CTIPO_ELEC='" . $filtroTipoElec . "'";
            }
            $sql = "SELECT DISTINCT UP.CCODI_UBIGEO AS CDGO_PROV,
							   UP.TDESC_UBIGEO AS DESC_PROV,
							   UP.TUBIC_PADRE AS CDGO_PADRE
						FROM UBIGEO_PROV_REG UP
						WHERE UP.TUBIC_PADRE = '" . $cdgoPdre . "'" . $sqlfiltroTipoElec . "  ORDER BY 2";

            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_provincias", $_result );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_actas_combo.tpl", $cache_id );
        elseif ( $tipoC == 'consolidado' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_consolidado_combo.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_combo.tpl", $cache_id );

        echo $retorna;
    }
	
	public function getDepartamento( $ubigeo, $tipoElec ) {
		$sql = "SELECT CCODI_UBIGEO AS CDGO_DEP,
					   TDESC_UBIGEO AS DESC_DEP,
					   TUBIC_PADRE AS CDGO_PADRE
				FROM UBIGEO_DEP_REG
				WHERE CCODI_UBIGEO = '" . $ubigeo . "' AND CTIPO_ELEC = '" . $tipoElec . "' ";
		$rs = $this->getDb()->Execute( $sql );

		while ( !$rs->EOF ) {
			$_result[ ] = $rs->fields;
			$rs->MoveNext();
		}
		
		return $_result;
	}
	
    public function getDepartamentos( $params ) {
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $tipoProc . "-" . $tipoC . "-" . $filtroTipoElec;

        if ( $tipoC == 'acta' )
            $cache_id = "departamento-actas-combo-html.tpl" . $cache_id_agregado;
        elseif ( $tipoC == 'acta' )
            $cache_id = "departamento-consolidado-combo-html.tpl" . $cache_id_agregado;			
        else
            $cache_id = "departamento-combo-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            if ( $tipoC != 'acta' ) {
                if ( $filtroTipoElec != '' )
                    $sqlfiltroTipoElec = " WHERE UD.CTIPO_ELEC='" . $filtroTipoElec . "'";
            }
            $sql = "SELECT DISTINCT UD.CCODI_UBIGEO AS CDGO_DEP,
							   UD.TDESC_UBIGEO AS DESC_DEP,
							   UD.TUBIC_PADRE AS CDGO_PADRE 
					FROM UBIGEO_DEP_OTROS UD " . $sqlfiltroTipoElec . " ORDER BY 2";

            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_departamentos", $_result );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/departamento-actas-combo-html.tpl", $cache_id );
		elseif ( $tipoC == 'consolidado' )
			$retorna = $this->getSmarty()->fetch( $tipoProc . "/departamento-consolidado-combo-html.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/departamento-combo-html.tpl", $cache_id );

        echo $retorna;
    }

	public function getProvincia( $ubigeo, $tipoElec ) {
		$sql = "SELECT CCODI_UBIGEO AS CDGO_PROV,
					   TDESC_UBIGEO AS DESC_PROV,
					   TUBIC_PADRE AS CDGO_PADRE
				FROM UBIGEO_PROV_REG
				WHERE CCODI_UBIGEO = '" . $ubigeo . "' AND CTIPO_ELEC = '" . $tipoElec . "' ";
		$rs = $this->getDb()->Execute( $sql );

		while ( !$rs->EOF ) {
			$_result[ ] = $rs->fields;
			$rs->MoveNext();
		}
		
		return $_result;
	}
	
    public function getProvincias( $params ) {
        $cdgoPdre = $params[ "dep_id" ];
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $cdgoPdre . "-" . $filtroTipoElec . "-" . $tipoProc . "-" . $tipoC;

        if ( $tipoC == 'acta' )
            $cache_id = "provincia_actas_combo.tpl" . $cache_id_agregado;
        elseif ( $tipoC == 'consolidado' )
            $cache_id = "provincia_consolidado_combo.tpl" . $cache_id_agregado;		
        else
            $cache_id = "provincia_combo.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

		
            if ( $tipoC != 'acta' ) {
                if ( $filtroTipoElec != "" )
				{
                    $sqlfiltroTipoElec = " AND UP.CTIPO_ELEC='" . $filtroTipoElec . "'";
					//$sqlfiltroTipoElec = " AND UP.CTIPO_ELEC=:filtroTipoElec";
				}
            }
			//$cdgoPdre.="' or '1' = '1";
			//$cdgoPdre.="';update TAB_TX_VEP set CASIST = '0' WHERE CNUME_ACTA = '100008'";
            $sql = "SELECT DISTINCT UP.CCODI_UBIGEO AS CDGO_PROV,
							   UP.TDESC_UBIGEO AS DESC_PROV,
							   UP.TUBIC_PADRE AS CDGO_PADRE
						FROM UBIGEO_PROV_OTROS UP
						WHERE UP.TUBIC_PADRE = '" . $cdgoPdre . "'" . $sqlfiltroTipoElec . "  ORDER BY 2";

			/*$sql = "SELECT DISTINCT UP.CCODI_UBIGEO AS CDGO_PROV,
							   UP.TDESC_UBIGEO AS DESC_PROV,
							   UP.TUBIC_PADRE AS CDGO_PADRE
						FROM UBIGEO_PROV_OTROS UP
						WHERE UP.TUBIC_PADRE =:cdgoPdre " . $sqlfiltroTipoElec . "  ORDER BY 2";*/
			
			
			//$stmt = $this->getDb()->Prepare( $sql);
			//$cdgoPdre.="';update TAB_TX_VEP set CASIST = '0' WHERE CNUME_ACTA = '100008';commit;"
			
			//$this->getDb()->Parameter($stmt,$cdgoPdre,'CDGOPDRE');
			//$this->getDb()->Parameter($stmt,$filtroTipoElec, 'filtroTipoElec');			
			//$rs = $this->getDb()->Execute($stmt); 			
			
            $rs = $this->getDb()->Execute( $sql );
            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_provincias", $_result );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_actas_combo.tpl", $cache_id );
        elseif ( $tipoC == 'consolidado' )
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_consolidado_combo.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( $tipoProc . "/provincia_combo.tpl", $cache_id );

        echo $retorna;
    }

	public function getDistrito( $ubigeo, $tipoElec ) {
		$sql = "SELECT CCODI_UBIGEO AS CDGO_DIST,
						   TDESC_UBIGEO AS DESC_DIST,
						   TUBIC_PADRE AS CDGO_PADRE
					 FROM UBIGEO_DIST_OTROS
					WHERE CCODI_UBIGEO = '" . $ubigeo . "' AND CTIPO_ELEC = '" . $tipoElec . "' ";
		$rs = $this->getDb()->Execute( $sql );

		while ( !$rs->EOF ) {
			$_result[ ] = $rs->fields;
			$rs->MoveNext();
		}
		
		return $_result;
	}
	
    public function getDistritos( $params ) {
        $cdgoPdre = $params[ "prov_id" ];
		$filtroTipoElec = $params[ "tipoElec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $pantalla = $params[ "pantalla" ];
        $_result = array( );
        $sqlfiltroTipoElec = "";

        $cache_id_agregado = $cdgoPdre . "-" . $filtroTipoElec . "-" . $tipoProc . "-" . $tipoC . "-" . $pantalla;

        if ( $tipoC == 'acta' )
            $cache_id = "distrito_actas_combo.tpl" . $cache_id_agregado;
        else if ( $tipoC == 'autoridad' )
            $cache_id = "distrito_autoridad_combo.tpl" . $cache_id_agregado;
        else
            $cache_id = "distrito_combo.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {

            if ( $tipoC !== 'acta' ) {
                if ( $filtroTipoElec != "" )
                    $sqlfiltroTipoElec = " AND UD.CTIPO_ELEC='" . $filtroTipoElec . "'";
            }
            $sql = "SELECT DISTINCT UD.CCODI_UBIGEO AS CDGO_DIST,
							   UD.TDESC_UBIGEO AS DESC_DIST,
							   UD.TUBIC_PADRE AS CDGO_PADRE
						 FROM UBIGEO_DIST_OTROS UD
						WHERE UD.TUBIC_PADRE = '" . $cdgoPdre . "'" . $sqlfiltroTipoElec . " ORDER BY 2";
            $rs = $this->getDb()->Execute( $sql );

            while ( !$rs->EOF ) {
                $_result[ ] = $rs->fields;
                $rs->MoveNext();
            }
            $this->getSmarty()->assign( "tipoElec", $filtroTipoElec );
            $this->getSmarty()->assign( "_distritos", $_result );
            $this->getSmarty()->assign( "_provincia_padre_", $cdgoPdre );
            $this->getSmarty()->assign( "_pantalla_", $pantalla );
        }

        if ( $tipoC == 'acta' )
            $retorna = $this->getSmarty()->fetch( "OTROS/distrito_actas_combo.tpl", $cache_id );
        else if ( $tipoC == 'autoridad' )
            $retorna = $this->getSmarty()->fetch( "EM/distrito_autoridad_combo.tpl", $cache_id );
        else
            $retorna = $this->getSmarty()->fetch( "OTROS/distrito_combo.tpl", $cache_id );

        echo $retorna;
    }
	
    public function getDepartamentosFormatoCadena( $params ) {

        $cadena = "";
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $sqlfiltroTipoElec = "";

        if ( $tipoC !== 'acta' ) {
            if ( $filtroTipoElec != "" )
                $sqlfiltroTipoElec = " WHERE UD.CTIPO_ELEC='" . $filtroTipoElec . "'";
        }


        $sql = "SELECT DISTINCT UD.CCODI_UBIGEO AS CDGO_DEP,
							   UD.TDESC_UBIGEO AS DESC_DEP,
							   UD.TUBIC_PADRE AS CDGO_PADRE
						FROM UBIGEO_DEP_OTROS UD " . $sqlfiltroTipoElec . " ORDER BY 2";

        $rs = $this->getDb()->Execute( $sql );

        while ( !$rs->EOF ) {
            $cadena = $cadena . $rs->fields[ "CDGO_DEP" ] . "&" . $rs->fields[ "DESC_DEP" ] . "|";
            $rs->MoveNext();
        }

        if ( $rs->RecordCount() > 0 )
            $cadena = substr( $cadena, 0, -1 );

        echo $cadena;
    }

    public function getProvinciasFormatoCadena( $params ) {

        $cadena = "";
        $cdgoPdre = $params[ "departamentoid" ];
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoProc = $params[ "tipoProc" ];
        $tipoC = $params[ "tipoC" ];
        $sqlfiltroTipoElec = "";

        if ( $tipoC !== 'acta' ) {
            if ( $filtroTipoElec != "" )
                $sqlfiltroTipoElec = " AND UP.CTIPO_ELEC='" . $filtroTipoElec . "'";
        }

        $sql = "SELECT DISTINCT UP.CCODI_UBIGEO AS CDGO_PROV,
							   UP.TDESC_UBIGEO AS DESC_PROV,
							   UP.TUBIC_PADRE AS CDGO_PADRE
						FROM UBIGEO_PROV_OTROS UP
						WHERE UP.TUBIC_PADRE = '" . $cdgoPdre . "'" . $sqlfiltroTipoElec . "  ORDER BY 2";

        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $cadena = $cadena . $rs->fields[ "CDGO_PROV" ] . "&" . $rs->fields[ "DESC_PROV" ] . "|";
            $rs->MoveNext();
        }

        if ( $rs->RecordCount() > 0 )
            $cadena = substr( $cadena, 0, -1 );

        echo $cadena;
    }

    public function getDistritosFormatoCadena( $params ) {

        $cadena = "";
        $cdgoPdre = $params[ "prov_id" ];
        $filtroTipoElec = $params[ "tip_elec" ];
        $tipoC = $params[ "tipoC" ];
        $sqlfiltroTipoElec = "";

        if ( $tipoC !== 'acta' ) {
            if ( $filtroTipoElec != "" )
                $sqlfiltroTipoElec = " AND UD.CTIPO_ELEC='" . $filtroTipoElec . "'";
        }

        $sql = "SELECT DISTINCT UD.CCODI_UBIGEO AS CDGO_DIST,
							   UD.TDESC_UBIGEO AS DESC_DIST,
							   UD.TUBIC_PADRE AS CDGO_PADRE
						 FROM UBIGEO_DIST_OTROS UD
						WHERE UD.TUBIC_PADRE = '" . $cdgoPdre . "'" . $sqlfiltroTipoElec . " ORDER BY 2";

        $rs = $this->getDb()->Execute( $sql );
		
        while ( !$rs->EOF ) {
            $cadena = $cadena . $rs->fields[ "CDGO_DIST" ] . "&" . $rs->fields[ "DESC_DIST" ] . "|";
            $rs->MoveNext();
        }

        if ( $rs->RecordCount() > 0 )
            $cadena = substr( $cadena, 0, -1 );

		
        echo $cadena;
    }

    public function getArrayDistProvRev( $params ) {
        $nombre = $this->quitarTilde( $params[ "nombre" ] );
        $tip_elec = $params[ "tip_elec" ];
        $arrResult = $this->getDistRevPrNmbre( $nombre, $tip_elec );
        return $arrResult;
    }

    public function getListaDistritos() {
        $sql = "SELECT CDGO_UBIGEO, DESC_DIST, DESC_PROV, DESC_DEP 
				  FROM UBIGEO_DEP_PROV_DIST_MUNI
				  WHERE SUBSTR(CDGO_UBIGEO,5,2) <> '00' 
				  ORDER BY DESC_DIST ";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }
        return $_result;
    }

    public function getListaDistritosxProvincia($provincia) {
        $sql = "SELECT CDGO_UBIGEO, DESC_DIST, DESC_PROV, DESC_DEP 
				  FROM UBIGEO_DEP_PROV_DIST_MUNI ";
				  
		if ($provincia!="")		  
			$sql.= "WHERE SUBSTR(CDGO_UBIGEO,1,4)||'00' = '".$provincia."' ";
				  
		$sql.=	  "ORDER BY DESC_DIST ";

        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }
        return $_result;
    }

    #nombre del ubigeo

    public function getDistRevPrNmbre( $nmbreDist, $tipoele = '' ) {
        $sql = "SELECT CDGO_UBIGEO, DESC_DIST, 
					DESC_PROV, DESC_DEP 
				  FROM UBIGEO_DEP_PROV_DIST_MUNI
				  WHERE upper(DESC_DIST) LIKE '" . strtoupper( $nmbreDist ) . "%' 
				  AND CTIPO_ELEC='" . $tipoele . "'";
        $rs = $this->getDb()->Execute( $sql );
        while ( !$rs->EOF ) {
            $_result[ ] = $rs->fields;
            $rs->MoveNext();
        }
        return $_result;
    }

    #para el XML

    public function getDesUbigeoPresentacion( $tipoElec ) {
        $sql = "SELECT UD.UBIGEO, UD.DESCRIPCION, UD.PADRE 
			FROM UBIGEO_DESCRIPCION_MUNI UD 
			WHERE UD.UBIGEO != '000000' AND UD.CTIPO_ELEC = '" . $tipoElec . "' 
			ORDER BY UD.DESCRIPCION ASC";

        $rs = $this->getDb()->Execute( $sql );
        $i = 0;
        while ( !$rs->EOF ) {
            $rowsXML[ $i ][ "UBIGEO" ] = $rs->fields[ "UBIGEO" ];
            $rowsXML[ $i ][ "DESCRIPCION" ] = $rs->fields[ "DESCRIPCION" ];
            $rowsXML[ $i ][ "PADRE" ] = $rs->fields[ "PADRE" ];
            $i++;
            $rs->MoveNext();
        }
        return $rowsXML;
    }

    #get y set

    public function setCdgodep( $cdgoDep ) {
        $this->cdgoDep = $cdgoDep;
    }

    public function getCdgoprov() {
        return $this->cdgoProv;
    }

    public function setCdgoprov( $cdgoProv ) {
        $this->cdgoProv = $cdgoProv;
    }

    public function getCdgodist() {
        return $this->cdgoDist;
    }

    public function setCdgodist( $cdgoDist ) {
        $this->cdgoDist = $cdgoDist;
    }

    public function getDscpcion() {
        return $this->dscpcion;
    }

    public function setDscpcion( $dscpcion ) {
        $this->dscpcion = $dscpcion;
    }

    public function getPdre() {
        return $this->pdre;
    }

    public function setPdre( $pdre ) {
        $this->pdre = $pdre;
    }

    public function getTipoRevo() {
        return $this->tipoRevo;
    }

    public function setTipoRevo( $tipoRevo ) {
        $this->tipoRevo = $tipoRevo;
    }

    public function getDscDepProvDist() {
        $dscUbgeo = "";
        if ( $this->dscDist == "" ) {
            $dscUbgeo = $this->dscDep . " - " . $this->dscProv;
        } else {
            $dscUbgeo = $this->dscDep . " - " . $this->dscProv . " - " . $this->dscDist;
        }
        return $dscUbgeo;
    }

    public function setDscDepProvDist( $dscDepProvDist ) {
        $this->dscDepProvDist = $dscDepProvDist;
    }

    public function getUbigeo() {
        return $this->ubigeo;
    }

    public function setUbigeo( $ubigeo ) {
        $this->ubigeo = $ubigeo;
    }

    public function getDscDep() {
        return $this->dscDep;
    }

    public function setDscDep( $dscDep ) {
        $this->dscDep = $dscDep;
    }

    public function getDscProv() {
        return $this->dscProv;
    }

    public function setDscProv( $dscProv ) {
        $this->dscProv = $dscProv;
    }

    public function getDscDist() {
        return $this->dscDist;
    }

    public function setDscDist( $dscDist ) {
        $this->dscDist = $dscDist;
    }

    public function getTtloRev() {
        $ttlo = "";
        if ( $this->tipoRevo == "3" ) {
            $ttlo = "PROVINCIAL - DISTRITAL";
        } else if ( $this->tipoRevo == "2" ) {
            $ttlo = "PROVINCIAL";
        } else if ( $this->tipoRevo == "1" ) {
            $ttlo = "DISTRITAL";
        }
        return $ttlo;
    }

}

?>