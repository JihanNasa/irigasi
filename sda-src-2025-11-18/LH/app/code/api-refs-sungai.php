<?php


class api_refs_sungai extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('saluran');
        $this->tb = new DSaluran();
    }

    public function data_to_send()
    {
        return $this->tb->get_select_sungai();
    }
}
