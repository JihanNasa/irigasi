<?php

class DTugas extends DTable
{
    public $id_tugas;
    public $id_user;
    public $tugas_note;
    public $tugas_mulai;
    public $tugas_selesai;
    public $id_pimpinan_user;
    public const join = "left join pr_user b on b.id_user = a.id_pimpinan_user";

    public function __construct($id_user = 0)
    {
        parent::__construct('pr_tugas', 'id_tugas');
        $this->id_user = $id_user;
    }

    public function get_data_by_id()
    {
        // SELECT id_user, id_group, user_name, user_password, id_member, user_active FROM public.pr_user;
        if ($a = $this->select_row_key("a.id_tugas, a.id_user, tugas_note, TO_CHAR(tugas_mulai::date, 'dd/mm/yyyy') as tugas_mulai, TO_CHAR(tugas_selesai::date, 'dd/mm/yyyy') as tugas_selesai, a.id_pimpinan_user, b.member_name as pemberi_tugas_name", null, self::join)) {
            list(
                $this->_id,
                $this->id_user,
                $this->tugas_note,
                $this->tugas_mulai,
                $this->tugas_selesai,
                $this->id_pimpinan_user,
            ) = $a;
        } else {
            $this->_id = 0;
        }
    }

    public function get_tugas_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            'COUNT(*) as count',
            (empty($this->id_user) ? "true" : "a.id_user = " . $this->id_user)
         .
         (empty($what_search) ? '' : " and " . $what_search),
            null,
            null,
            self::join
        );
        return $row ? $row[0] : 0;
    }

    public function get_tugas($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            "a.id_tugas, a.id_user, tugas_note, TO_CHAR(tugas_mulai::date, 'dd/mm/yyyy') as tugas_mulai, TO_CHAR(tugas_selesai::date, 'dd/mm/yyyy') as tugas_selesai, b.member_name as pemberi_tugas_name",
            $page,
            $rowsperpage,
            (empty($this->id_user) ? "true" : "a.id_user = " . $this->id_user) . (empty($what_search) ? '' : " and " . $what_search),
            'a.id_tugas desc',
            null,
            self::join
        );
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(tugas_note ilike ' . $search . ' or b.member_name ilike ' . $search . ' or b.user_name ilike ' . $search . ' or b.member_jabatan ilike ' . $search . ')';
        }
        return null;
    }

    public function del()
    {
        // $row = $this->get($id);
        $sql = "delete from {$this->table} where {$this->primary_key}={$this->_id}\n";
        $this->db->command($sql);
        // $this->deletedby(row);
    }

    public function add($data)
    {
        $sql = ""
           . "insert into {$this->table}\n"
           . "(\n"
           . "id_user,\n"
           . "tugas_note,\n"
           . "tugas_mulai,\n"
           . "tugas_selesai,\n"
           . "id_pimpinan_user\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2,\n"
           . "$3,\n"
           . "$4,\n"
           . "$5"
           . ")\n";
        $this->db->command(
            $sql,
            $data,
            "id_user",
            "tugas_note",
            "tugas_mulai",
            "tugas_selesai",
            "id_pimpinan_user"
        );
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        return $lastval_id;
    }

    public function put($data)
    {
        $sql = ""
           . "update {$this->table} set\n"
           . "tugas_note=$1,\n"
           . "tugas_mulai=$2,\n"
           . "tugas_selesai=$3,\n"
           . "id_pimpinan_user=$4\n"
           . "where id_tugas=$5\n";

        $this->db->command(
            $sql,
            $data,
            "tugas_note",
            "tugas_mulai",
            "tugas_selesai",
            "id_pimpinan_user",
            "id_tugas"
        );
        $lastval_id = $data["id_user"];
        return $lastval_id;
    }
}
