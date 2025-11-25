<?php

// dikopi dari CI
class CUserAgent
{
    private $platforms;
    private $browsers;
    private $mobiles;
    private $robots;

    public $agent;
    public $platform;
    public $browser;
    public $browser_version;
    public $mobile;
    public $robot;
    private $is_browser;
    private $is_mobile;
    private $is_robot;

    private static $instance;

    private function __construct()
    {
        include_once 'user-agent-data.php';
        /** @var \ArrayObject $platforms */
        $this->platforms = $platforms;
        /** @var \ArrayObject $browsers */
        $this->browsers = $browsers;
        /** @var \ArrayObject $mobiles */
        $this->mobiles = $mobiles;
        /** @var \ArrayObject $robots */
        $this->robots = $robots;
        $this->platform = 'Unknown';
        $this->is_browser = false;
        $this->browser = 'Unknown';
        $this->is_mobile = false;
        $this->mobile = 'Unknown';
        $this->is_robot = false;
        $this->robot = 'Unknown';
        unset($platforms, $browsers, $mobiles, $robots);
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $this->agent = $_SERVER['HTTP_USER_AGENT'];
            $this->identify_platform();
            $this->identify_browser();
            $this->identify_robot();
        }
    }
    //
    // The singleton method
    public static function create()
    {
        if (!isset(self::$instance)) {
            self::$instance = new CUserAgent();
        }

        return self::$instance;
    } // eof create

    public function get_platform()
    {
        if (isset($this->platform)) {
            return $this->platform;
        }
        return $this->identify_platform();
    }

    public function is_browser($key = null)
    {
        if (! $this->is_browser) {
            return false;
        }
        if ($key == null) {
            return $this->is_browser;
        }
        return isset($this->browsers[$key]) && $this->browser == $this->browsers[$key];
    }

    public function is_mobile($key = null)
    {
        if (! $this->is_mobile) {
            return false;
        }
        if ($key == null) {
            return $this->is_mobile;
        }
        return isset($this->mobiles[$key]) && $this->mobile == $this->mobiles[$key];
    }

    public function is_robot($key = null)
    {
        if (! $this->is_robot) {
            return false;
        }
        if ($key == null) {
            return $this->is_robot;
        }
        return isset($this->robots[$key]) && $this->robot == $this->robots[$key];
    }

    private function identify_platform()
    {
        foreach ($this->platforms as $key => $val) {
            if (preg_match("|".preg_quote($key)."|i", $this->agent)) {
                $this->platform = $val;
                return;
            }
        }
    }

    private function identify_browser()
    {
        foreach ($this->browsers as $key => $val) {
            /** @var \ArrayObject $match */
            if (preg_match("|".preg_quote($key).".*?([0-9\.]+)|i", $this->agent, $match)) {
                $this->is_browser = true;
                $this->browser = $val;
                $this->browser_version = $match[1];
                // browser ketemu, maka cek apakah mobile?
                $this->identify_mobile();
                return;
            }
        }
    }

    private function identify_mobile()
    {
        $agent = strtolower($this->agent);
        foreach ($this->mobiles as $key => $val) {
            if (false !== (strpos($agent, $key))) {
                $this->is_mobile = true;
                $this->mobile = $val;
                return;
            }
        }
    }

    private function identify_robot()
    {
        foreach ($this->robots as $key => $val) {
            if (preg_match("|".preg_quote($key)."|i", $this->agent)) {
                $this->is_robot = true;
                $this->robot = $val;
                return;
            }
        }
    }

}
