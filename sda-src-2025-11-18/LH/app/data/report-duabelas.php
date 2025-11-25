<?php

class DReportDuaBelas extends DTable
{
    public $id_report = "duableas";
    public $masa_tahun;
    public $jumlah_ws;
    public $tahun_tanam;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->masa_tahun    = @$userdata['masa_tahun'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['masa_tahun'] = $this->masa_tahun;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung()
    {
        $sql = ""
        . "-- hitung tahun_tanam\n"
        . "select concat(date_part('year', min(c.tanggal_laporan)), ' / ', date_part('year', max(c.tanggal_laporan))) tahun_tanam\n"
        . "from tb_masa a\n"
        . "join tb_masa b on b.periode_tahun = a.periode_tahun\n"
        . "join tb_masa_i c on c.id_masa = b.id_masa\n"
        . "where a.id_masa = {$this->masa_tahun}\n"
        ;
        $r = $this->db->query_single($sql);
        $this->tahun_tanam = $r['tahun_tanam'];

        $sql = ""
        . "-- hitung jumlah ws\n"
        . "select count(distinct d.id_ws) jumlah_ws\n"
        . "from tb_bangunan a\n"
        // . "join tb_saluran b on b.id_saluran = a.id_saluran\n"
        . "join tb_irigasi c on c.id_irigasi = a.id_irigasi\n"
        . "join tb_ws d on d.id_ws = c.id_ws\n"
        ;
        $r = $this->db->query_single($sql);
        $this->jumlah_ws = $r['jumlah_ws'];

        $sql = ""
        . "select a.id_kabkota, a.nama_kabkota, greatest(u.jumlah_di, r.jumlah_di) as jumlah_di\n"
        . "	, u_luas_sawah, u_padi_1, u_padi_2, u_padi_3, u_palawija_1, u_palawija_2, u_palawija_3, u_tebu_tua, u_tebu_muda, u_lain, u_jumlah, u_bero, r_padi_1, r_padi_2, r_padi_3, r_palawija_1, r_palawija_2, r_palawija_3, r_tebu_tua, r_tebu_muda, r_lain, r_jumlah, r_bero\n"
        . "	, k_padi, k_tebu, k_palawija, b_padi, b_tebu, b_palawija\n"
        . "from tb_kabkota a\n"
        . "left join (\n"
        . "	-- hitung luas tusulan\n"
        . "	select g.id_kabkota, sum(distinct d.id_irigasi) jumlah_di\n"
        . "		, sum(a.luas_tusulan) as u_luas_sawah\n"
        . "		, sum(case when d.periode_tanam = 1 and c.id_jenis_tanam = 1 then a.luas_tusulan else 0 end) as u_padi_1\n"
        . "		, sum(case when d.periode_tanam = 2 and c.id_jenis_tanam = 1 then a.luas_tusulan else 0 end) as u_padi_2\n"
        . "		, sum(case when d.periode_tanam = 3 and c.id_jenis_tanam = 1 then a.luas_tusulan else 0 end) as u_padi_3\n"
        . "		, sum(case when d.periode_tanam = 1 and c.id_jenis_tanam = 3 then a.luas_tusulan else 0 end) as u_palawija_1\n"
        . "		, sum(case when d.periode_tanam = 2 and c.id_jenis_tanam = 3 then a.luas_tusulan else 0 end) as u_palawija_2\n"
        . "		, sum(case when d.periode_tanam = 3 and c.id_jenis_tanam = 3 then a.luas_tusulan else 0 end) as u_palawija_3\n"
        . "		, sum(case when c.id_tanam = 6 then a.luas_tusulan else 0 end) as u_tebu_tua\n"
        . "		, sum(case when c.id_tanam = 4 or c.id_tanam = 5 then a.luas_tusulan else 0 end) as u_tebu_muda\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_tusulan else 0 end) as u_lain\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 5)\n"
        . "			then a.luas_tusulan else null end) as u_jumlah\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_tusulan else 0 end) as u_bero\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_masa e on e.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa d on d.id_masa = b.id_masa and d.periode_tahun = e.periode_tahun\n"
        . "	join tb_bangunan f on f.id_bangunan = b.id_bangunan join tb_desa k on k.id_desa = f.id_desa\n"
        . "	join tb_kecamatan g on g.id_kecamatan = k.id_kecamatan\n"
        . "	join tb_irigasi h on h.id_irigasi = d.id_irigasi\n"
        . "	join tb_ws i on i.id_ws = h.id_ws\n"
        . "	group by g.id_kabkota\n"
        . ") u on u.id_kabkota = a.id_kabkota\n"
        . "left join (\n"
        . "	-- hitung luas rencana\n"
        . "	select j.id_kabkota, sum(distinct g.id_irigasi) jumlah_di\n"
        . "		, sum(case when g.periode_tanam = 1 and c.id_jenis_tanam = 1 then a.luas_rencana else 0 end) as r_padi_1\n"
        . "		, sum(case when g.periode_tanam = 2 and c.id_jenis_tanam = 1 then a.luas_rencana else 0 end) as r_padi_2\n"
        . "		, sum(case when g.periode_tanam = 3 and c.id_jenis_tanam = 1 then a.luas_rencana else 0 end) as r_padi_3\n"
        . "		, sum(case when g.periode_tanam = 1 and c.id_jenis_tanam = 3 then a.luas_rencana else 0 end) as r_palawija_1\n"
        . "		, sum(case when g.periode_tanam = 2 and c.id_jenis_tanam = 3 then a.luas_rencana else 0 end) as r_palawija_2\n"
        . "		, sum(case when g.periode_tanam = 3 and c.id_jenis_tanam = 3 then a.luas_rencana else 0 end) as r_palawija_3\n"
        . "		, sum(case when c.id_tanam = 6 then a.luas_rencana else 0 end) as r_tebu_tua\n"
        . "		, sum(case when c.id_tanam = 4 or c.id_tanam = 5 then a.luas_rencana else 0 end) as r_tebu_muda\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_rencana else 0 end) as r_lain\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 5)\n"
        . "			then a.luas_rencana else null end) as r_jumlah\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_rencana else 0 end) as r_bero\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_kekeringan else 0 end) as k_padi\n"
        . "		, sum(case when c.id_jenis_tanam = 2 then a.luas_kekeringan else 0 end) as k_tebu\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) as k_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_kebanjiran else 0 end) as b_padi\n"
        . "		, sum(case when c.id_jenis_tanam = 2 then a.luas_kebanjiran else 0 end) as b_tebu\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) as b_palawija\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_rencana b on b.id_rencana = a.id_rencana\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_masa f on f.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa g on g.periode_tahun = f.periode_tahun\n"
        . "	join tb_masa_i d on d.id_masa = g.id_masa and d.tanggal_laporan = b.tanggal_laporan\n"
        . "	join tb_bangunan h on h.id_bangunan = b.id_bangunan join tb_desa o on o.id_desa = h.id_desa\n"
        . "	join tb_kecamatan j on j.id_kecamatan = o.id_kecamatan\n"
        . "	join tb_irigasi k on k.id_irigasi = d.id_irigasi\n"
        . "	join tb_ws e on e.id_ws = k.id_ws\n"
        . "	group by j.id_kabkota\n"
        . ") r on r.id_kabkota = a.id_kabkota\n"
        . "where u.jumlah_di is not null or r.jumlah_di is not null\n"
        . "order by a.nama_kabkota\n"
        ;
        return $this->db->query($sql);
    }

    public function proses_print($row)
    {
        include_once app_data_file("masa-tanam");
        $tb_masa = new DMasa();
        $tb_masa->id = $this->masa_tahun;

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o12.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 12-O ".$tb_masa->periode_tahun.".xlsx";

        $jumlah_ws = $this->jumlah_ws." Buah";
        $periode_tahun = $this->tahun_tanam;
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

        $sheet->setCellValueByColumnAndRow(2, $b, ": " . $jumlah_ws);
        $sheet->SetCellValueByColumnAndRow(24, $b++, ": " . $periode_tahun);
        //
        $b += 5;

        $seq = 0;
        $jumlah_irigasi = 0;
        $jumlah = array_fill(0, 29, 0);
        while ($r = $row->fetchRow()) {
            if ($seq++ > 0) {
                $this->insert_line($sheet, $b);
            }
            $sheet->SetCellValueByColumnAndRow(0, $b, $seq);
            $sheet->SetCellValueByColumnAndRow(1, $b, $r[1]);
            $sheet->SetCellValueByColumnAndRow(2, $b, $r[2]);
            $jumlah_irigasi += $r[2];
            for ($i = 0; $i < 29; $i++) {
                $jumlah[$i] += $r[3 + $i];
                $sheet->SetCellValueByColumnAndRow(3 + $i, $b, str2($r[3 + $i]));
            }
            $b++;
        }
        $b++;
        $sheet->SetCellValueByColumnAndRow(2, $b, $jumlah_irigasi);
        for ($i = 0; $i < 29; $i++) {
            $sheet->SetCellValueByColumnAndRow(3 + $i, $b, str2($jumlah[$i]));
        }

        $b += 2;
        $sheet->SetCellValueByColumnAndRow(27, $b++, $tanggal_hari_ini);

        // print excel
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

    // function copy_line(PHPExcel_Worksheet $sheet, $b) {
    //    $width = 32;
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
