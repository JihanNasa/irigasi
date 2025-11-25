<?php

class input_usulan extends CHtmlCode
{
    public $tb_di;
    public $nspc;
    public $seqno;
    public $res;

    public function __construct()
    {
        parent::__construct("Daftar Rencana Kebutuhan Air", AP_INPUTUSULAN);

        include_once app_data_file("usulan");
        $this->tb_di = new DUsulan();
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
        $this->res = $this->tb_di->get_usulan($this->nspc->npc->cur_page, $this->nspc->npc->rows_per_page, $this->nspc->nsc->cur_search);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST && $this->gid <= GID_MANTRI);
    }

    public function page_content()
    {
        include_once app_html_file($this);
    }
}
