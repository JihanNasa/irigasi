<?php

class input_masa_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_masa;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Masa Tanam',
       'Tambah Masa Tanam',
       'Edit Masa Tanam',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTMASA . "/edit");

        include_once app_data_file("masa-tanam");
        $this->tb_masa = new DMasa();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_masa->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode && $this->gid <= GID_UPTD);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT && $this->gid <= GID_UPTD);

        $c->id_masa       = new CFormField('', $this->tb_masa->id);
        $c->id_irigasi    = new CFormField('Daerah Irigasi', $this->tb_masa->id_irigasi, 0, 0, null, $emode != E_MODE_ADD);
        $c->periode_tahun = new CFormField('Perode Tahun', $this->tb_masa->periode_tahun, 0, 4, '0000', $emode != E_MODE_ADD);
        $c->tanggal_awal_1  = new CFormField('Periode Tanam MT1', $this->tb_masa->tanggal_awal_1, 0, 10, 'dd/mm/yyyy');
        $c->tanggal_akhir_1 = new CFormField('', $this->tb_masa->tanggal_akhir_1, 0, 10, 'dd/mm/yyyy');
        $c->tanggal_awal_2  = new CFormField('Periode Tanam MT2', $this->tb_masa->tanggal_awal_2, 0, 10, 'dd/mm/yyyy');
        $c->tanggal_akhir_2 = new CFormField('', $this->tb_masa->tanggal_akhir_2, 0, 10, 'dd/mm/yyyy');
        $c->tanggal_awal_3  = new CFormField('Periode Tanam MT3', $this->tb_masa->tanggal_awal_3, 0, 10, 'dd/mm/yyyy');
        $c->tanggal_akhir_3 = new CFormField('Akhir Periode Tanam', $this->tb_masa->tanggal_akhir_3, 0, 10, 'dd/mm/yyyy');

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
        $tb->option_daerah_irigasi($c->id_irigasi);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid < GID_MANTRI);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->periode_tahun->chkAngka();
        $fc->tanggal_awal_1->chkTanggal();
        $fc->tanggal_akhir_1->chkTanggal();
        $fc->tanggal_awal_2->chkTanggal();
        $fc->tanggal_akhir_2->chkTanggal();
        $fc->tanggal_awal_3->chkTanggal();
        $fc->tanggal_akhir_3->chkTanggal();
        $fc->id_irigasi->chkAngka();
        if ($fc->is_ok()) {
            // cek tanggal
            $check = [
               $fc->tanggal_awal_1, $fc->tanggal_akhir_1,
               $fc->tanggal_awal_2, $fc->tanggal_akhir_2,
               $fc->tanggal_awal_3, $fc->tanggal_akhir_3,
            ];
            for ($i = 0; $i < 5; $i++) {
                if ($check[$i]->asTime() >= $check[$i + 1]->asTime()) {
                    $check[$i + 1]->error('Harus lebih');
                }
            }
        }
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_masa" => $fc->id_masa->asInt(),
           "periode_tahun" => $fc->periode_tahun->asInt(),
           "tanggal_awal_1" => $fc->tanggal_awal_1->asSqlDate(),
           "tanggal_akhir_1" => $fc->tanggal_akhir_1->asSqlDate(),
           "tanggal_awal_2" => $fc->tanggal_awal_2->asSqlDate(),
           "tanggal_akhir_2" => $fc->tanggal_akhir_2->asSqlDate(),
           "tanggal_awal_3" => $fc->tanggal_awal_3->asSqlDate(),
           "tanggal_akhir_3" => $fc->tanggal_akhir_3->asSqlDate(),
           "id_irigasi" => $fc->id_irigasi->asInt(),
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
                $last_id = $this->tb_masa->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_masa->put($jdata);
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_masa->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
