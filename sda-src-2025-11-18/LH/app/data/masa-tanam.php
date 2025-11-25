<?php

class DMasa extends DHtmlTable
{
    public $id_irigasi;
    public $periode_tahun;
    public $periode_tanam;
    public $tanggal_awal;
    public $tanggal_akhir;
    //
    public $tanggal_awal_1;
    public $tanggal_akhir_1;
    public $tanggal_awal_2;
    public $tanggal_akhir_2;
    public $tanggal_awal_3;
    public $tanggal_akhir_3;
    public $tanggal_masa;
    public $tanggal_laporan;
    public const tmp = "tmp_masa";
    public const join = "join tb_irigasi b on b.id_irigasi=a.id_irigasi join tb_ws ws on ws.id_ws = b.id_ws";

    public function __construct()
    {
        parent::__construct('tb_masa', 'id_masa');
    }


    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_masa, a.periode_tahun, a.periode_tanam, TO_CHAR(tanggal_awal::date, 'dd/mm/yyyy') as tanggal_awal, TO_CHAR(tanggal_akhir::date, 'dd/mm/yyyy') as tanggal_akhir, id_irigasi"
        )
        ) {
            list(
                $this->_id,
                $this->periode_tahun,
                $this->periode_tanam,
                $this->tanggal_awal,
                $this->tanggal_akhir,
                $this->id_irigasi,
            ) = $a;
            $this->auto_insert();
        } else {
            $this->_id = 0;
        }
    }

    public function get_data_masa_i($tanggal_laporan, $id_irigasi)
    {
        $sql = ""
        . "select \n"
        . "	a.id_masa, TO_CHAR(a.tanggal_laporan::date, 'dd/mm/yyyy') tanggal_laporan, TO_CHAR(min(b.tanggal_laporan)::date, 'dd/mm/yyyy') tanggal_masa\n"
        . "from tb_masa_i a\n"
        . "join tb_masa_i b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.id_irigasi = {$id_irigasi}\n"
        . "where a.tanggal_laporan = '".$tanggal_laporan."'\n"
        . "group by a.id_masa, a.tanggal_laporan\n"
        ;
        $r = $this->db->query_single($sql);
        $this->tanggal_laporan = $r['tanggal_laporan'];
        $this->tanggal_masa = $r['tanggal_masa'];
        $this->id = $r['id_masa'];
    }

    public function get_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            'COUNT(*) as count',
            $this->ses->ws_filter("b") . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_masa($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            ""
         . "a.id_masa, a.periode_tahun, b.nama_irigasi, p.member_name as member_create, q.member_name as member_update\n"
         . "	, concat(TO_CHAR(c.tanggal_awal::date, 'dd/mm/yyyy'), ' - ', TO_CHAR(c.tanggal_akhir::date, 'dd/mm/yyyy')) as mt1\n"
         . "	, concat(TO_CHAR(d.tanggal_awal::date, 'dd/mm/yyyy'), ' - ', TO_CHAR(d.tanggal_akhir::date, 'dd/mm/yyyy')) as mt2\n"
         . "	, concat(TO_CHAR(e.tanggal_awal::date, 'dd/mm/yyyy'), ' - ', TO_CHAR(e.tanggal_akhir::date, 'dd/mm/yyyy')) as mt3\n"
         . "    , ws.nama_ws\n",
            $page,
            $rowsperpage,
            $this->ses->ws_filter("b") . (empty($what_search) ? '' : " and " . $what_search),
            'a.periode_tahun desc, a.periode_tanam asc',
            null,
            ""
         . "join tb_irigasi b on b.id_irigasi = a.id_irigasi\n"
         . "join tb_masa c on a.id_irigasi = c.id_irigasi and a.periode_tahun = c.periode_tahun and c.periode_tanam = 1\n"
         . "join tb_masa d on a.id_irigasi = d.id_irigasi and a.periode_tahun = d.periode_tahun and d.periode_tanam = 2\n"
         . "join tb_masa e on a.id_irigasi = e.id_irigasi and a.periode_tahun = e.periode_tahun and e.periode_tanam = 3\n"
         . "join (\n"
         . "	select min(id_masa) as id_masa\n"
         . "	from tb_masa\n"
         . "	group by id_irigasi, periode_tahun\n"
         . ") f on a.id_masa = f.id_masa\n"
         . "join pr_user p on p.id_user = a.user_created join pr_user q on q.id_user = a.user_updated\n"
         . "join tb_ws ws on ws.id_ws = b.id_ws\n"
        );
    }

    public function get_select_masa()
    {
        $id_bangunan = isset($_GET['id_bangunan']) ? (int)$_GET['id_bangunan'] : null;
        $id_irigasi = isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : null;
        $id_ws = isset($_GET['id_ws']) ? (int)$_GET['id_ws'] : null;
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_masa, concat(a.periode_tahun,'/',a.periode_tahun+1, ' - MT', a.periode_tanam)",
            $this->page,
            $this->rowsperpage,
            "true" . (empty($id_irigasi) ? "" : " and a.id_irigasi = {$id_irigasi}") . (empty($what_search) ? '' : " and " . $what_search),
            'a.id_irigasi asc, a.periode_tahun desc, a.periode_tanam asc',
            null,
            ""
         // . (empty($id_bangunan) ? "" : " join tb_saluran b on b.id_irigasi = a.id_irigasi join tb_bangunan c on c.id_saluran = b.id_saluran and id_bangunan = ".$id_bangunan)
         . (empty($id_bangunan) ? "" : " join tb_bangunan c on c.id_irigasi = a.id_irigasi and id_bangunan = ".$id_bangunan)
         . (
             empty($id_ws) ? "" : " "
            . "join (\n"
            . "	select min(a.id_masa) as id_masa\n"
            . "	from tb_masa a\n"
            . "	join tb_irigasi b on b.id_irigasi = a.id_irigasi and b.id_ws = {$id_ws}\n"
            . "	group by a.periode_tahun, a.periode_tanam\n"
            . ") x on x.id_masa = a.id_masa\n"
         )
        );
        return $row->fetchDataValue();
    }

    public function get_select_masa_tahun()
    {
        $id_irigasi = isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : 0;
        $row = $this->select_page(
            "a.id_masa, concat(b.periode_tahun,'/',b.periode_tahun+1) as periode_tahun",
            $this->page,
            $this->rowsperpage,
            null,
            null,
            null,
            ""
         . "join (\n"
         . "	select min(a.id_masa) as id_masa, a.periode_tahun\n"
         . "	from tb_masa a\n"
         . (empty($id_irigasi) ? "" : "	where a.id_irigasi = {$id_irigasi}\n")
         . "	group by a.periode_tahun\n"
         . ") b on b.id_masa = a.id_masa\n"
        );
        return $row->fetchDataValue();
    }

    public function get_select_masa_tanggal()
    {
        $id_irigasi = isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : 0;
        $row = $this->select_page(
            "b.id_masa_i, concat(TO_CHAR(b.tanggal_laporan::date, 'dd/mm/yyyy'),' ',a.periode_tahun,'-MT',a.periode_tanam)",
            $this->page,
            $this->rowsperpage,
            null,
            null,
            null,
            "join tb_masa_i b on b.id_masa = a.id_masa where a.id_irigasi = {$id_irigasi}"
        );
        return $row->fetchDataValue();
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return "(to_char(a.periode_tahun, '9999') ilike " . $search . ' or '."to_char(a.periode_tanam, '9') ilike " . $search.' or b.nama_irigasi ilike ' . $search . ')';
        }
        return null;
    }

    public function auto_insert()
    {
        $sql = ""
        . "insert into tb_masa (id_irigasi, periode_tahun, periode_tanam)\n"
        . "select b.id_irigasi, b.periode_tahun, a.periode_tanam\n"
        . "from (\n"
        . "	select a.id_irigasi, a.periode_tahun, b.periode_tanam\n"
        . "	from tb_masa a\n"
        . "	join (\n"
        . "		select 1 as periode_tanam\n"
        . "		union\n"
        . "		select 2 as periode_tanam\n"
        . "		union\n"
        . "		select 3 as periode_tanam\n"
        . "	) b on 1=1\n"
        . "	where a.id_masa={$this->_id}\n"
        . ") a\n"
        . "left join tb_masa b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.periode_tanam = a.periode_tanam\n"
        . "where b.id_irigasi is null;\n"
        ;
        $this->db->command($sql);
        $a = $this->db->queryRow(
            ""
      . "select b.id_irigasi, b.periode_tahun,\n"
      . "	TO_CHAR(b.tanggal_awal::date, 'dd/mm/yyyy') as tanggal_awal_1, TO_CHAR(b.tanggal_akhir::date, 'dd/mm/yyyy') as tanggal_akhir_1,\n"
      . "	TO_CHAR(c.tanggal_awal::date, 'dd/mm/yyyy') as tanggal_awal_2, TO_CHAR(c.tanggal_akhir::date, 'dd/mm/yyyy') as tanggal_akhir_2,\n"
      . "	TO_CHAR(d.tanggal_awal::date, 'dd/mm/yyyy') as tanggal_awal_3, TO_CHAR(d.tanggal_akhir::date, 'dd/mm/yyyy') as tanggal_akhir_3\n"
      . "from (\n"
      . "	select a.id_irigasi, a.periode_tahun\n"
      . "	from tb_masa a\n"
      . "	where a.id_masa={$this->_id}\n"
      . ") a\n"
      . "join tb_masa b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.periode_tanam = 1\n"
      . "join tb_masa c on c.id_irigasi = a.id_irigasi and c.periode_tahun = a.periode_tahun and c.periode_tanam = 2\n"
      . "join tb_masa d on d.id_irigasi = a.id_irigasi and d.periode_tahun = a.periode_tahun and d.periode_tanam = 3\n"
        );
        list(
            $this->id_irigasi,
            $this->periode_tahun,
            $this->tanggal_awal_1,
            $this->tanggal_akhir_1,
            $this->tanggal_awal_2,
            $this->tanggal_akhir_2,
            $this->tanggal_awal_3,
            $this->tanggal_akhir_3,
        ) = $a;
    }

    public function del()
    {
        // $row = $this->get($id);
        $this->db->transaction_begin();
        $sql = "delete from {$this->table}_i a using tb_masa b where b.{$this->primary_key} = a.{$this->primary_key} and b.id_irigasi = {$this->id_irigasi} and b.periode_tahun = {$this->periode_tahun}\n";
        $this->db->command($sql);
        $sql = "delete from {$this->table} where id_irigasi={$this->id_irigasi} and periode_tahun = {$this->periode_tahun}\n";
        if (false == $this->db->command($sql)) {
            $this->db->transaction_rollback();
        } else {
            $this->db->transaction_end();
        };
        // $this->deletedby(row);
    }

    public function add($data)
    {
        $sql = ""
              . "insert into tb_masa (id_irigasi, periode_tahun, periode_tanam, tanggal_awal, tanggal_akhir, user_created, user_updated)\n"
              . "select $1 as id_irigasi, $2 as periode_tahun, a.periode_tanam, a.tanggal_awal, a.tanggal_akhir, {$this->ses->get_uid()},{$this->ses->get_uid()} \n"
              . "from (\n"
              . "	select 1 as periode_tanam, $3::date as tanggal_awal, $4::date as tanggal_akhir\n"
              . "	union\n"
              . "	select 2 as periode_tanam, $5::date as tanggal_awal, $6::date as tanggal_akhir\n"
              . "	union\n"
              . "	select 3 as periode_tanam, $7::date as tanggal_awal, $8::date as tanggal_akhir\n"

              // . "	select 1 as periode_tanam, date_trunc('MONTH',$3::date)::date as tanggal_awal, (date_trunc('MONTH',$4::date)::date - interval '1 days')::date as tanggal_akhir\n"
              // . "	union\n"
              // . "	select 2 as periode_tanam, date_trunc('MONTH',$4::date)::date as tanggal_awal, (date_trunc('MONTH',$5::date)::date - interval '1 days')::date as tanggal_akhir\n"
              // . "	union\n"
              // . "	select 3 as periode_tanam, date_trunc('MONTH',$5::date)::date as tanggal_awal, (date_trunc('MONTH',$6::date)::date + interval '1 month' - interval '1 days')::date as tanggal_akhir\n"
                 . ") a\n"
        ;
        $row = $this->db->command(
            $sql,
            $data,
            "id_irigasi",
            "periode_tahun",
            "tanggal_awal_1",
            "tanggal_akhir_1",
            "tanggal_awal_2",
            "tanggal_akhir_2",
            "tanggal_awal_3",
            "tanggal_akhir_3",
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        $this->update_masa_i($lastval_id);
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update tb_masa a set tanggal_awal = b.tanggal_awal, tanggal_akhir = b.tanggal_akhir, user_updated = {$this->ses->get_uid()}\n"
           . "from (\n"
           . "	select 1 as periode_tanam, $1::date as tanggal_awal, $2::date as tanggal_akhir\n"
           . "	union\n"
           . "	select 2 as periode_tanam, $3::date as tanggal_awal, $4::date as tanggal_akhir\n"
           . "	union\n"
           . "	select 3 as periode_tanam, $5::date as tanggal_awal, $6::date as tanggal_akhir\n"

           // . "	select 1 as periode_tanam, date_trunc('MONTH',$1::date)::date as tanggal_awal, (date_trunc('MONTH',$2::date)::date - interval '1 days')::date as tanggal_akhir\n"
           // . "	union\n"
           // . "	select 2 as periode_tanam, date_trunc('MONTH',$2::date)::date as tanggal_awal, (date_trunc('MONTH',$3::date)::date - interval '1 days')::date as tanggal_akhir\n"
           // . "	union\n"
           // . "	select 3 as periode_tanam, date_trunc('MONTH',$3::date)::date as tanggal_awal, (date_trunc('MONTH',$4::date)::date + interval '1 month' - interval '1 days')::date as tanggal_akhir\n"
           . ") b\n"
           . "where a.id_irigasi = $7 and a.periode_tahun = $8 and a.periode_tanam = b.periode_tanam\n"
        ;

        $row = $this->db->command(
            $sql,
            $data,
            "tanggal_awal_1",
            "tanggal_akhir_1",
            "tanggal_awal_2",
            "tanggal_akhir_2",
            "tanggal_awal_3",
            "tanggal_akhir_3",
            "id_irigasi",
            "periode_tahun",
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_masa"];
        $this->update_masa_i($lastval_id);
        return $lastval_id;
    }

    public function add_masa_i($id_masa)
    {
        $sql = ""
        . "-- add collect data to tmp\n"
        . "create temp table ".self::tmp." as\n"
        . "select a.id_masa\n"
        . "	, (date_trunc('MONTH',a.tanggal_awal) + months * interval '1 months' + days * interval '1 days')::date tanggal_laporan\n"
        . "	, a.periode_tahun, a.id_irigasi\n"
        . "from tb_masa a\n"
        . "join (\n"
        . "	select months, days\n"
        . "	from (\n"
        . "		select generate_series (0, 11) months\n"
        . "	) m\n"
        . "	join (\n"
        . "		select generate_series (0, 1) days\n"
        . "	) d on 1=1\n"
        . ") b on 1=1\n"
        . "join tb_masa c on c.periode_tahun = a.periode_tahun and c.id_irigasi = a.id_irigasi and c.id_masa = {$id_masa}\n"
        . "where (date_trunc('MONTH',a.tanggal_awal) + months * interval '1 months' + days * interval '1 days')::date <= a.tanggal_akhir\n"
        . "order by id_masa, (date_trunc('MONTH',a.tanggal_awal) + months * interval '1 months' + days * interval '1 days')::date\n"
        ;
        $r = $this->db->command($sql);
        if ($r == false) {
            return false;
        }

        $sql = ""
        . "-- delete yang lama\n"
        . "delete from {$this->table}_i a \n"
        . "using ".self::tmp." b \n"
        . "right join {$this->table}_i c on c.{$this->primary_key} = b.{$this->primary_key} and c.tanggal_laporan = b.tanggal_laporan\n"
        . "where b.{$this->primary_key} is null and c.{$this->primary_key} = a.{$this->primary_key} and c.tanggal_laporan = a.tanggal_laporan\n"
        ;
        $r = $this->db->command($sql);
        if ($r == false) {
            return false;
        }

        $sql = ""
        . "-- insert yang baru\n"
        . "insert into {$this->table}_i ({$this->primary_key}, tanggal_laporan, periode_tahun, id_irigasi)\n"
        . "select a.{$this->primary_key}, a.tanggal_laporan, a.periode_tahun, a.id_irigasi\n"
        . "from ".self::tmp." a\n"
        . "left join {$this->table}_i b on a.{$this->primary_key} = b.{$this->primary_key} and b.tanggal_laporan = a.tanggal_laporan\n"
        . "where b.{$this->primary_key} is null\n"
        ;
        return $this->db->command($sql);
    }

    public function update_masa_i($id_masa)
    {
        $this->db->transaction_begin();
        $this->db->command("drop table if exists ".self::tmp);
        $res = $this->add_masa_i($id_masa);
        $this->db->command("drop table if exists ".self::tmp);
        if ($res) {
            $this->db->transaction_end();
        } else {
            $this->db->transaction_rollback();
        }
    }

}
