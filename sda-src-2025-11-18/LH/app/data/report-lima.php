<?php

class DReportLima extends DTable
{
    public $id_report = "lima";
    public $id_irigasi;
    public $id_masa;
    public $tanggal;
    public $tanggal_laporan;
    // public $jumlah_kolom;
    public $row_faktor;
    public $mantri;
    public $userdata;

    public function __construct()
    {
        parent::__construct();

        $userdata = $this->ses->load_userdata(__CLASS__);
        $this->id_irigasi = @$userdata['id_irigasi'];
        $this->tanggal    = @$userdata['tanggal'];
        $this->userdata = $userdata;
    }

    public function save()
    {
        $userdata = $this->userdata;
        $userdata['id_irigasi'] = $this->id_irigasi;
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
        $this->id_masa = $tb->id;
        $tanggal_laporan = $this->escape(tglToSQLDate($tb->tanggal_laporan));

        $sql = ""
        . "-- hitung faktor konstanta kebutuhan air\n"
        . "select b.id_tanam\n"
        . "	, sum(case when e.periode_tanam=1 then b.satuan_kebutuhan_air else 0 end) as satuan_kebutuhan_air_1\n"
        . "	, sum(case when e.periode_tanam=2 then b.satuan_kebutuhan_air else 0 end) as satuan_kebutuhan_air_2\n"
        . "	, sum(case when e.periode_tanam=3 then b.satuan_kebutuhan_air else 0 end) as satuan_kebutuhan_air_3\n"
        . "from tb_faktor_i b\n"
        . "join tb_faktor c on c.id_faktor = b.id_faktor\n"
        . "join tb_masa d on d.id_masa = {$this->id_masa}\n"
        . "join tb_masa e on e.id_masa = c.id_masa and e.periode_tahun = d.periode_tahun and e.periode_tanam <= d.periode_tanam and e.id_irigasi = d.id_irigasi\n"
        . "where b.id_tanam <= 14\n"
        . "group by b.id_tanam\n"
        . "order by b.id_tanam\n"
        ;
        $this->row_faktor = $this->db->query($sql);

        $sql = ""
        . "-- hitung jumlah bangunan mantri/juru\n"
        . "select distinct b.id_bangunan, b.nomenklatur, b.nama_bangunan\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        ;
        $row = $this->db->query($sql);
        $this->mantri = [];
        $sql_select_1 = "";
        $sql_select_2 = "";
        $sql_select_3 = "";
        $sql_select_4 = "";
        $sql_select_5 = "";
        while ($r = $row->fetchRow()) {
            $this->mantri[] = $r[1];
            $id_bangunan = $r[0];
            $sql_select_1 .= ""
            .", sum(case when b.id_bangunan = {$id_bangunan} then g.luas_rencana else 0 end)\n"
            .", sum(case when b.id_bangunan = {$id_bangunan} then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
            ;
            $sql_select_2 .= ""
            .", 0, sum(case when b.id_bangunan = {$id_bangunan} then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
            ;
            $sql_select_3 .= ""
            .", 0, sum(case when b.id_bangunan = {$id_bangunan} then a.faktor_tersier else 0 end)\n"
            ;
            $sql_select_4 .= ""
            .", 0, sum(case when b.id_bangunan = {$id_bangunan} then g.luas_rencana * f.satuan_kebutuhan_air  * a.faktor_tersier else 0 end)\n"
            ;
            $sql_select_5 .= ""
            .", sum(case when b.id_bangunan = {$id_bangunan} then g.luas_kekeringan + g.luas_kebanjiran else 0 end), 0\n"
            ;
        }
        $sql = ""
        . "-- hitung rinci\n"
        . "select f.id_tanam\n"
        . "	, avg(f.satuan_kebutuhan_air)\n"
        . $sql_select_1
        // . "	, sum(case when b.id_bangunan = 2 then g.luas_rencana else 0 end)\n"
        // . "	, sum(case when b.id_bangunan = 2 then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
        // . "	, sum(case when b.id_bangunan = 3 then g.luas_rencana else 0 end)\n"
        // . "	, sum(case when b.id_bangunan = 3 then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "join tb_faktor e on e.id_masa = d.id_masa\n"
        . "join tb_faktor_i f on f.id_faktor = e.id_faktor and (f.id_tanam <= 10)\n"
        . "left join tb_rencana_i g on g.id_rencana = a.id_rencana and g.id_tanam = f.id_tanam\n"
        . "group by f.id_tanam\n"
        . "union all\n"
        . "-- hitung jumlah\n"
        . "select 11\n"
        . "	, 0\n"
        . $sql_select_2
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 2 then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 3 then g.luas_rencana * f.satuan_kebutuhan_air else 0 end)\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "join tb_faktor e on e.id_masa = d.id_masa\n"
        . "join tb_faktor_i f on f.id_faktor = e.id_faktor and (f.id_tanam <= 9)\n"
        . "left join tb_rencana_i g on g.id_rencana = a.id_rencana and g.id_tanam = f.id_tanam\n"
        . "union all\n"
        . "-- hitung faktor tersier\n"
        . "select 12\n"
        . "	, 0\n"
        . $sql_select_3
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 2 then a.faktor_tersier else 0 end)\n"
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 3 then a.faktor_tersier else 0 end)\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "union all\n"
        . "-- hitung jumlah * faktor tersier\n"
        . "select 13\n"
        . "	, 0\n"
        . $sql_select_4
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 2 then g.luas_rencana * f.satuan_kebutuhan_air * h.faktor_tersier else 0 end)\n"
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 3 then g.luas_rencana * f.satuan_kebutuhan_air  * h.faktor_tersier else 0 end)\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "join tb_faktor e on e.id_masa = d.id_masa\n"
        . "join tb_faktor_i f on f.id_faktor = e.id_faktor and (f.id_tanam <= 8)\n"
        . "left join tb_rencana_i g on g.id_rencana = a.id_rencana and g.id_tanam = f.id_tanam\n"
        // . "-- left join tb_usulan h on h.id_bangunan = a.id_bangunan and h.tanggal_laporan = d.tanggal_laporan\n"
        . "union all\n"
        . "-- hitung bencana\n"
        . "select 14\n"
        . "	, 0\n"
        . $sql_select_5
        // . "	, sum(case when b.id_bangunan = 2 then g.luas_kekeringan + g.luas_kebanjiran else 0 end)\n"
        // . "	, 0\n"
        // . "	, sum(case when b.id_bangunan = 3 then g.luas_kekeringan + g.luas_kebanjiran else 0 end)\n"
        // . "	, 0\n"
        . "from tb_rencana a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "left join tb_rencana_i g on g.id_rencana = a.id_rencana\n"
        . "order by id_tanam\n"
        ;
        return $row = $this->db->query($sql);
    }

    public function proses_print($row)
    {
        include_once app_data_file("irigasi");
        $tb_irigasi = new DIrigasi();
        $tb_irigasi->id = $this->id_irigasi;
        include_once app_data_file("masa-tanam");
        $tb_masa = new DMasa();
        $tb_masa->id = $this->id_masa;

        $periode = periode_tanggal($this->tanggal_laporan);
        $tanggal_bulan = NAMA_BULAN[intval(date('m', $periode))]." ".date('Y', $periode);
        $tanggal_periode = PERIODE_BULAN[(int)date('d', $periode)];


        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o5.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 05-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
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
        $b++;
        $b++;
        $sheet->SetCellValueByColumnAndRow(0, $b, "Periode : MT" . $periode_mt);
        $sheet->SetCellValueByColumnAndRow(2, $b, "Bulan : " . $periode_bulan);
        $sheet->SetCellValueByColumnAndRow(17, $b, $periode_air);
        $b++;
        $b++;
        $b++;
        $sheet->SetCellValueByColumnAndRow(3, $b, $tb_masa->periode_tanam == 1 ? "" : "MT" . $periode_mt);



        // $kolom = $this->jumlah_kolom;
        $kolom = count($this->mantri);

        for ($i = 0; $i < ($kolom - 10); $i++) {
            $this->copyRange($sheet, "W10:X41", 24 + $i * 2, 10);
        }
        // lanjut ke bikin garis tebal kanan
        $i = max($kolom - 1, 9);
        $sheet->getStyleByColumnAndRow(5 + ($i * 2), 11, 5 + ($i * 2), 42)->applyFromArray($border_right_medium);


        $b = 11;
        for ($i = 0; $i < $kolom; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + ($i * 2), $b, "Mantri / Juru\n" . $this->mantri[$i]);
        }

        $row_faktor = $this->row_faktor;

        $b += 6;
        $row->seek(0);

        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;
        $b++;

        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;
        $b++;

        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;

        // 4. gadu tanpa ijin
        $r = $row->fetchRow();
        $f = $row_faktor->fetchRow();
        $b++;
        $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        if ($periode_mt != 1) {
            $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        }
        for ($i = 0; $i < $kolom * 2; $i++) {
            $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
        }
        $b++;

        // 5. lain-lain
        $r = $row->fetchRow(); // $f = $row_faktor->fetchRow();
        $b++;
        // $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        // if ($periode_mt != 1) $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        for ($i = 0; $i < $kolom * 2; $i++) {
            if ($i % 2 == 0) {
                $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
            }
        }
        $b++;

        // 6. jumlah air di sawah
        $r = $row->fetchRow(); // $f = $row_faktor->fetchRow();
        $b++;
        // $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        // if ($periode_mt != 1) $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        for ($i = 0; $i < $kolom * 2; $i++) {
            if ($i % 2 == 1) {
                $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
            }
        }
        $b++;

        // 7. faktor tersier
        $r = $row->fetchRow(); // $f = $row_faktor->fetchRow();
        $b++;
        // $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        // if ($periode_mt != 1) $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        for ($i = 0; $i < $kolom * 2; $i++) {
            if ($i % 2 == 1) {
                $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
            }
        }
        $b++;

        // 8. kebutuhan air di pintu tersier
        $r = $row->fetchRow(); // $f = $row_faktor->fetchRow();
        $b++;
        // $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        // if ($periode_mt != 1) $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        for ($i = 0; $i < $kolom * 2; $i++) {
            if ($i % 2 == 1) {
                $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
            }
        }
        $b++;

        // 9. kerusakan tanam (banjir/kering)
        $r = $row->fetchRow(); // $f = $row_faktor->fetchRow();
        $b++;
        // $sheet->setCellValueByColumnAndRow(2, $b, str3($f[1]));
        // if ($periode_mt != 1) $sheet->setCellValueByColumnAndRow(3, $b, str3($f[2 + $periode_mt]));
        for ($i = 0; $i < $kolom * 2; $i++) {
            if ($i % 2 == 0) {
                $sheet->setCellValueByColumnAndRow(4 + $i, $b, str2($r[$i + 2]));
            }
        }
        $b++;

        $b += 6;

        $sheet->setCellValueByColumnAndRow(19, $b, $tanggal_hari_ini);
        $sheet->getStyleByColumnAndRow(19, $b)->applyFromArray($alignment_right);
        $sheet->getStyleByColumnAndRow(16, $b, 19, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(16, $b, "Pengamat / SUP");
        $b++;
        $sheet->getStyleByColumnAndRow(16, $b, 19, $b)->applyFromArray($border_bottom);
        $b++;
        $sheet->setCellValueByColumnAndRow(16, $b++, "Tanda Tangan:");
        $b++;
        $b++;
        $sheet->setCellValueByColumnAndRow(16, $b++, "Jabatan Dinas:");
        $b++;
        $b++;
        $sheet->setCellValueByColumnAndRow(16, $b++, "Nama:");
        $sheet->setCellValueByColumnAndRow(16, $b++, "NIP:");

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

    public function copyRange(PHPExcel_Worksheet $sheet, $srcRange, /*$dstCell*/ $destColumnStart, $destRowStart)
    {
        // Validate source range. Examples: A2:A3, A2:AB2, A27:B100
        if (!preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $srcRange, $srcRangeMatch)) {
            // Wrong source range
            return;
        }
        // Validate destination cell. Examples: A2, AB3, A27
        // if (!preg_match('/^([A-Z]+)(\d+)$/', $dstCell, $destCellMatch)) {
        //    // Wrong destination cell
        //    return;
        // }

        $srcColumnStart = $srcRangeMatch[1];
        $srcRowStart = $srcRangeMatch[2];
        $srcColumnEnd = $srcRangeMatch[3];
        $srcRowEnd = $srcRangeMatch[4];

        // $destColumnStart = $destCellMatch[1];
        // $destRowStart = $destCellMatch[2];

        // For looping purposes we need to convert the indexes instead
        // Note: We need to subtract 1 since column are 0-based and not 1-based like this method acts.

        $srcColumnStart = PHPExcel_Cell::columnIndexFromString($srcColumnStart) - 1;
        $srcColumnEnd = PHPExcel_Cell::columnIndexFromString($srcColumnEnd) - 1;
        // $destColumnStart = PHPExcel_Cell::columnIndexFromString($destColumnStart) - 1;

        $rowCount = 0;
        for ($row = $srcRowStart; $row <= $srcRowEnd; $row++) {
            $colCount = 0;
            for ($col = $srcColumnStart; $col <= $srcColumnEnd; $col++) {
                $cell = $sheet->getCellByColumnAndRow($col, $row);
                $style = $sheet->getStyleByColumnAndRow($col, $row);
                $dstCell = PHPExcel_Cell::stringFromColumnIndex($destColumnStart + $colCount) . (string)($destRowStart + $rowCount);
                $sheet->setCellValue($dstCell, $cell->getValue());
                $sheet->duplicateStyle($style, $dstCell);

                // Set width of column, but only once per row
                if ($rowCount === 0) {
                    $w = $sheet->getColumnDimensionByColumn($col)->getWidth();
                    $sheet->getColumnDimensionByColumn($destColumnStart + $colCount)->setAutoSize(false);
                    $sheet->getColumnDimensionByColumn($destColumnStart + $colCount)->setWidth($w);
                }

                $colCount++;
            }

            $h = $sheet->getRowDimension($row)->getRowHeight();
            $sheet->getRowDimension($destRowStart + $rowCount)->setRowHeight($h);

            $rowCount++;
        }


        foreach ($sheet->getMergeCells() as $mergeCell) {
            $mc = explode(":", $mergeCell);
            $mergeColSrcStart = PHPExcel_Cell::columnIndexFromString(preg_replace("/[0-9]*/", "", $mc[0])) - 1;
            $mergeColSrcEnd = PHPExcel_Cell::columnIndexFromString(preg_replace("/[0-9]*/", "", $mc[1])) - 1;
            $mergeRowSrcStart = ((int)preg_replace("/[A-Z]*/", "", $mc[0]));
            $mergeRowSrcEnd = ((int)preg_replace("/[A-Z]*/", "", $mc[1]));

            if ($mergeColSrcStart >= $srcColumnStart && $mergeColSrcEnd <= $srcColumnEnd && $mergeRowSrcStart >= $srcRowStart && $mergeRowSrcEnd <= $srcRowEnd) {

                $relativeColStart = $mergeColSrcStart - $srcColumnStart;
                $relativeColEnd = $mergeColSrcEnd - $srcColumnStart;
                $relativeRowStart = $mergeRowSrcStart - $srcRowStart;
                $relativeRowEnd = $mergeRowSrcEnd - $srcRowStart;

                $targetColStart = PHPExcel_Cell::stringFromColumnIndex($destColumnStart + $relativeColStart);
                $targetColEnd = PHPExcel_Cell::stringFromColumnIndex($destColumnStart + $relativeColEnd);
                $targetRowStart = $destRowStart + $relativeRowStart;
                $targetRowEnd = $destRowStart + $relativeRowEnd;

                $merge = (string)$targetColStart . (string)($targetRowStart) . ":" . (string)$targetColEnd . (string)($targetRowEnd);

                //Merge target cells
                $sheet->mergeCells($merge);
            }
        }
    }
}
