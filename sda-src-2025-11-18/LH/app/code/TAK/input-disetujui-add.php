<?php

include_once __DIR__ . '/input-disetujui-edit.php';

class input_disetujui_add extends input_disetujui_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
