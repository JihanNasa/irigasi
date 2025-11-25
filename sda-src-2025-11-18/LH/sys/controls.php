<?php

class CFormControl
{
    private $_ctrl_ = [];
    private $_updated_ = false;
    private $_is_ok_;

    public function value(string $name)
    {
        return isset($_REQUEST[$name]) ? $_REQUEST[$name] : null;
    }

    public function update()
    {
        if ($this->_updated_) {
            return;
        }
        foreach ($this->_ctrl_ as $c) {
            $c->update($this);
        }
        $this->_updated_ = true;
    }

    public function is_updated()
    {
        return $this->_updated_;
    }

    public function is_ok()
    {
        if (isset($this->_is_ok_)) {
            return $this->_is_ok_;
        }
        foreach ($this->_ctrl_ as $c) {
            if (!$c->is_ok()) {
                return $this->_is_ok_ = false;
            }
        }
        return $this->_is_ok_ = true;
    }

    public function __get($name)
    {
        return $this->get_control($name);
    }

    public function __set($name, $value)
    {
        $this->add_control($name, $value);
    }

    public function get_control(string $name)
    {
        if (!isset($this->_ctrl_[$name])) {
            return false;
        }
        return $this->_ctrl_[$name];
    }

    public function add_control(string $name, CFormField $item)
    {
        $item->name($name);
        // dont use `q` nor `l` nor `p`
        // q for search, l for `last visited page`, p for page number
        if ($name == "q" || $name == "l" || $name == "p") {
            throw new Exception("Cant use name `" . $name . "` for FormField, it has other special meaning.");
        }
        // if (isset($this->controls[$name]))
        //     throw new Exception("Duplicate name for FormField `" . $name . "`");
        if (isset($this->_ctrl_[$name])) {
            throw new Exception('Formcontrol with name [' . $name . '] already defined.');
        }
        $this->_ctrl_[$name] = $item;
    }
}

class CFormField
{
    public const cant_empty = "Harus diisi";

    private $_name;
    public function name($name = null)
    {
        if (func_num_args() == 0) {
            return $this->_name;
        }
        return $this->_name = strtolower($name);
    }
    private $_lbl;
    public function lbl()
    {
        return $this->_lbl;
    }
    private $_val;
    public function val($value = null)
    {
        if (func_num_args() == 0) {
            return $this->_val;
        }
        return $this->_val = $value;
    }
    private $_readonly;
    public function readonly()
    {
        $this->_readonly;
    }

    // public string valueRef { get; private set; }
    private $_disabled;
    public function disabled()
    {
        return $this->_disabled;
    }
    private $_placeholder;
    public function placeholder()
    {
        return $this->_placeholder;
    }
    private $_errmsg = "";
    public function errmsg()
    {
        return $this->_errmsg;
    }
    private $_minlength;
    public function minlength()
    {
        return $this->_minlength;
    }
    private $_maxlength;
    public function maxlength()
    {
        return $this->_maxlength;
    }
    private $_options;
    public function options($value = null)
    {
        if (func_num_args() == 0) {
            return $this->_options;
        }
        return $this->_options = $value;
    }

    public function __construct($label, $value = null, $minlength = 0, $maxlength = 0, $place_holder = null, $disabled = false, $read_only = false, $options = null)
    {
        // $this->_name = strtolower($name);
        $this->_lbl = $label;
        $this->_val = $value;
        $this->_readonly = $read_only;
        // $this->valueRef = value;
        $this->_disabled = $disabled;
        $this->_placeholder = $place_holder;
        $this->_errmsg = null;
        $this->_options = $options;
        $this->_minlength = $minlength;
        $this->_maxlength = $maxlength;
    }

    public function update($controls)
    {
        if (!$this->_readonly && !$this->_disabled) {
            $this->_val = $controls->value($this->_name);
        }
    }
    public function id()
    {
        return "fc_" . $this->_name;
    }
    public function html_label()
    {
        return $this->_lbl == null ? "" : htmlspecialchars($this->_lbl, ENT_QUOTES);
    }
    public function html_value()
    {
        return $this->_val == null ? "" : htmlspecialchars($this->_val, ENT_QUOTES);
    }
    public function html_placeholder()
    {
        return $this->_placeholder == null ? "" : htmlspecialchars($this->_placeholder, ENT_QUOTES);
    }
    private function attr_length()
    {
        return ($this->_minlength == 0 ? "" : " minlength='" . $this->_minlength . "'") . ($this->_maxlength == 0 ? "" : " maxlength='" . $this->_maxlength . "'");
    }
    private function std_attr()
    {
        return "name='" .
           $this->_name .
           "' id='" .
           $this->id() . "'" .
           (is_null($this->_placeholder) || strlen($this->_placeholder) == 0 ? "" : " placeholder='" . $this->html_placeholder() . "'") .
           ($this->_disabled ? " disabled='disabled'" : "") .
           ($this->_readonly ? " readonly" : "");
    }
    // file harus digandeng dengan hidden
    // binary dikirim pake input `file`
    // namanya dikirim pake input-hidden `_name`
    public function file()
    {
        return "name='file_" . $this->_name . "' id='" . $this->id() . "' type='file'";
    }
    public function hidden()
    {
        return $this->std_attr() . " type='hidden' value='" . $this->html_value() . "'";
    }
    public function password()
    {
        return $this->std_attr() . " type='password' value='" . $this->html_value() . "' autocomplete='off'" . $this->attr_length();
    }
    public function number()
    {
        return $this->std_attr() . " type='number' value='" . $this->html_value() . "'";
    }
    public function label($class = null)
    {
        return strlen($this->_lbl) == 0 ? "" : "<label for='" . $this->id() . "'" . (func_num_args() == 0 ? "" : " class='" . $class . "'") . ">" . $this->html_label() . "</label>\n";
    }
    public function text()
    {
        return $this->std_attr() . " type='text' value='" . $this->html_value() . "'" . $this->attr_length();
    }
    public function textarea()
    {
        return $this->std_attr();
    }
    public function select()
    {
        return $this->std_attr();
    }
    public function submit()
    {
        return $this->std_attr() . " type='submit' value='" . $this->html_label() . "'";
    }
    public function checkbox()
    {
        return $this->std_attr() . " type='checkbox' value='" . $this->html_label() . "'" . ($this->_val ? " checked" : "");
    }
    public function error(?string $setval = null)
    {
        if (func_num_args() == 0) {
            return is_null($this->_errmsg) || strlen($this->_errmsg) == 0 ? "" : "<span class='error text-danger'>" . $this->_errmsg . "</span>\n";
        }
        $this->_errmsg = $setval;
        return "\n";
    }
    public function is_disabled()
    {
        return $this->_disabled;
    }
    public function is_checked()
    {
        return $this->_val == $this->_lbl;
    }
    public function is_clicked()
    {
        return $this->_val == $this->_lbl;
    }
    public function is_ok()
    {
        return $this->_errmsg == null || strlen($this->_errmsg) == 0;
    }

