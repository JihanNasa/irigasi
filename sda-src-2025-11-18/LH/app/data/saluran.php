<?php

class DSaluran extends DHtmlTable
{
    public $id_jenis_saluran;
    public $nama_saluran;
    public const join = "join tb_jenis_saluran c on c.id_jenis_saluran=a.id_jenis_saluran\n"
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
        parent::__construct('tb_saluran', 'id_saluran');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_saluran, a.id_jenis_saluran, a.nama_saluran"
        )
        ) {
            list(
                $this->_id,
                $this->id_jenis_saluran,
                $this->nama_saluran,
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
            /*"a.id_jenis_saluran > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_saluran($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_saluran, a.id_jenis_saluran, a.nama_saluran, c.jenis_saluran, x.nama_ws ",
            $page,
            $rowsperpage,
            /*"a.id_jenis_saluran > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_saluran asc',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nama_saluran ilike ' . $search . ' or c.jenis_saluran ilike ' . $search . ')';
        }
        return null;
    }

    public function get_select_saluran()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_saluran, a.nama_saluran",
            $this->page,
            $this->rowsperpage,
            /*"a.id_jenis_saluran > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_saluran asc',
            null,
            self::join
        );
        return $row->fetchDataValue();
    }

    public function get_select_sungai()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_saluran, a.nama_saluran",
            $this->page,
            $this->rowsperpage,
            /*"id_jenis_saluran=1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_saluran asc'
        );
        return $row->fetchDataValue();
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
           . "id_jenis_saluran,\n"
           . "nama_saluran\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_saluran",
            "nama_saluran",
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
           . "id_jenis_saluran=$1,\n"
           . "nama_saluran=$2\n"
           . "where id_saluran=$3\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_saluran",
            "nama_saluran",
            "id_saluran"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_saluran"];
        return $lastval_id;
    }

}
