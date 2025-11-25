<?php

class DHtmlTable extends DTable
{
    public $page;
    public $rowsperpage;
    public $search;
    public $id_irigasi;

    public function __construct($table = null, $primary_key = null)
    {
        parent::__construct($table, $primary_key);

        $this->page = isset($_GET['page']) ? (int)$_GET['page'] : 0;
        if ($this->page < 1) {
            $this->page = 1;
        }
        $this->rowsperpage = isset($_GET['rowsperpage']) ? (int)$_GET['rowsperpage'] : null;
        $this->search = isset($_GET['search']) ? $_GET['search'] : null;

    }

}
