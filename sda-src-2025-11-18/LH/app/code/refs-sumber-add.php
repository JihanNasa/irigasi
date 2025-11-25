<?php

include_once __DIR__ . '/refs-sumber-edit.php';

class refs_sumber_add extends refs_sumber_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
