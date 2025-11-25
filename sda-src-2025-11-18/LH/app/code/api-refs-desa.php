<?php


class api_refs_desa extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('desa');
        $this->tb = new DDesa();
    }

    public function data_to_send()
    {
        return $this->tb->get_desa_kota();
    }
}
