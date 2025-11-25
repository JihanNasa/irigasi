<?php

class DReportSepuluh extends DTable
{
    public $id_report = "lima";
    public $id_irigasi;
    public $masa_tahun;
    // public $tanggal;
    public $tahun_ini;
    public $row_puncak;
    public $row_kerusakan;
    public $userdata;
    public const tmp = 'tmp_10';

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

    public function drop_tmp()
    {
        $this->db->query("drop table if exists ".self::tmp);
    }

    public function proses_hitung($periode)
    {

        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        $sql = ""
        . "CREATE TEMPORARY TABLE ".self::tmp."\n"
        . "as\n"
        . "select x.tanggal_laporan, padi_1, padi_2, padi_3, padi_4, palawija_1, palawija_2, palawija_3, tebu, lain, jumlah, bero\n"
        . "	, debit_tersedia, debit_pengambilan, limpas_bendung, q_hilang, q_suplesi, q_pintu_tersier, q_lain\n"
        . "	, faktor_k, debit_rencana, (debit_pengambilan + q_suplesi - q_hilang - q_pintu_tersier - q_lain)::numeric(10,2) as neraca\n"
        . "	, case when debit_rencana = 0 then 0 else (debit_pengambilan / debit_rencana * 100) end ::numeric(10,2) as q_ambil_rencana\n"
        . "from (\n"
        . "	select a.id_masa, a.tanggal_laporan\n"
        . "	from tb_masa_i a\n"
        . "	join tb_masa b on b.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa c on c.id_masa = a.id_masa and c.periode_tahun = b.periode_tahun and c.id_irigasi = b.id_irigasi\n"
        . ") x\n"
        . "left join (\n"
        . "	select c.tanggal_laporan\n"
        . "		, sum(case when e.periode_tanam = 1 and b.id_jenis_tanam = 1 then a.luas_rencana else null end) padi_1\n"
        . "		, sum(case when e.periode_tanam = 2 and b.id_jenis_tanam = 1 then a.luas_rencana else null end) padi_2\n"
        . "		, sum(case when e.periode_tanam = 2 and b.id_jenis_tanam = 4 then a.luas_rencana else null end) padi_3\n"
        . "		, sum(case when e.periode_tanam = 3 and b.id_jenis_tanam = 4 then a.luas_rencana else null end) padi_4\n"
        . "		, sum(case when e.periode_tanam = 1 and b.id_jenis_tanam = 3 then a.luas_rencana else null end) palawija_1\n"
        . "		, sum(case when e.periode_tanam = 2 and b.id_jenis_tanam = 3 then a.luas_rencana else null end) palawija_2\n"
        . "		, sum(case when e.periode_tanam = 3 and b.id_jenis_tanam = 3 then a.luas_rencana else null end) palawija_3\n"
        . "		, sum(case when b.id_jenis_tanam = 2 then a.luas_rencana else null end) tebu\n"
        . "		, sum(case when b.id_jenis_tanam = 5 then a.luas_rencana else null end) lain\n"
        . "		, sum(case when \n"
        . "			((e.periode_tanam = 1 or e.periode_tanam = 2) and b.id_jenis_tanam = 1)\n"
        . "			or ((e.periode_tanam = 2 or e.periode_tanam = 3) and b.id_jenis_tanam = 4)\n"
        . "			or (b.id_jenis_tanam = 3) or (b.id_jenis_tanam = 2) or (b.id_jenis_tanam = 5)\n"
        . "			then a.luas_rencana else null end) jumlah\n"
        . "		, sum(case when b.id_jenis_tanam = 10 then a.luas_rencana else null end) bero\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "	join tb_rencana c on c.id_rencana = a.id_rencana\n"
        . "	join tb_masa_i d on d.tanggal_laporan = c.tanggal_laporan\n"
        . "	join tb_masa e on e.id_masa = {$this->masa_tahun}\n"
        . "	join tb_masa f on f.id_masa = d.id_masa and f.periode_tahun = e.periode_tahun and f.id_irigasi = e.id_irigasi\n"
        . "	group by c.tanggal_laporan\n"
        . ") a on a.tanggal_laporan = x.tanggal_laporan\n"
        . "left join (\n"
        . "	-- hitung dari tb_hitung\n"
        . "	select a.tanggal_laporan, sum(a.q_tersedia) as debit_tersedia, sum(a.faktor_k) as faktor_k\n"
        . "	from tb_hitung a\n"
        . "	join (\n"
        . "		select a.id_irigasi\n"
        . "			, min(a.tanggal_awal)::date as tanggal_awal\n"
        . "			, max(a.tanggal_akhir)::date as tanggal_akhir\n"
        . "		from tb_masa a\n"
        . "		join tb_masa b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.id_masa = {$this->masa_tahun}\n"
        . "		group by a.id_irigasi\n"
        . "	) x on x.id_irigasi = a.id_irigasi and a.tanggal_laporan between x.tanggal_awal and x.tanggal_akhir\n"
        . "	group by a.tanggal_laporan\n"
        . ") b on b.tanggal_laporan = x.tanggal_laporan\n"
        . "left join (\n"
        . "	-- hitung dari blanko-o8\n"
        . "	select a.tanggal_laporan\n"
        . "		, sum(case when b.id_jenis_bangunan != 5 then a.debit else null end) as debit_pengambilan\n"
        . "		, sum(case when b.id_jenis_bangunan = 5 then a.debit else null end) as limpas_bendung\n"
        . "	from tb_pengukuran a\n"
        . "	join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        . "	join tb_bangunan c on c.id_bangunan = b.id_bangunan_rel -- and c.id_bangunan = 3\n"
        // . "	join tb_saluran d on d.id_saluran = c.id_saluran\n"
        . "	join tb_irigasi d on d.id_irigasi = c.id_irigasi\n"
        . "	join (\n"
        . "		select a.id_irigasi\n"
        . "			, min(a.tanggal_awal)::date as tanggal_awal\n"
        . "			, max(a.tanggal_akhir)::date as tanggal_akhir\n"
        . "		from tb_masa a\n"
        . "		join tb_masa b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.id_masa = {$this->masa_tahun}\n"
        . "		group by a.id_irigasi\n"
        . "	) x on x.id_irigasi = d.id_irigasi and a.tanggal_laporan between x.tanggal_awal and x.tanggal_akhir\n"
        . "	group by a.tanggal_laporan\n"
        . ") c on c.tanggal_laporan = x.tanggal_laporan\n"
        . "left join (\n"
        . "	-- hitung dari blanko-o7\n"
        . "	select a.tanggal_laporan\n"
        . "		, sum(a.q_hilang) as q_hilang\n"
        . "		, sum(a.q_suplesi) as q_suplesi\n"
        . "		, sum(a.q_pintu_tersier) as q_pintu_tersier\n"
        . "		, sum(a.q_lain) as q_lain\n"
        . "		, sum(a.q_diberikan) as debit_rencana\n"
        . "	from tb_setengah a\n"
        . "	join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "	join tb_saluran c on c.id_saluran = b.id_saluran\n"
        . "	join tb_irigasi c on c.id_irigasi = b.id_irigasi\n"
        . "	join (\n"
        . "		select a.id_irigasi\n"
        . "			, min(a.tanggal_awal)::date as tanggal_awal\n"
        . "			, max(a.tanggal_akhir)::date as tanggal_akhir\n"
        . "		from tb_masa a\n"
        . "		join tb_masa b on b.id_irigasi = a.id_irigasi and b.periode_tahun = a.periode_tahun and b.id_masa = {$this->masa_tahun}\n"
        . "		group by a.id_irigasi\n"
        . "	) x on x.id_irigasi = c.id_irigasi and a.tanggal_laporan between x.tanggal_awal and x.tanggal_akhir\n"
        . "	group by a.tanggal_laporan\n"
        . ") d on d.tanggal_laporan = x.tanggal_laporan\n"
        . "order by x.tanggal_laporan\n"
        ;
        $row = $this->db->command($sql);
        if (!$row) {
            return false;
        }

        $sql = ""
        . "-- hitung tahun\n"
        . "select concat('Tahun ', date_part('year', min(tanggal_laporan)),' s/d ', date_part('year', max(tanggal_laporan))) as tahun_ini from ".self::tmp."\n"
        ;
        $this->tahun_ini = $this->db->query_single($sql)['tahun_ini'];

        $sql = ""
        . "-- hitung puncak luas tanam\n"
        . "select \n"
        . "	max(padi_1) as padi_1, max(padi_2) as padi_2, max(padi_3) as padi_3, max(padi_4) as padi_4, max(palawija_1) as palawija_1, max(palawija_2) as palawija_2, max(palawija_3) as palawija_3, max(tebu) as tebu, max(lain) as lain, max(jumlah) as jumlah, max(bero) as bero, max(debit_tersedia) as debit_tersedia, max(debit_pengambilan) as debit_pengambilan, max(limpas_bendung) as limpas_bendung, max(q_hilang) as q_hilang, max(q_suplesi) as q_suplesi, max(q_pintu_tersier) as q_pintu_tersier, max(q_lain) as q_lain, max(faktor_k) as faktor_k, max(debit_rencana) as debit_rencana, max(neraca) as neraca, max(q_ambil_rencana) as q_ambil_rencana\n"
        . "from ".self::tmp."\n"
        ;
        $row = $this->db->query($sql);
        $this->row_puncak = $row->fetchRow();

        $sql = ""
        . "-- 2. hitung kerusakan tanam dan\n"
        . "-- 3. hitung rencana tanam\n"
        . "select \n"
        . "	  sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 1 then a.luas_kebanjiran else 0 end) b_padi_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 1 then a.luas_kebanjiran else 0 end) b_padi_2\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 4 then a.luas_kebanjiran else 0 end) b_padi_3\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 4 then a.luas_kebanjiran else 0 end) b_padi_4\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) b_palawija_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) b_palawija_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 3 then a.luas_kebanjiran else 0 end) b_palawija_3\n"
        . "	, sum(case when b.id_jenis_tanam = 2 then a.luas_kebanjiran else 0 end) b_tebu\n"
        . "	, sum(case when b.id_jenis_tanam = 5 then a.luas_kebanjiran else 0 end) b_lain\n"
        . "	, sum(case when \n"
        . "		((d.periode_tanam = 1 or d.periode_tanam = 2) and b.id_jenis_tanam = 1)\n"
        . "		or ((d.periode_tanam = 2 or d.periode_tanam = 3) and b.id_jenis_tanam = 4)\n"
        . "		or (b.id_jenis_tanam = 3) or (b.id_jenis_tanam = 2) or (b.id_jenis_tanam = 5)\n"
        . "		then a.luas_kebanjiran else null end) b_jumlah\n"
        . "	-- pemisah\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 1 then a.luas_kekeringan else 0 end) k_padi_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 1 then a.luas_kekeringan else 0 end) k_padi_2\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 4 then a.luas_kekeringan else 0 end) k_padi_3\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 4 then a.luas_kekeringan else 0 end) k_padi_4\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) k_palawija_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) k_palawija_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 3 then a.luas_kekeringan else 0 end) k_palawija_3\n"
        . "	, sum(case when b.id_jenis_tanam = 2 then a.luas_kekeringan else 0 end) k_tebu\n"
        . "	, sum(case when b.id_jenis_tanam = 5 then a.luas_kekeringan else 0 end) k_lain\n"
        . "	, sum(case when \n"
        . "		((d.periode_tanam = 1 or d.periode_tanam = 2) and b.id_jenis_tanam = 1)\n"
        . "		or ((d.periode_tanam = 2 or d.periode_tanam = 3) and b.id_jenis_tanam = 4)\n"
        . "		or (b.id_jenis_tanam = 3) or (b.id_jenis_tanam = 2) or (b.id_jenis_tanam = 5)\n"
        . "		then a.luas_kekeringan else null end) k_jumlah\n"
        . "	-- pemisah\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 1 then a.luas_rencana else 0 end) padi_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 1 then a.luas_rencana else 0 end) padi_2\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 4 then a.luas_rencana else 0 end) padi_3\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 4 then a.luas_rencana else 0 end) padi_4\n"
        . "	, sum(case when d.periode_tanam = 1 and b.id_jenis_tanam = 3 then a.luas_rencana else 0 end) palawija_1\n"
        . "	, sum(case when d.periode_tanam = 2 and b.id_jenis_tanam = 3 then a.luas_rencana else 0 end) palawija_2\n"
        . "	, sum(case when d.periode_tanam = 3 and b.id_jenis_tanam = 3 then a.luas_rencana else 0 end) palawija_3\n"
        . "	, sum(case when b.id_jenis_tanam = 2 then a.luas_rencana else 0 end) tebu\n"
        . "	, sum(case when b.id_jenis_tanam = 5 then a.luas_rencana else 0 end) lain\n"
        . "	, sum(case when \n"
        . "		((d.periode_tanam = 1 or d.periode_tanam = 2) and b.id_jenis_tanam = 1)\n"
        . "		or ((d.periode_tanam = 2 or d.periode_tanam = 3) and b.id_jenis_tanam = 4)\n"
        . "		or (b.id_jenis_tanam = 3) or (b.id_jenis_tanam = 2) or (b.id_jenis_tanam = 5)\n"
        . "		then a.luas_rencana else null end) jumlah\n"
        . "	, sum(case when b.id_jenis_tanam = 10 then a.luas_rencana else 0 end) bero\n"
        . "from tb_rencana_i a\n"
        . "join tb_tanam b on b.id_tanam = a.id_tanam\n"
        . "join tb_rencana c on c.id_rencana = a.id_rencana\n"
        . "join tb_masa_i f on f.tanggal_laporan = c.tanggal_laporan\n"
        . "join tb_masa d on d.id_masa = {$this->masa_tahun}\n"
        . "join tb_masa e on e.id_masa = f.id_masa and e.periode_tahun = d.periode_tahun and e.id_irigasi = d.id_irigasi\n"
        ;
        $row = $this->db->query($sql);
        if (!$row) {
            return false;
        }
        $this->row_kerusakan = $row->fetchRow();

        $sql = ""
        . "select extract('month' from tanggal_laporan) as bulan, * from ".self::tmp."\n"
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
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o10.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 10-O ".$tb_masa->periode_tahun.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;

        // $periode_tahun = "Periode Masa Tanam: Tahun ".periode_tahun($tb_masa->tanggal_awal_1)."/".periode_tahun($tb_masa->tanggal_akhir_3);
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

        $sheet->setCellValueByColumnAndRow(3, $b++, ": " . $nama_irigasi);
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": " . $kode_irigasi);
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": " . str2($luas_potensial) . " Ha");
        $sheet->SetCellValueByColumnAndRow(3, $b++, ": " . str2($luas_fungsional) . " Ha");
        $b--;
        $b--;
        $sheet->setCellValueByColumnAndRow(5, $b++, $this->tahun_ini);



        $b = 14;
        $row->seek(0);
        $f = true;
        while (($r = $row->fetchRow()) != null) {
            if ($f) {
                $sheet->setCellValueByColumnAndRow(0, $b, NAMA_BULAN[$r[0]]);
            }
            $f = !$f;
            for ($i = 0; $i < 11; $i++) {
                $sheet->setCellValueByColumnAndRow(2 + $i, $b, $r[2 + $i]);
            }
            for ($i = 0; $i < 9; $i++) {
                $sheet->setCellValueByColumnAndRow(14 + $i, $b, $r[13 + $i]);
            }

            $sheet->setCellValueByColumnAndRow(24 + 0, $b, $r[22 + 0]);
            $sheet->setCellValueByColumnAndRow(24 + 1, $b, $r[22 + 1]);
            $b++;
        }

        $b = 38;
        $r = $this->row_puncak;
        for ($i = 0; $i < 11; $i++) {
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, $r[$i]);
        }
        for ($i = 0; $i < 9; $i++) {
            $sheet->setCellValueByColumnAndRow(14 + $i, $b, $r[11 + $i]);
        }
        $sheet->setCellValueByColumnAndRow(24 + 0, $b, $r[20 + 0]);
        $sheet->setCellValueByColumnAndRow(24 + 1, $b, $r[20 + 1]);

        $b = 42;
        $i = 0;
        $sheet->setCellValueByColumnAndRow(17 + $i++, $b, $r[0]);
        $sheet->setCellValueByColumnAndRow(17 + $i++, $b, $r[1]);
        $sheet->setCellValueByColumnAndRow(17 + $i++, $b, $r[3]);
        $sheet->setCellValueByColumnAndRow(17 + $i++, $b, $r[4] + $r[5] + $r[6]);
        $sheet->setCellValueByColumnAndRow(17 + $i++, $b, $r[7] + $r[8]);

        $b = 43;
        $r = $this->row_kerusakan;
        for ($i = 0; $i < 10; $i++) {
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, $r[$i]);
        }
        $b++;
        for ($i = 0; $i < 10; $i++) {
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, $r[10 + $i]);
        }
        $b++;
        $b++;
        $b++;
        for ($i = 0; $i < 11; $i++) {
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, $r[20 + $i]);
        }

        $sheet->setCellValueByColumnAndRow(22, 48, $tanggal_hari_ini);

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
        $this->drop_tmp();
        $this->db->transaction_begin();

        $row = $this->proses_hitung($periode);

        $this->db->transaction_end();

        if ($row) {
            $this->proses_print($periode, $row);
        }
        $this->drop_tmp();
        return $row;
    }

}
