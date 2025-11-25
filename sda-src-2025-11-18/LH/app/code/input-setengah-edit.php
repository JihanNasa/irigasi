<?php

class input_setengah_edit extends CHtmlCode
{
    private $fc;
    public $nspc;
    public $res;
    public $seqno;
    public $emode;

    public $row;
    public $image;
    public $tb_setengah;
    public $boleh_hapus_data;
    public $boleh_edit;
    public $boleh_tambah;
    public const titles = [
       'Daftar Penetapan Pemberian Air',
       'Tambah Penetapan Pemberian Air',
       'Edit Penetapan Pemberian Air',
    ];

    public function __construct($emode = E_MODE_EDIT)
    {
        parent::__construct(self::titles[$emode], AP_INPUTSETENGAH . "/edit");

        include_once app_data_file("setengah");
        $this->tb_setengah = new DSetengah();

        $this->emode = $emode;

        if ($this->gid == GID_MANTRI && $emode == E_MODE_ADD) {
            $this->tb_setengah->id_mantri = $this->uid;
        }
        $c = $this->fc = new CFormControl();

        $this->tb_setengah->id = (E_MODE_ADD == $emode ? 0 : $_GET['id']);

        $this->boleh_tambah = (E_MODE_ADD == $emode);
        $this->boleh_hapus_data = $this->boleh_edit = ($emode == E_MODE_EDIT);

        $c->id_setengah       = new CFormField('', $this->tb_setengah->id);
        $c->id_bangunan       = new CFormField('Bangunan', $this->tb_setengah->id_bangunan);
        $c->tanggal           = new CFormField('Tanggal', $this->tb_setengah->tanggal);
        $c->luas_sawah        = new CFormField('Luas Sawah Irigasi', angka_id2($this->tb_setengah->luas_sawah), 0, LENGTHINPUTANGKA, null, true);
        $c->q_rata            = new CFormField('Q Rata', angka_id($this->tb_setengah->q_rata), 0, LENGTHINPUTANGKA);
        $c->q_akhir           = new CFormField('Q Akhir', angka_id($this->tb_setengah->q_akhir), 0, LENGTHINPUTANGKA);
        $c->usulan_luas_tanam = new CFormField('Usulan Luas Tanam', angka_id2($this->tb_setengah->usulan_luas_tanam), 0, LENGTHINPUTANGKA, null, true);
        $c->q_pintu_tersier   = new CFormField('Q Air Pintu Tersier', angka_id2($this->tb_setengah->q_pintu_tersier), 0, LENGTHINPUTANGKA, null, true);
        $c->q_lain            = new CFormField('Q Keperluan Lain', angka_id2($this->tb_setengah->q_lain), 0, LENGTHINPUTANGKA, null, true);
        $c->q_hilang          = new CFormField('Q Hilang Sal Induk', angka_id($this->tb_setengah->q_hilang), 0, LENGTHINPUTANGKA);
        $c->q_suplesi         = new CFormField('Q Suplesi', angka_id($this->tb_setengah->q_suplesi), 0, LENGTHINPUTANGKA);
        $c->q_bang_bagi       = new CFormField('Q Bang Bagi', angka_id2($this->tb_setengah->q_bang_bagi), 0, LENGTHINPUTANGKA, null, true);
        $c->q_diberikan       = new CFormField('Q Diberikan', angka_id2($this->tb_setengah->q_diberikan), 0, LENGTHINPUTANGKA, null, true);
        $c->id_mantri  = new CFormField('Mantri / Juru', $this->tb_setengah->id_mantri, 0, 0, null, E_MODE_ADD != $emode || $this->gid == GID_MANTRI);

        // if ($emode == E_MODE_EDIT) {
        //    $row = $this->tb_setengah->get_setengah_i();
        //    while (($r = $row->fetchRow()) != null) {
        //       $c->add_control("luas_".$r[0], new CFormField($r[1], angka_id($r[2]), 0,LENGTHINPUTANGKA));
        //       $c->add_control("usul_".$r[0], new CFormField($r[1], angka_id($r[3]), 0,LENGTHINPUTANGKA));
        //    }
        //    $this->row = $row;
        //    $row->seek(0);
        // }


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
        $fc->luas_sawah->chkAngka();
        $fc->q_rata->chkAngka();
        $fc->q_akhir->chkAngka();
        $fc->usulan_luas_tanam->chkAngka();
        // $fc->q_pintu_tersier->chkAngka();
        $fc->q_lain->chkAngka();
        $fc->q_hilang->chkAngka();
        $fc->q_suplesi->chkAngka();
        $fc->id_mantri->chkAngka();
        return $fc->is_ok();
    }

