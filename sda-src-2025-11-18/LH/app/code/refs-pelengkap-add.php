<?php

include_once __DIR__ . '/refs-pelengkap-edit.php';

class refs_pelengkap_add extends refs_pelengkap_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
