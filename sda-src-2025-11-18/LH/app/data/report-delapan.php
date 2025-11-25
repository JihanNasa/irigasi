<?php

class DReportDelapan extends DTable
{
    public $id_report = "lima";
    public $id_bendung;
    public $tanggal;
    public $tb_irigasi;
    public $row_bangunan;
    public $row_avg;
    public $row_avg_bulanan;
    public $ada_mercu;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_bendung = @$userdata['id_bendung'];
        $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_bendung'] = $this->id_bendung;
        $userdata['tanggal'] = $this->tanggal;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung($periode)
    {

        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";
        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        // make sure entry hitung does exists
        include_once app_data_file("hitung");
        $tb_hitung = new DHitung();
        if (!$tb_hitung->get_by_tanggal($this->tb_irigasi->id, $tanggal_laporan)) {
            return false;
        }

        $sql = ""
        . "-- check ada mercu tidak\n"
        . "select distinct a.id_bangunan, b.id_jenis_bangunan, b.nama_bangunan\n"
        . "from tb_pengukuran a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        . "join tb_bangunan c on c.id_bangunan = b.id_bangunan_rel and c.id_bangunan = {$this->id_bendung}\n"
        . "where b.id_jenis_bangunan = ".JB_MERCU." and a.tanggal_laporan = {$tanggal_laporan}\n"
        . "order by b.nama_bangunan asc\n"
        ;
        $row = $this->db->query($sql);
        if (!$row) {
            return false;
        }
        $this->ada_mercu = ($row->numRows() > 0);

        $sql = ""
        . "-- pilih bangunan REL yang selain mercu, relasikan ke diri sendiri jika bukan `bendung`\n"
        . "select distinct a.id_bangunan, b.id_jenis_bangunan, b.nama_bangunan\n"
        . "from tb_pengukuran a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        . "join tb_bangunan c on (c.id_bangunan = b.id_bangunan_rel or (c.id_bangunan = b.id_bangunan and c.id_jenis_bangunan != 1)) and c.id_bangunan = {$this->id_bendung}\n"
        . "where b.id_jenis_bangunan != ".JB_MERCU." and a.tanggal_laporan = {$tanggal_laporan}\n"
        . "order by b.nama_bangunan asc\n"
        ;
        $row = $this->db->query($sql);
        if (!$row) {
            return false;
        }
        $this->row_bangunan = $row;

        if ($row->numRows() == 0) {
            return false;
        }

        $sql_select = "";
        while ($r = $row->fetchRow()) {
            $sql_select .= ""
               . "	sum(case when b.id_bangunan = ".$r[0]." then a.tinggi_air else null end) as tinggi_".$r[0].",\n"
               . "	sum(case when b.id_bangunan = ".$r[0]." then a.debit else null end) as debit_".$r[0].",\n"
            ;
        }
        $sql_select = substr($sql_select, 0, -2) . "\n";

        $sql = ""
        . "-- hitung avg per tanggal, relasikan ke diri sendiri jika bukan `bendung`\n"
        . "select extract(day from a.tanggal) tgl,\n"
        . "	avg(a.debit) as debit_sungai,\n"
        . "	sum(case when b.id_jenis_bangunan = ".JB_MERCU." then a.tinggi_air else null end) as tinggi_mercu,\n"
        . "	sum(case when b.id_jenis_bangunan = ".JB_MERCU." then a.debit else null end) as debit_mercu,\n"
        . $sql_select
        // . "	sum(case when b.id_bangunan = 12 then a.tinggi_air else 0 end) as tinggi_12,\n"
        // . "	sum(case when b.id_bangunan = 12 then a.debit else 0 end) as debit_12,\n"
        // . "	sum(case when b.id_bangunan = 14 then a.tinggi_air else 0 end) as tinggi_14,\n"
        // . "	sum(case when b.id_bangunan = 14 then a.debit else 0 end) as debit_14\n"
        . "from tb_pengukuran a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        . "join tb_bangunan c on (c.id_bangunan = b.id_bangunan_rel or (c.id_bangunan = b.id_bangunan and c.id_jenis_bangunan != 1)) and c.id_bangunan = {$this->id_bendung}\n"
        . "where a.tanggal_laporan = {$tanggal_laporan}\n"
        . "group by a.tanggal\n"
        ;
        $row = $this->db->query($sql);
        if (!$row) {
            return false;
        }
        $this->row_avg = $row;

        $sql = ""
        . "-- hitung avg bulanan / 5 harian\n"
        . "select\n"
        . "	avg(debit_sungai) as avg_sungai,\n"
        . (
            date('d', $periode) == 1 ? ""
      . "	avg(case when tgl <= 5 then debit_sungai else null end)::numeric(10,2) as avg_1,\n"
      . "	avg(case when tgl >= 6 and tgl <= 10 then debit_sungai else null end)::numeric(10,2) as avg_2,\n"
      . "	avg(case when tgl >= 11 then debit_sungai else null end)::numeric(10,2) as avg_3\n"
      : ""
      . "	avg(case when tgl <= 20 then debit_sungai else null end)::numeric(10,2) as avg_1,\n"
      . "	avg(case when tgl >= 21 and (tgl <= 25 or bln = 2) then debit_sungai else null end)::numeric(10,2) as avg_2,\n"
      . "	avg(case when (tgl >= 26 and bln != 2) then debit_sungai else null end)::numeric(10,2) as avg_3\n"
        )
        . "from (\n"
        . "select a.tanggal,\n"
        . "	extract(day from a.tanggal) as tgl,\n"
        . "	extract(month from a.tanggal) as bln,\n"
        . "	avg(a.debit) as debit_sungai\n"
        . "from tb_pengukuran a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        . "join tb_bangunan c on c.id_bangunan = b.id_bangunan_rel and c.id_bangunan = {$this->id_bendung}\n"
        . "where a.tanggal_laporan = {$tanggal_laporan}\n"
        . "group by a.tanggal\n"
        . ") a\n"
        ;
        $row = $this->db->query($sql);
        if (!$row) {
            return false;
        }
        $this->row_avg_bulanan = $row;

        // TODO: put values avg_bulanan to hitung
        $values = [];
        $r = $row->fetchRow();
        $kode_db = ['RR', 'M1', 'M2', 'M3'];
        $i = 0;
        foreach ($r as $d) {
            $values[] = $kode_db[$i++].': '.str2($d);
        }
        $tb_hitung->update_debit_sungai($values);

        return $this->row_avg;
    }

