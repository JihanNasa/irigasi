<?php

define('PHPEXCEL_DIR', APP_DIR . '/plugin/phpexcel');
define('SIDEBAR_TOGGLED', isset($_COOKIE[COOKIE_SIDEBAR]) ? $_COOKIE[COOKIE_SIDEBAR] : "");
define('E_MODE_LIST', 0);
define('E_MODE_ADD', 1);
define('E_MODE_EDIT', 2);

class CHtmlCode extends CCode
{
    private $fc;

    public $template = "adminlte3";
    //    public $duser;
    // web page params
    public $title;
    public $is_logged_in;
    public $uid;
    public $gid;
    public $web_title;
    public $web_pt;
    public $uname;
    public $upicture;
    public $error_msg;
    public $exit_msg;
    public $access_path;
    public $min_width;
    public $is_responsive;
    public $is_post_ok = false;
    private const SHP_SRC = '/res/uploads/shp/src';
    //
    public function __construct($title = null, $access_path = null)
    {
        parent::__construct();
        //
        $this->is_logged_in = $this->ses->has_valid_uid();
        // $this->uid = $this->ses->get_uid();
        $this->web_title = 'DSDA Jabar';
        $this->web_pt = 'DSDA';
        $this->title = empty($title) ? 'Title' : $title;
        $this->uid = $this->ses->duser->id;
        $this->gid = $this->ses->duser->id_group;
        $this->uname = $this->ses->has_valid_uid() ? $this->ses->duser->user_name : 'Guest';
        $this->upicture = sprintf("%'.08d", $this->ses->get_uid()) . '-profile.png';
        $this->error_msg = null;
        $this->access_path = (empty($access_path) ? SCRIPT_PATH : $access_path);
        $this->min_width = 1280;
        $this->is_responsive = true;
        //
        $this->fc = $fc = new CFormControl();
        $fc->login_id = new CFormField("Login ID", (LDEBUG ? "admin" : null), 12, 12, 'Enter Login ID...');
        $fc->password = new CFormField("Password", (LDEBUG ? "admin" : null), 12, 12, 'Enter Password...');
        $fc->login    = new CFormField('Login');
        $fc->shp      = new CFormField('', null, 0, 0, "Upload shp");
        $fc->upload   = new CFormField('Upload');
        //
        if ($this->ses->is_post() && $this->ses->check_anti_forgery()) {
            $this->is_post_ok = true;
            // if (!$this->ses->check_anti_forgery())
            //throw new InvalidArgumentException("Not Allowed", 405);
            $fc->update();
            if ($fc->login->is_clicked()) {
                $fc->login_id->chkStr();
                $fc->password->chkStr();
                if ($fc->is_ok() && $this->ses->duser->get_uid($fc->login_id->value(), $fc->password->value())) {
                    $this->ses->generateNewId();
                    $this->ses->set_uid($this->ses->duser->id);
                    $url = last_url_link();
                    $this->ses->exitMsg();
                } else {
                    // 			    $this->ses->clearId();
                    $this->ses->generateNewId();
                    $this->ses->clear_uid();
                    $this->ses->exitErr(null, 'Login ID / Password salah!');
                }
            }
            if ($fc->upload->is_clicked() && ($filezip = $fc->shp->moveUploadedFile(self::SHP_SRC))) {
                $this->create_zip_shp($filezip);
                $this->ses->exitMsg(".", "Data sudah di upload.");
            }
        }
    }

    public function have_rights()
    {
        return true;
    }

    public function pre_index()
    {
    }

    public function g_right($group)
    {
        return ($this->gid > GID_GUEST && $this->gid <= $group);
    }

    public function index()
    {
        if ($this->have_rights()) {
            $this->pre_index();
            foreach (headers_list() as $header) {
                if (strpos(strtolower($header), "content-type") !== false) {
                    return;
                }
            }
        } else {
            $this->error_msg = 'Anda tidak boleh mengakses halaman ini!';
        }
        $this->exit_msg = $this->ses->getExitMsg();
        // 		$this->exit_msg = ['msg'=>'msg', 'err'=>'err'];
        include_once app_html_file($this->template . '/main');
    }

    public function page_content()
    {
        include_once app_html_file($this->template . '/page_content_demo');
    }

    public function content_html()
    {
        if (empty($this->error_msg)) {
            $this->page_content();
        } else {
            include_once app_html_file('alert-error');
        }
    }

    public function avatar()
    {
        $name = "/res/uploads/profile/" . sprintf("%'.08d-profile", $this->uid) . ".png";
        if (file_exists(ROOT_DIR . $name)) {
            return ROOT_SITE . $name;
        } else {
            return ROOT_SITE . "/res/img/users.png";
        }
    }

    public function body_classes()
    {
        // sidebar-mini layout-fixed sidebar-closed sidebar-collapse
        if (strstr(SIDEBAR_TOGGLED, "closed") || strstr(SIDEBAR_TOGGLED, "open")) {
            return "sidebar-closed sidebar-collapse";
        } elseif (strstr(SIDEBAR_TOGGLED, "collapse")) {
            return "sidebar-collapse";
        } else {
            return "";
        }
        // $cs = [];
        // if (!$this->is_responsive)
        // 	$cs[] = 'non-responsive';
        // if (SIDEBAR_TOGGLED)
        // 	$cs[] = 'sidebar-toggled';
        // return implode(' ', $cs);
    }

    public function create_zip_shp($filename)
    {
        $za = new ZipArchive();

        $za->open(ROOT_DIR.$filename);
        $dir = dirname(dirname(ROOT_DIR.$filename));
        // print_r($za);
        // var_dump($za);
        // echo "numFiles: " . $za->numFiles . "\n";
        // echo "status: " . $za->status  . "\n";
        // echo "statusSys: " . $za->statusSys . "\n";
        // echo "filename: " . $za->filename . "\n";
        // echo "comment: " . $za->comment . "\n";

        $fh = array();
        for ($i = 0; $i < $za->numFiles; $i++) {
            //echo "index: $i\n";
            $fa = $za->statIndex($i);
            $fx = substr($fa["name"], -4);
            if ($fx === ".shp" || $fx === ".prj" || $fx === ".dbf") {
                $fy = explode("/", substr($fa["name"], 0, strlen($fa["name"]) - 4));
                $fn = $fy[0]."/".$fy[count($fy) - 1];
                $fh[$fn][(isset($fh[$fn]) ? count($fh[$fn]) : 0) + 1] = [$fy[count($fy) - 1] . $fx, $i];
                // echo $fn;
                // echo "\n";
            }
            // print_r($fa);
        }
        // print_r($fh);
        // return;
        foreach ($fh as $fn => $fe) {
            //echo $fn."\n";
            $fn = $dir."/".$fn;
            @mkdir(dirname($fn));
            $zip = new ZipArchive();
            if ($zip->open($fn . ".zip", ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                $this->ses->exitErr("cannot open <$zip>\n");
            }
            foreach ($fe as $fx) {
                $zip->addFromString($fx[0], $za->getFromIndex($fx[1]));
            }
            $zip->close();
        }

        return $za->close();
        // echo "numFile:" . $za->numFiles . "\n";
    }


}
