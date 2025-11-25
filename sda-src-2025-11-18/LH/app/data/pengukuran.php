<?php

class DPengukuran extends DHtmlTable
{
    public $id_bangunan;
    public $tanggal;
    public $tinggi_air;
    public $debit;
    public $id_status_pengukuran;
    public $id_mantri;
    /*
    status pengukuran
    1 : Normal
    2 : Pintu Tertutup
    3 : Tidak Diukur
    case when debit is null then 3 when debit > 0 then 1 else 2 end
    */

    public const join = "join tb_bangunan b on b.id_bangunan=a.id_bangunan join pr_user d on d.id_user = a.user_created join pr_user e on e.id_user = a.user_updated join tb_status_pengukuran c on c.id_status_pengukuran = a.id_status_pengukuran join tb_irigasi ig on ig.id_irigasi=b.id_irigasi join tb_ws ws on ws.id_ws=ig.id_ws";

    public function __construct()
    {
        parent::__construct('tb_pengukuran', 'id_pengukuran');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_pengukuran, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.tinggi_air, a.debit, case when debit is null then 3 when debit > 0 then 1 else 2 end as id_status_pengukuran, a.user_created"
        )
        ) {
            list(
                $this->_id,
                $this->id_bangunan,
                $this->tanggal,
                $this->tinggi_air,
                $this->debit,
                $this->id_status_pengukuran,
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

    public function get_pengukuran($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_pengukuran, a.id_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.tinggi_air, a.debit, b.nama_bangunan, c.id_status_pengukuran, c.status_pengukuran, d.member_name as member_create, e.member_name as member_update, ws.nama_ws",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("ig") . (empty($what_search) ? '' : " and " . $what_search),
            'b.nama_bangunan asc, a.tanggal desc',
            null,
            self::join
        );
    }

    /*
    status pengukuran
    0 : Normal
    1 : Pintu Tertutup
    2 : Tidak Diukur
    */
    // public function status_pengukuran() {
    //    if ($this->_id === 0 || $this->debit > 0) return 0;
    //    if ($this->debit === null) return 2;
    //    return 1;
    // }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(b.nama_bangunan ilike ' . $search . ' or '."to_char(tanggal::date, 'dd/mm/yyyy') ilike " . $search.' or d.member_name ilike ' . $search .' or e.member_name ilike ' . $search .')';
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
           . "tanggal,\n"
           . "tinggi_air,\n"
           . "debit,\n"
           . "id_status_pengukuran,\n"
           . "tanggal_laporan\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "{$this->ses->get_uid()},$1,"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5,\n"
           . "$6,\n"
           . "$7\n"
           . ")\n";
        $row = $this->db->command(
            $sql,
            $data,
            "id_mantri",
            "id_bangunan",
            "tanggal",
            "tinggi_air",
            "debit",
            "id_status_pengukuran",
            "tanggal_laporan",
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
           . "tanggal=$2,\n"
           . "tinggi_air=$3,\n"
           . "debit=$4,\n"
           . "id_status_pengukuran=$5,\n"
           . "tanggal_laporan=$6\n"
           . "where id_pengukuran=$7\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_bangunan",
            "tanggal",
            "tinggi_air",
            "debit",
            "id_status_pengukuran",
            "tanggal_laporan",
            "id_pengukuran"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_pengukuran"];
        return $lastval_id;
    }

}
