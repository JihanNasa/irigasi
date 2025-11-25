<?php

/*
 db.php
Berisi kumpulan fungsi-fungsi untuk mengurusi DATABASE
*/
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/functions.php';

class CPgDB
{
    public $link;
    public $dbname;
    public $ses;
    // public $e;

    public function open($server = DB_SERVER, $database = DB_NAME, $user = DB_USER, $password = DB_USER_PWD, $port = DB_SERVER_PORT)
    {
        if ($this->link) {
            return;
        }
        $this->link = pg_connect("host=$server port=$port dbname=$database user=$user password=$password");
        if (!$this->link) {
            //~ $e->throwAppError("Mysql server tak dapat dihubungi!");
            dieMessage('Error: Pgsql server tak dapat dihubungi!');
        }
        // if (!@mysqli_select_db($this->link, $database)) {
        //     mysqli_close($this->link);
        //     $this->link = false;
        //     // $this->e->throwAppError("Database tak dapat dibuka!");
        //     dieMessage('Error: Database tak dapat dibuka!');
        // }

        $this->dbname = $database;
        $this->command("SET timezone to 'Asia/Jakarta'");

        // $this->create_tables('table_params.php');
        //
        // if there is table_params.php on app/sys
        // if (is_app_file('sys/table_params.php')) {
        //     $this->create_tables(app_file('sys/table_params.php'));
        // }
    }

    // eof DbOpen
    //
    public function close()
    {
        if ($this->link) {
            @pg_close($this->link);
        }
    }

    public function transaction_begin()
    {
        pg_query($this->link, "begin");
    }

    public function transaction_end()
    {
        pg_query($this->link, "end");
    }

    public function transaction_rollback()
    {
        pg_query($this->link, "rollback");
    }

    // eof DbOpen

    protected function assert_error($result, $query)
    {
        if ($result !== false) {
            return;
        }
        $err = pg_last_error($this->link);
        if (LDEBUG) {
            dieMessage("{$err}\nQuery:\n{$query}\n");
        } else {
            $this->ses->msgErr(str_replace("\n", "<br/>", $err));
        }
    }


    protected function _do_query(string $query, ?array $data = null, ?array $datafields = null)
    {
        if (empty($data)) {
            $result = @pg_query($this->link, $query);
            $this->assert_error($result, $query);
        } else {
            // with parameter
            $result = pg_prepare($this->link, "my", $query);
            $argparam = [];
            foreach ($datafields as $field) {
                $argparam[] = $data[$field];
            }
            $result = @pg_execute($this->link, "my", $argparam);
            $this->assert_error($result, $query);
            pg_query($this->link, "DEALLOCATE \"my\"");
        }
        return $result;
    }

    /**
     * ini adalah untuk query yang tidak menghasilkan res mis. update, delete, ...
     *
     * @param string $query
     *
     * @return null
     */
    public function command(string $query, ?array $data = null, ...$datafields)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $result = $this->_do_query($query, $data, $datafields);
        if ($result) {
            // return true if noresult
            if (true === $result) {
                return new CPgRes($result);
            }
            // clear the result, if there is
            if (pg_num_rows($result)) {
                while (pg_fetch_row($result)) {
                }
            }
            return new CPgRes($result);
        }
        return $result;

