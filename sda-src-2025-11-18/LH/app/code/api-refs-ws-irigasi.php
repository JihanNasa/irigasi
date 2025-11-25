<?php


class api_refs_ws_irigasi extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('irigasi');
        $this->tb = new DIrigasi();
    }

    public function data_to_send()
    {
        return $this->tb->wsget_select_irigasi();
    }
}
