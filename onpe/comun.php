<?php

date_default_timezone_set("America/Lima");
$__dias = array("Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo");
$__meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
$__anio = date('Y');
$__mes = $__meses[date('n') - 1];
$__dia = $__dias[date('N') - 1];
$__dian = date('d');
$smarty->assign("_fecha", $__dia . ", " . $__dian . " de " . $__mes . " del " . $__anio);

# Mes y a�o actual
$_mes_global = date('n');
$_anio_global = date('Y');
$num_pag = 20;

# Array de palabras para remover SEO URL
$__REMOVER = array('el', 'la', 'de', 'a', 'y');

# llena el combo con los meses

function funcionComboMes($nombrecombo, $idcombo, $codigosel = 0) {
    global $__meses;
    $cadenaretorno = '<select name="' . $nombrecombo . '" id="' . $idcombo . '" class="formAnio" >';

    if ((empty($codigosel)) || (intval($codigosel) == 0))
        $cadenaretorno.='<option value="0" selected="selected">MES</option>';
    else
        $cadenaretorno.='<option value="0">MES</option>';

    $codigo = 1;
    foreach ($__meses as $mess) {
        if ($codigosel == $codigo) {
            $cadenaretorno.='<option value="' . $codigo . '" selected="selected">' . $mess . '</option>';
        } else {
            $cadenaretorno.='<option value="' . $codigo . '" >' . $mess . '</option>';
        }
        $codigo++;
    }
    $cadenaretorno.='</select>';
    return $cadenaretorno;
}

# Llena el combo con los a�os de acuerdo a la condicion que se le mande para cada formulario

function funcionComboAnio($nombrecombo, $idcombo, $condicion = "", $codigosel = 0) {
    global $db;
    if ((empty($condicion)) || ($condicion == ""))
        $sql = "select C_DESCRIPCION AS ANIO from TAB_ANIO order by ANIO desc";
    else
        $sql = "select C_DESCRIPCION AS ANIO from TAB_ANIO where " . $condicion . " order by ANIO desc";
    $rs = $db->Execute($sql);
    while (!$rs->EOF) {
        $_anio[] = $rs->fields["ANIO"];
        $rs->MoveNext();
    }

    $cadenaretorno = '<select name="' . $nombrecombo . '" id="' . $idcombo . '" class="formClase" >';

    if ((empty($codigosel)) || (intval($codigosel) == 0))
        $cadenaretorno.='<option value="0" selected="selected">A&Ntilde;O</option>';
    else
        $cadenaretorno.='<option value="0">A&Ntilde;O</option>';

    foreach ($_anio as $anio) {
        if ($codigosel == $anio) {
            $cadenaretorno.='<option value="' . $anio . '" selected="selected">' . $anio . '</option>';
        } else {
            $cadenaretorno.='<option value="' . $anio . '" >' . $anio . '</option>';
        }
    }
    $cadenaretorno.='</select>';
    return $cadenaretorno;
}

function utf8_encodex(&$var, $indice) {
    $var = utf8_encode($var);
}

function utf8_decodex(&$var, $indice) {
    $var = utf8_decode($var);
}

# Llena el combo con los Organizacion Politicos

function funcionComboOrganizaPoli($nombrecombo, $idcombo, $codigosel = 0) {
    global $db;

    $sql = "SELECT N_ID_ORGANIZACION_POLITICA, C_NOMBRE_ORGANIZACION FROM TAB_ORGANIZACION_POLITICA ORDER BY 2";
    $rs = $db->Execute($sql);
    $i = 1;

    while (!$rs->EOF) {
        $_org_politica[] = $rs->fields;
        $rs->MoveNext();
        $i++;
    }

    $cadenaretorno = '<select name="' . $nombrecombo . '" id="' . $idcombo . '"  size="1" class="formClase" >';

    if ((empty($codigosel)) || (intval($codigosel) == 0))
        $cadenaretorno.='<option value="0" selected="selected">Agrupacion</option>';
    else
        $cadenaretorno.='<option value="0">AgrupacionA</option>';

    foreach ($_org_politica as $orgpolitica) {
        if ($codigosel == $orgpolitica["N_ID_ORGANIZACION_POLITICA"]) {
            $cadenaretorno.='<option value="' . $orgpolitica["N_ID_ORGANIZACION_POLITICA"] . '" selected="selected">' . $orgpolitica["C_NOMBRE_ORGANIZACION"] . '</option>';
        } else {
            $cadenaretorno.='<option value="' . $orgpolitica["N_ID_ORGANIZACION_POLITICA"] . '" >' . $orgpolitica["C_NOMBRE_ORGANIZACION"] . '</option>';
        }
    }
    $cadenaretorno.='</select>';
    return $cadenaretorno;
}

