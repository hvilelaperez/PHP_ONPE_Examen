<?php

date_default_timezone_set( 'America/Lima' );

# Encabezados 
session_start();
header( "Cache-Control: no-cache, must-revalidate" );
header( "Content-type: text/javascript; charset=utf-8" );
header( "Content-Type: text/html; charset=utf-8" );
putenv( "NLS_LANG=american_america.UTF8" );

# Configuración
define( "_DOCUMENT_ROOT", $_SERVER[ 'DOCUMENT_ROOT' ] . "/EXAMEN2015/" );

#DESARROLLO
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.49.52)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))");
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 10.0.10.29)(PORT = 1984)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))");
//define("_DB_SERVER", "(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.233)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))");
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 15.15.15.3)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = dbl4b)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.235)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))"); 
define( "_DB_SERVER", "(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.240)(PORT = 1522)))(CONNECT_DATA =  (SERVICE_NAME = dbde01)))" );
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.52)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = dc3r4t1b)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.49.109)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = dc3r4t1b)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 15.15.15.15)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = dbl4b)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.84.165)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.8)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = XE)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.48.105)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = DBODPE)))"); 
//define("_DB_SERVER","(DESCRIPTION =(ADDRESS_LIST =  (ADDRESS = (PROTOCOL = TCP)(HOST = 192.168.49.50)(PORT = 1521)))(CONNECT_DATA =  (SERVICE_NAME = BDCONS)))"); 
define( "_DB_TIPO", "oci8" );

//define("_DB_USUARIO","RESULTADOS_REL_201F"); 
//define("_DB_CLAVE","RESULTADOS_REL_201F");

define( "_DB_USUARIO", "DBEXAMEN" );
define( "_DB_CLAVE", "DBEXAMEN" );
define( "_USUARIO_ADM", "11111111" );
define( "_MINIMO_NOTA_APROBATORIA", "52" );
define( "_FECHA_INICIO_EXAMEN", "2015/05/18" );
define( "_HORA_INICIO_EXAMEN", "15:00:00" );
define( "_FECHA_LIMITE_EXAMEN", "2015/05/22" );
define( "_HORA_LIMITE_EXAMEN", "11:20:00" );

define( "_CACHE_LIFETIME", "0" );
define( "_MAGIC_QUOTES", "true" );
define( "_PATH_IMG", _DOCUMENT_ROOT . "actas/IMAGENES/" );
define( "_PATH_IMG_AGRUPACION_CNO", _DOCUMENT_ROOT . "imgs/simbolos/" );
define( "_PATH_IMG_CANDIDATO_CNO",  _DOCUMENT_ROOT . "imgs/candidatos/" );

define( "_sysb_records", "100" );
define( "_sysb_prerecords", "100" );
define( "_NOMBRE_ELECCION_PRESI_VICE", "Pres. Y Vicep." );
define( "_NOMBRE_ELECCION_CON", "Consejeros" );
define( "_NOMBRE_ELECCION_PROV", "Provincial" );
define( "_NOMBRE_ELECCION_DIST", "Distrital" );
define( "_NOMBRE_ELECCION_MUNICIPAL", "Municipal" );
define( "_NOMBRE_ELECCION_REGIONAL", "Regional" );

set_include_path( implode( PATH_SEPARATOR, array(
    realpath( _DOCUMENT_ROOT . 'librerias' ),
    realpath( _DOCUMENT_ROOT . 'dao' ),
    get_include_path(),
) ) );

# Carga las librerias base
require 'adodb/adodb.inc.php';
require 'smarty/libs/Smarty.class.php';
require 'core.class.php';

# Cadena de conexión
$db = NewADOConnection( _DB_TIPO );
$db->NConnect( _DB_SERVER, _DB_USUARIO, _DB_CLAVE );
$db->SetFetchMode( ADODB_FETCH_ASSOC );

# Manejador de cache y templates
$smarty = new Smarty();
$smarty->template_dir = _DOCUMENT_ROOT . "templates/tpl";
$smarty->compile_dir = _DOCUMENT_ROOT . "templates/compile";
$smarty->cache_dir = _DOCUMENT_ROOT . "templates/cache";
$smarty->config_dir = _DOCUMENT_ROOT . "templates/config";
$smarty->caching = false;
$smarty->compile_check = true;
$smarty->debugging = false;

# Funciones generales y de seguridad

function base64url_encode( $data ) {
    return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
}

function base64url_decode( $data ) {
    return base64_decode( str_pad( strtr( $data, '-_', '+/' ), strlen( $data ) % 4, '=', STR_PAD_RIGHT ) );
}

function saneaSql() {

    $arrayA = array("'", "\\", '/', 'select', 'update', 'delete', 'from', 'where', '=', 'and', '&', '?', '(', ')', 'document', '[', ']', 'iframe', 'alert', 'truncate', 'eval', 'drop', 'base64');
    $arrayB = array('', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '');
    if (isset($_GET)) {
        if (is_array($_GET)) {
            foreach ($_GET as $key => $value) {
                if (!is_array($_GET[$key]))
                    $_GET[$key] = str_ireplace($arrayA, $arrayB, html_entity_decode($value));
            }
        }
    }

    if (isset($_POST)) {
        if (is_array($_POST)) {
            foreach ($_POST as $key => $value) {
                if (!is_array($_POST[$key]))
                    $_POST[$key] = str_ireplace($arrayA, $arrayB, html_entity_decode($value));
            }
        }
    }
}

saneaSql();
