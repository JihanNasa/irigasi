<?php

class CMyLib extends CCode
{
    // default index
    public function index()
    {
        if (isset($_GET['vericode'])) {
            $vericode = new CVeriCode();
            $vericode->index();
        } else {
            include ROOT_DIR.LH_PATH.'/sys/welcome.php';
        }
    }
}
