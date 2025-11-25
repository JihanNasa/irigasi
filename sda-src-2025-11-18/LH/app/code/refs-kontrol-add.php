<?php

include_once __DIR__ . '/refs-kontrol-edit.php';

class refs_kontrol_add extends refs_kontrol_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
