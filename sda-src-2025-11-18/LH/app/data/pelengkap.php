<?php

class DPelengkap extends DTable
{
    public $nomenklatur;
    public $kondisi;
    public $jenis_lainnya;
    public $id_saluran;
    public $id_jenis_pelengkap;
    public const join = "join ta_jenis_pelengkap b on b.id_jenis_pelengkap = a.id_jenis_pelengkap"
        ." left join (\n"
        ." 	select tb.id_saluran, string_agg(distinct(tw.nama_ws), ',') nama_ws\n"
        ." 	from tb_bangunan tb\n"
        ." 	join tb_irigasi ti on ti.id_irigasi = tb.id_irigasi\n"
        ." 	join tb_ws tw on tw.id_ws = ti.id_ws \n"
        ." 	group by tb.id_saluran, tw.id_ws\n"
        ." ) x on x.id_saluran = a.id_saluran\n"
    ;

    public function __construct()
    {
        parent::__construct('ta_pelengkap', 'id_pelengkap');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_pelengkap, a.nomenklatur, a.kondisi, a.jenis_lainnya, a.id_saluran, a.id_jenis_pelengkap"
        )
        ) {
            list(
                $this->_id,
                $this->nomenklatur,
                $this->kondisi,
                $this->jenis_lainnya,
                $this->id_saluran,
                $this->id_jenis_pelengkap,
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
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_pelengkap($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_pelengkap, a.nomenklatur, a.kondisi, a.jenis_lainnya, a.id_saluran, a.id_jenis_pelengkap"
         . ", case when a.id_jenis_pelengkap = 16 then a.jenis_lainnya else b.jenis_pelengkap end as jenis_pelengkap, x.nama_ws",
            $page,
            $rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nomenklatur asc',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nomenklatur ilike ' . $search . ' or a.kondisi ilike ' . $search .')';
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
           . "nomenklatur,\n"
           . "kondisi,\n"
           . "jenis_lainnya,\n"
           . "id_saluran,\n"
           . "id_jenis_pelengkap\n"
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
            "nomenklatur",
            "kondisi",
            "jenis_lainnya",
            "id_saluran",
            "id_jenis_pelengkap"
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
           . "nomenklatur=$1,\n"
           . "kondisi=$2,\n"
           . "jenis_lainnya=$3,\n"
           . "id_saluran=$4,\n"
           . "id_jenis_pelengkap=$5\n"
           . "where id_pelengkap=$6\n";

        $row = $this->db->command(
            $sql,
            $data,
            "nomenklatur",
            "kondisi",
            "jenis_lainnya",
            "id_saluran",
            "id_jenis_pelengkap",
            "id_pelengkap"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_pelengkap"];
        return $lastval_id;
    }

}
