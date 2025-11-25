<?php

class DWilayahSungai extends DHtmlTable
{
    public $nama_ws;


    public function __construct()
    {
        parent::__construct('tb_ws', 'id_ws');
    }

    public function get_data_by_id()
    {
        if ($a = $this->select_row_key(
            "a.id_ws, a.nama_ws"
        )
        ) {
            list(
                $this->_id,
                $this->nama_ws,
            ) = $a;
        } else {
            $this->_id = 0;
        }
    }

    public function getOpsiWilayah()
    {
        //   $id = 0+$this->_id;
        $sql = "select id_ws, nama_ws\n"
           . "from {$this->table}";
        $result = $this->db->query($sql);
        return COpsiField::setRes($result);
    }

    // public function get_count($search = null)
    // {
    //    $what_search = $this->_what_to_search($search);
    //    $row = $this->select_row(
    //       'COUNT(*) as count',
    //       "true" . (empty($what_search) ? '' : " and " . $what_search), null, null, self::join
    //    );
    //    return $row ? $row[0] : 0;
    // }

    // public function get_ws()
    // {
    //    $what_search = $this->_what_to_search($this->search);
    //    $row = $this->select_page(
    //       "a.id_kecamatan, concat(a.nama_kecamatan , ' - ' , b.nama_kabkota)",
    //       $this->page,
    //       $this->rowsperpage,
    //       "true" . (empty($what_search) ? '' : " and " . $what_search),
    //       'a.nama_kecamatan asc', null, self::join
    //    );
    //    return $row->fetchDataValue();
    // }

    // private function _what_to_search($search)
    // {
    //    if (!empty($search)) {
    //       $search = $this->escape('%' . $search . '%');
    //       return '(a.nama_kecamatan ilike ' . $search . ')';
    //    }
    //    return null;
    // }

}
