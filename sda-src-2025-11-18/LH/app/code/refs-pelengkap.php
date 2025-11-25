<?php

class refs_pelengkap extends CHtmlCode
{
    public $tb_di;
    public $nspc;
    public $seqno;
    public $res;

    public function __construct()
    {
        parent::__construct("Daftar Bangunan Pelengkap", AP_REFSPELENGKAP);

        include_once app_data_file("pelengkap");
        $this->tb_di = new DPelengkap();
    }

    public function pre_index()
    {
        include_once app_code_file('controls/nav-search-page');
        $callback = [
          $this->tb_di,
          'get_count'
        ];
        $this->nspc = new CNavSearchPageControl($callback);
        $this->seqno = $this->nspc->npc->first_seqno();
        $this->res = $this->tb_di->get_pelengkap($this->nspc->npc->cur_page, $this->nspc->npc->rows_per_page, $this->nspc->nsc->cur_search);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_UPTD);
    }

    public function page_content()
    {
        include_once app_html_file($this);
    }
}
