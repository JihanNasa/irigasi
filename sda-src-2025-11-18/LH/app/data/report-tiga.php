<?php

class DReportTiga extends DTable
{
    public $id_report = "lima";
    public $id_irigasi;
    public $masa_tahun;
    public $tanggal;
    public $satu_periode_mt = 0;
    public $jumlah_kolom;
    public $mantri;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        $this->masa_tahun = @$userdata['masa_tahun'];
        // $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
        $userdata['masa_tahun'] = $this->masa_tahun;
        // $userdata['tanggal'] = $this->tanggal;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung($periode)
    {

        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        $sql = ""
        . "-- colect data berdasarkan bangunan\n"
        . "select s.sup\n"
        . "	-- , s.mantri\n"
        . "	, a.nama_bangunan,\n"
        . "	luas_fungsional,\n"
        . "	padi_1, padi_2, padi_3, \n"
        . "	palawija_1, palawija_2, palawija_3,\n"
        . "	tebu_ada, tebu_yad,\n"
        . "	lain_1, lain_2, lain_3,\n"
        . "	bero_1, bero_2, bero_3,\n"
        . "	jumlah_luas,\n"
        . "	TO_CHAR(d.tanggal_awal::date, 'dd/mm/yyyy'), TO_CHAR(d.tanggal_akhir::date, 'dd/mm/yyyy')\n"
        . "from tb_bangunan a\n"
        . "join ( \n"
        . "	select\n"
        . "	e.id_bangunan, e.nama_bangunan\n"
        . "	, sum(a.luas_keputusan) as jumlah_luas\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 1 then a.luas_keputusan else 0 end) padi_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 1 then a.luas_keputusan else 0 end) padi_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 1 then a.luas_keputusan else 0 end) padi_3\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 3 then a.luas_keputusan else 0 end) palawija_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 3 then a.luas_keputusan else 0 end) palawija_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 3 then a.luas_keputusan else 0 end) palawija_3\n"
        . "	, sum(case when b.id_tanam = 5 or b.id_tanam = 6 then a.luas_keputusan else 0 end) tebu_ada\n"
        . "	, sum(case when b.id_tanam = 4 then a.luas_keputusan else 0 end) tebu_yad\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 5 then a.luas_keputusan else 0 end) lain_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 5 then a.luas_keputusan else 0 end) lain_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 5 then a.luas_keputusan else 0 end) lain_3\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 10 then a.luas_keputusan else 0 end) bero_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 10 then a.luas_keputusan else 0 end) bero_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 10 then a.luas_keputusan else 0 end) bero_3\n"
        . "	, min(d.tanggal_awal) as tanggal_awal, max(d.tanggal_akhir) as tanggal_akhir\n"
        . "	from tb_keputusan_i a\n"
        . "	join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "	join tb_keputusan c on c.id_keputusan = a.id_keputusan\n"
        . "	join tb_masa f on f.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa d on d.id_masa = c.id_masa and d.periode_tahun = f.periode_tahun and d.id_irigasi = f.id_irigasi\n"
        . "	join tb_bangunan e on e.id_bangunan = c.id_bangunan\n"
        . "	group by e.id_bangunan\n"
        . ") d on d.id_bangunan = a.id_bangunan\n"
        . "join (\n"
        . "	-- hitung luas fungsional berdasarkan `usulan`\n"
        . "	select\n"
        . "	e.id_bangunan\n"
        . "	, sum(a.luas_tusulan) as luas_fungsional\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "	join tb_tusulan c on c.id_tusulan = a.id_tusulan\n"
        . "	join tb_masa f on f.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa d on d.id_masa = c.id_masa and d.periode_tahun = f.periode_tahun and d.id_irigasi = f.id_irigasi\n"
        . "	join tb_bangunan e on e.id_bangunan = c.id_bangunan\n"
        . "	group by e.id_bangunan\n"
        . "	-- -- hitung luas fungsional berdasarkan `petak`\n"
        . "	-- select b.id_bangunan as id_bangunan, sum(luas_tanah) as luas_fungsional\n"
        . "	-- from tb_petak a\n"
        . "	-- join (\n"
        . "	-- 	select distinct(a.id_petak), b.id_bangunan\n"
        . "	-- 	from tb_keputusan_i a\n"
        . "	-- 	join tb_keputusan b on b.id_keputusan = a.id_keputusan\n"
        . "	-- 	join tb_masa f on f.id_masa = 1\n"
        . "	-- 	join tb_masa c on c.id_masa = b.id_masa and c.periode_tahun = f.periode_tahun and c.id_irigasi = f.id_irigasi\n"
        . "	-- 	group by b.id_bangunan, a.id_petak\n"
        . "	-- ) b on b.id_petak = a.id_petak\n"
        . "	-- group by b.id_bangunan\n"
        . ") e on e.id_bangunan = a.id_bangunan\n"
        . "join (\n"
        . "	select string_agg(sup, ', ') as sup, string_agg(mantri, ', ') as mantri, a.id_bangunan\n"
        . "	from (\n"
        . "		select distinct a.id_bangunan, g.member_name as mantri, i.member_name as sup\n"
        . "		from tb_tusulan a\n"
        . "		join tb_masa b on b.id_masa = {$this->masa_tahun}\n"
        . "		join tb_masa c on c.id_masa = a.id_masa and c.periode_tahun = b.periode_tahun and c.id_irigasi = b.id_irigasi\n"
        . "		join pr_user g on g.id_user = a.user_created\n"
        . "		left join pr_tugas h on h.id_tugas = g.id_tugas\n"
        . "		left join pr_user i on i.id_user = h.id_pimpinan_user\n"
        . "		union\n"
        . "		select distinct a.id_bangunan, g.member_name as mantri, i.member_name as sup\n"
        . "		from tb_keputusan a\n"
        . "		join tb_masa b on b.id_masa = {$this->masa_tahun}\n"
        . "		join tb_masa c on c.id_masa = a.id_masa and c.periode_tahun = b.periode_tahun and c.id_irigasi = b.id_irigasi\n"
        . "		join pr_user g on g.id_user = a.user_created\n"
        . "		left join pr_tugas h on h.id_tugas = g.id_tugas\n"
        . "		left join pr_user i on i.id_user = h.id_pimpinan_user\n"
        . "	) a\n"
        . "	group by a.id_bangunan\n"
        . ") s on s.id_bangunan = a.id_bangunan\n"
        . "order by a.nama_bangunan, s.sup, s.mantri\n"
        ;
        return $row = $this->db->query($sql);
    }

