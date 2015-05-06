<?php

require_once ("dao/OTROS/ubigeo.class.php");
require_once ("dao/OTROS/actas.class.php");

class OpcionesRpta extends core
{

    public function displayMesas( $params ) {
        $ubigeo = $params[ "ubigeo" ];
        $nroMesa = $params[ "nroMesa" ];
        $pornumero = $params[ "pornumero" ];
        $tip_elec = $params[ "tipoElec" ];
		$tipoProcAUtilizar = ""; //Sirve el tipo de proceso de referencia cuyo valor es al entrar al acta a la primera vez si es que tiene regional
        $tipoProc = $params[ "tipoProceso" ];
        $_page = $params[ "page" ];  //sirve para número de paginador
        $elec_directo = $params[ "elec_directo" ];
        $boopornumero = $params[ "boopornumero" ];
        $tipoElec_tpl = "";

        $cache_id_agregado = $ubigeo . "-" . $tipoProc . "-" . $nroMesa . "-" . $_page;

        if ( $elec_directo == 1 )
            $cache_id = "OTROS/Actas-mesa-detalle-resultados-html.tpl" . $cache_id_agregado;
        else
            $cache_id = "OTROS/Actas-mesa-detalle-html.tpl" . $cache_id_agregado;

        if ( !$this->getSmarty()->isCached( $cache_id ) ) {
            //ACTAS ELECTORAL
            $objActa = new actas();
            $objActa->setDb( $this->getDb() );
            $objActa->setSmarty( $this->getSmarty() );

            // si sirve mandar vacio  a parametro tip elec para que imprima las dos pestañas de provincia y distrito
            //pero no sirve cuando se tiene que mostrar el titulo,copia, estado,a hi se tiene que especificar el tipo de eleccion porque depende de la eleccion
            $rsActaPestana = $objActa->getActaElectoralImprimePestañas( $nroMesa, '' );
			$rsActaPestanaTipoProcesos = $rsActaPestana[ 1 ];
			
			if ($tipoProc == "")
			{
			$tipoProcAUtilizar = "OTROS"; // lo iniciamos en ER, si hay un solo proceso entonces se asigna al nuevo valor
			if (count($rsActaPestanaTipoProcesos) == 1)
				$tipoProcAUtilizar = $rsActaPestanaTipoProcesos[0]["tip_proc"];
			}
			else
			{	// se ejecuta al hacer clic en su segunda pestaña en caso de que haya
				$tipoProcAUtilizar = $tipoProc;
			}
			
			
            // Devuelve en caso que haya actas para las dos tipos de elecciones
            $rsActas = $objActa->getActaElectoral( $nroMesa, $tipoProcAUtilizar );
			//$rsActas = $objActa->getActaElectoral( $nroMesa, '' );

            //La acta esta asociada a un solo tipo de eleccion
            if ( count( $rsActas ) == 1 ) {
                $tipoElec_tpl = $rsActas[ 0 ][ "TELECCION" ];
            }

			if ( $tipoProcAUtilizar == "OTROS" )
                $this->getSmarty()->assign( "_titulo_detalle_", "OTROS" );
			elseif ( $tipoProcAUtilizar == "EM" )
                $this->getSmarty()->assign( "_titulo_detalle_", "MUNICIPAL" );
			elseif ( $tipoProcAUtilizar == "" )
                $this->getSmarty()->assign( "_titulo_detalle_", "REGIONAL" );

			$this->getSmarty()->assign( "_votos_actas_1", $objActa->getVotos( $nroMesa, $tipoElec_tpl ) );
			$rsActaVotosNoValido1 = $objActa->getActasVotosNoValidosxNumeroActa( $nroMesa, $tipoElec_tpl );

			$this->getSmarty()->assign( "VOTOS_BLANCOS_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 0 ][ "TOTAL_VOTOS" ] : "0" );
			$this->getSmarty()->assign( "VOTOS_BLANCOS_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 0 ][ "TOTAL_VOTOS" ] : "0");
			$this->getSmarty()->assign( "VOTOS_BLANCOS_BILEGIBLE_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 0 ][ "BILEGIBLE" ] : "" );
			$this->getSmarty()->assign( "VOTOS_BLANCOS_BILEGIBLE_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 0 ][ "BILEGIBLE" ] : "" );
			$this->getSmarty()->assign( "VOTOS_NULOS_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 1 ][ "TOTAL_VOTOS" ] : "0" );
			$this->getSmarty()->assign( "VOTOS_NULOS_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 1 ][ "TOTAL_VOTOS" ] : "0" );
			$this->getSmarty()->assign( "VOTOS_NULOS_BILEGIBLE_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 1 ][ "BILEGIBLE" ] : "" );		
			$this->getSmarty()->assign( "VOTOS_NULOS_BILEGIBLE_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 1 ][ "BILEGIBLE" ] : "" );
			$this->getSmarty()->assign( "VOTOS_IMPUGNA_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 2 ][ "TOTAL_VOTOS" ] : "0" );
			$this->getSmarty()->assign( "VOTOS_IMPUGNA_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 2 ][ "TOTAL_VOTOS" ] : "0" );
			$this->getSmarty()->assign( "VOTOS_IMPUGNA_BILEGIBLE_1", (count($rsActaVotosNoValido1)) ? $rsActaVotosNoValido1[ 2 ][ "BILEGIBLE" ] : "" );		
			$this->getSmarty()->assign( "VOTOS_IMPUGNA_BILEGIBLE_2", (count($rsActaVotosNoValido2)) ? $rsActaVotosNoValido2[ 2 ][ "BILEGIBLE" ] : "" );		

            $rsActaUbigeo = $rsActaPestana[ 0 ];

            if ( $ubigeo == '' || $ubigeo == null )
                $ubigeo = $rsActaPestana[ 0 ];

            #nombre de los ubigeos
            #VERIFICAMOS SI ES UNA PROVINCIA O UN DISTRITO
            $utipo = "";
            $vProv = substr( $ubigeo, 4, strlen( $ubigeo ) ); #verifica si es una provincia
            if ( $vProv == '00' ) {
                $utipo = 'prov';
            }
            $objUbi = new ubigeo();
            $objUbi->setDb( $this->getDb() );
            $objUbi->setSmarty( $this->getSmarty() );

			/*if ($tip_elec == "")
				$objUbi->getDescUbigeo( $ubigeo, "01", $utipo );
			else*/
			
			$objUbi->getDescUbigeo( $ubigeo, "04", $utipo );
			
            #Imagen 
            $rsImagenActa = $objActa->getImagenActa_InstSufragio( $nroMesa, $tipoProcAUtilizar ); #Imagenes de Acta
            
			if (($tipoProcAUtilizar == "OTROS") || ($tipoProcAUtilizar == ""))
			{
				$rsResoluciones1 = $objActa->getImagenResoluciones( $nroMesa, $tipoProcAUtilizar,"O" );
				//$rsResoluciones2 = $objActa->getImagenResoluciones( $nroMesa, $tipoProcAUtilizar,"C" );
			}
			if ($tipoProcAUtilizar == "EM")
			{
				$rsResoluciones1 = $objActa->getImagenResoluciones( $nroMesa, $tipoProcAUtilizar,"P" );
				$rsResoluciones2 = $objActa->getImagenResoluciones( $nroMesa, $tipoProcAUtilizar,"D" );
			}
			
            if ( !is_array( $rsImagenActa ) ) {
                $img_src = "img/no_disponible.JPG";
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
                    $acta_imagen_ruta_ac = $_path_imagen_dir_ac . $nmbreArchivo . '.pdf';
                    $_file_php_ac = "acta_pdf.php";
                } else {
                    //  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
                    if ( file_exists( $_path_imagen_dir_ac . $nmbreArchivo . '.TIF' ) ) {
                        $_mostrar_img_ac = true;
                        $acta_imagen_ruta_ac = $_path_imagen_dir_ac . $nmbreArchivo . '.TIF';
                        $_file_php_ac = "genera_pdf.php";
                    } else {
                        //	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
                        $_mostrar_img_ac = false;
                    }
                }
				
                //	VERIFICAMOS SI EXISTE IMAGEN EN PDF PARA EL ACTA EN ESTA ELECCION
                if ( file_exists( $_path_imagen_dir_ao . $nmbreArchivoAO . '.pdf' ) ) {
                    $_mostrar_img_ao = true;
                    $acta_imagen_ruta_ao = $_path_imagen_dir_ao . $nmbreArchivoAO . '.pdf';
                    $_file_php_ao = "acta_pdf.php";
                } else {
                    //  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
                    if ( file_exists( $_path_imagen_dir_ao . $nmbreArchivoAO . '.TIF' ) ) {
                        $_mostrar_img_ao = true;
                        $acta_imagen_ruta_ao = $_path_imagen_dir_ao . $nmbreArchivoAO . '.TIF';
                        $_file_php_ao = "genera_pdf.php";
                    } else {
                        //	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
                        $_mostrar_img_ao = false;
                    }
                }
				
                //  INICIALIZAMOS LAS VARIABLES
                $mostrar_img_acta = false;
                $mostrar_img_acta_obs = false;
                $acta_imagen = '';
                $acta_imagen_obs = '';
                $_file_php_acta = '';
                $_file_php_acta_obs = '';

                if ( $_mostrar_img_ac && $_mostrar_img_ao ) {
                    $mostrar_img_acta = true;
                    $acta_imagen = $acta_imagen_ruta_ac;
                    $_file_php_acta = $_file_php_ac;

                    $mostrar_img_acta_obs = true;
                    $acta_imagen_obs = $acta_imagen_ruta_ao;
                    $_file_php_acta_obs = $_file_php_ao;
                } else {
                    if ( $_mostrar_img_ac ) {
                        $mostrar_img_acta = true;
                        $acta_imagen = $acta_imagen_ruta_ac;
                        $_file_php_acta = $_file_php_ac;
                    } else {
                        if ( $_mostrar_img_ao ) {
                            $mostrar_img_acta = true;
                            $acta_imagen = $acta_imagen_ruta_ao;
                            $_file_php_acta = $_file_php_ao;
                        }
                    }
                }
                $this->getSmarty()->assign( 'mostrar_img_acta', $mostrar_img_acta );
                $this->getSmarty()->assign( 'urlll', "pdf/" . $_file_php_acta . "?dir=" . base64_encode( $acta_imagen ) );
            }


            #Armamos un nuevco array para resoluciones
			$rowsRes1 = array();
			$rowsRes2 = array();
            $i = 0;
            if ( is_array( $rsResoluciones1 ) ) {
                foreach ( $rsResoluciones1 as $row ) {
                    $nombreResol = $row[ "CNUME_RESOL" ];
                    $rowsRes1[ $i ][ "numRes" ] = $row[ "CNUME_RESOL" ];
                    $rowsRes1[ $i ][ "numResJne" ] = $row[ "FREG_RESOL_JNE" ];
                    $acta_imagen_ruta = _PATH_IMG . "RE/" . $cntroCmputo . "/CNO/RECNO" . $nombreResol . ".TIF";

                    $_mostrar_img = false;

                    if ( file_exists( $acta_imagen_ruta ) )
                        $_mostrar_img = true;

                    $rowsRes1[ $i ][ "fileExite" ] = $_mostrar_img;
                    $url = "pdf/genera_pdf.php?dir=" . base64_encode( $acta_imagen_ruta );
                    $rowsRes1[ $i ][ 'Z_URL' ] = $url;
                    $estadoRes = $row[ "CESTADO_RESOL" ];
                    $strestadoRes = "";
                    switch ( $estadoRes ) {
                        case 'N' : $strestadoRes = "SIN PROCESAR";
                            break;
                        case 'D' : $strestadoRes = "EN PROCESO";
                            break;
                        case 'P' : $strestadoRes = "PROCESADO";
                            break;
                    }
                    $rowsRes1[ $i ][ 'estadoRes' ] = $strestadoRes;
                    $i++;
                }
            }
			if ( is_array( $rsResoluciones2 ) ) {
                foreach ( $rsResoluciones2 as $row ) {
                    $nombreResol = $row[ "CNUME_RESOL" ];
                    $rowsRes2[ $i ][ "numRes" ] = $row[ "CNUME_RESOL" ];
                    $rowsRes2[ $i ][ "numResJne" ] = $row[ "FREG_RESOL_JNE" ];
                    $acta_imagen_ruta = _PATH_IMG . "RE/" . $cntroCmputo . "/CNO/RECNO" . $nombreResol . ".TIF";

                    $_mostrar_img = false;

                    if ( file_exists( $acta_imagen_ruta ) )
                        $_mostrar_img = true;

                    $rowsRes2[ $i ][ "fileExite" ] = $_mostrar_img;
                    $url = "pdf/genera_pdf.php?dir=" . base64_encode( $acta_imagen_ruta );
                    $rowsRes2[ $i ][ 'Z_URL' ] = $url;
                    $estadoRes = $row[ "CESTADO_RESOL" ];
                    $strestadoRes = "";
                    switch ( $estadoRes ) {
                        case 'N' : $strestadoRes = "SIN PROCESAR";
                            break;
                        case 'D' : $strestadoRes = "EN PROCESO";
                            break;
                        case 'P' : $strestadoRes = "PROCESADO";
                            break;
                    }
                    $rowsRes2[ $i ][ 'estadoRes' ] = $strestadoRes;
                    $i++;
                }
            }
			
			$resoluciones = array();
			for ($indiceResol=0;$indiceResol<count($rowsRes1);$indiceResol++)
				$resoluciones[] = $rowsRes1[$indiceResol];
			
			for ($indiceResol=0;$indiceResol<count($rowsRes2);$indiceResol++)
			{
				if (!$this->SiYaIncluidoEnArregloResolucion($resoluciones,$rowsRes2,$indiceResol))
					$resoluciones[] = $rowsRes2[$indiceResol];
			}

            #asignamos las variables al TPL
            #el acta se puede encontrar tanto en elecciones distritales como provinciales
            #VOTO ELECTRONICO
			/*if ( $nroMesa != '' )
				$ASISTIO_NO_VOTO = $objActa->AsistioNovotoVEPElectronico( $nroMesa );

			$this->getSmarty()->assign( "_mesa_participa_vep_", $objActa->MesaParticipaVEP( $nroMesa )); */
			
            $this->getSmarty()->assign( "_ASISTIO_NO_VOTO_", $ASISTIO_NO_VOTO );
            $this->getSmarty()->assign( "_boopornumero", $boopornumero );
            $this->getSmarty()->assign("_procesos_tipo_arr_",$rsActaPestana[1]);
            $this->getSmarty()->assign( "_page_", $_page );
            $this->getSmarty()->assign( "tipoElec", $tipoElec_tpl );
			
			$this->getSmarty()->assign( "tipoProceso", $tipoProcAUtilizar );
            #si existe la mesa
            $this->getSmarty()->assign( "_pornumero_", $pornumero );
            $this->getSmarty()->assign( "_existe_mesa_", $rsActaUbigeo );
            #Asignamos el Ubigeo
            $this->getSmarty()->assign( "_ubigeo_", $ubigeo );
            #Nro de Mesa
            $this->getSmarty()->assign( "_nro_mesa_", $nroMesa );
            #variables de Imagenes
            $this->getSmarty()->assign( "_img_src_", $img_src );
            $this->getSmarty()->assign( "_img_res_", $img_res );
            $this->getSmarty()->assign( "_existeFile_arr", $existeFile_arr );
            $this->getSmarty()->assign( "_existeFile", $existeFile );
            #IMAGENES DE resoluciones
			$this->getSmarty()->assign( "_resoluciones_", $resoluciones );
            $this->getSmarty()->assign( "_resoluciones_1", $rowsRes1 );
			$this->getSmarty()->assign( "_resoluciones_2", $rowsRes2 );
        }

        #Acta Electoral	
        if ( $elec_directo == 1 )
            $this->getSmarty()->display( "OTROS/Actas-mesa-detalle-resultados-html.tpl", $cache_id );
        else
            $this->getSmarty()->display( "OTROS/Actas-mesa-detalle-html.tpl", $cache_id );
    }
	
	public function SiYaIncluidoEnArregloResolucion($resoluciones,$rowsRes,$indiceResol)	{
		$resultado = false;
		$NumeroResolucion = $rowsRes[$indiceResol]["numRes"];
		
		for ($i=0;$i<count($resoluciones);$i++)
		{
			if ($resoluciones[$i]["numRes"] == $NumeroResolucion)
				$resultado = true;
		}
		
		return $resultado;
	}

}

?>