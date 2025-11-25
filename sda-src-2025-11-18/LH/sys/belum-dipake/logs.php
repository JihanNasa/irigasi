<?php

include_once "chkroot.php";
include_once "global.php";
include_once "session.php";
include_once "navigator.php";

define("LOGS_ROWS_COUNT", 20);
define("LOGS_FMT_TGL", "d-m-y");
define("LOGS_FMT_JAM", "H:i");


class CLogs
{
    public $key1;
    public $key2;
    public $key3;
    //
    public function __construct($key1 = null, $key2 = null, $key3 = null)
    {
        $this->key1 = $key1;
        $this->key2 = $key2;
        $this->key3 = $key3;
    }

    public function add($aksi, $keterangan)
    {
        global $db, $usr, $g;
        return $db->command(
            "insert into logs set"
            . " Aksi=" . $db->escapeStr($aksi)
            . ",Keterangan=" . $db->escapeStr($keterangan)
            . ",idUser=" . $usr->id
            . ",Nama=" . $db->escapeStr($usr->nama)
            . ",Waktu=" . $g->now
            . ",IP=" . $db->escapeStr($g->ip)
            . (isset($this->key1) ? ",Key1=" . $db->escapeStr($this->key1) : "")
            . (isset($this->key2) ? ",Key2=" . $db->escapeStr($this->key2) : "")
            . (isset($this->key3) ? ",Key3=" . $db->escapeStr($this->key3) : "")
        );
    }

    public function countRows()
    {
        global $db;
        $f = "";
        if (isset($this->key1)) {
            $f .= " and Key1=" . $db->escapeStr($this->key1);
        }
        if (isset($this->key2)) {
            $f .= " and Key2=" . $db->escapeStr($this->key2);
        }
        if (isset($this->key3)) {
            $f .= " and Key3=" . $db->escapeStr($this->key3);
        }

        $filter = (empty($f) ? "" : "where " . substr($f, 5)); // membuang kata ' and ' di awal

        $row = $db->queryRow("select count(*) from logs $filter");

        return (int)$row[0];
    }

    public function getRows($start = 0, $count = 0)
    {
        global $db;
        $f = "";
        $o = "";
        if (isset($this->key1)) {
            $f .= " and Key1=" . $db->escapeStr($this->key1);
            $o .= ",Key1";
        }
        if (isset($this->key2)) {
            $f .= " and Key2=" . $db->escapeStr($this->key2);
            $o .= ",Key2";
        }
        if (isset($this->key3)) {
            $f .= " and Key3=" . $db->escapeStr($this->key3);
            $o .= ",Key3";
        }
        $o .= ",Waktu";

        $filter = (empty($f) ? "" : "where " . substr($f, 5)); // membuang kata ' and ' di awal
        $order = "order by " . substr($o, 1); // membuang tanda ',' di awal

        if (($count < 1) || ($count > LOGS_ROWS_COUNT)) {
            $count = LOGS_ROWS_COUNT;
        }
        if ($start < 0) {
            $start = 0;
        }

        return $db->query("select Waktu,Keterangan,Aksi,idUser,Nama,IP from logs $filter $order limit $start,$count");
    }

    public function getHtml()
    {
        global $usr;
        if ($usr->level > LV_SUPER) {
            return "";
        }
        $nav = new CNavPages(0);
        $cntrows = $this->countRows();
        $maxhlm = (int)(($cntrows + LOGS_ROWS_COUNT - 1) / LOGS_ROWS_COUNT);
        $hlm = $nav->nomorHlm();
        if (!$hlm) {
            $hlm = 1;
        }
        //
        $pesan = "";
        if ($maxhlm) {
            $awal = ($hlm - 1) * LOGS_ROWS_COUNT;
            $akhir = $awal + LOGS_ROWS_COUNT;
            if ($akhir > $cntrows) {
                $akhir = $cntrows;
            }
            $pesan = "Urutan ".($awal + 1)." - $akhir dari $cntrows data logs.";
        }
        //
        $out = "<div id='logs'><h2>Logs</h2>$pesan<br /><br />";
        //
        if ($maxhlm) {
            $nomor = $awal;
            $res = $this->getRows($awal, LOGS_ROWS_COUNT);
            $out .= "<table>";
            $oldtgl = "";
            while ($row = $res->fetchRow()) {
                $tgl = date(LOGS_FMT_TGL, $row[0]);
                $jam = date(LOGS_FMT_JAM, $row[0]);
                $out .= "<tr><td>".++$nomor.".</td><td>"
                        . ($oldtgl == $tgl ? "" : $oldtgl = $tgl)
                        . "</td><td>"
                        . $jam
                        . "</td><td>"
                        . $row[5] . " -- "
                        . $row[4] . " [" . $row[3] . "] <br />"
                        . $row[1]
                        . "</td></tr>";
                ;
            }
            $out .= "</table>";
        } else {
            $out .= "<p><b>Tak ada data!</b></p>";
        }
        //
        $out .= "</div>"
                . "<br /><br /><center>"
                . $nav->getHtml("logs=1", $hlm, $maxhlm)
                . "</center>";
        return $out;
    }

    public static function isCmdHandled()
    {
        global $usr;
        $handled = (($usr->level <= LV_SUPER) && isset($_GET["logs"]) && ((int)($_GET["logs"]) == 1));
        return $handled;
    }

    public static function urlCmd()
    {
        global $usr;
        return ($usr->level <= LV_SUPER ? "logs=1" : "");
    }

} // eoc CLogs
