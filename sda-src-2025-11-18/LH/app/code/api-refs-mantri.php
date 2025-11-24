<?php

class api_refs_mantri extends CJsonCode
{
    private $tb;

    function __construct()
    {
        parent::__construct();
        include_once app_data_file('user');
        $this->tb = new DUser();
    }

    function data_to_send()
    {
        return $this->tb->get_select_mantri();
    }
}
