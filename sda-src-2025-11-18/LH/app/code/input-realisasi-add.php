<?php

include_once __DIR__ . '/input-realisasi-edit.php';

class input_realisasi_add extends input_realisasi_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
