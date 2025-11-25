<?php

class DReportSatu extends DTable
{
   public $id_report = "satu";
   public $id_irigasi;
   public $masa_tahun;
   public $kecamatan;
   public $userdata;
   public const tmp = 'tmp_01';

   public function __construct()
   {
      parent::__construct();

      $userdata = $this->ses->load_userdata(__CLASS__);
      $this->id_irigasi = @$userdata['id_irigasi'];
      $this->masa_tahun    = @$userdata['masa_tahun'];
      $this->kecamatan    = @$userdata['kecamatan'];
      $this->userdata = $userdata;

   }

   public function save()
   {
      $userdata = $this->userdata;
      $userdata['id_irigasi'] = $this->id_irigasi;
      $userdata['masa_tahun'] = $this->masa_tahun;
      $userdata['kecamatan'] = $this->kecamatan;
      $this->ses->save_userdata($userdata);
   }

   public function proses_hitung()
   {

      $sql = ""
         . "create temp table " . self::tmp . " as\n"
         . "select * from (\n"
         . "		select 1  id_tanam, 1 grp, 'Padi' n union\n"
         . "		select 2  id_tanam, 1 grp, 'Padi' n union\n"
         . "		select 3  id_tanam, 1 grp, 'Padi' n union\n"
         . "		select 4  id_tanam, 3 grp, 'Tebu Akan' n union\n"
         . "		select 5  id_tanam, 2 grp, 'Tebu Ada' n union\n"
         . "		select 6  id_tanam, 2 grp, 'Tebu Ada' n union\n"
         . "		select 7  id_tanam, 4 grp, 'Palawija' n union\n"
         . "		select 8  id_tanam, 4 grp, 'Palawija' n union\n"
         . "		select 10 id_tanam, 5 grp, 'Lain' n union\n"
         . "		select 15 id_tanam, 6 grp, 'Bero' n\n"
         . ") a\n";
      $this->db->command($sql);
      $this->db->command("alter table " . self::tmp . " add primary key (id_tanam, grp)");

      $sql = ""
         . "select t.n\n"
         . "	, t.mt1 tmt1, t.mt2 tmt2, t.mt3 tmt3\n"
         . "	, k.mt1 kmt1, k.mt2 kmt2, k.mt3 kmt3\n"
         . "from (\n"
         . "	select h.grp, h.n\n"
         . "		, sum(case when f.periode_tanam = 1 then a.luas_tusulan else 0 end) mt1\n"
         . "		, sum(case when f.periode_tanam = 2 then a.luas_tusulan else 0 end) mt2\n"
         . "		, sum(case when f.periode_tanam = 3 then a.luas_tusulan else 0 end) mt3\n"
         . "	from tb_tusulan_i a\n"
         . "	join tb_tusulan b on b.id_tusulan = a.id_tusulan\n"
         . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
         . "	join tb_masa e on e.id_masa = {$this->masa_tahun}\n"
         . "	join tb_masa f on f.id_masa = b.id_masa and f.id_irigasi = e.id_irigasi and f.periode_tahun = e.periode_tahun\n"
         . "	join tb_bangunan g on g.id_bangunan = b.id_bangunan join tb_desa k on k.id_desa = g.id_desa and k.id_kecamatan = {$this->kecamatan}\n"
         . "	right join " . self::tmp . " h on h.id_tanam = c.id_tanam\n"
         . "	group by h.grp, h.n\n"
         . ") t\n"
         . "join (\n"
         . "	select h.grp, h.n\n"
         . "		, sum(case when f.periode_tanam = 1 then a.luas_keputusan else 0 end) mt1\n"
         . "		, sum(case when f.periode_tanam = 2 then a.luas_keputusan else 0 end) mt2\n"
         . "		, sum(case when f.periode_tanam = 3 then a.luas_keputusan else 0 end) mt3\n"
         . "	from tb_keputusan_i a\n"
         . "	join tb_keputusan b on b.id_keputusan = a.id_keputusan\n"
         . "	join tb_tanam c on c.id_tanam = a.id_tanam\n"
         . "	join tb_masa e on e.id_masa = {$this->masa_tahun}\n"
         . "	join tb_masa f on f.id_masa = b.id_masa and f.id_irigasi = e.id_irigasi and f.periode_tahun = e.periode_tahun\n"
         . "	join tb_bangunan g on g.id_bangunan = b.id_bangunan join tb_desa k on k.id_desa = g.id_desa and k.id_kecamatan = {$this->kecamatan}\n"
         . "	right join " . self::tmp . " h on h.id_tanam = c.id_tanam\n"
         . "	group by h.grp, h.n\n"
         . ") k on k.grp = t.grp\n"
         . "order by t.grp\n";
      return $this->db->query($sql);
   }

