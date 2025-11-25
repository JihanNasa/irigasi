<?php

use claviska\SimpleImage;

define('E_MODE_PROFILE', 3);

class admin_user_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;
    public $pr_user;
    public $etype;
    public $image;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public $profile;
    public $tb_ws;
    public const titles = [
       'Daftar User',
       'Tambah User',
       'Edit User',
       'Profile'
    ];
    public const label = [
       '',
       '(sama dengan ID)',
       '(not changed)',
       '',
    ];



    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_USER . "/edit");

        include_once app_data_file("user");
        $this->pr_user = new DUser();
        include_once app_data_file("ws");
        $this->tb_ws = new DWilayahSungai();
        include_once app_plugin_file('simpleimage/SimpleImage.php');
        $this->image = new SimpleImage();

        $this->emode = $emode;
        $c = $this->fc = new CFormControl();

        $this->pr_user->id = (E_MODE_ADD == $emode ? 0 : (E_MODE_PROFILE == $emode ? $this->uid : $_GET['id']));

        $p = $this->profile = (E_MODE_PROFILE == $emode);

        if ($p) {
            $this->boleh_hapus_data = $this->boleh_tambah = false;
            $this->boleh_edit = true;
        } else {
            $this->boleh_tambah = ($this->pr_user->id != $this->uid && $this->pr_user->id != 0) || (E_MODE_ADD == $emode);
            $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT && $this->boleh_tambah);
        }


        $c->id_user       = new CFormField('', $this->pr_user->id);
        $c->user_name     = new CFormField('ID', $this->pr_user->user_name, 0, 12);
        $c->id_group      = new CFormField('Group', $this->pr_user->id_group, 0, 0, null, $p, $p, $this->pr_user->getOpsiGroup($this->pr_user->id == $this->ses->get_uid()));
        $c->id_ws         = new CFormField('Wilayah Sungai', $this->pr_user->id_ws, 0, 0, null, $p, $p, $this->tb_ws->getOpsiWilayah());
        $c->user_password = new CFormField(($p ? "Lama" : "Password"), null, 0, 12, self::label[$emode]);
        $c->password_baru = new CFormField('Baru', null, 0, 12, '(not changed)');
        $c->password_ulang = new CFormField('Ulang', null, 0, 12, '(not changed)');
        $c->member_name   = new CFormField('Nama', $this->pr_user->member_name, 0, 70);
        $c->member_jabatan = new CFormField('Jabatan', $this->pr_user->member_jabatan, 0, 70);
        $c->user_active   = new CFormField('Aktif', (E_MODE_ADD == $emode || $this->pr_user->user_active ? true : false), 0, 0, null, $p, $p);
        $c->member_picture = new CFormField('Photo');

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
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_SUPER);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->user_name->chkStr();
        $fc->id_group->chkAngka();
        $fc->member_name->chkStr();
        $fc->member_jabatan->chkStr();
        if ($fc->id_group->asInt() == 4) {
            $fc->id_ws->chkAngka();
        }
        if ($this->profile) {
            $fc->user_password->chkStr();
            if ($fc->password_baru->asStr() != $fc->password_ulang->asStr()) {
                $fc->password_ulang->error("Password baru/ulang harus sama.");
            }
        }
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_user" => $fc->id_user->asInt(),
           "id_group" => $fc->id_group->asInt(),
           "user_name" => $fc->user_name->asStr(),
           "password_baru" => $fc->password_baru->asStr(),
           "member_name" => $fc->member_name->asStr(),
           "member_jabatan" => $fc->member_jabatan->asStr(),
           "user_active" => $fc->user_active->asBoolInt(),
           "user_password" => $fc->user_password->asStr(),
           "id_ws" => ($fc->id_group->asInt() == 4 ? $fc->id_ws->asInt() : null)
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
                $last_id = $this->pr_user->add($jdata);
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->pr_user->put($jdata);
            } elseif ($this->profile) {
                $last_id = $this->uid;
                $affected = $this->pr_user->profile($jdata);
                if ($affected == 0) {
                    $this->ses->exitErr(last_url_link(), "Data gagal disimpan.");
                    return;
                }
            }
            if ($last_id) {
                $this->save_picture($last_id);
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->pr_user->del();
            $this->delete_picture();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    private function save_picture($id)
    {
        $c = $this->fc;
        $tempfile = $c->member_picture->moveUploadedFile(DUser::IMG_DIR, $id);
        if ($tempfile) {
            // create thumb picture
            $this->image->fromFile(ROOT_DIR . $tempfile)
               ->autoOrient();
            $aspect = $this->image->getAspectRatio();
            $this->image->resize(($aspect > 1.0 ? 1200 : null), ($aspect > 1.0 ? null : 1200))
               ->toFile(ROOT_DIR . $this->pr_user->img_full_path($id), DUser::IMG_TYPE);
            $this->image->resize(($aspect > 1.0 ? 60 : null), ($aspect > 1.0 ? null : 60))
               ->toFile(ROOT_DIR . $this->pr_user->img_profile_path($id), DUser::IMG_TYPE);
            unlink(ROOT_DIR . $tempfile);
        }
    }

    private function delete_picture()
    {
        @unlink(ROOT_DIR . $this->pr_user->img_full_path());
        @unlink(ROOT_DIR . $this->pr_user->img_profile_path());
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
