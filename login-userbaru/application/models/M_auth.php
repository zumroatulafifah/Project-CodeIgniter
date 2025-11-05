<?php

class M_auth extends CI_Model
{

	protected $_table = "akun";
	const SESSION_KEY = 'user_id';

	public function rules()
	{
		return [
			[
				'field' => 'username',
				'label' => 'Username',
				'rules' => 'required'
			],
			[
				'field' => 'password',
				'label' => 'Password',
				'rules' => 'required|max_length[255]'
			]
		];
	}



	public function mendaftar($data)
	{
		$data_akun = array();
		$data_akun['username'] = $data['username'];
		$data_akun['password'] = $data['password'];
		$data_akun['nama'] = $data['nama'];

		$data_biodata = array();
		$data_biodata['username'] = $data['username'];
		$data_biodata['nama'] = $data['nama'];
		$data_biodata['tgllahir'] = $data['tgllahir'];
		$data_biodata['tmplahir'] = $data['tmplahir'];

		$this->db->trans_begin();

		$this->db->insert('akun', $data_akun);
		$this->db->insert('biodata', $data_biodata);

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE)
			$this->db->trans_rollback();
		else
			$this->db->trans_commit();

		// $this->db->insert('lainnya',$data_lainnya);

		return $this->db->trans_status();
	}

	public function login_user($username, $password)
	{
		$query = $this->db->where('username', $username)->get($this->_table);
		$user = $query->row();

		if (!$user) {
			return FALSE;
		}

		if (!password_verify($password, $user->password)) {
			return FALSE;
		}

		$this->session->set_userdata([self::SESSION_KEY => $user->id]);
		// $this->_update_last_login($user->id);

		return TRUE;
	}

	public function cekuser($username)
	{
		return $this->db->get_where('akun', ['username' => $username]);
	}
}
