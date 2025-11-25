<?php

class input_pengukuran_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_pengukuran;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;

    public $userdata;
    public const titles = [
       'Daftar Pencatatan Debit Bangunan',
       'Tambah Pencatatan Debit Bangunan',
       'Edit Pencatatan Debit Bangunan',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTPENGUKURAN . "/edit");

        include_once app_data_file("pengukuran");
        $this->tb_pengukuran = new DPengukuran();

        $this->emode = $emode;

        $this->userdata = $this->ses->load_userdata(__CLASS__);
        $this->tb_pengukuran->id_bangunan = @$this->userdata['id_bangunan'];

        if ($this->gid == GID_MANTRI && $emode == E_MODE_ADD) {
            $this->tb_pengukuran->id_mantri = $this->uid;
        }
        $c = $this->fc = new CFormControl();

        $this->tb_pengukuran->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_pengukuran = new CFormField('', $this->tb_pengukuran->id);
        $c->id_bangunan   = new CFormField('Bangunan', $this->tb_pengukuran->id_bangunan);
        $c->tanggal       = new CFormField('Tanggal', $this->tb_pengukuran->tanggal);
        $c->status        = new CFormField('Status Pengukuran', $this->tb_pengukuran->id_status_pengukuran);
        $c->tinggi_air    = new CFormField('Tinggi Air', angka_id($this->tb_pengukuran->tinggi_air), 0, LENGTHINPUTANGKA);
        $c->debit         = new CFormField('Debit', angka_id($this->tb_pengukuran->debit), 0, LENGTHINPUTANGKA);
        $c->id_mantri  = new CFormField('Mantri / Juru', $this->tb_pengukuran->id_mantri, 0, 0, null, E_MODE_ADD != $emode || $this->gid == GID_MANTRI);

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
        $tb->option_mantri_juru($c->id_mantri);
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
        $fc->id_mantri->chkAngka();
        if ($fc->status->asInt() == 1) {
            $fc->tinggi_air->chkAngka();
            $fc->debit->chkAngka();
        }
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $stat = $fc->status->asInt();
        $jdata = array(
           "id_pengukuran" => $fc->id_pengukuran->asInt(),
           "id_bangunan" => $fc->id_bangunan->asInt(),
           "tanggal" => $fc->tanggal->asSqlDate(),
           "tinggi_air" => ($stat == 1 ? $fc->tinggi_air->asSqlFloat() : ($stat == 2 ? 0 : null)),
           "debit" => ($stat == 1 ? $fc->debit->asSqlFloat() : ($stat == 2 ? 0 : null)),
           "id_status_pengukuran" => $fc->status->asInt(),
           "tanggal_laporan" => periode_bulan_sql($fc->tanggal->value()),
           "id_mantri" => $fc->id_mantri->asInt(),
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
            //
            $this->userdata['id_bangunan'] = $jdata['id_bangunan'];
            $this->ses->save_userdata($this->userdata);
            //
            if (E_MODE_ADD == $this->emode) {
                $last_id = $this->tb_pengukuran->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_pengukuran->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_pengukuran->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
