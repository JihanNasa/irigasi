<?php

class DUsulan extends DHtmlTable
{
    public $id_bangunan;
    public $faktor_tersier;
    public $tanggal;
    public $id_mantri;
    public const join = "join tb_bangunan c on c.id_bangunan=a.id_bangunan join pr_user d on d.id_user=a.user_updated join pr_user e on e.id_user=a.user_created";

    public function __construct()
    {
        parent::__construct('tb_usulan', 'id_usulan');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_usulan, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.user_created, a.faktor_tersier"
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
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_usulan($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_usulan, a.id_bangunan, c.nama_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, d.member_name as member_update, e.member_name as member_create",
            $page,
            $rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.tanggal desc, c.nama_bangunan asc',
            null,
            self::join
        );
    }

    public function get_usulan_i()
    {
        return $this->select(
            "b.id_tanam, c.nama_tanam, b.luas_usulan, b.kebutuhan_air, c.id_jenis_tanam",
            "a.{$this->primary_key}={$this->_id}",
            "c.id_tanam asc",
            null,
            null,
            "join {$this->table}_i b on b.{$this->primary_key}=a.{$this->primary_key} join tb_tanam c on c.id_tanam=b.id_tanam"
        );
    }

    // public function get_select_usulan()
    // {
    //    $what_search = $this->_what_to_search($this->search);
    //    $row = $this->select_page(
    //       "a.id_usulan, concat(a.periode_tahun, ' - ', a.periode_tanam)",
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

    // public function sql_hitung($id_usulan, $faktor_tersier, $id_bangunan, $tanggal_laporan) {
    //    return ""
    //    . "select {$id_usulan} as id_usulan, a.id_tanam, case when b.luas_usulan is null then 0 else b.luas_usulan end as luas_usulan\n"
    //    . "from tb_tanam a left join (\n"
    //    . "	select a.id_tanam, sum(a.luas_rencana) as luas_usulan\n"
    //    . "	from tb_rencana_i a\n"
    //    . "	join tb_rencana b on b.id_rencana = a.id_rencana and\n"
    //    . "      b.faktor_tersier = ".$faktor_tersier."\n"
    //    . "      and b.id_bangunan = ".$id_bangunan."\n"
    //    . "      and b.tanggal_laporan = '".$tanggal_laporan."'\n"
    //    . "	group by a.id_tanam\n"
    //    . ") b on b.id_tanam = a.id_tanam\n"
    //    . "where a.id_jenis_tanam <= 5 or a.id_jenis_tanam = 10\n";
    // }

    // public function hitung_ulang($data) {
    //    $sql = ""
    //    . "update {$this->table}_i as a set luas_usulan = b.luas_usulan\n"
    //    . "from (\n"
    //    . $this->sql_hitung($data['id_usulan'], $data['faktor_tersier'], $data['id_bangunan'], $data['tanggal_laporan'])
    //    . ") as b \n"
    //    . "where b.id_usulan = a.id_usulan and b.id_tanam = a.id_tanam"
    //    ;
    //    $this->db->command($sql);
    // }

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
        // // insert children
        // // $sql = "insert into {$this->table}_i ({$this->primary_key}, id_tanam, luas_usulan)\n"
        // // . $this->sql_hitung($lastval_id, $data['faktor_tersier'], $data['id_bangunan'], $data['tanggal_laporan']);
        // $sql = "insert into {$this->table}_i ({$this->primary_key}, id_tanam) select {$lastval_id}, id_tanam from tb_tanam";
        // $this->db->command($sql);
        // // update faktor air untuk `Faktor Tersier`
        // $sql = "update {$this->table}_i set kebutuhan_air = 1.0 where {$this->primary_key}={$lastval_id} and id_tanam=12";
        // $this->db->command($sql);
        // $data['id_usulan'] = $lastval_id;
        // // $this->hitung_ulang($data);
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
           . "where id_usulan=$5\n";

        $row = $this->db->command(
            $sql,
            $data,
            "faktor_tersier",
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "id_usulan"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_usulan"];

        // // save to children
        // $item = $data['item'];
        // for ($i = 0; $i < count($item); $i++) {
        //    $this->db->command("update {$this->table}_i set luas_usulan=$1, kebutuhan_air=$2 where id_usulan=$3 and id_tanam=$4\n",
        //    [ "d1" => $item[$i][1], "d2" => $item[$i][2], "d3" => $data['id_usulan'], "d4" => $item[$i][0] ],
        //    "d1", "d2", "d3", "d4");
        // }

        // $sql = ""
        //    . "-- update kerusakan tanam\n"
        //    . "update {$this->table}_i as a\n"
        //    . "set luas_usulan=b.luas_kebanjiran+b.luas_kekeringan, luas_kebanjiran=b.luas_kebanjiran, luas_kekeringan=b.luas_kekeringan\n"
        //    . "from (\n"
        //    . "	select b.{$this->primary_key}\n"
        //    . "	, sum(luas_kebanjiran) as luas_kebanjiran\n"
        //    . "	, sum(luas_kekeringan) as luas_kekeringan\n"
        //    . "	from {$this->table}_i a\n"
        //    . "	join {$this->table} b on b.id_usulan = a.id_usulan and b.id_usulan = ".$data['id_usulan']."\n"
        //    . "	join tb_tanam c on c.id_tanam = a.id_tanam and (c.id_jenis_tanam <= 5 or c.id_jenis_tanam = 10)\n"
        //    . "	group by b.{$this->primary_key}\n"
        //    . ") b\n"
        //    . "where b.{$this->primary_key}=a.{$this->primary_key} and a.id_tanam = 14\n"
        //    ;
        // if (!$this->db->command($sql)) return false;


        return $lastval_id;
    }

}
