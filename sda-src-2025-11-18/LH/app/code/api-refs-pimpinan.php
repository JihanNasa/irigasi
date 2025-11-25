<?php


class api_refs_pimpinan extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('user');
        $this->tb = new DUser();
    }

    public function data_to_send()
    {
        return $this->tb->get_select_pimpinan();
    }
}
