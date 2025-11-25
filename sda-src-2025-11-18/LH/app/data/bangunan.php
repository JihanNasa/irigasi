<?php

class DBangunan extends DHtmlTable
{
    public $id_bangunan;
    public $id_jenis_bangunan;
    public $nomenklatur;
    public $nama_bangunan;
    public $jumlah_pintu;
    public $kondisi;
    public $id_bangunan_rel;
    public $id_saluran;
    public $id_desa;
    //
    public $id_irigasi;
    public $id_sumber_air;
    //
    public $luas_sawah;
    public $jumlah_petak;
    public const join = "left join tb_bangunan b on a.id_bangunan_rel = b.id_bangunan join tb_jenis_bangunan c on c.id_jenis_bangunan = a.id_jenis_bangunan join tb_irigasi ig on ig.id_irigasi=a.id_irigasi join tb_ws ws on ws.id_ws=ig.id_ws";
    public const join_sawah =
        "" .
        "" .
        "-- hitung jumlah lahan\n" .
        "left join (\n" .
        "	select a.id_bangunan, sum(b.luas_tanah) as luas_sawah, count(b.id_petak) as jumlah_petak\n" .
        "	from tb_bangunan a\n" .
        "	left join tb_petak b on b.id_bangunan = a.id_bangunan\n" .
        "	group by a.id_bangunan\n" .
        ") p on p.id_bangunan = a.id_bangunan\n" .
        "-- tentukan masa tanam\n" .
        "left join tb_masa m on m.id_irigasi = a.id_irigasi and now()::date between m.tanggal_awal and m.tanggal_akhir\n" .
        "-- cek pengukuran\n" .
        "left join (\n" .
        "	select a.id_bangunan, count(b.id_bangunan) - count(c.id_bangunan) as q_tercatat\n" .
        "	, sum(case when b.id_jenis_bangunan = 5 then -debit else debit end) as q_bangunan\n" .
        "	from tb_bangunan a\n" .
        "	join tb_bangunan b on b.id_bangunan_rel = a.id_bangunan\n" .
        "	left join tb_pengukuran c on c.id_bangunan = b.id_bangunan and c.tanggal = now()::date\n" .
        "	group by a.id_bangunan\n" .
        ") x on x.id_bangunan = a.id_bangunan\n";
    public const IMG_DIR = "/res/uploads/bangunan";
    public const IMG_EXT = ".png";
    public const IMG_TYPE = "image/png";

    public function __construct()
    {
        parent::__construct("tb_bangunan", "id_bangunan");
    }

    public function get_data_by_id()
    {
        if (
            $a = $this->select_row_key(
                "a.id_bangunan, a.id_jenis_bangunan, a.nomenklatur, a.nama_bangunan, a.jumlah_pintu, a.kondisi, a.id_bangunan_rel, a.id_saluran, a.id_desa, a.id_irigasi, a.id_sumber_air, p.luas_sawah, p.jumlah_petak",
                null,
                self::join . self::join_sawah
            )
        ) {
            [
                $this->_id,
                $this->id_jenis_bangunan,
                $this->nomenklatur,
                $this->nama_bangunan,
                $this->jumlah_pintu,
                $this->kondisi,
                $this->id_bangunan_rel,
                $this->id_saluran,
                $this->id_desa,
                $this->id_irigasi,
                $this->id_sumber_air,
                $this->luas_sawah,
                $this->jumlah_petak
            ] = $a;
        } else {
            $this->_id = 0;
        }
    }

    public function get_bangunan_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            "COUNT(*) as count",
            $this->ses->ws_filter("ig") .
              " and a.id_jenis_bangunan > 1" .
              (empty($what_search) ? "" : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_bangunan($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_bangunan, a.id_jenis_bangunan, a.nomenklatur, a.nama_bangunan, a.jumlah_pintu, a.kondisi, a.id_bangunan_rel, c.jenis_bangunan, p.luas_sawah, p.jumlah_petak, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ig") .
              " and a.id_jenis_bangunan > 1" .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            self::join . self::join_sawah
        );
    }

    public function get_info_bangunan($search = null)
    {
        $a = getdate();
        $d = $a["mday"] >= 16 ? 2 : 1;
        $tanggal_laporan = "'{$a["year"]}-{$a["mon"]}-{$d}'";
        $row = $this->select_row(
            "a.id_bangunan, a.id_jenis_bangunan, a.nomenklatur, a.nama_bangunan, " .
              "a.jumlah_pintu, a.kondisi, a.id_bangunan_rel, null as image, " .
              "q_tersedia, q_diperlukan, faktor_k, f.nama_irigasi, a.id_irigasi",
            "a.nomenklatur=" . $this->db->escapeStr($search),
            null,
            null,
            self::join .
              " left join tb_hitung e on e.id_irigasi = a.id_irigasi and e.tanggal_laporan = {$tanggal_laporan} join tb_irigasi f on f.id_irigasi = a.id_irigasi"
        );
        if ($row) {
            $row[7] = $this->img_full_path($row[0]);
            //
            $idirigasi = $row[12];
            include_once app_data_file("irigasi");
            $tb_irigasi = new DIrigasi();
            $row[12] = $tb_irigasi->img_full_path($idirigasi, "bangun");
            $row[13] = $tb_irigasi->img_full_path($idirigasi, "jaring");
        }
        return $row;
    }