   public function proses_print($row)
   {
      include_once app_data_file("irigasi");
      $tb_irigasi = new DIrigasi();
      $tb_irigasi->id = $this->id_irigasi;
      include_once app_data_file("masa-tanam");
      $tb_masa = new DMasa();
      $tb_masa->id = $this->masa_tahun;
      include_once app_data_file("kecamatan");
      $tb_kecamatan = new DKecamatan();
      $tb_kecamatan->id = $this->kecamatan;

      include_once app_plugin_file('phpexcel/PHPExcel.php');
      $xls_reader = PHPExcel_IOFactory::createReader("Excel2007");
      $xls = $xls_reader->load(ROOT_DIR . "/res/template/blanko-o1.xlsx");
      $xls_writer = new PHPExcel_Writer_Excel2007($xls);

      $filename = "Laporan Blanko 01-O " . $tb_masa->periode_tahun . ".xlsx";
      $nama_irigasi = $tb_irigasi->nama_irigasi;
      $kode_irigasi = $tb_irigasi->kode_di;
      $luas_potensial = $tb_irigasi->luas_potensial;
      $luas_fungsional = $tb_irigasi->luas_fungsional;

      $nama_kecamatan = $tb_kecamatan->nama_kecamatan;
      $nama_kabkota = $tb_kecamatan->nama_kabkota;
      $periode_masa = "Periode Masa Tanam (MT) : Tahun  " . periode_tahun($tb_masa->tanggal_awal_1) . " / " . periode_tahun($tb_masa->tanggal_akhir_3);
      $periode_bulan1 = "Bulan " . periode_bulan_str($tb_masa->tanggal_awal_1) . " / " . periode_bulan_str($tb_masa->tanggal_akhir_1);
      $periode_bulan2 = "Bulan " . periode_bulan_str($tb_masa->tanggal_awal_2) . " / " . periode_bulan_str($tb_masa->tanggal_akhir_2);
      $periode_bulan3 = "Bulan " . periode_bulan_str($tb_masa->tanggal_awal_3) . " / " . periode_bulan_str($tb_masa->tanggal_akhir_3);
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

      $sheet->setCellValueByColumnAndRow(6, $b, ": ");
      $sheet->setCellValueByColumnAndRow(1, $b++, ": " . $nama_irigasi);
      $sheet->SetCellValueByColumnAndRow(6, $b, ": ");
      $sheet->SetCellValueByColumnAndRow(1, $b++, ": " . $kode_irigasi);
      $sheet->SetCellValueByColumnAndRow(6, $b, ": ");
      $sheet->SetCellValueByColumnAndRow(1, $b++, ": " . str2($luas_potensial) . " Ha");
      $sheet->SetCellValueByColumnAndRow(6, $b, ": " . $nama_kecamatan);
      $sheet->SetCellValueByColumnAndRow(1, $b++, ": " . str2($luas_fungsional) . " Ha");
      $sheet->SetCellValueByColumnAndRow(6, $b, ": " . $nama_kabkota);
      $b++;
      $b++;
      $sheet->SetCellValueByColumnAndRow(0, $b++, $periode_masa);
      $sheet->SetCellValueByColumnAndRow(2, $b++, $periode_bulan1);
      $sheet->SetCellValueByColumnAndRow(2, $b++, $periode_bulan2);
      $sheet->SetCellValueByColumnAndRow(2, $b++, $periode_bulan3);

      $b += 4;
      $jumlah = array_fill(0, 6, 0);
      $row->seek(0);
      while (($r = $row->fetchRow()) != null) {
         for ($i = 0; $i < 6; $i++) {
            $jumlah[$i] += $r[$i + 1];
            $sheet->setCellValueByColumnAndRow(2 + $i, $b, str2($r[$i + 1]));
         }
         $b++;
      }
      for ($i = 0; $i < 6; $i++) {
         $sheet->setCellValueByColumnAndRow(2 + $i, $b, str2($jumlah[$i]));
      }
      $b++;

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
      $this->db->command("drop table if exists " . self::tmp);
      $this->db->transaction_begin();

      $row = $this->proses_hitung();

      $this->db->transaction_end();
      $this->db->command("drop table if exists " . self::tmp);

      if ($row) {
         $this->proses_print($row);
      }
      return $row;
   }
}
