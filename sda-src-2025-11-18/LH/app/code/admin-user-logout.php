<?php

class admin_user_logout extends CHtmlCode
{
    public function __construct()
    {
        parent::__construct('User Logout');
    }

    public function pre_index()
    {
        $this->ses->clear_uid();
        $this->ses->exitMsg('/');
    }

}
