<?php

class input_disetujui_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_disetujui;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Perhitungan Faktor K',
       'Tambah Perhitungan Faktor K',
       'Edit Perhitungan Faktor K',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTDISETUJUI . "/edit");

        include_once app_data_file("disetujui");
        $this->tb_disetujui = new DDisetujui();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_disetujui->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_disetujui     = new CFormField('', $this->tb_disetujui->id);
        $c->id_bangunan      = new CFormField('Bangunan', $this->tb_disetujui->id_bangunan);
        $c->tanggal          = new CFormField('Tanggal', $this->tb_disetujui->tanggal);
        $c->pemberian_air    = new CFormField('Pemberian Air', angka_id($this->tb_disetujui->pemberian_air), 0, LENGTHINPUTANGKA);
        $c->q_pintu_tersier  = new CFormField('Q Pintu Tersier', angka_id($this->tb_disetujui->q_pintu_tersier), 0, LENGTHINPUTANGKA);
        $c->q_kebutuhan_lain = new CFormField('Q Kebutuhan Lain', angka_id($this->tb_disetujui->q_kebutuhan_lain), 0, LENGTHINPUTANGKA);
        $c->q_hilang         = new CFormField('Q Hilang', angka_id($this->tb_disetujui->q_hilang), 0, LENGTHINPUTANGKA);
        $c->q_suplesi        = new CFormField('Q Suplesi', angka_id($this->tb_disetujui->q_suplesi), 0, LENGTHINPUTANGKA);
        $c->q_bang_bagi      = new CFormField('Q Bang Bagi', angka_id($this->tb_disetujui->q_bang_bagi), 0, LENGTHINPUTANGKA);

        if ($this->boleh_hapus_data) {
            $c->check_hapus = new CFormField("setuju hapus");
            $c->btn_hapus = new CFormField("Hapus");
        }
        if (is_last_url()) {
            $c->btn_tutup = new CFormField("Tutup");
        }
        if ($this->boleh_edit || $this->boleh_tambah) {
            $c->btn_simpan = new CFormField("Simpan");
        }

        if ($this->ses->is_post()) {
            $c->update();
        }
        include_once app_data_file("select-options");
        $tb = new DSelectOptions();
        $tb->option_bangunan($c->id_bangunan);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_MANTRI);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_bangunan->chkAngka();
        $fc->tanggal->chkTanggal();
        $fc->pemberian_air->chkAngka();
        $fc->q_pintu_tersier->chkAngka();
        $fc->q_kebutuhan_lain->chkAngka();
        $fc->q_hilang->chkAngka();
        $fc->q_suplesi->chkAngka();
        $fc->q_bang_bagi->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_disetujui" => $fc->id_disetujui->asInt(),
           "id_bangunan" => $fc->id_bangunan->asInt(),
           "tanggal" => $fc->tanggal->asSqlDate(),
           "pemberian_air" => $fc->pemberian_air->asSqlFloat(),
           "q_pintu_tersier" => $fc->q_pintu_tersier->asSqlFloat(),
           "q_kebutuhan_lain" => $fc->q_kebutuhan_lain->asSqlFloat(),
           "q_hilang" => $fc->q_hilang->asSqlFloat(),
           "q_suplesi" => $fc->q_suplesi->asSqlFloat(),
           "q_bang_bagi" => $fc->q_bang_bagi->asSqlFloat(),
           "tanggal_laporan" => periode_bulan_sql($fc->tanggal->value()),
        );
        return $jdata;
    }

    public function pre_index()
    {
        if (!$this->is_post_ok) {
            return;
        }
        $fc = $this->fc;
        $last_id = 0;
        if ($fc->btn_simpan && $fc->btn_simpan->is_clicked()) {
            if (!$this->boleh_tambah && !$this->boleh_edit) {
                throw new Exception("Dilarang");
            }
            if (!$this->form_validate()) {
                return;
            }
            $jdata = $this->make_jdata();
            if (E_MODE_ADD == $this->emode) {
                $last_id = $this->tb_disetujui->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_disetujui->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_disetujui->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
