<?php

include_once __DIR__ . '/dbpgsql.php';
include_once __DIR__ . '/user-agent.php';
include_once __DIR__ . '/controls.php';
include_once __DIR__ . '/code.php';
/*
 Mendefinisikan class untuk session
*/
//
//
//
class CSession
{
    //
    public $jml_pengunjung = 0;            // banyaknya tamu yang lagi make
    public $jml_anggota = 0;            // banyaknya anggota yang lagi make
    public $isExpired = false;
    public $page_name;                  // current app/code filename without ext
    public $is_server_enable;
    public $is_secure;
    /**
     * @var CUserAgent
     */
    public $agent;
    public $now;
    private $cookie_options;
    /**
     * @var CDB
     */
    public $db;
    public $vericode;
    // public $dbg_param;
    //
    private $id = null;
    private $anti_forgery = null;
    private $user_id = UID_GUEST;
    private $max_lifetime;
    private $started = false;         // main index started?
    private $buffer_enabled = true;
    private $prev_buffer;
    //
    //
    protected static $ses_instance;
    //
    private function __construct()
    {
        //
        // header("X-Content-Type-Options: nosniff");
        // header("X-Frame-Options: SAMEORIGIN");
        // header("Content-Security-Policy: frame-ancestors 'self' server.arcgisonline.com");
        //
        $this->is_server_enable = isset($_SERVER['SERVER_NAME']);
        //
        date_default_timezone_set("Asia/Jakarta");
        //
        $this->now = time();
        //
        $this->cookie_options = array(
           'expires' => $this->now + 31500000, // setahun 60*60*24*30*12,
           'path' => '/',
           'domain' => '', // leading dot for compatibility or use subdomain
           'secure' => true,     // or false
           'httponly' => true,    // or false
           'samesite' => 'Lax' // None || Lax  || Strict
        );
        //
        //
        // inisiasi data-data penting
        // $this->max_lifetime = (LDEBUG ? 3600*24 : 3600); //ini_get("session.gc_maxlifetime"));
        // cukup satu jam saja
        $this->max_lifetime = 3600; //ini_get("session.gc_maxlifetime"));
    } // eof __construct
    //
    // to override
    protected function init_data()
    {
        if ($this->is_server_enable) {
            $this->is_secure = (isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off');
            $this->agent = CUserAgent::create();
        }
        $this->db = new CPgDB();
    }

    // Prevent users to clone the instance
    public function __clone()
    {
        trigger_error('Clone is not allowed.', E_USER_ERROR);
    }

    public function auto_anti_forgery()
    {
        echo '<input type="hidden" name="authenticity_token" value="' . $this->anti_forgery . '" />' . "\n";
    }

    public function check_anti_forgery()
    {
        return isset($_POST["authenticity_token"]) && hash_equals($_POST["authenticity_token"], $this->anti_forgery);
    }

    public function is_post()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }


