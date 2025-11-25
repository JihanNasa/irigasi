<?php

class report_lima extends CHtmlCode
{
    private $fc;
    public $res;
    public $seqno;

    public $tb_report;
    public const title = "Laporan Blanko O5";

    public function __construct()
    {
        parent::__construct(self::title, AP_REPORTO5);

        include_once app_data_file("report-lima");
        $this->tb_report = new DReportLima();

        $c = $this->fc = new CFormControl();

        $c->id_report  = new CFormField('', $this->tb_report->id_report);
        $c->id_irigasi = new CFormField('Daerah Irigasi', $this->tb_report->id_irigasi);
        // $c->id_masa    = new CFormField('Masa Tanam', $this->tb_report->id_masa);
        $c->tanggal    = new CFormField('Tanggal', $this->tb_report->tanggal);
        // $c->satu_periode_mt = new CFormField('Proses Hitung', 0);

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
        // $tb->option_masa_tanam($c->id_masa);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_irigasi->chkAngka();
        // $fc->id_masa->chkAngka();
        $fc->tanggal->chkTanggal();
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
            // $this->tb_report->id_masa    = $fc->id_masa->asInt();
            $this->tb_report->tanggal    = $fc->tanggal->asStr();
            // $this->tb_report->satu_periode_mt = $fc->satu_periode_mt->asInt();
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