        // if (LDEBUG) {
        //    $erno = pg_result_status($result);
        //    $err = pg_last_error($this->link);
        //    dieMessage("Error: [{$erno}] -- {$err}\nQuery:\n{$query}\n");
        // } else {
        //    dieMessage('Error: Query error!');
        // }
    }

    /**
     * ini adalah untuk query yang menghasilkan res, mis. select, show, explain ...
     *
     * @param string $query
     *
     * @return CPgRes
     */
    public function query(string $query, ?array $data = null, ...$datafields)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $result = $this->_do_query($query, $data, $datafields);
        if ($result === false) {
            return $result;
        }
        return new CPgRes($result);
        // if (LDEBUG) {
        //    $erno = pg_result_status($this->link);
        //    $err = pg_last_error($this->link);
        //    dieMessage("Error: [{$erno}] -- {$err}\nQuery:\n{$query}\n");
        // } else {
        //    dieMessage('Error: Query error!');
        // }
    }

    public function query_single($query)
    {
        $res = $this->query($query);
        return $res->fetchArray();
    }

    /**
     * Query per halaman.<br />
     * Ujilah retvalnya, jika $res->numRows() > $rowperpage berarti masih ada halaman berikutnya.
     *
     * @param string $query      tidak boleh mengandung `limit`
     * @param int    $page       1 indexed, halaman yang ingin diquery
     * @param int    $rowperpage jumlah row per halaman
     *
     * @return CPgRes
     */
    public function queryPage($query, $page, $rowperpage)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $limitfrom = ($page - 1) * $rowperpage;

        // OFFSET {limit_from} LIMIT {limit_count}
        return $this->query($query . ' offset ' . $limitfrom . ' limit ' . ($rowperpage + 1));
    }

    /**
     * query yang menghasilkan hanya satu row.
     *
     * @param string $query
     *
     * @return array numerical of strings that corresponds to the fetched row or null if failed
     */
    public function queryRow($query)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $res = $this->query($query);

        return $res->fetchRow();
    }

    /**
     * query yang menghasilkan hanya satu row.
     *
     * @param string $query
     *
     * @return array numerical of strings that corresponds to the fetched row or null if failed
     */
    public function queryAssoc($query)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $res = $this->query($query);

        return $res->fetchArray();
    }


    /**
     * Escapes special characters in a string for use in an SQL statement (already quoted).
     *
     * @param string $string
     *
     * @return string the escaped string, or false on error.
     */
    public function escapeStr($string)
    {
        return isset($string) ? ('' == $string ? "''" : "'" . pg_escape_string($this->link, $string) . "'") : 'null';
    }

    /**
     * Get the ID generated in the last query.
     *
     * @return int The ID generated for an AUTO_INCREMENT column by the previous query on success, 0 if the previous query does not generate an AUTO_INCREMENT value, or false if no MySQL connection was established.
     */
    public function insertId()
    {
        $res = $this->query("select lastval()");
        $row = $res->fetchRow();
        return $row[0];
    }

    /**
     * Returns the numerical value of the error message from previous MySQL operation.
     *
     * @return int the error number from the last MySQL function, or 0 (zero) if no error occurred.
     */
    public function errmsg()
    {
        return pg_result_error($this->link);
    }

    public function is_table($name)
    {
        if (empty($this->link)) {
            $this->open();
        }
        $result = $this->query("SELECT EXISTS (SELECT 1 FROM information_schema.tables where table_catalog = '$this->dbname' and table_schema = 'public' AND table_name = '$name' )");

        return 0 != $result->fetchRow();
    }

    // public function create_table($name, $create_params, $insert_params = null, $comment = '')
    // {
    //     if ($this->is_table($name)) {
    //         return;
    //     }
    //     $query = "CREATE TABLE `{$name}` ({$create_params})"
    //         ." COMMENT='{$comment}'"
    //         ." COLLATE='utf8_general_ci'"
    //         .' ENGINE=InnoDB';
    //     $this->command($query);
    //     if (!empty($insert_params)) {
    //         $this->command("INSERT INTO `{$name}` ".$insert_params);
    //     }
    // }

} // eoc CMyDB

class CPgRes
{
    public $res;

    public function __construct($pgres)
    {
        $this->res = $pgres;
    }

    /**
     * Get number of rows in result.
     *
     * @return int The number of rows in a result set on success&return.falseforfailure;
     */
    public function numRows()
    {
        return pg_num_rows($this->res);
    }

    /**
     * Get a result row as an enumerated array.
     *
     * @return array an numerical array of strings that corresponds to the fetched row, or false if there are no more rows.
     */
    public function fetchRow()
    {
        return pg_fetch_row($this->res);
    }

    /**
     * Fetch a result row as an associative array.<br />
     * Columns are returned into the array having the fieldname as the array index.
     *
     * @return array an array of strings that corresponds to the fetched row, or false if there are no more rows.
     */
    public function fetchArray()
    {
        return pg_fetch_assoc($this->res);
    }

    public function isValid()
    {
        return $this->res;
    }

    public function seek($row)
    {
        return pg_result_seek($this->res, $row);
    }

    /**
     * Get number of affected rows in previous MySQL operation.
     *
     * @return int the number of affected rows on success, and -1 if the last query failed.
     */
    public function affectedRows()
    {
        return pg_affected_rows($this->res);
    }

    /**
     * Fetch result rows into JSON array.
     * format result:
     * {
     *     'count' : number of records,
     *     'fields': [array string of field-names],
     *     'values': [array of [array of values]]
     * }.
     *
     * WARNING:
     * Use this for small-number of records only (about 1000 ?),
     * or it will take long-time to finish.
     *
     * @return array
     */
    public function fetchDataValue()
    {
        if (!$this->res) {
            return null;
        }
        $data = [];
        $data['count'] = $this->numRows();
        $data['values'] = [];
        while (null != ($row = $this->fetchRow())) {
            $data['values'][] = $row;
        }

        return $data;
    }
} // eoc CPgRes
