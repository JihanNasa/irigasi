<?php

class DReportEnam extends DTable
{
    public $id_report = "enam";
    public $id_irigasi;
    public $id_mantri;
    public $tanggal;
    public $luas_lahan_mantri;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        // $this->id_mantri    = @$userdata['id_mantri'];
        $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
        // $userdata['id_mantri'] = $this->id_mantri;
        $userdata['tanggal'] = $this->tanggal;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung($periode)
    {

        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";
        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        $sql = ""
        . "-- hitung luas sawah mantri\n"
        . "select sum(a.luas_rencana) as luas\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_rencana b on b.id_rencana = a.id_rencana and b.tanggal_laporan = {$tanggal_laporan} -- and b.user_created = 3\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam and c.id_jenis_tanam <= 5\n"
        . "	join tb_bangunan d on d.id_bangunan = b.id_bangunan -- and d.id_jenis_bangunan > 1\n"
        // . "	join tb_saluran e on e.id_saluran = d.id_saluran and e.id_irigasi = {$this->id_irigasi}\n"
        . "	join tb_irigasi e on e.id_irigasi = d.id_irigasi and e.id_irigasi = {$this->id_irigasi}\n"
        . "	join tb_masa_i f on f.tanggal_laporan = b.tanggal_laporan and f.id_irigasi = e.id_irigasi\n"
        ;
        $row = $this->db->query_single($sql);
        if (!$row) {
            return false;
        }
        $this->luas_lahan_mantri = $row['luas'];

        $sql = ""
        . "select a.nama_bangunan, sum(b.debit) jumlah, avg(b.debit) rata,\n"
        . (
            date("d", $periode) == 1 ? ""
      . "	sum(case when extract(day from b.tanggal) = 01 then b.debit else 0 end) as debit_01,\n"
      . "	sum(case when extract(day from b.tanggal) = 02 then b.debit else 0 end) as debit_02,\n"
      . "	sum(case when extract(day from b.tanggal) = 03 then b.debit else 0 end) as debit_03,\n"
      . "	sum(case when extract(day from b.tanggal) = 04 then b.debit else 0 end) as debit_04,\n"
      . "	sum(case when extract(day from b.tanggal) = 05 then b.debit else 0 end) as debit_05,\n"
      . "	sum(case when extract(day from b.tanggal) = 06 then b.debit else 0 end) as debit_06,\n"
      . "	sum(case when extract(day from b.tanggal) = 07 then b.debit else 0 end) as debit_07,\n"
      . "	sum(case when extract(day from b.tanggal) = 08 then b.debit else 0 end) as debit_08,\n"
      . "	sum(case when extract(day from b.tanggal) = 09 then b.debit else 0 end) as debit_09,\n"
      . "	sum(case when extract(day from b.tanggal) = 10 then b.debit else 0 end) as debit_10,\n"
      . "	sum(case when extract(day from b.tanggal) = 11 then b.debit else 0 end) as debit_11,\n"
      . "	sum(case when extract(day from b.tanggal) = 12 then b.debit else 0 end) as debit_12,\n"
      . "	sum(case when extract(day from b.tanggal) = 13 then b.debit else 0 end) as debit_13,\n"
      . "	sum(case when extract(day from b.tanggal) = 14 then b.debit else 0 end) as debit_14,\n"
      . "	sum(case when extract(day from b.tanggal) = 15 then b.debit else 0 end) as debit_15,\n"
      . "	sum(case when extract(day from b.tanggal) = 16 then b.debit else 0 end) as debit_16,\n"
      . "	sum(case when extract(day from b.tanggal) = 01 then b.id_status_pengukuran else 0 end) as status_01,\n"
      . "	sum(case when extract(day from b.tanggal) = 02 then b.id_status_pengukuran else 0 end) as status_02,\n"
      . "	sum(case when extract(day from b.tanggal) = 03 then b.id_status_pengukuran else 0 end) as status_03,\n"
      . "	sum(case when extract(day from b.tanggal) = 04 then b.id_status_pengukuran else 0 end) as status_04,\n"
      . "	sum(case when extract(day from b.tanggal) = 05 then b.id_status_pengukuran else 0 end) as status_05,\n"
      . "	sum(case when extract(day from b.tanggal) = 06 then b.id_status_pengukuran else 0 end) as status_06,\n"
      . "	sum(case when extract(day from b.tanggal) = 07 then b.id_status_pengukuran else 0 end) as status_07,\n"
      . "	sum(case when extract(day from b.tanggal) = 08 then b.id_status_pengukuran else 0 end) as status_08,\n"
      . "	sum(case when extract(day from b.tanggal) = 09 then b.id_status_pengukuran else 0 end) as status_09,\n"
      . "	sum(case when extract(day from b.tanggal) = 10 then b.id_status_pengukuran else 0 end) as status_10,\n"
      . "	sum(case when extract(day from b.tanggal) = 11 then b.id_status_pengukuran else 0 end) as status_11,\n"
      . "	sum(case when extract(day from b.tanggal) = 12 then b.id_status_pengukuran else 0 end) as status_12,\n"
      . "	sum(case when extract(day from b.tanggal) = 13 then b.id_status_pengukuran else 0 end) as status_13,\n"
      . "	sum(case when extract(day from b.tanggal) = 14 then b.id_status_pengukuran else 0 end) as status_14,\n"
      . "	sum(case when extract(day from b.tanggal) = 15 then b.id_status_pengukuran else 0 end) as status_15,\n"
      . "	sum(case when extract(day from b.tanggal) = 16 then b.id_status_pengukuran else 0 end) as status_16\n"
      : ""
      . "	sum(case when extract(day from b.tanggal) = 16 then b.debit else 0 end) as debit_01,\n"
      . "	sum(case when extract(day from b.tanggal) = 17 then b.debit else 0 end) as debit_02,\n"
      . "	sum(case when extract(day from b.tanggal) = 18 then b.debit else 0 end) as debit_03,\n"
      . "	sum(case when extract(day from b.tanggal) = 19 then b.debit else 0 end) as debit_04,\n"
      . "	sum(case when extract(day from b.tanggal) = 20 then b.debit else 0 end) as debit_05,\n"
      . "	sum(case when extract(day from b.tanggal) = 21 then b.debit else 0 end) as debit_06,\n"
      . "	sum(case when extract(day from b.tanggal) = 22 then b.debit else 0 end) as debit_07,\n"
      . "	sum(case when extract(day from b.tanggal) = 23 then b.debit else 0 end) as debit_08,\n"
      . "	sum(case when extract(day from b.tanggal) = 24 then b.debit else 0 end) as debit_09,\n"
      . "	sum(case when extract(day from b.tanggal) = 25 then b.debit else 0 end) as debit_10,\n"
      . "	sum(case when extract(day from b.tanggal) = 26 then b.debit else 0 end) as debit_11,\n"
      . "	sum(case when extract(day from b.tanggal) = 27 then b.debit else 0 end) as debit_12,\n"
      . "	sum(case when extract(day from b.tanggal) = 28 then b.debit else 0 end) as debit_13,\n"
      . "	sum(case when extract(day from b.tanggal) = 29 then b.debit else 0 end) as debit_14,\n"
      . "	sum(case when extract(day from b.tanggal) = 30 then b.debit else 0 end) as debit_15,\n"
      . "	sum(case when extract(day from b.tanggal) = 31 then b.debit else 0 end) as debit_16,\n"
      . "	sum(case when extract(day from b.tanggal) = 16 then b.id_status_pengukuran else 0 end) as status_01,\n"
      . "	sum(case when extract(day from b.tanggal) = 17 then b.id_status_pengukuran else 0 end) as status_02,\n"
      . "	sum(case when extract(day from b.tanggal) = 18 then b.id_status_pengukuran else 0 end) as status_03,\n"
      . "	sum(case when extract(day from b.tanggal) = 19 then b.id_status_pengukuran else 0 end) as status_04,\n"
      . "	sum(case when extract(day from b.tanggal) = 20 then b.id_status_pengukuran else 0 end) as status_05,\n"
      . "	sum(case when extract(day from b.tanggal) = 21 then b.id_status_pengukuran else 0 end) as status_06,\n"
      . "	sum(case when extract(day from b.tanggal) = 22 then b.id_status_pengukuran else 0 end) as status_07,\n"
      . "	sum(case when extract(day from b.tanggal) = 23 then b.id_status_pengukuran else 0 end) as status_08,\n"
      . "	sum(case when extract(day from b.tanggal) = 24 then b.id_status_pengukuran else 0 end) as status_09,\n"
      . "	sum(case when extract(day from b.tanggal) = 25 then b.id_status_pengukuran else 0 end) as status_10,\n"
      . "	sum(case when extract(day from b.tanggal) = 26 then b.id_status_pengukuran else 0 end) as status_11,\n"
      . "	sum(case when extract(day from b.tanggal) = 27 then b.id_status_pengukuran else 0 end) as status_12,\n"
      . "	sum(case when extract(day from b.tanggal) = 28 then b.id_status_pengukuran else 0 end) as status_13,\n"
      . "	sum(case when extract(day from b.tanggal) = 29 then b.id_status_pengukuran else 0 end) as status_14,\n"
      . "	sum(case when extract(day from b.tanggal) = 30 then b.id_status_pengukuran else 0 end) as status_15,\n"
      . "	sum(case when extract(day from b.tanggal) = 31 then b.id_status_pengukuran else 0 end) as status_16\n"
        )
        . "	from tb_bangunan a\n"
        . "	join tb_pengukuran b on b.id_bangunan = a.id_bangunan and b.tanggal_laporan = {$tanggal_laporan}\n"
        // . "	join tb_saluran c on c.id_saluran = a.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "	join tb_irigasi c on c.id_irigasi = a.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        // . "   where a.id_jenis_bangunan > 1\n"
        . "	group by a.id_bangunan;\n"
        . "	\n"
        ;
        return $this->db->query($sql);
    }