    public function proses_print($periode, $row)
    {
        include_once app_data_file("irigasi");
        $tb_irigasi = new DIrigasi();
        $tb_irigasi->id = $this->id_irigasi;
        include_once app_data_file("masa-tanam");
        $tb_masa = new DMasa();
        $tb_masa->id = $this->masa_tahun;

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o3.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 03-O ".$tb_masa->periode_tahun.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;

        $periode_tahun = "Periode Masa Tanam: Tahun ".periode_tahun($tb_masa->tanggal_awal_1)."/".periode_tahun($tb_masa->tanggal_akhir_3);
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
        $b++;
        $sheet->SetCellValueByColumnAndRow(0, $b++, $periode_tahun);


        $b = 17;
        $seq = 1;
        $row->seek(0);
        $jumlah = array_fill(0, 16, 0);
        while (($r = $row->fetchRow()) != null) {
            if ($seq > 1) {
                $this->insert_line($sheet, $b);
            }
            $sheet->setCellValueByColumnAndRow(0, $b, $seq.".");
            $seq++;
            $sheet->setCellValueByColumnAndRow(1, $b, $r[0]);
            $sheet->setCellValueByColumnAndRow(2, $b, $r[1]);
            for ($i = 0; $i < 16; $i++) {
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
            for ($i = 0; $i < 16; $i++) {
                $sheet->setCellValueByColumnAndRow(3 + $i, $b, str2($jumlah[$i]));
            }
        }
        $b += 3;
        $sheet->setCellValueByColumnAndRow(21, $b, $tanggal_hari_ini);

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
            $this->proses_print($periode, $row);
        }
        return $row;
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
}