    /**Try to open session
     * @return boolean false if there is no valid session id, nor already expired
     */
    private function open()
    {
        //
        // untuk send data ke donload, sebaiknya matikan dulu buffernya pake disableBuffering()
        ob_start();
        //
        // session not enabled nor running on server?
        if (!$this->is_server_enable || !SESSION_ENABLE) {
            return;
        }
        //
        $id = null;
        //
        $this->db->open();
        $this->db->ses = $this;
        //
        $expire = $this->now - $this->max_lifetime;
        // hapus session-session yang sudah expire
        $this->db->command("update fw_session set user_id = " . UID_GUEST . " where last_activity < " . $expire);
        $this->hitungPengguna();
        //
        if (isset($_COOKIE[SESCOOKIE])) {
            $id = html_entity_decode($_COOKIE[SESCOOKIE]);
            if (empty($id)) {
                // allways generate new id on cookie enabled client
                $this->generateNewId();
                return;
            }
        }
        //		else {
        //			// always try to set cookie on non enabled client
        //			// sengaja pake '0' karena tak boleh pake ''
        //			setcookie(SESCOOKIE, '0', $this->cookie_options);
        //			if (!isset($_GET[SESCOOKIE]))
        //				return;
        //			$id = html_entity_decode($_GET[SESCOOKIE]);
        //			if (empty($id))
        //				return;
        //		}
        //
        // got id
        //
        // panjang sesid adalah 40 karakter sedangkan yang dikirim dari client bisa lebih (versi kuno???),
        // maka potong seperlunya saja yaitu 40, agar tidak error.
        $id = substr($id, 0, 40);
        //
        // cek apakah sesinya masih exist
        $adata = $this->db->queryRow("select id, user_id, vericode, anti_forgery from fw_session where id=" . $this->db->escapeStr($id) . " limit 1"); // " and ip='".fetchip()."
        if ($adata === false) {
            // sesi sudah kadaluarsa
            $this->isExpired = true;
            //
            // untuk sesi yang sudah kadaluarsa, buatkan lagi yang baru
            $this->generateNewId();
            return;
        }
        $this->id = $adata[0];
        $this->set_uid($adata[1]);
        $this->vericode = $adata[2];
        $this->anti_forgery = $adata[3];
        // update waktu session
        $this->db->command("update fw_session set last_activity=" . $this->now . " where id='$this->id'");
        $this->update_ses_cookie();

        return;
        //
        // ambil old-preferences
        // $this->prefs = (isset($_COOKIE[SESPREF]) ? unserialize(html_entity_decode($_COOKIE[SESPREF])) : array());
    }


    /**
     * Buatkan saja cookie yang kadaluarsanya setahun supaya tidak perlu
     * mengeset-ngeset lagi.
     * Mengenai waktu kadaluarsanya session, biarlah database yang menentukan.
     */
    private function update_ses_cookie()
    {
        setcookie(SESCOOKIE, $this->id, $this->cookie_options);
    }

    /**
     * close this session
     */
    private function close()
    {
        $this->db->command("update fw_session set user_id={$this->user_id} where id='{$this->id}'");
        $this->db->close();
        $this->id = null;
        if ($this->buffer_enabled) {
            ob_end_flush();
        } elseif (isset($this->prev_buffer) && $this->prev_buffer != '') {
            print $this->prev_buffer;
        }
    }

    /**
     * Finish this session and may jump to target url
     * @param string $jumpUrl [optional] target url
     */
    public function finish($jumpUrl = null)
    {
        header("Location: " . site_url($jumpUrl));
        $this->quit();
    }

    public function quit()
    {
        $this->close();
        exit;
    }

    /**
     * Generate new session id or change it if already have a valid id
     */
    public function generateNewId()
    {
        if (!$this->is_server_enable || !SESSION_ENABLE) {
            return;
        }
        $id = bin2hex(random_bytes(20));
        $anti_forgery = bin2hex(random_bytes(35));
        if ($this->id != null) {
            $query = "update fw_session set"
               . " id='$id'"
               . ",vericode='" . $this->generateVeriCode() . "'"
               . ",anti_forgery='$anti_forgery'"
               . " where id='$this->id'";
        } else {
            $ip = fetchip();
            $query = "insert into fw_session (id, vericode, ip, last_activity, anti_forgery) values ("
               . "'$id'"
               . ",'" . $this->generateVeriCode() . "'"
               . ",'$ip'"
               . "," . $this->now
               . ",'$anti_forgery'"
               . ")";
        }
        $this->db->command($query);
        $this->id = $id;
        $this->anti_forgery = $anti_forgery;
        $this->update_ses_cookie();
    }

    /**
     * Clear the session id
     */
    public function clearId()
    {
        if ($this->id != null) {
            $this->db->command("update fw_session set user_id = " . UID_GUEST . " where id='$this->id' limit 1");
        }
        $this->id = null;
    }

    public function get_uid()
    {
        return $this->user_id;
    }

    public function set_uid($userid)
    {
        if (isset($userid) && $userid > 0) {
            $this->user_id = (int)$userid;
        } else {
            $this->user_id = UID_GUEST;
        }
    }

