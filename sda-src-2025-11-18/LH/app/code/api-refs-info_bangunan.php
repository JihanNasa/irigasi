<?php


class api_refs_info_bangunan extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('bangunan');
        $this->tb = new DBangunan();
    }

    public function data_to_send()
    {
        return $this->tb->get_info_bangunan($_GET['nomenklatur']);
    }
}
