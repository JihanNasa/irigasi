<?php


class api_refs_ws_sadap extends CJsonCode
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
        return $this->tb->wsget_select_sadap();
    }
}
