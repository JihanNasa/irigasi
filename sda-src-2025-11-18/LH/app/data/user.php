<?php

class DUser extends DHtmlTable
{
    public $id_group;
    public $user_name;
    public $user_password;
    public $member_name;
    public $user_active;
    public $member_jabatan;
    public $tugas_note;
    public $tugas_mulai;
    public $tugas_selesai;
    public $penanggung_jawab;
    public $id_ws;
    public $tugas_id_ws;
    public $nama_ws;

    public const IMG_DIR = "/res/uploads/profile";
    public const IMG_EXT = ".png";
    public const IMG_TYPE = 'image/png';
    //

    public function __construct()
    {
        parent::__construct('pr_user', 'id_user');
    }

    public function get_data_by_id()
    {
        // SELECT id_user, id_group, user_name, user_password, id_member, user_active FROM public.pr_user;
        if ($a = $this->select_row_key(
            "a.id_user, a.id_group, a.user_name, a.user_password, a.user_active, a.member_name, a.member_jabatan, tugas_note, TO_CHAR(tugas_mulai::date, 'dd/mm/yyyy') as tugas_mulai, TO_CHAR(tugas_selesai::date, 'dd/mm/yyyy') as tugas_selesai, d.member_name as penanggung_jawab, a.id_ws, d.id_ws as tugas_id_ws",
            null,
            "join pr_group b on b.id_group = a.id_group left join pr_tugas c on c.id_tugas = a.id_tugas left join pr_user d on d.id_user = c.id_pimpinan_user and d.id_group=".GID_UPTD
        )) {
            list(
                $this->_id,
                $this->id_group,
                $this->user_name,
                $this->user_password,
                $this->user_active,
                $this->member_name,
                $this->member_jabatan,
                $this->tugas_note,
                $this->tugas_mulai,
                $this->tugas_selesai,
                $this->penanggung_jawab,
                $this->id_ws,
                $this->tugas_id_ws,
            ) = $a;
            if ($this->id_group > GID_UPTD) {
                $this->id_ws = $this->tugas_id_ws;
            } elseif ($this->id_group < GID_UPTD) {
                $this->id_ws = null;
                $this->nama_ws = "Semua";
            }

            if ($this->id_ws !== null) {
                include_once app_data_file("ws");
                $tb_ws = new DWilayahSungai();
                $tb_ws->id = $this->id_ws;
                $this->nama_ws = $tb_ws->nama_ws;
            }
        } else {
            $this->_id = 0;
        }
    }

    public function get_user_count($search = null)
    {
        $what_search = $this->_what_to_search($search);
        $row = $this->select_row(
            'COUNT(*) as count',
            "id_group > (select id_group from pr_user where id_user = " . $this->ses->get_uid() . ")" . (empty($what_search) ? '' : " and " . $what_search)
        );
        return $row ? $row[0] : 0;
    }

    public function get_user($page, $rowsperpage, $search = null)
    {
        $what_search = $this->_what_to_search($search);
        return $this->select_page(
            'a.id_user, a.id_group, user_name, user_password, user_active, member_name, member_jabatan, member_picture, group_name, tugas_note, tugas_mulai, tugas_selesai, d.nama_ws',
            $page,
            $rowsperpage,
            "a.id_group > (select id_group from pr_user where id_user = " . $this->ses->get_uid() . ")" . (empty($what_search) ? '' : " and " . $what_search),
            'user_name',
            null,
            "join pr_group b on b.id_group = a.id_group left join pr_tugas c on c.id_tugas = a.id_tugas left join tb_ws d on d.id_ws = a.id_ws"
        );
    }


    public function get_uid($name, $pwd)
    {
        $usr = $this->escape($name);
        $pwd = $this->escape($pwd);
        $a = $this->select_row($this->primary_key . ', user_active, id_ws', 'user_name=' . $usr . ' and user_password=md5(' . $pwd . ') and (1=user_active or ' . $this->primary_key . '=' . UID_ADMIN . ')');
        if ($a) {
            $this->id = $a[0];
        }

        return null != $a;
    }

    private function _what_to_search($search)
    {
        if (!empty($search)) {
            $search = $this->escape('%' . $search . '%');
            return '(a.user_name ilike ' . $search . ' or a.member_name ilike ' . $search . ' or a.member_jabatan ilike ' . $search . ')';
        }
        return null;
    }

    //
    public function getOpsiGroup($self)
    {
        //   $id = 0+$this->_id;
        $sql = "select id_group, group_name\n"
           . "from pr_group where id_group " . ($self ? "=" : ">") . " (select id_group from pr_user where id_user = " . $this->ses->get_uid() . ") order by id_group\n";
        $result = $this->db->query($sql);
        return COpsiField::setRes($result);
    }

