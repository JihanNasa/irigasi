<?php

include_once __DIR__ . '/input-pengukuran-edit.php';

class input_pengukuran_add extends input_pengukuran_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
