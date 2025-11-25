<?php

class report_delapan extends CHtmlCode
{
    private $fc;
    public $res;
    public $seqno;

    public $tb_report;
    public const title = "Laporan Blanko O8";

    public function __construct()
    {
        parent::__construct(self::title, AP_REPORTO8);

        include_once app_data_file("report-delapan");
        $this->tb_report = new DReportDelapan();

        $c = $this->fc = new CFormControl();

        $c->id_report  = new CFormField('', $this->tb_report->id_report);
        $c->id_bendung = new CFormField('Bendung', $this->tb_report->id_bendung);
        $c->tanggal    = new CFormField('Tanggal', $this->tb_report->tanggal);

        if (is_last_url()) {
            $c->btn_tutup = new CFormField("Tutup");
        }
        $c->btn_simpan = new CFormField("Generate");

        if ($this->ses->is_post()) {
            $c->update();
        }
        include_once app_data_file("select-options");
        $tb = new DSelectOptions();
        $tb->option_bendung($c->id_bendung);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_MANTRI);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_bendung->chkAngka();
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
            $this->tb_report->id_bendung = $fc->id_bendung->asInt();
            $this->tb_report->tanggal    = $fc->tanggal->asStr();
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