    private function make_jdata()
    {
        $fc = $this->fc;
        $jdata = array(
           "id_setengah" => $fc->id_setengah->asInt(),
           "id_bangunan" => $fc->id_bangunan->asInt(),
           "tanggal" => $fc->tanggal->asSqlDate(),
           "tanggal_laporan" => periode_bulan_sql($fc->tanggal->value()),
           "luas_sawah" => $fc->luas_sawah->asSqlFloat(),
           "q_rata" => $fc->q_rata->asSqlFloat(),
           "q_akhir" => $fc->q_akhir->asSqlFloat(),
           "usulan_luas_tanam" => $fc->usulan_luas_tanam->asSqlFloat(),
           "q_lain" => $fc->q_lain->asSqlFloat(),
           "q_hilang" => $fc->q_hilang->asSqlFloat(),
           "q_suplesi" => $fc->q_suplesi->asSqlFloat(),
           "q_pintu_tersier" => $fc->q_pintu_tersier->asSqlFloat(),
           "q_bang_bagi" => $fc->q_bang_bagi->asSqlFloat(),
           "q_diberikan" => $fc->q_diberikan->asSqlFloat(),
           "id_mantri" => $fc->id_mantri->asInt(),
        );
        // if ($this->emode == E_MODE_EDIT) {
        //    $item = array();
        //    $row = $this->row;
        //    $row->seek(0);
        //    while (($r = $row->fetchRow()) != null) {
        //       $item[] = [$r[0], $fc->get_control("luas_".$r[0])->asSqlFloat(), $fc->get_control("usul_".$r[0])->asSqlFloat()];
        //    }
        //    $jdata['item'] = $item;
        // }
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
                $last_id = $this->tb_setengah->add($jdata);
                if ($last_id) {
                    $this->ses->exitMsg("../edit/?id=".$last_id."&".last_url(), "Data sudah disimpan.");
                }
            } elseif (E_MODE_EDIT == $this->emode) {
                $last_id = $this->tb_setengah->put($jdata);
                if ($last_id) {
                    $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
                }
            }
            if ($last_id) {
                $this->ses->exitMsg(last_url_link(), "Data sudah disimpan.");
            }
        }
        if ($fc->btn_hapus && $fc->btn_hapus->is_clicked()) {
            $this->tb_setengah->del();
            $this->ses->exitMsg(last_url_link(), "Data sudah dihapus.");
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}

/*
         <?php if ($this->emode == E_MODE_EDIT) { ?>

            <div class="col-md-6">


               <div class="card card-outline card-primary">

                  <div class="card-header">
                     <div class="row">
                        <div class="col-md-4">
                           <h3 class="card-title">
                              Kode Petak
                           </h3>
                        </div>
                        <div class="col-3">
                           <h3 class="card-title">
                              Luas Sawah
                           </h3>
                        </div>
                        <div class="col-5">
                           <h3 class="card-title">
                              Usulan Luas Tanam
                           </h3>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">

                     <?php while (($r = $this->row->fetchRow()) != null) { ?>
                        <div class="form-group row">
                           <?php $fe = $fc->get_control("luas_" . $r[0]) ?>
                           <?= $fe->label('col-sm-4 col-form-label') ?>
                           <div class="col-sm-3">
                              <input <?= $fe->text() ?> class="form-control lh-input-luas">
                              <?= $fe->error() ?>
                           </div>
                           <?php $fe = $fc->get_control("usul_" . $r[0]) ?>
                           <div class="col-sm-3">
                              <input <?= $fe->text() ?> class="form-control lh-input-luas">
                              <?= $fe->error() ?>
                           </div>
                        </div>
                     <?php } ?>

                  </div>
               </div>

            </div>

         <?php } ?>
*/