    public function clear_uid()
    {
        $this->user_id = UID_GUEST;
    }

    public function has_valid_uid()
    {
        return UID_VALID_MIN <= $this->user_id || UID_ADMIN == $this->user_id;
    }

    public function toHtml()
    {
        return SESCOOKIE . '=' . $this->id;
    }

    public function isValidId()
    {
        return $this->id != null;
    }

    public function getId()
    {
        return $this->id;
    }

    // private function testCookie()
    // {
    // 	// global $e;
    // 	$adacookie = isset($_COOKIE[SESPREF]);
    // 	// apakah sedang mengetest cookie?
    // 	if (isset($_GET["perlu_cookie"])) {
    // 		// cookie sedang ditest
    // 		if ($adacookie) {
    // 			// test berhasil
    // 			$this->finish("./");
    // 		} else {
    // 			// test gagal
    // 			//				$e->throwAppError("Untuk mengakses situs ini, Anda harus membolehkan <b>cookie</b> pada browser Anda!");
    // 		}
    // 	} else {
    // 		// akan mengetest cookie
    // 		if (!$adacookie) {
    // 			// tidak ada cookie, maka adakan pengujian cookie
    // 			// set cookie yang umurnya setahun supaya tidak testing terus
    // 			// karena cookie ini juga digukanan sebagai preferences maka
    // 			// isi default faluenya dengan serialize
    // 			$ablank = array();
    // 			setcookie(SESPREF,serialize($ablank),time()+31536000,"/",false);
    // 			// redirect
    // 			$this->finish("./?perlu_cookie");
    // 		}
    // 	}
    // 	// sampai sini berarti cookie OK
    // } // eof testCookie

    // menghitung banyaknya orang yang lagi browsing
    private function hitungPengguna()
    {
        $row = $this->db->queryRow("select count(*) from fw_session");
        if ($row) {
            $this->jml_pengunjung = $row[0];
        }
        $row = $this->db->queryRow("select count(*) from fw_session where user_id is not null");
        if ($row) {
            $this->jml_anggota = $row[0];
        }
    }

    public function load_userdata($key = 'data')
    {
        if ($this->id == null) {
            return array();
        }
        $row = $this->db->queryRow("select user_data from fw_session where id=" . $this->db->escapeStr($this->id) . " limit 1"); // " and ip='".fetchip()."
        if (empty($row[0])) {
            return array();
        }
        $data = @unserialize($row[0]);
        $data = @$data[$key];
        $data['__key__'] = $key;
        return $data;
    }

    public function save_userdata($userdata)
    {
        if ($this->id == null) {
            return;
        }
        $key = @$userdata['__key__'];
        $row = $this->db->queryRow("select user_data from fw_session where id=" . $this->db->escapeStr($this->id) . " limit 1"); // " and ip='".fetchip()."
        $data = @unserialize($row[0]);
        $data[$key] = $userdata;
        $sesdata = $this->db->escapeStr(serialize($data));
        $this->db->command("update fw_session set user_data=$sesdata where id='$this->id'");
    }

    private function userdata_msg($name, $message)
    {
        $userdata = $this->load_userdata();
        // if already contains `err', then quit
        if ($name == 'msg' && !empty($userdata['err'])) {
            return false;
        }
        $userdata[$name] = (isset($userdata[$name]) ? $userdata[$name] . "<br />" : "") . $message;
        $this->save_userdata($userdata);
        return true;
    }

    public function exitMsg($jumpUrl = null, $msg = '')
    {
        if (!empty($msg)) {
            if (!$this->userdata_msg('msg', $msg)) {
                return;
            }
        }
        $this->finish($jumpUrl);
    }

    public function msgInfo($msg = '')
    {
        if (!empty($msg)) {
            $this->userdata_msg('msg', $msg);
        }
    }

    public function msgErr($msg = '')
    {
        if (!empty($msg)) {
            $msg = "<b>$msg</b>";
            // if ($this->db->errmsg())
            // 	$msg .= "<br /><br />".$this->db->errmsg();
            $this->userdata_msg('err', $msg);
        }
    }

