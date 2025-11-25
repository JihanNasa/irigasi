<?php

include_once __DIR__ . '/refs-bendung-edit.php';

class refs_bendung_add extends refs_bendung_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
