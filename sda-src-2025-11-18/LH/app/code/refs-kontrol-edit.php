 <?php

use claviska\SimpleImage;

class refs_kontrol_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $image;
    public $tb_bangunan;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Bangunan Pengatur',
       'Tambah Bangunan Pengatur',
       'Edit Bangunan Pengatur',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_REFSKONTROL . "/edit");

        include_once app_data_file("bangunan");
        $this->tb_bangunan = new DBangunan();
        include_once app_plugin_file('simpleimage/SimpleImage.php');
        $this->image = new SimpleImage();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_bangunan->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_bangunan       = new CFormField('', $this->tb_bangunan->id);
        $c->nama_bangunan     = new CFormField('Nama', $this->tb_bangunan->nama_bangunan, 0, 70);
        $c->nomenklatur       = new CFormField('Nomenklatur', $this->tb_bangunan->nomenklatur, 0, 50);
        $c->jumlah_pintu      = new CFormField('Jumlah Pintu', $this->tb_bangunan->jumlah_pintu);
        $c->kondisi           = new CFormField('Kondisi', $this->tb_bangunan->kondisi, 0, 70);
        $c->desa         = new CFormField('Desa', $this->tb_bangunan->id_desa);
        $c->id_irigasi        = new CFormField('Daerah Irigasi', $this->tb_bangunan->id_irigasi);
        $c->id_saluran        = new CFormField('Nama Saluran', $this->tb_bangunan->id_saluran);
        $c->id_jenis_bangunan = new CFormField('Jenis Bangunan', $this->tb_bangunan->id_jenis_bangunan);
        $c->id_bangunan_rel   = new CFormField('Bangunan Relasi', $this->tb_bangunan->id_bangunan_rel);
        $c->bangunan_picture  = new CFormField('Photo');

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
        $tb->option_saluran($c->id_saluran);
        $tb->option_desa($c->desa);
        $tb->option_bangunan($c->id_bangunan_rel);
        $tb->option_jenis_bangunan($c->id_jenis_bangunan);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->nama_bangunan->chkStr();
        $fc->nomenklatur->chkStr();
        $fc->kondisi->chkStr();
        $fc->desa->chkAngka();
        $fc->id_saluran->chkAngka();
        $fc->id_irigasi->chkAngka();
        $fc->id_jenis_bangunan->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_bangunan" => $fc->id_bangunan->asInt(),
           "id_jenis_bangunan" => $fc->id_jenis_bangunan->asInt(),
           "nomenklatur" => $fc->nomenklatur->asStr(),
           "nama_bangunan" => $fc->nama_bangunan->asStr(),
           "jumlah_pintu" => $fc->jumlah_pintu->asInt(),
           "kondisi" => $fc->kondisi->asStr(),
           "id_desa" => $fc->desa->asInt(),
           "id_saluran" => $fc->id_saluran->asInt(),
           "id_irigasi" => $fc->id_irigasi->asInt(),
           "id_bangunan_rel" => $fc->id_bangunan_rel->asStr(),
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
                $last_id = $this->tb_bangunan->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_bangunan->put($jdata);
            }
            if ($last_id) {
                $this->save_picture($last_id);
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_bangunan->del();
            $this->delete_picture();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    private function save_picture($id)
    {
        $c = $this->fc;
        $tempfile = $c->bangunan_picture->moveUploadedFile(DBangunan::IMG_DIR, $id);
        if ($tempfile) {
            // create thumb picture
            $this->image->fromFile(ROOT_DIR . $tempfile)
               ->autoOrient();
            $aspect = $this->image->getAspectRatio();
            $filenew = $this->tb_bangunan->img_full_save_path($id);
            $this->image->resize(($aspect > 1.0 ? 1200 : null), ($aspect > 1.0 ? null : 1200))
               ->toFile(ROOT_DIR . $filenew, DUser::IMG_TYPE);
            // $this->image->resize(($aspect > 1.0 ? 60 : null), ($aspect > 1.0 ? null : 60))
            //    ->toFile(ROOT_DIR . $this->tb_bangunan->img_profile_path($id), DUser::IMG_TYPE);
            unlink(ROOT_DIR . $tempfile);
        }
    }

    private function delete_picture()
    {
        @unlink(ROOT_DIR . $this->tb_bangunan->img_full_path());
        // @unlink(ROOT_DIR . $this->tb_bangunan->img_profile_path());
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
