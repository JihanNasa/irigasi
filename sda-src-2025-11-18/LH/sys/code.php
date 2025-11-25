<?php

include_once __DIR__.'/session.php';

class CCode
{
    /**
     * @var CSession
     */
    protected $ses;
    /**
     * @var CDB
     */
    protected $db;

    public function __construct()
    {
        $this->ses = CSession::create();
        $this->db = $this->ses->db;
    }

    private function load_html_with_data($file, $data)
    {
        $file = php_file($file);
        if ($data == null) {
            unset($data);
        }
        if (is_file(APP_DIR.'/html/'.$file)) {
            include APP_DIR.'/html/'.$file;
        } else {
            exitNotFound("The requested FILE ".APP_DIR."/html/".$file." was not found.");
        }
    }

    /**
     * Load the page(s).
     * @param $name string|array file[.php] halaman kelas<br />
     * jika array maka formatnya adalah array( 'name' => 'data', ... )
     * @param $data (optional) anytype variabel yang bisa diakses dari $name.<br />
     * selain $data, semua variabel public di kelas ini
     * juga bisa diakses dari $name
     */
    public function load_html($name, $data = null)
    {
        if (is_array($name)) {
            $htmls = $name;
        } else {
            $htmls = array($name => $data);
        }

        foreach ($htmls as $html => $htmldata) {
            $this->load_html_with_data($html, $htmldata);
        }
    }

    // default index
    public function index()
    {
        include ROOT_DIR.LH_PATH.'/sys/under_construction.php';
    }
}

class CVeriCode extends CCode
{
    public $image;
    public $font;
    public $bkgnd;
    public $fontwidth;
    public $fontheight;
    public $imagewidth;
    public $imageheight;

    public function __construct($imagewidth = 120, $imageheight = 42)
    {
        parent::__construct();
        $this->imagewidth = $imagewidth;
        $this->imageheight = $imageheight;
        //
        $cnt = strlen($this->ses->vericode);
        //
        $this->fontwidth = $imagewidth / ($cnt + 2);
        $this->fontheight = $imageheight / 2.4;
        //
        $this->image = imagecreatetruecolor($imagewidth, $imageheight);
        $this->bkgnd = imagecolorallocate($this->image, 255, 255, 255);
        imagefill($this->image, 0, 0, $this->bkgnd);
    }

    public function makeImage()
    {
        $len = strlen($this->ses->vericode);
        $x = (int)((imagesx($this->image) -  $this->fontwidth * strlen($this->ses->vericode)) / 2);
        $fontfile = ROOT_DIR.LH_PATH."/sys/arial-i.ttf";
        $y = ($this->imageheight + $this->fontheight) / 2;
        //$h = (int)((imagesy($this->image) -  $this->fontheight) / 2);
        for ($i = 0; $i < $len; $i++) {
            //$y = rand(-$h,$h)+$h;
            $angle = rand(-45, 45);
            $r = rand(0, 160);
            $g = rand(0, 160);
            $b = rand(0, 160);
            $crand = imagecolorallocate($this->image, $r, $g, $b);
            imagettftext($this->image, $this->fontheight, $angle, $x, $y, $crand, $fontfile, substr($this->ses->vericode, $i, 1));
            $x += $this->fontwidth;
        }
        //		$sharpenMatrix = array(array(-1,-1,-1),array(-1,16,-1),array(-1,-1,-1));
        //		$divisor = 8;
        //		$offset = 0;
        //		imagefilter($this->image,IMG_FILTER_GAUSSIAN_BLUR);
        //		imageconvolution($this->image, $sharpenMatrix, $divisor, $offset) || die();
        //		imageconvolution($this->image, $sharpenMatrix, $divisor, $offset) || die();
        //		imagefilter($this->image,IMG_FILTER_SMOOTH,2048);
    }

    public function __destruct()
    {
        imagedestroy($this->image);
    }

    public function index()
    {
        $this->makeImage();
        $this->ses->disableBuffering();
        if (error_get_last() == null) {
            header("Content-type: image/gif");
            imagepng($this->image);
        }
    }

}

class CJsonCode extends CCode
{
    public function data_to_send()
    {
        return null;
    }


    public function index()
    {
        $value = array(
            SESCOOKIE   => $this->ses->getId(),
            'uid'       => $this->ses->get_uid(),
            'length'    => 0,
            'data'      => $this->data_to_send(),
            'exec_time' => $this->ses->elapsed(),
        );
        $json = json_encode($value, JSON_PRETTY_PRINT);
        $size = strlen($json);
        $key = '"length": 0';
        $index = strpos($json, $key);
        if ($index) {
            $size += strlen($size) - 1;
            $index += strlen($key);
            $json = substr($json, 0, $index - 1).$size.substr($json, $index);
        }
        // if (error_get_last() === null && $this->ses->disableBuffering()) {
        // tak ada error, dan buffer kosong setelah di disable
        //
        // this header is for generating text-file to download
        // header_for_download($size);
        //
        // this header is for generating json-response
        header_for_json();
        print $json;
        // } else {
        // 	print '<pre>'.$json.'</pre>';
        // }
    }
}

// include_once ROOT_DIR.LH_PATH.'/app/sys/code.php';
@include_once APP_DIR.'/sys/code.php';
