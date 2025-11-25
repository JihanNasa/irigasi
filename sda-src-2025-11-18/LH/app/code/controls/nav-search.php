<?php

class CNavSearchControl
{
    public $url_path;

    public $url_query;

    public $cur_search;

    public $jump_jsfuncname;

    public function __construct($url_path = null, $jump_jsfuncname = null)
    {
        $this->url_path = ROOT_SITE . (empty($url_path) ? SCRIPT_PATH . "/" : $url_path);
        $this->jump_jsfuncname = $jump_jsfuncname;
        //
        $this->cur_search = isset($_GET['q']) ? trim($_GET['q']) : '';
        //
        $this->url_query = '';
        $no_key = true;
        foreach ($_GET as $n => $v) {
            if ($n == 'q') {
                $v = '{0}';
                $no_key = false;
            } else {
                $v = urlencode($v);
            }
            $this->url_query .= '&' . $n . '=' . $v;
        }
        if ($no_key) {
            $this->url_query .= '&q={0}';
        }
        $this->url_query = substr($this->url_query, 1);
    }

    public function html()
    {
        include app_html_file('controls/nav-search');
    }
}
