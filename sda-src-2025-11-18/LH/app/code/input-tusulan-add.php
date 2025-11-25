<?php

include_once __DIR__ . '/input-tusulan-edit.php';

class input_tusulan_add extends input_tusulan_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
