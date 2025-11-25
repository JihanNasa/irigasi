<?php

class report_duabelas extends CHtmlCode
{
    private $fc;
    public $res;
    public $seqno;

    public $tb_report;
    public const title = "Laporan Blanko O12";

    public function __construct()
    {
        parent::__construct(self::title, AP_REPORTO5);

        include_once app_data_file("report-duabelas");
        $this->tb_report = new DReportDuaBelas();

        $c = $this->fc = new CFormControl();

        $c->id_report  = new CFormField('', $this->tb_report->id_report);
        $c->masa_tahun    = new CFormField('Tahun Tanam', $this->tb_report->masa_tahun);

        if (is_last_url()) {
            $c->btn_tutup = new CFormField("Tutup");
        }
        $c->btn_simpan = new CFormField("Generate");

        if ($this->ses->is_post()) {
            $c->update();
        }
        include_once app_data_file("select-options");
        $tb = new DSelectOptions();
        $tb->option_masa_tahun($c->masa_tahun);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid < GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->masa_tahun->chkAngka();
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
            $this->tb_report->masa_tahun    = $fc->masa_tahun->asInt();
            if (!$this->tb_report->generate_report()) {
                $this->ses->msgErr("Tak ada data!");
            }
        }
    }

    public function page_content()
    {
        include_once app_html_file(__CLASS__);
    }
}
