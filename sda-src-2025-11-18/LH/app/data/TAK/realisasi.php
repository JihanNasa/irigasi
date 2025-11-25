<?php

class DRealisasi extends DHtmlTable
{
    public $id_bangunan;
    public $id_masa;
    public $tanggal;
    public $id_mantri;
    public const join = "join tb_masa b on b.id_masa=a.id_masa join tb_bangunan c on c.id_bangunan=a.id_bangunan join pr_user d on d.id_user=a.user_updated join pr_user e on e.id_user=a.user_created";

    public function __construct()
    {
        parent::__construct('tb_realisasi', 'id_realisasi');
    }

    public function get_data_by_id()
    {
        // $this->auto_insert();
        if ($a = $this->select_row_key(
            "a.id_realisasi, a.id_bangunan, a.id_masa, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, a.user_created"
        )
        ) {
            list(
                $this->_id,
                $this->id_bangunan,
                $this->id_masa,
                $this->tanggal,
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
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_realisasi($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_realisasi, a.id_bangunan, concat(b.periode_tahun, ' - MT', b.periode_tanam) as periode_tanam, c.nama_bangunan, TO_CHAR(a.tanggal::date, 'dd/mm/yyyy') as tanggal, d.member_name as member_update, e.member_name as member_create",
            $page,
            $rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.tanggal desc, c.nama_bangunan asc, b.periode_tahun desc, b.periode_tanam desc',
            null,
            self::join
        );
    }

    public function get_realisasi_i()
    {
        return $this->select(
            "b.id_petak, c.kode_petak, b.luas_realisasi, b.id_tanam",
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
        . "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_realisasi)\n"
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
           . "id_masa,\n"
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
            "id_masa",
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
        $sql = "insert into {$this->table}_i ({$this->primary_key}, id_petak, luas_realisasi)\n"
        . "select {$lastval_id}, id_petak, luas_tanah from tb_petak a where a.id_bangunan = {$data['id_bangunan']}";
        $this->db->command($sql);
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "user_updated={$this->ses->get_uid()},\n"
           . "id_masa=$1,\n"
           . "id_bangunan=$2,\n"
           . "tanggal_laporan=$3,\n"
           . "tanggal=$4\n"
           . "where id_realisasi=$5\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_masa",
            "id_bangunan",
            "tanggal_laporan",
            "tanggal",
            "id_realisasi"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_realisasi"];
        // save to children
        $item = $data['item'];
        for ($i = 0; $i < count($item); $i++) {
            $this->db->command(
                "update {$this->table}_i set luas_realisasi=$1, id_tanam=$2 where {$this->primary_key}=$3 and id_petak=$4\n",
                [ "d1" => $item[$i][1], "d2" => $item[$i][2], "d3" => $lastval_id, "d4" => $item[$i][0] ],
                "d1",
                "d2",
                "d3",
                "d4"
            );
        }
        return $lastval_id;
    }

}
