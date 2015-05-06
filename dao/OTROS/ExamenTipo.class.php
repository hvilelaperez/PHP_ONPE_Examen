<?php

class ExamenTipo extends core {

    public function actualizacionRev() {
        $consulta = "SELECT TO_CHAR(T.SYS_DATE,'DD/MM/YYYY') as DIA,
				   TO_CHAR(T.SYS_DATE,'Hh24:mi')||' h' as HORA,
				   TO_CHAR(T.PORC,'999.999')  AS POR_AVANCE
				   FROM ACTUALIZACION_OTROS T";
	   
        $rs = $this->getDb()->Execute($consulta);
        $num = $rs->RecordCount();
        if ($num > 0) {
            $row = $rs->FetchRow();
            $_por_avance = $row["POR_AVANCE"];
            $_fecha = $row["DIA"];
            $_hora = $row["HORA"];
        } else {
            $_pactas_comp = "0";
            $_pactas_proc = "0";
            $_fecha = "--/--/----";
            $_hora = "--:--:--";
        }
		
        $this->getSmarty()->assign('_porc_avance', number_format($_por_avance, 2, '.', ''));
        $_hora = substr($_hora, 0, strlen($_hora) - 2);
        $this->getSmarty()->assign('_fecha', $_fecha);
        $this->getSmarty()->assign('_hora', $_hora);
        #para el XML
        $rsXML["porc_avance"] = number_format($_por_avance, 2, '.', '');
        $rsXML["fecha"] = $_fecha;
        $rsXML["hora"] = $_hora;
        return $rsXML;
    }

	public function actualizacionMuniFlash($tipoElec) {
        $consulta = "SELECT TO_CHAR(T.SYS_DATE,'DD/MM/YYYY') as DIA,
				 --TO_CHAR(T.SYS_DATE,'Hh24:mi a.m.') as HORA,
				   TO_CHAR(T.SYS_DATE,'Hh24:mi')||' h' as HORA,
				   TO_CHAR(T.PORC,'999.999')  AS POR_AVANCE,
				   (SELECT ROUND(".$tipoElec."_SINOBS*100/".$tipoElec."_ASIGNADAS,2) from resumen_muni) AS PORCENTAJE_AVANCE
				   FROM ACTUALIZACION_REG T";
        $rs = $this->getDb()->Execute($consulta);
        $num = $rs->RecordCount();
        if ($num > 0) {
            $row = $rs->FetchRow();
            $_por_avance = $row["POR_AVANCE"];
			$_porcentaje_avance = $row["PORCENTAJE_AVANCE"];
            $_fecha = $row["DIA"];
            $_hora = $row["HORA"];
        } else {
            $_pactas_comp = "0";
            $_pactas_proc = "0";
            $_fecha = "--/--/----";
            $_hora = "--:--:--";
        }
        $this->getSmarty()->assign('_porc_avance', number_format($_por_avance, 2, '.', ''));
        $_hora = substr($_hora, 0, strlen($_hora) - 2);
        $this->getSmarty()->assign('_fecha', $_fecha);
        $this->getSmarty()->assign('_hora', $_hora);
        #para el XML
        $rsXML["porc_avance"] = number_format($_por_avance, 2, '.', '');
		$rsXML["porcentaje_avance"] = number_format($_porcentaje_avance, 2, '.', '');
        $rsXML["fecha"] = $_fecha;
        $rsXML["hora"] = $_hora;
        return $rsXML;
    }

    public function actualizacionRev_colegio($colegio = '', $tip_elec = '', $utipo = '') {
        $strElec = "O";

        $sqlElec = "";
        if ($strElec != '')
            $sqlElec = " AND U.TELECCION = '" . $strElec . "'";


        $consulta = "SELECT 
				TO_CHAR ((SELECT T.SYS_DATE FROM ACTUALIZACION_OTROS T),'DD/MM/YYYY') DIA,
				TO_CHAR ((SELECT T.SYS_DATE FROM ACTUALIZACION_OTROS T),'Hh24:mi')||' h' HORA,
				(SELECT 
				  TO_CHAR(DECODE(TOTAL_MESAS_HABIL,0,0,100*TOT_ACTAS_COMPUTADAS/TOTAL_MESAS_HABIL),'999.9999') PORC_ACTAS_COMPUTADAS
				  FROM (
						SELECT SUM(TOT_ACTAS_COMPUTADAS) TOT_ACTAS_COMPUTADAS, SUM(TOTAL_MESAS_HABIL) TOTAL_MESAS_HABIL
						FROM (SELECT DISTINCT U.CCODI_COLEGIO, 
									  (U.CONT_NORMAL+U.CONT_ANULADA+U.MESAS_NO_INST) TOT_ACTAS_COMPUTADAS, 
									  U.A_INSTALAR TOTAL_MESAS_HABIL 
							  FROM DETALLE_UBIGEO_OTROS U 
							  WHERE  U.CCODI_COLEGIO LIKE '" . $colegio . "%' " . $sqlElec . ") 
						)
				) POR_AVANCE 
				FROM DUAL";

        $rs = $this->getDb()->Execute($consulta);
        $num = $rs->RecordCount();
        if ($num > 0) {
            $row = $rs->FetchRow();
            $_por_avance = $row["POR_AVANCE"];
            $_fecha = $row["DIA"];
            $_hora = $row["HORA"];
        } else {
            $_pactas_comp = "0";
            $_pactas_proc = "0";
            $_fecha = "--/--/----";
            $_hora = "--:--:--";
        }

        $this->getSmarty()->assign('_porc_avance', number_format($_por_avance, 2, '.', ''));
        $this->getSmarty()->assign('_fecha_ubi', $_fecha);
        $this->getSmarty()->assign('_hora_ubi', $_hora);
        #para el XML
        $rsXML["fecha"] = $_fecha;
        $rsXML["hora"] = $_hora;
        return $rsXML;
    }

}