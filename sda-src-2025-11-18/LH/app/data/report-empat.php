<?php

class DReportEmpat extends DTable
{
    public $id_report = "lima";
    public $id_irigasi;
    public $id_bangunan;
    public $tanggal;
    public $row_keputusan;
    public $row_realisasi;
    public $tanggal_laporan;
    public $tanggal_masa;
    public $id_masa;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        $this->id_bangunan    = @$userdata['id_bangunan'];
        $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
        $userdata['id_bangunan'] = $this->id_bangunan;
        $userdata['tanggal'] = $this->tanggal;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung($periode)
    {
        include_once app_data_file("masa-tanam");
        $tb = new DMasa();
        $tb->get_data_masa_i(date(FMT_DATE_MYSQL, $periode), $this->id_irigasi);

        if (empty($tb->tanggal_laporan)) {
            return false;
        }

        $this->tanggal_laporan = $tb->tanggal_laporan;
        $this->tanggal_masa = $tb->tanggal_masa;
        $tanggal_laporan = $this->escape(tglToSQLDate($tb->tanggal_laporan));
        $tanggal_masa = $this->escape(tglToSQLDate($tb->tanggal_masa));
        $this->id_masa = $tb->id;

        $sql = ""
        . "-- hitung keputusan komir untuk bangunan\n"
        . "select\n"
        . "	-- e.id_bangunan, e.nama_bangunan, \n"
        . "	sum(case when b.id_jenis_tanam = 1 then a.luas_keputusan else 0 end) padi\n"
        . "	, sum(case when b.id_tanam = 5 then a.luas_keputusan else 0 end) tebu_muda\n"
        . "	, sum(case when b.id_tanam = 6 then a.luas_keputusan else 0 end) tebu_tua\n"
        . "	, sum(case when b.id_jenis_tanam = 3 then a.luas_keputusan else 0 end) palawija\n"
        . "	, sum(case when b.id_jenis_tanam = 5 then a.luas_keputusan else 0 end) lain\n"
        . "	, sum(case when b.id_jenis_tanam = 10 then a.luas_keputusan else 0 end) bero\n"
        . "from tb_keputusan_i a\n"
        . "join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "join tb_keputusan c on c.id_keputusan = a.id_keputusan\n"
        . "join tb_masa_i e on e.tanggal_laporan = {$tanggal_laporan} and c.id_masa = e.id_masa\n"
        . (empty($this->id_bangunan) ? "" : "where c.id_bangunan = {$this->id_bangunan}\n")
        ;
        $this->row_keputusan = $this->db->query($sql);
        if (!$this->row_keputusan) {
            return false;
        }

        $sql = ""
        . "-- hitung realisasi tanam untuk bangunan s.d. saat ini\n"
        . "select\n"
        . "	-- e.id_bangunan, e.nama_bangunan,\n"
        . "	sum(case when b.id_jenis_tanam = 1 then a.luas_rencana else 0 end) padi\n"
        . "	, sum(case when b.id_tanam = 5 then a.luas_rencana else 0 end) tebu_muda\n"
        . "	, sum(case when b.id_tanam = 6 then a.luas_rencana else 0 end) tebu_tua\n"
        . "	, sum(case when b.id_jenis_tanam = 3 then a.luas_rencana else 0 end) palawija\n"
        . "	, sum(case when f.periode_tanam = 2 and b.id_jenis_tanam = 4 then a.luas_rencana else 0 end) gadu_mt2\n"
        . "	, sum(case when f.periode_tanam = 3 and b.id_jenis_tanam = 4 then a.luas_rencana else 0 end) gadu_mt3\n"
        . "	, sum(case when b.id_jenis_tanam = 5 then a.luas_rencana else 0 end) lain\n"
        . "	, sum(case when b.id_jenis_tanam = 10 then a.luas_rencana else 0 end) bero\n"
        . "from tb_rencana_i a\n"
        . "join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "join tb_rencana c on c.id_rencana = a.id_rencana and c.tanggal_laporan between {$tanggal_masa} and ({$tanggal_laporan}::date - interval '1 days')\n"
        . "join tb_bangunan d on d.id_bangunan = c.id_bangunan\n"
        // . "join tb_saluran e on e.id_saluran = d.id_saluran\n"
        . "join tb_masa f on c.tanggal_laporan between f.tanggal_awal and f.tanggal_akhir and f.id_irigasi = d.id_irigasi\n"
        . (empty($this->id_bangunan) ? "" : "where c.id_bangunan = {$this->id_bangunan}\n")
        ;
        // error_log($sql);
        $this->row_realisasi = $this->db->query($sql);
        if (!$this->row_realisasi) {
            return false;
        }

        $sql = ""
        . "-- hitung rencana tanam untuk bangunan periode 2 mingguan\n"
        . "select\n"
        . "	-- e.id_bangunan, e.nama_bangunan, \n"
        . "	sum(case when b.id_tanam = 1  then a.luas_rencana else 0 end) padi_1\n"
        . "	, sum(case when b.id_tanam = 2  then a.luas_rencana else 0 end) padi_2\n"
        . "	, sum(case when b.id_tanam = 3  then a.luas_rencana else 0 end) padi_3\n"
        . "	, sum(case when b.id_tanam = 4  then a.luas_rencana else 0 end) tebu_1\n"
        . "	, sum(case when b.id_tanam = 5  then a.luas_rencana else 0 end) tebu_2\n"
        . "	, sum(case when b.id_tanam = 6  then a.luas_rencana else 0 end) tebu_3\n"
        . "	, sum(case when b.id_tanam = 7  then a.luas_rencana else 0 end) palawija_1\n"
        . "	, sum(case when b.id_tanam = 8  then a.luas_rencana else 0 end) palawija_2\n"
        . "	, sum(case when b.id_tanam = 9  then a.luas_rencana else 0 end) gadu\n"
        . "	, sum(case when b.id_tanam = 10 then a.luas_rencana else 0 end) lain\n"
        . "	, sum(case when b.id_tanam = 15 then a.luas_rencana else 0 end) bero\n"
        . "	, sum(case when b.id_jenis_tanam = 1 then a.luas_kekeringan else 0 end) padi_kering\n"
        . "	, sum(case when b.id_jenis_tanam = 1 then a.luas_kebanjiran else 0 end) padi_banjir\n"
        . "	, sum(case when b.id_jenis_tanam = 2 then a.luas_kekeringan else 0 end) tebu_kering\n"
        . "	, sum(case when b.id_jenis_tanam = 2 then a.luas_kebanjiran else 0 end) tebu_banjir\n"
        . "	, sum(case when b.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) palawija_kering\n"
        . "	, sum(case when b.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) palawija_banjir\n"
        . "from tb_rencana_i a\n"
        . "join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "join tb_rencana c on c.id_rencana = a.id_rencana and c.tanggal_laporan = {$tanggal_laporan}\n"
        . (empty($this->id_bangunan) ? "" : "where c.id_bangunan = {$this->id_bangunan}\n")
        ;
        return $this->db->query($sql);
    }

