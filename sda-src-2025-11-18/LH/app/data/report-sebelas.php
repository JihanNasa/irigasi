<?php

class DReportSebelas extends DTable
{
    public $id_report = "sebelas";
    public $id_ws;
    public $id_masa;
    // public $tanggal;
    public $row_keputusan;
    public $row_realisasi;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_ws = @$userdata['id_ws'];
        $this->id_masa    = @$userdata['id_masa'];
        // $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_ws'] = $this->id_ws;
        $userdata['id_masa'] = $this->id_masa;
        // $userdata['tanggal'] = $this->tanggal;
        $this->ses->save_userdata($userdata);
    }

    public function proses_hitung()
    {

        $sql = ""
        . "select c.kode_di\n"
        . "	, s.sup, a.nama_bangunan, s.mantri\n"
        . "	, a.id_bangunan\n"
        . "	, u_luas_sawah, u_padi, u_tebu_lama, u_tebu_baru, u_palawija, u_lain, u_jumlah, u_bero\n"
        . "	, r_padi_izin, r_padi_tak, r_tebu, r_palawija, r_lain, r_jumlah, r_bero\n"
        . "	, k_padi_izin, k_palawija, k_tebu, b_padi_izin, b_palawija, b_tebu\n"
        . "from tb_bangunan a\n"
        // . "join tb_saluran b on b.id_saluran = a.id_saluran\n"
        . "join tb_irigasi c on c.id_irigasi = a.id_irigasi and c.id_ws = {$this->id_ws}\n"
        . "left join (\n"
        . "	-- hitung luas tusulan\n"
        . "	select b.id_bangunan\n"
        . "		, sum(a.luas_tusulan) as u_luas_sawah\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_tusulan else 0 end) as u_padi\n"
        . "		, sum(case when c.id_tanam = 5 or c.id_tanam = 6 then a.luas_tusulan else 0 end) as u_tebu_lama\n"
        . "		, sum(case when c.id_tanam = 4 then a.luas_tusulan else 0 end) as u_tebu_baru\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_tusulan else 0 end) as u_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_tusulan else 0 end) as u_lain\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 5)\n"
        . "			then a.luas_tusulan else null end) as u_jumlah\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_tusulan else 0 end) as u_bero\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_masa f on f.id_masa = {$this->id_masa}\n"
        . "	join tb_masa d on d.id_masa = b.id_masa and d.periode_tahun = f.periode_tahun and d.periode_tanam = f.periode_tanam\n"
        . "	join tb_irigasi e on e.id_irigasi = d.id_irigasi and e.id_ws = {$this->id_ws}\n"
        . "	group by b.id_bangunan\n"
        . ") u on u.id_bangunan = a.id_bangunan\n"
        . "left join (\n"
        . "	-- hitung luas rencana\n"
        . "	select b.id_bangunan\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_rencana else 0 end) as r_padi_izin\n"
        . "		, sum(case when c.id_jenis_tanam = 4 then a.luas_rencana else 0 end) as r_padi_tak\n"
        . "		, sum(case when c.id_jenis_tanam = 2 then a.luas_rencana else 0 end) as r_tebu\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_rencana else 0 end) as r_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_rencana else 0 end) as r_lain\n"
        . "		, sum(case when (c.id_jenis_tanam = 1 or c.id_jenis_tanam = 2 or c.id_jenis_tanam = 3 or c.id_jenis_tanam = 4 or c.id_jenis_tanam = 5)\n"
        . "			then a.luas_rencana else null end) as r_jumlah\n"
        . "		, sum(case when c.id_jenis_tanam = 10 then a.luas_rencana else 0 end) as r_bero\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_kekeringan else 0 end) as k_padi_izin\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) as k_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 2 then a.luas_kekeringan else 0 end) as k_tebu\n"
        . "		, sum(case when c.id_jenis_tanam = 1 then a.luas_kebanjiran else 0 end) as b_padi_izin\n"
        . "		, sum(case when c.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) as b_palawija\n"
        . "		, sum(case when c.id_jenis_tanam = 2 then a.luas_kebanjiran else 0 end) as b_tebu\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_rencana b on b.id_rencana = a.id_rencana\n"
        . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
        . "	join tb_masa f on f.id_masa = {$this->id_masa}\n"
        . "	join tb_masa g on g.periode_tanam = f.periode_tanam and g.periode_tahun = f.periode_tahun\n"
        . "	join tb_masa_i d on d.id_masa = g.id_masa and d.tanggal_laporan = b.tanggal_laporan\n"
        . "	join tb_irigasi e on e.id_irigasi = g.id_irigasi and e.id_ws = {$this->id_ws}\n"
        . "	group by b.id_bangunan\n"
        . ") r on r.id_bangunan = a.id_bangunan\n"
        . "left join (\n"
        . "	select a.id_bangunan, string_agg(sup, ', ') as sup, string_agg(mantri, ', ') as mantri\n"
        . "	from (\n"
        . "		select distinct a.id_bangunan, g.member_name as mantri, i.member_name as sup\n"
        . "			from tb_tusulan a\n"
        . "			join tb_masa j on j.id_masa = {$this->id_masa}\n"
        . "			join tb_masa b on b.id_masa = a.id_masa and j.periode_tahun = b.periode_tahun and j.periode_tanam = b.periode_tanam\n"
        . "			join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_ws = {$this->id_ws}\n"
        . "			join pr_user g on g.id_user = a.user_created\n"
        . "			left join pr_tugas h on h.id_tugas = g.id_tugas\n"
        . "			left join pr_user i on i.id_user = h.id_pimpinan_user\n"
        . "		union\n"
        . "		select distinct a.id_bangunan, g.member_name as mantri, i.member_name as sup\n"
        . "			from tb_rencana a\n"
        . "			join tb_masa j on j.id_masa = {$this->id_masa}\n"
        . "			join tb_masa k on k.periode_tahun = j.periode_tahun and k.periode_tanam = j.periode_tanam\n"
        . "			join tb_masa_i b on b.tanggal_laporan = a.tanggal_laporan and b.id_masa = k.id_masa\n"
        . "			join tb_irigasi c on c.id_irigasi = k.id_irigasi and c.id_ws = {$this->id_ws}\n"
        . "			join pr_user g on g.id_user = a.user_created\n"
        . "			left join pr_tugas h on h.id_tugas = g.id_tugas\n"
        . "			left join pr_user i on i.id_user = h.id_pimpinan_user\n"
        . "	) a\n"
        . "	group by a.id_bangunan\n"
        . ") s on s.id_bangunan = a.id_bangunan\n"
        . "where mantri is not null\n"
        . "order by c.id_irigasi, a.nama_bangunan, s.sup, s.mantri\n"
        ;
        return $this->db->query($sql);
    }

    public function proses_print($row)
    {
        include_once app_data_file("ws");
        $tb_ws = new DWilayahSungai();
        $tb_ws->id = $this->id_ws;
        include_once app_data_file("masa-tanam");
        $tb_masa = new DMasa();
        $tb_masa->id = $this->id_masa;

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o11.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 11-O ".$tb_masa->periode_tahun.".xlsx";

        $nama_ws = $tb_ws->nama_ws;
        $periode_mt = "MT".$tb_masa->periode_tanam;
        $periode_bulan = date("m Y", strtotime(tglToSQLDate($tb_masa->tanggal_awal))) . " s/d " . date("m Y", strtotime(tglToSQLDate($tb_masa->tanggal_akhir)));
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

        $sheet->setCellValueByColumnAndRow(3, $b++, ": " . $nama_ws);
        $b++;
        //
        $sheet->SetCellValueByColumnAndRow(0, $b, "Masa Tanam: " . $periode_mt);
        $sheet->SetCellValueByColumnAndRow(3, $b, "Bulan : " . $periode_bulan);
        $b += 6;

        $seq = 0;
        $no = 0;
        $di = "";
        $sup = "";
        while ($r = $row->fetchRow()) {
            if ($seq++ > 0) {
                $this->insert_line($sheet, $b);
            }
            if ($di != $r[0]) {
                $no++;
                $di = $r[0];
                $sup = "";
                $sheet->SetCellValueByColumnAndRow(0, $b, $no);
                $sheet->SetCellValueByColumnAndRow(1, $b, $r[0]);
            }
            if ($sup != $r[1]) {
                $sup = $r[1];
                $sheet->SetCellValueByColumnAndRow(2, $b, $r[1]);
            }
            $sheet->SetCellValueByColumnAndRow(3, $b, $r[2]);
            for ($i = 0; $i < 21; $i++) {
                $sheet->SetCellValueByColumnAndRow(4 + $i, $b, $r[5 + $i]);
            }
            $b++;
        }

        $b += 4;
        $sheet->SetCellValueByColumnAndRow(22, $b++, $tanggal_hari_ini);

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
    //    $width = 25;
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
