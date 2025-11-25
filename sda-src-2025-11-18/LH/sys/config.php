<?php

if (defined('LH')) {
    // include_once ROOT_DIR.LH_PATH.'/app/sys/config.php';
    @include_once APP_DIR . '/sys/config.php';
}

define('RES_URL', ROOT_SITE.'/res');
define('VENDOR_URL', RES_URL.'/vendor');
define('RES_DIR', ROOT_DIR.'/res');

if (! defined("APPID")) {
    define("APPID", "lhapp");
}
// default config file
if (! defined("LDEBUG")) {
    define("LDEBUG", $_SERVER["SERVER_NAME"] == "localhost");
}
// konfigurasi untuk database
if (! defined("DB_NAME")) {
    define("DB_NAME", 'databasename');
}
if (! defined("DB_SERVER")) {
    define("DB_SERVER", 'servername');
} // server mysql
if (! defined("DB_SERVER_PORT")) {
    define("DB_SERVER_PORT", '5432');
} // server mysql
if (! defined("DB_USER")) {
    define("DB_USER", 'username');
} // nama login-user ke mysql
if (! defined("DB_USER_PWD")) {
    define("DB_USER_PWD", 'userpassword');
} // password
/**
 * Enable/disable using session.
 *
 * @var boolean
 */
if (! defined("SESSION_ENABLE")) {
    define("SESSION_ENABLE", false);
}

define("SESCOOKIE", "sid".APPID);
if (! defined('UID_GUEST')) {
    define("UID_GUEST", 2);
}
if (! defined('UID_VALID_MIN')) {
    define("UID_VALID_MIN", UID_GUEST + 1);
}

define('MSG_ERR_EMPTY', 'Harus diisi...');
define('MSG_ERR_NUM', 'Invalid angka...');
define('MSG_ERR_DATE', 'Invalid tanggal, format (dd/mm/yyyy)...');

// date formats. ex. date(FMT_DATE_MYSQL, strtotime('1992-12-15'))
define('FMT_DATE_MYSQL', 'Y-m-d');
define('FMT_DATE_ID', 'd/m/Y');

define('NAMA_BULAN', [
  '',
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember'
]);

define('MIME_IMAGE', 'image/*');
