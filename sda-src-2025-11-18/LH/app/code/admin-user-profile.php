<?php

include_once __DIR__ . '/admin-user-edit.php';

class admin_user_profile extends admin_user_edit
{
    public function __construct()
    {
        parent::__construct(E_MODE_PROFILE);
    }

    public function have_rights()
    {
        return ($this->gid > GID_GUEST);
    }

}
