<?php

class DReportTujuh extends DTable
{
    public $id_report = "tujuh";
    public $id_irigasi;
    public $tanggal;
    public $luas_lahan_mantri;
    public $jumlah_petak_tersier;
    public $faktor_k;
    public $id_masa;
    public $tanggal_laporan;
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
        $this->tanggal_laporan = $tb->tanggal_laporan;
        $this->id_masa = $tb->id;

        // $between = "between '".date(FMT_DATE_MYSQL, $awal)."' and '".date(FMT_DATE_MYSQL, $akhir)."'";
        $tanggal_laporan = $this->escape(date(FMT_DATE_MYSQL, $periode));

        // make sure entry hitung does exists
        include_once app_data_file("hitung");
        $tb_hitung = new DHitung();
        if (!$tb_hitung->get_by_tanggal($this->id_irigasi, $tanggal_laporan)) {
            return false;
        }

        $sql = ""
        . "-- update tb_setengah luas_sawah dan luas_usulan\n"
        . "update tb_setengah a\n"
        . "	set luas_sawah = x.luas_sawah, usulan_luas_tanam=x.usulan_luas_tanam, q_lain=x.lain_lain\n"
        . "from (\n"
        . "	select s.id_setengah\n"
        . "		, (case when t.luas_sawah is null then 0 else t.luas_sawah end) as luas_sawah\n"
        . "		, (case when r.usulan_luas_tanam is null then 0 else r.usulan_luas_tanam end) as usulan_luas_tanam\n"
        . "		, (case when r.lain_lain is null then 0 else r.lain_lain end) as lain_lain\n"
        . "	from tb_setengah s\n"
        . "	left join (\n"
        . "		select b.id_bangunan\n"
        . "		, sum(case when c.id_jenis_tanam != 5 then a.luas_rencana else 0 end) as usulan_luas_tanam\n"
        . "		, sum(case when c.id_jenis_tanam = 5 then a.luas_rencana else 0 end) as lain_lain\n"
        . "		from tb_rencana_i a\n"
        . "		join tb_rencana b on b.id_rencana = a.id_rencana and b.tanggal_laporan = {$tanggal_laporan}\n"
        . "		join tb_tanam c on c.id_tanam = a.id_tanam and c.id_jenis_tanam <= 5\n"
        . "		join tb_bangunan d on d.id_bangunan = b.id_bangunan\n"
        // . "		join tb_saluran e on e.id_saluran = d.id_saluran and e.id_irigasi = {$this->id_irigasi}\n"
        . "		join tb_irigasi e on e.id_irigasi = d.id_irigasi and e.id_irigasi = {$this->id_irigasi}\n"
        . "		group by b.id_bangunan\n"
        . "	) r on r.id_bangunan = s.id_bangunan\n"
        . "	left join (\n"
        . "		select b.id_bangunan, sum(a.luas_tusulan) as luas_sawah\n"
        . "		from tb_tusulan_i a\n"
        . "		join tb_tusulan b on b.id_tusulan = a.id_tusulan\n"
        . "		join tb_tanam c on c.id_tanam = a.id_tanam and c.id_jenis_tanam <= 5\n"
        . "		join tb_masa d on d.id_masa = b.id_masa and {$tanggal_laporan}::date between d.tanggal_awal and d.tanggal_akhir and d.id_irigasi = {$this->id_irigasi}\n"
        . "		group by b.id_bangunan\n"
        . "	) t on t.id_bangunan = s.id_bangunan\n"
        . "	where s.tanggal_laporan = {$tanggal_laporan}\n"
        . ") x \n"
        . "where x.id_setengah = a.id_setengah\n"
        ;
        $row = $this->db->command($sql);
        if (!$row) {
            return false;
        }