    public function proses_print($row, $periode, $awal, $akhir)
    {

        // kolom bangunan
        $kolom = $this->row_bangunan->numRows();
        $jml_kolom = 3;

        $tanggal_bulan = NAMA_BULAN[intval(date('m', $periode))]." ".date('Y', $periode);
        $tanggal_periode = PERIODE_BULAN[(int)date('d', $periode)];


        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR."/res/template/blanko-o8.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 08-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
        $tb_irigasi = $this->tb_irigasi;
        $nama_sungai = $tb_irigasi->nama_saluran;
        $nama_bendung = $tb_irigasi->nama_bangunan;
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;
        $periode_bulan = "Periode: ".$tanggal_periode;
        $periode_air = "Bulan: ".$tanggal_bulan;
        $tanggal_hari_ini = tanggal_sekarang();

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
        $sheet->setCellValueByColumnAndRow(2, $b++, ": ".$nama_sungai);
        $sheet->setCellValueByColumnAndRow(2, $b++, ": ".$nama_bendung);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".$nama_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".$kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".str2($luas_potensial)." Ha");
        $sheet->SetCellValueByColumnAndRow(2, $b++, ": ".str2($luas_fungsional)." Ha");
        //
        $b = 10;
        $sheet->SetCellValueByColumnAndRow(7, $b, $periode_bulan);
        $sheet->SetCellValueByColumnAndRow(8, $b, $periode_air);

        $b = 12;
        $i = 3;
        $this->row_bangunan->seek(0);
        while ($r = $this->row_bangunan->fetchRow()) {
            $sheet->SetCellValueByColumnAndRow($i, $b, $r[2]);
            $i += 2;
        }

        $bs = date('d', $awal);
        $ba = date('d', $akhir);
        $b = 15;
        for ($i = 0; $i < (date('d', $akhir) - $bs + 1); $i++) {
            $sheet->SetCellValueByColumnAndRow(0, $b + $i, $bs + $i);
        }

        if (date('m', $awal) != 2) {
            $i = 10 + $b - 1;
            $sheet->getStyleByColumnAndRow(0, $i, 10, $i)->applyFromArray($border_bottom);
        }
        $i = $ba + $b - $bs;
        $sheet->getStyleByColumnAndRow(0, $i, 10, $i)->applyFromArray($border_bottom);

        $this->row_avg_bulanan->seek(0);
        $r = $this->row_avg_bulanan->fetchRow();
        $sheet->SetCellValueByColumnAndRow(10, $b + 16, str2($r[0]));
        $sheet->SetCellValueByColumnAndRow(10, $b, str2($r[1]));
        $sheet->SetCellValueByColumnAndRow(10, $b + 5, str2($r[2]));
        if (date('m', $awal) != 2) {
            $sheet->SetCellValueByColumnAndRow(10, $b + 10, str2($r[3]));
        }

        // cetak isi tabel
        $row->seek(0);
        while (($r = $row->fetchRow()) != null) {
            $j = $r[0] - $bs + $b;
            $sheet->SetCellValueByColumnAndRow(4 + $jml_kolom * 2 - 1, $j, str2($r[1]));
            if ($this->ada_mercu) {
                $sheet->SetCellValueByColumnAndRow(1, $j, str2($r[2]));
                $sheet->SetCellValueByColumnAndRow(2, $j, str2($r[3]));
            }
            for ($i = 0; $i < $kolom; $i++) {
                $sheet->SetCellValueByColumnAndRow(4 + $i * 2 - 1, $j, str2($r[$i * 2 + 4]));
                $sheet->SetCellValueByColumnAndRow(4 + $i * 2, $j, str2($r[$i * 2 + 5]));
            }
        }

        $b = 34;
        $sheet->setCellValueByColumnAndRow(10, $b, $tanggal_hari_ini);
        $sheet->getStyleByColumnAndRow(10, $b)->applyFromArray($alignment_right);
        $sheet->getStyleByColumnAndRow(8, $b, 10, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(3, $b, "Pengamat / SUP");
        $sheet->setCellValueByColumnAndRow(8, $b, "Petugas Operasi Bendung");
        $b++;
        $sheet->getStyleByColumnAndRow(3, $b, 5, $b)->applyFromArray($border_bottom);
        $sheet->getStyleByColumnAndRow(8, $b, 10, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(3, $b, "Tanda Tangan:");
        $sheet->setCellValueByColumnAndRow(8, $b, "Tanda Tangan:");
        $b += 5;
        $sheet->setCellValueByColumnAndRow(3, $b, "Nama:");
        $sheet->setCellValueByColumnAndRow(8, $b, "Nama:");
        $b++;
        $sheet->setCellValueByColumnAndRow(3, $b, "NIP:");
        $sheet->setCellValueByColumnAndRow(8, $b, "NIP:");

        // print excel
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");

    }

    // function copy_line(PHPExcel_Worksheet $sheet, $b) {
    //    $width = 12;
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

        include_once app_data_file("irigasi");
        $this->tb_irigasi = new DIrigasi();
        $this->tb_irigasi->get_by_bangunan($this->id_bendung);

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
