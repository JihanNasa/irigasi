<?php

class DIrigasi extends DHtmlTable
{
    public $nama_irigasi;
    public $luas_potensial;
    public $luas_fungsional;
    public $id_ws;
    public $kode_di;

    // untuk by kode bangunan
    // public $nama_saluran;
    public $nama_bangunan;

    public const join = "join tb_ws b on b.id_ws=a.id_ws";


    public const IMG_DIR = "/res/uploads/irigasi";
    public const IMG_EXT = "png";
    public const IMG_TYPE = 'image/png';
    public const IMG_PDF = "pdf";

    public function __construct()
    {
        parent::__construct('tb_irigasi', 'id_irigasi');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_irigasi, a.nama_irigasi, b.luas_potensial as luas_potensial_ha, b.luas_fungsional as luas_fungsional_ha, a.id_ws, a.kode_di",
            null,
            ""
              . "left join (\n"
              . "	select a.id_irigasi, sum(d.luas_potensial) as luas_potensial, sum(d.luas_tanah) as luas_fungsional\n"
              . "	from tb_irigasi a\n"
              // . "	join tb_saluran b on b.id_irigasi = a.id_irigasi and b.id_irigasi = {$this->_id}\n"
              . "	join tb_bangunan c on c.id_irigasi = a.id_irigasi and c.id_irigasi = {$this->_id}\n"
              . "	join tb_petak d on d.id_bangunan = c.id_bangunan\n"
              . "	group by a.id_irigasi\n"
              . ") b on b.id_irigasi = a.id_irigasi\n"
        )
        ) {
            list(
                $this->_id,
                $this->nama_irigasi,
                $this->luas_potensial,
                $this->luas_fungsional,
                $this->id_ws,
                $this->kode_di,
            ) = $a;
        } else {
            $this->_id = 0;
        }
    }

    public function get_by_bangunan($id_bangunan)
    {
        if ($a = $this->select_row(
            "a.id_irigasi, a.nama_irigasi, a.luas_potensial_ha, a.luas_fungsional_ha, a.id_ws, a.kode_di, c.nama_bangunan",
            null,
            null,
            null,
            "join tb_bangunan c on c.id_irigasi = a.id_irigasi and c.id_bangunan = {$id_bangunan}"
        )
        ) {
            list(
                $this->_id,
                $this->nama_irigasi,
                $this->luas_potensial,
                $this->luas_fungsional,
                $this->id_ws,
                $this->kode_di,
                // $this->nama_saluran,
                $this->nama_bangunan,
            ) = $a;
        } else {
            $this->_id = 0;
        }
    }

    public function get_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            'COUNT(*) as count',
            $this->ses->ws_filter() . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            ''
        );
        return $row ? $row[0] : 0;
    }

    public function get_irigasi($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_irigasi, a.nama_irigasi, a.luas_potensial_ha, a.luas_fungsional_ha, a.id_ws, a.kode_di, b.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter() . (empty($what_search) ? '' : " and " . $what_search),
            'b.nama_ws asc, a.nama_irigasi asc',
            null,
            self::join
        );
    }

    public function get_select_irigasi()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_irigasi, a.nama_irigasi",
            $this->page,
            $this->rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_irigasi asc'
        );
        return $row->fetchDataValue();
    }

    public function wsget_select_irigasi()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_irigasi, a.nama_irigasi",
            $this->page,
            $this->rowsperpage,
            $this->ses->ws_filter() . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_irigasi asc'
        );
        return $row->fetchDataValue();
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nama_irigasi ilike ' . $search . ')';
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
        $sql = ""
           . "insert into {$this->table}\n"
           . "(\n"
           . "id_ws,\n"
           . "nama_irigasi,\n"
           . "luas_potensial_ha,\n"
           . "luas_fungsional_ha,\n"
           . "kode_di\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_ws",
            "nama_irigasi",
            "luas_potensial",
            "luas_fungsional",
            "kode_di",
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
        $sql = ""
           . "update {$this->table} set\n"
           . "id_ws=$1,\n"
           . "nama_irigasi=$2,\n"
           . "luas_potensial_ha=$3,\n"
           . "luas_fungsional_ha=$4,\n"
           . "kode_di=$5\n"
           . "where id_irigasi=$6\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_ws",
            "nama_irigasi",
            "luas_potensial",
            "luas_fungsional",
            "kode_di",
            "id_irigasi",
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_irigasi"];
        return $lastval_id;
    }

    public function img_full_name($id = null, $klas = null)
    {
        if ($klas == null) {
            $klas = 'full';
        }
        $pattern = sprintf("%'.08d-{$klas}.", ($id === null ? $this->id : $id));
        foreach (@glob(ROOT_DIR.self::IMG_DIR.'/'.$pattern.self::IMG_PDF) as $filename) {
            return $pattern.self::IMG_PDF;
        }
        return $pattern.self::IMG_EXT;
    }

    public function img_full_path($id = null, $klas = null)
    {

        $f = self::IMG_DIR.'/'.$this->img_full_name($id, $klas);
        if (file_exists(ROOT_DIR.$f)) {
            return $f;
        } else {
            return self::IMG_DIR.'/'.$this->img_full_name(0, $klas);
        }
    }

    public function img_full_save_path($id = null, $klas = null)
    {
        return self::IMG_DIR.'/'.$this->img_full_name($id, $klas);
    }


}
