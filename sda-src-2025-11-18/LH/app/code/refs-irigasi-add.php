<?php

include_once __DIR__ . '/refs-irigasi-edit.php';

class refs_irigasi_add extends refs_irigasi_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
