<?php

class report_sepuluh extends CHtmlCode
{
    private $fc;
    public $res;
    public $seqno;

    public $tb_report;
    public const title = "Laporan Blanko 10";

    public function __construct()
    {
        parent::__construct(self::title, AP_REPORT10);

        include_once app_data_file("report-sepuluh");
        $this->tb_report = new DReportSepuluh();

        $c = $this->fc = new CFormControl();

        $c->id_report  = new CFormField('', $this->tb_report->id_report);
        $c->id_irigasi = new CFormField('Daerah Irigasi', $this->tb_report->id_irigasi);
        $c->masa_tahun    = new CFormField('Tahun Tanam', $this->tb_report->masa_tahun);
        // $c->tanggal    = new CFormField('Tanggal', $this->tb_report->tanggal);
        $c->satu_periode_mt = new CFormField('Proses Hitung', 0);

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
        $tb->option_masa_tahun($c->masa_tahun);

    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function form_validate()
    {
        $fc = $this->fc;
        $fc->id_irigasi->chkAngka();
        $fc->masa_tahun->chkAngka();
        // $fc->tanggal->chkTanggal();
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
            $this->tb_report->masa_tahun    = $fc->masa_tahun->asInt();
            // $this->tb_report->tanggal    = $fc->tanggal->asStr();
            $this->tb_report->satu_periode_mt = $fc->satu_periode_mt->asInt();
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