# Llena el combo con los Partidos Politicos

function funcionComboPartidos($nombrecombo, $idcombo, $codigosel = 0) {
    global $db;

    $sql = "select N_ID_INSTITUCION, C_NOMBRE_INSTITUCION from TAB_INSTITUCION where C_TIPO_INSTITUCION='1' and C_ESTADO='PP' order by C_NOMBRE_INSTITUCION asc";
    $rs = $db->Execute($sql);
    while (!$rs->EOF) {
        $_orgpolitica[] = $rs->fields;
        $rs->MoveNext();
    }

    $cadenaretorno = '<select name="' . $nombrecombo . '" id="' . $idcombo . '"  size="1" class="formazullong" >';

    if ((empty($codigosel)) || (intval($codigosel) == 0))
        $cadenaretorno.='<option value="0" selected="selected">PARTIDO O ALIANZA</option>';
    else
        $cadenaretorno.='<option value="0">PARTIDO O ALIANZA</option>';

    foreach ($_orgpolitica as $orgpolitica) {
        if ($codigosel == $orgpolitica["N_ID_INSTITUCION"]) {
            $cadenaretorno.='<option value="' . $orgpolitica["N_ID_INSTITUCION"] . '" selected="selected">' . $orgpolitica["C_NOMBRE_INSTITUCION"] . '</option>';
        } else {
            $cadenaretorno.='<option value="' . $orgpolitica["N_ID_INSTITUCION"] . '" >' . $orgpolitica["C_NOMBRE_INSTITUCION"] . '</option>';
        }
    }
    $cadenaretorno.='</select>';
    return $cadenaretorno;
}

function funcionComboAnioPubli($nombrecombo, $idcombo, $codigosel = 0) {
    global $db;

    $sql = "select DISTINCT RTRIM(C_ANIO) AS ANIO from TAB_PUBLICACION order by ANIO desc";
    $rs = $db->Execute($sql);
    while (!$rs->EOF) {
        $_anio[] = $rs->fields["ANIO"];
        $rs->MoveNext();
    }

    $cadenaretorno = '<select name="' . $nombrecombo . '" id="' . $idcombo . '" class="formAnio" >';

    if ((empty($codigosel)) || (intval($codigosel) == 0))
        $cadenaretorno.='<option value="0" selected="selected">A&Ntilde;O</option>';
    else
        $cadenaretorno.='<option value="0">A&Ntilde;O</option>';

    foreach ($_anio as $anio) {
        if ($codigosel == $anio) {
            $cadenaretorno.='<option value="' . $anio . '" selected="selected">' . $anio . '</option>';
        } else {
            $cadenaretorno.='<option value="' . $anio . '" >' . $anio . '</option>';
        }
    }
    $cadenaretorno.='</select>';
    return $cadenaretorno;
}

# Convierte la fecha en formato ejemplo 25 de noviembre del 2011

function fechaLetras($vfecha) {
    global $__meses;
    $vdia = substr($vfecha, 0, 2);
    $vmes = $__meses[substr($vfecha, 3, 2) - 1];
    $vanio = substr($vfecha, 6, 4);
    $fechaLetras = "Lima, " . $vdia . " de " . ($vmes) . " del " . $vanio;
    return $fechaLetras;
}

function cortarTexto($str, $num) {
    $str = substr($str, 0, $num);
    return substr($str, 0, -(strlen($str) - strrpos($str, ' ')));
}

function move_to($origen, $destino) {
    copy($origen, $destino);
    unlink($origen);
}

function borrar_directorio($directorio) {
    foreach (glob($directorio) as $archivo) {
        if (is_dir($archivo)) {
            borrar_directorio("$archivo/*");
            rmdir($archivo);
        } else {
            unlink($archivo);
        }
    }
}

function cadena_valida($cad_valida, $opcion) {
    switch ($opcion) {
        case 3:
            //NUMEROS ENTEROS SIN DECIMALES
            $lon_cadena = strlen($cad_valida);
            $car_validos = '0123456789';
            for ($i = 0; $i < $lon_cadena; $i++) {
                if (substr_count($car_validos, substr($cad_valida, $i, 1))) {
                    
                } else {
                    return false;
                    break;
                }
            }
            return true;
            break;
        case 7:
            //NUMEROS ENTEROS SIN DECIMALES
            $lon_cadena = strlen($cad_valida);
            $car_validos = 'ABCDEFGHIJKLMNOPQRSTUVWYXZ0123456789abcdefghijklmnopqrstuvwxyz';
            for ($i = 0; $i < $lon_cadena; $i++) {
                if (substr_count($car_validos, substr($cad_valida, $i, 1))) {
                    
                } else {
                    return false;
                    break;
                }
            }
            return true;
            break;
        default:
            return false;
    }
}

