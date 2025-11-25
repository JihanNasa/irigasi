<?php

class CNavPageControl
{
    public $num_rows;

    public $rows_per_page;

    public $num_pages;

    public $url_path;

    public $url_query;

    public $cur_page;

    public $jump_jsfuncname;

    public function __construct($num_rows, $rows_per_page = 25, $url_path = null, $jump_jsfuncname = null)
    {
        $this->num_rows = min(5000, max(0, $num_rows));
        $this->rows_per_page = min(100, max(5, $rows_per_page));
        $this->num_pages = min(99, max(1, intdiv($this->num_rows + $this->rows_per_page - 1, $this->rows_per_page)));
        $this->url_path = ROOT_SITE . (empty($url_path) ? SCRIPT_PATH . "/" : $url_path);
        $this->jump_jsfuncname = $jump_jsfuncname;
        //
        $this->cur_page = isset($_GET['p']) ? min($this->num_pages, max(1, (int) $_GET['p'])) : 1;
        //
        $this->url_query = '';
        $no_key = true;
        foreach ($_GET as $n => $v) {
            if ($n == 'p') {
                $v = '{0}';
                $no_key = false;
            } else {
                $v = urlencode($v);
            }
            $this->url_query .= '&' . $n . '=' . $v;
        }
        if ($no_key) {
            $this->url_query .= '&p={0}';
        }
        $this->url_query = substr($this->url_query, 1);
    }

    public function first_seqno()
    {
        return ($this->cur_page - 1) * $this->rows_per_page + 1;
    }

    public function html()
    {
        include app_html_file('controls/nav-page');
    }
}
