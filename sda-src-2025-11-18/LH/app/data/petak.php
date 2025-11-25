<?php

class DPetak extends DTable
{
    public $kode_petak;
    public $luas_tanah;
    public $id_bangunan;
    public $luas_potensial;
    public const join = "join tb_bangunan b on b.id_bangunan=a.id_bangunan"
        ." join tb_irigasi ti on ti.id_irigasi = b.id_irigasi\n"
        ." join tb_ws tw on tw.id_ws = ti.id_ws \n"
    ;

    public function __construct()
    {
        parent::__construct('tb_petak', 'id_petak');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_petak, a.kode_petak, a.luas_tanah, a.id_bangunan, a.luas_potensial"
        )
        ) {
            list(
                $this->_id,
                $this->kode_petak,
                $this->luas_tanah,
                $this->id_bangunan,
                $this->luas_potensial,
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
            $this->ses->ws_filter("ti") . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_petak($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_petak, a.kode_petak, a.luas_tanah, a.id_bangunan, b.nama_bangunan, a.luas_potensial, tw.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ti") . (empty($what_search) ? '' : " and " . $what_search),
            'b.id_bangunan, a.kode_petak',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.kode_petak ilike ' . $search . ' or b.nama_bangunan ilike ' . $search . ')';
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
           . "id_bangunan,\n"
           . "kode_petak,\n"
           . "luas_tanah,\n"
           . "luas_potensial\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "kode_petak",
            "luas_tanah",
            "luas_potensial",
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
           . "id_bangunan=$1,\n"
           . "kode_petak=$2,\n"
           . "luas_tanah=$3,\n"
           . "luas_potensial=$4\n"
           . "where id_petak=$5\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "kode_petak",
            "luas_tanah",
            "luas_potensial",
            "id_petak",
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_petak"];
        return $lastval_id;
    }

}
