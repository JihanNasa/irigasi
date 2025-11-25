<?php

class DSumber extends DHtmlTable
{
    public $id_jenis_sumber_air;
    public $nama_sumber_air;
    public const join = "join tb_jenis_sumber_air c on c.id_jenis_sumber_air=a.id_jenis_sumber_air";

    public function __construct()
    {
        parent::__construct('tb_sumber_air', 'id_sumber_air');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_sumber_air, a.id_jenis_sumber_air, a.nama_sumber_air"
        )
        ) {
            list(
                $this->_id,
                $this->id_jenis_sumber_air,
                $this->nama_sumber_air,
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
            /*"a.id_jenis_sumber_air > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_sumber_air($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_sumber_air, a.id_jenis_sumber_air, a.nama_sumber_air, c.jenis_sumber_air",
            $page,
            $rowsperpage,
            /*"a.id_jenis_sumber_air > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_sumber_air asc',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nama_sumber_air ilike ' . $search . ' or c.jenis_sumber_air ilike ' . $search . ')';
        }
        return null;
    }

    public function get_select_sumber_air()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_sumber_air, a.nama_sumber_air",
            $this->page,
            $this->rowsperpage,
            /*"a.id_jenis_sumber_air > 1"*/
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_sumber_air asc',
            null,
            self::join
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
           . "id_jenis_sumber_air,\n"
           . "nama_sumber_air\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_sumber_air",
            "nama_sumber_air",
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
           . "id_jenis_sumber_air=$1,\n"
           . "nama_sumber_air=$2\n"
           . "where id_sumber_air=$3\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_jenis_sumber_air",
            "nama_sumber_air",
            "id_sumber_air"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_sumber_air"];
        return $lastval_id;
    }

}
