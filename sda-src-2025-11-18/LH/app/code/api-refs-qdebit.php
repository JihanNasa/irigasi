<?php


class api_refs_qdebit extends CJsonCode
{
    private $tb;

    public function __construct()
    {
        parent::__construct();
        include_once app_data_file('hitung');
        $this->tb = new DHitung();
    }

    public function data_to_send()
    {
        $id_irigasi = (isset($_GET['id_irigasi']) ? (int)$_GET['id_irigasi'] : null);
        $tanggal = (isset($_GET['tanggal']) ? $_GET['tanggal'] : null);
        return $this->tb->get_debit_sungai($id_irigasi, $tanggal);
    }
}
