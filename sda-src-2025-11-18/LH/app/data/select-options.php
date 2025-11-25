<?php


class DSelectOptions extends DTable
{
    private function query_option(CFormField $control, $sql)
    {
        $id = $control->value();
        if ($id == "" || $id == 0) {
            return;
        }
        $result = $this->db->query($sql, ["id" => $id], 'id');
        $control->options(COpsiField::setRes($result));
    }

    private function query_option_all(CFormField $control, $sql)
    {
        $result = $this->db->query($sql);
        $control->options(COpsiField::setRes($result));
    }

    public function option_saluran(CFormField $control)
    {
        return $this->query_option($control, "select id_saluran, nama_saluran\n"
            . "from tb_saluran where id_saluran = $1\n");
    }

    public function option_sumber_air(CFormField $control)
    {
        return $this->query_option($control, "select id_sumber_air, nama_sumber_air\n"
            . "from tb_sumber_air where id_sumber_air = $1\n");
    }

    public function option_bendung(CFormField $control)
    {
        return $this->query_option($control, "select id_bangunan, nama_bangunan\n"
            . "from tb_bangunan where id_jenis_bangunan = 1 and id_bangunan = $1\n");
    }

    public function option_bangunan(CFormField $control)
    {
        return $this->query_option($control, "select id_bangunan, nama_bangunan\n"
            . "from tb_bangunan where id_bangunan = $1\n");
    }

    public function option_desa(CFormField $control)
    {
        return $this->query_option($control, "select id_desa, concat(nama_desa, ' - ', nama_kecamatan, ' - ', nama_kabkota)\n"
            . "from tb_desa a join tb_kecamatan b on b.id_kecamatan=a.id_kecamatan join tb_kabkota c on c.id_kabkota=b.id_kabkota where a.id_desa = $1\n");
    }

    public function option_kecamatan(CFormField $control)
    {
        return $this->query_option($control, "select id_kecamatan, concat(nama_kecamatan, ' - ', nama_kabkota)\n"
            . "from tb_kecamatan a join tb_kabkota b on b.id_kabkota=a.id_kabkota where a.id_kecamatan = $1\n");
    }

    public function option_kabkota(CFormField $control)
    {
        return $this->query_option($control, "select id_kabkota, nama_kabkota\n"
            . "from tb_kabkota where id_kabkota = $1\n");
    }

    public function option_jenis_bangunan(CFormField $control)
    {
        return $this->query_option_all($control, "select id_jenis_bangunan, jenis_bangunan\n"
            . "from tb_jenis_bangunan where id_jenis_bangunan > 1\n");
    }

    public function option_jenis_pelengkap(CFormField $control)
    {
        return $this->query_option_all($control, "select id_jenis_pelengkap, jenis_pelengkap\n"
            . "from ta_jenis_pelengkap\n");
    }

    public function option_wilayah_sungai(CFormField $control)
    {
        return $this->query_option_all($control, "select id_ws, nama_ws\n"
            . "from tb_ws\n");
    }

    public function wsoption_wilayah_sungai(CFormField $control)
    {
        return $this->query_option_all($control, "select id_ws, nama_ws\n"
            . "from tb_ws a\n where ".$this->ses->ws_filter());
    }

    public function option_jenis_saluran(CFormField $control)
    {
        return $this->query_option_all($control, "select id_jenis_saluran, jenis_saluran\n"
            . "from tb_jenis_saluran where id_jenis_saluran > 1\n");
    }

    public function option_jenis_sumber_air(CFormField $control)
    {
        return $this->query_option_all($control, "select id_jenis_sumber_air, jenis_sumber_air\n"
            . "from tb_jenis_sumber_air\n");
    }

    public function option_daerah_irigasi(CFormField $control)
    {
        return $this->query_option($control, "select id_irigasi, nama_irigasi\n"
            . "from tb_irigasi where id_irigasi=$1\n");
    }

    public function option_masa_tanam(CFormField $control)
    {
        return $this->query_option($control, "select id_masa, concat(periode_tahun,'/',periode_tahun+1, ' - MT', periode_tanam)\n"
            . "from tb_masa where id_masa=$1\n");
    }

    public function option_mantri_juru(CFormField $control)
    {
        return $this->query_option($control, "select id_user, member_name\n"
            . "from pr_user where id_user=$1\n");
    }

    public function option_pimpinan_user(CFormField $control)
    {
        return $this->option_mantri_juru($control);
    }

    public function option_tanam(CFormField $control)
    {
        return $this->query_option_all($control, "select id_tanam, nama_tanam\n"
            . "from tb_tanam where id_jenis_tanam < 6 or id_jenis_tanam > 9\n");
    }

    public function option_masa_tahun(CFormField $control)
    {
        return $this->query_option($control, "select id_masa, concat(periode_tahun,'/',periode_tahun+1) as periode_tahun\n"
            . "from tb_masa where id_masa=$1\n");
    }

    public function option_masa_tanggal(CFormField $control)
    {
        return $this->query_option($control, "select b.id_masa_i, concat(TO_CHAR(b.tanggal_laporan::date, 'dd/mm/yyyy'),' ',a.periode_tahun,'-MT',a.periode_tanam)\n"
            . "from tb_masa a join tb_masa_i b on b.id_masa = a.id_masa where b.id_masa_i=$1\n");
    }

}
