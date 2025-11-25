<?php

class refs_saluran_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_saluran;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Saluran',
       'Tambah Saluran',
       'Edit Saluran',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSSALURAN . "/edit");

        include_once app_data_file("saluran");
        $this->tb_saluran = new DSaluran();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_saluran->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_saluran           = new CFormField('', $this->tb_saluran->id);
        $c->nama_saluran   = new CFormField('Nama', $this->tb_saluran->nama_saluran, 0, 70);
        $c->id_jenis_saluran    = new CFormField('Jenis Saluran', $this->tb_saluran->id_jenis_saluran);
        // $c->id_irigasi    = new CFormField('Daerah Irigasi', $this->tb_saluran->id_irigasi);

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
        $tb->option_jenis_saluran($c->id_jenis_saluran);
        // $tb->option_daerah_irigasi($c->id_irigasi);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->nama_saluran->chkStr();
        $fc->id_jenis_saluran->chkAngka();
        // $fc->id_irigasi->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_saluran" => $fc->id_saluran->asInt(),
           "nama_saluran" => $fc->nama_saluran->asStr(),
           "id_jenis_saluran" => $fc->id_jenis_saluran->asInt(),
           // "id_irigasi" => $fc->id_irigasi->asInt(),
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
                $last_id = $this->tb_saluran->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_saluran->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_saluran->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
