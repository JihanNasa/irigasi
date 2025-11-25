<?php

class DKecamatan extends DHtmlTable
{
    public $nama_kecamatan;
    public $id_kabkota;
    public $nama_kabkota;
    public const join = "join tb_kabkota b on b.id_kabkota = a.id_kabkota";


    public function __construct()
    {
        parent::__construct('tb_kecamatan', 'id_kecamatan');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_kecamatan, a.nama_kecamatan, a.id_kabkota, b.nama_kabkota",
            null,
            self::join
        )
        ) {
            list(
                $this->_id,
                $this->nama_kecamatan,
                $this->id_kabkota,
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
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_kecamatan_kota()
    {
        $id_irigasi = (isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : 0);
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "distinct a.id_kecamatan, concat(a.nama_kecamatan , ' - ' , b.nama_kabkota), a.nama_kecamatan",
            $this->page,
            $this->rowsperpage,
            "true" . (empty($what_search) ? '' : " and " . $what_search),
            'a.nama_kecamatan asc',
            null,
            self::join
         . (
             empty($id_irigasi) ? "" : " "
            . "join tb_desa d on d.id_kecamatan = a.id_kecamatan\n"
            . "join tb_bangunan e on e.id_desa = d.id_desa\n"
            . "join tb_irigasi f on f.id_irigasi = e.id_irigasi and f.id_irigasi = {$id_irigasi}\n"
         )
        );
        return $row->fetchDataValue();
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.nama_kecamatan ilike ' . $search . ')';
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
           . "nama_kecamatan,\n"
           . "jumlah_pintu,\n"
           . "kondisi,\n"
           . "id_kecamatan_rel\n"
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
            "nama_kecamatan",
            "jumlah_pintu",
            "kondisi",
            "id_kecamatan_rel"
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
           . "nama_kecamatan=$3,\n"
           . "jumlah_pintu=$4,\n"
           . "kondisi=$5,\n"
           . "id_kecamatan_rel=$6\n"
           . "where id_kecamatan=$7\n";

        $this->db->command(
            $sql,
            $data,
            "id_jenis_saluran",
            "nomenklatur",
            "nama_kecamatan",
            "jumlah_pintu",
            "kondisi",
            "id_kecamatan_rel",
            "id_kecamatan"
        );
        $lastval_id = $data["id_kecamatan"];
        return $lastval_id;
    }

}