    public function exitErr($jumpUrl, $msg = '')
    {
        if (!empty($msg)) {
            $msg = "<b>$msg</b>";
            if ($this->db->errmsg()) {
                $msg .= "<br /><br />" . $this->db->errmsg();
            }
            $this->userdata_msg('err', $msg);
        }
        $this->finish($jumpUrl);
    }

    public function getExitMsg()
    {
        $userdata = $this->load_userdata();
        if (isset($userdata['msg'])) {
            $msg = $userdata['msg'];
            $userdata['msg'] = null;
            $this->save_userdata($userdata);
            return array("msg" => $msg);
        }
        if (isset($userdata['err'])) {
            $err = $userdata['err'];
            $userdata['err'] = null;
            $this->save_userdata($userdata);
            return array("err" => $err);
        }
        return null;
    }

    public function generateVeriCode($size = 6)
    {
        // O tidak digunakan karena mirip dengan nol
        $possible = "0123456789QWERTYUIPLKJHGFDSAZXCVBNM";
        $sec_code = "";
        $len = strlen($possible) - 1;
        $i = 0;
        while ($i < $size) {
            // pick a random character from the possible ones
            $char = substr($possible, mt_rand(0, $len), 1);
            // we don't want this character if it's already in the password
            if (!strstr($sec_code, $char)) {
                $sec_code .= $char;
                $i++;
            }
        }
        return $sec_code;
    }

    /**
     * Disable buffering, better use when need to send data to client (client-download)
     */
    public function disableBuffering()
    {
        if (! $this->buffer_enabled) {
            return empty($this->prev_buffer);
        }
        $this->prev_buffer = ob_get_clean();
        $this->buffer_enabled = false;
        return empty($this->prev_buffer);
    }

    /**
     * Get time elapsed since start of execution.
     * @return string time elapsed
     */
    public function elapsed()
    {
        $time = microtime(true) - EXEC_START;
        return (($time < 0.10) ? round($time * 1000, 2) . " ms" : round($time, 2) . " s");
    }

    /**
     * start the session
     */
    public function start()
    {
        if ($this->started) {
            return;
        }
        $this->started = true;
        //
        // open this session, if have a valid ses-id
        $this->open();
        //
        //
        if (LH_PATH == SCRIPT_PATH) {
            // execute the default index
            include_once ROOT_DIR . LH_PATH . '/sys/mylib.php';
            (new CMyLib())->index();
            $this->page_name = LH;
        } else {
            if (SCRIPT_PATH == '') {
                // no page name set to 'home'
                $name = 'home';
                $kelas = 'home';
            } else {
                $name = str_replace('/', '-', preg_replace("|[^/_0-9A-Za-z]|", "_", substr(SCRIPT_PATH, 1)));
                $kelas = str_replace('-', '_', $name);
            }
            $file = 'code/' . $name . '.php';
            include_once app_file($file);
            // unset supaya tidak menjadi variabel global yang tidak perlu
            if (class_exists($kelas)) {
                // execute the index
                $this->page_name = $name;
                (new $kelas())->index();
            } else {
                exitNotFound("Kelas `" . $kelas . "` tidak terdefinisi di FILE app/" . $file);
            }
        }
        //
        // close this session
        $this->close();
    }

    /**
     * The singleton method
     * @return static instance
     */
    public static function create()
    {
        if (!isset(self::$ses_instance)) {
            if (class_exists("CUserSession")) {
                self::$ses_instance = new CUserSession();
            } else {
                self::$ses_instance = new CSession();
            }
            self::$ses_instance->init_data();
        }

        return self::$ses_instance;
    } // eof create

}; // eoc of CSession
// include_once ROOT_DIR.LH_PATH.'/app/sys/session.php';
if (@include_once APP_DIR . '/sys/session.php') {
    if (!class_exists("CUserSession")) {
        die("Undefined class [CUserSession] in APP/sys/session.php.");
    }
};
