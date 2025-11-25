<?php


class api_refs_masa_tanggal extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('masa-tanam');
        $this->tb = new DMasa();
    }

    public function data_to_send()
    {
        return $this->tb->get_select_masa_tanggal();
    }
}
