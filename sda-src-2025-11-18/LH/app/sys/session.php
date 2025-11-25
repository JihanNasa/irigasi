<?php

class CUserSession extends CSession
{
    public $duser;
    //
    protected function init_data()
    {
        parent::init_data();
        include_once app_data_file("user");
        $this->duser = new DUser();
    }

    public function set_uid($userid)
    {
        parent::set_uid($userid);
        $uid = $this->get_uid();
        $this->duser->id = $uid == 0 ? UID_GUEST : $uid;
        // luk: testing
        // $this->duser->id_ws = 2;
    }

    public function ws_filter($alias = "a")
    {
        return is_null($this->duser->id_ws) ? "true" : "{$alias}.id_ws={$this->duser->id_ws}";
    }
}
