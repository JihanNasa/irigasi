<?php

class CNavSearchPageControl
{

    public $nsc;

    public $npc;

    public function __construct($cb_get_row_count, $rows_per_page = 25, $url_path = null, $jump_jsfuncname = null)
    {
        include_once app_code_file('controls/nav-search');
        include_once app_code_file('controls/nav-page');
        $this->nsc = new CNavSearchControl($url_path, $jump_jsfuncname);
        $num_rows = $cb_get_row_count($this->nsc->cur_search);
        // untuk instance->method: $cb_get_row_count = [instance, 'method']
        $this->npc = new CNavPageControl($num_rows, $rows_per_page, $url_path, $jump_jsfuncname);
    }

    public function html()
    {
        include app_html_file('controls/nav-search-page');
    }
}

