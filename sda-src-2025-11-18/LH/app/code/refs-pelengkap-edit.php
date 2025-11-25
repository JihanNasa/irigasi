<?php

class refs_pelengkap_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $ta_pelengkap;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Bangunan Pelengkap',
       'Tambah Bangunan Pelengkap',
       'Edit Bangunan Pelengkap',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSPELENGKAP . "/edit");

        include_once app_data_file("pelengkap");
        $this->ta_pelengkap = new DPelengkap();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->ta_pelengkap->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_pelengkap       = new CFormField('', $this->ta_pelengkap->id);
        $c->nomenklatur        = new CFormField('Nomenklatur', $this->ta_pelengkap->nomenklatur, 0, 50);
        $c->kondisi            = new CFormField('Kondisi', $this->ta_pelengkap->kondisi, 0, 50);
        $c->id_jenis_pelengkap = new CFormField('Jenis', $this->ta_pelengkap->id_jenis_pelengkap);
        $c->jenis_lainnya      = new CFormField('Jenis Lainnya', $this->ta_pelengkap->jenis_lainnya, 0, 50);
        $c->id_saluran         = new CFormField('Nama Saluran', $this->ta_pelengkap->id_saluran);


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
        $tb->option_saluran($c->id_saluran);
        $tb->option_jenis_pelengkap($c->id_jenis_pelengkap);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->nomenklatur->chkStr();
        $fc->kondisi->chkStr();
        $fc->id_jenis_pelengkap->chkAngka();
        if ($fc->id_jenis_pelengkap->asInt() == 16) {
            $fc->jenis_lainnya->chkStr();
        }
        $fc->id_saluran->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_pelengkap" => $fc->id_pelengkap->asInt(),
           "nomenklatur" => $fc->nomenklatur->asStr(),
           "kondisi" => $fc->kondisi->asStr(),
           "id_jenis_pelengkap" => $fc->id_jenis_pelengkap->asInt(),
           "jenis_lainnya" => ($fc->id_jenis_pelengkap->asInt() == 16 ? $fc->jenis_lainnya->asStr() : null),
           "id_saluran" => $fc->id_saluran->asInt(),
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
                $last_id = $this->ta_pelengkap->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->ta_pelengkap->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->ta_pelengkap->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }

}
