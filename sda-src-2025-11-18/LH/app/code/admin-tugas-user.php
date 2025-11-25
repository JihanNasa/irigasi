<?php

class admin_tugas_user extends CHtmlCode
{
    public $id_user;
    public $pr_tugas;
    public $pr_user;
    public $nspc;
    public $seqno;
    public $res;

    public function __construct()
    {
        parent::__construct("Daftar Assignment", AP_USER);

        include_once app_data_file("user");
        $this->pr_user = new DUser();
        $this->pr_user->id = $_GET["id_user"];
        include_once app_data_file("tugas");
        $this->pr_tugas = new DTugas($this->pr_user->id);
        $this->title .= ": " . $this->pr_user->member_name;
    }

    public function get_tugas_count($search)
    {
        return $this->pr_tugas->get_tugas_count($search); //, $this->pr_user->id);
    }

    public function pre_index()
    {
        include_once app_code_file("controls/nav-search-page");
        $callback = [$this, "get_tugas_count"];
        $this->nspc = new CNavSearchPageControl($callback);
        $this->seqno = $this->nspc->npc->first_seqno();
        $this->res = $this->pr_tugas->get_tugas(
            $this->nspc->npc->cur_page,
            $this->nspc->npc->rows_per_page,
            $this->nspc->nsc->cur_search,
            $this->pr_user->id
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
