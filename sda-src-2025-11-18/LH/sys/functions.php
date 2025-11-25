<?php

function nama_bulan($bulan)
{
    static $abulan = array(
       "",
       "Januari",
       "Februari",
       "Maret",
       "April",
       "Mei",
       "Juni",
       "Juli",
       "Agustus",
       "September",
       "Oktober",
       "Nopember",
       "Desember"
    );
    return $abulan[$bulan];
}

// mengambil remote_ip
// kiriman dari: mailto:s3v3n_0f_n1n3@hotmail.com (15-Dec-2002 02:53)
//
function fetchip()
{
    //get useful vars:
    $remote_addr = $_SERVER['REMOTE_ADDR'];
    // then the script itself
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $client_ip = $_SERVER['HTTP_CLIENT_IP'];
        $ip_expl = explode('.', $client_ip);
        $referer = explode('.', $remote_addr);
        if ($referer[0] != $ip_expl[0]) {
            $ip = array_reverse($ip_expl);
            $return = implode('.', $ip);
        } else {
            $return = $client_ip;
        }
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $x_forwarded_for = $_SERVER['HTTP_X_FORWARDED_FOR'];
        if (strstr($x_forwarded_for, ',')) {
            $ip_expl = explode(',', $x_forwarded_for);
            $return = end($ip_expl);
        } else {
            $return = $x_forwarded_for;
        }
    } else {
        $return = $remote_addr;
    }
    return $return;
};

function php_file($file)
{
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    return ($ext == '') ? $file . '.php' : $file;
}

/* luk: hapus aja
function finish($jumpUrl = null)
{
    CSession::create()->finish($jumpUrl);
}
*/

function local_path($path)
{
    return ROOT_DIR . $path;
}

function app_path($dir, $name)
{
    return APP_DIR . '/' . $dir . '/' . $name;
}

function starts_with($haystack, $needle)
{
    return strncmp($haystack, $needle, strlen($needle)) === 0;
}

function ends_with($haystack, $needle)
{
    return $needle === '' || substr_compare($haystack, $needle, -strlen($needle)) === 0;
}

function site_url($pathUrl = null)
{
    $pathUrl = (empty($pathUrl) ? CURRENT_URL : $pathUrl);
    if (empty($pathUrl)) {
        $pathUrl = SCRIPT_PATH;
    } elseif (starts_with($pathUrl, '/')) {
        $pathUrl = $pathUrl;
    } else {
        $pathUrl = SCRIPT_PATH . '/' . $pathUrl;
    }
    return ROOT_SITE . $pathUrl;
}

function secure_site_url($path)
{
    return 'https://' . $_SERVER['SERVER_NAME'] . site_url($path);
}

function std_site_url($path)
{
    return 'http://' . $_SERVER['SERVER_NAME'] . site_url($path);
}

function is_secure()
{
    return isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off';
}

/**
 * encode url to make it easy to use a command-line parameter
 * @param string $url
 * @return string encoded url
 */
function encode64_url($url)
{
    return rawurlencode(base64_encode($url));
}

/**
 * ecodes data encoded with encode_site_url
 * @param string $encoded_url
 * @return string the original data return false for failure.<br />
 * The returned data may be binary.
 */
function decode64_url($encoded_url)
{
    return base64_decode(rawurldecode($encoded_url));
}

function current_url_link()
{
    return 'l=' . encode64_url(CURRENT_URL);
}

function is_last_url()
{
    return isset($_GET['l']);
}

function last_url()
{
    return 'l=' . $_GET['l'];
}

function last_url_link()
{
    return (isset($_GET['l']) ? decode64_url($_GET['l']) : CURRENT_URL);
}

// function to test the error handling
function scale_by_log($vect, $scale)
{
    if (!is_numeric($scale) || $scale <= 0) {
        trigger_error("log(x) for x <= 0 is undefined, you used: scale = $scale", E_USER_ERROR);
    }

    if (!is_array($vect)) {
        trigger_error("Incorrect input vector, array of values expected", E_USER_WARNING);
        return null;
    }

    $temp = array();
    foreach ($vect as $pos => $value) {
        if (!is_numeric($value)) {
            trigger_error("Value at position $pos is not a number, using 0 (zero)", E_USER_NOTICE);
            $value = 0;
        }
        $temp[$pos] = log($scale) * $value;
    }

    return $temp;
}

