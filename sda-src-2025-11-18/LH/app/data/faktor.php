<?php

class DFaktor extends DHtmlTable
{
    public $id_masa;
    public $id_irigasi;
    public const join = "join tb_masa b on b.id_masa=a.id_masa join tb_irigasi c on c.id_irigasi=b.id_irigasi join pr_user d on d.id_user = a.user_created join pr_user e on e.id_user = a.user_updated join tb_ws ws on ws.id_ws=c.id_ws";

    public function __construct()
    {
        parent::__construct('tb_faktor', 'id_faktor');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_faktor, a.id_masa, b.id_irigasi",
            null,
            self::join
        )
        ) {
            list(
                $this->_id,
                $this->id_masa,
                $this->id_irigasi,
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
            $this->ses->ws_filter("c") . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_faktor($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_faktor, a.id_masa, b.id_irigasi, concat(b.periode_tahun,'/',b.periode_tahun+1, ' - MT', b.periode_tanam) as periode_tanam, c.nama_irigasi, d.member_name as member_create, e.member_name as member_update, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("c") . (empty($what_search) ? '' : " and " . $what_search),
            'c.nama_irigasi asc, b.periode_tahun desc, b.periode_tanam desc',
            null,
            self::join
        );
    }

    public function get_faktor_i()
    {
        return $this->select(
            "b.id_tanam, c.nama_tanam, b.satuan_kebutuhan_air, c.id_jenis_tanam",
            "a.{$this->primary_key}={$this->_id}",
            "c.id_tanam asc",
            null,
            null,
            "join tb_faktor_i b on b.id_faktor=a.id_faktor join tb_tanam c on c.id_tanam=b.id_tanam"
        );
    }

    // public function get_select_faktor()
    // {
    //    $what_search = $this->_what_to_search($this->search);
    //    $row = $this->select_page(
    //       "a.id_masa, concat(a.periode_tahun, ' - ', a.periode_tanam)",
    //       $this->page,
    //       $this->rowsperpage,
    //       "true" . (empty($what_search) ? '' : " and " . $what_search),
    //       'a.periode_tahun desc, a.periode_tanam asc'
    //    );
    //    return $row->fetchDataValue();
    // }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(c.nama_irigasi ilike ' . $search . ' or '."to_char(b.periode_tanam, '9') ilike " . $search ." or to_char(b.periode_tahun, '9999') ilike ".$search.' or d.member_name ilike ' . $search .' or e.member_name ilike ' . $search . ')';
        }
        return null;
    }

    public function del()
    {
        // delete children
        $sql = "delete from {$this->table}_i where {$this->primary_key}={$this->_id}\n";
        $this->db->command($sql);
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
           . "user_updated,user_created,\n"
           . "id_masa\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "{$this->ses->get_uid()},{$this->ses->get_uid()},"
           . "$1\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_masa",
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        // insert children
        $sql = "insert into {$this->table}_i ({$this->primary_key}, id_tanam) select {$lastval_id}, id_tanam from tb_tanam";
        $this->db->command($sql);
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "user_updated={$this->ses->get_uid()},\n"
           . "id_masa=$1\n"
           . "where id_faktor=$2\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_masa",
            "id_faktor"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_faktor"];
        $item = $data['item'];
        for ($i = 0; $i < count($item); $i++) {
            $this->db->command(
                "update {$this->table}_i set satuan_kebutuhan_air=$1 where id_faktor=$2 and id_tanam=$3\n",
                [ "d1" => $item[$i][1], "d2" => $data['id_faktor'], "d3" => $item[$i][0] ],
                "d1",
                "d2",
                "d3"
            );
        }
        return $lastval_id;
    }

}
