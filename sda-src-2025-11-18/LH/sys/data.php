<?php

include_once __DIR__ . '/session.php';

class DData
{
    public $db;
    public $ses;

    public function __construct()
    {
        $this->ses = CSession::create();
        $this->db = $this->ses->db;
    }

    /**
     * Escapes special characters in a string for use in an SQL statement (already quoted).
     *
     * @param string $string
     *
     * @return string the escaped string, or false on error.
     */
    public function escape($string)
    {
        return $this->db->escapeStr($string);
    }
}

class DTable extends DData
{
    protected $_id;
    public $primary_key;
    public $table;

    public function __set($name, $value)
    {
        if ($name == 'id') {
            $this->_id = (int)$value;
            $this->get_data_by_id();
        }
    }

    public function __get($name)
    {
        if ($name == 'id') {
            return $this->_id;
        }
    }

    public function get_data_by_id()
    {
    }

    public function __construct($table = null, $primary_key = null)
    {
        parent::__construct();
        $this->table = $table;
        $this->primary_key = ($primary_key ? $primary_key : 'id' . $table);
        $this->_id = 0;
        if (!$this->db->is_table($table)) {
            exitNotFound('Table ' . $table . ' was not found on this server.');
        }
    }

    public function _q_select($fields, $where = null, $order = null, $limit = null, $group = null, $join = null)
    {
        $lim = null;
        $offs = null;
        if ($limit != null) {
            $l = explode(",", $limit);
            if (count($l) == 1) {
                $lim = $l[0];
                $offs = 0;
            } else {
                list($offs, $lim) = $l;
            }
        }
        return "select {$fields} from {$this->table}"
           . (empty($join) ? ' a ' : ' a ' . $join)
           . iifnes($where, " where {$where}")
           . iifnes($group, " group by {$group}")
           . iifnes($order, " order by {$order}")
           . iifnes($limit, " offset {$offs} limit {$lim}");
    }

    public function _q_update($rowdata, $where = null, $limit = null)
    {
        $fieldsets = '';
        foreach ($rowdata as $n => $v) {
            $fieldsets .= ", " . $n . "=" . $v;
        }
        return "update {$this->table} set " . substr($fieldsets, 2)
           . iifnes($where, " where {$where}")
           // . iifnes($limit, " limit {$limit}")
        ;
    }

    protected function where_key()
    {
        return $this->primary_key . '=' . $this->_id;
    }


    /**
     * select rows by filter.
     *
     * @param string $fields comma separated field names
     * @param string $where  filter without `WHERE`
     * @param string $order  comma separated field names
     * @param string $limit  format `[from,] count`
     *
     * @return CMyRes
     */
    public function select($fields, $where = null, $order = null, $limit = null, $group = null, $join = null)
    {
        return $this->db->query($this->_q_select($fields, $where, $order, $limit, $group, $join));
    }

    public function select_page($fields, $page, $rowsperpage, $where = null, $order = null, $group = null, $join = null)
    {
        $limit = (($page - 1) * $rowsperpage) . ',' . $rowsperpage;
        return $this->select($fields, $where, $order, $limit, $group, $join);
    }

    /**
     * select rows by filter.
     *
     * @param string $fields comma separated field names
     * @param string $where  filter without `WHERE`
     * @param string $order  comma separated field names
     * @param string $limit  format `[from,] count`
     *
     * @return Object JSon
     */
    public function select_value($fields, $where = null, $order = null, $limit = null)
    {
        $res = $this->db->query($this->_q_select($fields, $where, $order, $limit));
        return $res->fetchDataValue();
    }

    /**
     * select 1 top row by filter.
     *
     * @param string $fields comma separated field names
     * @param string $where  filter without `WHERE`
     * @param string $order  comma separated field names
     *
     * @return array
     */
    public function select_row($fields, $where = null, $order = null, $group = null, $join = null)
    {
        return $this->db->queryRow($this->_q_select($fields, $where, $order, 1, $group, $join));
    }

    /**
     * select 1 top row by filter.
     *
     * @param string $fields comma separated field names
     * @param string $where  filter without `WHERE`
     * @param string $order  comma separated field names
     *
     * @return array
     */
    public function select_assoc($fields, $where = null, $order = null, $group = null, $join = null)
    {
        return $this->db->queryAssoc($this->_q_select($fields, $where, $order, 1, $group, $join));
    }

    /**
     * select 1 top row by idkey.
     *
     * @param string $fields  comma separated field names
     * @param int    $idtable key
     *
     * @return array
     */
    public function select_row_key($fields, $group = null, $join = null)
    {
        return $this->db->queryRow($this->_q_select($fields, iifnes($join, "a.") . $this->where_key(), null, 1, $group, $join));
    }

    /**
     * insert row
     *
     * @param array $rowdata array [ 'fieldname'=>'fieldfalue' ]
     *
     * @return integer rows that affected
     */
    public function insert($rowdata)
    {
        $fields = implode(", ", array_keys($rowdata));
        $values = implode(", ", array_values($rowdata));
        $this->db->command(
            "insert into {$this->table} ({$fields}) values ({$values})"
        );
        $this->_id = $this->db->insertId();
        return $this->db->affectedRows();
    }

    /**
     * update rows by filter.
     *
     * @param array $rowdata array [ 'fieldname'=>'fieldfalue' ]
     * @param string $where  filter without `WHERE`
     * @param string $limit  format `[from,] count`
     *
     * @return integer rows that affected
     */
    public function update($rowdata, $where = null, $limit = null)
    {
        $result = $this->db->command($this->_q_update($rowdata, $where, $limit));
        return $result->affectedRows();
        // return $this->db->affectedRows();
    }

    /**
     * update 1 row by filter.
     *
     * @param array $rowdata array [ 'fieldname'=>'fieldfalue' ]
     * @param string $where  filter without `WHERE`
     *
     * @return integer rows that affected
     */
    public function update_row($rowdata, $where = null)
    {
        return $this->update($rowdata, $where, 1);
    }

    /**
     * update 1 row by filter key
     *
     * @param array $rowdata array [ 'fieldname'=>'fieldfalue' ]
     *
     * @return integer rows that affected
     */
    public function update_key($rowdata, $id = null)
    {
        $id = ($id == null ? $this->_id : $id);
        return $this->update($rowdata, $this->primary_key . "=" . $id, 1);
    }

    public function delete_key($id = null)
    {
        $id = ($id == null ? $this->_id : $id);
        $this->db->command("delete from {$this->table} where " . $this->primary_key . "=" . $id . " limit 1");
        return $this->db->affectedRows();
    }
}


// include_once ROOT_DIR.LH_PATH.'/app/sys/code.php';
@include_once APP_DIR . '/sys/data.php';
