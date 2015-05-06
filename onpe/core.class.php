<?php

class core {

    private $db;
    private $smarty;

    public function __construct( $db = null ) {
        if ( $db ) {
            $this->db = $db;
        }
    }
    
    public function setDb($db) {
        $this->db = $db;
    }

    public function getDb() {
        return $this->db;
    }

    public function setSmarty($smarty) {
        $this->smarty = $smarty;
    }

    public function getSmarty() {
        return $this->smarty;
    }

    #Version del navegador que se usa para intenet explorar

    public function getBrowser() {
        $agent = ( isset($_SERVER['HTTP_USER_AGENT']) ) ? strtolower($_SERVER['HTTP_USER_AGENT']) : false;
        $ie_version = false;
        if (preg_match("/msie/", $agent) && !preg_match("/opera/", $agent)) {
            $val = explode(" ", stristr($agent, "msie"));
            $ver = explode(".", $val[1]);
            $ie_version = $ver[0];
            $ie_version = preg_replace("/[^0-9,.,a-z,A-Z]/", "", $ie_version);
        }
        return $ie_version;
    }

    public function elParams($list) { #elabora params para el campo params //para guardar
        $params = '';
        foreach ($list as $key => $value) {
            if (is_array($list[$key])) {
                $arr = '';
                foreach ($list[$key] as $val) {
                    $arr .= $val[0] . ",";
                }
                $params .= $key . "=" . substr($arr, 0, (strlen($arr) - 1)) . "|";
            } else {
                $params .= $key . "=" . $value . "|";
            }
        }
        return $params;
    }

    public function leerParams($str) {//Funcion para leer los parametros del campos params
        $arrP = explode("|", $str);
        foreach ($arrP as $key => $val) {
            if ($val != '') {
                $nC = strpos($val, "=", 1); #posicion de =
                $nV = substr($val, 0, $nC); //Nombre de la Variable
                $vV = substr($val, ($nC + 1), strlen($val)); //valor de la Variable
                $arr[$nV] = $vV;
            }
        }
        return $arr;
    }

    public function getIp() {
        global $HTTP_SERVER_VARS;
        if ($HTTP_SERVER_VARS["HTTP_X_FORWARDED_FOR"] != "") {
            $ip = $HTTP_SERVER_VARS["HTTP_X_FORWARDED_FOR"];
        } else {
            $ip = $HTTP_SERVER_VARS["REMOTE_ADDR"];
        }
        return $ip;
    }

    #funcion sanea sql

    public function validaParametro($parametro) {
        if (get_magic_quotes_gpc()) {
            $parametro = stripslashes($parametro);
        } else {
            $parametro = addslashes($parametro);
        }
        return $parametro;
    }

    #funcion url amigable

    public function urlAmigable($string) {
        $string = preg_replace("`\[.*\]`U", "", $string);
        $string = preg_replace('`&(amp;)?#?[a-z0-9]+;`i', '-', $string);
        $string = htmlentities($string, ENT_COMPAT, 'utf-8');
        $string = preg_replace("`&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);`i", "\\1", $string);
        $string = preg_replace(array("`[^a-z0-9]`i", "`[-]+`"), "-", $string);
        return strtolower(trim($string, '-'));
    }

    public function fck_escapejschars($str) {
        $str = mb_ereg_replace("/", "&#47;", $str);
        $str = mb_ereg_replace("\"", "&quot;", $str);
        $str = mb_ereg_replace("'", "&#39;", $str);
        $str = mb_ereg_replace("<", "&lt;", $str); // for inclusion in HTML
        $str = mb_ereg_replace(">", "&gt;", $str);

        return $str;
    }

#Paginados ---------------------------------------------------
    #paginaci�n