    public function proses_print($row, $periode, $awal, $akhir)
    {
        include_once app_data_file("irigasi");
        $tb_irigasi = new DIrigasi();
        $tb_irigasi->id = $this->id_irigasi;
        // include_once app_data_file("user");
        // $pr_user = new DUser();
        // $pr_user->id = $this->id_mantri;

        $tanggal_bulan = NAMA_BULAN[intval(date('m', $periode))]." ".date('Y', $periode);
        $tanggal_periode = PERIODE_BULAN[(int)date('d', $periode)];

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR."/res/template/blanko-o6.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 06-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;
        $periode_bulan = "Periode: ".$tanggal_periode;
        $periode_air = "Bulan: ".$tanggal_bulan;
        // $nama_mantri = $pr_user->member_name;
        $tanggal_hari_ini = tanggal_sekarang();
        $first_kolom = date("d", $awal);
        $jumlah_kolom = date("d", $akhir) - $first_kolom + 1;
        $border_bottom_medium = [
           'borders' => array(
              'bottom'     => array(
                  'style' => PHPExcel_Style_Border::BORDER_MEDIUM
               )
           )
        ];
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


        $xls->setActiveSheetIndex(0);
        $sheet = $xls->getActiveSheet();

        $b = 4;
        $sheet->setCellValueByColumnAndRow(2, $b++, ": ".$nama_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".$kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".str2($luas_potensial)." Ha");
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".str2($luas_fungsional)." Ha");
        //
        $b = 5;
        $sheet->setCellValueByColumnAndRow(20, $b++, ": ");
        $sheet->SetCellValueByColumnAndRow(20, $b++, ": ");
        $sheet->SetCellValueByColumnAndRow(20, $b++, ": ".$this->luas_lahan_mantri." Ha");
        //
        $b++;
        $sheet->SetCellValueByColumnAndRow(19, $b, $periode_bulan);
        $sheet->SetCellValueByColumnAndRow(20, $b, $periode_air);

        $b++;
        $b++;
        $b++;
        $b++;
        for ($i = 0; $i < $jumlah_kolom; $i++) {
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, $i + $first_kolom);
        }

