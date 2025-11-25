<?php

class refs_sumber_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_sumber;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Sumber',
       'Tambah Sumber',
       'Edit Sumber',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSSUMBER . "/edit");

        include_once app_data_file("sumber");
        $this->tb_sumber = new DSumber();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_sumber->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_sumber_air           = new CFormField('', $this->tb_sumber->id);
        $c->nama_sumber_air   = new CFormField('Nama', $this->tb_sumber->nama_sumber_air, 0, 70);
        $c->id_jenis_sumber_air    = new CFormField('Jenis', $this->tb_sumber->id_jenis_sumber_air);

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
        $tb->option_jenis_sumber_air($c->id_jenis_sumber_air);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->nama_sumber_air->chkStr();
        $fc->id_jenis_sumber_air->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_sumber_air" => $fc->id_sumber_air->asInt(),
           "nama_sumber_air" => $fc->nama_sumber_air->asStr(),
           "id_jenis_sumber_air" => $fc->id_jenis_sumber_air->asInt(),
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
                $last_id = $this->tb_sumber->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_sumber->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_sumber->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
