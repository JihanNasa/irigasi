<?php

class DReportSembilan extends DTable
{
    public $id_report = "sembilan";
    public $id_irigasi;
    public $id_mantri;
    public $q_debit;
    public $tanggal;
    public $luas_lahan_mantri;
    public $tb_hitung;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        // $this->id_mantri    = @$userdata['id_mantri'];
        $this->tanggal    = @$userdata['tanggal'];
        $this->q_debit    = @$userdata['q_debit'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
        // $userdata['id_mantri'] = $this->id_mantri;
        $userdata['tanggal'] = $this->tanggal;
        $userdata['q_debit'] = $this->q_debit;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung($periode)
    {

        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";
        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        include_once app_data_file("hitung");
        $this->tb_hitung = new DHitung();
        if (!$this->tb_hitung->get_by_tanggal($this->id_irigasi, $tanggal_laporan)) {
            return false;
        }

        $sql = ""
        . "select sum(a.q_pintu_tersier) as q_pintu_tersier,\n"
        . "	sum(a.q_lain) as q_lain,\n"
        . "	sum(a.q_hilang) as q_hilang,\n"
        . "	sum(a.q_suplesi) as q_suplesi,\n"
        . "	sum(a.q_bang_bagi) as q_bang_bagi\n"
        . "from tb_setengah a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran\n"
        . "join tb_irigasi d on d.id_irigasi = b.id_irigasi and d.id_irigasi = {$this->id_irigasi}\n"
        . "where a.tanggal_laporan = {$tanggal_laporan}\n"
        ;
        $row = $this->db->query($sql);
        if (!$row || !$row->numRows()) {
            return false;
        }
        $r = $row->fetchRow();
        if ($r[3] === null) {
            return false;
        }
        $row->seek(0);
        return $row;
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
        $xls = $xls_reader->load(ROOT_DIR."/res/template/blanko-o9.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 09-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;
        $periode_air = "Bulan: ".$tanggal_bulan;
        $periode_bulan = "Periode: ".$tanggal_periode . " " . $periode_air;
        // $nama_mantri = $pr_user->member_name;
        $tanggal_hari_ini = tanggal_sekarang();

        $q_debit = angka_us(substr($this->q_debit, 4));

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
        $sheet->setCellValueByColumnAndRow(3, $b++, ": ".$nama_irigasi);
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": ".$kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": ".str2($luas_potensial)." Ha");
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": ".str2($luas_fungsional)." Ha");
        //
        $b = 4;
        $sheet->setCellValueByColumnAndRow(8, $b++, ": ");
        $sheet->SetCellValueByColumnAndRow(8, $b++, ": ");
        $b++;
        $sheet->SetCellValueByColumnAndRow(6, $b++, $periode_bulan);

        $b = 13;
        $r = $row->fetchRow();
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[0]));
        $sheet->SetCellValueByColumnAndRow(4, $b, str2($r[1]));
        $sheet->SetCellValueByColumnAndRow(8, $b++, str2($q_debit));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[2]));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[0] + $r[1] + $r[2]));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[3]));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[4]));

        $b = 24;
        $sheet->SetCellValueByColumnAndRow(3, $b, str2($q_debit));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($air = min($q_debit, $r[4])));
        $sheet->SetCellValueByColumnAndRow(3, $b++, str2($r[4]));

        $b = 31;
        $sheet->SetCellValueByColumnAndRow(3, $b, str2($air));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($air += $r[3]));
        $sheet->SetCellValueByColumnAndRow(3, $b++, str2($r[3]));

        $sheet->SetCellValueByColumnAndRow(3, $b, str2($r[1]));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[1] + $r[2]));
        $sheet->SetCellValueByColumnAndRow(3, $b++, str2($r[2]));

        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($air -= ($r[1] + $r[2])));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($r[0]));
        $this->tb_hitung->update_faktor_k($r[0], $air, $faktor_k = ($r[0] == 0.00 ? '0' : $air / $r[0]));
        $sheet->SetCellValueByColumnAndRow(4, $b++, str2($faktor_k));


        $b = 41;
        $sheet->setCellValueByColumnAndRow(9, $b, $tanggal_hari_ini);
        $sheet->getStyleByColumnAndRow(9, $b)->applyFromArray($alignment_right);
        $sheet->getStyleByColumnAndRow(7, $b, 9, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(7, $b, "Pengamat / SUP");
        $b++;
        $sheet->getStyleByColumnAndRow(7, $b, 9, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(7, $b, "Tanda Tangan:");
        $b += 5;
        $sheet->setCellValueByColumnAndRow(7, $b, "Nama:");
        $b++;
        $sheet->setCellValueByColumnAndRow(7, $b, "NIP:");

        // print excel
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");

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
