<?php

class DSetengah extends DHtmlTable
{
    public $id_bangunan;
    public $tanggal;
    public $luas_sawah;
    public $q_rata;
    public $q_akhir;
    public $usulan_luas_tanam;
    public $q_pintu_tersier;
    public $q_lain;
    public $q_hilang;
    public $q_suplesi;
    public $q_bang_bagi;
    public $q_diberikan;
    public $id_mantri;

    public const join = "join tb_bangunan b on b.id_bangunan=a.id_bangunan join pr_user c on c.id_user = a.user_created join pr_user d on d.id_user = a.user_updated join tb_irigasi ig on ig.id_irigasi=b.id_irigasi join tb_ws ws on ws.id_ws=ig.id_ws";

    public function __construct()
    {
        parent::__construct('tb_setengah', 'id_setengah');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_setengah, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.luas_sawah, a.q_rata, a.q_akhir, a.usulan_luas_tanam, a.q_pintu_tersier, a.q_lain, a.q_hilang, a.q_suplesi, a.q_bang_bagi, a.q_diberikan, a.user_created"
        )
        ) {
            list(
                $this->_id,
                $this->id_bangunan,
                $this->tanggal,
                $this->luas_sawah,
                $this->q_rata,
                $this->q_akhir,
                $this->usulan_luas_tanam,
                $this->q_pintu_tersier,
                $this->q_lain,
                $this->q_hilang,
                $this->q_suplesi,
                $this->q_bang_bagi,
                $this->q_diberikan,
                $this->id_mantri,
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

    public function get_setengah($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_setengah, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.luas_sawah, a.q_rata, a.q_akhir, a.usulan_luas_tanam, a.q_pintu_tersier, a.q_lain, a.q_hilang, a.q_suplesi, b.nama_bangunan, c.member_name as member_create, d.member_name as member_update, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ig") . (empty($what_search) ? '' : " and " . $what_search),
            'b.nama_bangunan asc, a.tanggal desc',
            null,
            self::join
        );
    }

    public function get_setengah_i()
    {
        $sql = ""
           . "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_sawah)\n"
           . "select d.{$this->primary_key}, a.id_petak, luas_tanah\n"
           . "	from tb_petak a \n"
           . "	left join {$this->table}_i b on b.id_petak = a.id_petak\n"
           . "	left join {$this->table} c on c.id_setengah = b.id_setengah and c.{$this->primary_key}={$this->_id}\n"
           . "	join {$this->table} d on d.id_bangunan = a.id_bangunan and d.{$this->primary_key}={$this->_id}\n"
           . "where b.id_petak is null\n"
        ;
        $this->db->command($sql);
        return $this->select(
            "b.id_petak, c.kode_petak, b.luas_sawah, b.usulan_luas_tanam",
            "a.{$this->primary_key}={$this->_id}",
            "c.id_petak asc",
            null,
            null,
            "join {$this->table}_i b on b.{$this->primary_key}=a.{$this->primary_key} join tb_petak c on c.id_petak=b.id_petak and c.id_bangunan = a.id_bangunan"
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(b.nama_bangunan ilike ' . $search . ' or '."to_char(tanggal::date, 'dd/mm/yyyy') ilike " . $search . ' or d.member_name ilike ' . $search .' or c.member_name ilike ' . $search .')';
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
           . "id_bangunan,\n"
           . "tanggal_laporan,\n"
           . "tanggal,\n"
           . "luas_sawah,\n"
           . "q_rata,\n"
           . "q_akhir,\n"
           . "usulan_luas_tanam,\n"
           . "q_pintu_tersier,\n"
           . "q_lain,\n"
           . "q_hilang,\n"
           . "q_suplesi,\n"
           . "q_bang_bagi,\n"
           . "q_diberikan\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "{$this->ses->get_uid()},$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5,\n"
           . "$6,\n"
           . "$7,\n"
           . "$8,\n"
           . "$9,\n"
           . "$10,\n"
           . "$11,\n"
           . "$12,\n"
           . "$13,\n"
           . "$14\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_mantri",
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "luas_sawah",
            "q_rata",
            "q_akhir",
            "usulan_luas_tanam",
            "q_pintu_tersier",
            "q_lain",
            "q_hilang",
            "q_suplesi",
            "q_bang_bagi",
            "q_diberikan",
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        // // insert children
        // $sql = "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_sawah)\n"
        //    . "select {$lastval_id}, id_petak, luas_tanah from tb_petak a where a.id_bangunan = {$data['id_bangunan']}";
        // $this->db->command($sql);
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "user_updated={$this->ses->get_uid()},\n"
           . "id_bangunan=$1,\n"
           . "tanggal_laporan=$2,\n"
           . "tanggal=$3,\n"
           . "luas_sawah=$4,\n"
           . "q_rata=$5,\n"
           . "q_akhir=$6,\n"
           . "usulan_luas_tanam=$7,\n"
           . "q_pintu_tersier=$8,\n"
           . "q_lain=$9,\n"
           . "q_hilang=$10,\n"
           . "q_suplesi=$11,\n"
           . "q_bang_bagi=$12,\n"
           . "q_diberikan=$13\n"
           . "where id_setengah=$14\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "luas_sawah",
            "q_rata",
            "q_akhir",
            "usulan_luas_tanam",
            "q_pintu_tersier",
            "q_lain",
            "q_hilang",
            "q_suplesi",
            "q_bang_bagi",
            "q_diberikan",
            "id_setengah"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_setengah"];
        // // save to children
        // $item = $data['item'];
        // for ($i = 0; $i < count($item); $i++) {
        //    $this->db->command("update {$this->table}_i set luas_sawah=$1, usulan_luas_tanam=$2 where id_setengah=$3 and id_petak=$4\n",
        //    [ "d1" => $item[$i][1], "d2" => $item[$i][2], "d3" => $lastval_id, "d4" => $item[$i][0] ],
        //    "d1", "d2", "d3", "d4");
        // }
        // $sql = "update {$this->table} as a set luas_sawah=b.luas_sawah, usulan_luas_tanam=b.usulan_luas_tanam\n"
        //    . "from (\n"
        //    . "select {$this->primary_key}, sum(luas_sawah) as luas_sawah, sum(usulan_luas_tanam) as usulan_luas_tanam\n"
        //    . "  from {$this->table}_i\n"
        //    . "  where {$this->primary_key} = {$lastval_id}\n"
        //    . "  group by {$this->primary_key}"
        //    . ") b\n"
        //    . "where a.{$this->primary_key} = b.{$this->primary_key}"
        //    ;
        // $this->db->command($sql);

        return $lastval_id;
    }

}
