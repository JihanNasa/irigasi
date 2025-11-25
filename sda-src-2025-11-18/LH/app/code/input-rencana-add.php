<?php

include_once __DIR__ . '/input-rencana-edit.php';

class input_rencana_add extends input_rencana_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
