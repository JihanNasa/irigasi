<?php

class refs_petak_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $tb_petak;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Petak Tersier',
       'Tambah Petak Tersier',
       'Edit Petak Tersier',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSPETAK . "/edit");

        include_once app_data_file("petak");
        $this->tb_petak = new DPetak();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_petak->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_petak           = new CFormField('', $this->tb_petak->id);
        $c->kode_petak   = new CFormField('Kode Petak', $this->tb_petak->kode_petak, 0, 70);
        $c->luas_tanah    = new CFormField('Luas Fungsional', angka_id($this->tb_petak->luas_tanah), 0, LENGTHINPUTANGKA);
        $c->luas_potensial    = new CFormField('Luas Potensial', angka_id($this->tb_petak->luas_potensial), 0, LENGTHINPUTANGKA);
        $c->id_bangunan_sadap         = new CFormField('Bangunan', $this->tb_petak->id_bangunan, 0, 0, null, E_MODE_EDIT == $emode);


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
        $tb->option_bangunan($c->id_bangunan_sadap);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->kode_petak->chkStr();
        $fc->luas_tanah->chkAngka();
        $fc->luas_potensial->chkAngka();
        $fc->id_bangunan_sadap->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_petak" => $fc->id_petak->asInt(),
           "kode_petak" => $fc->kode_petak->asStr(),
           "luas_tanah" => $fc->luas_tanah->asSqlFloat(),
           "luas_potensial" => $fc->luas_potensial->asSqlFloat(),
           "id_bangunan" => $fc->id_bangunan_sadap->asInt(),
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
                $last_id = $this->tb_petak->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_petak->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_petak->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }

}
