<?php

class DKabKota extends DHtmlTable
{
    public $nama_kabkota;


    public function __construct()
    {
        parent::__construct('tb_kabkota', 'id_kabkota');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_kabkota, a.nama_kabkota"
        )
        ) {
            list(
                $this->_id,
                $this->nama_kabkota,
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
            "true" . (empty($what_search) ? '' : " and " . $what_search)
        );
        return $row ? $row[0] : 0;
    }

    public function get_kabkota()
    {
        $id_irigasi = (isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : 0);
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "distinct a.id_kabkota, a.nama_kabkota",
            $this->page,
            $this->rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_kabkota asc',
            null,
            ""
         . "join tb_kecamatan b on b.id_kabkota = a.id_kabkota join tb_desa k on k.id_kecamatan = b.id_kecamatan\n"
         . "join tb_bangunan c on c.id_desa = k.id_desa\n"
         . "join tb_irigasi d on d.id_irigasi = c.id_irigasi".(empty($id_irigasi) ? "" : " and d.id_irigasi = {$id_irigasi}")."\n"
        );
        return $row->fetchDataValue();
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nama_kabkota ilike ' . $search . ')';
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
           . "id_jenis_saluran,\n"
           . "nomenklatur,\n"
           . "nama_kabkota,\n"
           . "jumlah_pintu,\n"
           . "kondisi,\n"
           . "id_kabkota_rel\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5,\n"
           . "$6\n"
           . ")\n";
        $this->db->command(
            $sql,
            $data,
            "id_jenis_saluran",
            "nomenklatur",
            "nama_kabkota",
            "jumlah_pintu",
            "kondisi",
            "id_kabkota_rel"
        );
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "id_jenis_saluran=$1,\n"
           . "nomenklatur=$2,\n"
           . "nama_kabkota=$3,\n"
           . "jumlah_pintu=$4,\n"
           . "kondisi=$5,\n"
           . "id_kabkota_rel=$6\n"
           . "where id_kabkota=$7\n";

        $this->db->command(
            $sql,
            $data,
            "id_jenis_saluran",
            "nomenklatur",
            "nama_kabkota",
            "jumlah_pintu",
            "kondisi",
            "id_kabkota_rel",
            "id_kabkota"
        );
        $lastval_id = $data["id_kabkota"];
        return $lastval_id;
    }

}
