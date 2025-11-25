<?php

include_once __DIR__ . '/refs-saluran-edit.php';

class refs_saluran_add extends refs_saluran_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
