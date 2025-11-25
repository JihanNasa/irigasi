<?php

class DDisetujui extends DHtmlTable
{
    public $id_bangunan;
    public $tanggal;
    public $pemberian_air;
    public $q_pintu_tersier;
    public $q_kebutuhan_lain;
    public $q_hilang;
    public $q_suplesi;
    public $q_bang_bagi;

    public const join = "join tb_bangunan c on c.id_bangunan=a.id_bangunan join pr_user d on d.id_user=a.user_updated join pr_user e on e.id_user=a.user_created";

    public function __construct()
    {
        parent::__construct('tb_disetujui', 'id_disetujui');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_disetujui, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.pemberian_air, a.q_pintu_tersier, a.q_kebutuhan_lain, a.q_hilang, a.q_suplesi, a.q_bang_bagi"
        )
        ) {
            list(
                $this->_id,
                $this->id_bangunan,
                $this->tanggal,
                $this->pemberian_air,
                $this->q_pintu_tersier,
                $this->q_kebutuhan_lain,
                $this->q_hilang,
                $this->q_suplesi,
                $this->q_bang_bagi,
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

    public function get_disetujui($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_disetujui, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.pemberian_air, a.q_pintu_tersier, a.q_kebutuhan_lain, a.q_hilang, a.q_suplesi, a.q_bang_bagi, c.nama_bangunan, e.member_name as member_create, d.member_name as member_update",
            $page,
            $rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'c.nama_bangunan asc, a.tanggal',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(c.nama_bangunan ilike ' . $search . " or TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') ilike " . $search .' or d.member_name ilike ' . $search .' or e.member_name ilike ' . $search .')';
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
           . "user_updated,user_created,\n"
           . "id_bangunan,\n"
           . "tanggal_laporan,"
           . "tanggal,\n"
           . "pemberian_air,\n"
           . "q_pintu_tersier,\n"
           . "q_kebutuhan_lain,\n"
           . "q_hilang,\n"
           . "q_suplesi,\n"
           . "q_bang_bagi\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "{$this->ses->get_uid()},{$this->ses->get_uid()},"
           . "$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5,\n"
           . "$6,\n"
           . "$7,\n"
           . "$8,\n"
           . "$9\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "pemberian_air",
            "q_pintu_tersier",
            "q_kebutuhan_lain",
            "q_hilang",
            "q_suplesi",
            "q_bang_bagi"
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
           . "user_updated={$this->ses->get_uid()},\n"
           . "id_bangunan=$1,\n"
           . "tanggal_laporan=$2,\n"
           . "tanggal=$3,\n"
           . "pemberian_air=$4,\n"
           . "q_pintu_tersier=$5,\n"
           . "q_kebutuhan_lain=$6,\n"
           . "q_hilang=$7,\n"
           . "q_suplesi=$8,\n"
           . "q_bang_bagi=$9\n"
           . "where id_disetujui=$10\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "pemberian_air",
            "q_pintu_tersier",
            "q_kebutuhan_lain",
            "q_hilang",
            "q_suplesi",
            "q_bang_bagi",
            "id_disetujui"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_disetujui"];
        return $lastval_id;
    }

}
