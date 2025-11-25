<?php

class input_faktor_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $row;
    public $image;
    public $tb_faktor;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Koefisien Kebutuhan Air',
       'Tambah Koefisien Kebutuhan Air',
       'Edit Koefisien Kebutuhan Air',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTFAKTOR . "/edit");

        include_once app_data_file("faktor");
        $this->tb_faktor = new DFaktor();

        $this->emode = $emode;

        $c = $this->fc = new CFormControl();

        $this->tb_faktor->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_faktor  = new CFormField('', $this->tb_faktor->id);
        $c->id_masa    = new CFormField('Masa Tanam', $this->tb_faktor->id_masa);
        $c->id_irigasi = new CFormField('Daerah Irigasi', $this->tb_faktor->id_irigasi);

        if ($emode == E_MODE_EDIT) {
            $row = $this->tb_faktor->get_faktor_i();
            while (($r = $row->fetchRow()) != null) {
                $c->add_control("satuan_".$r[0], new CFormField($r[1], angka_id($r[2]), 0, LENGTHINPUTANGKA, null, $r[3] >= 6));
            }
            $this->row = $row;
            $row->seek(0);
        }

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
        $tb->option_masa_tanam($c->id_masa);
        $tb->option_daerah_irigasi($c->id_irigasi);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_MANTRI);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_masa->chkAngka();
        $fc->id_irigasi->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_faktor" => $fc->id_faktor->asInt(),
           "id_masa" => $fc->id_masa->asInt(),
           "id_irigasi" => $fc->id_irigasi->asInt(),
        );
        if ($this->emode == E_MODE_EDIT) {
            $item = array();
            $row = $this->row;
            $row->seek(0);
            while (($r = $row->fetchRow()) != null) {
                $item[] = [$r[0], $fc->get_control("satuan_".$r[0])->asSqlFloat()];
            }
            $jdata['item'] = $item;
        }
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
                $last_id = $this->tb_faktor->add($jdata);
                if ($last_id !== false) {
                    $this->ses->exitMsg("../edit/?id=".$last_id."&".last_url(), "Data sudah disimpan.");
                }
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_faktor->put($jdata);
                if ($last_id !== false) {
                    $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
                }
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_faktor->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
