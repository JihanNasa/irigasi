<?php

include_once __DIR__ . '/input-faktor-edit.php';

class input_faktor_add extends input_faktor_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
