<?php

include_once __DIR__ . '/input-masa-edit.php';

class input_masa_add extends input_masa_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