function short_str($str, $limit)
{
    // Make sure a small or negative limit doesn't cause a negative length for substr().
    if ($limit < 3) {
        $limit = 3;
    }
    // Now truncate the string if it is over the limit.
    if (strlen($str) > $limit) {
        return substr($str, 0, $limit - 3) . '...';
    } else {
        return $str;
    }
}

// return: array yang berisi file/direktori
function list_dir($path, $dironly = false)
{
    $d = opendir($path);
    $r = array();
    while (false !== ($entry = readdir($d))) {
        if (($entry == '.') || ($entry == '..')) {
            continue;
        }

        if ($dironly && !is_dir("$path/$entry")) {
            continue;
        }

        $r[] = $entry;
    }
    closedir($d);
    return $r;
}

function is_app_file($file)
{
    return defined('APP_DIR') && is_file(APP_DIR . '/' . $file);
}

function app_file($file)
{
    $file = php_file($file);
    if (is_app_file($file)) {
        return APP_DIR . '/' . $file;
    } else {
        exitNotFound("The requested FILE " . $file . " was not found in APP_DIR.");
    }
}

function app_data_file($file)
{
    return app_file('data/' . $file);
}

function app_sys_file($file)
{
    return app_file('sys/' . $file);
}

function app_html_file($file)
{
    if (is_string($file)) {
        $file = str_replace("_", "-", $file);
    } else {
        $file = str_replace("_", "-", get_class($file));
    }

    return app_file('html/' . $file);
}

function app_plugin_file($file)
{
    return app_file('plugin/' . $file);
}

function app_code_file($file)
{
    return app_file('code/' . $file);
}

/*
function app_data_class($classname)
{
    // strip `D` fist char
    $classfile = strtolower(substr($classname, 1, strlen($classname)));
    include_once app_data_file($classfile);
    return new $classname();
}
*/

// return: array yang berisi file-file
function list_file($path)
{
    $d = opendir($path);
    $r = array();
    while (false !== ($entry = readdir($d))) {
        if (!is_file("$path/$entry")) {
            continue;
        }

        $r[] = $entry;
    }
    closedir($d);
    return $r;
}

function exitNotFound($message)
{
    if (isset($_SERVER['SERVER_NAME'])) {
        include ROOT_DIR . LH_PATH . '/sys/404-not-found.php';
    } else {
        print "Error: Not found\n" . $message;
    }

    CSession::create()->quit();
}

function textSave($filepath, $isitext)
{
    if (is_file($filepath)) {
        unlink($filepath);
    }

    $f = fopen($filepath, "w");
    if (!$f) {
        return false;
    }

    fwrite($f, $isitext);
    fclose($f);
    return true;
}

/**
 * Merubah tanggal ke time.
 * @param string $tglstr format dd/mm/yyyy
 * @return
 * int a timestamp on success, false otherwise.<br />
 * Previous to PHP 5.1.0, this function would return -1 on failure.
 */
function timeFromTanggal($tglstr)
{
    if (empty($tglstr)) {
        return null;
    }
    list($day, $month, $year) = explode("/", $tglstr);
    return strtotime("$month/$day/$year");
}

/**
 * Kirim header untuk file yang akan di donload oleh client.
 * @param string $encoding [optional] misalnya 'gzip', 'bzip', 'zip', 'binary', 'text'
 * @param string $content_type [optional] misalnya 'application/pdf', 'application/bzip', 'text/html', 'text/plain'
 * @param string $namafile
 * @param string $size
 */
function header_for_download($size, $encoding = 'text', $content_type = 'text/plain', $namafile = null)
{
    // Set headers
    header("Pragma: public");
    header("Expires: Thu, 19 Nov 1981 08:52:00 GMT");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Cache-Control: private");
    header("Content-Transfer-Encoding: $encoding");
    header("Content-Type: $content_type");
    // This line causes the browser's "save as" dialog
    if (!empty($namafile)) {
        header("Content-Disposition: attachment; filename=\"$namafile\"");
    }

    // Length required for Internet Explorer
    header("Content-Length: $size");
} // eof downloadHeader

