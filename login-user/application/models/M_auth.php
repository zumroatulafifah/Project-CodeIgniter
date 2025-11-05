<?php

class M_auth extends CI_Model
{
    protected $table = "user";

    const SESSION_KEY = 'user_id';
    #untuk mengambil semua data pengguna

    public function rules()
    {
        return [
            [
                'field' => 'username',
                'label' => 'Username ',
                'rules' => 'required'
            ],
            [
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'required|max_length[255]'
            ]
        ];
    }
 

    public function login($username, $password)
    {

        $query = $this->db->get_where($this->table, ['username' => $username]);
        // if ($query->num_rows() == 0) {
        //     $query = $this->db->get_where($this->table, ['email' => $username]);
        // }
        $user = $query->row();

        if (!$user) {
            return FALSE;
        }

        // if (!password_verify($password, $user->password)) {
        //     return FALSE;
        // }

        $this->session->set_userdata([self::SESSION_KEY => $user->username]);

        return $this->session->has_userdata(self::SESSION_KEY);
    }

    public function create(){

    }
}
