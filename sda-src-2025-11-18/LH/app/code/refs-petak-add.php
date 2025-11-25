<?php

include_once __DIR__ . '/refs-petak-edit.php';

class refs_petak_add extends refs_petak_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
