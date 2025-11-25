<?php

class DReportDua extends DTable
{
    public $id_report = "dua";
    public $id_irigasi;
    public $id_masa;
    public $id_kabkota;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        $this->id_masa    = @$userdata['id_masa'];
        $this->id_kabkota    = @$userdata['id_kabkota'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
        $userdata['id_masa'] = $this->id_masa;
        $userdata['id_kabkota'] = $this->id_kabkota;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung()
    {

        $sql = ""
        . "select a.nama_bangunan, b.nama_kecamatan\n"
        . "	, u_luas_sawah, u_padi, u_tebu_ada, u_tebu_yad, u_palawija, u_lain, u_bero, u_jumlah\n"
        . "	, k_padi, k_tebu_ada, k_tebu_yad, k_palawija, k_lain, k_bero, k_jumlah, k_tanggal_awal, k_tanggal_akhir\n"
        . "from tb_bangunan a join tb_desa k on k.id_desa = a.id_desa\n"
        . "join tb_kecamatan b on b.id_kecamatan = k.id_kecamatan and b.id_kabkota = {$this->id_kabkota}\n"
        . "join tb_kabkota c on c.id_kabkota = b.id_kabkota\n"
        // . "join tb_saluran d on d.id_saluran = a.id_saluran and d.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi d on d.id_irigasi = a.id_irigasi and d.id_irigasi = {$this->id_irigasi}\n"
        . "left join (\n"
        . "	-- hitung luas tusulan\n"
        . "	select b.id_bangunan\n"
        . "		, sum(a.luas_tusulan) as u_luas_sawah\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_tusulan else 0 end) as u_padi\n"
        . "		, sum(case when c.id_tanam = 5 or c.id_tanam = 6 then a.luas_tusulan else 0 end) as u_tebu_ada\n"
        . "		, sum(case when c.id_tanam = 4 then a.luas_tusulan else 0 end) as u_tebu_yad\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_tusulan else 0 end) as u_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_tusulan else 0 end) as u_lain\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_tusulan else 0 end) as u_bero\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 5 or c.id_jenis_tanam = 10)\n"
        . "			then a.luas_tusulan else null end) as u_jumlah\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan and b.id_masa = {$this->id_masa}\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_bangunan g on g.id_bangunan = b.id_bangunan join tb_desa k on k.id_desa = g.id_desa\n"
        . "	join tb_kecamatan h on h.id_kecamatan = k.id_kecamatan and h.id_kabkota = {$this->id_kabkota}\n"
        . "	group by b.id_bangunan\n"
        . ") t on t.id_bangunan = a.id_bangunan\n"
        . "left join (\n"
        . "	select b.id_bangunan\n"
        . "		-- , sum(a.luas_keputusan) as u_luas_sawah\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_keputusan else 0 end) as k_padi\n"
        . "		, sum(case when c.id_tanam = 5 or c.id_tanam = 6 then a.luas_keputusan else 0 end) as k_tebu_ada\n"
        . "		, sum(case when c.id_tanam = 4 then a.luas_keputusan else 0 end) as k_tebu_yad\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_keputusan else 0 end) as k_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_keputusan else 0 end) as k_lain\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_keputusan else 0 end) as k_bero\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 5 or c.id_jenis_tanam = 10)\n"
        . "			then a.luas_keputusan else null end) as k_jumlah\n"
        . "		, to_char(d.tanggal_awal, 'dd/mm/yyyy') k_tanggal_awal\n"
        . "		, to_char(d.tanggal_akhir, 'dd/mm/yyyy') k_tanggal_akhir\n"
        . "	from tb_keputusan_i a\n"
        . "	join tb_keputusan b on b.id_keputusan = a.id_keputusan and b.id_masa = {$this->id_masa}\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_masa d on d.id_masa = b.id_masa\n"
        . "	join tb_bangunan g on g.id_bangunan = b.id_bangunan join tb_desa k on k.id_desa = g.id_desa\n"
        . "	join tb_kecamatan h on h.id_kecamatan = k.id_kecamatan and h.id_kabkota = {$this->id_kabkota}\n"
        . "	group by b.id_bangunan, d.tanggal_awal, d.tanggal_akhir\n"
        . ") x on x.id_bangunan = a.id_bangunan\n"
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
        include_once app_data_file("kabkota");
        $tb_kabkota = new DKabKota();
        $tb_kabkota->id = $this->id_kabkota;

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o2.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 02-O MT".$tb_masa->periode_tanam." ".$tb_masa->periode_tahun.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;

        $nama_kabkota = $tb_kabkota->nama_kabkota;
        $periode_masa = "Periode Masa Tanam : MT".$tb_masa->id;
        $periode_bulan = "Bulan ".periode_bulan_str($tb_masa->tanggal_awal)." / ".periode_bulan_str($tb_masa->tanggal_akhir);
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

        $sheet->SetCellValueByColumnAndRow(16, $b, ": " . $nama_kabkota);

        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . $kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . str2($luas_potensial) . " Ha");
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": " . str2($luas_fungsional) . " Ha");
        $b++;
        $sheet->SetCellValueByColumnAndRow(0, $b, $periode_masa);
        $sheet->SetCellValueByColumnAndRow(2, $b++, $periode_bulan);


        $b = 16;
        $seq = 0;
        $row->seek(0);
        $jumlah = array_fill(0, 16, 0);
        while (($r = $row->fetchRow()) != null) {
            if ($seq++ > 0) {
                $this->insert_line($sheet, $b);
            }
            $sheet->setCellValueByColumnAndRow(0, $b, $seq.".");
            $seq++;
            $sheet->setCellValueByColumnAndRow(1, $b, $r[0]);
            $sheet->setCellValueByColumnAndRow(2, $b, $r[1]);
            for ($i = 0; $i < 15; $i++) {
                $jumlah[$i] = $r[$i + 2];
                $sheet->setCellValueByColumnAndRow(3 + $i, $b, str2($r[$i + 2]));
            }
            $sheet->setCellValueByColumnAndRow($i + 4, $b, $r[$i + 2]);
            $sheet->setCellValueByColumnAndRow($i + 5, $b, $r[$i + 3]);
            $b++;
        }
        if ($row->numRows() == 0) {
            $b++;
            $b++;
        } else {
            $b++;
            for ($i = 0; $i < 15; $i++) {
                $sheet->setCellValueByColumnAndRow(3 + $i, $b, str2($jumlah[$i]));
            }
        }
        $b += 3;
        $sheet->setCellValueByColumnAndRow(19, $b, $tanggal_hari_ini);

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");
    }

    public function generate_report()
    {
        $this->save();
        // list($periode, $awal, $akhir) = periode_bulan($this->tanggal);
        // $periode = date('d', $awal)." sd ".date('d', $akhir)." bulan ".date('m Y', $akhir);
        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";

        // $this->db->transaction_rollback();
        $this->db->transaction_begin();

        $row = $this->proses_hitung();

        $this->db->transaction_end();

        if ($row) {
            $this->proses_print($row);
        }
        return $row;
    }

    public function insert_line(PHPExcel_Worksheet $sheet, $b)
    {
        $sheet->insertNewRowBefore($b, 1);
    }

}
