<?php

class admin_tugas extends CHtmlCode
{
    public $pr_user;
    public $nspc;
    public $seqno;
    public $res;

    public function __construct()
    {
        parent::__construct("Daftar Assignment", AP_USER);

        include_once app_data_file("user");
        $this->pr_user = new DUser();
    }

    public function pre_index()
    {
        include_once app_code_file("controls/nav-search-page");
        $callback = [$this->pr_user, "get_user_count"];
        $this->nspc = new CNavSearchPageControl($callback);
        $this->seqno = $this->nspc->npc->first_seqno();
        $this->res = $this->pr_user->get_user(
            $this->nspc->npc->cur_page,
            $this->nspc->npc->rows_per_page,
            $this->nspc->nsc->cur_search
        );
    }

    public function have_rights()
    {
        return $this->gid > GID_GUEST && $this->gid < GID_MANTRI;
    }

    public function page_content()
    {
        include_once app_html_file($this);
    }
}