function header_for_json()
{
    header('Content-type:application/json;charset=utf-8');
}

function header_for_javascript()
{
    header('Content-type:application/javascript;charset=utf-8');
}

function truncate($text, $maxlength)
{
    // source: www.kigoobe.com, please keep this if you are using the function
    $text = html_entity_decode($text, ENT_QUOTES);
    if (strlen($text) > $maxlength) {
        $text = substr($text, 0, $maxlength);
        $text = substr($text, 0, strrpos($text, " "));
        $etc = " ...";
        $text = $text . $etc;
    }
    $text = htmlspecialchars($text, ENT_QUOTES);
    return $text;
}

/*function meta_redirect($urlJump, $secondstimeout = 0)
{
$this->head .= "<meta http-equiv='refresh' content='$secondstimeout;url=$urlJump'>";
}
*/

function tanggalText($time)
{
    $tgl = getdate($time);
    return $tgl["mday"] . " " . nama_bulan($tgl["mon"]) . " " . $tgl["year"];
}

function tanggalTextShort($time)
{
    $tgl = getdate($time);
    return $tgl["mday"] . "/" . $tgl["mon"] . "/" . $tgl["year"];
}

function dieMessage($message)
{
    if (isset($_SERVER['SERVER_NAME'])) {
        die('<pre>' . $message . '</pre>');
    } else {
        die($message);
    }
}

function current_url_in(/* path, path, ... */)
{
    $chk = false;
    foreach (func_get_args() as $path) {
        if ($chk) {
            continue;
        }

        $chk |= (strncmp(CURRENT_URL, $path, strlen($path)) === 0);
    }
    return $chk;
}

/*
 * if condition
 */
function iif($condition, $truevalue, $falsevalue = null)
{
    return ($condition ? $truevalue : (func_num_args() == 3 ? $falsevalue : (is_string($truevalue) ? '' : (is_int($truevalue) ? 0 : (is_float($truevalue) ? 0.0 :
                   null)))));
}

/*
 * if not empty str
 */
function iifnes($testvar, $falsevalue)
{
    return (empty($testvar) ? '' : $falsevalue);
}

function ifempty($val, $replval)
{
    return (empty($val) ? $replval : $val);
}

function ifnull($val, $replval)
{
    return ($val === null ? $replval : $val);
}

function avalue($array, $key)
{
    return isset($array[$key]) ? $array[$key] : null;
}

function json_serialize($value)
{
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}

function json_unserialize($json)
{
    return json_decode($json, JSON_OBJECT_AS_ARRAY);
}

function tglFromSQLDate($mydate)
{
    return isset($mydate) ? date(FMT_DATE_ID, strtotime($mydate)) : null;
}

/**
 * merubah tanggal ke MySql Date untuk disimpan di tabel mysql.
 *
 * @param string $strtgl dengan format dd/mm/yyyy
 *
 * @return string untuk mysql
 */
function tglToSQLDate($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    if ($month > 12) {
        $d = $month;
        $month = $day;
        $day = $d;
    }

    return "{$year}-{$month}-{$day}";
}

/**
 * display text, '-' when empty
 * @param unknown $text
 */
function ST($text, $idx = null)
{
    $t = ($idx === null ? $text : (is_array($text) ? $text[$idx] : [$text][$idx]));
    return ($t === null || $t === '' ? '-' : $t);
}

/**
 * display text, '-' when empty
 * @param unknown $text
 */
function STCHEM($text, $idx = null)
{
    $t = ($idx === null ? $text : (is_array($text) ? $text[$idx] : [$text][$idx]));
    return ($t === null || $t === '' ? '-' : chem_html($t));
}

/**
 * convert chem text formula to html
 * @param string $chemformula
 * @return mixed
 */
function chem_html($chemformula = "Na2CO3")
{
    return preg_replace("/([A-Z)][a-z]?)(\d+)/", "$1<sub>$2</sub>", $chemformula);
}

