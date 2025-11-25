<?php

include_once __DIR__ . '/input-setengah-edit.php';

class input_setengah_add extends input_setengah_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
