<?php

class M_biodata extends CI_Model
{
	public function cekbiodata($username){
		return $this->db->get_where('biodata',['username'=>$username]);
	}
}