        $sql = ""
        . "-- update hitung tb_setengah\n"
        . "update tb_setengah a set\n"
        . "	q_pintu_tersier = b.q_pintu_tersier,\n"
        . "	q_bang_bagi = (b.q_pintu_tersier + a.q_lain + a.q_hilang - a.q_suplesi),\n"
        . "	q_diberikan = (b.q_pintu_tersier*b.faktor_k + a.q_lain + a.q_hilang - a.q_suplesi)\n"
        . "from (\n"
        . "	-- hitung q pintu tersier\n"
        . "	select i.id_setengah\n"
        . "		, avg(j.faktor_k) faktor_k\n"
        . "		, sum(g.luas_rencana * f.satuan_kebutuhan_air * a.faktor_tersier) q_pintu_tersier\n"
        . "	from tb_rencana a\n"
        . "	join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "	join tb_saluran c on c.id_saluran = b.id_saluran and c.id_irigasi = {$this->id_irigasi}\n"
        . "	join tb_irigasi c on c.id_irigasi = b.id_irigasi and c.id_irigasi = {$this->id_irigasi}\n"
        . "	join tb_masa_i d on d.tanggal_laporan = a.tanggal_laporan and d.id_irigasi = c.id_irigasi and d.tanggal_laporan = {$tanggal_laporan}\n"
        . "	join tb_faktor e on e.id_masa = d.id_masa\n"
        . "	join tb_faktor_i f on f.id_faktor = e.id_faktor and (f.id_tanam <= 8)\n"
        . "	left join tb_rencana_i g on g.id_rencana = a.id_rencana and g.id_tanam = f.id_tanam\n"
        // . "	-- left join tb_usulan h on h.id_bangunan = a.id_bangunan and h.tanggal_laporan = d.tanggal_laporan\n"
        . "	join tb_setengah i on i.id_bangunan = a.id_bangunan and i.tanggal_laporan = d.tanggal_laporan\n"
        . "	join tb_hitung j on j.id_irigasi = d.id_irigasi and j.tanggal_laporan = d.tanggal_laporan\n"
        . "	group by i.id_setengah\n"
        . ") b\n"
        . "where a.id_setengah = b.id_setengah\n"
        ;
        $row = $this->db->command($sql);
        if (!$row) {
            return false;
        }

        $sql = ""
        . "-- get data tb_setengah\n"
        . "select a.id_bangunan, a.id_setengah, a.luas_sawah, a.q_rata, a.q_akhir,\n"
        . "	a.usulan_luas_tanam, a.q_pintu_tersier, a.q_lain,\n"
        . "	a.q_hilang, a.q_suplesi, a.q_bang_bagi, a.q_diberikan, b.nomenklatur\n"
        . "from tb_setengah a\n"
        . "join tb_bangunan b on b.id_bangunan = a.id_bangunan\n"
        // . "join tb_saluran c on c.id_saluran = b.id_saluran\n"
        . "join tb_irigasi d on d.id_irigasi = b.id_irigasi and d.id_irigasi = {$this->id_irigasi}\n"
        . "join tb_hitung e on e.id_irigasi = d.id_irigasi and e.tanggal_laporan = a.tanggal_laporan\n"
        . "where a.tanggal_laporan = {$tanggal_laporan}\n"
        . "order by b.id_bangunan\n"
        ;
        $row = $this->db->query($sql);

        $sql = ""
        . "-- hitung luas sawah mantri, dan jumlah petak\n"
        . "select luas, jumlah\n"
        . "from (\n"
        . "	-- hitung luas sawah mantri, dan jumlah petak berdasarkan usulan awal\n"
        . "	select sum(a.luas_tusulan) as luas, count(a.id_petak) as jumlah\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan\n"
        . "	join tb_bangunan c on c.id_bangunan = b.id_bangunan\n"
        // . "	join tb_saluran d on d.id_saluran = c.id_saluran\n"
        . "	join tb_masa_i e on e.id_irigasi = c.id_irigasi and e.id_masa = b.id_masa and e.tanggal_laporan = {$tanggal_laporan} and e.id_irigasi = {$this->id_irigasi}\n"
        . "	union\n"
        . "	-- hitung luas sawah mantri, dan jumlah petak berdasarkan rencana setelah keputusan komir\n"
        . "	select sum(a.luas_rencana) as luas, count(a.id_petak) as jumlah\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_rencana b on b.id_rencana = a.id_rencana\n"
        . "	join tb_bangunan c on c.id_bangunan = b.id_bangunan\n"
        // . "	join tb_saluran d on d.id_saluran = c.id_saluran\n"
        . "	join tb_masa_i e on e.id_irigasi = c.id_irigasi and e.tanggal_laporan = b.tanggal_laporan and e.tanggal_laporan = {$tanggal_laporan} and e.id_irigasi = {$this->id_irigasi}\n"
        . ") a\n"
        . "order by jumlah desc, luas desc limit 1\n"
        ;
        $r = $this->db->query_single($sql);
        if (!isset($r['luas'])) {
            return false;
        }
        $this->luas_lahan_mantri = $r['luas'];
        $this->jumlah_petak_tersier = $r['jumlah'];
        $this->faktor_k = $tb_hitung->faktor_k;

