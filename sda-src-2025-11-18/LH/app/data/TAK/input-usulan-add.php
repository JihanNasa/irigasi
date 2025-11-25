<?php

include_once __DIR__ . '/input-usulan-edit.php';

class input_usulan_add extends input_usulan_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
