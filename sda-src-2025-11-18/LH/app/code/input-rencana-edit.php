<?php

class input_rencana_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $row;
    public $image;
    public $tb_rencana;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Rencana Tanam',
       'Tambah Rencana Tanam',
       'Edit Rencana Tanam',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTRENCANA . "/edit");

        include_once app_data_file("rencana");
        $this->tb_rencana = new DRencana();

        $this->emode = $emode;

        if ($this->gid == GID_MANTRI && $emode == E_MODE_ADD) {
            $this->tb_rencana->id_mantri = $this->uid;
        }
        $c = $this->fc = new CFormControl();

        $this->tb_rencana->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_rencana  = new CFormField('', $this->tb_rencana->id);
        $c->tanggal = new CFormField('Tanggal', $this->tb_rencana->tanggal);
        $c->faktor_tersier    = new CFormField('Faktor Tersier', angka_id($this->tb_rencana->faktor_tersier));
        $c->id_bangunan = new CFormField('Bangunan', $this->tb_rencana->id_bangunan, 0, 0, null, $emode != E_MODE_ADD);
        $c->id_mantri  = new CFormField('Mantri / Juru', $this->tb_rencana->id_mantri, 0, 0, null, E_MODE_ADD != $emode || $this->gid == GID_MANTRI);

        if ($emode == E_MODE_EDIT) {
            $row = $this->tb_rencana->get_rencana_i();
            $row->seek(0);
            while (($r = $row->fetchRow()) != null) {
                $c->add_control("luas_".$r[0], new CFormField($r[1], angka_id($r[2]), 0, LENGTHINPUTANGKA));
                $c->add_control("tanam_".$r[0], new CFormField($r[1], angka_id($r[3]), 0, LENGTHINPUTANGKA));
                $c->add_control("banjir_".$r[0], new CFormField($r[1], angka_id($r[4]), 0, LENGTHINPUTANGKA));
                $c->add_control("kering_".$r[0], new CFormField($r[1], angka_id($r[5]), 0, LENGTHINPUTANGKA));
            }
            $this->row = $row;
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
        // $tb->option_masa_tanam($c->id_masa);
        $tb->option_bangunan($c->id_bangunan);
        $tb->option_mantri_juru($c->id_mantri);
        if ($emode == E_MODE_EDIT) {
            $row = $this->row;
            $row->seek(0);
            while (($r = $row->fetchRow()) != null) {
                $tb->option_tanam($c->get_control("tanam_".$r[0]));
            }
        }

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_MANTRI);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->tanggal->chkTanggal();
        // $fc->id_masa->chkAngka();
        $fc->id_bangunan->chkAngka();
        $fc->id_mantri->chkAngka();
        $fc->faktor_tersier->chkAngka();
        if ($this->emode == E_MODE_EDIT) {
            $row = $this->row;
            $row->seek(0);
            while (($r = $row->fetchRow()) != null) {
                $fc->get_control('luas_'.$r[0])->chkAngka();
                $fc->get_control('tanam_'.$r[0])->chkAngka();
                $fc->get_control('banjir_'.$r[0])->chkAngka();
                $fc->get_control('kering_'.$r[0])->chkAngka();
            }
        }

        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_rencana" => $fc->id_rencana->asInt(),
           "faktor_tersier" => $fc->faktor_tersier->asSqlFloat(),
           "id_bangunan" => $fc->id_bangunan->asInt(),
           "id_mantri" => $fc->id_mantri->asInt(),
           "tanggal" => $fc->tanggal->asSqlDate(),
           "tanggal_laporan" => periode_bulan_sql($fc->tanggal->value()),
        );
        if ($this->emode == E_MODE_EDIT) {
            $item = array();
            $row = $this->row;
            $row->seek(0);
            while (($r = $row->fetchRow()) != null) {
                $item[] = [$r[0], $fc->get_control("luas_".$r[0])->asSqlFloat(), $fc->get_control("tanam_".$r[0])->asInt(), $fc->get_control("banjir_".$r[0])->asSqlFloat(), $fc->get_control("kering_".$r[0])->asSqlFloat()];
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
                $last_id = $this->tb_rencana->add($jdata);
                if ($last_id) {
                    $this->ses->exitMsg("../edit/?id=".$last_id."&".last_url(), "Data sudah disimpan.");
                }
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_rencana->put($jdata);
                if ($last_id) {
                    $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
                }
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_rencana->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
