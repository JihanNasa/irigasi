<?php

class report_sembilan extends CHtmlCode
{
    private $fc;
    public $res;
    public $seqno;
    public $debit_selection;

    public $tb_report;
    public const title = "Laporan Blanko O9";

    public function __construct()
    {
        parent::__construct(self::title, AP_REPORTO9);

        include_once app_data_file("report-sembilan");
        $this->tb_report = new DReportSembilan();
        // include_once app_data_file("hitung");
        // $tb = new DHitung();


        $c = $this->fc = new CFormControl();

        $c->id_report  = new CFormField('', $this->tb_report->id_report);
        $c->id_irigasi = new CFormField('Daerah Irigasi', $this->tb_report->id_irigasi);
        // $c->id_mantri  = new CFormField('Mantri / Juru', $this->tb_report->id_mantri);
        $c->tanggal    = new CFormField('Tanggal', $this->tb_report->tanggal);
        $c->q_debit    = new CFormField('Debit 8-O', $this->tb_report->q_debit);

        if (is_last_url()) {
            $c->btn_tutup = new CFormField("Tutup");
        }
        $c->btn_simpan = new CFormField("Generate");

        if ($this->ses->is_post()) {
            $c->update();
        }
        include_once app_data_file("select-options");
        $tb = new DSelectOptions();
        $tb->option_daerah_irigasi($c->id_irigasi);
        // $tb->option_mantri_juru($c->id_mantri);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_irigasi->chkAngka();
        // $fc->id_mantri->chkAngka();
        $fc->tanggal->chkTanggal();
        $fc->q_debit->chkAngka();
        return $fc->is_ok();
    }

    public function pre_index()
    {
        if (!$this->is_post_ok) {
            return;
        }
        $fc = $this->fc;
        if ($fc->btn_simpan && $fc->btn_simpan->is_clicked()) {
            if (!$this->form_validate()) {
                return;
            }
            $this->tb_report->id_irigasi = $fc->id_irigasi->asInt();
            // $this->tb_report->id_mantri    = $fc->id_mantri->asInt();
            $this->tb_report->tanggal    = $fc->tanggal->asStr();
            $this->tb_report->q_debit    = $fc->q_debit->asStr();
            if (!$this->tb_report->generate_report()) {
                $this->ses->msgErr("Tak ada data!");
            }
            // $this->ses->exitMsg(last_url_link());
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
