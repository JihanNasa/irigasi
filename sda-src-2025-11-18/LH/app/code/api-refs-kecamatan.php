<?php


class api_refs_kecamatan extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('kecamatan');
        $this->tb = new DKecamatan();
    }

    public function data_to_send()
    {
        return $this->tb->get_kecamatan_kota();
    }
}