        return $row;
    }

    public function hitung_item($id_bangunan)
    {
        $tanggal_laporan = $this->escape(tglToSQLDate($this->tanggal_laporan));
        $sql = ""
        . "-- item per bangunan\n"
        . "select a.id_bangunan, b.kode_petak, t.luas_sawah, r.luas_rencana, r.q_diberikan\n"
        . "from tb_bangunan a\n"
        . "join tb_petak b on b.id_bangunan = a.id_bangunan and b.id_bangunan = {$id_bangunan}\n"
        . "left join (\n"
        . "	select \n"
        . "		c.id_petak, c.kode_petak, a.luas_rencana, (a.luas_rencana/d.usulan_luas_tanam)*d.q_diberikan as q_diberikan\n"
        . "	from tb_rencana_i a\n"
        . "	join tb_rencana b on b.id_rencana = a.id_rencana and b.tanggal_laporan = {$tanggal_laporan} and b.id_bangunan = {$id_bangunan}\n"
        . "	join tb_petak c on c.id_petak = a.id_petak\n"
        . "	join tb_setengah d on d.id_bangunan = b.id_bangunan and d.tanggal_laporan = b.tanggal_laporan\n"
        . "	order by c.kode_petak\n"
        . ") r on r.id_petak = b.id_petak\n"
        . "left join (\n"
        . "	select \n"
        . "		c.id_petak, c.kode_petak, a.luas_tusulan as luas_sawah\n"
        . "	from tb_tusulan_i a\n"
        . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan and b.id_masa = {$this->id_masa} and b.id_bangunan = {$id_bangunan}\n"
        . "	join tb_petak c on c.id_petak = a.id_petak\n"
        . "	order by c.kode_petak\n"
        . ") t on t.id_petak = b.id_petak\n"
        ;
        return $this->db->query($sql);
    }

    public function proses_print($row, $periode, $awal, $akhir)
    {
        include_once app_data_file("irigasi");
        $tb_irigasi = new DIrigasi();
        $tb_irigasi->id = $this->id_irigasi;

        $tanggal_bulan = NAMA_BULAN[intval(date('m', $periode))]." ".date('Y', $periode);
        $tanggal_periode = PERIODE_BULAN[(int)date('d', $periode)];

        include_once app_plugin_file('phpexcel/PHPExcel.php');
        $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
        $xls = $xls_reader->load(ROOT_DIR."/res/template/blanko-o7.xlsx");
        $xls_writer = new PHPExcel_Writer_Excel2007($xls);

        $filename = "Laporan Blanko 07-O ".$tanggal_periode." ".$tanggal_bulan.".xlsx";
        $nama_irigasi = $tb_irigasi->nama_irigasi;
        $kode_irigasi = $tb_irigasi->kode_di;
        $luas_potensial = $tb_irigasi->luas_potensial;
        $luas_fungsional = $tb_irigasi->luas_fungsional;
        $periode_bulan = "Periode: ".$tanggal_periode;
        $periode_air = "Bulan: ".$tanggal_bulan;
        $tanggal_hari_ini = tanggal_sekarang();
        $k_ditetapkan = str2($this->faktor_k);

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
        $sheet->setCellValueByColumnAndRow(10, $b++, ": ");
        $sheet->SetCellValueByColumnAndRow(10, $b++, ": ".$this->luas_lahan_mantri." Ha");
        $sheet->SetCellValueByColumnAndRow(10, $b++, ": ".$this->jumlah_petak_tersier);
        //
        $b++;
        $sheet->SetCellValueByColumnAndRow(7, $b, $periode_bulan);
        $sheet->SetCellValueByColumnAndRow(8, $b, $periode_air);

        $b = 16;
        $seq = 0;
        $row->seek(0);
        $jumlah_baris = $row->numRows() * 2 - 1  + $this->jumlah_petak_tersier;
        for ($i = 1; $i < $jumlah_baris; $i++) {
            $this->insert_line($sheet, $b + $i);
        }

        while (($r = $row->fetchRow()) != null) {
            if ($b > 16) {
                $b++;
            }
            $sheet->setCellValueByColumnAndRow(0, $b, PHPExcel_Cell::stringFromColumnIndex($seq).".");
            $seq++;
            $sheet->setCellValueByColumnAndRow(1, $b, "Mantri / Juru ".$r[0]);
            for ($i = 0; $i < 10; $i++) {
                $sheet->setCellValueByColumnAndRow(2 + $i, $b, str2($r[2 + $i]));
            }
            $b++;
            $item = $this->hitung_item($r[0]);
            while ($r = $item->fetchRow()) {
                $sheet->setCellValueByColumnAndRow(1, $b, $r[1]);
                $sheet->setCellValueByColumnAndRow(2, $b, str2($r[2]));
                $sheet->setCellValueByColumnAndRow(5, $b, str2($r[3]));
                $sheet->setCellValueByColumnAndRow(11, $b, str2($r[4]));
                $b++;
            }
        }
        if ($row->numRows() == 0) {
            $b++;
        }
        $b++;
        $sheet->setCellValueByColumnAndRow(11, $b, $k_ditetapkan);

        $b += 2;
        $sheet->setCellValueByColumnAndRow(10, $b, $tanggal_hari_ini);

        // print excel
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $xls_writer->save("php://output");

    }

    public function insert_line(PHPExcel_Worksheet $sheet, $b)
    {
        $sheet->insertNewRowBefore($b, 1);
    }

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