    public function getPaginas($class, $method, $div, $params, $records, $por_pagina = _sysb_records) {
        if ($records <= 0) {
            return 1;
        } else {
            $_pages = ceil($records / $por_pagina);
            if ($params["page"] <= 0)
                $params["page"] = 1;
            if ($params["page"] > $_pages)
                $params["page"] = 1;
            if ($_pages == 1)
                return 1;
            #hay mas de una pagina (al menos 2)
            $_cadena = "";
            $_pivot = $params;
            $_params = "";
            foreach ($_pivot as $key => $value) {
                if ($key != 'page') {
                    $_params.="&" . $key . "=" . addslashes($value);
                }
            }
            $tmpx = $params["page"];
            $pagAc = $tmpx;
            $lim = (($tmpx - _sysb_prerecords) <= 0) ? '1' : ($tmpx - _sysb_prerecords);
            $lims = $tmpx + _sysb_prerecords;

            if ($pagAc > 1) {
                $_params.='&page=1';
                $_cadena.="<a href=\"javascript:void(0)\" class=\"paginador-n1\" onclick=\"javascript:getPageWeb('','" . $class . "','" . $method . "','" . $div . "','" . $_params . "')\"> << </a>";
                $pagAnt = @ceil($pagAc - 1);
                $_params .= '&page=' . $pagAnt;
                $_cadena.="<a href=\"javascript:void(0)\" class=\"paginador-n1\" onclick=\"javascript:getPageWeb('','" . $class . "','" . $method . "','" . $div . "','" . $_params . "')\"> < </a>";
            }

            for ($i = 1; $i <= $_pages; $i++) {
                $_params.='&page=' . $i;
                #armo la cadena $_params
                if ($i >= $lim && $i <= $lims) {
                    if ($i != $tmpx) {
                        $_cadena.="<a href=\"javascript:void(0)\" class=\"paginador-n1\" onclick=\"javascript:getPageWeb('','" . $class . "','" . $method . "','" . $div . "','" . $_params . "')\">" . $i . "</a>";
                    } else {
                        $_cadena.= "<a class=\"paginador-n2\">" . $i . "</a>";
                    }
                }
            }
            if ($pagAc < $_pages) {

                $pagSig = @ceil($pagAc + 1);
                $_params .= '&page=' . $pagSig;
                $_cadena.="<a href=\"javascript:void(0)\" class=\"paginador-n1\" onclick=\"javascript:getPageWeb('','" . $class . "','" . $method . "','" . $div . "','" . $_params . "')\"> > </a>";

                $_params.='&page=' . $_pages;
                $_cadena.="<a href=\"javascript:void(0)\" class=\"paginador-n1\" onclick=\"javascript:getPageWeb('','" . $class . "','" . $method . "','" . $div . "','" . $_params . "')\"> >> </a>";
            }
            return $_cadena;
        }
    }

    #solo para las categoriasd

    public function php_data_array($_aData, $params, $_href = "index.php") {
        $__ids = $_aData;
        #paginado
        if (is_array($__ids)) {
            $__elementos = @count($__ids);
            $__pagina = ($params["page"] == '') ? "1" : $params["page"];
            $__paginas = @ceil($__elementos / _sysb_records);
            $__pagina = ($__pagina > $__paginas) ? "1" : $__pagina;
            $__inicio = ($__pagina - 1) * _sysb_records;
            $__fin = $__inicio + (_sysb_records - 1);
            unset($_aData); #
            for ($_i = $__inicio; $_i <= $__fin; $_i++) {
                if (isset($__ids[$_i]))
                    $_aData[] = $__ids[$_i];
            }
        }
        #retornmos la data
        return $_aData;
        #fin paginado
    }

#------------------------------------------------------------------------	
    #funciones Categorias 
    #ident de la categorias // array elaborado

    function indentRows(& $rows) {

        $children = array();
        if (count($rows)) {
            $con = 1;
            $ids = 0;
            foreach ($rows as $v) {
                $pt = $v["parent"];
                $list = @$children[$pt] ? $children[$pt] : array();
                if ($con == 1 && $pt > 0 && $_POST[page] > 1) {
                    array_push($list, $v);
                    $children[$pt] = $list;
                } else {


                    array_push($list, $v);
                    $children[$pt] = $list;
                }
                $con++;
            }
        }
        $categories = $this->treerecurse($ids, '', array(), $children);
        return $categories;
    }

    #tree source multinivel

    public function treerecurse($id, $indent, $list, &$children, $maxlevel = 9999, $level = 0, $type = 1) {
        if (@$children[$id] && $level <= $maxlevel) {
            foreach ($children[$id] as $v) {
                $id = $v["id"];

                if ($type) {
                    $pre = '<sup>|_</sup>&nbsp;';
                    $spacer = '.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                } else {
                    $pre = '- ';
                    $spacer = '&nbsp;&nbsp;';
                }

                if ($v["parent"] == 0) {
                    $txt = $v["name"];
                } else {
                    $txt = $pre . $v["name"];
                }
                $pt = $v["parent"];
                $list[$id] = $v;
                $list[$id]["treename"] = "$indent$txt";
                $list[$id]["children"] = count(@$children[$id]);
                $list = $this->treerecurse($id, $indent . $spacer, $list, $children, $maxlevel, $level + 1, $type);
            }
        }
        return $list;
    }