function img_valid_ext($imgfile)
{
    switch (exif_imagetype($imgfile)) {
        case IMAGETYPE_GIF:
            return 'gif';
        case IMAGETYPE_JPEG:
            return 'jpg';
        case IMAGETYPE_PNG:
            return 'png';
        case IMAGETYPE_WBMP:
            return 'wbmp';
        case IMAGETYPE_WEBP:
            return 'webp';
        case IMAGETYPE_BMP:
            return 'bmp';
        case IMAGETYPE_SWF:
        case IMAGETYPE_PSD:
        case IMAGETYPE_TIFF_II: // (intel: byte: order:)
        case IMAGETYPE_TIFF_MM: // (motorola: byte: order:)
        case IMAGETYPE_JPC:
        case IMAGETYPE_JP2:
        case IMAGETYPE_JPX:
        case IMAGETYPE_JB2:
        case IMAGETYPE_SWC:
        case IMAGETYPE_IFF:
        case IMAGETYPE_XBM:
        case IMAGETYPE_ICO:
            break;
    }
    return null;
}

/**
 * concatenate array for non empty values by glue
 * @param string $glue
 * @param array $arr
 */
function array_concat($glue, &$arr)
{
    $r = '';
    foreach ($arr as $t) {
        if (!empty($t)) {
            $r .= $glue . $t;
        }
    }
    return substr($r, strlen($glue));
}

/**
 * test $array wether associative
 * @param array $array
 * return true if $array is associative
 */
function is_assoc(array $array)
{
    return ($array !== array_values($array));
}

/**
 * delete old file if differ and exists
 * @param str $dir
 * @param str $oldfile
 * @param str $newfile
 */
function rm_old_file($dir, $oldfile, $newfile)
{
    if (empty($oldfile) || empty($newfile) || empty($dir) || ($oldfile == $newfile)) {
        return;
    }
    @unlink(ROOT_DIR . $dir . '/' . $oldfile);
}

/**
 * @param int $number
 * @return string
 */
function int2roman($number)
{
    $number = (int)$number;
    $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
    $returnValue = '';
    while ($number > 0) {
        foreach ($map as $roman => $int) {
            if ($number >= $int) {
                $number -= $int;
                $returnValue .= $roman;
                break;
            }
        }
    }
    return $returnValue;
}

function str2($value)
{
    return $value === null ? "" : number_format($value, 2, ",", ".");
}

function str3($value)
{
    return $value === null ? "" : number_format($value, 3, ",", ".");
}

function angka_id($value)
{
    return  $value === null ? "" : str_replace(".", ",", str_replace(",", "", $value));
}
function angka_id2($value)
{
    return $value === null ? "0,00" : str_replace(".", ",", str_replace(",", "", $value));
}

function angka_us($value_ID)
{
    return str_replace(",", ".", str_replace(".", "", $value_ID));
}

function periode_bulan($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    if ($day < 16) {
        // periode setengah awal
        $awal = mktime(0, 0, 0, $month, 1, $year);
        $akhir = mktime(0, 0, 0, $month, 15, $year);
        $periode = mktime(0, 0, 0, $month, 1, $year);
    } else {
        // periode setengah akhir
        $awal = mktime(0, 0, 0, $month, 16, $year);
        $akhir = mktime(0, 0, 0, $month + 1, 0, $year);
        $periode = mktime(0, 0, 0, $month, 2, $year);
    }
    return [$periode, $awal, $akhir];
}

function periode_tahun($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    return $a[2];
}

function periode_bulan_str($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    return $month." ".$year;
}

function periode_bulan_sql($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    if ($day < 16) {
        // periode setengah awal
        $awal = mktime(0, 0, 0, $month, 1, $year);
    } else {
        // periode setengah akhir
        $awal = mktime(0, 0, 0, $month, 2, $year);
    }
    return date(FMT_DATE_MYSQL, $awal);
}

function periode_tanggal($strtgl_ID)
{
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    return mktime(0, 0, 0, $month, $day, $year);
}

function tanggal_sekarang()
{
    $strtgl_ID = date(FMT_DATE_ID);
    if (empty($strtgl_ID)) {
        return 'null';
    }
    $a = explode('/', $strtgl_ID);
    if (3 != count($a)) {
        return 'null';
    }
    list($day, $month, $year) = $a;
    return $day." ".NAMA_BULAN[intval($month)]." ".$year;
}
