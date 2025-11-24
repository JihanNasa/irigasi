<?php

use claviska\SimpleImage;

class refs_irigasi_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_irigasi;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Daerah Irigasi',
       'Tambah Daerah Irigasi',
       'Edit Daerah Irigasi',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSIRIGASI . "/edit");

        include_once app_data_file("irigasi");
        $this->tb_irigasi = new DIrigasi();
        include_once app_plugin_file('simpleimage/SimpleImage.php');
        $this->image = new SimpleImage();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_irigasi->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_irigasi           = new CFormField('', $this->tb_irigasi->id);
        $c->nama_irigasi   = new CFormField('Nama', $this->tb_irigasi->nama_irigasi, 0, 70);
        $c->luas_potensial    = new CFormField('Luas Potensial', angka_id($this->tb_irigasi->luas_potensial), 0, LENGTHINPUTANGKA, null, true);
        $c->luas_fungsional    = new CFormField('Luas Fungsional', angka_id($this->tb_irigasi->luas_fungsional), 0, LENGTHINPUTANGKA, null, true);
        $c->id_ws         = new CFormField('Wilayah Sungai', $this->tb_irigasi->id_ws);
        $c->kode_di  = new CFormField('Kode Irigasi', $this->tb_irigasi->kode_di, 0, 50);
        $c->bangunan_picture = new CFormField('Photo');
        $c->skema_jaringan = new CFormField('Jaringan');
        $c->skema_bangunan = new CFormField('Bangunan');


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
        $tb->wsoption_wilayah_sungai($c->id_ws);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->nama_irigasi->chkStr();
        $fc->luas_potensial->chkAngka();
        $fc->luas_fungsional->chkAngka();
        $fc->kode_di->chkStr();
        $fc->id_ws->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_irigasi" => $fc->id_irigasi->asInt(),
           "nama_irigasi" => $fc->nama_irigasi->asStr(),
           "luas_potensial" => $fc->luas_potensial->isEmpty() ? '0' : $fc->luas_potensial->asSqlFloat(),
           "luas_fungsional" => $fc->luas_potensial->isEmpty() ? '0' : $fc->luas_fungsional->asSqlFloat(),
           "kode_di" => $fc->kode_di->asStr(),
           "id_ws" => $fc->id_ws->asInt(),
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
                $last_id = $this->tb_irigasi->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_irigasi->put($jdata);
            }
            if ($last_id) {
                $this->save_picture($last_id);
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_irigasi->del();
            $this->delete_picture();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }

    private function save_picture_poto($id, $fe, $klas)
    {
        $tempfile = $fe->moveUploadedFile(DIrigasi::IMG_DIR, $id);
        if (!$tempfile) {
            return;
        }
        $ext = pathinfo($tempfile, PATHINFO_EXTENSION);
        $filenew = $this->tb_irigasi->img_full_save_path($id, $klas);
        @unlink(ROOT_DIR.$filenew);
        $filenew = substr($filenew, 0, strlen($filenew)-3);
        if ($ext == DIrigasi::IMG_PDF) {
            $filenew .= DIrigasi::IMG_PDF;
            rename(ROOT_DIR.$tempfile, ROOT_DIR.$filenew);
            return;
        }
        $filenew .= DIrigasi::IMG_EXT;
        // create thumb picture
        $this->image->fromFile(ROOT_DIR . $tempfile)
        ->autoOrient();
        $aspect = $this->image->getAspectRatio();
        $this->image->resize(($aspect > 1.0 ? 1200 : null), ($aspect > 1.0 ? null : 1200))
        ->toFile(ROOT_DIR . $filenew, DUser::IMG_TYPE);
        // $this->image->resize(($aspect > 1.0 ? 60 : null), ($aspect > 1.0 ? null : 60))
        //    ->toFile(ROOT_DIR . $this->tb_bangunan->img_profile_path($id), DUser::IMG_TYPE);
        unlink(ROOT_DIR . $tempfile);
    }
   
    private function save_picture($id)
    {
        $c = $this->fc;
        $this->save_picture_poto($id, $c->bangunan_picture, null);
        $this->save_picture_poto($id, $c->skema_jaringan, 'jaring');
        $this->save_picture_poto($id, $c->skema_bangunan, 'bangun');
    }

    private function delete_picture()
    {
        @unlink(ROOT_DIR . $this->tb_irigasi->img_full_path());
        @unlink(ROOT_DIR . $this->tb_irigasi->img_full_path(null, 'jaring'));
        @unlink(ROOT_DIR . $this->tb_irigasi->img_full_path(null, 'bangun'));
        // @unlink(ROOT_DIR . $this->tb_bangunan->img_profile_path());
    }

}