    #Funcion para descomprimir zips

    public function unZip($archivo, $ruta = '', $ruta_des = '') {
        #zips
        include_once (_sysb_path . "lib/pclzip.lib.php");
        $archive = new PclZip($archivo);
        if ($archive->extract(PCLZIP_OPT_PATH, $ruta_des, PCLZIP_OPT_REMOVE_PATH, $ruta_des) == 0) {
            die("Error : " . $archive->errorInfo(true));
            return false;
        }
        return true;
    }

    public function imprimir($arr) {
        echo "<pre>";
        print_r($arr);
        echo "</pre>";
    }

    #Iamgenes Recortar

    public function imagen_thumb($carpeta, $file, $carpdes, $ancho, $alto, $suf = 'T_') {
        require_once(_sysb_path . "lib/thumbnail.inc.php");
        define("_M_FOTO1_W", $ancho);
        define("_M_FOTO1_H", $alto);
        if (!file_exists($carpeta . $file)) {
            return;
        }
        if ($file != '') {
            $imagen = explode(".", $file);
            $img = '';
            if ((count($imagen) - 1) > 1) {
                $img = $imagen[(count($imagen) - 1)];
            } else {
                $img = $imagen[1];
            }
            switch ($img) {
                case 'jpg' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return ($carpdes . $suf . $file);
                    break;
                case 'JPG' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return ($carpdes . $suf . $file);
                    break;

                case 'gif' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return (carpdes . $suf . $file);
                    break;
                case 'GIF' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return ($carpdes . $suf . $file);
                    break;
                case 'png' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return ($carpdes . $suf . $file);
                    break;
                case 'PNG' : $thumb = new Thumbnail($carpeta . $file);
                    $thumb->resize($ancho, $alto);
                    $thumb->save($carpdes . $suf . $file);
                    return ($carpdes . $suf . $file);
                    break;
                default: return "Error Ingrese Una Imagen";
            }
        }
    }

    public function fechacreacionWeb($fecha) {
        $arrMes = array("Vacio", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre");
        $hora = substr($fecha, 10, 9);
        $fecha = substr($fecha, 0, 10);
        $arrFecha = explode("-", $fecha);
        $ffecha = $arrFecha[2] . " de " . $arrMes[(int) $arrFecha[1]] . " del " . $arrFecha[0];

        return $ffecha;
    }

    public function diaSemana($fecha) {
        $arrMes = array("Vacio", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre");
        $dias = array("No", "Lunes", "Martes", "Mi&eacute;rcoles", "Jueves", "Viernes", "Sabado", "Domingo");

        $fecha = substr($fecha, 0, 10);
        $arrFecha = explode("-", $fecha);
        $dia = date(N, strtotime($fecha));
        $diaN = $dias[(int) $dia];
        $diaS = $dias[(int) $dia];

        $ffecha = $diaS;
        return $ffecha;
    }

    public function mesANIO($fecha) {
        $arrMes = array("Vacio", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre");
        $hora = substr($fecha, 10, 9);
        $fecha = substr($fecha, 0, 10);
        $arrFecha = explode("-", $fecha);
        $ffecha = $arrFecha[2] . " de " . $arrMes[(int) $arrFecha[1]] . " del " . $arrFecha[0];
        return $ffecha;
    }

    #ONPE

    public function quitarTilde($s) {
        $s = str_replace("�", "a", $s);
        $s = str_replace("�", "A", $s);
        $s = str_replace("�", "I", $s);
        $s = str_replace("�", "i", $s);
        $s = str_replace("�", "e", $s);
        $s = str_replace("�", "E", $s);
        $s = str_replace("�", "o", $s);
        $s = str_replace("�", "O", $s);
        $s = str_replace("�", "u", $s);
        $s = str_replace("�", "U", $s);
        return $s;
    }
	
	function array_sort($array, $on, $order=SORT_ASC)
	{
		$new_array = array();
		$sortable_array = array();

		if (count($array) > 0) {
			foreach ($array as $k => $v) {
				if (is_array($v)) {
					foreach ($v as $k2 => $v2) {
						if ($k2 == $on) {
							$sortable_array[$k] = $v2;
						}
					}
				} else {
					$sortable_array[$k] = $v;
				}
			}

			switch ($order) {
				case SORT_ASC:
					asort($sortable_array);
				break;
				case SORT_DESC:
					arsort($sortable_array);
				break;
			}

			foreach ($sortable_array as $k => $v) {
				$new_array[$k] = $array[$k];
			}
		}

		return $new_array;
	}

}

?>