    public function value($setval = null)
    {
        if (func_num_args() == 0) {
            return $this->_val == null || strlen($this->_val) == 0 ? "" : $this->_val;
        }
        $this->_val = $setval;
    }


    /**
     * Pindahkan uploaded file dari tmp ke destdir.
     * PENTING!! destdir harus di setting O+rw
     * @param string $destdir direktori untuk menyimpan file
     * @return boolean true on sucess
     */
    public function moveUploadedFile($folder, $id = null)
    {
        $fid = sprintf("%'.08d-ori-", $id == null ? 0 : $id);
        $name = "file_" . $this->_name;
        if ($_FILES[$name]['error'] != UPLOAD_ERR_OK) {
            return false;
        }
        $tmpname = $_FILES[$name]['tmp_name'];
        $filepath = $folder . "/" . $fid . $_FILES[$name]['name'];
        if (move_uploaded_file($tmpname, ROOT_DIR . $filepath)) {
            return $filepath;
        }
        return null;
    }


    public function isEmpty()
    {
        return strlen($this->_val) == 0;
    }

    public function asBoolInt()
    {
        return ($this->is_checked() ? 1 : 0);
    }
    public function asStr()
    {
        return $this->_val;
    }
    public function asStrNull()
    {
        return strlen($this->_val) == 0 ? null : $this->_val;
    }
    public function asInt()
    {
        return intval($this->_val);
    }
    public function asDouble()
    {
        return doubleval($this->_val);
    }
    // public object asTglNull { get => string.IsNullOrEmpty(_value) ? null : (object)DateTime.Parse(_value, fw.Defaults.fmt_id);  }
    public function asDoubleNull()
    {
        return strlen($this->_val) == 0 ? null : (float)($this->_val);
    }
    public function asIntNull()
    {
        return strlen($this->_val) == 0 ? null : (int)($this->_val);
    }
    public function asTime()
    {
        return timeFromTanggal($this->_val);
    }
    public function asSqlDate()
    {
        return tglToSQLDate($this->_val);
    }

    public function asSqlFloat()
    {
        return angka_us($this->_val);
    }

    public function chkStr()
    {
        if ($this->_disabled || !$this->isEmpty()) {
            return true;
        }
        $this->_errmsg = self::cant_empty;
        return false;
    }

    public function chkAngka($allowNull = false)
    {
        if ($this->_disabled) {
            return true;
        }
        if ($this->isEmpty()) {
            if (!$allowNull) {
                $this->_errmsg = self::cant_empty;
            }
            return $allowNull;
        }
        // if (!doubleval(angka_us($this->_val))) {
        //    $this->_errmsg = "Invalid number";
        //    return false;
        // }
        return true;
    }

    public function chkTanggal($allowNull = false)
    {
        if ($this->_disabled) {
            return true;
        }
        if ($this->isEmpty()) {
            if (!$allowNull) {
                $this->_errmsg = self::cant_empty;
            }
            return $allowNull;
        }
        $d = $this->asTime();
        if ($d == null) {
            $this->_errmsg = "Invalid format (" + FMT_DATE_ID + ")";
            return false;
        }
        return true;
    }
}

class COpsiField
{
    private $key = [];
    private $value = [];
    private $idx = 0;

    public static function setRes($res)
    {
        // $res->seek(0);
        $ops = new COpsiField();
        while (($row = $res->fetchRow()) != null) {
            $ops->add($row[0], $row[1]);
        }
        // $res->seek(0);
        return $ops;
    }

    public function add($key, $value)
    {
        $this->key[$this->idx] = $key;
        $this->value[$this->idx] = $value;
        $this->idx++;
        return $this;
    }

    public function getKey($idx = 0)
    {
        return ($idx < $this->idx ? $this->key[$idx] : null);
    }

    public function getValue($idx = 0)
    {
        return ($idx < $this->idx ? $this->value[$idx] : null);
    }

    public function getValueKey($key = 0)
    {
        $i = array_search($key, $this->key);
        return $this->value[$i];
    }

    public function count()
    {
        return $this->idx;
    }
}
