<?php

define("APPID", 'dpsda');
// define("LDEBUG", false);
define("LDEBUG", $_SERVER["SERVER_NAME"] == "localhost");
//define("LDEBUG", true);
// konfigurasi untuk database
switch ($_SERVER['SERVER_NAME']) {
    default:
    case 'localhost':
        define("DB_SERVER", 'localhost');    // server mysql
        define("DB_NAME", 'db_sda');
        define("DB_USER", 'nsdadb');                // nama login-user ke mysql
        define("DB_USER_PWD", $_SERVER["SERVER_NAME"] == "localhost" ? 'dbsdan' : 'dbsdan');            // password
        break;
    case 'sampling.karsabuanalestari.com':
        define("DB_SERVER", 'localhost');    // server mysql
        define("DB_NAME", 'u3862852_sampling');
        define("DB_USER", 'u3862852_sampling');                // nama login-user ke mysql
        define("DB_USER_PWD", 'sampling');            // password
        break;

}
//
define("CREATE_TABLES", true);
define("SESSION_ENABLE", true);
//
define("UID_GUEST", 1);
define("UID_ADMIN", 2);

define("WSID_ALL", 0);

define("GID_MANTRI", 6);
define("GID_SUPER", 2);
define("GID_DINAS", 3);
define("GID_UPTD", 4);
define("GID_ADMIN", 1);
define("GID_GUEST", 0);

// jenis bangunan
define("JB_MERCU", 5);

define("COOKIE_SIDEBAR", APPID.'sidebar');

// access paths
// users and groups
define("AP_ADMIN", "/admin");
define("AP_USER", AP_ADMIN."/user");
define("AP_USER_PROFILE", AP_USER."/profile");
define("AP_TUGAS", AP_ADMIN."/tugas");
define("AP_TUGAS_USER", AP_TUGAS."/user");

define("AP_REFS", "/refs");
define("AP_REFSSUMBER", AP_REFS."/sumber");
define("AP_REFSBENDUNG", AP_REFS."/bendung");
define("AP_REFSKONTROL", AP_REFS."/kontrol");
define("AP_REFSIRIGASI", AP_REFS."/irigasi");
define("AP_REFSSALURAN", AP_REFS."/saluran");
define("AP_REFSPELENGKAP", AP_REFS."/pelengkap");
define("AP_REFSPETAK", AP_REFS."/petak");

define("AP_INPUT", "/input");
define("AP_INPUTMASA", AP_INPUT."/masa");
define("AP_INPUTFAKTOR", AP_INPUT."/faktor");
define("AP_INPUTTUSULAN", AP_INPUT."/tusulan");
define("AP_INPUTKEPUTUSAN", AP_INPUT."/keputusan");
define("AP_INPUTRENCANA", AP_INPUT."/rencana");
define("AP_INPUTREALISASI", AP_INPUT."/realisasi");
define("AP_INPUTUSULAN", AP_INPUT."/usulan");
define("AP_INPUTDISETUJUI", AP_INPUT."/disetujui");
define("AP_INPUTPENGUKURAN", AP_INPUT."/pengukuran");
define("AP_INPUTSETENGAH", AP_INPUT."/setengah");
// sampling
define("AP_REPORT", "/report");
define("AP_REPORTO1", AP_REPORT."/satu");
define("AP_REPORTO2", AP_REPORT."/dua");
define("AP_REPORTO3", AP_REPORT."/tiga");
define("AP_REPORTO4", AP_REPORT."/empat");
define("AP_REPORTO5", AP_REPORT."/lima");
define("AP_REPORTO6", AP_REPORT."/enam");
define("AP_REPORTO7", AP_REPORT."/tujuh");
define("AP_REPORTO8", AP_REPORT."/delapan");
define("AP_REPORTO9", AP_REPORT."/sembilan");
define("AP_REPORT10", AP_REPORT."/sepuluh");
define("AP_REPORT11", AP_REPORT."/sebelas");
define("AP_REPORT12", AP_REPORT."/duabelas");

define('PERIODE_BULAN', ['', 'I', "II"]);

define("LENGTHINPUTANGKA", 12);

define("IMG_NOT_AVAILABLE", '/res/img/no_image_available.png');
define("IMG_DEF_LETAKOPAS", '/res/img/sketsa-tata-letak-opasitas.png');

define("TICK_CHECK", ['☐','✔']);
