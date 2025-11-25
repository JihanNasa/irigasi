<?php

$table_params = array();
/*
$table_params['Kompleks'] = array(
   "`idKompleks` int(10) unsigned NOT NULL AUTO_INCREMENT,
   `idProvinsi` tinyint(3) unsigned NOT NULL,
   `Nama` varchar(60) NOT NULL,
   `Kelurahan` varchar(60) NOT NULL,
   `Kota` varchar(60) DEFAULT NULL,
   `File Denah` varchar(255) DEFAULT NULL,
   `Jumlah Rumah` int(10) unsigned NOT NULL DEFAULT '0',
   `Koordinat` varchar(60) DEFAULT NULL,
   PRIMARY KEY (`idKompleks`),
   KEY `Kompleks_nama` (`Nama`),
   KEY `Kompleks_alamat` (`Kelurahan`,`Kota`,`idProvinsi`)",
   null
);
$table_params['Pengguna'] = array(
   "`idPengguna` int(10) unsigned NOT NULL AUTO_INCREMENT,
   `idOtorisasi` tinyint(3) unsigned NOT NULL,
   `ID Pengguna` varchar(25) NOT NULL,
   `Nama` varchar(24) NOT NULL,
   `Kunci` varchar(50) DEFAULT NULL,
   PRIMARY KEY (`idPengguna`,`idOtorisasi`),
   UNIQUE KEY `main` (`ID Pengguna`),
   KEY `Pengguna_nama` (`Nama`)"
    ,
    "(`idPengguna`, `idOtorisasi`, `ID Pengguna`, `Nama`, `Kunci`) VALUES
    (1, 0, 'admin', 'Administrator', password('admin'))"
);
$table_params['Provinsi'] = array(
        "`idProvinsi` TINYINT(3) UNSIGNED NOT NULL AUTO_INCREMENT,
        `Nama` VARCHAR(60) NOT NULL,
        PRIMARY KEY (`idProvinsi`)"
        ,
        "(`idProvinsi`, `Nama`) VALUES
        (1, '-- Bukan Provinsi --'),
        (2, 'Nanggroe Aceh Darussalam'),
        (3, 'Sumatera Utara'),
        (4, 'Sumatera Barat'),
        (5, 'Riau'),
        (6, 'Kepulauan Riau'),
        (7, 'Jambi'),
        (8, 'Sumatera Selatan'),
        (9, 'Bengkulu'),
        (10, 'Lampung'),
        (11, 'Kepulauan Bangka Belitung'),
        (12, 'DKI Jakarta'),
        (13, 'Jawa Barat'),
        (14, 'Jawa Tengah'),
        (15, 'DI Yogyakarta'),
        (16, 'Jawa Timur'),
        (17, 'Banten'),
        (18, 'Bali'),
        (19, 'Nusa Tenggara Barat'),
        (20, 'Nusa Tenggara Timur'),
        (21, 'Kalimantan Barat'),
        (22, 'Kalimantan Tengah'),
        (23, 'Kalimantan Selatan'),
        (24, 'Kalimantan Timur'),
        (25, 'Sulawesi Utara'),
        (26, 'Sulawesi Tengah'),
        (27, 'Sulawesi Selatan'),
        (28, 'Sulawesi Tenggara'),
        (29, 'Gorontalo'),
        (30, 'Sulawesi Barat'),
        (31, 'Maluku'),
        (32, 'Maluku Utara'),
        (33, 'Papua Barat'),
        (34, 'Papua')"
);
$table_params['Pemanfaatan'] = array(
        "`idPemanfaatan` TINYINT(3) UNSIGNED NOT NULL,
        `Keterangan` VARCHAR(60) NOT NULL,
        PRIMARY KEY (`idPemanfaatan`)"
        ,
        "(`idPemanfaatan`, `Keterangan`) VALUES
        (0, 'Rumah Tinggal'),
        (1, 'Mess/Wisma/Penginapan')"
);
$table_params['Golongan'] = array(
        "`idGolongan` TINYINT(3) UNSIGNED NOT NULL,
        `Kode` CHAR(4) NOT NULL,
        `Nama` VARCHAR(40) NOT NULL,
        PRIMARY KEY (`idGolongan`)"
        ,
        "(`idGolongan`, `Kode`, `Nama`) VALUES
        (0, 'O', 'Belum Digolongkan'),
        (1, 'I', 'Rumah Jabatan'),
        (2, 'II', 'Rumah Sewaan'),
        (3, 'III', 'Rumah Sewa Beli')"
);
$table_params['Konstruksi'] = array(
        "`idKonstruksi` TINYINT(3) UNSIGNED NOT NULL,
        `Keterangan` VARCHAR(60) NULL DEFAULT NULL,
        PRIMARY KEY (`idKonstruksi`)"
        ,
        "(`idKonstruksi`, `Keterangan`) VALUES
        (0, 'Permanen'),
        (1, 'Semi Permanen'),
        (2, 'Darurat')
        "
);
$table_params['RPembayaran'] = array(
   "`idRumah` int(10) unsigned NOT NULL DEFAULT '0',
   `Nomor Dokumen` varchar(60) NOT NULL,
   `Tanggal` date NOT NULL,
   `Harga` decimal(18,2) NOT NULL,
   `Periode Bayar Akhir` int(6) DEFAULT NULL,
   PRIMARY KEY (`idRumah`)"
    ,
   null
);
$table_params['RKepegawaian'] = array(
    "`idRumah` int(10) unsigned NOT NULL DEFAULT '0',
   `NIP` char(12) NOT NULL,
   `Nama` varchar(60) NOT NULL,
   `Tanggal Lahir` date NOT NULL,
   `Tempat Lahir` varchar(60) NOT NULL,
   `Jabatan` varchar(60) NOT NULL,
   `Pangkat` varchar(60) NOT NULL,
   `Unit Kerja` varchar(60) NOT NULL,
   `Nama Kantor` varchar(45) DEFAULT NULL,
   `Alamat Kantor` varchar(45) DEFAULT NULL,
   `PBB Terakhir` date DEFAULT NULL,
   `Nilai PBB` decimal(8,2) DEFAULT NULL,
   `Tanggal Pensiun` date DEFAULT NULL,
   `Usia Pensiun` int(10) unsigned NOT NULL DEFAULT '58',
   `RStamp` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
   `PStamp` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
   PRIMARY KEY (`idRumah`)"
    ,
    null
);
$table_params['Rumah'] = array(
   "`idRumah` int(10) unsigned NOT NULL DEFAULT '0',
   `idGolongan` tinyint(3) unsigned NOT NULL,
   `idKonstruksi` tinyint(3) unsigned NOT NULL,
   `idPemanfaatan` tinyint(3) unsigned NOT NULL,
   `idKompleks` int(10) unsigned NOT NULL,
   `Koordinat` varchar(60) DEFAULT NULL,
   `Jalan` varchar(60) NOT NULL,
   `Kelurahan` varchar(60) NOT NULL,
   `Kota` varchar(60) NOT NULL,
   `idProvinsi` tinyint(3) unsigned NOT NULL,
   `File Img1` varchar(255) DEFAULT NULL,
   `File Img2` varchar(255) DEFAULT NULL,
   `File Img3` varchar(255) DEFAULT NULL,
   `File Img4` varchar(255) DEFAULT NULL,
   `File Img5` varchar(255) DEFAULT NULL,
   `Tahun` int(10) unsigned DEFAULT NULL,
   `Luas Awal` double DEFAULT NULL,
   `Luas Akhir` double DEFAULT NULL,
   `Luas Tanah` double DEFAULT NULL,
   `Jumlah Lantai` tinyint(3) unsigned DEFAULT NULL,
   `Jumlah KTidur` tinyint(3) unsigned DEFAULT NULL,
   `Jumlah KMandi` tinyint(3) unsigned DEFAULT NULL,
   `Listrik` tinyint(1) NOT NULL DEFAULT '0',
   `Air Bersih` tinyint(1) NOT NULL DEFAULT '0',
   `Telepon` tinyint(1) NOT NULL DEFAULT '0',
   `Sumur` tinyint(1) NOT NULL DEFAULT '0',
   `Gas Alam` tinyint(1) NOT NULL DEFAULT '0',
   `Garasi` tinyint(1) NOT NULL DEFAULT '0',
   `Taman` tinyint(1) NOT NULL DEFAULT '0',
   `Terawat` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Kondisinya terawat atao tidak',
   `Pendukung Lain` varchar(60) DEFAULT NULL,
   `Daya Listrik` varchar(45) DEFAULT NULL,
   `Nilai Rumah` decimal(18,2) DEFAULT NULL COMMENT 'Harga perolehan rumah',
   `Nilai Tanah` decimal(18,2) DEFAULT NULL COMMENT 'Harga perolehan tanah',
   `Tanggal IP` date DEFAULT NULL,
   `UAKPB` varchar(45) DEFAULT NULL,
   `RStamp` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
   `Stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
   PRIMARY KEY (`idRumah`)"
    ,
    null
);
*/
