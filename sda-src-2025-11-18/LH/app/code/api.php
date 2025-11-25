<?php

class android extends CJsonCode
{
    public function data_to_send()
    {

        $pi = array(10, 5);
        $x = &$pi[0];
        $x = 5;
        var_dump($pi);

        return 'Android OK';
    }
}
