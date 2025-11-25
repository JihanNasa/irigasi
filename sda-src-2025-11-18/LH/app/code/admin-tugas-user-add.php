<?php

include_once __DIR__ . '/admin-tugas-user-edit.php';

class admin_tugas_user_add extends admin_tugas_user_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_ADD);
    }
}
