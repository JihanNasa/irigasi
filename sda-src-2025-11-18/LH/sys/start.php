<?php

// dilarang meload lebih dari satu kali
if (defined('LH')) {
    exit();
}

// ini_set('memory_limit', '-1');

define("EXEC_START", microtime(true));

call_user_func(function () {

    define("IS_CLI", defined('STDIN') || (empty($_SERVER['REMOTE_ADDR']) and ! isset($_SERVER['HTTP_USER_AGENT']) /*and (count($_SERVER['argv']) > 0)*/));

    if (! isset($_SERVER['SERVER_NAME']) || $_SERVER['SERVER_NAME'] == 'localhost') {
        ini_set("display_errors", true);
        error_reporting(E_ALL | E_STRICT | E_NOTICE);
    }
    //
    // add app to include-path
    $root = dirname(str_replace("\\", "/", __DIR__));
    /**
     *
     * @var string name of mylib
     */
    define('LH', basename($root));
    //
    $libpath = '/' . basename($root);
    $root = dirname($root);
    $url = pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_DIRNAME);
    $curdir = dirname((isset($_SERVER['SERVER_NAME']) ? '' : $_SERVER['PWD'] . '/') . $_SERVER['SCRIPT_FILENAME']);
    // mencari titik temu antara curdir dan mylibdir, itulah root-nya
    while (strpos($curdir, $root) === false && $root != '/') {
        $libpath = '/' . basename($root) . $libpath;
        $root = dirname($root);
    }
    /**
     *
     * @var string mylib directory relative to any-root
     */
    define('LH_PATH', $libpath);
    define('APP_DIR', $root . $libpath . '/app');
    //
    $path = '';
    // mencari root-site, yaitu ketika curdir sama dengan root
    while ($curdir != $root) {
        $path = '/' . basename($curdir) . $path;
        $curdir = dirname($curdir);
        $url = dirname($url);
    }
    // buang tanda '/' di awal
    // $path = substr($path, 1);
    //
    /**
     *
     * @var string root application direktori on local disk.<br />
     *      use this to access files on local disc
     */
    define('ROOT_DIR', $root);
    /**
     *
     * @var string root application directory on server without server-name<br />
     *      use this to link to sites on this server
     */
    define('ROOT_SITE', $url == '/' ? '' : $url);
    /**
     *
     * @var string relative path of current url from any root, misalnya '/address/book'
     */
    define('SCRIPT_PATH', ($path === false ? '' : $path));
    define('SCRIPT_NAME', pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_FILENAME));
    /**
     *
     * @var string current page url
     */
    define('CURRENT_URL', SCRIPT_PATH . "/" . (empty($_SERVER['QUERY_STRING']) ? "" : "?" . $_SERVER['QUERY_STRING']));
    // unset($url, $path, $root, $curdir, $libpath);
    //
});
include_once __DIR__ . '/functions.php';
include_once __DIR__ . '/session.php';
include_once __DIR__ . '/data.php';
CSession::create()->start();