    public function get_bendung_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            "COUNT(*) as count",
            $this->ses->ws_filter("ig") .
              " and a.id_jenis_bangunan = 1" .
              (empty($what_search) ? "" : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_bendung($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_bangunan, a.id_jenis_bangunan, a.nomenklatur, a.nama_bangunan, a.jumlah_pintu, a.kondisi, a.id_bangunan_rel, c.jenis_bangunan, p.luas_sawah, p.jumlah_petak" .
              "\n, q_tercatat, q_bangunan, concat(m.periode_tahun,'/',m.periode_tahun+1,'-MT', m.periode_tanam) as masa_tanam" .
              "\n, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ig") .
              " and a.id_jenis_bangunan = 1" .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            self::join . self::join_sawah
        );
    }

    public function get_select_bendung()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            "a.id_jenis_bangunan = 1" . (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc"
        );
        return $row->fetchDataValue();
    }

    public function wsget_select_bendung()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            $this->ses->ws_filter("b") .
              " and a.id_jenis_bangunan = 1" .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            "join tb_irigasi b on b.id_irigasi=a.id_irigasi"
        );
        return $row->fetchDataValue();
    }

    public function get_select_bangunan()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $id_irigasi = isset($_GET["id_irigasi"]) ? (int) $_GET["id_irigasi"] : 0;
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            (empty($id_irigasi) ? "true" : "a.id_irigasi = " . $id_irigasi) .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            self::join
        );
        return $row->fetchDataValue();
    }

    public function wsget_select_bangunan()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $id_irigasi = isset($_GET["id_irigasi"]) ? (int) $_GET["id_irigasi"] : 0;
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            $this->ses->ws_filter("ig") .
              " and " .
              (empty($id_irigasi) ? "true" : "a.id_irigasi = " . $id_irigasi) .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            self::join
        );
        return $row->fetchDataValue();
    }

    public function get_select_sadap()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            "(a.id_jenis_bangunan = 3 or a.id_jenis_bangunan = 4)" . (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc"
        );
        return $row->fetchDataValue();
    }

    public function wsget_select_sadap()
    {
        $what_search = $this->_what_to_search($this->search, true);
        $row = $this->select_page(
            "a.id_bangunan, a.nama_bangunan",
            $this->page,
            $this->rowsperpage,
            $this->ses->ws_filter("ig") .
              " and (a.id_jenis_bangunan = 3 or a.id_jenis_bangunan = 4)" .
              (empty($what_search) ? "" : " and " . $what_search),
            "a.nama_bangunan asc",
            null,
            self::join
        );
        return $row->fetchDataValue();
    }

    private function _what_to_search($search, $nameonly = false)
    {
        if (!empty($search)) {
            $search = $this->escape("%" . $search . "%");
            return "(a.nama_bangunan ilike " .
               $search .
               ($nameonly
                  ? ""
                  : " or a.nomenklatur ilike " .
                     $search .
                     " or a.kondisi ilike " .
                     $search .
                     " or c.jenis_bangunan ilike " .
                     $search) .
               ")";
        }
        return null;
    }

    public function del()
    {
        // $row = $this->get($id);
        $sql = "delete from {$this->table} where {$this->primary_key}={$this->_id}\n";
        $this->db->command($sql);
        // $this->deletedby(row);
    }

    public function add($data)
    {
        $sql =
           "" .
           "insert into {$this->table}\n" .
           "(\n" .
           "id_jenis_bangunan,\n" .
           "nomenklatur,\n" .
           "nama_bangunan,\n" .
           "jumlah_pintu,\n" .
           "kondisi,\n" .
           "id_bangunan_rel,\n" .
           "id_saluran,\n" .
           "id_desa,\n" .
           "id_irigasi,\n" .
           "id_sumber_air\n" .
           ")\n" .
           "values\n" .
           "(\n" .
           "$1,\n" .
           "$2,\n" .
           "$3,\n" .
           "$4,\n" .
           "$5,\n" .
           "$6,\n" .
           "$7,\n" .
           "$8,\n" .
           "$9,\n" .
           "$10\n" .
           ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_bangunan",
            "nomenklatur",
            "nama_bangunan",
            "jumlah_pintu",
            "kondisi",
            "id_bangunan_rel",
            "id_saluran",
            "id_desa",
            "id_irigasi",
            "id_sumber_air"
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        return $lastval_id;
    }

    public function put($data)
    {
        $sql =
           "" .
           "update {$this->table} set\n" .
           "id_jenis_bangunan=$1,\n" .
           "nomenklatur=$2,\n" .
           "nama_bangunan=$3,\n" .
           "jumlah_pintu=$4,\n" .
           "kondisi=$5,\n" .
           "id_bangunan_rel=$6,\n" .
           "id_saluran=$7,\n" .
           "id_desa=$8,\n" .
           "id_irigasi=$9,\n" .
           "id_sumber_air=$10\n" .
           "where id_bangunan=$11\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_bangunan",
            "nomenklatur",
            "nama_bangunan",
            "jumlah_pintu",
            "kondisi",
            "id_bangunan_rel",
            "id_saluran",
            "id_desa",
            "id_irigasi",
            "id_sumber_air",
            "id_bangunan"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_bangunan"];
        return $lastval_id;
    }

    public function img_full_name($id = null)
    {
        return sprintf("%'.08d-full", $id === null ? $this->id : $id) . self::IMG_EXT;
    }

    public function img_full_path($id = null)
    {
        $f = self::IMG_DIR . "/" . $this->img_full_name($id);
        if (file_exists(ROOT_DIR . $f)) {
            return $f;
        } else {
            return self::IMG_DIR . "/" . $this->img_full_name(0);
        }
    }

    public function img_full_save_path($id = null)
    {
        return self::IMG_DIR . "/" . $this->img_full_name($id);
    }
}
