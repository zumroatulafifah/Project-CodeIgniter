<?php

class M_auth extends CI_Model
{
	public function mendaftar($data){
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

		$this->db->insert('akun',$data_akun);
		$this->db->insert('biodata',$data_biodata);

		$this->db->trans_complete();

		if($this->db->trans_status() === FALSE)
   			$this->db->trans_rollback();
		else
   			$this->db->trans_commit();
	
		return $this->db->trans_status();
	}

	public function cekuser($username){
		return $this->db->get_where('akun',['username'=>$username]);
	}
}