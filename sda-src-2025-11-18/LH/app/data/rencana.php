<?php

class DRencana extends DHtmlTable
{
    public $id_bangunan;
    public $faktor_tersier;
    public $tanggal;
    public $id_mantri;
    public const join = "join tb_bangunan c on c.id_bangunan=a.id_bangunan join pr_user d on d.id_user=a.user_updated join pr_user e on e.id_user=a.user_created join tb_irigasi ig on ig.id_irigasi=c.id_irigasi join tb_ws ws on ws.id_ws=ig.id_ws";

    public function __construct()
    {
        parent::__construct('tb_rencana', 'id_rencana');
    }

    public function get_data_by_id()
    {
        // $this->auto_insert();
        if ($a = $this->select_row_key(
            "a.id_rencana, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.user_created, a.faktor_tersier"
        )
        ) {
            list(
                $this->_id,
                $this->id_bangunan,
                $this->tanggal,
                $this->id_mantri,
                $this->faktor_tersier,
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
            $this->ses->ws_filter("ig") . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_rencana($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_rencana, a.id_bangunan, concat(m.periode_tahun, ' - MT', m.periode_tanam) as periode_tanam, c.nama_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, d.member_name as member_update, e.member_name as member_create, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ig") . (empty($what_search) ? '' : " and " . $what_search),
            'a.tanggal desc, c.nama_bangunan asc, m.periode_tahun desc, m.periode_tanam desc',
            null,
            self::join." "
         . "join tb_masa m on m.id_irigasi = c.id_irigasi and a.tanggal_laporan between m.tanggal_awal and m.tanggal_akhir"
        );
    }

    public function get_rencana_i()
    {
        return $this->select(
            "b.id_petak, c.kode_petak, b.luas_rencana, b.id_tanam, b.luas_kebanjiran, b.luas_kekeringan",
            "a.{$this->primary_key}={$this->_id}",
            "c.kode_petak asc",
            null,
            null,
            "join {$this->table}_i b on b.{$this->primary_key}=a.{$this->primary_key} join tb_petak c on c.id_petak=b.id_petak"
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(c.nama_bangunan ilike ' . $search . " or to_char(periode_tanam,'9') ilike " . $search . " or to_char(periode_tahun, '9999') ilike " . $search .' or d.member_name ilike ' . $search .' or e.member_name ilike ' . $search .')';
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

    public function auto_insert()
    {
        $sql = ""
        . "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_rencana)\n"
        . "select a.{$this->primary_key}, a.id_petak, a.luas_tanah\n"
        . "from (\n"
        . "	select c.{$this->primary_key}, a.id_petak, a.luas_tanah\n"
        . "	from tb_petak a\n"
        . "	join {$this->table} c on c.id_bangunan = a.id_bangunan and c.{$this->primary_key} = {$this->_id}\n"
        . "	left join {$this->table}_i b on b.id_petak = a.id_petak and b.{$this->primary_key} = c.{$this->primary_key}\n"
        . "	where b.id_petak is null\n"
        . ") a\n"
        ;
        $this->db->command($sql);
    }

    public function add($data)
    {
        $sql = ""
           . "insert into {$this->table}\n"
           . "(\n"
           . "user_updated,user_created,\n"
           . "faktor_tersier,\n"
           . "id_bangunan,"
           . "tanggal_laporan,"
           . "tanggal"
           . ")\n"
           . "values\n"
           . "(\n"
           . "{$this->ses->get_uid()},$1,"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_mantri",
            "faktor_tersier",
            "id_bangunan",
            "tanggal_laporan",
            "tanggal"
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        // insert children
        $sql = "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_rencana)\n"
        . "select {$lastval_id}, id_petak, luas_tanah from tb_petak a where a.id_bangunan = {$data['id_bangunan']}";
        $this->db->command($sql);
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "user_updated={$this->ses->get_uid()},\n"
           . "faktor_tersier=$1,\n"
           . "id_bangunan=$2,\n"
           . "tanggal_laporan=$3,\n"
           . "tanggal=$4\n"
           . "where id_rencana=$5\n";

        $row = $this->db->command(
            $sql,
            $data,
            "faktor_tersier",
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "id_rencana"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_rencana"];
        // save to children
        $item = $data['item'];
        for ($i = 0; $i < count($item); $i++) {
            $this->db->command(
                "update {$this->table}_i set luas_rencana=$1, id_tanam=$2, luas_kebanjiran=$3, luas_kekeringan=$4 where {$this->primary_key}=$5 and id_petak=$6\n",
                [ "d1" => $item[$i][1], "d2" => $item[$i][2], "d3" => $item[$i][3], "d4" => $item[$i][4], "d5" => $lastval_id, "d6" => $item[$i][0] ],
                "d1",
                "d2",
                "d3",
                "d4",
                "d5",
                "d6"
            );
        }
        return $lastval_id;
    }

}