    public function get_select_mantri()
    {
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_user, a.member_name",
            $this->page,
            $this->rowsperpage,
            "id_group=" . GID_MANTRI . (empty($what_search) ? '' : " and " . $what_search),
            'a.member_name asc'
        );
        return $row->fetchDataValue();
    }

    public function get_select_pimpinan()
    {
        $id_user = (int)(isset($_GET['id_user']) ? $_GET['id_user'] : 0);
        $what_search = $this->_what_to_search($this->search);
        $row = $this->select_page(
            "a.id_user, a.member_name",
            $this->page,
            $this->rowsperpage,
            "a.id_group > 0".
         (empty($what_search) ? '' : " and " . $what_search),
            'a.member_name asc',
            null,
            "join pr_user b on b.id_group-1 = a.id_group and b.id_user=" . $id_user
        );
        return $row->fetchDataValue();
    }

    public function del()
    {
        // $row = $this->get($id);
        $sql = "delete from {$this->table} where id_user={$this->_id}\n";
        $this->db->command($sql);
        // $this->deletedby(row);
    }

    public function add($data)
    {
        $sql = ""
           . "insert into {$this->table}\n"
           . "(\n"
           . "id_group,\n"
           . "user_name,\n"
           . "user_password,\n"
           . "user_active,\n"
           . "member_name,\n"
           . "member_jabatan,\n"
           . "id_ws\n"
           . ")\n"
           . "values\n"
           . "(\n"
           . "$1,\n"
           . "$2,\n"
           . "md5($3),\n"
           . "$4,\n"
           . "$5,\n"
           . "$6,\n"
           . "$7\n"
           . ")\n";
        if (empty($data['user_password'])) {
            $data['user_password'] = $data['user_name'];
        }
        $row = $this->db->command(
            $sql,
            $data,
            "id_group",
            "user_name",
            "user_password",
            "user_active",
            "member_name",
            "member_jabatan",
            "id_ws"
        );
        if (!$row) {
            return $row;
        }
        $row = $this->db->query_single("select lastval()");
        $lastval_id = $row["lastval"];
        return $lastval_id;
    }

    public function put($data)
    {
        $pass_changed = !empty($data['user_password']);
        $sql = ""
           . "update {$this->table} set\n"
           . "id_group=$1,\n"
           . "user_name=$2,\n"
           . "user_password=" . ($pass_changed ? "md5($3::text)" : "concat(user_password,$3::text)") . ",\n"
           . "user_active=$4,\n"
           . "member_name=$5,\n"
           . "member_jabatan=$6,\n"
           . "id_ws=$7\n"
           . "where id_user = $8\n";

        $row = $this->db->command(
            $sql,
            $data,
            "id_group",
            "user_name",
            "user_password",
            "user_active",
            "member_name",
            "member_jabatan",
            "id_ws",
            "id_user"
        );
        if (!$row) {
            return $row;
        }
        $lastval_id = $data["id_user"];
        return $lastval_id;
    }

    public function profile($data)
    {
        $pass_changed = !empty($data['password_baru']);
        $sql = ""
           . "update {$this->table} set\n"
           . "id_group=$1,\n"
           . "user_name=$2,\n"
           . "user_password=" . ($pass_changed ? "md5($3::text)" : "concat(user_password,$3::text)") . ",\n"
           . "user_active=$4,\n"
           . "member_name=$5,\n"
           . "member_jabatan=$6,\n"
           . "id_ws=$7\n"
           . "where id_user=$8 and user_password=md5($9)\n";

        $res = $this->db->command(
            $sql,
            $data,
            "id_group",
            "user_name",
            "password_baru",
            "user_active",
            "member_name",
            "member_jabatan",
            "id_ws",
            "id_user",
            "user_password"
        );
        return $res->affectedRows();
    }

    public function update_tugas()
    {
        $sql = "update {$this->table} set id_tugas = (\n"
           . "select max(id_tugas) from pr_tugas where id_user = {$this->id}\n"
           . ") where id_user = {$this->id}\n";
        $res = $this->db->command($sql);
        return $res->affectedRows();
    }

    public function img_full_name($id = null)
    {
        return sprintf("%'.08d-full", ($id == null ? $this->id : $id)) . self::IMG_EXT;
    }

    public function img_profile_name($id = null)
    {
        return sprintf("%'.08d-profile", ($id == null ? $this->id : $id)) . self::IMG_EXT;
    }

    public function img_full_path($id = null)
    {
        return self::IMG_DIR . '/' . $this->img_full_name($id);
    }

    public function img_profile_path($id = null)
    {
        return self::IMG_DIR . '/' . $this->img_profile_name($id);
    }
}
