<?php


class api_refs_kabkota extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('kabkota');
        $this->tb = new DKabKota();
    }

    public function data_to_send()
    {
        return $this->tb->get_kabkota();
    }
}
