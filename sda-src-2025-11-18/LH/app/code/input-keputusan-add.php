<?php

include_once __DIR__ . '/input-keputusan-edit.php';

class input_keputusan_add extends input_keputusan_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
