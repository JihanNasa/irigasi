<?php


class api_refs_sumber extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('sumber');
        $this->tb = new DSumber();
    }

    public function data_to_send()
    {
        return $this->tb->get_select_sumber_air();
    }
}
