<?php

class admin_tugas_user_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;
    public $pr_user;
    public $pr_tugas;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public $boleh_set_password;
    public const titles = [
       'Daftar Assignment',
       'Tambah Assignment',
       'Edit Assignment',
    ];



    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_TUGAS . "/edit");

        include_once app_data_file("user");
        $this->pr_user = new DUser();
        $this->pr_user->id = $_GET['id_user'];
        $this->title .= ": " . $this->pr_user->member_name;
        include_once app_data_file("tugas");
        $this->pr_tugas = new DTugas($this->pr_user->id);

        $this->emode = $emode;
        $c = $this->fc = new CFormControl();

        $this->pr_tugas->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = ($this->pr_user->id != $this->uid && $this->pr_user->id != 0) || (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT && $this->boleh_tambah);


        $c->id_user       = new CFormField('', $this->pr_tugas->id_user);
        $c->tugas_note    = new CFormField('Tugas', $this->pr_tugas->tugas_note, 0, 0, '(Max. 255 chars)');
        $c->tugas_mulai   = new CFormField('Tanggal Mulai', $this->pr_tugas->tugas_mulai, 0, 0, 'dd/mm/yyyy');
        $c->tugas_selesai = new CFormField('Tanggal Berakhir', $this->pr_tugas->tugas_selesai, 0, 0, 'dd/mm/yyyy');
        $c->id_pimpinan_user = new CFormField('Pemberi Tugas', $this->pr_tugas->id_pimpinan_user);

        // if ($this->boleh_hapus_data) {
        //    $c->check_hapus = new CFormField("setuju hapus");
        //    $c->btn_hapus = new CFormField("Hapus");
        // }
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
        $tb->option_pimpinan_user($c->id_pimpinan_user);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid < GID_MANTRI) && ($this->gid < $this->pr_user->id_group) && (E_MODE_ADD == $this->emode ? true : $this->pr_tugas->id_user == $this->pr_user->id);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->tugas_note->chkStr();
        $fc->id_pimpinan_user->asInt();
        $fc->tugas_mulai->chkTanggal();
        $fc->tugas_selesai->chkTanggal();
        if ($fc->tugas_mulai->asTime() > $fc->tugas_selesai->asTime()) {
            $fc->tugas_selesai->error("Harus lebih dari Mulai");
        }
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_tugas" => $this->pr_tugas->id,
           "id_user" => $this->pr_user->id,
           "tugas_note" => $fc->tugas_note->asStr(),
           "tugas_mulai" => $fc->tugas_mulai->asSqlDate(),
           "tugas_selesai" => $fc->tugas_selesai->asSqlDate(),
           "id_pimpinan_user" => $fc->id_pimpinan_user->asInt(),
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
                $last_id = $this->pr_tugas->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->pr_tugas->put($jdata);
            }
            // $this->save_picture($last_id);
            $this->pr_user->update_tugas();
            $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->pr_tugas->del();
            // $this->delete_picture();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    // private function save_picture($id)
    // {
    //    $c = $this->fc;
    //    $tempfile = $c->member_picture->moveUploadedFile(DUser::IMG_DIR, $id);
    //    if ($tempfile) {
    //       // create thumb picture
    //       $this->image->fromFile(ROOT_DIR . $tempfile)
    //          ->autoOrient();
    //       $aspect = $this->image->getAspectRatio();
    //       $this->image->resize(($aspect > 1.0 ? 1200 : null), ($aspect > 1.0 ? null : 1200))
    //          ->toFile(ROOT_DIR . $this->pr_user->img_full_path($id), DUser::IMG_TYPE);
    //       $this->image->resize(($aspect > 1.0 ? 60 : null), ($aspect > 1.0 ? null : 60))
    //          ->toFile(ROOT_DIR . $this->pr_user->img_profile_path($id), DUser::IMG_TYPE);
    //       unlink(ROOT_DIR . $tempfile);
    //    }
    // }

    //    private function delete_picture()
    //    {
    //       @unlink(ROOT_DIR . $this->pr_user->img_full_path());
    //       @unlink(ROOT_DIR . $this->pr_user->img_profile_path());
    //    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