        $b = 15;
        $seq = 0;
        $row->seek(0);
        while (($r = $row->fetchRow()) != null) {
            if ($seq++ > 0) {
                $this->insert_line($sheet, $b);
            }
            $sheet->setCellValueByColumnAndRow(0, $b, $seq.".");
            $sheet->setCellValueByColumnAndRow(1, $b, $r[0]);
            for ($i = 0; $i < $jumlah_kolom; $i++) {
                $sheet->setCellValueByColumnAndRow(2 + $i, $b, ($r[$i + 16 + 3] == 0 ? "" : ($r[$i + 16 + 3] == 3 ? 'TD' : str2($r[$i + 3]))));
            }
            $sheet->setCellValueByColumnAndRow(18, $b, str2($r[1]));
            $sheet->setCellValueByColumnAndRow(19, $b, str2($r[2]));
            $b++;
        }
        if ($row->numRows() == 0) {
            $b++;
        }

        $b += 3;
        $sheet->setCellValueByColumnAndRow(20, $b, $tanggal_hari_ini);

        // print excel
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");

    }

    public function insert_line(PHPExcel_Worksheet $sheet, $b)
    {
        $sheet->insertNewRowBefore($b, 1);
    }

    // function copy_line(PHPExcel_Worksheet $sheet, $b) {
    //    $width = 24;
    //    $height = 1;
    //    $srcRow = $b;
    //    $dstRow = $b+1;
    //    for ($row = 0; $row < $height; $row++) {
    //        for ($col = 0; $col < $width; $col++) {
    //            $cell = $sheet->getCellByColumnAndRow($col, $srcRow + $row);
    //            $sheet->setCellValueByColumnAndRow($col, $dstRow + $row, $cell->getValue());
    //            //
    //            $style = $sheet->getStyleByColumnAndRow($col, $srcRow + $row);
    //            $dstCell = PHPExcel_Cell::stringFromColumnIndex($col) . (string)($dstRow + $row);
    //            $sheet->duplicateStyle($style, $dstCell);
    //        }

    //        $h = $sheet->getRowDimension($srcRow + $row)->getRowHeight();
    //        $sheet->getRowDimension($dstRow + $row)->setRowHeight($h);
    //    }
    // }

    public function generate_report()
    {
        $this->save();
        list($periode, $awal, $akhir) = periode_bulan($this->tanggal);

        // $this->db->transaction_rollback();
        $this->db->transaction_begin();

        $row = $this->proses_hitung($periode);

        $this->db->transaction_end();

        if ($row) {
            $this->proses_print($row, $periode, $awal, $akhir);
        }
        return $row;
    }
}
