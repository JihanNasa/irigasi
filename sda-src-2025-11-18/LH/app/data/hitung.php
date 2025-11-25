<?php

class DHitung extends DTable
{
    public $id_hitung;
    public $q_tersedia;
    public $q_diperlukan;
    public $faktor_k;
    public $debit_sungai_rata;
    public $tanggal_laporan;
    public $id_irigasi;
    public const join = "left join tb_irigasi b on b.id_irigasi = a.id_irigasi";

    public function __construct()
    {
        parent::__construct('tb_hitung', 'id_hitung');
    }

    public function get_data_by_id()
    {
        // SELECT id_irigasi, id_group, user_name, user_password, id_member, user_active FROM public.pr_user;
        if ($a = $this->select_row_key("a.id_hitung, a.q_tersedia, a.q_diperlukan, a.faktor_k, a.debit_sungai_rata, TO_CHAR(tanggal_laporan::date, 'dd/mm/yyyy') as tanggal_laporan, a.id_irigasi", null, self::join)) {
            list(
                $this->_id,
                $this->q_tersedia,
                $this->q_diperlukan,
                $this->faktor_k,
                $this->debit_sungai_rata,
                $this->tanggal_laporan,
                $this->id_irigasi,
            ) = $a;
        } else {
            $this->_id = 0;
        }
    }

    /**
     * $tanggal_laporan_sql format '2024-10-03'
     */
    public function get_by_tanggal($id_irigasi, $tanggal_laporan_sql)
    {
        $i = 0;
        while (true) {
            $sql = "id_hitung, q_tersedia, q_diperlukan, faktor_k, debit_sungai_rata, TO_CHAR(tanggal_laporan::date, 'dd/mm/yyyy') as tanggal_laporan, id_irigasi";
            $row = $this->select_row($sql, "id_irigasi = {$id_irigasi} and tanggal_laporan = {$tanggal_laporan_sql}");
            if ($row !== false) {
                list(
                    $this->_id,
                    $this->q_tersedia,
                    $this->q_diperlukan,
                    $this->faktor_k,
                    $this->debit_sungai_rata,
                    $this->tanggal_laporan,
                    $this->id_irigasi,
                ) = $row;
                return true;
            }
            if ($i == 1) {
                return false;
            }
            $i++;
            $sql = ""
            . "insert into tb_hitung (id_irigasi, tanggal_laporan, faktor_k)\n"
            . "select a.id_irigasi, a.tanggal_laporan, a.faktor_k\n"
            . "from (\n"
            . "	select {$id_irigasi} as id_irigasi, {$tanggal_laporan_sql}::date as tanggal_laporan, 0 as faktor_k\n"
            . ") as a\n"
            . "left join tb_hitung b on b.id_irigasi = a.id_irigasi and a.tanggal_laporan = b.tanggal_laporan\n"
            . "where b.id_hitung is null\n"
            ;
            $this->db->command($sql);
        }
    }

    // public function put($data_update)
    // {
    //    $data = array_merge([
    //       "q_tersedia" => $this->q_tersedia,
    //       "q_diperlukan" => $this->q_diperlukan,
    //       "faktor_k" => $this->faktor_k,
    //       "debit_sungai_rata" => $this->debit_sungai_rata,
    //    ], $data_update);
    //    $sql = ""
    //       . "update {$this->table} set\n"
    //       . "q_tersedia=$1,\n"
    //       . "q_diperlukan=$2,\n"
    //       . "faktor_k=$3,\n"
    //       . "debit_sungai_rata=$4\n"
    //       . "where id_hitung={$this->_id}\n";

    //    $this->db->command(
    //       $sql,
    //       $data,
    //       "q_tersedia",
    //       "q_diperlukan",
    //       "faktor_k",
    //       "debit_sungai_rata",
    //    );
    //    return $this->_id;
    // }

    public function update_debit_sungai($q_diperlukan)
    {
        return $this->update_key(['debit_sungai_rata' => $this->escape(serialize($q_diperlukan))]);
    }

    public function update_faktor_k($q_diperlukan, $q_tersedia, $faktor_k)
    {
        return $this->update_key(['q_diperlukan' => $q_diperlukan, 'q_tersedia' => $q_tersedia, 'faktor_k' => $faktor_k]);
    }

    public function get_debit_sungai($id_irigasi, $tanggal)
    {
        list($periode, $awal, $akhir) = periode_bulan($tanggal);
        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));
        $row = $this->select_row("debit_sungai_rata", "id_irigasi = {$id_irigasi} and tanggal_laporan = {$tanggal_laporan}");
        $data = [];
        $v = $row[0] == null ? [] : @unserialize($row[0]);
        $values = [];
        foreach ($v as $val) {
            $values[] = [$val, $val];
        }
        $data['values'] = $values;
        $data['count'] = count($data['values']);
        return $data;
    }

}