    public function proses_print($row)
    {
        include_once app_data_file("irigasi");
        $tb_irigasi = new DIrigasi();
        $tb_irigasi->id = $this->id_irigasi;
        include_once app_data_file("masa-tanam");
        $tb_masa = new DMasa();
        $tb_masa->id = $this->id_masa;
        include_once app_data_file("bangunan");
        $tb_bangunan = new DBangunan();
        $tb_bangunan->id = $this->id_bangunan;

        $periode = periode_tanggal($this->tanggal_laporan);
        $tanggal_bulan = NAMA_BULAN[(int)date('m', $periode)]." ".date('Y', $periode);
        $tanggal_periode = PERIODE_BULAN[(int)date('d', $periode)];


        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o4.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 04-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;
        $periode_mt = $tb_masa->periode_tanam;
        $periode_bulan = date("m Y", strtotime(tglToSQLDate($tb_masa->tanggal_awal))) . " s/d " . date("m Y", strtotime(tglToSQLDate($tb_masa->tanggal_akhir)));
        $periode_air = "Periode Pemberian Air: " . $tanggal_periode . " " . $tanggal_bulan;
        // $periode_air = $periode;
        $tanggal_hari_ini = tanggal_sekarang();
        $border_bottom = [
           'borders' => array(
              'bottom'     => array(
                 'style' => PHPExcel_Style_Border::BORDER_THIN
              )
           )
        ];
        $alignment_right = [
           'alignment' => array(
              'horizontal'     => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT
           )
        ];
        $border_right_medium = [
           'borders' => array(
              'right'     => array(
                  'style' => PHPExcel_Style_Border::BORDER_MEDIUM
               )
           )
        ];


        $xls->setActiveSheetIndex(0);
        $sheet = $xls->getActiveSheet();

        // tentukan berapa halaman baru buat kopiannya
        // $this->copyRows($sheet, 10, 44, 32, 24);


        $b = 4;

        $sheet->setCellValueByColumnAndRow(2, $b++, ": " . $nama_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . $kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . str2($luas_potensial) . " Ha");
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . str2($luas_fungsional) . " Ha");
        $b = 4;
        $sheet->setCellValueByColumnAndRow(10, $b++, ": " . (empty($this->id_bangunan) ? "SEMUA" : $tb_bangunan->nama_bangunan));
        $sheet->SetCellValueByColumnAndRow(10, $b++, ": " . (empty($this->id_bangunan) ? "" : $tb_bangunan->jumlah_petak));
        $sheet->SetCellValueByColumnAndRow(10, $b++, ": " . (empty($this->id_bangunan) ? "" : str2($tb_bangunan->luas_sawah)) . " Ha");
        $b++;
        //
        $b++;
        $sheet->SetCellValueByColumnAndRow(0, $b, "Periode : MT" . $periode_mt);
        $sheet->SetCellValueByColumnAndRow(2, $b, "Bulan : " . $periode_bulan);
        $sheet->SetCellValueByColumnAndRow(7, $b, $periode_air);
        $b += 4;
        $r = $this->row_keputusan->fetchArray();
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['padi']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['tebu_muda']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['tebu_tua']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['palawija']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['lain']));
        $sheet->SetCellValueByColumnAndRow(2, $b, str2($r['padi'] + $r['tebu_muda'] + $r['tebu_tua'] + $r['palawija'] + $r['lain']));
        $sheet->SetCellValueByColumnAndRow(5, $b++, "Bero: ".str2($r['bero']));
        //
        $r = $this->row_realisasi->fetchArray();
        $old_b = ($b += 7);
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['padi']));
        $b += 4;
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['tebu_muda'] + $r['tebu_tua']));
        $b += 2;
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['palawija']));
        $b += 2;
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['gadu_mt2']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['gadu_mt3']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['lain']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['bero']));
        $sheet->SetCellValueByColumnAndRow(2, $b++, str2($r['padi'] + $r['tebu_muda'] + $r['tebu_tua'] + $r['palawija'] + $r['gadu_mt2'] + $r['gadu_mt3'] + $r['lain'] + $r['bero']));

        //
        $b = $old_b;
        $r = $row->fetchArray();
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['padi_1']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($padi = $r['padi_1'] + $r['padi_2'] + $r['padi_3']));
        $sheet->SetCellValueByColumnAndRow(10, $b++, str2($r['padi_2']));
        $sheet->SetCellValueByColumnAndRow(10, $b++, str2($r['padi_3']));
        $b++;
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['tebu_1']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($tebu = $r['tebu_1'] + $r['tebu_2'] + $r['tebu_3']));
        $sheet->SetCellValueByColumnAndRow(10, $b++, str2($r['tebu_2']));
        $sheet->SetCellValueByColumnAndRow(10, $b++, str2($r['tebu_3']));
        $b++;
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['palawija_1']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($palawija = $r['palawija_1'] + $r['palawija_2']));
        $sheet->SetCellValueByColumnAndRow(10, $b++, str2($r['palawija_2']));
        $b++;
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['gadu']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($gadu = $r['gadu']));
        $b++;
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['lain']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($lain = $r['lain']));
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r['bero']));
        $sheet->SetCellValueByColumnAndRow(11, $b++, str2($bero = $r['bero']));

        $b += 6;
        $sheet->SetCellValueByColumnAndRow(8, $b, str2($r['padi_kering']));
        $sheet->SetCellValueByColumnAndRow(9, $b++, str2($lain = $r['padi_banjir']));
        $sheet->SetCellValueByColumnAndRow(8, $b, str2($r['tebu_kering']));
        $sheet->SetCellValueByColumnAndRow(9, $b++, str2($lain = $r['tebu_banjir']));
        $sheet->SetCellValueByColumnAndRow(8, $b, str2($r['palawija_kering']));
        $sheet->SetCellValueByColumnAndRow(9, $b++, str2($lain = $r['palawija_banjir']));


        $b++;
        $sheet->SetCellValueByColumnAndRow(10, $b++, $tanggal_hari_ini);

        // print excel
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");
    }

    public function generate_report()
    {
        $this->save();
        list($periode, $awal, $akhir) = periode_bulan($this->tanggal);
        // $periode = date('d', $awal)." sd ".date('d', $akhir)." bulan ".date('m Y', $akhir);
        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";

        // $this->db->transaction_rollback();
        $this->db->transaction_begin();

        $row = $this->proses_hitung($periode);

        $this->db->transaction_end();

        if ($row) {
            $this->proses_print($row);
        }
        return $row;
    }
}
